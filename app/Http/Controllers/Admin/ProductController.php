<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ImageUploader;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductStoreRequest;
use App\Http\Requests\ProductStoreUpdateRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('perPage', 10);
        $search = $request->input('search', '');
        $sort = $request->input('sort', 'id');
        $direction = $request->input('direction', 'asc');

        $products = Product::select('id', 'name', 'slug', 'quantity')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->orderBy($sort, $direction)
            ->paginate($perPage)->withQueryString();

        $products->getCollection()->transform(function ($product) {
            $product->image = $product->getFirstImageUrl('images', 'thumb');
            return $product;
        });

        return view('admin.products.index', [
            'products' => $products,
        ]);
    }

    public function create(Request $request)
    {
        $brands = Brand::select('id', 'name')->get();
        $categories = Category::select('id', 'name', 'parent_id')->with('descendants')->isParent()->get();
        $flattenedCategies = $this->flattenCategories($categories);
        return view('admin.products.create', [
            'brands' => $brands,
            'categories' => $flattenedCategies,
        ]);
    }

    public function store(ProductStoreRequest $request): RedirectResponse
    {
        $data = $request->only('name', 'description', 'image_url', 'status', 'brand_id', 'category_id', 'price', 'quantity', 'barcode', 'sku');
        $product = Product::create($data);
        return redirect()->route('admin.products.edit', $product->id)->with('success', 'Product created successfully.');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $brands = Brand::select('id', 'name')->get();
        $categories = Category::select('id', 'name', 'parent_id')->with('descendants')->isParent()->get();
        $flattenedCategies = $this->flattenCategories($categories);
        return view('admin.products.edit', [
            'product' => $product,
            'brands' => $brands,
            'categories' => $flattenedCategies
        ]);
    }

    public function update(ProductUpdateRequest $request, Product $product): RedirectResponse
    {
        $data = $request->only('name', 'description', 'image_url', 'status', 'brand_id', 'category_id', 'price', 'quantity', 'barcode', 'sku');
        $product->update($data);
        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy($id): RedirectResponse
    {
        $product = Product::findOrFail($id);
        ImageUploader::deleteImage($product->image);
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }


    public function flattenCategories($categories, $prefix = '', $result = [])
    {
        foreach ($categories as $category) {
            $path = $prefix ? "$prefix > $category->name" : $category->name;

            $result[] = [
                'id' => $category->id,
                'name' => $category->name,
                'path' => $path,
                'level' => substr_count($path, '>'),
            ];

            if ($category->descendants && $category->descendants->count() > 0) {
                $result = $this->flattenCategories($category->descendants, $path, $result);
            }
        }
        return $result;
    }
}

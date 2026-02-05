<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ImageUploader;
use App\Http\Controllers\Controller;
use App\Http\Requests\CtaegoryStoreUpdateRequest;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('perPage', 10);
        $search = $request->input('search', '');
        $sort = $request->input('sort', 'id');
        $direction = $request->input('direction', 'asc');

        $categories = Category::select('id', 'name', 'slug', 'parent_id', 'image')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->orderBy($sort, $direction)
            ->paginate($perPage)->withQueryString();

        $categories->getCollection()->transform(function ($category) {
            if ($category->image) {
                $category->image = Str::startsWith($category->image, ['http://', 'https://'])
                    ? $category->image
                    : asset('storage/' . $category->image);
            }
            if ($category->parent_id) {
                $category->parent_name = $category->parent->name;
            }
            return $category;
        });

        return view('admin.categories.index', [
            'categories' => $categories,
        ]);
    }

    public function create(Request $request)
    {
        $categories = Category::select('id', 'name')->with("descendants")->isParent()->get();
        $flattenedCategories = $this->flattenCategories($categories);

        return view('admin.categories.create', [
            'categories' => $flattenedCategories,
        ]);
    }

    public function store(CtaegoryStoreUpdateRequest $request): RedirectResponse
    {
        $data = $request->only('name', 'description', 'parent_id', 'image_url');

        if (!empty($data['image_url'])) {
            $data['image'] = $data['image_url'];
        } elseif ($request->hasFile('image')) {
            $data['image'] = ImageUploader::uploadImage($request->file('image'), 'categories');
        }

        unset($data['image_url']);
        Category::create($data);
        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        $rawImage = $category->image;
        $category->image_url = Str::startsWith($rawImage, ['http://', 'https://']) ? $rawImage : '';
        if ($rawImage) {
            $category->image = Str::startsWith($rawImage, ['http://', 'https://'])
                ? $rawImage
                : asset('storage/' . $rawImage);
        }
        $categories = Category::select('id', 'name')->with("descendants")->isParent()->get();
        $flattenedCategories = $this->flattenCategories($categories);
        return view('admin.categories.edit', [
            'category' => $category,
            'categories' => $flattenedCategories,
        ]);
    }

    public function update(CtaegoryStoreUpdateRequest $request, Category $category): RedirectResponse
    {
        // $category = Category::findOrFail($id);
        $data = $request->only('name', 'description', 'parent_id', 'image_url');

        if (!empty($data['image_url'])) {
            if ($category->image && !Str::startsWith($category->image, ['http://', 'https://'])) {
                ImageUploader::deleteImage($category->image);
            }
            $data['image'] = $data['image_url'];
        } elseif ($request->hasFile('image')) {
            if ($category->image && !Str::startsWith($category->image, ['http://', 'https://'])) {
                ImageUploader::deleteImage($category->image);
            }
            $data['image'] = ImageUploader::uploadImage($request->file('image'), 'categories');
        }

        unset($data['image_url']);
        $category->update($data);
        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy($id): RedirectResponse
    {
        $category = Category::findOrFail($id);
        if ($category->image && !Str::startsWith($category->image, ['http://', 'https://'])) {
            ImageUploader::deleteImage($category->image);
        }
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully.');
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

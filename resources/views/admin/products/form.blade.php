@csrf
<div class="grid gap-4 md:grid-cols-2">
    <div class="md:col-span-2">
        <label class="text-sm text-slate-600">Name</label>
        <input name="name" value="{{ old('name', $product->name ?? '') }}" class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
    </div>
    <div class="md:col-span-2">
        <label class="text-sm text-slate-600">Description</label>
        <textarea name="description" class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">{{ old('description', $product->description ?? '') }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="text-sm text-slate-600">Image URL</label>
        <input
            type="url"
            name="image_url"
            value="{{ old('image_url', $product->image_url ?? '') }}"
            placeholder="https://example.com/image.jpg"
            class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm"
        >
    </div>
    <div>
        <label class="text-sm text-slate-600">Brand</label>
        <select name="brand_id" class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
            <option value="">None</option>
            @foreach ($brands as $brand)
                <option value="{{ $brand->id }}" @selected(old('brand_id', $product->brand_id ?? '') == $brand->id)>{{ $brand->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="text-sm text-slate-600">Category</label>
        <select name="category_id" class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
            @foreach ($categories as $category)
                <option value="{{ $category['id'] }}" @selected(old('category_id', $product->category_id ?? '') == $category['id'])>{{ $category['path'] }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="text-sm text-slate-600">Price</label>
        <input name="price" value="{{ old('price', $product->price ?? '') }}" class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="text-sm text-slate-600">Quantity</label>
        <input name="quantity" value="{{ old('quantity', $product->quantity ?? '') }}" class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="text-sm text-slate-600">SKU</label>
        <input name="sku" value="{{ old('sku', $product->sku ?? '') }}" class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="text-sm text-slate-600">Barcode</label>
        <input name="barcode" value="{{ old('barcode', $product->barcode ?? '') }}" class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
    </div>
    <div class="md:col-span-2">
        <label class="text-sm text-slate-600">Status</label>
        <select name="status" class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
            <option value="published" @selected(old('status', $product->status ?? '') === 'published')>Published</option>
            <option value="draft" @selected(old('status', $product->status ?? '') === 'draft')>Draft</option>
        </select>
    </div>
</div>

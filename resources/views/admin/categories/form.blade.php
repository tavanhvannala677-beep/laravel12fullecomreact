@csrf
<div class="grid gap-4 md:grid-cols-2">
    <div>
        <label class="text-sm text-slate-600">Name</label>
        <input name="name" value="{{ old('name', $category->name ?? '') }}" class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="text-sm text-slate-600">Parent</label>
        <select name="parent_id" class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
            <option value="">None</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat['id'] }}" @selected(old('parent_id', $category->parent_id ?? '') == $cat['id'])>
                    {{ $cat['path'] }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-2">
        <label class="text-sm text-slate-600">Description</label>
        <textarea name="description" class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">{{ old('description', $category->description ?? '') }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="text-sm text-slate-600">Image</label>
        <input type="file" name="image" class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
    </div>
    <div class="md:col-span-2">
        <label class="text-sm text-slate-600">Image URL</label>
        <input
            type="url"
            name="image_url"
            value="{{ old('image_url', $category->image_url ?? '') }}"
            placeholder="https://example.com/image.jpg"
            class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm"
        >
    </div>
</div>

@csrf
<div class="grid gap-4">
    <div>
        <label class="text-sm text-slate-600">Name</label>
        <input name="name" value="{{ old('name', $brand->name ?? '') }}" class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="text-sm text-slate-600">Image</label>
        <input type="file" name="image" class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
    </div>
</div>

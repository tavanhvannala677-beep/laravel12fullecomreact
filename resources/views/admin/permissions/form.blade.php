@csrf
<div class="grid gap-4">
    <div>
        <label class="text-sm text-slate-600">Name</label>
        <input name="name" value="{{ old('name', $permission->name ?? '') }}" class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="text-sm text-slate-600">Label</label>
        <input name="label" value="{{ old('label', $permission->label ?? '') }}" class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
    </div>
</div>

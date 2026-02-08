@csrf
<div class="grid gap-4">
    <div>
        <label class="text-sm text-slate-600">Name</label>
        <input name="name" value="{{ old('name', $role->name ?? '') }}" class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="text-sm text-slate-600">Label</label>
        <input name="label" value="{{ old('label', $role->label ?? '') }}" class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="text-sm text-slate-600">Permissions</label>
        <div class="mt-2 grid gap-2 md:grid-cols-2">
            @foreach ($permissions as $permission)
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                        @checked(in_array($permission->id, $rolePermissions ?? []))>
                    {{ $permission->name }}
                </label>
            @endforeach
        </div>
    </div>
</div>

@extends('layouts.admin', ['title' => 'Edit User Permissions'])

@section('content')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Edit User Permissions</h1>
        <a href="{{ route('admin.users.index') }}" class="text-sm text-slate-600 hover:text-slate-900">Back</a>
    </div>

    <div class="mt-6 rounded-lg border border-slate-200 bg-white p-6">
        <div class="mb-6 text-sm text-slate-600">
            <div><span class="font-semibold text-slate-900">Name:</span> {{ $user->name }}</div>
            <div><span class="font-semibold text-slate-900">Email:</span> {{ $user->email }}</div>
            <div><span class="font-semibold text-slate-900">System Role:</span> {{ $user->role }}</div>
        </div>

        <form method="post" action="{{ route('admin.users.update', $user->id) }}">
            @csrf
            @method('PUT')

            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label class="text-sm font-semibold text-slate-700">Roles</label>
                    <div class="mt-3 grid gap-2">
                        @forelse ($roles as $role)
                            <label class="flex items-center gap-2 text-sm text-slate-600">
                                <input type="checkbox" name="roles[]" value="{{ $role->id }}"
                                    @checked($user->roles->contains($role->id))>
                                <span>{{ $role->label ?? $role->name }}</span>
                                <span class="text-xs text-slate-400">({{ $role->name }})</span>
                            </label>
                        @empty
                            <div class="text-sm text-slate-500">No roles yet. Create roles first.</div>
                        @endforelse
                    </div>
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-700">Direct Permissions</label>
                    <div class="mt-3 grid gap-2">
                        @forelse ($permissions as $permission)
                            <label class="flex items-center gap-2 text-sm text-slate-600">
                                <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                    @checked($user->permissions->contains($permission->id))>
                                <span>{{ $permission->label ?? $permission->name }}</span>
                                <span class="text-xs text-slate-400">({{ $permission->name }})</span>
                            </label>
                        @empty
                            <div class="text-sm text-slate-500">No permissions yet. Create permissions first.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="mt-6 flex items-center gap-3">
                <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white">Update</button>
                <span class="text-sm text-slate-500">Roles include their permissions automatically.</span>
            </div>
        </form>
    </div>
@endsection

@extends('layouts.admin', ['title' => 'Edit Role'])

@section('content')
    <h1 class="text-2xl font-semibold">Edit Role</h1>
    <form method="post" action="{{ route('admin.roles.update', $role->id) }}" class="mt-6 rounded-lg border border-slate-200 bg-white p-6">
        @method('PUT')
        @include('admin.roles.form', ['role' => $role, 'permissions' => $permissions, 'rolePermissions' => $role->permissions->pluck('id')->toArray()])
        <button class="mt-6 rounded-lg bg-slate-900 px-4 py-2 text-sm text-white">Update</button>
    </form>
@endsection

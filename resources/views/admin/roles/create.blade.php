@extends('layouts.admin', ['title' => 'Create Role'])

@section('content')
    <h1 class="text-2xl font-semibold">Create Role</h1>
    <form method="post" action="{{ route('admin.roles.store') }}" class="mt-6 rounded-lg border border-slate-200 bg-white p-6">
        @include('admin.roles.form', ['role' => new \App\Models\Role(), 'permissions' => $permissions, 'rolePermissions' => []])
        <button class="mt-6 rounded-lg bg-slate-900 px-4 py-2 text-sm text-white">Save</button>
    </form>
@endsection

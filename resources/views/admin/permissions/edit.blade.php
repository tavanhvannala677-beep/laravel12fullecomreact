@extends('layouts.admin', ['title' => 'Edit Permission'])

@section('content')
    <h1 class="text-2xl font-semibold">Edit Permission</h1>
    <form method="post" action="{{ route('admin.permissions.update', $permission->id) }}" class="mt-6 rounded-lg border border-slate-200 bg-white p-6">
        @method('PUT')
        @include('admin.permissions.form', ['permission' => $permission])
        <button class="mt-6 rounded-lg bg-slate-900 px-4 py-2 text-sm text-white">Update</button>
    </form>
@endsection

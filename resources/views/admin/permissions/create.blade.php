@extends('layouts.admin', ['title' => 'Create Permission'])

@section('content')
    <h1 class="text-2xl font-semibold">Create Permission</h1>
    <form method="post" action="{{ route('admin.permissions.store') }}" class="mt-6 rounded-lg border border-slate-200 bg-white p-6">
        @include('admin.permissions.form', ['permission' => new \App\Models\Permission()])
        <button class="mt-6 rounded-lg bg-slate-900 px-4 py-2 text-sm text-white">Save</button>
    </form>
@endsection

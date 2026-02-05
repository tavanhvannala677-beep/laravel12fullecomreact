@extends('layouts.admin', ['title' => 'Create Category'])

@section('content')
    <h1 class="text-2xl font-semibold">Create Category</h1>
    <form method="post" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data" class="mt-6 rounded-lg border border-slate-200 bg-white p-6">
        @include('admin.categories.form', ['category' => new \App\Models\Category()])
        <button class="mt-6 rounded-lg bg-slate-900 px-4 py-2 text-sm text-white">Save</button>
    </form>
@endsection

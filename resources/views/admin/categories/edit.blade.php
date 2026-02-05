@extends('layouts.admin', ['title' => 'Edit Category'])

@section('content')
    <h1 class="text-2xl font-semibold">Edit Category</h1>
    <form method="post" action="{{ route('admin.categories.update', $category->id) }}" enctype="multipart/form-data" class="mt-6 rounded-lg border border-slate-200 bg-white p-6">
        @method('PUT')
        @include('admin.categories.form', ['category' => $category])
        @if (!empty($category->image))
            <div class="mt-4 text-sm text-slate-600">
                Current image:
                <a href="{{ $category->image }}" target="_blank" class="text-slate-900 underline">Open</a>
            </div>
        @endif
        <button class="mt-6 rounded-lg bg-slate-900 px-4 py-2 text-sm text-white">Update</button>
    </form>
@endsection

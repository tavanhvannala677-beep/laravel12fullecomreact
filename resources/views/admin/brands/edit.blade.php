@extends('layouts.admin', ['title' => 'Edit Brand'])

@section('content')
    <h1 class="text-2xl font-semibold">Edit Brand</h1>
    <form method="post" action="{{ route('admin.brands.update', $brand->id) }}" enctype="multipart/form-data" class="mt-6 rounded-lg border border-slate-200 bg-white p-6">
        @method('PUT')
        @include('admin.brands.form', ['brand' => $brand])
        <button class="mt-6 rounded-lg bg-slate-900 px-4 py-2 text-sm text-white">Update</button>
    </form>
@endsection

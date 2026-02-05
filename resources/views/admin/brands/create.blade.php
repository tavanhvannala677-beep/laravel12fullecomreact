@extends('layouts.admin', ['title' => 'Create Brand'])

@section('content')
    <h1 class="text-2xl font-semibold">Create Brand</h1>
    <form method="post" action="{{ route('admin.brands.store') }}" enctype="multipart/form-data" class="mt-6 rounded-lg border border-slate-200 bg-white p-6">
        @include('admin.brands.form', ['brand' => new \App\Models\Brand()])
        <button class="mt-6 rounded-lg bg-slate-900 px-4 py-2 text-sm text-white">Save</button>
    </form>
@endsection

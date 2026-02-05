@extends('layouts.admin', ['title' => 'Categories'])

@section('content')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Categories</h1>
        <a href="{{ route('admin.categories.create') }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white">New Category</a>
    </div>
    <div class="mt-6 overflow-hidden rounded-lg border border-slate-200 bg-white">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-600">
                <tr>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Slug</th>
                    <th class="px-4 py-3">Parent</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr class="border-t border-slate-100">
                        <td class="px-4 py-3 font-medium">{{ $category->name }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $category->slug }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $category->parent_name ?? '-' }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.categories.edit', $category->id) }}" class="text-slate-600 hover:text-slate-900">Edit</a>
                            <form method="post" action="{{ route('admin.categories.destroy', $category->id) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button class="ml-3 text-red-600">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">
        {{ $categories->links() }}
    </div>
@endsection

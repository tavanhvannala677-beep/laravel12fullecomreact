@extends('layouts.admin', ['title' => 'Brands'])

@section('content')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Brands</h1>
        <a href="{{ route('admin.brands.create') }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white">New Brand</a>
    </div>
    <div class="mt-6 overflow-hidden rounded-lg border border-slate-200 bg-white">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-600">
                <tr>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Slug</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($brands as $brand)
                    <tr class="border-t border-slate-100">
                        <td class="px-4 py-3 font-medium">{{ $brand->name }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $brand->slug }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.brands.edit', $brand->id) }}" class="text-slate-600 hover:text-slate-900">Edit</a>
                            <form method="post" action="{{ route('admin.brands.destroy', $brand->id) }}" class="inline">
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
    <div class="mt-6">{{ $brands->links() }}</div>
@endsection

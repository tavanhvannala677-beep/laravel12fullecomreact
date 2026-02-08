@extends('layouts.admin', ['title' => 'Permissions'])

@section('content')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Permissions</h1>
        <a href="{{ route('admin.permissions.create') }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white">New Permission</a>
    </div>
    <div class="mt-6 overflow-hidden rounded-lg border border-slate-200 bg-white">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-600">
                <tr>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Label</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($permissions as $permission)
                    <tr class="border-t border-slate-100">
                        <td class="px-4 py-3 font-medium">{{ $permission->name }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $permission->label }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.permissions.edit', $permission->id) }}" class="text-slate-600">Edit</a>
                            <form method="post" action="{{ route('admin.permissions.destroy', $permission->id) }}" class="inline">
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
    <div class="mt-6">{{ $permissions->links() }}</div>
@endsection

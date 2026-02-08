@extends('layouts.admin', ['title' => 'Roles'])

@section('content')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Roles</h1>
        <a href="{{ route('admin.roles.create') }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white">New Role</a>
    </div>
    <div class="mt-6 overflow-hidden rounded-lg border border-slate-200 bg-white">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-600">
                <tr>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Label</th>
                    <th class="px-4 py-3">Users</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($roles as $role)
                    <tr class="border-t border-slate-100">
                        <td class="px-4 py-3 font-medium">{{ $role->name }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $role->label }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $role->users_count }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.roles.edit', $role->id) }}" class="text-slate-600">Edit</a>
                            <form method="post" action="{{ route('admin.roles.destroy', $role->id) }}" class="inline">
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
    <div class="mt-6">{{ $roles->links() }}</div>
@endsection

@extends('layouts.admin', ['title' => 'Users'])

@section('content')
    <h1 class="text-2xl font-semibold">Users</h1>
    <div class="mt-6 overflow-hidden rounded-lg border border-slate-200 bg-white">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-600">
                <tr>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Phone</th>
                    <th class="px-4 py-3">Roles</th>
                    <th class="px-4 py-3">Permissions</th>
                    <th class="px-4 py-3">Created</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr class="border-t border-slate-100">
                        <td class="px-4 py-3 font-medium">{{ $user->name }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $user->email }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $user->phone ?? '-' }}</td>
                        <td class="px-4 py-3 text-slate-500">
                            {{ $user->roles->pluck('name')->implode(', ') ?: '-' }}
                        </td>
                        <td class="px-4 py-3 text-slate-500">
                            {{ $user->permissions->pluck('name')->implode(', ') ?: '-' }}
                        </td>
                        <td class="px-4 py-3 text-slate-500">{{ $user->created_at->format('Y-m-d') }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="text-slate-600 hover:text-slate-900">Edit</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $users->links() }}</div>
@endsection

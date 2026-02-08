<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'Admin' }}</title>
        @vite(['resources/css/app.css'])
    </head>
    <body class="bg-slate-50 text-slate-900">
        <div class="min-h-screen lg:grid lg:grid-cols-[240px_1fr]">
            <aside class="border-r border-slate-200 bg-white p-6">
                <div class="text-lg font-semibold">Admin</div>
                <nav class="mt-6 space-y-2 text-sm">
                    <a class="block rounded-lg px-3 py-2 hover:bg-slate-100" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a class="block rounded-lg px-3 py-2 hover:bg-slate-100" href="{{ route('admin.products.index') }}">Products</a>
                    <a class="block rounded-lg px-3 py-2 hover:bg-slate-100" href="{{ route('admin.categories.index') }}">Categories</a>
                    <a class="block rounded-lg px-3 py-2 hover:bg-slate-100" href="{{ route('admin.brands.index') }}">Brands</a>
                    <a class="block rounded-lg px-3 py-2 hover:bg-slate-100" href="{{ route('admin.orders.index') }}">Orders</a>
                    <a class="block rounded-lg px-3 py-2 hover:bg-slate-100" href="{{ route('admin.users.index') }}">Users</a>
                    <a class="block rounded-lg px-3 py-2 hover:bg-slate-100" href="{{ route('admin.roles.index') }}">Roles</a>
                    <a class="block rounded-lg px-3 py-2 hover:bg-slate-100" href="{{ route('admin.permissions.index') }}">Permissions</a>
                </nav>
            </aside>
            <main class="p-8">
                @if (session('success'))
                    <div class="mb-6 rounded-lg bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="mb-6 rounded-lg bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </body>
</html>

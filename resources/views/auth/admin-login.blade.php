@extends('layouts.store', ['title' => 'Admin Login'])

@section('content')
    <div class="container mx-auto px-4 py-12">
        <div class="mx-auto max-w-md rounded-2xl bg-white/90 p-8 shadow">
            <h1 class="text-2xl font-semibold text-[#0b1220]">Admin Login</h1>
            <p class="mt-2 text-sm text-gray-600">Sign in as admin to manage the store.</p>
            <form method="post" action="{{ route('admin.login') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="text-sm text-gray-600">Email</label>
                    <input name="email" type="email" class="mt-2 w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                    @error('email')
                        <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label class="text-sm text-gray-600">Password</label>
                    <input name="password" type="password" class="mt-2 w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                </div>
                <button class="w-full rounded-full ecom-btn-primary px-4 py-3 text-sm font-semibold">Sign In</button>
            </form>
        </div>
    </div>
@endsection

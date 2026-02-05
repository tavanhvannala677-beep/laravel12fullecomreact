@extends('layouts.store', ['title' => 'Dashboard'])

@section('content')
    <div class="container mx-auto px-4 py-10">
        <h1 class="text-2xl font-semibold text-[#0b1220]">Dashboard</h1>
        <p class="mt-2 text-gray-600">Welcome back. Use the navigation to manage your orders and profile.</p>
        <div class="mt-6 flex flex-wrap gap-4">
            <a href="{{ route('orders.index') }}" class="rounded-full ecom-btn-primary px-4 py-2 text-sm font-semibold">My Orders</a>
            <a href="{{ route('cart.index') }}" class="rounded-full ecom-btn-secondary px-4 py-2 text-sm font-semibold">Cart</a>
        </div>
    </div>
@endsection

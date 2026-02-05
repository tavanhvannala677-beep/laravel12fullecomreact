@extends('layouts.store', ['title' => 'ShopMart'])

@section('content')
    <section class="px-4 py-16">
        <div class="container mx-auto grid items-center gap-12 lg:grid-cols-2">
            <div>
                <div class="mb-4 inline-flex items-center gap-2 rounded-full bg-white/70 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-[#ff7a59] shadow">
                    Crafted for everyday wins
                </div>
                <h1 class="text-4xl font-semibold leading-tight text-[#0b1220] md:text-5xl">
                    Curated essentials with bold pricing and fast delivery.
                </h1>
                <p class="mt-4 max-w-xl text-lg text-gray-600">
                    Discover fresh arrivals, special bundles, and seasonal drops across categories.
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('shop') }}" class="ecom-btn-primary rounded-full px-6 py-3 text-sm font-semibold">Start Shopping</a>
                    <a href="{{ route('orders.index') }}" class="ecom-btn-secondary rounded-full px-6 py-3 text-sm font-semibold">Track My Orders</a>
                </div>
            </div>
            <div class="relative">
                <div class="ecom-card rounded-[32px] p-8">
                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="rounded-2xl bg-[#0b1220] p-4 text-white">
                            <p class="text-xs uppercase tracking-[0.2em] text-orange-200">Flash</p>
                            <h3 class="mt-2 text-2xl font-semibold">Up to 50% off</h3>
                            <p class="mt-2 text-sm text-orange-100">Limited time bundles</p>
                            <a href="{{ route('shop') }}" class="mt-6 inline-flex text-sm text-orange-100 underline">Shop Deals</a>
                        </div>
                        <div class="rounded-2xl bg-white p-4 shadow-inner">
                            <p class="text-xs uppercase tracking-[0.2em] text-gray-500">New</p>
                            <h3 class="mt-2 text-xl font-semibold text-[#0b1220]">Smart picks</h3>
                            <p class="mt-2 text-sm text-gray-600">Top rated essentials, now live.</p>
                        </div>
                    </div>
                    <div class="mt-6 grid grid-cols-3 gap-4 text-center text-xs text-gray-500">
                        <div>
                            <p class="text-lg font-semibold text-[#0b1220]">24h</p>
                            Ship
                        </div>
                        <div>
                            <p class="text-lg font-semibold text-[#0b1220]">1k+</p>
                            Items
                        </div>
                        <div>
                            <p class="text-lg font-semibold text-[#0b1220]">4.8</p>
                            Reviews
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="px-4 pb-12">
        <div class="container mx-auto">
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-gray-500">Best sellers</p>
                    <h2 class="text-2xl font-semibold text-[#0b1220]">Customer favorites</h2>
                </div>
                <a href="{{ route('shop') }}" class="text-sm ecom-link">View all</a>
            </div>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($bestSellingProducts as $product)
                    <div class="group overflow-hidden rounded-2xl border border-white/60 bg-white/90 shadow-[0_18px_40px_rgba(15,23,42,0.08)]">
                        <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="h-56 w-full object-cover">
                        <div class="p-5">
                            <h3 class="text-lg font-semibold text-[#0b1220]">{{ $product['name'] }}</h3>
                            <p class="mt-2 text-sm text-gray-600">{{ $product['description'] ?? '' }}...</p>
                            <div class="mt-4 flex items-center justify-between">
                                <span class="text-lg font-semibold text-[#0f766e]">${{ $product['price'] }}</span>
                                <a href="{{ route('product.detail', $product['slug']) }}" class="text-sm font-semibold text-[#ff7a59]">View</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-4 rounded-2xl bg-white/80 p-6 text-center text-gray-600">No best sellers available.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="px-4 pb-12">
        <div class="container mx-auto">
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-gray-500">Special offers</p>
                    <h2 class="text-2xl font-semibold text-[#0b1220]">Limited drops</h2>
                </div>
                <a href="{{ route('shop') }}" class="text-sm ecom-link">Explore deals</a>
            </div>
            <div class="grid gap-6 md:grid-cols-2">
                @forelse ($specialOffers as $product)
                    <div class="ecom-card flex flex-col gap-4 rounded-2xl p-6 md:flex-row">
                        <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="h-40 w-full rounded-xl object-cover md:w-48">
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-[#0b1220]">{{ $product['name'] }}</h3>
                            <p class="mt-2 text-sm text-gray-600">{{ $product['description'] ?? '' }}...</p>
                            <div class="mt-4 flex items-center justify-between">
                                <span class="text-lg font-semibold text-[#0f766e]">${{ $product['price'] }}</span>
                                <a href="{{ route('product.detail', $product['slug']) }}" class="text-sm font-semibold text-[#ff7a59]">View details →</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl bg-white/80 p-6 text-center text-gray-600">No special offers available.</div>
                @endforelse
            </div>
        </div>
    </section>
@endsection

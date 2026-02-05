@extends('layouts.store', ['title' => 'Shop'])

@section('content')
    <div class="container mx-auto px-4 py-10">
        <div class="mb-8 grid gap-6 lg:grid-cols-[1fr_280px]">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-gray-500">Shop</p>
                <h1 class="text-3xl font-semibold text-[#0b1220]">Browse products</h1>
                <p class="mt-2 text-gray-600">Filter by category or search for something specific.</p>
            </div>
            <form class="ecom-card rounded-2xl p-4" method="get" action="{{ route('shop') }}">
                <label class="text-xs uppercase tracking-[0.2em] text-gray-500">Search</label>
                <input
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Search products..."
                    class="mt-2 w-full rounded-xl border border-gray-200 px-3 py-2 text-sm"
                />
                <label class="mt-4 block text-xs uppercase tracking-[0.2em] text-gray-500">Category</label>
                <select name="category" class="mt-2 w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected(($filters['category'] ?? '') === $category->slug)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <button class="mt-4 w-full rounded-full ecom-btn-primary px-4 py-2 text-sm font-semibold">Apply</button>
            </form>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($products as $product)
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
                <div class="col-span-4 rounded-2xl bg-white/80 p-6 text-center text-gray-600">No products found.</div>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $paginator->links() }}
        </div>
    </div>
@endsection

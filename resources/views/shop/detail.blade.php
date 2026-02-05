@extends('layouts.store', ['title' => $product['name'] ?? 'Product'])

@section('content')
    <div class="container mx-auto px-4 py-10">
        <div class="grid gap-10 lg:grid-cols-2">
            <div class="ecom-card rounded-2xl p-6">
                @if (!empty($product['image']))
                    <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="h-96 w-full rounded-xl object-cover">
                @else
                    <div class="flex h-96 w-full items-center justify-center rounded-xl bg-slate-100 text-sm text-slate-500">
                        No image
                    </div>
                @endif
                @if (!empty($product['images']))
                    <div class="mt-4 grid grid-cols-4 gap-2">
                        @foreach ($product['images'] as $image)
                            <img src="{{ $image['small'] }}" class="h-20 w-full rounded-lg object-cover" alt="">
                        @endforeach
                    </div>
                @endif
            </div>
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-gray-500">Product</p>
                <h1 class="mt-2 text-3xl font-semibold text-[#0b1220]">{{ $product['name'] }}</h1>
                <p class="mt-4 text-lg font-semibold text-[#0f766e]">${{ $product['price'] }}</p>
                <form class="mt-6 space-y-4" method="post" action="{{ route('cart.store', $product['id']) }}">
                    @csrf
                    @if (!empty($product['variationTypes']))
                        @foreach ($product['variationTypes'] as $type)
                            <div>
                                <label class="text-sm font-semibold text-gray-700">{{ $type['name'] }}</label>
                                <select name="option_ids[]" class="mt-2 w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                                    @foreach ($type['options'] as $option)
                                        <option value="{{ $option['id'] }}">{{ $option['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endforeach
                    @endif
                    <div>
                        <label class="text-sm font-semibold text-gray-700">Quantity</label>
                        <input type="number" name="quantity" min="1" value="1" class="mt-2 w-32 rounded-xl border border-gray-200 px-3 py-2 text-sm">
                    </div>
                    <button class="ecom-btn-primary rounded-full px-6 py-3 text-sm font-semibold">Add to Cart</button>
                </form>
                <div class="mt-8 text-sm text-gray-600">
                    <p>Secure checkout • Fast delivery • Easy returns</p>
                </div>
            </div>
        </div>

        <div class="mt-12">
            <h2 class="text-xl font-semibold text-[#0b1220]">Related products</h2>
            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($relatedProducts as $item)
                    <div class="group overflow-hidden rounded-2xl border border-white/60 bg-white/90 shadow-[0_18px_40px_rgba(15,23,42,0.08)]">
                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="h-48 w-full object-cover">
                        <div class="p-4">
                            <h3 class="text-base font-semibold text-[#0b1220]">{{ $item['name'] }}</h3>
                            <div class="mt-2 flex items-center justify-between">
                                <span class="text-sm font-semibold text-[#0f766e]">${{ $item['price'] }}</span>
                                <a href="{{ route('product.detail', $item['slug']) }}" class="text-xs text-[#ff7a59]">View</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection

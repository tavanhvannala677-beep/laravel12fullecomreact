@extends('layouts.store', ['title' => 'Cart'])

@section('content')
    <div class="container mx-auto px-4 py-10">
        <h1 class="text-2xl font-semibold text-[#0b1220]">Shopping Cart</h1>
        @if (empty($cartItems))
            <div class="mt-8 rounded-2xl bg-white/80 p-6 text-center text-gray-600">
                Your cart is empty.
            </div>
        @else
            <div class="mt-8 grid gap-8 lg:grid-cols-3">
                <div class="lg:col-span-2 space-y-4">
                    @foreach ($cartItems as $item)
                        <div class="ecom-card flex flex-col gap-4 rounded-2xl p-6 md:flex-row md:items-center">
                            <img src="{{ $item['image'] }}" class="h-24 w-24 rounded-xl object-cover" alt="{{ $item['name'] }}">
                            <div class="flex-1">
                                <h3 class="text-lg font-semibold text-[#0b1220]">{{ $item['name'] }}</h3>
                                <p class="text-sm text-gray-600">${{ $item['price'] }}</p>
                                @if (!empty($item['options']))
                                    <div class="mt-2 text-xs text-gray-500">
                                        @foreach ($item['options'] as $option)
                                            <span class="mr-2">{{ $option['type']['name'] }}: {{ $option['name'] }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            <div class="flex items-center gap-3">
                                <form method="post" action="{{ route('cart.update', $item['product_id']) }}">
                                    @csrf
                                    @method('PUT')
                                    @foreach ($item['option_ids'] as $opt)
                                        <input type="hidden" name="option_ids[]" value="{{ $opt }}">
                                    @endforeach
                                    <input type="number" name="quantity" min="1" value="{{ $item['quantity'] }}" class="w-20 rounded-xl border border-gray-200 px-3 py-2 text-sm">
                                    <button class="ml-2 rounded-full ecom-btn-secondary px-3 py-2 text-xs">Update</button>
                                </form>
                                <form method="post" action="{{ route('cart.delete', $item['product_id']) }}">
                                    @csrf
                                    @method('DELETE')
                                    @foreach ($item['option_ids'] as $opt)
                                        <input type="hidden" name="option_ids[]" value="{{ $opt }}">
                                    @endforeach
                                    <button class="text-xs text-red-600">Remove</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="ecom-card rounded-2xl p-6">
                    <h2 class="text-lg font-semibold text-[#0b1220]">Order Summary</h2>
                    <div class="mt-4 space-y-3 text-sm text-gray-600">
                        <div class="flex justify-between">
                            <span>Items</span>
                            <span>{{ $cartCount }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Total</span>
                            <span class="font-semibold text-[#0f766e]">${{ number_format($totalPrice, 2) }}</span>
                        </div>
                    </div>
                    <a href="{{ route('checkout') }}" class="mt-6 block rounded-full ecom-btn-primary px-4 py-3 text-center text-sm font-semibold">Checkout</a>
                </div>
            </div>
        @endif
    </div>
@endsection

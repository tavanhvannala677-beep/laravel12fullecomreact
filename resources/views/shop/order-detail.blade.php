@extends('layouts.store', ['title' => 'Order Detail'])

@section('content')
    <div class="container mx-auto px-4 py-10">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-semibold text-[#0b1220]">Order #{{ $order['order_number'] }}</h1>
            <a href="{{ route('orders.index') }}" class="text-sm text-gray-600 hover:text-orange-600">Back to orders</a>
        </div>

        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div class="ecom-card rounded-2xl p-6">
                <h2 class="text-lg font-semibold text-[#0b1220]">Order Info</h2>
                <div class="mt-3 space-y-2 text-sm text-gray-600">
                    <div>Status: {{ $order['status'] }}</div>
                    <div>Payment Status: {{ $order['payment_status'] }}</div>
                    <div>Payment Method: {{ $order['payment_method'] }}</div>
                    <div>Placed At: {{ $order['created_at'] }}</div>
                    @if ($order['tracking_number'])
                        <div>Tracking: {{ $order['tracking_number'] }}</div>
                    @endif
                </div>
            </div>
            <div class="ecom-card rounded-2xl p-6">
                <h2 class="text-lg font-semibold text-[#0b1220]">Shipping</h2>
                <div class="mt-3 text-sm text-gray-600">
                    <div>{{ $order['shipping_full_name'] }}</div>
                    <div>{{ $order['shipping_address'] }}</div>
                    <div>{{ $order['shipping_city'] }} {{ $order['shipping_state'] }} {{ $order['shipping_zip'] }}</div>
                    <div>{{ $order['shipping_country'] }}</div>
                </div>
            </div>
        </div>

        @if ($order['payment_method'] === 'bank_transfer' && $order['payment_status'] === 'pending')
            <div class="mt-6 ecom-card rounded-2xl p-6">
                <h2 class="text-lg font-semibold text-[#0b1220]">Upload Payment Slip</h2>
                <form class="mt-4" method="post" action="{{ route('orders.payment_slip', $order['id']) }}" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="payment_slip" class="text-sm">
                    <button class="ml-3 rounded-full ecom-btn-primary px-4 py-2 text-sm font-semibold">Upload</button>
                </form>
                @if ($order['payment_reference'])
                    <div class="mt-3 text-sm text-gray-600">Reference: {{ $order['payment_reference'] }}</div>
                @endif
                @if ($order['payment_slip_path'])
                    <div class="mt-3 text-sm">
                        <a href="/storage/{{ $order['payment_slip_path'] }}" target="_blank" class="text-orange-600">View uploaded slip</a>
                    </div>
                @endif
            </div>
        @endif

        <div class="mt-6 ecom-card rounded-2xl p-6">
            <h2 class="text-lg font-semibold text-[#0b1220]">Items</h2>
            <div class="mt-4 space-y-4">
                @foreach ($order['order_items'] as $item)
                    <div class="flex items-center gap-4 border-b pb-4">
                        <img src="{{ $item['product_image'] }}" alt="{{ $item['product_name'] }}" class="h-16 w-16 rounded-xl object-cover">
                        <div class="flex-1">
                            <p class="font-semibold text-[#0b1220]">{{ $item['product_name'] }}</p>
                            <p class="text-sm text-gray-600">Qty: {{ $item['quantity'] }}</p>
                        </div>
                        <div class="text-sm font-semibold text-[#0f766e]">${{ number_format($item['total_price'], 2) }}</div>
                    </div>
                @endforeach
            </div>
            <div class="mt-4 flex justify-end text-lg font-semibold text-[#0f766e]">
                Total: ${{ number_format($order['total_price'], 2) }}
            </div>
            <div class="mt-4">
                <a href="{{ route('orders.invoice', $order['id']) }}" class="text-sm text-orange-600 underline">View invoice</a>
            </div>
        </div>
    </div>
@endsection

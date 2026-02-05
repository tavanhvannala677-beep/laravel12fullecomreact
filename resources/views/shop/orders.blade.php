@extends('layouts.store', ['title' => 'My Orders'])

@section('content')
    <div class="container mx-auto px-4 py-10">
        <h1 class="text-2xl font-semibold text-[#0b1220]">My Orders</h1>
        <div class="mt-6 space-y-4">
            @forelse ($orders as $order)
                <div class="ecom-card flex flex-col gap-4 rounded-2xl p-6 md:flex-row md:items-center">
                    <div class="flex-1">
                        <p class="text-sm text-gray-500">Order #{{ $order['order_number'] }}</p>
                        <p class="mt-1 text-sm text-gray-600">{{ $order['created_at'] }}</p>
                        <div class="mt-2 flex flex-wrap gap-2 text-xs text-gray-600">
                            <span class="rounded-full bg-gray-100 px-2 py-1">Status: {{ $order['status'] }}</span>
                            <span class="rounded-full bg-gray-100 px-2 py-1">Payment: {{ $order['payment_status'] }}</span>
                            <span class="rounded-full bg-gray-100 px-2 py-1">Method: {{ $order['payment_method'] }}</span>
                        </div>
                    </div>
                    <div class="text-sm text-gray-600">Items: <span class="font-semibold">{{ $order['items_count'] }}</span></div>
                    <div class="text-lg font-semibold text-[#0f766e]">${{ number_format($order['total_price'], 2) }}</div>
                    <a href="{{ route('orders.show', $order['id']) }}" class="rounded-full ecom-btn-primary px-4 py-2 text-sm font-semibold">View</a>
                </div>
            @empty
                <div class="rounded-2xl bg-white/80 p-6 text-center text-gray-600">No orders yet.</div>
            @endforelse
        </div>
        <div class="mt-8">
            {{ $paginator->links() }}
        </div>
    </div>
@endsection

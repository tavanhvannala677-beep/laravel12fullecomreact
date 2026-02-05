@extends('layouts.store', ['title' => 'Order Complete'])

@section('content')
    <div class="container mx-auto px-4 py-10">
        <div class="rounded-2xl bg-white/90 p-8 text-center shadow">
            <h1 class="text-3xl font-semibold text-[#0b1220]">Thank you for your order!</h1>
            <p class="mt-2 text-gray-600">Order #{{ $order['order_number'] }} has been placed.</p>
            @if ($order['payment_method'] === 'bank_transfer' && $order['payment_status'] === 'pending')
                <a href="{{ route('orders.show', $order['id']) }}" class="mt-4 inline-flex text-sm text-orange-600 underline">
                    Upload payment slip to confirm
                </a>
            @endif
            <div class="mt-4">
                <a href="{{ route('orders.invoice', $order['id']) }}" class="text-sm text-orange-600 underline">
                    View invoice
                </a>
            </div>
        </div>
    </div>
@endsection

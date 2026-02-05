@extends('layouts.store', ['title' => 'Invoice'])

@section('content')
    <div class="container mx-auto px-4 py-10">
        <div class="ecom-card rounded-2xl p-8">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-semibold text-[#0b1220]">Invoice</h1>
                    <p class="mt-2 text-sm text-gray-600">Order #{{ $order->order_number }}</p>
                </div>
                <div class="text-sm text-gray-600">
                    <div>Status: {{ $order->status }}</div>
                    <div>Payment: {{ $order->payment_status }}</div>
                    <div>Date: {{ $order->created_at->format('Y-m-d H:i') }}</div>
                </div>
            </div>

            <div class="mt-8 grid gap-6 md:grid-cols-2">
                <div>
                    <h2 class="text-sm font-semibold uppercase tracking-[0.2em] text-gray-500">Bill To</h2>
                    <div class="mt-2 text-sm text-gray-700">
                        <div class="font-semibold">{{ $order->billing_full_name }}</div>
                        <div>{{ $order->billing_email }}</div>
                        <div>{{ $order->billing_address }}</div>
                        <div>{{ $order->billing_city }} {{ $order->billing_state }} {{ $order->billing_zip }}</div>
                        <div>{{ $order->billing_country }}</div>
                    </div>
                </div>
                <div>
                    <h2 class="text-sm font-semibold uppercase tracking-[0.2em] text-gray-500">Ship To</h2>
                    <div class="mt-2 text-sm text-gray-700">
                        <div class="font-semibold">{{ $order->shipping_full_name }}</div>
                        <div>{{ $order->shipping_address }}</div>
                        <div>{{ $order->shipping_city }} {{ $order->shipping_state }} {{ $order->shipping_zip }}</div>
                        <div>{{ $order->shipping_country }}</div>
                    </div>
                </div>
            </div>

            <div class="mt-8 overflow-hidden rounded-xl border border-slate-200">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-left text-slate-600">
                        <tr>
                            <th class="px-4 py-3">Item</th>
                            <th class="px-4 py-3">Qty</th>
                            <th class="px-4 py-3 text-right">Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->orderItems as $item)
                            <tr class="border-t border-slate-100">
                                <td class="px-4 py-3">{{ $item->product_name }}</td>
                                <td class="px-4 py-3">{{ $item->quantity }}</td>
                                <td class="px-4 py-3 text-right">${{ number_format($item->total_price, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6 flex justify-end">
                <div class="text-right text-sm text-gray-700">
                    <div>Subtotal: ${{ number_format($order->subtotal, 2) }}</div>
                    <div>Shipping: ${{ number_format($order->shipping_amount, 2) }}</div>
                    <div>Tax: ${{ number_format($order->tax_amount, 2) }}</div>
                    <div class="mt-2 text-lg font-semibold text-[#0f766e]">Total: ${{ number_format($order->total_price, 2) }}</div>
                </div>
            </div>

            <div class="mt-6">
                <a href="{{ route('orders.show', $order->id) }}" class="text-sm text-orange-600 underline">Back to order</a>
            </div>
        </div>
    </div>
@endsection

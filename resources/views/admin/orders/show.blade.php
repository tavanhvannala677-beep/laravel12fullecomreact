@extends('layouts.admin', ['title' => 'Order'])

@section('content')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Order #{{ $order['order_number'] }}</h1>
        <a href="{{ route('admin.orders.index') }}" class="text-sm text-slate-600">Back</a>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-lg border border-slate-200 bg-white p-6">
                <h2 class="text-lg font-semibold">Items</h2>
                <div class="mt-4 space-y-4">
                    @foreach ($order['order_items'] as $item)
                        <div class="flex items-center gap-4 border-b pb-4">
                            <img src="{{ $item['product_image'] }}" class="h-16 w-16 rounded-lg object-cover" alt="">
                            <div class="flex-1">
                                <p class="font-semibold">{{ $item['product_name'] }}</p>
                                <p class="text-sm text-slate-500">Qty: {{ $item['quantity'] }}</p>
                            </div>
                            <div class="text-sm font-semibold">${{ number_format($item['total_price'], 2) }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="rounded-lg border border-slate-200 bg-white p-6">
                <h2 class="text-lg font-semibold">Payment Slip</h2>
                @if ($order['payment_slip_path'])
                    <a href="/storage/{{ $order['payment_slip_path'] }}" target="_blank" class="text-slate-700 underline">View slip</a>
                @else
                    <p class="text-sm text-slate-500">No slip uploaded.</p>
                @endif
            </div>
        </div>
        <div class="space-y-6">
            <div class="rounded-lg border border-slate-200 bg-white p-6">
                <h2 class="text-lg font-semibold">Update Status</h2>
                <form method="post" action="{{ route('admin.orders.update', $order['id']) }}" class="mt-4 space-y-3">
                    @csrf
                    @method('PUT')
                    <label class="text-sm text-slate-600">Status</label>
                    <select name="status" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                        @foreach ($statuses as $key => $label)
                            <option value="{{ $key }}" @selected($order['status'] === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <label class="text-sm text-slate-600">Payment Status</label>
                    <select name="payment_status" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                        @foreach ($paymentStatuses as $key => $label)
                            <option value="{{ $key }}" @selected($order['payment_status'] === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <label class="text-sm text-slate-600">Tracking Number</label>
                    <input name="tracking_number" value="{{ $order['tracking_number'] }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                    <label class="text-sm text-slate-600">Admin Notes</label>
                    <textarea name="admin_notes" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">{{ $order['admin_notes'] }}</textarea>
                    <button class="w-full rounded-lg bg-slate-900 px-4 py-2 text-sm text-white">Update</button>
                </form>
            </div>
        </div>
    </div>
@endsection

@extends('layouts.admin', ['title' => 'Dashboard'])

@section('content')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Dashboard</h1>
        <a href="{{ route('admin.orders.index') }}" class="text-sm text-slate-600">View Orders</a>
    </div>

    <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-lg border border-slate-200 bg-white p-5">
            <p class="text-xs uppercase text-slate-500">Orders Today</p>
            <p class="mt-2 text-2xl font-semibold">{{ $ordersToday }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-5">
            <p class="text-xs uppercase text-slate-500">Revenue Today</p>
            <p class="mt-2 text-2xl font-semibold">${{ number_format($revenueToday, 2) }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-5">
            <p class="text-xs uppercase text-slate-500">New Customers</p>
            <p class="mt-2 text-2xl font-semibold">{{ $newCustomersToday }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-5">
            <p class="text-xs uppercase text-slate-500">Low Stock</p>
            <p class="mt-2 text-2xl font-semibold">{{ $lowStockCount }}</p>
        </div>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 rounded-lg border border-slate-200 bg-white p-6">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold">Sales (Last 7 Days)</h2>
                <span class="text-xs text-slate-500">Daily revenue</span>
            </div>
            @php
                $max = max($dailyTotals ?: [1]);
            @endphp
            <div class="mt-6 grid grid-cols-7 gap-3">
                @foreach ($dailyTotals as $i => $total)
                    @php
                        $height = $max > 0 ? max(8, intval(($total / $max) * 160)) : 8;
                    @endphp
                    <div class="flex flex-col items-center gap-2">
                        <div class="flex h-44 items-end">
                            <div class="w-8 rounded-full bg-slate-900" style="height: {{ $height }}px;"></div>
                        </div>
                        <span class="text-xs text-slate-500">{{ $labels[$i] }}</span>
                        <span class="text-[10px] text-slate-400">${{ number_format($total, 0) }}</span>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-6">
            <h2 class="text-lg font-semibold">Order Status</h2>
            @php
                $statusMap = [
                    'pending' => 'รออนุมัติ',
                    'pending_payment' => 'รอชำระเงิน',
                    'processing' => 'รอการจัดส่ง',
                    'shipped' => 'จัดส่งแล้ว',
                    'completed' => 'สำเร็จ',
                    'cancelled' => 'ยกเลิก',
                    'refunded' => 'คืนเงิน',
                ];
            @endphp
            <div class="mt-4 space-y-3 text-sm">
                @foreach ($statusMap as $key => $label)
                    <div class="flex items-center justify-between">
                        <span class="text-slate-600">{{ $label }}</span>
                        <span class="font-semibold">{{ $statusCounts[$key] ?? 0 }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="mt-8 rounded-lg border border-slate-200 bg-white p-6">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold">Recent Orders</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-slate-600">View all</a>
        </div>
        <div class="mt-4 overflow-hidden rounded-lg border border-slate-200">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Order</th>
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentOrders as $order)
                        <tr class="border-t border-slate-100">
                            <td class="px-4 py-3 font-medium">#{{ $order->order_number }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $order->billing_email }}</td>
                            <td class="px-4 py-3 text-slate-700">${{ number_format($order->total_price, 2) }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $statusMap[$order->status] ?? $order->status }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $order->created_at->format('Y-m-d') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

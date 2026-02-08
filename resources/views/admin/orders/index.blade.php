@extends('layouts.admin', ['title' => 'Orders'])

@section('content')
    <h1 class="text-2xl font-semibold">Orders</h1>
    <div class="mt-6 overflow-hidden rounded-lg border border-slate-200 bg-white">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-600">
                <tr>
                    <th class="px-4 py-3">Order</th>
                    <th class="px-4 py-3">Customer</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Payment</th>
                    <th class="px-4 py-3">Slip</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr class="border-t border-slate-100">
                        <td class="px-4 py-3 font-medium">#{{ $order['order_number'] }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $order['customer_email'] }}</td>
                        <td class="px-4 py-3 text-slate-700">${{ number_format($order['total_price'], 2) }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $order['created_at'] }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $order['status'] }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $order['payment_status'] }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $order['payment_slip'] }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.orders.show', $order['id']) }}" class="text-slate-600 hover:text-slate-900">View</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $paginator->links() }}</div>
@endsection

@extends('layouts.admin', ['title' => 'Order'])

@section('content')
    @php
        $statusLabels = [
            'pending' => 'รออนุมัติ',
            'pending_payment' => 'รอชำระเงิน',
            'paid' => 'ชำระเงินแล้ว',
            'processing' => 'รอการจัดส่ง',
            'shipped' => 'จัดส่งแล้ว',
            'completed' => 'สำเร็จ',
            'cancelled' => 'ยกเลิก',
            'refunded' => 'คืนเงิน',
        ];
        $paymentLabels = [
            'pending' => 'รอชำระเงิน',
            'paid' => 'ชำระเงินแล้ว',
            'failed' => 'ชำระเงินล้มเหลว',
            'refunded' => 'คืนเงิน',
        ];
    @endphp
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold">ออเดอร์ #{{ $order['order_number'] }}</h1>
        <a href="{{ route('admin.orders.index') }}" class="text-sm text-slate-600">ย้อนกลับ</a>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-lg border border-slate-200 bg-white p-6">
                <h2 class="text-lg font-semibold">รายการสินค้า</h2>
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
                <h2 class="text-lg font-semibold">สลิปการชำระเงิน</h2>
                @if ($order['payment_slip_path'])
                    <a href="/storage/{{ $order['payment_slip_path'] }}" target="_blank" class="text-slate-700 underline">ดูสลิป</a>
                @else
                    <p class="text-sm text-slate-500">ยังไม่มีสลิป</p>
                @endif
            </div>
        </div>
        <div class="space-y-6">
            <div class="rounded-lg border border-slate-200 bg-white p-6">
                <h2 class="text-lg font-semibold">อัปเดตสถานะ</h2>
                <form method="post" action="{{ route('admin.orders.update', $order['id']) }}" class="mt-4 space-y-3">
                    @csrf
                    @method('PUT')
                    <label class="text-sm text-slate-600">สถานะออเดอร์</label>
                    <select name="status" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                        @foreach ($statuses as $key => $label)
                            <option value="{{ $key }}" @selected($order['status'] === $key)>{{ $statusLabels[$key] ?? $label }}</option>
                        @endforeach
                    </select>
                    <label class="text-sm text-slate-600">สถานะการชำระเงิน</label>
                    <select name="payment_status" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                        @foreach ($paymentStatuses as $key => $label)
                            <option value="{{ $key }}" @selected($order['payment_status'] === $key)>{{ $paymentLabels[$key] ?? $label }}</option>
                        @endforeach
                    </select>
                    <label class="text-sm text-slate-600">เลขพัสดุ</label>
                    <input name="tracking_number" value="{{ $order['tracking_number'] }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                    <label class="text-sm text-slate-600">หมายเหตุผู้ดูแล</label>
                    <textarea name="admin_notes" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">{{ $order['admin_notes'] }}</textarea>
                    <button class="w-full rounded-lg bg-slate-900 px-4 py-2 text-sm text-white">บันทึก</button>
                </form>
            </div>
        </div>
    </div>
@endsection

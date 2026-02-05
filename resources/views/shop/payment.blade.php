@extends('layouts.store', ['title' => 'Payment'])

@section('content')
    <div class="container mx-auto px-4 py-10">
        <h1 class="text-2xl font-semibold text-[#0b1220]">Payment</h1>
        <form method="post" action="{{ route('payment.process') }}" class="mt-8 grid gap-8 lg:grid-cols-3">
            @csrf
            <div class="lg:col-span-2 space-y-6">
                <div class="ecom-card rounded-2xl p-6">
                    <h2 class="text-lg font-semibold text-[#0b1220]">Select Payment Method</h2>
                    <div class="mt-4 space-y-4 text-sm text-gray-600">
                        <label class="flex items-center gap-3">
                            <input type="radio" name="payment_method" value="card" checked>
                            Credit / Debit Card
                        </label>
                        <label class="flex items-center gap-3">
                            <input type="radio" name="payment_method" value="paypal">
                            PayPal
                        </label>
                        <label class="flex items-center gap-3">
                            <input type="radio" name="payment_method" value="apple-pay">
                            Apple Pay
                        </label>
                        <label class="flex items-center gap-3">
                            <input type="radio" name="payment_method" value="cod">
                            Cash on Delivery
                        </label>
                        <label class="flex flex-col gap-2">
                            <span class="flex items-center gap-3">
                                <input type="radio" name="payment_method" value="bank_transfer">
                                Bank Transfer
                            </span>
                            <input name="payment_reference" placeholder="Transfer reference (optional)" class="rounded-xl border border-gray-200 px-3 py-2 text-sm">
                        </label>
                    </div>
                </div>
            </div>
            <div class="ecom-card rounded-2xl p-6">
                <h2 class="text-lg font-semibold text-[#0b1220]">Summary</h2>
                <div class="mt-4 space-y-3 text-sm text-gray-600">
                    <div class="flex justify-between">
                        <span>Subtotal</span>
                        <span>${{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Total</span>
                        <span class="font-semibold text-[#0f766e]">${{ number_format($totalPrice, 2) }}</span>
                    </div>
                </div>
                <button class="mt-6 w-full rounded-full ecom-btn-primary px-4 py-3 text-sm font-semibold">Confirm Order</button>
            </div>
        </form>
    </div>
@endsection

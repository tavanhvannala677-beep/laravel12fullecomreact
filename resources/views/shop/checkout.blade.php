@extends('layouts.store', ['title' => 'Checkout'])

@section('content')
    <div class="container mx-auto px-4 py-10">
        <h1 class="text-2xl font-semibold text-[#0b1220]">Checkout</h1>
        @if ($errors->any())
            <div class="mt-4 rounded-xl bg-red-50 p-4 text-sm text-red-700">
                กรุณากรอกข้อมูลให้ครบถ้วนก่อนดำเนินการต่อ
            </div>
        @endif
        <form method="post" action="{{ route('checkout.process') }}" class="mt-8 grid gap-8 lg:grid-cols-3">
            @csrf
            <div class="lg:col-span-2 space-y-6">
                <div class="ecom-card rounded-2xl p-6">
                    <h2 class="text-lg font-semibold text-[#0b1220]">Billing Information</h2>
                    <div class="mt-4 grid gap-4 md:grid-cols-2">
                        <input name="first_name" required value="{{ $billingData['first_name'] ?? '' }}" placeholder="First name" class="rounded-xl border border-gray-200 px-3 py-2 text-sm">
                        <input name="last_name" required value="{{ $billingData['last_name'] ?? '' }}" placeholder="Last name" class="rounded-xl border border-gray-200 px-3 py-2 text-sm">
                        <input name="email" required value="{{ $billingData['email'] ?? '' }}" placeholder="Email" class="rounded-xl border border-gray-200 px-3 py-2 text-sm">
                        <input name="phone" required value="{{ $billingData['phone'] ?? '' }}" placeholder="Phone" class="rounded-xl border border-gray-200 px-3 py-2 text-sm">
                        <input name="address" required value="{{ $billingData['address'] ?? '' }}" placeholder="Address" class="rounded-xl border border-gray-200 px-3 py-2 text-sm md:col-span-2">
                        <input name="city" required value="{{ $billingData['city'] ?? '' }}" placeholder="City" class="rounded-xl border border-gray-200 px-3 py-2 text-sm">
                        <input name="state" required value="{{ $billingData['state'] ?? '' }}" placeholder="State" class="rounded-xl border border-gray-200 px-3 py-2 text-sm">
                        <input name="zip" required value="{{ $billingData['zip'] ?? '' }}" placeholder="ZIP" class="rounded-xl border border-gray-200 px-3 py-2 text-sm">
                        <input name="country" required value="{{ $billingData['country'] ?? '' }}" placeholder="Country" class="rounded-xl border border-gray-200 px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="ecom-card rounded-2xl p-6">
                    <h2 class="text-lg font-semibold text-[#0b1220]">Shipping Information</h2>
                    <div class="mt-4 grid gap-4 md:grid-cols-2">
                        <input name="shipping_first_name" value="{{ $shippingData['first_name'] ?? '' }}" placeholder="First name" class="rounded-xl border border-gray-200 px-3 py-2 text-sm">
                        <input name="shipping_last_name" value="{{ $shippingData['last_name'] ?? '' }}" placeholder="Last name" class="rounded-xl border border-gray-200 px-3 py-2 text-sm">
                        <input name="shipping_email" value="{{ $shippingData['email'] ?? '' }}" placeholder="Email" class="rounded-xl border border-gray-200 px-3 py-2 text-sm">
                        <input name="shipping_phone" value="{{ $shippingData['phone'] ?? '' }}" placeholder="Phone" class="rounded-xl border border-gray-200 px-3 py-2 text-sm">
                        <input name="shipping_address" value="{{ $shippingData['address'] ?? '' }}" placeholder="Address" class="rounded-xl border border-gray-200 px-3 py-2 text-sm md:col-span-2">
                        <input name="shipping_city" value="{{ $shippingData['city'] ?? '' }}" placeholder="City" class="rounded-xl border border-gray-200 px-3 py-2 text-sm">
                        <input name="shipping_state" value="{{ $shippingData['state'] ?? '' }}" placeholder="State" class="rounded-xl border border-gray-200 px-3 py-2 text-sm">
                        <input name="shipping_zip" value="{{ $shippingData['zip'] ?? '' }}" placeholder="ZIP" class="rounded-xl border border-gray-200 px-3 py-2 text-sm">
                        <input name="shipping_country" value="{{ $shippingData['country'] ?? '' }}" placeholder="Country" class="rounded-xl border border-gray-200 px-3 py-2 text-sm">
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
                <button class="mt-6 w-full rounded-full ecom-btn-primary px-4 py-3 text-sm font-semibold">Proceed to Payment</button>
            </div>
        </form>
    </div>
@endsection

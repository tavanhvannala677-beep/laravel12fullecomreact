@extends('layouts.store', ['title' => 'ล็อกอินแอดมิน'])

@section('content')
    <div class="container mx-auto px-4 py-12">
        <div class="mx-auto max-w-md rounded-2xl bg-white/90 p-8 shadow">
            <h1 class="text-2xl font-semibold text-[#0b1220]">ล็อกอินแอดมิน</h1>
            <p class="mt-2 text-sm text-gray-600">เข้าสู่ระบบเพื่อจัดการร้านค้า</p>
            <form method="post" action="{{ route('admin.login') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="text-sm text-gray-600">อีเมล</label>
                    <input name="email" type="email" class="mt-2 w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                    @error('email')
                        <div class="mt-1 text-xs text-red-600">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label class="text-sm text-gray-600">รหัสผ่าน</label>
                    <input name="password" type="password" class="mt-2 w-full rounded-xl border border-gray-200 px-3 py-2 text-sm">
                </div>
                <button class="w-full rounded-full ecom-btn-primary px-4 py-3 text-sm font-semibold">เข้าสู่ระบบ</button>
            </form>
        </div>
    </div>
@endsection

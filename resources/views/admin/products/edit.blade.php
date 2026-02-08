@extends('layouts.admin', ['title' => 'Edit Product'])

@section('content')
    <h1 class="text-2xl font-semibold">Edit Product</h1>
    <form method="post" action="{{ route('admin.products.update', $product->id) }}" class="mt-6 rounded-lg border border-slate-200 bg-white p-6">
        @method('PUT')
        @include('admin.products.form', ['product' => $product])
        @if (!empty($product->image_url))
            <div class="mt-4 text-sm text-slate-600">
                Current image:
                <a href="{{ $product->image_url }}" target="_blank" class="text-slate-900 underline">Open</a>
            </div>
        @endif
        <button class="mt-6 rounded-lg bg-slate-900 px-4 py-2 text-sm text-white">Update</button>
    </form>

    <div class="mt-6 rounded-lg border border-slate-200 bg-white p-6">
        <h2 class="text-sm font-semibold text-slate-700">ตัวเลือกสินค้า (สี/ไซส์)</h2>
        <p class="mt-2 text-sm text-slate-500">ต้องตั้ง Variation Types และ Variations ก่อน ถึงจะเห็นบนหน้าสินค้า</p>
        <div class="mt-4 flex flex-wrap gap-3">
            <a href="{{ route('admin.products.variation-types.index', $product->id) }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white">
                ตั้งค่า Variation Types
            </a>
            <a href="{{ route('admin.products.variations.index', $product->id) }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm text-slate-700">
                ตั้งค่า Variations (ราคา/สต็อก)
            </a>
        </div>
    </div>
@endsection

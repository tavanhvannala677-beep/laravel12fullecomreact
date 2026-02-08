@extends('layouts.store', ['title' => $product['name'] ?? 'Product'])

@section('content')
    <div class="container mx-auto px-4 py-10">
        <div class="grid gap-10 lg:grid-cols-2">
            <div class="ecom-card rounded-2xl p-6">
                @if (!empty($product['image']))
                    <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="h-96 w-full rounded-xl object-cover">
                @else
                    <div class="flex h-96 w-full items-center justify-center rounded-xl bg-slate-100 text-sm text-slate-500">
                        No image
                    </div>
                @endif
                @if (!empty($product['images']))
                    <div class="mt-4 grid grid-cols-4 gap-2">
                        @foreach ($product['images'] as $image)
                            <img src="{{ $image['small'] }}" class="h-20 w-full rounded-lg object-cover" alt="">
                        @endforeach
                    </div>
                @endif
            </div>
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-gray-500">Product</p>
                <h1 class="mt-2 text-3xl font-semibold text-[#0b1220]">{{ $product['name'] }}</h1>
                <p class="mt-4 text-lg font-semibold text-[#0f766e]">${{ $product['price'] }}</p>
                @if (!empty($product['description']))
                    <p class="mt-4 text-sm text-gray-600">{{ $product['description'] }}</p>
                @endif
                <form class="mt-6 space-y-4" method="post" action="{{ route('cart.store', $product['id']) }}">
                    @csrf
                    @if (!empty($product['variationTypes']))
                        @foreach ($product['variationTypes'] as $type)
                            @php
                                $selectedOption = old('option_ids.' . $type['id']);
                                $isImageType = ($type['type'] ?? '') === 'image';
                            @endphp
                            <div>
                                <label class="text-sm font-semibold text-gray-700">{{ $type['name'] }}</label>
                                <div class="mt-2 grid gap-2 {{ $isImageType ? 'grid-cols-4 sm:grid-cols-6' : 'grid-cols-2 sm:grid-cols-3' }}">
                                    @foreach ($type['options'] as $option)
                                        @php
                                            $optionImage = $option['images'][0]['small'] ?? null;
                                            $checked = $selectedOption ? (int) $selectedOption === (int) $option['id'] : $loop->first;
                                        @endphp
                                        <label class="group cursor-pointer">
                                            <input
                                                type="radio"
                                                name="option_ids[{{ $type['id'] }}]"
                                                value="{{ $option['id'] }}"
                                                class="peer sr-only"
                                                @checked($checked)
                                            >
                                            <div class="flex items-center justify-center rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 transition hover:border-orange-300 peer-checked:border-orange-500 peer-checked:ring-2 peer-checked:ring-orange-200">
                                                @if ($isImageType && $optionImage)
                                                    <img src="{{ $optionImage }}" alt="{{ $option['name'] }}" class="h-10 w-10 rounded-lg object-cover">
                                                @else
                                                    <span class="text-xs font-semibold">{{ $option['name'] }}</span>
                                                @endif
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    @endif
                    <div>
                        <label class="text-sm font-semibold text-gray-700">Quantity</label>
                        <input type="number" name="quantity" min="1" value="1" class="mt-2 w-32 rounded-xl border border-gray-200 px-3 py-2 text-sm">
                    </div>
                    <button class="ecom-btn-primary rounded-full px-6 py-3 text-sm font-semibold">Add to Cart</button>
                </form>
                <div class="mt-8 text-sm text-gray-600">
                    <p>Secure checkout • Fast delivery • Easy returns</p>
                </div>
            </div>
        </div>

        <div class="mt-12">
            <div class="ecom-card rounded-2xl p-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-xl font-semibold text-[#0b1220]">รีวิวจากผู้ซื้อ</h2>
                    @if ($averageRating)
                        <div class="text-sm text-gray-600">คะแนนเฉลี่ย {{ $averageRating }}/5</div>
                    @endif
                </div>

                @auth
                    <form method="post" action="{{ route('product.reviews.store', $product['id']) }}" class="mt-4 grid gap-3 md:grid-cols-[140px_1fr]">
                        @csrf
                        <select name="rating" class="rounded-xl border border-gray-200 px-3 py-2 text-sm">
                            <option value="">ให้คะแนน (ไม่บังคับ)</option>
                            <option value="5">5 ดาว</option>
                            <option value="4">4 ดาว</option>
                            <option value="3">3 ดาว</option>
                            <option value="2">2 ดาว</option>
                            <option value="1">1 ดาว</option>
                        </select>
                        <textarea name="comment" rows="3" placeholder="พิมพ์ความคิดเห็น..." class="rounded-xl border border-gray-200 px-3 py-2 text-sm" required>{{ old('comment') }}</textarea>
                        <div class="md:col-span-2">
                            <button class="rounded-full ecom-btn-primary px-5 py-2 text-sm font-semibold">ส่งรีวิว</button>
                        </div>
                    </form>
                @else
                    <div class="mt-4 text-sm text-gray-600">
                        กรุณา <a href="{{ route('login') }}" class="text-orange-600 underline">เข้าสู่ระบบ</a> เพื่อเขียนรีวิว
                    </div>
                @endauth

                <div class="mt-6 space-y-4">
                    @forelse ($reviews as $review)
                        <div class="rounded-xl border border-gray-100 bg-white p-4">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-semibold text-[#0b1220]">{{ $review->user->name ?? 'User' }}</p>
                                @if ($review->rating)
                                    <span class="text-xs text-orange-600">{{ $review->rating }}/5</span>
                                @endif
                            </div>
                            <p class="mt-2 text-sm text-gray-600">{{ $review->comment }}</p>
                            <p class="mt-2 text-xs text-gray-400">{{ $review->created_at->format('Y-m-d H:i') }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">ยังไม่มีรีวิว</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="mt-12">
            <h2 class="text-xl font-semibold text-[#0b1220]">Related products</h2>
            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($relatedProducts as $item)
                    <div class="group overflow-hidden rounded-2xl border border-white/60 bg-white/90 shadow-[0_18px_40px_rgba(15,23,42,0.08)]">
                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="h-48 w-full object-cover">
                        <div class="p-4">
                            <h3 class="text-base font-semibold text-[#0b1220]">{{ $item['name'] }}</h3>
                            <div class="mt-2 flex items-center justify-between">
                                <span class="text-sm font-semibold text-[#0f766e]">${{ $item['price'] }}</span>
                                <a href="{{ route('product.detail', $item['slug']) }}" class="text-xs text-[#ff7a59]">View</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection

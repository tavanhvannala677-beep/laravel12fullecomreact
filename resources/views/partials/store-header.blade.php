@php
    $cartCount = $cartCount ?? app(\App\Services\CartService::class)->getCartCount();
@endphp
<header class="relative z-20">
    <div class="bg-gradient-to-r from-[#ff6a1f] via-[#ff7a1a] to-[#ff9a3a] py-2 text-white">
        <div class="container mx-auto flex items-center justify-between px-4 text-sm">
            <div class="flex items-center gap-3">
                <span class="rounded-full bg-white/20 px-3 py-1 text-xs uppercase tracking-[0.2em]">sunshop</span>
            </div>
            <div class="flex items-center gap-4">
                <span>USD</span>
                <span>English</span>
            </div>
        </div>
    </div>
    <div class="sticky top-0 bg-white/90 shadow-sm backdrop-blur">
        <div class="container mx-auto flex items-center justify-between px-4 py-4">
            <a href="{{ route('home') }}" class="text-2xl font-semibold tracking-tight text-[#1a120b]">
                sun<span class="text-[#ff6a1f]">shop</span>
            </a>
            <div class="hidden w-full max-w-xl px-8 lg:block">
                <form action="{{ route('shop') }}" method="get" class="relative">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search for products..."
                        class="w-full rounded-full border border-orange-100 bg-white px-4 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-200"
                    />
                    <button class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500">Search</button>
                </form>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('cart.index') }}" class="text-sm text-gray-700 hover:text-orange-600">
                    Cart ({{ $cartCount }})
                </a>
                @auth
                    <a href="{{ route('orders.index') }}" class="text-sm text-gray-700 hover:text-orange-600">My Orders</a>
                    <form action="{{ route('logout') }}" method="post">
                        @csrf
                        <button class="text-sm text-gray-700 hover:text-orange-600">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm text-gray-700 hover:text-orange-600">Login</a>
                    <a href="{{ route('register') }}" class="text-sm text-gray-700 hover:text-orange-600">Register</a>
                @endauth
            </div>
        </div>
        <nav class="border-t border-gray-100 bg-white">
            <div class="container mx-auto flex items-center gap-6 px-4 py-3 text-sm text-gray-600">
                <a href="{{ route('home') }}" class="hover:text-orange-600">Home</a>
                <a href="{{ route('shop') }}" class="hover:text-orange-600">Shop</a>
                <a href="#" class="hover:text-orange-600">New Arrivals</a>
                <a href="#" class="hover:text-orange-600">Deals</a>
                <a href="#" class="hover:text-orange-600">Contact</a>
            </div>
        </nav>
    </div>
</header>

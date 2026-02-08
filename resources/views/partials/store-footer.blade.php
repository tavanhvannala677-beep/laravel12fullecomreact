<footer class="mt-16 bg-gradient-to-r from-[#ff6a1f] via-[#ff7a1a] to-[#ff9a3a] text-white">
    <div class="container mx-auto grid gap-8 px-4 py-12 md:grid-cols-3">
        <div>
            <h3 class="text-lg font-semibold">sunshop</h3>
            <p class="mt-3 text-sm text-white/70">Curated essentials, fast delivery, and an experience built around you.</p>
        </div>
        <div>
            <h4 class="text-sm font-semibold uppercase tracking-[0.2em] text-white/60">Quick links</h4>
            <div class="mt-3 space-y-2 text-sm text-white/70">
                <a href="{{ route('shop') }}" class="block hover:text-white">Shop</a>
                <a href="{{ route('orders.index') }}" class="block hover:text-white">Orders</a>
                <a href="{{ route('cart.index') }}" class="block hover:text-white">Cart</a>
            </div>
        </div>
        <div>
            <h4 class="text-sm font-semibold uppercase tracking-[0.2em] text-white/60">Support</h4>
            <div class="mt-3 space-y-2 text-sm text-white/70">
                <span class="block">support@sunshop.test</span>
                <span class="block">+66 80 000 0000</span>
            </div>
        </div>
    </div>
    <div class="border-t border-white/10 py-4 text-center text-xs text-white/60">
        © {{ date('Y') }} sunshop. All rights reserved.
    </div>
</footer>

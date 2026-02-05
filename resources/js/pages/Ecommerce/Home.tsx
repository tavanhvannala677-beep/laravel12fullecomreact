import EcomLayout from '@/layouts/ecom-layout'
import { Head, Link, usePage } from '@inertiajs/react'
import ProductCard from '@/components/ecommerce/ProductCard'

export default function Home() {
  const { bestSellingProducts, specialOffers, brands } = usePage().props as any

  return (
    <EcomLayout>
      <Head title="ShopMart" />
      <section className="relative overflow-hidden px-4 py-16">
        <div className="container mx-auto grid items-center gap-12 lg:grid-cols-2">
          <div>
            <div className="mb-4 inline-flex items-center gap-2 rounded-full bg-white/70 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-[#ff7a59] shadow">
              Crafted for everyday wins
            </div>
            <h1 className="text-4xl font-semibold leading-tight text-[#0b1220] md:text-5xl">
              Curated essentials with bold pricing and fast delivery.
            </h1>
            <p className="mt-4 max-w-xl text-lg text-gray-600">
              Discover fresh arrivals, special bundles, and seasonal drops across categories.
              Built for smooth shopping on any device.
            </p>
            <div className="mt-8 flex flex-wrap gap-4">
              <Link href={route('shop')} className="ecom-btn-primary rounded-full px-6 py-3 text-sm font-semibold">
                Start Shopping
              </Link>
              <Link
                href={route('orders.index')}
                className="ecom-btn-secondary rounded-full px-6 py-3 text-sm font-semibold"
              >
                Track My Orders
              </Link>
            </div>
            <div className="mt-8 flex items-center gap-6 text-sm text-gray-600">
              <div className="flex items-center gap-2">
                <span className="h-3 w-3 rounded-full bg-[#0f766e]"></span>
                Secure payments
              </div>
              <div className="flex items-center gap-2">
                <span className="h-3 w-3 rounded-full bg-[#ff7a59]"></span>
                Fast dispatch
              </div>
              <div className="flex items-center gap-2">
                <span className="h-3 w-3 rounded-full bg-[#1d4ed8]"></span>
                Easy returns
              </div>
            </div>
          </div>
          <div className="relative">
            <div className="ecom-card rounded-[32px] p-8">
              <div className="grid gap-4 md:grid-cols-2">
                <div className="rounded-2xl bg-[#0b1220] p-4 text-white">
                  <p className="text-xs uppercase tracking-[0.2em] text-orange-200">Flash</p>
                  <h3 className="mt-2 text-2xl font-semibold">Up to 50% off</h3>
                  <p className="mt-2 text-sm text-orange-100">Limited time bundles</p>
                  <Link href={route('shop')} className="mt-6 inline-flex text-sm text-orange-100 underline">
                    Shop Deals
                  </Link>
                </div>
                <div className="rounded-2xl bg-white p-4 shadow-inner">
                  <p className="text-xs uppercase tracking-[0.2em] text-gray-500">New</p>
                  <h3 className="mt-2 text-xl font-semibold text-[#0b1220]">Smart picks</h3>
                  <p className="mt-2 text-sm text-gray-600">Top rated essentials, now live.</p>
                </div>
              </div>
              <div className="mt-6 grid grid-cols-3 gap-4 text-center text-xs text-gray-500">
                <div>
                  <p className="text-lg font-semibold text-[#0b1220]">24h</p>
                  Ship
                </div>
                <div>
                  <p className="text-lg font-semibold text-[#0b1220]">1k+</p>
                  Items
                </div>
                <div>
                  <p className="text-lg font-semibold text-[#0b1220]">4.8</p>
                  Reviews
                </div>
              </div>
            </div>
            <div className="absolute -bottom-6 -left-6 hidden h-24 w-24 rounded-full bg-[#ff7a59]/20 blur-2xl lg:block"></div>
          </div>
        </div>
      </section>

      <section className="px-4 pb-12">
        <div className="container mx-auto">
          <div className="mb-8 flex items-center justify-between">
            <div>
              <p className="text-xs uppercase tracking-[0.2em] text-gray-500">Best sellers</p>
              <h2 className="text-2xl font-semibold text-[#0b1220]">Customer favorites</h2>
            </div>
            <Link href={route('shop')} className="text-sm ecom-link">
              View all
            </Link>
          </div>
          <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            {bestSellingProducts.length > 0 ? (
              bestSellingProducts.map((product: any) => (
                <ProductCard key={product.id} {...product} />
              ))
            ) : (
              <div className="col-span-4 rounded-2xl bg-white/80 p-6 text-center text-gray-600">
                No best sellers available right now.
              </div>
            )}
          </div>
        </div>
      </section>

      <section className="px-4 pb-12">
        <div className="container mx-auto">
          <div className="mb-8 flex items-center justify-between">
            <div>
              <p className="text-xs uppercase tracking-[0.2em] text-gray-500">Special offers</p>
              <h2 className="text-2xl font-semibold text-[#0b1220]">Limited drops</h2>
            </div>
            <Link href={route('shop')} className="text-sm ecom-link">
              Explore deals
            </Link>
          </div>
          <div className="grid gap-6 md:grid-cols-2">
            {specialOffers.length > 0 ? (
              specialOffers.map((product: any) => (
                <div key={product.id} className="ecom-card flex flex-col gap-4 rounded-2xl p-6 md:flex-row">
                  <img src={product.image} alt={product.name} className="h-40 w-full rounded-xl object-cover md:w-48" />
                  <div className="flex-1">
                    <p className="text-xs uppercase tracking-[0.2em] text-gray-500">Offer</p>
                    <h3 className="mt-2 text-lg font-semibold text-[#0b1220]">{product.name}</h3>
                    <p className="mt-2 text-sm text-gray-600">{product.description}...</p>
                    <div className="mt-4 flex items-center justify-between">
                      <span className="text-lg font-semibold text-[#0f766e]">${product.price}</span>
                      <Link
                        href={route('product.detail', { slug: product.slug })}
                        className="text-sm font-semibold text-[#ff7a59] hover:text-[#ff5a2f]"
                      >
                        View details →
                      </Link>
                    </div>
                  </div>
                </div>
              ))
            ) : (
              <div className="rounded-2xl bg-white/80 p-6 text-center text-gray-600">
                No special offers at the moment.
              </div>
            )}
          </div>
        </div>
      </section>

      <section className="px-4 pb-16">
        <div className="container mx-auto">
          <div className="mb-6 flex items-center justify-between">
            <div>
              <p className="text-xs uppercase tracking-[0.2em] text-gray-500">Trusted by</p>
              <h2 className="text-2xl font-semibold text-[#0b1220]">Popular brands</h2>
            </div>
          </div>
          <div className="grid gap-6 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-6">
            {brands.map((brand: any) => (
              <div key={brand.id} className="rounded-2xl bg-white/80 p-4 text-center shadow-sm">
                {brand.image && (
                  <img src={brand.image} alt={brand.name} className="mx-auto h-12 object-contain" />
                )}
                <p className="mt-2 text-sm font-semibold text-[#0b1220]">{brand.name}</p>
              </div>
            ))}
          </div>
        </div>
      </section>
    </EcomLayout>
  )
}

import EcomLayout from '@/layouts/ecom-layout'
import { Head, Link, router, usePage } from '@inertiajs/react'
import { useEffect, useState } from 'react'
import ProductCard from '@/components/ecommerce/ProductCard'

export default function ProductList() {
  const { products, categories, filters } = usePage().props as any
  const [search, setSearch] = useState(filters.search || '')
  const [category, setCategory] = useState(filters.category || '')

  useEffect(() => {
    setSearch(filters.search || '')
    setCategory(filters.category || '')
  }, [filters])

  const applyFilters = () => {
    router.get(route('shop'), { search, category }, { preserveScroll: true, preserveState: true })
  }

  return (
    <EcomLayout>
      <Head title="Shop" />
      <div className="container mx-auto px-4 py-10">
        <div className="mb-8 grid gap-6 lg:grid-cols-[1fr_280px]">
          <div>
            <p className="text-xs uppercase tracking-[0.2em] text-gray-500">Shop</p>
            <h1 className="text-3xl font-semibold text-[#0b1220]">Browse products</h1>
            <p className="mt-2 text-gray-600">
              Filter by category or search for something specific. Everything is kept fresh and
              ready to ship.
            </p>
          </div>
          <div className="ecom-card rounded-2xl p-4">
            <label className="text-xs uppercase tracking-[0.2em] text-gray-500">Search</label>
            <input
              value={search}
              onChange={(e) => setSearch(e.target.value)}
              placeholder="Search products..."
              className="mt-2 w-full rounded-xl border border-gray-200 px-3 py-2 text-sm"
            />
            <label className="mt-4 block text-xs uppercase tracking-[0.2em] text-gray-500">
              Category
            </label>
            <select
              value={category}
              onChange={(e) => setCategory(e.target.value)}
              className="mt-2 w-full rounded-xl border border-gray-200 px-3 py-2 text-sm"
            >
              <option value="">All categories</option>
              {categories.map((cat: any) => (
                <option key={cat.id} value={cat.slug}>
                  {cat.name}
                </option>
              ))}
            </select>
            <button
              onClick={applyFilters}
              className="mt-4 w-full rounded-full ecom-btn-primary px-4 py-2 text-sm font-semibold"
            >
              Apply
            </button>
          </div>
        </div>

        <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
          {products.data.length > 0 ? (
            products.data.map((product: any) => <ProductCard key={product.id} {...product} />)
          ) : (
            <div className="col-span-4 rounded-2xl bg-white/80 p-6 text-center text-gray-600">
              No products found.
            </div>
          )}
        </div>

        <div className="mt-10 flex items-center justify-center gap-2">
          {products.links.map((link: any, idx: number) => (
            <Link
              key={idx}
              href={link.url || '#'}
              className={`rounded-full px-4 py-2 text-sm ${
                link.active
                  ? 'bg-[#0b1220] text-white'
                  : 'bg-white/90 text-gray-700 hover:bg-white'
              }`}
              preserveScroll
            >
              <span dangerouslySetInnerHTML={{ __html: link.label }} />
            </Link>
          ))}
        </div>
      </div>
    </EcomLayout>
  )
}

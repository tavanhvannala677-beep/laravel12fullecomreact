import { ProductListItem } from '@/types'
import { router, useForm } from '@inertiajs/react'
import { Heart, ShoppingBag } from 'lucide-react'

const ProductCard = (product: ProductListItem) => {
  const form = useForm<{
    option_ids: Record<string, number>
    quantity: number
  }>({
    option_ids: {},
    quantity: 1,
  })

  const handleDetail = (slug: string) => {
    router.visit(route('product.detail', { slug }))
  }

  const addToCart = () => {
    form.post(route('cart.store', product.id), {
      preserveScroll: true,
      preserveState: true,
      onError: (err: any) => {
        console.log(err)
      },
    })
  }

  return (
    <div className="group overflow-hidden rounded-2xl border border-white/60 bg-white/90 shadow-[0_18px_40px_rgba(15,23,42,0.08)] transition hover:-translate-y-1 hover:shadow-[0_25px_50px_rgba(15,23,42,0.12)]">
      <div className="relative">
        <img src={product.image} alt="Product" className="h-64 w-full object-cover" />
        {product.isDiscount && (
          <div className="absolute top-4 right-4 rounded-full bg-[#ff7a59] px-3 py-1 text-xs font-semibold text-white shadow">
            -{product.discount}%
          </div>
        )}
        <div className="absolute inset-0 flex items-center justify-center bg-gradient-to-t from-black/50 via-black/10 to-transparent opacity-0 transition-opacity group-hover:opacity-100">
          <button
            onClick={addToCart}
            disabled={form.processing}
            className="mx-2 rounded-full bg-white/90 p-3 text-[#0b1220] shadow-sm transition hover:bg-[#ff7a59] hover:text-white"
          >
            <ShoppingBag className="h-5 w-5" />
          </button>
          <button className="mx-2 rounded-full bg-white/90 p-3 text-[#0b1220] shadow-sm transition hover:bg-[#0f766e] hover:text-white">
            <Heart className="h-5 w-5" />
          </button>
        </div>
      </div>
      <div className="p-5" onClick={() => handleDetail(product.slug)}>
        <p className="text-xs uppercase tracking-[0.2em] text-gray-500">ShopMart Pick</p>
        <h3 className="mb-2 text-lg font-semibold text-[#0b1220]">{product.name}</h3>
        <p className="mb-4 text-sm text-gray-600">{product.description}...</p>
        <div className="flex items-center justify-between">
          <div className="text-lg font-semibold text-[#0f766e]">${product.price}</div>
          <div className="flex items-center gap-1 text-xs text-gray-400">
            <span className="h-2 w-2 rounded-full bg-[#ff7a59]"></span>
            Limited
          </div>
        </div>
      </div>
    </div>
  )
}

export default ProductCard

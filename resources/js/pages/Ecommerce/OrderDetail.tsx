import EcomLayout from '@/layouts/ecom-layout'
import { Head, Link, useForm } from '@inertiajs/react'

interface OrderItem {
  id: number
  product_name: string
  product_image?: string
  quantity: number
  unit_price: number
  total_price: number
  variation_data?: Array<{
    name: string
    type: { name: string }
  }>
}

interface OrderDetailProps {
  order: {
    id: number
    order_number: string
    status: string
    payment_status: string
    payment_method: string
    payment_reference?: string | null
    payment_slip_path?: string | null
    total_price: number
    billing_full_name: string
    billing_email: string
    shipping_full_name?: string
    shipping_address?: string
    shipping_city?: string
    shipping_state?: string
    shipping_zip?: string
    shipping_country?: string
    tracking_number?: string | null
    created_at: string
    order_items: OrderItem[]
  }
}

export default function OrderDetail({ order }: OrderDetailProps) {
  const { data, setData, post, processing } = useForm({
    payment_slip: null as File | null,
  })

  const submitSlip = (e: React.FormEvent) => {
    e.preventDefault()
    post(route('orders.payment_slip', order.id), {
      forceFormData: true,
    })
  }

  const formatPrice = (price: number) => {
    return new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'USD',
    }).format(price)
  }

  return (
    <EcomLayout>
      <Head title={`Order #${order.order_number}`} />
      <div className="container mx-auto px-4 py-8">
        <div className="mb-6 flex items-center justify-between">
          <h1 className="text-2xl font-bold">Order #{order.order_number}</h1>
          <Link href={route('orders.index')} className="text-sm text-[#ff7a59] hover:underline">
            Back to orders
          </Link>
        </div>

        <div className="mb-6 grid grid-cols-1 gap-6 md:grid-cols-2">
          <div className="rounded-3xl ecom-card p-6">
            <h2 className="mb-3 text-lg font-semibold">Order Info</h2>
            <div className="space-y-2 text-sm text-gray-700">
              <div>Status: {order.status}</div>
              <div>Payment Status: {order.payment_status}</div>
              <div>Payment Method: {order.payment_method}</div>
              <div>Placed At: {order.created_at}</div>
              {order.tracking_number && <div>Tracking: {order.tracking_number}</div>}
            </div>
          </div>
          <div className="rounded-3xl ecom-card p-6">
            <h2 className="mb-3 text-lg font-semibold">Shipping</h2>
            <div className="text-sm text-gray-700">
              <div>{order.shipping_full_name}</div>
              <div>{order.shipping_address}</div>
              <div>
                {order.shipping_city} {order.shipping_state} {order.shipping_zip}
              </div>
              <div>{order.shipping_country}</div>
            </div>
          </div>
        </div>

        {order.payment_method === 'bank_transfer' && order.payment_status === 'pending' && (
          <div className="mb-6 rounded-3xl ecom-card p-6">
            <h2 className="mb-3 text-lg font-semibold">Upload Payment Slip</h2>
            <form onSubmit={submitSlip} className="space-y-4">
              <input
                type="file"
                accept=".jpg,.jpeg,.png,.pdf"
                onChange={(e) => setData('payment_slip', e.target.files?.[0] || null)}
              />
              <button
                type="submit"
                disabled={processing || !data.payment_slip}
                className="rounded-full ecom-btn-primary px-4 py-2 text-sm text-white disabled:opacity-50"
              >
                Upload
              </button>
            </form>
            {order.payment_reference && (
              <div className="mt-3 text-sm text-gray-600">
                Reference: {order.payment_reference}
              </div>
            )}
            {order.payment_slip_path && (
              <div className="mt-3 text-sm">
                <a
                  href={`/storage/${order.payment_slip_path}`}
                  target="_blank"
                  rel="noreferrer"
                  className="text-[#ff7a59] hover:underline"
                >
                  View uploaded slip
                </a>
              </div>
            )}
          </div>
        )}

        <div className="rounded-3xl ecom-card p-6">
          <h2 className="mb-4 text-lg font-semibold">Items</h2>
          <div className="space-y-4">
            {order.order_items.map((item) => (
              <div key={item.id} className="flex gap-4 border-b pb-4">
                <div className="h-16 w-16 rounded bg-gray-100">
                  {item.product_image && (
                    <img
                      src={item.product_image}
                      alt={item.product_name}
                      className="h-16 w-16 rounded object-cover"
                    />
                  )}
                </div>
                <div className="flex-1">
                  <div className="font-medium">{item.product_name}</div>
                  <div className="text-sm text-gray-600">Qty: {item.quantity}</div>
                  {item.variation_data && (
                    <div className="text-xs text-gray-500">
                      {item.variation_data.map((opt) => `${opt.type.name}: ${opt.name}`).join(', ')}
                    </div>
                  )}
                </div>
                <div className="text-sm font-semibold">{formatPrice(item.total_price)}</div>
              </div>
            ))}
          </div>
          <div className="mt-4 flex justify-end text-lg font-semibold">
            Total: {formatPrice(order.total_price)}
          </div>
        </div>
      </div>
    </EcomLayout>
  )
}

import EcomLayout from '@/layouts/ecom-layout'
import { Head, Link, usePage } from '@inertiajs/react'

interface OrderItem {
  id: number
  order_number: string
  status: string
  payment_status: string
  payment_method: string
  total_price: number
  items_count: number
  created_at: string
}

export default function Orders() {
  const { orders } = usePage().props as { orders: { data: OrderItem[] } }

  const formatPrice = (price: number) => {
    return new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'USD',
    }).format(price)
  }

  return (
    <EcomLayout>
      <Head title="My Orders" />
      <div className="container mx-auto px-4 py-8">
        <h1 className="mb-6 text-2xl font-bold">My Orders</h1>
        <div className="overflow-hidden rounded-3xl ecom-card">
          <div className="divide-y">
            {orders.data.length === 0 && (
              <div className="p-6 text-center text-gray-600">No orders yet.</div>
            )}
            {orders.data.map((order) => (
              <div key={order.id} className="flex flex-col gap-4 p-6 md:flex-row md:items-center">
                <div className="flex-1">
                  <div className="text-sm text-gray-500">Order #{order.order_number}</div>
                  <div className="mt-1 text-sm text-gray-600">{order.created_at}</div>
                  <div className="mt-2 flex flex-wrap gap-2 text-xs">
                    <span className="rounded-full bg-[#f1efe9] px-2 py-1 text-gray-700">
                      Status: {order.status}
                    </span>
                    <span className="rounded-full bg-[#f1efe9] px-2 py-1 text-gray-700">
                      Payment: {order.payment_status}
                    </span>
                    <span className="rounded-full bg-[#f1efe9] px-2 py-1 text-gray-700">
                      Method: {order.payment_method}
                    </span>
                  </div>
                </div>
                <div className="text-sm text-gray-600">
                  Items: <span className="font-medium">{order.items_count}</span>
                </div>
                <div className="text-lg font-semibold">{formatPrice(order.total_price)}</div>
                <div>
                  <Link
                    href={route('orders.show', order.id)}
                    className="rounded-full ecom-btn-primary px-4 py-2 text-sm text-white"
                  >
                    View
                  </Link>
                </div>
              </div>
            ))}
          </div>
        </div>
      </div>
    </EcomLayout>
  )
}

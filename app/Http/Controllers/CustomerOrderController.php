<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CustomerOrderController extends Controller
{
    public function index(Request $request)
    {
        $paginator = Order::withCount('orderItems')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->paginate(10)
            ->through(function (Order $order) {
                return [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'status' => $order->status,
                    'payment_status' => $order->payment_status,
                    'payment_method' => $order->payment_method,
                    'total_price' => $order->total_price,
                    'items_count' => $order->order_items_count,
                    'created_at' => $order->created_at->format('Y-m-d H:i'),
                ];
            });

        return view('shop.orders', [
            'orders' => $paginator->items(),
            'paginator' => $paginator,
        ]);
    }

    public function show(Request $request, Order $order)
    {
        if ($order->user_id !== $request->user()->id) {
            abort(403);
        }

        $order->load('orderItems');

        return view('shop.order-detail', [
            'order' => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'status' => $order->status,
                'payment_status' => $order->payment_status,
                'payment_method' => $order->payment_method,
                'payment_reference' => $order->payment_reference,
                'payment_slip_path' => $order->payment_slip_path,
                'total_price' => $order->total_price,
                'billing_full_name' => $order->billing_full_name,
                'billing_email' => $order->billing_email,
                'shipping_full_name' => $order->shipping_full_name,
                'shipping_address' => $order->shipping_address,
                'shipping_city' => $order->shipping_city,
                'shipping_state' => $order->shipping_state,
                'shipping_zip' => $order->shipping_zip,
                'shipping_country' => $order->shipping_country,
                'tracking_number' => $order->tracking_number,
                'created_at' => $order->created_at->format('Y-m-d H:i'),
                'order_items' => $order->orderItems->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'product_name' => $item->product_name,
                        'product_image' => $item->product_image,
                        'quantity' => $item->quantity,
                        'unit_price' => $item->unit_price,
                        'total_price' => $item->total_price,
                        'variation_data' => $item->variation_data,
                    ];
                }),
            ],
        ]);
    }

    public function uploadPaymentSlip(Request $request, Order $order)
    {
        if ($order->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($order->payment_method !== 'bank_transfer') {
            return back()->with('error', 'This order does not support payment slip uploads.');
        }

        $validated = $request->validate([
            'payment_slip' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        $path = Storage::disk('public')->putFile('payment-slips', $validated['payment_slip']);

        $order->update([
            'payment_slip_path' => $path,
            'payment_slip_uploaded_at' => now(),
            'payment_status' => 'pending',
            'status' => $order->status === 'pending' ? 'pending_payment' : $order->status,
        ]);

        return back()->with('success', 'Payment slip uploaded. Waiting for verification.');
    }

    public function invoice(Request $request, Order $order)
    {
        if ($order->user_id !== $request->user()->id) {
            abort(403);
        }

        $order->load('orderItems');

        return view('shop.invoice', [
            'order' => $order,
        ]);
    }
}

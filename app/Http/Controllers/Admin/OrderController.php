<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use App\Http\Resources\OrderResource;
use App\Services\InventoryService;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('perPage', 10);
        $search = $request->input('search', '');
        $sort = $request->input('sort', 'created_at');
        $direction = $request->input('direction', 'desc');
        $status = $request->input('status', '');
        $paymentStatus = $request->input('payment_status', '');

        $query = Order::with(['user', 'orderItems.product'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('order_number', 'like', '%' . $search . '%')
                        ->orWhere('billing_first_name', 'like', '%' . $search . '%')
                        ->orWhere('billing_last_name', 'like', '%' . $search . '%')
                        ->orWhere('billing_email', 'like', '%' . $search . '%')
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', '%' . $search . '%')
                                ->orWhere('email', 'like', '%' . $search . '%');
                        });
                });
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($paymentStatus, function ($query, $paymentStatus) {
                $query->where('payment_status', $paymentStatus);
            });

        if ($direction === 'desc') {
            $query->orderBy($sort, 'desc');
        } else {
            $query->orderBy($sort, 'asc');
        }

        $orders = $query->paginate($perPage)->withQueryString();

        // Transform the data for the frontend
        $orders->getCollection()->transform(function ($order) {
            $paymentSlipStatus = $order->payment_slip_path ? 'uploaded' : 'none';
            return [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'customer_name' => $order->billing_full_name,
                'customer_email' => $order->billing_email,
                'total_price' => $order->total_price,
                'status' => $order->status,
                'payment_status' => $order->payment_status,
                'payment_method' => $order->payment_method,
                'payment_slip' => $paymentSlipStatus,
                'created_at' => $order->created_at->format('Y-m-d H:i:s'),
                'items_count' => $order->orderItems->count(),
            ];
        });

        return view('admin.orders.index', [
            'orders' => $orders->items(),
            'paginator' => $orders,
        ]);
    }

    public function show(Order $order)
    {
        $order->load(['user', 'orderItems.product.brand', 'orderItems.product.category']);

        return view('admin.orders.show', [
            'order' => (new OrderResource($order))->resolve(),
            'statuses' => [
                'pending' => 'Pending',
                'pending_payment' => 'Pending Payment',
                'paid' => 'Paid',
                'processing' => 'Processing',
                'shipped' => 'Shipped',
                'completed' => 'Completed',
                'cancelled' => 'Cancelled',
                'refunded' => 'Refunded',
            ],
            'paymentStatuses' => [
                'pending' => 'Pending',
                'paid' => 'Paid',
                'failed' => 'Failed',
                'refunded' => 'Refunded',
            ],
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'status' => 'required|string|in:pending,pending_payment,paid,processing,shipped,completed,cancelled,refunded',
            'payment_status' => 'nullable|string|in:pending,paid,failed,refunded',
            'tracking_number' => 'nullable|string|max:255',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        try {
            $oldStatus = $order->status;
            $newStatus = $request->status;

            // Update order
            $order->update([
                'status' => $newStatus,
                'payment_status' => $request->payment_status ?? $order->payment_status,
                'tracking_number' => $request->tracking_number ?? $order->tracking_number,
                'admin_notes' => $request->admin_notes ?? $order->admin_notes,
            ]);

            // Update timestamps based on status
            if ($newStatus === 'shipped' && $oldStatus !== 'shipped') {
                $order->update(['shipped_at' => now()]);
            } elseif ($newStatus === 'completed' && $oldStatus !== 'completed') {
                $order->update(['delivered_at' => now()]);
            } elseif ($newStatus === 'cancelled' && $oldStatus !== 'cancelled') {
                $order->update(['cancelled_at' => now()]);
                app(InventoryService::class)->releaseFromOrderItems($order->orderItems);
            } elseif ($newStatus === 'refunded' && $oldStatus !== 'refunded') {
                $order->update(['refunded_at' => now()]);
                app(InventoryService::class)->releaseFromOrderItems($order->orderItems);
            }

            if ($request->payment_status === 'paid' && $order->paid_at === null) {
                $order->update([
                    'paid_at' => now(),
                    'payment_verified_at' => $order->payment_slip_path ? now() : $order->payment_verified_at,
                ]);
            }

            return redirect()->back()->with('success', 'Order updated successfully');
        } catch (\Exception $e) {
            Log::error('Order update failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to update order. Please try again.');
        }
    }

    public function destroy(Order $order): RedirectResponse
    {
        try {
            $order->delete();
            return redirect()->route('admin.orders.index')->with('success', 'Order deleted successfully');
        } catch (\Exception $e) {
            Log::error('Order deletion failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to delete order. Please try again.');
        }
    }
}

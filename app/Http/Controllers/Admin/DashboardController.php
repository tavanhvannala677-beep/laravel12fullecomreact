<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();

        $ordersToday = Order::whereDate('created_at', $today)->count();
        $revenueToday = Order::whereDate('created_at', $today)->sum('total_price');
        $newCustomersToday = User::where('role', 'user')->whereDate('created_at', $today)->count();
        $lowStockCount = Product::whereNotNull('quantity')->where('quantity', '<=', 5)->count();

        $labels = [];
        $dailyTotals = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labels[] = $date->format('M d');
            $dailyTotals[] = Order::whereDate('created_at', $date)->sum('total_price');
        }

        $statusCounts = Order::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $recentOrders = Order::select('id', 'order_number', 'billing_email', 'total_price', 'status', 'payment_status', 'created_at')
            ->orderByDesc('created_at')
            ->limit(8)
            ->get();

        return view('admin.dashboard', [
            'ordersToday' => $ordersToday,
            'revenueToday' => $revenueToday,
            'newCustomersToday' => $newCustomersToday,
            'lowStockCount' => $lowStockCount,
            'labels' => $labels,
            'dailyTotals' => $dailyTotals,
            'statusCounts' => $statusCounts,
            'recentOrders' => $recentOrders,
        ]);
    }
}

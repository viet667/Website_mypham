<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Thống kê tổng quan
        $stats = [
            'total_orders'   => Order::count(),
            'total_revenue'  => Order::where('status', 'delivered')->sum('total'),
            'total_products' => Product::count(),
            'total_users'    => User::where('role', 'customer')->count(),
        ];

        // Đơn hàng mới nhất
        $recentOrders = Order::with('user')
            ->latest()
            ->limit(10)
            ->get();

        // Doanh thu 7 ngày gần nhất
        $revenueChart = collect(range(6, 0))->map(function ($daysAgo) {
            $date = Carbon::now()->subDays($daysAgo);
            return [
                'date'    => $date->format('d/m'),
                'revenue' => Order::where('status', 'delivered')
                    ->whereDate('created_at', $date)
                    ->sum('total'),
            ];
        });

        return view('admin.dashboard', compact('stats', 'recentOrders', 'revenueChart'));
    }
}

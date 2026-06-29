<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $ordersCount = Order::count();
        $totalRevenue = Order::sum('total_price');

        return view('admin.dashboard.index', [
            'users' => User::count(),
            'products' => Product::count(),
            'categories' => Category::count(),
            'orders' => $ordersCount,
            'totalRevenue' => $totalRevenue,
            'pendingOrders' => Order::where('status', 'pending')->count(),
            'completedOrders' => Order::where('status', 'completed')->count(),
            'lowStockProducts' => Product::where('stock', '<=', 5)->count(),
            'recentOrders' => Order::with('user')->latest()->take(5)->get(),
            'topProducts' => Product::withSum('orderItems as sold_count', 'quantity')
                ->orderByDesc('sold_count')
                ->orderBy('products.name')
                ->take(5)
                ->get(),
            'orderStatusCounts' => Order::select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status'),
        ]);
    }
}

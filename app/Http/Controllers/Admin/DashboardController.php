<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->startOfDay();

        $stats = [
            'orders_today' => Order::where('created_at', '>=', $today)->count(),
            'revenue_today' => (float) Order::where('created_at', '>=', $today)
                ->where('status', '!=', 'cancelled')->sum('total'),
            'pending' => Order::where('status', 'pending')->count(),
            'products' => Product::count(),
            'out_of_stock' => Product::where('is_active', true)
                ->whereDoesntHave('variants', fn ($q) => $q->where('stock', '>', 0))
                ->where('stock', '<=', 0)->count(),
            'reviews_pending' => Review::where('is_approved', false)->count(),
            'total_revenue' => (float) Order::where('status', '!=', 'cancelled')->sum('total'),
        ];

        $recentOrders = Order::latest()->limit(8)->get();

        $lowStock = Product::with('variants')
            ->where('is_active', true)
            ->get()
            ->map(fn ($p) => ['product' => $p, 'stock' => $p->total_stock])
            ->filter(fn ($row) => $row['stock'] <= 3)
            ->take(8);

        $topProducts = OrderItem::selectRaw('product_name_ar, product_name_en, sum(quantity) as qty, sum(line_total) as revenue')
            ->groupBy('product_name_ar', 'product_name_en')
            ->orderByDesc('qty')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'lowStock', 'topProducts'));
    }
}

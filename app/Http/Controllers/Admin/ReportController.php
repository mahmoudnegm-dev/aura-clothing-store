<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

class ReportController extends Controller
{
    public function index()
    {
        $from = now()->subDays(29)->startOfDay();

        $daily = Order::selectRaw('date(created_at) as day, count(*) as orders, sum(total) as revenue')
            ->where('created_at', '>=', $from)
            ->where('status', '!=', 'cancelled')
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        $byStatus = Order::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $topProducts = OrderItem::selectRaw('product_name_ar, product_name_en, sum(quantity) as qty, sum(line_total) as revenue')
            ->groupBy('product_name_ar', 'product_name_en')
            ->orderByDesc('revenue')
            ->limit(10)
            ->get();

        $lowStock = Product::with('variants')->where('is_active', true)->get()
            ->map(fn ($p) => ['product' => $p, 'stock' => $p->total_stock])
            ->filter(fn ($row) => $row['stock'] <= 3)
            ->sortBy('stock')
            ->values();

        $totals = [
            'orders' => Order::where('status', '!=', 'cancelled')->count(),
            'revenue' => (float) Order::where('status', '!=', 'cancelled')->sum('total'),
            'avg_order' => (float) Order::where('status', '!=', 'cancelled')->avg('total'),
        ];

        return view('admin.reports', compact('daily', 'byStatus', 'topProducts', 'lowStock', 'totals'));
    }
}

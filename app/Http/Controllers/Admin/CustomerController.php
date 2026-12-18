<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $customers = Order::selectRaw('customer_name, customer_phone, customer_email, count(*) as orders_count, sum(total) as total_spent, max(created_at) as last_order_at')
            ->where('status', '!=', 'cancelled')
            ->when($q !== '', function ($query) use ($q) {
                $term = '%'.$q.'%';
                $query->where(fn ($w) => $w->where('customer_name', 'like', $term)
                    ->orWhere('customer_phone', 'like', $term));
            })
            ->groupBy('customer_name', 'customer_phone', 'customer_email')
            ->orderByDesc('last_order_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.customers.index', compact('customers', 'q'));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $q = trim((string) $request->query('q'));

        $orders = Order::withCount('items')
            ->when(in_array($status, Order::STATUSES, true), fn ($query) => $query->where('status', $status))
            ->when($q !== '', function ($query) use ($q) {
                $term = '%'.$q.'%';
                $query->where(fn ($w) => $w->where('order_number', 'like', $term)
                    ->orWhere('customer_name', 'like', $term)
                    ->orWhere('customer_phone', 'like', $term));
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $counts = Order::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.orders.index', compact('orders', 'status', 'q', 'counts'));
    }

    public function show(Order $order)
    {
        $order->load(['items', 'history']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Order::STATUSES)],
            'note' => ['nullable', 'string', 'max:200'],
        ]);

        if ($data['status'] === $order->status) {
            return back()->with('status', __('admin.orders.same_status'));
        }

        if ($order->status === 'cancelled' && $data['status'] !== 'cancelled') {
            return back()->with('error', __('admin.orders.cancelled_locked'));
        }

        $previous = $order->status;

        if ($data['status'] === 'cancelled' && $previous !== 'cancelled') {
            foreach ($order->items as $item) {
                if ($item->variant_id && ($variant = \App\Models\ProductVariant::find($item->variant_id))) {
                    $variant->increment('stock', $item->quantity);
                } elseif ($item->product_id && ($product = \App\Models\Product::find($item->product_id))) {
                    $product->increment('stock', $item->quantity);
                }
            }
        }

        $order->update(['status' => $data['status']]);
        $order->history()->create(['status' => $data['status'], 'note' => $data['note'] ?? null]);

        return back()->with('status', __('admin.orders.status_updated'));
    }
}

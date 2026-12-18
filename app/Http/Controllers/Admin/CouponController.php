<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::latest()->paginate(20);

        return view('admin.coupons.index', compact('coupons'));
    }

    public function create()
    {
        return view('admin.coupons.form', ['coupon' => new Coupon(['type' => 'percent', 'is_active' => true, 'min_order' => 0])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Coupon::create($data);

        return redirect()->route('admin.coupons.index')->with('status', __('admin.saved'));
    }

    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.form', compact('coupon'));
    }

    public function update(Request $request, Coupon $coupon)
    {
        $coupon->update($this->validated($request, $coupon));

        return redirect()->route('admin.coupons.index')->with('status', __('admin.saved'));
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();

        return redirect()->route('admin.coupons.index')->with('status', __('admin.deleted'));
    }

    protected function validated(Request $request, ?Coupon $coupon = null): array
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40', Rule::unique('coupons', 'code')->ignore($coupon?->id)],
            'type' => ['required', Rule::in(['percent', 'fixed'])],
            'value' => ['required', 'numeric', 'min:0.01', 'max:999999'],
            'min_order' => ['nullable', 'numeric', 'min:0', 'max:9999999'],
            'max_uses' => ['nullable', 'integer', 'min:1', 'max:1000000'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]);

        $data['code'] = strtoupper(trim($data['code']));
        $data['min_order'] = (float) ($data['min_order'] ?? 0);
        $data['max_uses'] = $data['max_uses'] ?? null;
        $data['is_active'] = $request->boolean('is_active');

        if ($data['type'] === 'percent' && (float) $data['value'] > 100) {
            abort(back()->withErrors(['value' => __('admin.coupons.percent_max')])->withInput());
        }

        return $data;
    }
}

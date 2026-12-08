<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\TourPackage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::query()
            ->with(['tourPackage:id,title', 'category:id,name'])
            ->latest()
            ->paginate(20);

        return view('admin.coupons.index', compact('coupons'));
    }

    public function create()
    {
        return view('admin.coupons.form', [
            'coupon' => new Coupon(['discount_type' => Coupon::TYPE_PERCENT, 'scope' => Coupon::SCOPE_ALL, 'is_active' => true]),
            'packages' => TourPackage::query()->where('is_active', true)->orderBy('title')->get(['id', 'title']),
            'categories' => Category::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Coupon::query()->create($data);

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon created.');
    }

    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.form', [
            'coupon' => $coupon,
            'packages' => TourPackage::query()->where('is_active', true)->orderBy('title')->get(['id', 'title']),
            'categories' => Category::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Coupon $coupon)
    {
        $coupon->update($this->validated($request, $coupon));

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon updated.');
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon deleted.');
    }

    private function validated(Request $request, ?Coupon $coupon = null): array
    {
        $data = $request->validate([
            'code' => [
                'required',
                'string',
                'max:40',
                Rule::unique('coupons', 'code')->ignore($coupon?->id),
            ],
            'title' => 'required|string|max:160',
            'description' => 'nullable|string|max:2000',
            'discount_type' => 'required|in:percent,fixed',
            'discount_value' => 'required|numeric|min:0.01',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'min_order_amount' => 'nullable|numeric|min:0',
            'scope' => 'required|in:all,package,category',
            'tour_package_id' => 'nullable|exists:tour_packages,id',
            'category_id' => 'nullable|exists:categories,id',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'usage_limit' => 'nullable|integer|min:1',
            'is_active' => 'nullable|boolean',
            'is_flash_sale' => 'nullable|boolean',
        ]);

        $data['code'] = Coupon::normalizeCode($data['code']);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_flash_sale'] = $request->boolean('is_flash_sale');
        $data['min_order_amount'] = (float) ($data['min_order_amount'] ?? 0);

        if ($data['scope'] !== Coupon::SCOPE_PACKAGE) {
            $data['tour_package_id'] = null;
        }
        if ($data['scope'] !== Coupon::SCOPE_CATEGORY) {
            $data['category_id'] = null;
        }

        if ($data['discount_type'] === Coupon::TYPE_FIXED) {
            $data['max_discount_amount'] = null;
        }

        return $data;
    }
}
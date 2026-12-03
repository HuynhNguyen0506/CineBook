<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pricing;
use Illuminate\Http\Request;

class PricingAdminController extends Controller
{
    public function index(Request $request)
    {
        $pricingRules = Pricing::orderByDesc('priority')->orderBy('name')->paginate(20);
        $editingRule = $request->filled('edit')
            ? Pricing::findOrFail($request->integer('edit'))
            : new Pricing(['day_type' => 'all', 'adjustment_type' => 'fixed', 'is_active' => true]);

        return view('admin.pricing.index', compact('pricingRules', 'editingRule'));
    }

    public function store(Request $request)
    {
        Pricing::create($this->validated($request));

        return redirect()->route('admin.pricing.index')->with('success', 'Đã thêm quy tắc giá.');
    }

    public function update(Request $request, Pricing $pricing)
    {
        $pricing->update($this->validated($request));

        return redirect()->route('admin.pricing.index')->with('success', 'Đã cập nhật quy tắc giá.');
    }

    public function destroy(Pricing $pricing)
    {
        $pricing->delete();

        return redirect()->route('admin.pricing.index')->with('success', 'Đã xóa quy tắc giá.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'seat_type' => 'nullable|in:standard,vip,couple',
            'day_type' => 'required|in:all,weekday,weekend',
            'start_time' => 'nullable|required_with:end_time|date_format:H:i',
            'end_time' => 'nullable|required_with:start_time|date_format:H:i',
            'adjustment_type' => 'required|in:fixed,percentage',
            'adjustment_value' => 'required|numeric|min:0|max:1000000',
            'priority' => 'required|integer|min:0|max:100000',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after_or_equal:valid_from',
            'is_active' => 'nullable|boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}

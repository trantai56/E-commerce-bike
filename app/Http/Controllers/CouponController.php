<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    // Danh sách mã giảm giá
    public function index()
    {
        $coupons = Coupon::orderBy('created_at','desc')->paginate(10);
        return view('admin.coupons.index', compact('coupons'));
    }

    // Form tạo
    public function create()
    {
        return view('admin.coupons.create');
    }

    // Lưu mã
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:coupons,code',
            'type' => 'required|in:percent,fixed',
            'discount' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
        ]);

        Coupon::create($request->all());
        return redirect()->route('admin.coupons.index')->with('success','Thêm mã thành công!');
    }

    // Form sửa
    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.edit', compact('coupon'));
    }

    // Update
    public function update(Request $request, Coupon $coupon)
    {
        $request->validate([
            'code' => 'required|unique:coupons,code,'.$coupon->id,
            'type' => 'required|in:percent,fixed',
            'discount' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
        ]);

        $coupon->update($request->all());
        return redirect()->route('admin.coupons.index')->with('success','Cập nhật thành công!');
    }

    // Xóa
    public function destroy(Coupon $coupon)
    {
        $coupon->delete();
        return back()->with('success','Xóa thành công!');
    }
}

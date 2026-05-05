<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coupon;

class AdminCouponController extends Controller
{
    public function getList()
    {
        $coupons = Coupon::orderBy('id', 'desc')->get();
        return view('admin.coupon.list', compact('coupons'));
    }

    public function getAdd()
    {
        return view('admin.coupon.add');
    }

    public function postAdd(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:coupons,code',
            'type' => 'required',
            'value' => 'required|numeric',
        ], [
            'code.unique' => 'Mã giảm giá này đã tồn tại'
        ]);

        Coupon::create($request->all());
        return redirect()->route('admin.getCouponList')->with('thongbao', 'Thêm mã giảm giá thành công');
    }

    public function getEdit($id)
    {
        $coupon = Coupon::find($id);
        return view('admin.coupon.edit', compact('coupon'));
    }

    public function postEdit(Request $request, $id)
    {
        $request->validate([
            'code' => 'required|unique:coupons,code,' . $id,
            'type' => 'required',
            'value' => 'required|numeric',
        ]);

        $coupon = Coupon::find($id);
        $coupon->update($request->all());
        return redirect()->route('admin.getCouponList')->with('thongbao', 'Cập nhật thành công');
    }

    public function getDelete($id)
    {
        Coupon::find($id)->delete();
        return redirect()->route('admin.getCouponList')->with('thongbao', 'Xóa thành công');
    }
}

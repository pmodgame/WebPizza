<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminSettingController extends Controller
{
    public function getShipping()
    {
        $shipping = DB::table('settings')->where('setting_key', 'shipping_fee')->first();
        return view('admin.setting.shipping', compact('shipping'));
    }

    public function postShipping(Request $request)
    {
        DB::table('settings')->where('setting_key', 'shipping_fee')->update([
            'setting_value' => $request->shipping_fee,
            'updated_at' => now()
        ]);
        return redirect()->back()->with('thongbao', 'Cập nhật phí vận chuyển thành công');
    }
}

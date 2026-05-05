<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShopPolicy;

class AdminPolicyController extends Controller
{
    public function getList()
    {
        $policies = ShopPolicy::all();
        return view('admin.policy.danhsach', compact('policies'));
    }

    public function getAdd()
    {
        return view('admin.policy.them');
    }

    public function postAdd(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required'
        ]);

        $policy = new ShopPolicy();
        $policy->title = $request->title;
        $policy->content = $request->content;
        $policy->save();

        return redirect()->route('admin.getPolicyList')->with('thongbao', 'Thêm thành công');
    }

    public function getEdit($id)
    {
        $policy = ShopPolicy::find($id);
        return view('admin.policy.sua', compact('policy'));
    }

    public function postEdit(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required'
        ]);

        $policy = ShopPolicy::find($id);
        $policy->title = $request->title;
        $policy->content = $request->content;
        $policy->save();

        return redirect()->route('admin.getPolicyList')->with('thongbao', 'Sửa thành công');
    }

    public function getDelete($id)
    {
        $policy = ShopPolicy::find($id);
        $policy->delete();

        return redirect()->route('admin.getPolicyList')->with('thongbao', 'Xóa thành công');
    }
}

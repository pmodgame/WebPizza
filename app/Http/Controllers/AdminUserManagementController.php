<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminUserManagementController extends Controller
{
    public function getUserList()
    {
        $users = User::orderBy('id', 'DESC')->get();
        return view('admin.user.user-list', compact('users'));
    }

    public function getUserEdit($id)
    {
        $user = User::find($id);
        return view('admin.user.user-edit', compact('user'));
    }

    public function postUserEdit(Request $req, $id)
    {
        $user = User::find($id);
        $user->level = $req->level;
        $user->save();
        return redirect()->route('admin.getUserList')->with('success', 'Cập nhật phân quyền thành công');
    }

    public function getUserDelete($id)
    {
        $user = User::find($id);
        $user->delete();
        return redirect()->back()->with('success', 'Xóa tài khoản thành công');
    }
}

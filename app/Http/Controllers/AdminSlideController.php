<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Slide;

class AdminSlideController extends Controller
{
    public function getList() {
        $slides = Slide::all();
        return view('admin.slide.list', compact('slides'));
    }

    public function getAdd() {
        return view('admin.slide.add');
    }

    public function postAdd(Request $request) {
        $slide = new Slide();
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('source/image/slide'), $name);
            $slide->image = $name;
        }
        $slide->link = $request->link ?? '';
        $slide->save();
        return redirect()->route('admin.getSlideList')->with('thongbao', 'Thêm thành công');
    }

    public function getEdit($id) {
        $slide = Slide::find($id);
        return view('admin.slide.edit', compact('slide'));
    }

    public function postEdit(Request $request, $id) {
        $slide = Slide::find($id);
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('source/image/slide'), $name);
            $slide->image = $name;
        }
        $slide->link = $request->link ?? '';
        $slide->save();
        return redirect()->route('admin.getSlideList')->with('thongbao', 'Sửa thành công');
    }

    public function getDelete($id) {
        Slide::find($id)->delete();
        return redirect()->route('admin.getSlideList')->with('thongbao', 'Xóa thành công');
    }
}

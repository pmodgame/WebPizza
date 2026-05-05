<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Category;

class CategoryController extends Controller
{
    public function getCateList()
    {
        $cates = Category::all();
        return view('admin.category.cate-list', compact('cates'));
    }

    public function getCateAdd()
    {
        return view('admin.category.cate-add');
    }

    public function postCateAdd(Request $request)
    {
        $category = new Category();
        $category->name = $request->name;
        $category->description = $request->description;
        $category->image = $request->image;
        $category->save();
        return redirect()->route('admin.getCateList');
    }

    public function getCateDelete($id)
    {
        $category = Category::find($id);
        if ($category) {
            $category->delete();
        }
        return redirect()->route('admin.getCateList');
    }

    public function getCateEdit($id)
    {
        $cate = Category::find($id);
        return view('admin.category.cate-edit', compact('cate'));
    }

    public function postCateEdit(Request $request, $id)
    {
        $category = Category::find($id);
        if ($category) {
            $category->name = $request->name;
            $category->description = $request->description;
            $category->image = $request->image;
            $category->save();
        }
        return redirect()->route('admin.getCateList');
    }
}

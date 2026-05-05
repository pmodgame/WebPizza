<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Str;

class AdminPostController extends Controller
{
    public function getList() {
        $posts = Post::orderBy('id', 'desc')->get();
        return view('admin.post.list', compact('posts'));
    }

    public function getAdd() {
        return view('admin.post.add');
    }

    public function postAdd(Request $request) {
        $post = new Post();
        $post->title = $request->title;
        $post->slug = Str::slug($request->title) . '-' . time();
        $post->summary = $request->summary;
        $post->content = $request->content;
        $post->type = $request->type ?? 'blog';
        $post->is_active = $request->is_active ?? 1;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('source/image/blog'), $name);
            $post->image = $name;
        }
        $post->save();
        return redirect()->route('admin.getPostList')->with('thongbao', 'Thêm thành công');
    }

    public function getEdit($id) {
        $post = Post::find($id);
        return view('admin.post.edit', compact('post'));
    }

    public function postEdit(Request $request, $id) {
        $post = Post::find($id);
        $post->title = $request->title;
        if($request->title != $post->title) {
            $post->slug = Str::slug($request->title) . '-' . time();
        }
        $post->summary = $request->summary;
        $post->content = $request->content;
        $post->type = $request->type ?? 'blog';
        $post->is_active = $request->is_active ?? 1;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('source/image/blog'), $name);
            $post->image = $name;
        }
        $post->save();
        return redirect()->route('admin.getPostList')->with('thongbao', 'Sửa thành công');
    }

    public function getDelete($id) {
        Post::find($id)->delete();
        return redirect()->route('admin.getPostList')->with('thongbao', 'Xóa thành công');
    }
}

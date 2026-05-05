<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\TypeProduct;

class AdminProductController extends Controller
{
    public function getProductList()
    {
        // Get all products, paginate them for better UI if many, but let's just get all or paginate by 20.
        $products = Product::orderBy('id', 'DESC')->get();
        return view('admin.product.product-list', compact('products'));
    }

    public function getProductAdd()
    {
        $types = TypeProduct::all();
        return view('admin.product.product-add', compact('types'));
    }

    public function postProductAdd(Request $request)
    {
        $product = new Product();
        $product->name = $request->name;
        $product->id_type = $request->id_type;
        $product->description = $request->description;
        $product->unit_price = $request->unit_price;
        $product->promotion_price = $request->promotion_price;
        $product->unit = $request->unit;
        $product->new = $request->new;
        
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('source/image/product'), $fileName);
            $product->image = $fileName;
        } else {
            $product->image = ''; // or default image
        }

        $product->save();
        return redirect()->route('admin.getProductList')->with('success', 'Thêm sản phẩm thành công');
    }

    public function getProductDelete($id)
    {
        $product = Product::find($id);
        if ($product) {
            $product->delete();
        }
        return redirect()->route('admin.getProductList')->with('success', 'Xóa sản phẩm thành công');
    }

    public function getProductEdit($id)
    {
        $product = Product::find($id);
        $types = TypeProduct::all();
        return view('admin.product.product-edit', compact('product', 'types'));
    }

    public function postProductEdit(Request $request, $id)
    {
        $product = Product::find($id);
        if ($product) {
            $product->name = $request->name;
            $product->id_type = $request->id_type;
            $product->description = $request->description;
            $product->unit_price = $request->unit_price;
            $product->promotion_price = $request->promotion_price;
            $product->unit = $request->unit;
            $product->new = $request->new;

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('source/image/product'), $fileName);
                $product->image = $fileName;
            }
            $product->save();
        }
        return redirect()->route('admin.getProductList')->with('success', 'Cập nhật sản phẩm thành công');
    }
}

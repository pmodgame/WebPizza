<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Slide;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\Bill;
use App\Models\BillDetail;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function getIndex(Request $request)
    {
        $slides = Slide::all();
        // Lấy danh sách 4 danh mục theo yêu cầu
        $new_products = Product::where('new', 1)->paginate(4);
        $top_products = Product::where('promotion_price', '<>', 0)->paginate(8);
        $suggested_products = Product::inRandomOrder()->limit(8)->get();

        $query = Product::query();
        $is_search = false;
        if ($request->has('s') && $request->s != '') {
            $query->where('name', 'like', '%' . $request->s . '%');
            $is_search = true;
        }
        $all_products = $query->paginate(12);

        return view('banhang.index', compact('slides', 'new_products', 'top_products', 'suggested_products', 'all_products', 'is_search'));
    }

    public function getDetail($id)
    {
        $product = Product::find($id);
        
        // Related products in the same category
        $related_products = Product::where('id_type', $product->id_type)->where('id', '<>', $product->id)->limit(3)->get();
        
        // Example logic for best sellers (or promotional products)
        $best_sellers = Product::where('promotion_price', '<>', 0)->inRandomOrder()->limit(4)->get();
        
        // New products for sidebar
        $new_products = Product::where('new', 1)->limit(4)->get();

        return view('banhang.product', compact('product', 'related_products', 'best_sellers', 'new_products'));
    }

    public function getChiTiet($sanpham_id){
        $sanpham = Product::find($sanpham_id);
        $product = $sanpham; // Gán qua $product để tái sử dụng view banhang.product
        
        $related_products = Product::where('id_type', $product->id_type)->where('id', '<>', $product->id)->limit(3)->get();
        $best_sellers = Product::where('promotion_price', '<>', 0)->inRandomOrder()->limit(4)->get();
        $new_products = Product::where('new', 1)->limit(4)->get();

        return view('banhang.product', compact('sanpham', 'product', 'related_products', 'best_sellers', 'new_products')); 
    }

    public function addToCart(Request $request,$id){
        $product=Product::find($id);
        $oldCart=Session('cart')?Session::get('cart'):null;
        $cart=new Cart($oldCart);
        $cart->add($product,$id);
        $request->session()->put('cart',$cart);
        return redirect()->back();
    }

    public function postAddToCartAjax(Request $request){
        $id = $request->id;
        $qty = $request->qty ? (int)$request->qty : 1;
        $size = $request->size ? $request->size : 'M';
        
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Product not found']);
        }
        
        $oldCart = Session::has('cart') ? Session::get('cart') : null;
        $cart = new Cart($oldCart);
        $cart->addMany($product, $id, $qty, $size);
        $request->session()->put('cart', $cart);
        
        return response()->json([
            'success' => true,
            'totalQty' => $cart->totalQty,
            'totalPrice' => number_format($cart->totalPrice),
            'cart_html' => view('banhang.partials.cart_header')->render(),
            'message' => 'Đã thêm sản phẩm vào giỏ hàng!'
        ]);
    }

    public function postBuyNowAjax(Request $request){
        $id = $request->id;
        $qty = $request->qty ? (int)$request->qty : 1;
        $size = $request->size ? $request->size : 'M';
        
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Product not found']);
        }

        // Xóa giỏ hàng hiện tại và tạo giỏ hàng mới chỉ với sản phẩm này
        $cart = new Cart(null);
        $cart->addMany($product, $id, $qty, $size);
        $request->session()->put('cart', $cart);
        
        return response()->json(['success' => true]);
    }


    public function getDelItemCart($id){
        $oldCart = Session::has('cart') ? Session::get('cart') : null;
        $cart = new Cart($oldCart);
        $cart->removeItem($id);
        
        if(count($cart->items) > 0){
            Session::put('cart', $cart);
        } else {
            Session::forget('cart');
        }
        return redirect()->back();
    }

    public function getContact()
    {
        return view('banhang.contacts');
    }

    public function getCart()
    {
        $oldCart = Session('cart') ? Session::get('cart') : null;
        $cart = new Cart($oldCart);
        return view('banhang.shopping_cart', ['product_cart' => $cart->items, 'totalPrice' => $cart->totalPrice, 'totalQty' => $cart->totalQty]);
    }

    public function updateCart(Request $req, $id)
    {
        $qty = $req->qty;
        $oldCart = Session::has('cart') ? Session::get('cart') : null;
        if(!$oldCart) return redirect()->back();

        $cart = new Cart($oldCart);
        if($qty > 0) {
            $cart->updateItem($id, $qty);
        } else {
            $cart->removeItem($id);
        }

        if(count($cart->items) > 0){
            Session::put('cart', $cart);
        } else {
            Session::forget('cart');
        }
        
        return redirect()->back()->with('success', 'Đã cập nhật giỏ hàng!');
    }

    public function updateCartAjax(Request $request)
    {
        $id = $request->id;
        $qty = (int)$request->qty;
        
        $oldCart = Session::has('cart') ? Session::get('cart') : null;
        if (!$oldCart) {
            return response()->json(['success' => false, 'message' => 'Giỏ hàng trống']);
        }

        $cart = new Cart($oldCart);
        if ($qty > 0) {
            $cart->updateItem($id, $qty);
        } else {
            $cart->removeItem($id);
        }

        if (count($cart->items) > 0) {
            Session::put('cart', $cart);
        } else {
            Session::forget('cart');
        }

        return response()->json([
            'success' => true,
            'totalQty' => $cart->totalQty,
            'totalPrice' => number_format($cart->totalPrice),
            'cart_html' => view('banhang.partials.cart_header')->render(),
            'message' => 'Cập nhật thành công!'
        ]);
    }

    public function getCheckout()
    {
        $oldCart = Session::has('cart') ? Session::get('cart') : null;
        $cart = new Cart($oldCart);
        
        $shipping = \Illuminate\Support\Facades\DB::table('settings')->where('setting_key', 'shipping_fee')->first();
        $shipping_fee = $shipping ? (int)$shipping->setting_value : 0;
        
        return view('banhang.checkout', [
            'productCarts' => $cart->items,
            'totalPrice' => $cart->totalPrice,
            'shipping_fee' => $shipping_fee
        ]);
    }

    public function checkCoupon(Request $request)
    {
        $code = $request->code;
        $totalPrice = (float)$request->totalPrice;

        $coupon = \App\Models\Coupon::where('code', $code)
                    ->where('status', 1)
                    ->where(function($query) {
                        $query->whereNull('expiry_date')->orWhere('expiry_date', '>=', date('Y-m-d'));
                    })
                    ->first();

        if (!$coupon) {
            return response()->json(['success' => false, 'message' => 'Mã giảm giá không tồn tại hoặc đã hết hạn']);
        }

        if ($coupon->quantity <= 0) {
            return response()->json(['success' => false, 'message' => 'Mã giảm giá đã hết lượt sử dụng']);
        }

        $discount = 0;
        if ($coupon->type == 'percent') {
            $discount = ($totalPrice * $coupon->value) / 100;
        } else {
            $discount = $coupon->value;
        }

        return response()->json([
            'success' => true,
            'discount' => $discount,
            'discount_fmt' => number_format($discount) . ' đ',
            'message' => 'Áp dụng mã giảm giá thành công!'
        ]);
    }

    public function postCheckout(Request $request){
    
        $cart=Session::get('cart');
        $customer=new Customer();
        $customer->name=$request->input('name');
        $customer->gender=$request->input('gender');
        $customer->email=$request->input('email');
        $customer->address=$request->input('address');
        $customer->phone_number=$request->input('phone_number');
        $customer->note=$request->input('notes');
        if(Auth::check()){
            $customer->id_user = Auth::user()->id;
        }
        $customer->save();

        $bill=new Bill();
        $bill->id_customer=$customer->id;
        $bill->date_order=date('Y-m-d');
        
        // Tính toán tổng tiền cuối cùng
        $subtotal = $cart->totalPrice;
        $discount = (float)$request->input('discount_amount', 0);
        $shipping_fee = (float)$request->input('shipping_fee', 0);
        $bill->total = ($subtotal - $discount) + $shipping_fee;
        
        $bill->discount = $discount;
        $bill->shipping_fee = $shipping_fee;
        $bill->coupon_code = $request->input('coupon_code');
        
        $bill->payment=$request->input('payment_method');
        $bill->note=$request->input('notes');
        $bill->save();

        // Trừ số lượng mã giảm giá nếu có
        if ($bill->coupon_code) {
            \App\Models\Coupon::where('code', $bill->coupon_code)->decrement('quantity');
        }

        foreach($cart->items as $key=>$value)
        {
            $bill_detail=new BillDetail();
            $bill_detail->id_bill=$bill->id;
            $bill_detail->id_product=$value['item']->id;
            $bill_detail->quantity=$value['qty'];
            $bill_detail->unit_price=$value['price']/$value['qty'];
            $bill_detail->save();
        }
        Session::forget('cart');

        // Gửi Email thông báo đặt hàng thành công
        try {
            $subject = "Xác nhận đơn hàng #" . $bill->id . " - Pizza PMOD";
            $message = "Cảm ơn bạn đã đặt hàng tại Pizza PMOD! Đơn hàng của bạn đã được tiếp nhận và đang chờ xử lý.";
            \Illuminate\Support\Facades\Mail::to($customer->email)->send(new \App\Mail\OrderMail($bill, $subject, $message));
        } catch (\Exception $e) {
            \Log::error("Lỗi gửi mail đặt hàng: " . $e->getMessage());
        }

        return redirect()->back()->with('success','Đặt hàng thành công. Vui lòng kiểm tra email của bạn!');

    }

    public function getSignin()
    {
        return view('banhang.signup');
    }

    public function postSignin(Request $req)
    {
        $validated = $req->validate(
            [
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:6|max:20',
                'fullname' => 'required',
                'repassword' => 'required|same:password'
            ],
            [
                'email.required' => 'Vui lòng nhập email',
                'email.email' => 'Không đúng định dạng email',
                'email.unique' => 'Email đã có người sử dụng',
                'password.required' => 'Vui lòng nhập mật khẩu',
                'repassword.same' => 'Mật khẩu không giống nhau',
                'password.min' => 'Mật khẩu ít nhất 6 ký tự'
            ]
        );

        $user = new User();
        $user->full_name = $req->fullname;
        $user->email = $req->email;
        $user->password = Hash::make($req->password);
        $user->phone = $req->phone;
        $user->address = $req->address;
        $user->level = 3;  // level=1: admin; level=2:kỹ thuật; level=3: khách hàng
        $user->save();
        return redirect()->back()->with('success', 'Tạo tài khoản thành công');
    }

    public function getLogin()
    {
        return view('banhang.login');
    }

    public function postLogin(Request $req)
    {
        $req->validate(
            [
                'email' => 'required|email',
                'password' => 'required|min:6|max:20'
            ],
            [
                'email.required' => 'Vui lòng nhập email',
                'email.email' => 'Không đúng định dạng email',
                'password.required' => 'Vui lòng nhập mật khẩu',
                'password.min' => 'Mật khẩu ít nhất 6 ký tự'
            ]
        );
        $credentials = ['email' => $req->email, 'password' => $req->password];
        if (Auth::attempt($credentials)) {
            return redirect()->route('banhang.home')->with(['flag' => 'success', 'message' => 'Đăng nhập thành công']);
        } else {
            return redirect()->back()->with(['flag' => 'danger', 'message' => 'Đăng nhập không thành công']);
        }
    }

    public function getLogout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('banhang.home');
    }

    public function getProductType($type = null)
    {
        $loai_sp = \App\Models\TypeProduct::all();
        if ($type == null) {
            $loai_hien_tai = $loai_sp->first();
        } else {
            $loai_hien_tai = \App\Models\TypeProduct::find($type);
        }
        if (!$loai_hien_tai) {
            $loai_hien_tai = $loai_sp->first();
        }
        
        // Products by category
        $sp_theoloai = Product::where('id_type', $loai_hien_tai->id)->paginate(9);
        // Products from other categories (suggested)
        $sp_khac = Product::where('id_type', '<>', $loai_hien_tai->id)->inRandomOrder()->paginate(6);

        return view('banhang.product_type', compact('sp_theoloai', 'sp_khac', 'loai_sp', 'loai_hien_tai'));
    }

    public function getPricing()
    {
        return view('banhang.pricing');
    }

    public function getMyOrders()
    {
        if(!Auth::check()) return redirect()->route('getlogin');
        $orders = Bill::whereHas('customer', function($q) {
            $q->where('id_user', Auth::user()->id);
        })->orderBy('id', 'DESC')->get();
        return view('banhang.my_orders', compact('orders'));
    }

    public function cancelOrder($id)
    {
        if(!Auth::check()) return redirect()->route('getlogin');
        
        $bill = Bill::where('id', $id)->whereHas('customer', function($q) {
            $q->where('id_user', Auth::user()->id);
        })->first();

        if($bill && ($bill->status == 'Mới' || $bill->status == 'new')) {
            $bill->status = 'Đã hủy';
            $bill->save();
            return redirect()->back()->with('success', 'Đã hủy đơn hàng thành công!');
        }

        return redirect()->back()->with('error', 'Không thể hủy đơn hàng này!');
    }

    public function deleteOrder($id)
    {
        if(!Auth::check()) return redirect()->route('getlogin');
        
        $bill = Bill::where('id', $id)->whereHas('customer', function($q) {
            $q->where('id_user', Auth::user()->id);
        })->first();

        // Chỉ xóa được đơn đã hủy hoặc đã giao
        if($bill && ($bill->status != 'Mới' && $bill->status != 'new' && $bill->status != 'Đang giao')) {
            $bill->delete();
            return redirect()->back()->with('success', 'Đã xóa đơn hàng khỏi danh sách!');
        }

        return redirect()->back()->with('error', 'Không thể xóa đơn hàng này!');
    }

    public function getProfile()
    {
        if(!Auth::check()) return redirect()->route('getlogin');
        return view('banhang.profile');
    }

    public function postProfile(Request $req)
    {
        $user = Auth::user();
        $user->full_name = $req->full_name;
        $user->phone = $req->phone;
        $user->address = $req->address;
        
        if($req->password != null){
            $req->validate([
                'password' => 'min:6|max:20',
                'repassword' => 'same:password'
            ],[
                'password.min' => 'Mật khẩu ít nhất 6 ký tự',
                'repassword.same' => 'Mật khẩu xác nhận không khớp'
            ]);
            $user->password = Hash::make($req->password);
        }
        
        $user->save();
        return redirect()->back()->with('success', 'Cập nhật thông tin thành công!');
    }

    public function getWishlist()
    {
        if(!Auth::check()) return redirect()->route('getlogin');
        $wishlists = Wishlist::with('product')->where('id_user', Auth::user()->id)->get();
        return view('banhang.wishlist', compact('wishlists'));
    }

    public function addWishlist($id_product)
    {
        if(!Auth::check()){
            if(request()->ajax()){
                return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập để thêm vào yêu thích!']);
            }
            return redirect()->route('getlogin');
        }
        $exists = Wishlist::where('id_user', Auth::user()->id)->where('id_product', $id_product)->first();
        if(!$exists){
            $wishlist = new Wishlist();
            $wishlist->id_user = Auth::user()->id;
            $wishlist->id_product = $id_product;
            $wishlist->save();
        }
        
        if(request()->ajax()){
            return response()->json(['success' => true, 'message' => 'Đã thêm vào yêu thích!']);
        }
        return redirect()->back();
    }

    public function removeWishlist($id_product)
    {
        if(!Auth::check()) return redirect()->route('getlogin');
        Wishlist::where('id_user', Auth::user()->id)->where('id_product', $id_product)->delete();
        return redirect()->back();
    }

    public function getBlog() {
        $posts = \App\Models\Post::orderBy('id', 'desc')->paginate(10);
        return view('pages.blog', compact('posts'));
    }

    public function getBlogDetail($id) {
        $post = \App\Models\Post::find($id);
        if(!$post) return redirect()->route('pages.blog');
        $recentPosts = \App\Models\Post::where('id', '!=', $id)->orderBy('id', 'desc')->take(5)->get();
        return view('pages.blog-detail', compact('post', 'recentPosts'));
    }

    // ========== QUÊN MẬT KHẨU / RESET PASSWORD QUA EMAIL ==========

    public function getInputEmail()
    {
        return view('emails.input-email');
    }

    public function postInputEmail(Request $req)
    {
        $email = $req->txtEmail;

        // Kiểm tra có user có email như vậy không
        $user = User::where('email', $email)->first();

        if ($user) {
            // Tạo mật khẩu mới ngẫu nhiên 8 ký tự
            $newPassword = Str::random(8);

            // Cập nhật mật khẩu mới vào DB
            $user->password = Hash::make($newPassword);
            $user->save();

            // Gửi email với mật khẩu mới
            $sentData = [
                'title' => 'Mật khẩu mới của bạn là:',
                'body'  => $newPassword
            ];
            Mail::to($email)->send(new \App\Mail\SendMail($sentData));

            return redirect()->route('getlogin')
                ->with('flag', 'success')
                ->with('message', 'Mật khẩu mới đã được gửi vào email của bạn. Vui lòng kiểm tra hộp thư!');
        } else {
            return redirect()->route('getInputEmail')
                ->with('error', 'Email này chưa được đăng ký tài khoản trong hệ thống.');
        }
    }

    public function postContact(Request $request)
    {
        $data = [
            'name' => $request->input('your-name'),
            'email' => $request->input('your-email'),
            'subject' => $request->input('your-subject'),
            'message' => $request->input('your-message'),
        ];

        // 1. Lưu vào Database (Bảng contact_messages)
        $message = new \App\Models\ContactMessage();
        $message->name = $data['name'];
        $message->email = $data['email'];
        $message->subject = $data['subject'];
        $message->message = $data['message'];
        $message->save();

        // 2. Gửi Email thông báo cho Admin
        $adminEmail = 'phamdophuoc@gmail.com'; 
        \Illuminate\Support\Facades\Mail::to($adminEmail)->send(new \App\Mail\ContactMail($data));

        return redirect()->back()->with('success', 'Cảm ơn bạn đã gửi phản hồi. Chúng tôi đã nhận được tin nhắn và sẽ liên hệ lại sớm nhất!');
    }
}


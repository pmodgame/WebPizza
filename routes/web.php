<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'getIndex'])->name('banhang.home');

// Static pages
Route::get('/khuyen-mai', function () {
    return view('pages.promotions');
})->name('pages.promotions');
Route::get('/huong-dan', function () {
    return view('pages.guide');
})->name('pages.guide');
Route::get('/chinh-sach', function () {
    $policies = \App\Models\ShopPolicy::all();
    return view('pages.policy', compact('policies'));
})->name('pages.policy');

Route::get('/blog', [PageController::class, 'getBlog'])->name('pages.blog');
Route::get('/blog/{id}', [PageController::class, 'getBlogDetail'])->name('pages.blog.detail');

Route::get('index', [PageController::class, 'getIndex'])->name('banhang.index');

Route::get('/add-status-col', function() {
    \Illuminate\Support\Facades\DB::statement("ALTER TABLE bills MODIFY status VARCHAR(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'new'");
    return 'done';
});

Route::get('detail/{id}', [PageController::class, 'getDetail'])->name('banhang.detail');
Route::get('/chitiet/{sanpham_id}', [PageController::class, 'getChiTiet'])->name('banhang.chitiet');
Route::get('/add-to-cart/{id}', [PageController::class, 'addToCart'])->name('banhang.addtocart');
Route::post('/add-to-cart-ajax', [PageController::class, 'postAddToCartAjax'])->name('banhang.addtocart.ajax');
Route::post('/buy-now-ajax', [PageController::class, 'postBuyNowAjax'])->name('banhang.buynow.ajax');
Route::get('/del-cart/{id}', [PageController::class, 'getDelItemCart'])->name('banhang.xoagiohang');

Route::get('contacts', [PageController::class, 'getContact'])->name('banhang.contacts');
Route::post('contacts', [PageController::class, 'postContact'])->name('banhang.postContact');
Route::get('cart', [PageController::class, 'getCart'])->name('banhang.cart');
Route::post('update-cart/{id}', [PageController::class, 'updateCart'])->name('banhang.updatecart');
Route::post('update-cart-ajax', [PageController::class, 'updateCartAjax'])->name('banhang.updatecart.ajax');
Route::get('/checkout', [PageController::class, 'getCheckout'])->name('banhang.getdathang');
Route::post('/checkout', [PageController::class, 'postCheckout'])->name('banhang.postdathang');
Route::post('/check-coupon', [PageController::class, 'checkCoupon'])->name('banhang.checkCoupon');

Route::get('/don-hang-cua-toi', [PageController::class, 'getMyOrders'])->name('banhang.my_orders');
Route::get('/huy-don-hang/{id}', [PageController::class, 'cancelOrder'])->name('banhang.cancel_order');
Route::get('/xoa-don-hang/{id}', [PageController::class, 'deleteOrder'])->name('banhang.delete_order');

Route::get('/thong-tin-tai-khoan', [PageController::class, 'getProfile'])->name('banhang.profile');
Route::post('/thong-tin-tai-khoan', [PageController::class, 'postProfile'])->name('banhang.post_profile');

Route::get('/san-pham-yeu-thich', [PageController::class, 'getWishlist'])->name('banhang.wishlist');
Route::get('/add-wishlist/{id}', [PageController::class, 'addWishlist'])->name('banhang.addWishlist');
Route::get('/remove-wishlist/{id}', [PageController::class, 'removeWishlist'])->name('banhang.removeWishlist');
Route::get('dangky', [PageController::class, 'getSignin'])->name('getsignin');
Route::post('dangky', [PageController::class, 'postSignin'])->name('postsignin');
Route::get('dangnhap', [PageController::class, 'getLogin'])->name('getlogin');
Route::post('dangnhap', [PageController::class, 'postLogin'])->name('postlogin');
Route::get('dangxuat', [PageController::class, 'getLogout'])->name('getlogout');
Route::get('product-type/{type?}', [PageController::class, 'getProductType'])->name('banhang.product_type');
Route::get('pricing', [PageController::class, 'getPricing'])->name('banhang.pricing');

// Quên mật khẩu / Reset password qua email
Route::get('/quen-mat-khau', [PageController::class, 'getInputEmail'])->name('getInputEmail');
Route::post('/quen-mat-khau', [PageController::class, 'postInputEmail'])->name('postInputEmail');

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminBillController;
use App\Http\Controllers\AdminUserManagementController;

// Admin Login
Route::get('/admin/dangnhap',[UserController::class,'getLogin'])->name('admin.getLogin');
Route::post('/admin/dangnhap',[UserController::class,'postLogin'])->name('admin.postLogin');
Route::get('/admin/dangxuat',[UserController::class,'getLogout']);

Route::prefix('admin')->middleware([\App\Http\Middleware\AdminLoginMiddleware::class])->group(function () {
    Route::group(['prefix'=>'category'],function(){
        Route::get('danhsach',[CategoryController::class,'getCateList'])->name('admin.getCateList');
        Route::get('them',[CategoryController::class,'getCateAdd'])->name('admin.getCateAdd');
        Route::post('them',[CategoryController::class,'postCateAdd'])->name('admin.postCateAdd');
        Route::get('xoa/{id}',[CategoryController::class,'getCateDelete'])->name('admin.getCateDelete');
        Route::get('sua/{id}',[CategoryController::class,'getCateEdit'])->name('admin.getCateEdit');
        Route::post('sua/{id}',[CategoryController::class,'postCateEdit'])->name('admin.postCateEdit');
    });

    Route::group(['prefix'=>'product'],function(){
        Route::get('danhsach',[AdminProductController::class,'getProductList'])->name('admin.getProductList');
        Route::get('them',[AdminProductController::class,'getProductAdd'])->name('admin.getProductAdd');
        Route::post('them',[AdminProductController::class,'postProductAdd'])->name('admin.postProductAdd');
        Route::get('xoa/{id}',[AdminProductController::class,'getProductDelete'])->name('admin.getProductDelete');
        Route::get('sua/{id}',[AdminProductController::class,'getProductEdit'])->name('admin.getProductEdit');
        Route::post('sua/{id}',[AdminProductController::class,'postProductEdit'])->name('admin.postProductEdit');
    });

    Route::group(['prefix' => 'bill'], function () {
        Route::get('danhsach', [AdminBillController::class, 'getBillList'])->name('admin.getBillList');
        Route::get('sua/{id}', [AdminBillController::class, 'getBillEdit'])->name('admin.getBillEdit');
        Route::post('sua/{id}', [AdminBillController::class, 'postBillEdit'])->name('admin.postBillEdit');
        Route::get('xoa/{id}', [AdminBillController::class, 'getBillDelete'])->name('admin.getBillDelete');
    });

    Route::group(['prefix'=>'user'],function(){
        Route::get('danhsach',[AdminUserManagementController::class,'getUserList'])->name('admin.getUserList');
        Route::get('sua/{id}',[AdminUserManagementController::class,'getUserEdit'])->name('admin.getUserEdit');
        Route::post('sua/{id}',[AdminUserManagementController::class,'postUserEdit'])->name('admin.postUserEdit');
        Route::get('xoa/{id}',[AdminUserManagementController::class,'getUserDelete'])->name('admin.getUserDelete');
    });

    Route::group(['prefix'=>'slide'],function(){
        Route::get('danhsach',[\App\Http\Controllers\AdminSlideController::class,'getList'])->name('admin.getSlideList');
        Route::get('them',[\App\Http\Controllers\AdminSlideController::class,'getAdd'])->name('admin.getSlideAdd');
        Route::post('them',[\App\Http\Controllers\AdminSlideController::class,'postAdd'])->name('admin.postSlideAdd');
        Route::get('sua/{id}',[\App\Http\Controllers\AdminSlideController::class,'getEdit'])->name('admin.getSlideEdit');
        Route::post('sua/{id}',[\App\Http\Controllers\AdminSlideController::class,'postEdit'])->name('admin.postSlideEdit');
        Route::get('xoa/{id}',[\App\Http\Controllers\AdminSlideController::class,'getDelete'])->name('admin.getSlideDelete');
    });

    Route::group(['prefix'=>'post'],function(){
        Route::get('danhsach',[\App\Http\Controllers\AdminPostController::class,'getList'])->name('admin.getPostList');
        Route::get('them',[\App\Http\Controllers\AdminPostController::class,'getAdd'])->name('admin.getPostAdd');
        Route::post('them',[\App\Http\Controllers\AdminPostController::class,'postAdd'])->name('admin.postPostAdd');
        Route::get('sua/{id}',[\App\Http\Controllers\AdminPostController::class,'getEdit'])->name('admin.getPostEdit');
        Route::post('sua/{id}',[\App\Http\Controllers\AdminPostController::class,'postEdit'])->name('admin.postPostEdit');
        Route::get('xoa/{id}',[\App\Http\Controllers\AdminPostController::class,'getDelete'])->name('admin.getPostDelete');
    });

    Route::group(['prefix'=>'contact'],function(){
        Route::get('danhsach',[\App\Http\Controllers\AdminContactController::class,'getList'])->name('admin.getContactList');
        Route::get('xoa/{id}',[\App\Http\Controllers\AdminContactController::class,'getDelete'])->name('admin.getContactDelete');
        Route::get('phan-hoi/{id}',[\App\Http\Controllers\AdminContactController::class,'getReply'])->name('admin.getContactReply');
        Route::post('phan-hoi/{id}',[\App\Http\Controllers\AdminContactController::class,'postReply'])->name('admin.postContactReply');
        Route::get('trang-thai/{id}',[\App\Http\Controllers\AdminContactController::class,'getStatus'])->name('admin.getContactStatus');
    });

    Route::group(['prefix'=>'policy'],function(){
        Route::get('danhsach',[\App\Http\Controllers\AdminPolicyController::class,'getList'])->name('admin.getPolicyList');
        Route::get('them',[\App\Http\Controllers\AdminPolicyController::class,'getAdd'])->name('admin.getPolicyAdd');
        Route::post('them',[\App\Http\Controllers\AdminPolicyController::class,'postAdd'])->name('admin.postPolicyAdd');
        Route::get('sua/{id}',[\App\Http\Controllers\AdminPolicyController::class,'getEdit'])->name('admin.getPolicyEdit');
        Route::post('sua/{id}',[\App\Http\Controllers\AdminPolicyController::class,'postEdit'])->name('admin.postPolicyEdit');
        Route::get('xoa/{id}',[\App\Http\Controllers\AdminPolicyController::class,'getDelete'])->name('admin.getPolicyDelete');
    });

    Route::group(['prefix'=>'coupon'],function(){
        Route::get('danhsach',[\App\Http\Controllers\AdminCouponController::class,'getList'])->name('admin.getCouponList');
        Route::get('them',[\App\Http\Controllers\AdminCouponController::class,'getAdd'])->name('admin.getCouponAdd');
        Route::post('them',[\App\Http\Controllers\AdminCouponController::class,'postAdd'])->name('admin.postCouponAdd');
        Route::get('sua/{id}',[\App\Http\Controllers\AdminCouponController::class,'getEdit'])->name('admin.getCouponEdit');
        Route::post('sua/{id}',[\App\Http\Controllers\AdminCouponController::class,'postEdit'])->name('admin.postCouponEdit');
        Route::get('xoa/{id}',[\App\Http\Controllers\AdminCouponController::class,'getDelete'])->name('admin.getCouponDelete');
    });

    Route::group(['prefix'=>'setting'],function(){
        Route::get('shipping',[\App\Http\Controllers\AdminSettingController::class,'getShipping'])->name('admin.getShipping');
        Route::post('shipping',[\App\Http\Controllers\AdminSettingController::class,'postShipping'])->name('admin.postShipping');
    });
});
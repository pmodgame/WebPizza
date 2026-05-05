<div id="header" style="background: #d11329; color: #fff;">
    <!-- Top Bar with Contact and User Menu -->
    <div class="header-top" style="background: rgba(0,0,0,0.1); border-bottom: 1px solid rgba(255,255,255,0.1); padding: 5px 0;">
        <div class="container">
            <div class="pull-left auto-width-left">
                <ul class="top-menu menu-beta l-inline" style="color: #fff;">
                    <li><a href="" style="color: #fff; font-size: 12px;"><i class="fa fa-home"></i> 99 TÔ HIẾN THÀNH , ĐÀ NẴNG</a></li>
                    <li><a href="" style="color: #fff; font-size: 12px;"><i class="fa fa-phone"></i> 077.942.6584</a></li>
                </ul>
            </div>
            <div class="pull-right auto-width-right">
                <ul class="top-details menu-beta l-inline" style="display: flex; gap: 15px; font-size: 12px;">
                    @if(Auth::check())
                        <li><a href="{{ (Auth::user()->level == 1 || Auth::user()->level == 2) ? route('admin.getCateList') : route('banhang.profile') }}" style="color: #fff;"><i class="fa fa-user"></i> {{ Auth::user()->full_name }}</a></li>
                        <li><a href="{{ route('banhang.my_orders') }}" style="color: #fff;"><i class="fa fa-list"></i> Đơn hàng</a></li>
                        <li><a href="{{ route('banhang.wishlist') }}" style="color: #fff;"><i class="fa fa-heart"></i> Yêu thích</a></li>
                        <li><a href="{{ route('getlogout') }}" style="color: #fff;"><i class="fa fa-sign-out"></i> Đăng xuất</a></li>
                    @else
                        <li><a href="{{ route('getsignin') }}" style="color: #fff;">Đăng ký</a></li>
                        <li><a href="{{ route('getlogin') }}" style="color: #fff;">Đăng nhập</a></li>
                    @endif
                </ul>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>

    <!-- Main Header Body -->
    <div class="header-body" style="padding: 15px 0;">
        <div class="container">
            <div class="pull-left">
                <a href="{{ route('banhang.home') }}" id="logo" style="display: flex; align-items: center; gap: 15px; text-decoration: none;">
                    <div class="brand-logo" style="font-size: 32px; font-weight: 800; color: #fff; letter-spacing: -1px;">PIZZA<span style="color: #ffc107;">PMOD</span></div>
                    <div class="brand-slogan" style="color: rgba(255,255,255,0.8); font-size: 13px; border-left: 1px solid rgba(255,255,255,0.3); padding-left: 15px; margin-top: 0; font-style: italic;">Pizza ngon - Giá rẻ - Giao tận nơi</div>
                </a>
            </div>
            <div class="pull-right beta-components space-left ov" style="display: flex; align-items: center; gap: 15px;">
                <!-- Search Box -->
                <div class="beta-comp">
                    <form role="search" method="get" id="searchform" action="/" style="position: relative; width: 250px;">
                        <input type="text" value="" name="s" id="s" placeholder="Tìm món ngon..." style="width: 100%; padding: 8px 40px 8px 15px; border-radius: 30px; border: 1px solid rgba(255,255,255,0.3); background: rgba(255,255,255,0.1); color: #fff; outline: none; font-size: 13px; height: 40px;"/>
                        <button class="fa fa-search" type="submit" id="searchsubmit" style="position: absolute; right: 0; top: 0; width: 40px; height: 100%; background: transparent; color: #fff; border: none; cursor: pointer;"></button>
                    </form>
                </div>

                <!-- Compact Cart Box -->
                <div class="beta-comp" id="cart-container">
                    @include('banhang.partials.cart_header')
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>

    <!-- Navigation Bar -->
    <div class="header-bottom" style="background: rgba(0,0,0,0.15); border-top: 1px solid rgba(255,255,255,0.05);">
        <div class="container">
            <a class="visible-xs beta-menu-toggle pull-right" href="#"><span class='beta-menu-toggle-text'>Menu</span> <i class="fa fa-bars"></i></a>
            <nav class="main-menu">
                <ul class="l-inline ov" style="display: flex; align-items: center;">
                    <li><a href="{{ route('banhang.home') }}" style="color: #fff; font-weight: bold; padding: 15px 20px; text-transform: uppercase; font-size: 14px;">Trang chủ</a></li>
                    <li><a href="{{ route('banhang.product_type') }}" style="color: #fff; font-weight: bold; padding: 15px 20px; text-transform: uppercase; font-size: 14px;">Thực đơn</a></li>
                    <li><a href="{{ route('pages.policy') }}" style="color: #fff; font-weight: bold; padding: 15px 20px; text-transform: uppercase; font-size: 14px;">Chính sách</a></li>
                    <li><a href="{{ route('pages.blog') }}" style="color: #fff; font-weight: bold; padding: 15px 20px; text-transform: uppercase; font-size: 14px;">Blog</a></li>
                    <li><a href="{{ route('banhang.contacts') }}" style="color: #fff; font-weight: bold; padding: 15px 20px; text-transform: uppercase; font-size: 14px;">Liên hệ</a></li>
                    
                    <li style="margin-left: auto;">
                        <div style="color: #ffc107; font-weight: 800; font-size: 18px; display: flex; align-items: center; gap: 10px; padding: 10px 0;">
                            <i class="fa fa-phone-square" style="font-size: 24px;"></i>
                            <span>(077) 942.6584</span>
                        </div>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</div>

<style>
    #header a:hover { color: #ffc107 !important; }
    .main-menu ul li a { border-bottom: 3px solid transparent; transition: 0.3s; }
    .main-menu ul li a:hover { border-bottom: 3px solid #ffc107; background: rgba(255,255,255,0.1); }
    .premium-search-input::placeholder { color: rgba(255,255,255,0.5); }
    .premium-cart-btn:hover { background: rgba(255,255,255,0.25) !important; border-color: #ffc107 !important; }
    .beta-dropdown { right: 0 !important; left: auto !important; }
</style>

<div class="cart" id="header-cart" style="background: transparent; border: none; padding: 0; position: relative;">
    <div class="beta-select premium-cart-btn" style="background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3); color: #fff; padding: 0 15px; border-radius: 30px; cursor: pointer; display: flex; align-items: center; gap: 12px; height: 40px; transition: 0.3s;">
        <div style="position: relative; display: flex; align-items: center; margin-right: 5px;">
            <i class="fa fa-shopping-cart" style="font-size: 20px; color: #ffc107;"></i>
            <span class="cart-count-badge" style="position: absolute; top: -8px; right: -10px; background: #fff; color: #d11329; font-size: 9px; font-weight: bold; width: 16px; height: 16px; border-radius: 50%; display: {{ Session::has('cart') ? 'flex' : 'none' }}; align-items: center; justify-content: center; box-shadow: 0 2px 4px rgba(0,0,0,0.2);">{{ Session::has('cart') ? Session('cart')->totalQty : 0 }}</span>
        </div>
        <span class="cart-price-display" style="font-weight: bold; font-size: 13px;">{{ Session::has('cart') ? number_format(Session('cart')->totalPrice) : 0 }}đ</span>
        <i class="fa fa-chevron-down cart-arrow" style="font-size: 10px; opacity: 0.5; display: {{ Session::has('cart') ? 'inline-block' : 'none' }};"></i>
    </div>
    
    <div class="beta-dropdown cart-body" style="border-radius: 12px; box-shadow: 0 15px 40px rgba(0,0,0,0.2); border: none; padding: 20px; top: 45px; right: 0; width: 340px; z-index: 9999; color: #333; background: #fff;">
        @if(Session::has('cart') && count(Session('cart')->items) > 0)
            @php
                $productCarts = Session('cart')->items;
                $totalPrice = Session('cart')->totalPrice;
            @endphp
            <div class="cart-items-wrapper" style="max-height: 350px; overflow-y: auto; padding-right: 5px;">
                @foreach($productCarts as $key => $product)
                <div class="cart-item" style="border-bottom: 1px solid #f0f0f0; padding-bottom: 15px; margin-bottom: 15px; position: relative;">
                    <a class="cart-item-delete" href="{{ route('banhang.xoagiohang', $key) }}" style="position: absolute; top: 0; right: 0; color: #ccc; transition: 0.3s;"><i class="fa fa-times-circle"></i></a>
                    <div class="media">
                        <a class="pull-left" href="{{ route('banhang.chitiet', $product['item']['id']) }}">
                            <img src="{{ str_starts_with($product['item']['image'], 'http') ? $product['item']['image'] : asset('source/image/product/' . $product['item']['image']) }}" alt="" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px; border: 1px solid #eee;">
                        </a>
                        <div class="media-body">
                            <span class="cart-item-title" style="display: block; color: #333; font-weight: bold; font-size: 14px; margin-bottom: 5px; padding-right: 20px;">
                                {{ $product['item']['name'] }}
                                <span style="background: #f0f0f0; color: #666; font-size: 9px; padding: 1px 6px; border-radius: 10px; margin-left: 5px; vertical-align: middle;">SIZE {{ $product['size'] }}</span>
                            </span>
                            <div style="display: flex; align-items: center; justify-content: space-between;">
                                <span style="font-size: 13px; color: #d11329; font-weight: 800;">{{ number_format(($product['item']['promotion_price'] == 0 ? $product['item']['unit_price'] : $product['item']['promotion_price'])) }}đ</span>
                                
                                <!-- Quantity Controls -->
                                <div class="qty-updater" style="display: flex; align-items: center; background: #f5f5f5; border-radius: 6px; padding: 2px 8px; gap: 10px;">
                                    <a href="javascript:void(0)" class="update-cart-qty minus" data-id="{{ $key }}" data-qty="{{ $product['qty'] - 1 }}" style="color: #d11329; font-weight: bold; text-decoration: none;">-</a>
                                    <span class="qty-display" style="font-weight: 800; font-size: 12px; min-width: 15px; text-align: center;">{{ $product['qty'] }}</span>
                                    <a href="javascript:void(0)" class="update-cart-qty plus" data-id="{{ $key }}" data-qty="{{ $product['qty'] + 1 }}" style="color: #d11329; font-weight: bold; text-decoration: none;">+</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="cart-caption" style="margin-top: 15px; border-top: 2px solid #f5f5f5; padding-top: 15px;">
                <div class="cart-total text-right" style="font-weight: 800; font-size: 18px; margin-bottom: 20px;">Tổng cộng: <span style="color: #d11329;" class="cart-total-value">{{ number_format($totalPrice) }}đ</span></div>
                <div class="cart-buttons" style="display: flex; gap: 10px;">
                    <a href="{{ route('banhang.cart') }}" class="beta-btn text-center" style="flex: 1; border-radius: 8px; padding: 12px; font-weight: bold; background: #f5f5f5; color: #333; border: none; font-size: 13px;">GIỎ HÀNG</a>
                    <a href="{{ route('banhang.getdathang') }}" class="beta-btn primary text-center" style="flex: 1.5; border-radius: 8px; padding: 12px; font-weight: bold; background: #d11329; border: none; font-size: 13px; color: #fff;">THANH TOÁN <i class="fa fa-chevron-right"></i></a>
                </div>
            </div>
        @else
            <div class="empty-cart-msg text-center" style="padding: 30px 0;">
                <i class="fa fa-shopping-basket" style="font-size: 40px; color: #eee; margin-bottom: 15px; display: block;"></i>
                <p style="color: #999; font-size: 14px;">Giỏ hàng của bạn đang trống</p>
            </div>
        @endif
    </div>
</div>

<style>
    .pizza-item {
        border: 1px solid #f0f0f0;
        padding-bottom: 25px;
        text-align: center;
        background: #fff;
        transition: transform 0.4s cubic-bezier(0.165, 0.84, 0.44, 1), 
                    box-shadow 0.4s cubic-bezier(0.165, 0.84, 0.44, 1), 
                    border-color 0.3s;
        margin-bottom: 30px;
        border-radius: 24px;
        overflow: hidden;
        position: relative;
    }
    .pizza-item:hover {
        transform: translateY(-12px);
        box-shadow: 0 20px 50px rgba(0,0,0,0.1);
        border-color: #d11329;
        z-index: 20;
    }
    .pizza-top-area {
        position: relative;
        overflow: hidden;
    }
    .pizza-item img {
        width: 100%;
        height: auto;
        display: block;
        transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
    .pizza-item:hover img {
        transform: scale(1.05);
    }
    .pizza-hover-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.98);
        padding: 20px;
        opacity: 0;
        visibility: hidden;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        text-align: left;
        z-index: 10;
        overflow-y: auto;
        backdrop-filter: blur(5px);
    }
    .pizza-top-area:hover .pizza-hover-overlay {
        opacity: 1;
        visibility: visible;
    }
    .pizza-hover-title {
        color: #d11329;
        font-weight: 800;
        font-size: 16px;
        margin-bottom: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .pizza-hover-label {
        font-weight: 800;
        color: #333;
        font-size: 11px;
        margin-top: 15px;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .pizza-hover-desc {
        font-size: 13px;
        color: #666;
        line-height: 1.5;
    }
    .pizza-hover-price-item {
        font-size: 13px;
        color: #444;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        font-weight: 600;
    }
    .pizza-size-icon {
        display: inline-block;
        width: 18px;
        height: 18px;
        background: #d11329;
        border-radius: 50%;
        position: relative;
        margin-right: 10px;
        flex-shrink: 0;
        box-shadow: 0 2px 5px rgba(209, 19, 41, 0.3);
    }
    .icon-s::before { content: ''; position: absolute; width: 100%; height: 2px; background: #fff; top: 8px; left: 0; }
    .icon-s::after { content: ''; position: absolute; width: 2px; height: 100%; background: #fff; top: 0; left: 8px; }
    .icon-m::before { content: ''; position: absolute; width: 100%; height: 2px; background: #fff; top: 8px; left: 0; transform: rotate(30deg); }
    .icon-m::after { content: ''; position: absolute; width: 100%; height: 2px; background: #fff; top: 8px; left: 0; transform: rotate(90deg); }
    .icon-m-inner { position: absolute; width: 100%; height: 2px; background: #fff; top: 8px; left: 0; transform: rotate(150deg); }
    .icon-l::before { content: ''; position: absolute; width: 100%; height: 2px; background: #fff; top: 8px; left: 0; }
    .icon-l::after { content: ''; position: absolute; width: 2px; height: 100%; background: #fff; top: 0; left: 8px; }
    .icon-l-inner1 { position: absolute; width: 100%; height: 2px; background: #fff; top: 8px; left: 0; transform: rotate(45deg); }
    .icon-l-inner2 { position: absolute; width: 100%; height: 2px; background: #fff; top: 8px; left: 0; transform: rotate(-45deg); }
    .pizza-hover-overlay::-webkit-scrollbar { width: 4px; }
    .pizza-hover-overlay::-webkit-scrollbar-thumb { background: #eee; border-radius: 2px; }

    .pizza-title {
        font-size: 15px;
        font-weight: 800;
        text-transform: uppercase;
        margin: 20px 15px 12px;
        color: #222;
        min-height: 44px;
        line-height: 1.4;
        letter-spacing: 0.5px;
    }
    .pizza-price {
        color: #d11329;
        font-size: 18px;
        font-weight: 800;
        margin-bottom: 20px;
    }
    .pizza-price del {
        color: #bbb;
        font-size: 14px;
        margin-right: 8px;
        font-weight: 600;
    }
    .pizza-controls {
        padding: 0 20px;
        display: flex;
        justify-content: center;
        margin-bottom: 20px;
    }
    .pizza-options-box {
        display: flex;
        flex-direction: column;
        background: #fdfdfd;
        border-radius: 12px;
        padding: 8px 10px;
        margin: 0 10px 15px;
        font-size: 10px;
        border: 1px solid #f0f0f0;
        gap: 6px;
    }
    .opt-group {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        gap: 8px;
    }
    .opt-group:first-child {
        padding-bottom: 6px;
        border-bottom: 1px dashed #eee;
    }
    .opt-label {
        font-weight: 800;
        color: #aaa;
        text-transform: uppercase;
        font-size: 9px;
        letter-spacing: 0.2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 60px;
    }
    .size-options {
        display: flex;
        gap: 3px;
        flex-shrink: 0;
    }
    .size-opt {
        cursor: pointer;
        width: 22px;
        height: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 5px;
        color: #888;
        font-weight: 800;
        background: #fff;
        border: 1px solid #eee;
        transition: 0.2s;
        font-size: 10px;
    }
    .size-opt:hover {
        border-color: #d11329;
        color: #d11329;
    }
    .size-opt.active {
        color: #fff;
        background: #d11329;
        border-color: #d11329;
        box-shadow: 0 3px 6px rgba(209, 19, 41, 0.2);
    }
    .qty-options {
        display: flex;
        align-items: center;
        background: #fff;
        border-radius: 5px;
        padding: 2px 4px;
        border: 1px solid #eee;
        flex-shrink: 0;
    }
    .qty-btn {
        cursor: pointer;
        font-weight: 900;
        padding: 0 4px;
        color: #d11329;
        user-select: none;
        font-size: 13px;
    }
    .qty-val {
        margin: 0 4px;
        font-weight: 800;
        min-width: 12px;
        text-align: center;
        color: #333;
        font-size: 11px;
    }
    .pizza-buy-btn {
        background: #333;
        color: #fff;
        border: none;
        border-radius: 14px;
        padding: 10px 25px;
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: 0.3s;
        cursor: pointer;
        width: 100%;
    }
    .pizza-buy-btn:hover {
        background: #d11329;
        box-shadow: 0 8px 20px rgba(209, 19, 41, 0.2);
    }
    .pizza-actions {
        padding: 0 20px;
        display: flex;
        justify-content: center;
        gap: 8px;
    }
    .btn-icon {
        background: #f5f5f5;
        color: #666;
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        transition: 0.3s;
    }
    .btn-icon:hover {
        background: #d11329;
        color: white;
        transform: translateY(-3px);
    }
    .btn-detail {
        flex: 1;
        background: #f5f5f5;
        color: #666;
        border-radius: 12px;
        padding: 0 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: 0.3s;
    }
    .btn-detail:hover {
        background: #222;
        color: white;
        transform: translateY(-3px);
    }
    .btn-detail i {
        margin-left: 8px;
        font-size: 10px;
    }
</style>

<div class="row">
    @php $stt=0; @endphp
    @foreach($products as $product)
    @php 
        $stt++; 
        $base_price = $product->promotion_price == 0 ? $product->unit_price : $product->promotion_price;
    @endphp
        <div class="{{ $col_class ?? 'col-sm-3' }}">
            <div class="pizza-item price-container" data-base-price="{{ $base_price }}">
                <div class="pizza-top-area">
                    @if($product->promotion_price != 0)
                        <div class="ribbon-wrapper">
                            <div class="ribbon sale">Giảm giá</div>
                        </div>
                    @endif
                    <a href="{{ route('banhang.chitiet', $product->id) }}">
                        <img src="{{ str_starts_with($product->image, "http") ? $product->image : asset("source/image/product/" . $product->image) }}" alt="">
                    </a>
                    
                    <h4 class="pizza-title"><a href="{{ route('banhang.chitiet', $product->id) }}" style="color: inherit;">{{ $product->name }}</a></h4>
                    
                    <div class="pizza-price">
                        @if($product->promotion_price == 0)
                            <span class="dynamic-price">{{ number_format($product->unit_price) }}</span>
                        @else
                            <del>{{ number_format($product->unit_price) }}</del>
                            <span class="dynamic-price">{{ number_format($product->promotion_price) }}</span>
                        @endif
                    </div>

                    <div class="pizza-hover-overlay">
                        <div class="pizza-hover-title">{{ $product->name }}</div>
                        <div class="pizza-hover-label">Thành phần</div>
                        <div class="pizza-hover-desc">{{ $product->description ?: 'Đang cập nhật thành phần.' }}</div>
                        <div class="pizza-hover-label">Kích thước / Giá</div>
                        <div class="pizza-hover-prices">
                            @php
                                $price_s = max(0, $base_price - 30000);
                                $price_m = $base_price;
                                $price_l = $base_price + 30000;
                            @endphp
                            <div class="pizza-hover-price-item">
                                <i class="pizza-size-icon icon-s"></i> Size S / 20cm / {{ number_format($price_s) }}đ
                            </div>
                            <div class="pizza-hover-price-item">
                                <i class="pizza-size-icon icon-m"><span class="icon-m-inner"></span></i> Size M / 24cm / {{ number_format($price_m) }}đ
                            </div>
                            <div class="pizza-hover-price-item">
                                <i class="pizza-size-icon icon-l"><span class="icon-l-inner1"></span><span class="icon-l-inner2"></span></i> Size L / 28cm / {{ number_format($price_l) }}đ
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="pizza-controls" style="display:flex; flex-direction:column; align-items:center; margin-bottom: 15px;">
                    <div class="pizza-options-box">
                        <div class="opt-group">
                            <span class="opt-label">Kích thước</span>
                            <div class="size-options">
                                <span class="size-opt active" data-size="M" onclick="selectSize(this)">M</span>
                                <span class="size-opt" data-size="S" onclick="selectSize(this)">S</span>
                                <span class="size-opt" data-size="L" onclick="selectSize(this)">L</span>
                            </div>
                        </div>
                        <div class="opt-group">
                            <span class="opt-label">Số lượng</span>
                            <div class="qty-options">
                                <span class="qty-btn" onclick="updateQty(this, -1)">-</span>
                                <span class="qty-val">1</span>
                                <span class="qty-btn" onclick="updateQty(this, 1)">+</span>
                            </div>
                        </div>
                    </div>
                    
                    <button class="pizza-buy-btn btn-add-to-cart-ajax" data-id="{{ $product->id }}">Mua hàng</button>
                </div>
                
                <div class="pizza-actions">
                    <a href="javascript:void(0)" class="btn-icon btn-add-to-cart-icon-ajax" data-id="{{ $product->id }}" title="Thêm vào giỏ hàng"><i class="fa fa-shopping-cart"></i></a>
                    <a href="javascript:void(0)" class="btn-icon btn-wishlist-ajax" data-id="{{ $product->id }}" title="Thêm vào yêu thích"><i class="fa fa-heart"></i></a>
                    <a href="{{ route('banhang.chitiet', $product->id) }}" class="btn-detail">Chi tiết <i class="fa fa-chevron-right"></i></a>
                </div>
            </div>
        </div>
        @if($stt % ($items_per_row ?? 4) == 0)
        <div class="clearfix"></div>
        @endif
    @endforeach
</div>
<script>
    function selectSize(element) {
        var parent = element.parentElement;
        var options = parent.getElementsByClassName('size-opt');
        for (var i = 0; i < options.length; i++) {
            options[i].classList.remove('active');
        }
        element.classList.add('active');

        var container = element.closest('.price-container');
        if (container) {
            var basePrice = parseInt(container.getAttribute('data-base-price'));
            var size = element.innerText.trim();
            var newPrice = basePrice;
            if (size === 'S') newPrice = Math.max(0, basePrice - 30000);
            else if (size === 'L') newPrice = basePrice + 30000;
            
            var priceEl = container.querySelector('.dynamic-price');
            if (priceEl) {
                // Format price with commas
                priceEl.innerText = new Intl.NumberFormat('en-US').format(newPrice);
            }
        }
    }

    function updateQty(element, change) {
        var parent = element.parentElement;
        var qtyVal = parent.getElementsByClassName('qty-val')[0];
        var currentQty = parseInt(qtyVal.innerText);
        var newQty = currentQty + change;
        if (newQty >= 1) {
            qtyVal.innerText = newQty;
        }
    }
</script>

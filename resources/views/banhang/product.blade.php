@extends('banhang.layout.master')
@section('content')
	<div class="inner-header" style="background: #f8f9fa; padding: 30px 0; border-bottom: 1px solid #eee; margin-bottom: 40px;">
		<div class="container">
			<div class="pull-left">
				<h2 class="inner-title" style="font-weight: 800; color: #333; text-transform: uppercase; letter-spacing: 1px; margin: 0;">Chi tiết sản phẩm</h2>
			</div>
			<div class="pull-right" style="margin-top: 10px;">
				<div class="beta-breadcrumb font-large" style="font-size: 14px; color: #888;">
					<a href="{{ route('banhang.home') }}" style="color: #d11329; font-weight: bold;">Trang chủ</a> / <span style="color: #333;">{{ $product->name }}</span>
				</div>
			</div>
			<div class="clearfix"></div>
		</div>
	</div>

	<div class="container">
		<div id="content" class="space-top-none">
			<div class="main-content">
				<div class="row">
					<div class="col-sm-9">
						<div class="row" style="background: #fff; border-radius: 20px; box-shadow: 0 15px 50px rgba(0,0,0,0.05); padding: 40px; margin-bottom: 50px; border: 1px solid #f0f0f0;">
							<div class="col-sm-5">
								<div style="border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); position: sticky; top: 20px;">
                                    @if($product->image)
                                        <img src="{{ str_starts_with($product->image, "http") ? $product->image : asset("source/image/product/" . $product->image) }}" alt="" style="width: 100%; height: auto; transition: 0.5s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                                    @else
                                        <img src="https://via.placeholder.com/400x400" alt="No image" style="width: 100%;">
                                    @endif
                                </div>
							</div>
							<div class="col-sm-7 price-container" data-base-price="{{ $product->promotion_price == 0 ? $product->unit_price : $product->promotion_price }}" style="padding-left: 40px;">
								<div class="single-item-body">
									<h1 style="font-weight: 800; color: #333; font-size: 32px; margin-top: 0; line-height: 1.2;">{{ $product->name }}</h1>
                                    <div style="display: flex; align-items: center; gap: 15px; margin: 20px 0;">
                                        @if($product->promotion_price == 0)
                                            <span style="font-size: 32px; color: #d11329; font-weight: 800;"><span class="dynamic-price">{{ number_format($product->unit_price) }}</span>đ</span>
                                        @else
                                            <span style="font-size: 32px; color: #d11329; font-weight: 800;"><span class="dynamic-price">{{ number_format($product->promotion_price) }}</span>đ</span>
                                            <span style="font-size: 18px; color: #999; text-decoration: line-through;">{{ number_format($product->unit_price) }}đ</span>
                                            <span style="background: #ffc107; color: #000; padding: 2px 10px; border-radius: 20px; font-size: 12px; font-weight: bold;">GIẢM GIÁ</span>
                                        @endif
                                    </div>
								</div>

								<div class="single-item-desc" style="color: #666; font-size: 15px; line-height: 1.8; margin-bottom: 30px;">
									<p>{{ $product->description }}</p>
								</div>

								<div class="pizza-controls" style="margin-top: 30px; display: block; width: 100%; max-width: 450px;">
                                    <!-- Options Section - More Compact -->
									<div class="options-group" style="margin-bottom: 25px; background: #fff; border-radius: 20px; padding: 25px; border: 1px solid #f0f0f0; box-shadow: 0 5px 25px rgba(0,0,0,0.02);">
										
                                        <!-- Size Selection -->
                                        <div class="control-item" style="margin-bottom: 25px;">
                                            <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 15px;">
                                                <h4 style="margin: 0; font-size: 11px; font-weight: 800; color: #333; text-transform: uppercase; letter-spacing: 1.5px;">Kích thước</h4>
                                                <span id="selected-size-label" style="font-size: 12px; color: #d11329; font-weight: 700;">Size M (Vừa)</span>
                                            </div>
											<div class="size-options" style="display: flex; gap: 10px;">
												<div class="size-opt" data-label="L (Lớn)" data-size="L" style="flex: 1; height: 55px; border-radius: 14px; border: 2px solid #f5f5f5; display: flex; flex-direction: column; align-items: center; justify-content: center; cursor: pointer; transition: 0.3s; background: #fff;">
                                                    <span style="font-size: 18px; font-weight: 800; color: #333;">L</span>
                                                    <span style="font-size: 8px; font-weight: 700; color: #bbb; text-transform: uppercase;">Lớn</span>
                                                </div>
												<div class="size-opt active" data-label="M (Vừa)" data-size="M" style="flex: 1; height: 55px; border-radius: 14px; border: 2px solid #f5f5f5; display: flex; flex-direction: column; align-items: center; justify-content: center; cursor: pointer; transition: 0.3s; background: #fff;">
                                                    <span style="font-size: 18px; font-weight: 800; color: #333;">M</span>
                                                    <span style="font-size: 8px; font-weight: 700; color: #bbb; text-transform: uppercase;">Vừa</span>
                                                </div>
												<div class="size-opt" data-label="S (Nhỏ)" data-size="S" style="flex: 1; height: 55px; border-radius: 14px; border: 2px solid #f5f5f5; display: flex; flex-direction: column; align-items: center; justify-content: center; cursor: pointer; transition: 0.3s; background: #fff;">
                                                    <span style="font-size: 18px; font-weight: 800; color: #333;">S</span>
                                                    <span style="font-size: 8px; font-weight: 700; color: #bbb; text-transform: uppercase;">Nhỏ</span>
                                                </div>
											</div>
										</div>

										<!-- Quantity Selection -->
                                        <div class="control-item">
                                            <h4 style="margin: 0 0 15px 0; font-size: 11px; font-weight: 800; color: #333; text-transform: uppercase; letter-spacing: 1.5px;">Số lượng</h4>
											<div class="qty-options" style="display: flex; align-items: center; background: #fcfcfc; border-radius: 16px; padding: 6px; width: 100%; border: 1px solid #f0f0f0;">
												<button class="qty-btn" data-delta="-1" style="width: 45px; height: 45px; border-radius: 12px; border: none; background: #fff; box-shadow: 0 3px 10px rgba(0,0,0,0.05); color: #d11329; font-size: 20px; font-weight: bold; cursor: pointer; transition: 0.2s;">-</button>
												<span class="qty-val" style="flex: 1; text-align: center; font-size: 20px; font-weight: 800; color: #333;">1</span>
												<button class="qty-btn" data-delta="1" style="width: 45px; height: 45px; border-radius: 12px; border: none; background: #fff; box-shadow: 0 3px 10px rgba(0,0,0,0.05); color: #d11329; font-size: 20px; font-weight: bold; cursor: pointer; transition: 0.2s;">+</button>
											</div>
										</div>
									</div>
                                    
                                    <!-- Action Section - Compact Buttons -->
                                    <div class="actions-group" style="display: flex; flex-direction: column; gap: 12px; width: 100%;">
                                        <button class="btn-add-to-cart-ajax" data-id="{{ $product->id }}" style="width: 100%; height: 60px; border-radius: 16px; border: none; background: #d11329; color: #fff; font-size: 16px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; cursor: pointer; transition: 0.3s; box-shadow: 0 10px 25px rgba(209, 19, 41, 0.2); display: flex; align-items: center; justify-content: center; gap: 12px;">
                                            <i class="fa fa-bolt" style="font-size: 20px;"></i> ĐẶT MUA NGAY
                                        </button>
                                        <button class="btn-add-to-cart-icon-ajax" data-id="{{ $product->id }}" style="width: 100%; height: 50px; border-radius: 16px; border: 2px solid #d11329; background: #fff; color: #d11329; font-size: 13px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; cursor: pointer; transition: 0.3s; display: flex; align-items: center; justify-content: center; gap: 10px;">
                                            <i class="fa fa-shopping-basket" style="font-size: 18px;"></i> THÊM VÀO GIỎ HÀNG
                                        </button>
                                    </div>
								</div>
							</div>
						</div>

						<div class="woocommerce-tabs" style="margin-bottom: 60px;">
							<ul class="tabs" style="display: flex; border-bottom: 2px solid #eee; padding: 0; list-style: none; margin-bottom: 30px;">
								<li class="active"><a href="#tab-description" style="display: block; padding: 15px 30px; font-weight: bold; color: #d11329; border-bottom: 3px solid #d11329; text-decoration: none; font-size: 16px;">Mô tả chi tiết</a></li>
								<li><a href="#tab-reviews" style="display: block; padding: 15px 30px; font-weight: bold; color: #777; text-decoration: none; font-size: 16px;">Đánh giá khách hàng</a></li>
							</ul>

							<div class="panel" id="tab-description" style="padding: 20px; color: #666; line-height: 1.8; font-size: 16px;">
								<p>{{ $product->description }}</p>
                                <p style="margin-top: 20px;">Sản phẩm được chế biến từ những nguyên liệu tươi ngon nhất, quy trình chuẩn chỉnh đảm bảo vệ sinh an toàn thực phẩm. Thưởng thức ngay hương vị đặc trưng chỉ có tại Pizza PMOD.</p>
							</div>
							<div class="panel" id="tab-reviews" style="display: none; padding: 20px; color: #999; font-style: italic;">
								<p>Chưa có đánh giá nào cho sản phẩm này. Hãy là người đầu tiên để lại ý kiến của bạn!</p>
							</div>
						</div>

						<div class="beta-products-list">
							<h4 style="font-weight: 800; color: #333; margin-bottom: 30px; display: flex; align-items: center; gap: 10px;">
                                <span style="width: 5px; height: 25px; background: #d11329; border-radius: 10px;"></span>
                                Có thể bạn sẽ thích
                            </h4>
							@include('banhang.partials.product_grid', ['products' => $related_products, 'col_class' => 'col-sm-4', 'items_per_row' => 3])
						</div>
					</div>

					<div class="col-sm-3 aside">
						<div class="widget" style="background: #fff; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); padding: 25px; border: 1px solid #eee; margin-bottom: 40px;">
							<h3 class="widget-title" style="font-weight: 800; color: #333; font-size: 18px; text-transform: uppercase; margin-top: 0; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid #f0f0f0;">🔥 Bán chạy nhất</h3>
							<div class="widget-body">
								<div class="beta-sales beta-lists">
									@foreach($best_sellers as $bs)
										<div class="media beta-sales-item" style="margin-bottom: 20px; border-bottom: 1px dashed #eee; padding-bottom: 15px;">
											<a class="pull-left" href="{{ route('banhang.detail', $bs->id) }}">
                                                <img src="{{ str_starts_with($bs->image, "http") ? $bs->image : asset("source/image/product/" . $bs->image) }}" alt="" style="width: 60px; height: 60px; object-fit: cover; border-radius: 10px;">
                                            </a>
											<div class="media-body">
												<a href="{{ route('banhang.detail', $bs->id) }}" style="font-weight: bold; color: #333; font-size: 14px; text-decoration: none; display: block; margin-bottom: 5px;">{{ $bs->name }}</a>
												<span style="color: #d11329; font-weight: bold; font-size: 14px;">{{ number_format($bs->promotion_price == 0 ? $bs->unit_price : $bs->promotion_price) }}đ</span>
											</div>
										</div>
									@endforeach
								</div>
							</div>
						</div>

						<div class="widget" style="background: #fff; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); padding: 25px; border: 1px solid #eee;">
							<h3 class="widget-title" style="font-weight: 800; color: #333; font-size: 18px; text-transform: uppercase; margin-top: 0; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid #f0f0f0;">✨ Món mới ra lò</h3>
							<div class="widget-body">
								<div class="beta-sales beta-lists">
									@foreach($new_products as $np)
										<div class="media beta-sales-item" style="margin-bottom: 20px; border-bottom: 1px dashed #eee; padding-bottom: 15px;">
											<a class="pull-left" href="{{ route('banhang.detail', $np->id) }}">
                                                <img src="{{ str_starts_with($np->image, "http") ? $np->image : asset("source/image/product/" . $np->image) }}" alt="" style="width: 60px; height: 60px; object-fit: cover; border-radius: 10px;">
                                            </a>
											<div class="media-body">
												<a href="{{ route('banhang.detail', $np->id) }}" style="font-weight: bold; color: #333; font-size: 14px; text-decoration: none; display: block; margin-bottom: 5px;">{{ $np->name }}</a>
												<span style="color: #d11329; font-weight: bold; font-size: 14px;">{{ number_format($np->unit_price) }}đ</span>
											</div>
										</div>
									@endforeach
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

    <style>
        .size-opt:not(.active):hover { 
            border-color: #d11329 !important; 
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .size-opt.active {
            transform: translateY(-2px);
            background: #d11329 !important;
            border-color: #d11329 !important;
            color: #fff !important;
            box-shadow: 0 8px 20px rgba(209, 19, 41, 0.2);
        }
        .size-opt.active span { color: #fff !important; }
        .size-opt.active span:last-child { opacity: 0.8; }
        .qty-btn:hover { 
            background: #f0f0f0 !important; 
            transform: scale(1.05);
        }
        .btn-add-to-cart-icon-ajax:hover { 
            background: #fff5f6 !important; 
            transform: translateY(-3px); 
            box-shadow: 0 8px 20px rgba(209, 19, 41, 0.1); 
        }
        .btn-add-to-cart-ajax:hover { 
            background: #b01022 !important; 
            transform: translateY(-3px); 
            box-shadow: 0 15px 35px rgba(209, 19, 41, 0.4); 
        }
        .tabs li a { transition: 0.3s; }
        .tabs li:not(.active) a:hover { color: #d11329 !important; }
        .beta-sales-item:last-child { border: none !important; margin-bottom: 0 !important; padding-bottom: 0 !important; }
    </style>
@endsection

@section('script')
    <script>
        jQuery(document).ready(function ($) {
            // Size Selection
            $('.size-opt').on('click', function() {
                $('.size-opt').removeClass('active');
                $(this).addClass('active');
                
                var label = $(this).data('label');
                var size = $(this).find('span:first').text().trim(); // L, M, S
                $('#selected-size-label').text('Size ' + label);
                
                // Dynamic price adjustment logic
                var basePrice = parseInt($('.price-container').data('base-price'));
                var newPrice = basePrice;
                
                if (size === 'S') {
                    newPrice = Math.max(0, basePrice - 30000);
                } else if (size === 'L') {
                    newPrice = basePrice + 30000;
                }
                
                $('.dynamic-price').text(newPrice.toLocaleString('vi-VN'));
            });

            // Quantity Update
            $('.qty-btn').on('click', function() {
                var delta = $(this).data('delta');
                var $valSpan = $(this).siblings('.qty-val');
                var current = parseInt($valSpan.text());
                current += delta;
                if (current < 1) current = 1;
                $valSpan.text(current);
            });

            $('.woocommerce-tabs .tabs li a').on('click', function(e) {
                e.preventDefault();
                var target = $(this).attr('href');
                $('.woocommerce-tabs .tabs li').removeClass('active');
                $(this).parent().addClass('active');
                
                $('.woocommerce-tabs .panel').hide();
                $(target).fadeIn();
                
                // Update styles
                $('.woocommerce-tabs .tabs li a').css({'color': '#777', 'border-bottom': 'none'});
                $(this).css({'color': '#d11329', 'border-bottom': '3px solid #d11329'});
            });
        });
    </script>
@endsection
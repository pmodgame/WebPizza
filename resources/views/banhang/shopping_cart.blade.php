@extends('banhang.layout.master')
@section('content')
	<div class="inner-header">
		<div class="container">
			<div class="pull-left">
				<h6 class="inner-title">Giỏ hàng</h6>
			</div>
			<div class="pull-right">
				<div class="beta-breadcrumb font-large">
					<a href="{{ route('banhang.home') }}">Trang chủ</a> / <span>Giỏ hàng</span>
				</div>
			</div>
			<div class="clearfix"></div>
		</div>
	</div>
	
	<div class="container">
		<div id="content">
			
			<div class="table-responsive">
				<!-- Shop Products Table -->
				<table class="shop_table beta-shopping-cart-table" cellspacing="0">
					<thead>
						<tr>
							<th class="product-name">Sản phẩm</th>
							<th class="product-price">Giá</th>
							<th class="product-status">Trạng thái</th>
							<th class="product-quantity">Số lượng</th>
							<th class="product-subtotal">Tổng</th>
							<th class="product-remove">Xóa</th>
						</tr>
					</thead>
					<tbody>
					@if(Session::has('cart'))
						@foreach($product_cart as $key => $product)
						<tr class="cart_item">
							<td class="product-name">
								<div class="media">
									<img class="pull-left" src="{{ str_starts_with($product["item"]["image"], "http") ? $product["item"]["image"] : asset("source/image/product/" . $product["item"]["image"]) }}" alt="" height="50">
									<div class="media-body">
										<p class="font-large table-title">{{ $product['item']['name'] }} - Size {{ $product['size'] ?? 'M' }}</p>
									</div>
								</div>
							</td>

							<td class="product-price">
								<span class="amount">{{ number_format($product['item']['promotion_price'] == 0 ? $product['item']['unit_price'] : $product['item']['promotion_price']) }} đ</span>
							</td>

							<td class="product-status">
								Còn hàng
							</td>

							<td class="product-quantity">
								<form action="{{ route('banhang.updatecart', $key) }}" method="POST" style="display:flex;">
									@csrf
									<input type="number" name="qty" value="{{ $product['qty'] }}" min="1" style="width: 50px; text-align: center; border: 1px solid #ccc;">
									<button type="submit" style="background: none; border: none; color: #3498db; margin-left: 5px;" title="Cập nhật">
										<i class="fa fa-refresh"></i>
									</button>
								</form>
							</td>

							<td class="product-subtotal">
								<span class="amount" style="color: #d32f2f; font-weight: bold;">{{ number_format($product['price']) }} đ</span>
							</td>

							<td class="product-remove">
								<a href="{{ route('banhang.xoagiohang', $key) }}" class="remove" title="Xóa sản phẩm"><i class="fa fa-trash-o" style="color: red;"></i></a>
							</td>
						</tr>
						@endforeach
					@else
						<tr><td colspan="6" class="text-center">Giỏ hàng của bạn đang trống!</td></tr>
					@endif
					</tbody>

					<tfoot>
						<tr>
							<td colspan="6" class="actions">

								<div class="coupon">
									<label for="coupon_code">Mã giảm giá</label> 
									<input type="text" name="coupon_code" value="" placeholder="Nhập mã..."> 
									<button type="submit" class="beta-btn primary" name="apply_coupon">Áp dụng <i class="fa fa-chevron-right"></i></button>
								</div>
								
								<button type="submit" class="beta-btn primary" name="update_cart">Cập nhật giỏ hàng <i class="fa fa-chevron-right"></i></button> 
								<button type="submit" class="beta-btn primary" name="proceed">Tiến hành thanh toán <i class="fa fa-chevron-right"></i></button>
							</td>
						</tr>
					</tfoot>
				</table>
				<!-- End of Shop Table Products -->
			</div>


			<!-- Cart Collaterals -->
			<div class="cart-collaterals">

				<form class="shipping_calculator pull-left" action="#" method="post">
					<h2><a href="#" class="shipping-calculator-button">Tính phí vận chuyển <span>↓</span></a></h2>

					<section class="shipping-calculator-form " style="display: none;">

						<p class="form-row form-row-wide">
							<select name="calc_shipping_country" id="calc_shipping_country" class="country_to_state" style="padding:10px;" rel="calc_shipping_state">
								<option value="">Chọn quốc gia...</option>
								<option value="GB" selected="selected">United Kingdom (UK)</option>
								<option value="US">United States (US)</option>
								<option value="VN">Vietnam</option>			
							</select>
						</p>

						<p class="form-row form-row-wide">
							<input type="hidden" name="calc_shipping_state" id="calc_shipping_state" placeholder="State / county">
						</p>
						<p class="form-row form-row-wide">
							<input type="text" class="input-text" value="" placeholder="Mã bưu điện" name="calc_shipping_postcode" id="calc_shipping_postcode">
						</p>
						<p><button type="submit" name="calc_shipping" value="1" class="beta-btn primary pull-right">Cập nhật tổng tiền</button></p>
					</section>
				</form>

				<div class="cart-totals pull-right">
					<div class="cart-totals-row"><h5 class="cart-total-title">Tổng cộng</h5></div>
					<div class="cart-totals-row"><span>Tạm tính:</span> <span>{{ Session::has('cart') ? number_format(Session::get('cart')->totalPrice) . ' đ' : '0 đ' }}</span></div>
					<div class="cart-totals-row"><span>Vận chuyển:</span> <span>Miễn phí</span></div>
					<div class="cart-totals-row"><span>Tổng thanh toán:</span> <span style="color: #d32f2f; font-weight: bold; font-size: 18px;">{{ Session::has('cart') ? number_format(Session::get('cart')->totalPrice) . ' đ' : '0 đ' }}</span></div>
				</div>

				<div class="clearfix"></div>
			</div>
			<!-- End of Cart Collaterals -->
			<div class="clearfix"></div>

		</div> <!-- #content -->
	</div> <!-- .container -->
@endsection

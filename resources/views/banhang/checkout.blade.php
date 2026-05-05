@extends('banhang.layout.master')
@section('content')
    <div class="inner-header" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1513104890138-7c749659a591?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'); background-size: cover; background-position: center; padding: 60px 0; color: #fff; margin-bottom: 50px;">
        <div class="container text-center">
            <h2 style="font-size: 36px; font-weight: 800; text-transform: uppercase; letter-spacing: 2px;">Hoàn tất đặt hàng</h2>
            <div class="beta-breadcrumb" style="margin-top: 10px; font-size: 14px; color: #ddd;">
                <a href="{{ route('banhang.home') }}" style="color: #fff;">Trang chủ</a> / <span style="color: #ff9800;">Thanh toán</span>
            </div>
        </div>
    </div>
    
    <div class="container">
        <div id="content" style="padding-bottom: 80px;">
            <form action="{{ route('banhang.postdathang') }}" method="post" class="beta-form-checkout">
                @csrf
                <div class="row">
                    <div class="col-sm-7">
                        <div class="checkout-card" style="background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.05); border: 1px solid #f0f0f0;">
                            @if(Session::has('success'))
                                <div class="alert alert-success" style="border-radius: 12px; border: none; background: #e8f5e9; color: #2e7d32; padding: 20px; margin-bottom: 30px;">
                                    <i class="fa fa-check-circle"></i> {{ Session::get('success')}}
                                </div>
                            @endif
                            
                            <h4 style="font-weight: 800; color: #333; margin-bottom: 30px; display: flex; align-items: center;">
                                <span style="width: 35px; height: 35px; background: #d32f2f; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 16px; margin-right: 15px;">1</span>
                                Thông tin giao hàng
                            </h4>

                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group mb-4">
                                        <label style="font-weight: 600; color: #555; margin-bottom: 8px;">Họ và tên của bạn *</label>
                                        <input type="text" name="name" placeholder="Ví dụ: Nguyễn Văn A" required style="width: 100%; padding: 12px 20px; border: 1px solid #ddd; border-radius: 10px; outline: none; transition: all 0.3s;" class="checkout-input">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group mb-4">
                                        <label style="font-weight: 600; color: #555; margin-bottom: 8px;">Giới tính</label>
                                        <div style="display: flex; gap: 20px; padding: 10px 0;">
                                            <label style="font-weight: 400; cursor: pointer;"><input type="radio" name="gender" value="nam" checked style="margin-right: 8px;"> Nam</label>
                                            <label style="font-weight: 400; cursor: pointer;"><input type="radio" name="gender" value="nữ" style="margin-right: 8px;"> Nữ</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group mb-4">
                                        <label style="font-weight: 600; color: #555; margin-bottom: 8px;">Số điện thoại *</label>
                                        <input type="text" name="phone_number" placeholder="Nhập số điện thoại" required style="width: 100%; padding: 12px 20px; border: 1px solid #ddd; border-radius: 10px; outline: none;" class="checkout-input">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-4">
                                <label style="font-weight: 600; color: #555; margin-bottom: 8px;">Địa chỉ Email *</label>
                                <input type="email" name="email" placeholder="example@gmail.com" required style="width: 100%; padding: 12px 20px; border: 1px solid #ddd; border-radius: 10px; outline: none;" class="checkout-input">
                            </div>

                            <div class="form-group mb-4">
                                <label style="font-weight: 600; color: #555; margin-bottom: 8px;">Địa chỉ nhận hàng chi tiết *</label>
                                <input type="text" name="address" placeholder="Số nhà, tên đường, phường/xã..." required style="width: 100%; padding: 12px 20px; border: 1px solid #ddd; border-radius: 10px; outline: none;" class="checkout-input">
                            </div>

                            <div class="form-group">
                                <label style="font-weight: 600; color: #555; margin-bottom: 8px;">Ghi chú thêm (Nếu có)</label>
                                <textarea name="notes" placeholder="Lời nhắn cho shipper hoặc yêu cầu đặc biệt..." style="width: 100%; padding: 12px 20px; border: 1px solid #ddd; border-radius: 10px; height: 100px; outline: none;" class="checkout-input"></textarea>
                            </div>

                            <div class="space40">&nbsp;</div>

                            <h4 style="font-weight: 800; color: #333; margin-bottom: 30px; display: flex; align-items: center;">
                                <span style="width: 35px; height: 35px; background: #d32f2f; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 16px; margin-right: 15px;">2</span>
                                Hình thức thanh toán
                            </h4>
                            
                            <div class="payment-methods-grid" style="display: grid; gap: 15px;">
                                <label class="payment-item" style="display: flex; align-items: center; padding: 20px; border: 2px solid #eee; border-radius: 15px; cursor: pointer; transition: all 0.3s;">
                                    <input type="radio" name="payment_method" value="COD" checked style="margin-right: 15px; width: 20px; height: 20px;">
                                    <div style="display: flex; align-items: center; gap: 15px;">
                                        <div style="width: 50px; height: 50px; background: #fff8e1; color: #ffa000; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                                            <i class="fa fa-truck"></i>
                                        </div>
                                        <div>
                                            <strong style="display: block; font-size: 16px;">Thanh toán khi nhận hàng (COD)</strong>
                                            <span style="font-size: 13px; color: #888;">Trả tiền mặt khi Shipper giao bánh tới.</span>
                                        </div>
                                    </div>
                                </label>

                                <label class="payment-item" style="display: flex; align-items: center; padding: 20px; border: 2px solid #eee; border-radius: 15px; cursor: pointer; transition: all 0.3s;">
                                    <input type="radio" name="payment_method" value="ATM" style="margin-right: 15px; width: 20px; height: 20px;">
                                    <div style="display: flex; align-items: center; gap: 15px;">
                                        <div style="width: 50px; height: 50px; background: #e3f2fd; color: #1976d2; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                                            <i class="fa fa-bank"></i>
                                        </div>
                                        <div>
                                            <strong style="display: block; font-size: 16px;">Chuyển khoản ngân hàng</strong>
                                            <span style="font-size: 13px; color: #888;">Quét mã QR hoặc chuyển khoản MB Bank.</span>
                                        </div>
                                    </div>
                                </label>
                                <div id="bank-info" style="display: none; background: #f8f9fa; padding: 20px; border-radius: 12px; border: 1px dashed #ddd; margin-top: -5px; animation: slideDown 0.3s ease-out;">
                                    <p style="margin-bottom: 5px;"><strong>Chủ TK:</strong> PHAM DO PHUOC</p>
                                    <p style="margin-bottom: 5px;"><strong>Số TK:</strong> <span style="color: #d32f2f; font-weight: bold; font-size: 18px;">0779426584</span></p>
                                    <p style="margin-bottom: 0;"><strong>Ngân hàng:</strong> MB BANK (Chi nhánh Đà Nẵng)</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-5">
                        <div class="order-summary-card" style="background: #fff; padding: 35px; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.05); border: 1px solid #f0f0f0; position: sticky; top: 100px;">
                            <h4 style="font-weight: 800; color: #333; margin-bottom: 25px; border-bottom: 2px solid #f5f5f5; padding-bottom: 15px;">Tóm tắt đơn hàng</h4>
                            
                            <div class="order-items-list" style="max-height: 400px; overflow-y: auto; margin-bottom: 25px; padding-right: 10px;">
                                @if(Session::has('cart'))
                                    @foreach($productCarts as $product)
                                    <div class="checkout-product-item" style="display: flex; gap: 15px; margin-bottom: 20px; align-items: center;">
                                        <div style="position: relative;">
                                            <img src="{{ str_starts_with($product['item']['image'], 'http') ? $product['item']['image'] : asset('source/image/product/' . $product['item']['image']) }}" style="width: 70px; height: 70px; border-radius: 12px; object-fit: cover; border: 1px solid #eee;">
                                            <span style="position: absolute; top: -10px; right: -10px; background: #d32f2f; color: #fff; width: 22px; height: 22px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: bold;">{{ $product['qty'] }}</span>
                                        </div>
                                        <div style="flex: 1;">
                                            <h6 style="font-weight: bold; margin: 0; color: #333; font-size: 15px;">{{ $product['item']['name'] }}</h6>
                                            <span style="font-size: 12px; color: #888;">Size: {{ $product['size'] ?? 'M' }}</span>
                                        </div>
                                        <div style="text-align: right;">
                                            <strong style="color: #333; font-size: 14px;">{{ number_format($product['price']) }} đ</strong>
                                        </div>
                                    </div>
                                    @endforeach
                                @else
                                    <p class="text-center" style="padding: 30px 0; color: #999;">Giỏ hàng trống.</p>
                                @endif
                            </div>

                            <div class="coupon-section" style="background: #fdfdfd; padding: 20px; border-radius: 15px; border: 1px solid #eee; margin-bottom: 25px;">
                                <div class="input-group">
                                    <input type="text" id="coupon_code_input" name="coupon_code" class="form-control" placeholder="Nhập mã ưu đãi..." style="height: 45px; border-radius: 10px 0 0 10px; border: 1px solid #ddd; border-right: none;">
                                    <span class="input-group-btn">
                                        <button class="btn btn-primary" type="button" id="apply_coupon" style="height: 45px; border-radius: 0 10px 10px 0; padding: 0 20px; font-weight: bold;">Áp dụng</button>
                                    </span>
                                </div>
                                <div id="coupon-message" style="margin-top: 8px; font-size: 12px;"></div>
                            </div>

                            <div class="totals-area" style="border-top: 1px dashed #ddd; padding-top: 20px;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                                    <span style="color: #777;">Tạm tính:</span>
                                    <strong style="color: #333;">{{ number_format($totalPrice) }} đ</strong>
                                </div>
                                <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                                    <span style="color: #777;">Phí vận chuyển:</span>
                                    <strong style="color: #333;">+ {{ number_format($shipping_fee) }} đ</strong>
                                    <input type="hidden" name="shipping_fee" value="{{ $shipping_fee }}">
                                </div>
                                <div id="discount-row" style="display: none; justify-content: space-between; margin-bottom: 12px; color: #d32f2f;">
                                    <span>Giảm giá:</span>
                                    <strong id="discount-val">- 0 đ</strong>
                                    <input type="hidden" name="discount_amount" id="discount_amount" value="0">
                                </div>
                                <div style="display: flex; justify-content: space-between; margin-top: 20px; padding-top: 20px; border-top: 2px solid #333;">
                                    <span style="font-weight: 800; font-size: 18px; color: #333;">TỔNG CỘNG:</span>
                                    <span id="final-total" style="font-weight: 800; font-size: 24px; color: #d32f2f;">{{ number_format($totalPrice + $shipping_fee) }} đ</span>
                                </div>
                            </div>

                            <button type="submit" class="btn-checkout-final" style="width: 100%; background: #d32f2f; color: #fff; border: none; padding: 18px; border-radius: 15px; font-size: 18px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; margin-top: 30px; cursor: pointer; transition: all 0.3s; box-shadow: 0 10px 20px rgba(211, 47, 47, 0.2);">
                                Xác nhận đặt hàng <i class="fa fa-chevron-right" style="margin-left: 10px; font-size: 14px;"></i>
                            </button>
                            
                            <p style="text-align: center; margin-top: 20px; font-size: 13px; color: #888;">
                                <i class="fa fa-lock"></i> Thanh toán an toàn & bảo mật
                            </p>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <style>
        .checkout-input:focus {
            border-color: #d32f2f !important;
            box-shadow: 0 0 0 4px rgba(211, 47, 47, 0.1) !important;
        }
        .payment-item:hover {
            border-color: #d32f2f !important;
            background: #fff5f5;
        }
        input[type="radio"]:checked + div strong {
            color: #d32f2f;
        }
        .payment-item input[type="radio"]:checked ~ div {
            transform: translateX(5px);
            transition: all 0.3s;
        }
        .btn-checkout-final:hover {
            background: #b71c1c;
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(211, 47, 47, 0.3);
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        /* Custom Scrollbar for items list */
        .order-items-list::-webkit-scrollbar {
            width: 5px;
        }
        .order-items-list::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        .order-items-list::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 10px;
        }
    </style>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            var subtotal = {{ $totalPrice ?? 0 }};
            var shipping = {{ $shipping_fee ?? 0 }};

            // Toggle Bank Info
            $('input[name="payment_method"]').change(function() {
                if ($(this).val() == 'ATM') {
                    $('#bank-info').slideDown();
                } else {
                    $('#bank-info').slideUp();
                }
            });
            
            // Coupon Logic
            $('#apply_coupon').click(function() {
                var code = $('#coupon_code_input').val();
                if (code == '') return;
                
                $(this).html('<i class="fa fa-spinner fa-spin"></i>');
                var btn = $(this);

                $.ajax({
                    url: '{{ route("banhang.checkCoupon") }}',
                    type: 'POST',
                    data: {
                        code: code,
                        totalPrice: subtotal,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        btn.text('Áp dụng');
                        if (response.success) {
                            $('#discount-row').css('display', 'flex');
                            $('#discount-val').text('- ' + response.discount_fmt);
                            $('#discount_amount').val(response.discount);
                            
                            var finalTotal = (subtotal - response.discount) + shipping;
                            $('#final-total').text(new Intl.NumberFormat().format(finalTotal) + ' đ');
                            
                            $('#coupon-message').html('<span style="color: #2e7d32; font-weight: bold;"><i class="fa fa-check"></i> ' + response.message + '</span>');
                            $('#coupon_code_input').attr('readonly', true).css('background', '#f0f0f0');
                            btn.attr('disabled', true).css('opacity', '0.5');
                        } else {
                            $('#coupon-message').html('<span style="color: #d32f2f;"><i class="fa fa-exclamation-triangle"></i> ' + response.message + '</span>');
                        }
                    }
                });
            });
        });
    </script>
@endsection

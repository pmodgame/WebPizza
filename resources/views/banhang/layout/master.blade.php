<!doctype html>
<html lang="vi">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Pizza PMOD</title>
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<link href='http://fonts.googleapis.com/css?family=Dosis:300,400' rel='stylesheet' type='text/css'>
	<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,300' rel='stylesheet' type='text/css'>
	<link rel="stylesheet" href="http://netdna.bootstrapcdn.com/bootstrap/3.1.0/css/bootstrap.min.css">
	<link rel="stylesheet" href="{{ asset('source/assets/dest/css/font-awesome.min.css') }}">
	<link rel="stylesheet" href="{{ asset('source/assets/dest/vendors/colorbox/example3/colorbox.css') }}">
	<link rel="stylesheet" href="{{ asset('source/assets/dest/rs-plugin/css/settings.css') }}">
	<link rel="stylesheet" href="{{ asset('source/assets/dest/rs-plugin/css/responsive.css') }}">
	<link rel="stylesheet" title="style" href="{{ asset('source/assets/dest/css/style.css') }}">
	<link rel="stylesheet" href="{{ asset('source/assets/dest/css/animate.css') }}">
	<link rel="stylesheet" title="style" href="{{ asset('source/assets/dest/css/huong-style.css') }}">
	<!-- INJECTED PREMIUM BAKERY THEME OVERRIDE -->
	<link rel="stylesheet" title="style" href="{{ asset('source/assets/dest/css/premium-bakery.css') }}">
</head>

<body>

	@include('banhang.layout.header')

	@yield('content')

	@include('banhang.layout.footer')

	<!-- include js files -->
	<script src="{{ asset('source/assets/dest/js/jquery.js') }}"></script>
	<script src="{{ asset('source/assets/dest/vendors/jqueryui/jquery-ui-1.10.4.custom.min.js') }}"></script>
	<script src="http://netdna.bootstrapcdn.com/bootstrap/3.1.0/js/bootstrap.min.js"></script>
	<script src="{{ asset('source/assets/dest/vendors/bxslider/jquery.bxslider.min.js') }}"></script>
	<script src="{{ asset('source/assets/dest/vendors/colorbox/jquery.colorbox-min.js') }}"></script>
	<script src="{{ asset('source/assets/dest/vendors/animo/Animo.js') }}"></script>
	<script src="{{ asset('source/assets/dest/vendors/dug/dug.js') }}"></script>
	<script src="{{ asset('source/assets/dest/js/scripts.min.js') }}"></script>
	<script src="{{ asset('source/assets/dest/rs-plugin/js/jquery.themepunch.tools.min.js') }}"></script>
	<script src="{{ asset('source/assets/dest/rs-plugin/js/jquery.themepunch.revolution.min.js') }}"></script>
	<script src="{{ asset('source/assets/dest/js/waypoints.min.js') }}"></script>
	<script src="{{ asset('source/assets/dest/js/wow.min.js') }}"></script>
	<!--customjs-->
	<script src="{{ asset('source/assets/dest/js/custom2.js') }}"></script>
	<script>
		jQuery(document).ready(function ($) {
			$(window).scroll(function () {
				if ($(this).scrollTop() > 150) {
					$(".header-bottom").addClass('fixNav')
				} else {
					$(".header-bottom").removeClass('fixNav')
				}
			});
		});
	</script>
	@yield('script')

    <script>
        jQuery(document).ready(function($) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });

            // Global Toast Function
            window.showToast = function(message, type = 'success') {
                if (!message) return;
                
                const container = $('#toast-container');
                const id = 'toast-' + Date.now();
                const icon = type === 'success' ? 'fa-check' : 'fa-exclamation-triangle';
                const iconBg = type === 'success' ? '#10b981' : '#f59e0b';

                const toastHtml = `
                    <div id="${id}" class="toast-notification">
                        <div class="toast-icon" style="background: ${iconBg}">
                            <i class="fa ${icon}"></i>
                        </div>
                        <div class="toast-message">${message}</div>
                    </div>
                `;

                container.append(toastHtml);
                const toast = $('#' + id);

                // Delay to ensure CSS transition works
                setTimeout(() => {
                    toast.addClass('show');
                }, 10);

                // Auto hide after 4 seconds
                setTimeout(() => {
                    toast.addClass('hide');
                    setTimeout(() => {
                        toast.remove();
                    }, 600);
                }, 4000);
            };

            // Check for various session messages on load
            @if(Session::has('success'))
                showToast("{{ Session::get('success') }}");
            @elseif(Session::has('message'))
                showToast("{{ Session::get('message') }}");
            @elseif(Session::has('error'))
                showToast("{{ Session::get('error') }}", "error");
            @elseif(Session::has('danger'))
                showToast("{{ Session::get('danger') }}", "error");
            @endif

            // Cart Icon AJAX (Stay on page)
            $(document).on('click', '.btn-add-to-cart-icon-ajax', function(e) {
                e.preventDefault();
                var btn = $(this);
                var id = btn.data('id');
                // Check if we are in product detail page with controls
                var qtyBox = btn.closest('.pizza-controls, .pizza-item, .price-container').find('.qty-val');
                var qty = qtyBox.length > 0 ? parseInt(qtyBox.text()) : 1;
                var sizeBox = btn.closest('.pizza-controls, .pizza-item, .price-container').find('.size-opt.active');
                var size = sizeBox.length > 0 ? (sizeBox.data('size') || sizeBox.text().trim()) : 'M';
                
                $.ajax({
                    url: '{{ route("banhang.addtocart.ajax") }}',
                    type: 'POST',
                    data: {
                        id: id,
                        qty: qty,
                        size: size,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if(response.success) {
                            showToast(response.message);
                            if(response.cart_html) {
                                $('#cart-container').html(response.cart_html);
                            }
                        } else {
                            showToast(response.message, 'error');
                        }
                    },
                    error: function() {
                        showToast('Lỗi hệ thống.', 'error');
                    }
                });
            });

            $(document).on('click', '.btn-add-to-cart-ajax', function(e) {
                e.preventDefault();
                var btn = $(this);
                var id = btn.data('id');
                var qtyBox = btn.closest('.pizza-controls, .pizza-item, .price-container').find('.qty-val');
                var qty = qtyBox.length > 0 ? parseInt(qtyBox.text()) : 1;
                var sizeBox = btn.closest('.pizza-controls, .pizza-item, .price-container').find('.size-opt.active');
                var size = sizeBox.length > 0 ? (sizeBox.data('size') || sizeBox.text().trim()) : 'M';
                var originalHtml = btn.html();

                btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');
                
                $.ajax({
                    url: '{{ route('banhang.buynow.ajax', [], false) }}',
                    type: 'POST',
                    data: {
                        id: id,
                        qty: qty,
                        size: size,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if(response.success) {
                            showToast('Đã thêm sản phẩm vào giỏ hàng!');
                            setTimeout(() => {
                                window.location.href = '{{ route('banhang.getdathang', [], false) }}';
                            }, 800);
                        } else {
                            showToast(response.message, 'error');
                            btn.prop('disabled', false).html(originalHtml);
                        }
                    },
                    error: function(xhr) {
                        showToast('Lỗi hệ thống hoặc phiên làm việc hết hạn.', 'error');
                        btn.prop('disabled', false).html(originalHtml);
                    }
                });
            });

            // Toggle Cart Dropdown (Delegated)
            $(document).on('click', '.beta-select', function(e) {
                e.stopPropagation();
                var dropdown = $(this).next('.beta-dropdown');
                $('.beta-dropdown').not(dropdown).slideUp(); // Close others
                dropdown.slideToggle();
            });

            $(document).on('click', function() {
                $('.beta-dropdown').slideUp();
            });

            $(document).on('click', '.beta-dropdown', function(e) {
                e.stopPropagation();
            });

            // Update Cart Qty AJAX (Delegated)
            $(document).on('click', '.update-cart-qty', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var qty = $(this).data('qty');
                
                if(qty < 0) return;

                $.ajax({
                    url: '{{ route("banhang.updatecart.ajax") }}',
                    type: 'POST',
                    data: {
                        id: id,
                        qty: qty,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if(response.success) {
                            if(response.cart_html) {
                                $('#cart-container').html(response.cart_html);
                                // Re-open dropdown after replacement
                                $('#cart-container .beta-dropdown').show();
                            }
                        } else {
                            showToast(response.message, 'error');
                        }
                    },
                    error: function() {
                        showToast('Lỗi hệ thống.', 'error');
                    }
                });
            });

            // Delete item AJAX (Delegated)
            $(document).on('click', '.cart-item-delete', function(e) {
                e.preventDefault();
                var url = $(this).attr('href');
                
                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        location.reload(); 
                    },
                    error: function() {
                        location.reload();
                    }
                });
            });

            // Wishlist AJAX
            $(document).on('click', '.btn-wishlist-ajax', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var btn = $(this);
                
                $.ajax({
                    url: '{{ url("/add-wishlist") }}/' + id,
                    type: 'GET',
                    success: function(response) {
                        if(response.success) {
                            showToast(response.message);
                            btn.find('i').removeClass('fa-heart').addClass('fa-heart').css('color', '#fff'); // Visual feedback
                        } else {
                            showToast(response.message, 'error');
                        }
                    },
                    error: function() {
                        showToast('Lỗi hệ thống.', 'error');
                    }
                });
            });
        });
    </script>
    <div id="toast-container"></div>
</body>

</html>
@extends('banhang.layout.master')
@section('content')
	<div class="inner-header" style="background: #f8f9fa; padding: 30px 0; border-bottom: 1px solid #eee; margin-bottom: 40px;">
		<div class="container">
			<div class="pull-left">
				<h2 class="inner-title" style="font-weight: 800; color: #333; text-transform: uppercase; letter-spacing: 1px; margin: 0;">{{ $loai_hien_tai->name }}</h2>
			</div>
			<div class="pull-right" style="margin-top: 10px;">
				<div class="beta-breadcrumb font-large" style="font-size: 14px; color: #888;">
					<a href="{{ route('banhang.home') }}" style="color: #d11329; font-weight: bold;">Trang chủ</a> / <span style="color: #333;">{{ $loai_hien_tai->name }}</span>
				</div>
			</div>
			<div class="clearfix"></div>
		</div>
	</div>

	<div class="container">
		<div id="content" class="space-top-none">
			<div class="main-content">
				<div class="row">
					<!-- Redesigned Sidebar -->
					<div class="col-sm-3">
                        <div class="sidebar-card" style="background: #fff; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow: hidden; border: 1px solid #eee;">
                            <div style="background: #d11329; color: #fff; padding: 15px 20px; font-weight: bold; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; display: flex; align-items: center; gap: 10px;">
                                <i class="fa fa-bars"></i> Danh mục thực đơn
                            </div>
                            <ul class="aside-menu" style="list-style: none; padding: 10px 0; margin: 0;">
                                @foreach($loai_sp as $loai)
                                <li style="transition: 0.3s;">
                                    <a href="{{ route('banhang.product_type', $loai->id) }}" 
                                       style="display: flex; align-items: center; gap: 12px; padding: 12px 20px; text-decoration: none; font-weight: 600; font-size: 14px; transition: 0.3s;
                                              {{ $loai->id == $loai_hien_tai->id ? 'background: #fff5f6; color: #d11329; border-left: 4px solid #d11329;' : 'color: #555; border-left: 4px solid transparent;' }}">
                                        @php
                                            $icon = 'fa-chevron-right';
                                            $name = strtolower($loai->name);
                                            if(str_contains($name, 'pizza')) $icon = 'fa-dot-circle-o';
                                            elseif(str_contains($name, 'mì') || str_contains($name, 'pasta')) $icon = 'fa-cutlery';
                                            elseif(str_contains($name, 'uống') || str_contains($name, 'nước')) $icon = 'fa-glass';
                                            elseif(str_contains($name, 'salad')) $icon = 'fa-leaf';
                                            elseif(str_contains($name, 'combo')) $icon = 'fa-th-large';
                                            elseif(str_contains($name, 'khác')) $icon = 'fa-ellipsis-h';
                                        @endphp
                                        <i class="fa {{ $icon }}" style="width: 20px; text-align: center; opacity: 0.8;"></i>
                                        {{ $loai->name }}
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                        </div>

                        <!-- Promotion Banner (Optional) -->
                        <div style="margin-top: 30px; border-radius: 12px; overflow: hidden; position: relative;">
                            <img src="https://images.unsplash.com/photo-1513104890138-7c749659a591?q=80&w=2070&auto=format&fit=crop" style="width: 100%; height: 200px; object-fit: cover;">
                            <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.8), transparent); display: flex; flex-direction: column; justify-content: flex-end; padding: 20px; color: #fff;">
                                <div style="font-weight: bold; font-size: 18px;">GIẢM ĐẾN 50%</div>
                                <div style="font-size: 12px; opacity: 0.8;">Cho các loại Pizza mới!</div>
                            </div>
                        </div>
					</div>

					<!-- Main Content -->
					<div class="col-sm-9">
						<div class="beta-products-list">
							<h4 style="font-weight: 800; color: #333; margin-bottom: 25px; display: flex; align-items: center; gap: 10px;">
                                <span style="width: 5px; height: 25px; background: #d11329; border-radius: 10px;"></span>
                                Sản phẩm {{ $loai_hien_tai->name }}
                            </h4>
							<div class="beta-products-details" style="margin-bottom: 20px;">
								<p class="pull-left" style="color: #777; font-style: italic;">Tìm thấy <span style="color: #d11329; font-weight: bold;">{{ count($sp_theoloai) }}</span> món ngon</p>
								<div class="clearfix"></div>
							</div>
							@include('banhang.partials.product_grid', ['products' => $sp_theoloai])
							<div class="row" style="margin-top: 30px;">
                                <div style="display: flex; justify-content: center; width: 100%;">
                                    {{ $sp_theoloai->links() }}
                                </div>
                            </div>
						</div>

						<div style="height: 60px;">&nbsp;</div>

						<div class="beta-products-list">
							<h4 style="font-weight: 800; color: #333; margin-bottom: 25px; display: flex; align-items: center; gap: 10px;">
                                <span style="width: 5px; height: 25px; background: #999; border-radius: 10px;"></span>
                                Gợi ý món khác
                            </h4>
							@include('banhang.partials.product_grid', ['products' => $sp_khac])
							<div class="row" style="margin-top: 30px;">
                                <div style="display: flex; justify-content: center; width: 100%;">
                                    {{ $sp_khac->links() }}
                                </div>
                            </div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

    <style>
        .aside-menu li a:hover {
            background: #f9f9f9 !important;
            color: #d11329 !important;
            padding-left: 25px !important;
        }
        /* Phân trang kiểu mới */
        .pagination { display: flex; gap: 5px; }
        .pagination li span, .pagination li a {
            padding: 8px 16px;
            border-radius: 8px;
            border: 1px solid #eee;
            color: #555;
            text-decoration: none;
            transition: 0.3s;
        }
        .pagination li.active span {
            background: #d11329;
            color: #fff;
            border-color: #d11329;
        }
        .pagination li a:hover {
            background: #fff5f6;
            color: #d11329;
            border-color: #d11329;
        }
    </style>
@endsection

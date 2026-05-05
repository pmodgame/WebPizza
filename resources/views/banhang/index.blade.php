@extends('banhang.layout.master')
@section('content')

    @include('banhang.slide')
    <div class="container">
        <div id="content" class="space-top-none">
            <div class="main-content">
                <div class="space60">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-12">
                        @if($is_search)
                            <div class="beta-products-list">
                                <h4>Kết quả tìm kiếm cho: "{{ request('s') }}"</h4>
                                <div class="beta-products-details">
                                    <p class="pull-left">Tìm thấy {{ count($all_products) }} sản phẩm</p>
                                    <div class="clearfix"></div>
                                </div>
                                @include('banhang.partials.product_grid', ['products' => $all_products])
                                <div class="row">{{ $all_products->appends(['s' => request('s')])->links() }}</div>
                            </div>
                        @else
                            <div class="beta-products-list">
                                <h4>Sản phẩm mới</h4>
                                <div class="beta-products-details">
                                    <p class="pull-left">Tìm thấy {{ count($new_products) }} sản phẩm</p>
                                    <div class="clearfix"></div>
                                </div>
                                @include('banhang.partials.product_grid', ['products' => $new_products])
                            </div>

                            <div class="space50">&nbsp;</div>

                            <div class="beta-products-list">
                                <h4>Sản phẩm khuyến mãi</h4>
                                <div class="beta-products-details">
                                    <p class="pull-left">Tìm thấy {{ count($top_products) }} sản phẩm</p>
                                    <div class="clearfix"></div>
                                </div>
                                @include('banhang.partials.product_grid', ['products' => $top_products])
                            </div>

                            <div class="space50">&nbsp;</div>

                            <div class="beta-products-list">
                                <h4>Sản phẩm đề nghị</h4>
                                <div class="beta-products-details">
                                    <p class="pull-left">Tìm thấy {{ count($suggested_products) }} sản phẩm</p>
                                    <div class="clearfix"></div>
                                </div>
                                @include('banhang.partials.product_grid', ['products' => $suggested_products])
                            </div>

                            <div class="space50">&nbsp;</div>

                            <div class="beta-products-list">
                                <h4>Tất cả sản phẩm</h4>
                                <div class="beta-products-details">
                                    <p class="pull-left">Hiển thị {{ count($all_products) }} sản phẩm</p>
                                    <div class="clearfix"></div>
                                </div>
                                @include('banhang.partials.product_grid', ['products' => $all_products])
                                <div class="row">{{ $all_products->links() }}</div>
                            </div>
                        @endif
                    </div>
                </div> <!-- end section with sidebar and main content -->
            </div> <!-- .main-content -->
        </div> <!-- #content -->
    </div> <!-- .container -->

@endsection
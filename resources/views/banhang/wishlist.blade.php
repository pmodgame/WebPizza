@extends('banhang.layout.master')
@section('content')
<div class="inner-header">
    <div class="container">
        <div class="pull-left">
            <h6 class="inner-title">Sản phẩm yêu thích</h6>
        </div>
        <div class="pull-right">
            <div class="beta-breadcrumb font-large">
                <a href="{{ route('banhang.home') }}">Trang chủ</a> / <span>Wishlist</span>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>

<div class="container">
    <div id="content" class="space-top-none">
        <div class="space50">&nbsp;</div>

        <div class="row">
            <div class="col-sm-12">
                <div class="beta-products-list">
                    <h4>Danh sách Yêu thích của bạn</h4>
                    <div class="beta-products-details">
                        <p class="pull-left">Tìm thấy {{ count($wishlists) }} sản phẩm</p>
                        <div class="clearfix"></div>
                    </div>

                    <div class="row">
                        @php $stt=0; @endphp
                        @foreach($wishlists as $wish)
                        @php $product = $wish->product; @endphp
                        @if($product)
                        @php $stt++; @endphp
                            <div class="col-sm-3" style="margin-top:20px;">
                                <div class="single-item">
                                    @if($product->promotion_price != 0)
                                        <div class="ribbon-wrapper">
                                            <div class="ribbon sale">Sale</div>
                                        </div>
                                    @endif
                                    <div class="single-item-header">
                                        <a href="{{ route('banhang.chitiet', $product->id) }}"><img
                                                src="{{ str_starts_with($product->image, "http") ? $product->image : asset("source/image/product/" . $product->image) }}" alt=""
                                                height="250px"></a>
                                    </div>
                                    <div class="single-item-body">
                                        <p class="single-item-title">{{ $product->name }}</p>
                                        <p class="single-item-price" style="font-size: 15px; font-weight: bold;">
                                            @if($product->promotion_price == 0)
                                                <span class="flash-sale">{{ number_format($product->unit_price) }}
                                                    đồng</span>
                                            @else
                                                <span class="flash-del">{{ number_format($product->unit_price) }}
                                                    đồng</span>
                                                <span class="flash-sale">{{ number_format($product->promotion_price) }}
                                                    đồng</span>
                                            @endif
                                        </p>
                                    </div>
                                    <div class="single-item-caption">
                                        <a class="add-to-cart pull-left" href="{{ route('banhang.addtocart', $product->id) }}"><i
                                                class="fa fa-shopping-cart"></i></a>
                                        <a class="beta-btn primary" href="{{ route('banhang.removeWishlist', $product->id) }}" style="background: #e74c3c; color: white;">Bỏ thích <i class="fa fa-times"></i></a>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>
                            </div>
                            @if($stt % 4==0)
                            <div class="space40">&nbsp;</div>
                            @endif
                        @endif
                        @endforeach
                    </div>
                </div> 
            </div>
        </div>
        <div class="space50">&nbsp;</div>
    </div>
</div>
@endsection

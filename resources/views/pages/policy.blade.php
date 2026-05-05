@extends('banhang.layout.master')
@section('content')
<div class="inner-header">
    <div class="container">
        <div class="pull-left">
            <h6 class="inner-title">Chính sách dịch vụ</h6>
        </div>
        <div class="pull-right">
            <div class="beta-breadcrumb font-large">
                <a href="{{route('banhang.home')}}">Trang chủ</a> / <span>Chính sách</span>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>
<div class="container">
    <div id="content">
        <div class="row">
            <div class="col-sm-12">
                @if(isset($policies) && count($policies) > 0)
                    @foreach($policies as $p)
                        <div class="policy-item" style="margin-bottom: 30px;">
                            <h4 style="margin-bottom: 15px; color: #f28902;">{{$p->title}}</h4>
                            <div class="policy-content">
                                {!! $p->content !!}
                            </div>
                        </div>
                    @endforeach
                @else
                    <p>Đang cập nhật chính sách...</p>
                @endif
            </div>
        </div>
    </div> <!-- #content -->
</div> <!-- .container -->
@endsection

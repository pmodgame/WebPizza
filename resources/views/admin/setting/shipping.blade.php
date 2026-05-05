@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Cài đặt
                    <small>Phí vận chuyển</small>
                </h1>
                @if(Session::has('thongbao'))
                    <div class="alert alert-success">{{ Session::get('thongbao') }}</div>
                @endif
            </div>
            <div class="col-lg-7" style="padding-bottom:120px">
                <form action="{{ route('admin.postShipping') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Phí vận chuyển mặc định (VNĐ)</label>
                        <input type="number" class="form-control" name="shipping_fee" value="{{ $shipping->setting_value ?? 0 }}" required />
                        <p class="help-block">Phí này sẽ được cộng vào tổng tiền khi khách hàng đặt hàng.</p>
                    </div>
                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

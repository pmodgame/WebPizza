@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Mã giảm giá
                    <small>Cập nhật</small>
                </h1>
            </div>
            <div class="col-lg-7" style="padding-bottom:120px">
                @if(count($errors) > 0)
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $err)
                            {{ $err }}<br>
                        @endforeach
                    </div>
                @endif
                <form action="{{ route('admin.postCouponEdit', $coupon->id) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Mã giảm giá</label>
                        <input class="form-control" name="code" value="{{ $coupon->code }}" required />
                    </div>
                    <div class="form-group">
                        <label>Loại giảm giá</label>
                        <select class="form-control" name="type">
                            <option value="percent" {{ $coupon->type == 'percent' ? 'selected' : '' }}>Phần trăm (%)</option>
                            <option value="fixed" {{ $coupon->type == 'fixed' ? 'selected' : '' }}>Số tiền cố định (VNĐ)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Giá trị</label>
                        <input type="number" class="form-control" name="value" value="{{ $coupon->value }}" required />
                    </div>
                    <div class="form-group">
                        <label>Số lượng</label>
                        <input type="number" class="form-control" name="quantity" value="{{ $coupon->quantity }}" />
                    </div>
                    <div class="form-group">
                        <label>Ngày hết hạn</label>
                        <input type="date" class="form-control" name="expiry_date" value="{{ $coupon->expiry_date }}" />
                    </div>
                    <div class="form-group">
                        <label>Trạng thái</label>
                        <label class="radio-inline">
                            <input name="status" value="1" {{ $coupon->status == 1 ? 'checked' : '' }} type="radio">Kích hoạt
                        </label>
                        <label class="radio-inline">
                            <input name="status" value="0" {{ $coupon->status == 0 ? 'checked' : '' }} type="radio">Tạm dừng
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                    <a href="{{ route('admin.getCouponList') }}" class="btn btn-default">Quay lại</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

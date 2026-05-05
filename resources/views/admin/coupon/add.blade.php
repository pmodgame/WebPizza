@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Mã giảm giá
                    <small>Thêm mới</small>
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
                <form action="{{ route('admin.postCouponAdd') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Mã giảm giá</label>
                        <input class="form-control" name="code" placeholder="Ví dụ: GIAMGIA10" required />
                    </div>
                    <div class="form-group">
                        <label>Loại giảm giá</label>
                        <select class="form-control" name="type">
                            <option value="percent">Phần trăm (%)</option>
                            <option value="fixed">Số tiền cố định (VNĐ)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Giá trị</label>
                        <input type="number" class="form-control" name="value" placeholder="Nhập số..." required />
                    </div>
                    <div class="form-group">
                        <label>Số lượng</label>
                        <input type="number" class="form-control" name="quantity" value="1" />
                    </div>
                    <div class="form-group">
                        <label>Ngày hết hạn</label>
                        <input type="date" class="form-control" name="expiry_date" />
                    </div>
                    <div class="form-group">
                        <label>Trạng thái</label>
                        <label class="radio-inline">
                            <input name="status" value="1" checked="" type="radio">Kích hoạt
                        </label>
                        <label class="radio-inline">
                            <input name="status" value="0" type="radio">Tạm dừng
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary">Thêm mới</button>
                    <a href="{{ route('admin.getCouponList') }}" class="btn btn-default">Quay lại</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

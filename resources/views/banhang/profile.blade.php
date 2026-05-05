@extends('banhang.layout.master')
@section('content')
<div class="inner-header">
    <div class="container">
        <div class="pull-left">
            <h6 class="inner-title">Thông tin cá nhân</h6>
        </div>
        <div class="pull-right">
            <div class="beta-breadcrumb font-large">
                <a href="{{ route('banhang.home') }}">Trang chủ</a> / <span>Thông tin tài khoản</span>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>

<div class="container">
    <div id="content">
        <form action="{{ route('banhang.post_profile') }}" method="post" class="beta-form-checkout">
            @csrf
            <div class="row">
                <div class="col-sm-3"></div>
                <div class="col-sm-6">
                    <h4>Thay đổi thông tin cá nhân</h4>
                    <div class="space20">&nbsp;</div>

                    @if(Session::has('success'))
                        <div class="alert alert-success">{{ Session::get('success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            @foreach($errors->all() as $err)
                                {{ $err }}<br>
                            @endforeach
                        </div>
                    @endif

                    <div class="form-block">
                        <label for="email">Địa chỉ email (Không thể đổi)</label>
                        <input type="email" value="{{ Auth::user()->email }}" disabled>
                    </div>

                    <div class="form-block">
                        <label for="full_name">Họ tên *</label>
                        <input type="text" id="full_name" name="full_name" value="{{ Auth::user()->full_name }}" required>
                    </div>

                    <div class="form-block">
                        <label for="address">Địa chỉ *</label>
                        <input type="text" id="address" name="address" value="{{ Auth::user()->address }}" required>
                    </div>

                    <div class="form-block">
                        <label for="phone">Điện thoại *</label>
                        <input type="text" id="phone" name="phone" value="{{ Auth::user()->phone }}" required>
                    </div>

                    <div class="form-block">
                        <label for="password">Mật khẩu mới (Để trống nếu không đổi)</label>
                        <input type="password" id="password" name="password">
                    </div>

                    <div class="form-block">
                        <label for="repassword">Nhập lại mật khẩu mới</label>
                        <input type="password" id="repassword" name="repassword">
                    </div>

                    <div class="form-block">
                        <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                    </div>
                </div>
                <div class="col-sm-3"></div>
            </div>
        </form>
    </div>
</div>
@endsection

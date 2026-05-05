@extends('banhang.layout.master')
@section('content')
<style>
    .login-container {
        padding: 80px 0;
        background: #faf8f5;
    }
    .login-card {
        background: #ffffff;
        border-radius: 24px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.06);
        padding: 40px;
        border: 1px solid #f0e6d2;
    }
    .login-header h2 {
        font-family: 'Dosis', sans-serif;
        font-weight: 800;
        color: #3e2723;
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .login-header p {
        color: #8d6e63;
        margin-bottom: 30px;
    }
    .form-group-custom {
        margin-bottom: 20px;
        text-align: left;
    }
    .form-group-custom label {
        display: block;
        font-weight: 700;
        color: #5d4037;
        margin-bottom: 8px;
        font-size: 14px;
        padding-left: 5px;
    }
    .form-control-custom {
        width: 100%;
        padding: 12px 20px;
        border-radius: 12px;
        border: 1px solid #e0cfc5;
        background: #fff;
        transition: all 0.3s ease;
        font-size: 15px;
        color: #3e2723;
    }
    .form-control-custom:focus {
        border-color: #d32f2f;
        box-shadow: 0 0 0 4px rgba(211, 47, 47, 0.1);
        outline: none;
    }
    .btn-login {
        width: 100%;
        background: #d32f2f;
        color: #fff;
        border: none;
        padding: 14px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 16px;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s;
        margin-top: 10px;
        cursor: pointer;
    }
    .btn-login:hover {
        background: #b71c1c;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(183, 28, 28, 0.3);
    }
    .login-footer {
        margin-top: 25px;
        border-top: 1px solid #f4ece1;
        padding-top: 20px;
        text-align: center;
    }
    .login-footer a {
        color: #d32f2f;
        font-weight: 700;
        text-decoration: none;
        transition: 0.3s;
    }
    .login-footer a:hover {
        color: #b71c1c;
        text-decoration: underline;
    }
    .alert-custom {
        border-radius: 12px;
        padding: 12px 15px;
        margin-bottom: 20px;
        font-size: 14px;
        font-weight: 600;
    }
</style>

<div class="login-container">
    <div class="container">
        <div class="row">
            <div class="col-sm-6 col-sm-offset-3">
                <div class="login-card">
                    <div class="login-header text-center">
                        <h2>Đăng ký tài khoản</h2>
                        <p>Trở thành thành viên của Pizza PMOD để nhận nhiều ưu đãi!</p>
                    </div>

                    @if (count($errors) > 0)
                        <div class="alert alert-danger alert-custom">
                            <ul style="margin:0; padding-left: 20px;">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(Session::has('success'))
                        <div class="alert alert-success alert-custom">
                            {{ Session::get('success') }}
                        </div>
                    @endif

                    <form action="{{ route('postsignin') }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group-custom">
                                    <label for="fullname">Họ và tên</label>
                                    <input type="text" id="fullname" name="fullname" class="form-control-custom" placeholder="Nguyễn Văn A" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group-custom">
                                    <label for="phone">Số điện thoại</label>
                                    <input type="text" id="phone" name="phone" class="form-control-custom" placeholder="0123456789" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group-custom">
                            <label for="email">Địa chỉ Email</label>
                            <input type="email" id="email" name="email" class="form-control-custom" placeholder="example@gmail.com" required>
                        </div>

                        <div class="form-group-custom">
                            <label for="address">Địa chỉ giao hàng</label>
                            <input type="text" id="address" name="address" class="form-control-custom" placeholder="Số nhà, tên đường, quận/huyện..." required>
                        </div>

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group-custom">
                                    <label for="password">Mật khẩu</label>
                                    <input type="password" id="password" name="password" class="form-control-custom" placeholder="••••••••" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group-custom">
                                    <label for="repassword">Xác nhận mật khẩu</label>
                                    <input type="password" id="repassword" name="repassword" class="form-control-custom" placeholder="••••••••" required>
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn-login">Đăng ký ngay</button>
                    </form>

                    <div class="login-footer">
                        <p style="color: #8d6e63; font-size: 14px;">Đã có tài khoản? <a href="{{ route('getlogin') }}">Đăng nhập ngay</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

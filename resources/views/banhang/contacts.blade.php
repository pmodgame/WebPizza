@extends('banhang.layout.master')
@section('content')
	<div class="inner-header">
		<div class="container">
			<div class="pull-left">
				<h6 class="inner-title">Liên hệ đặt bánh pizza</h6>
			</div>
			<div class="pull-right">
				<div class="beta-breadcrumb font-large">
					<a href="{{route('banhang.home')}}">Trang chủ</a> / <span>Liên hệ</span>
				</div>
			</div>
			<div class="clearfix"></div>
		</div>
	</div>
	<div class="beta-map">
		<div class="abs-fullwidth beta-map wow flipInX">
			<iframe src="https://maps.google.com/maps?q=99%20T%C3%B4%20Hi%E1%BA%BFn%20Th%C3%A0nh,%20%C4%90%C3%A0%20N%E1%BA%B5ng&t=k&z=17&ie=UTF8&iwloc=&output=embed" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
		</div>
	</div>
	<div class="container">
		<div id="content" class="space-top-none">
			<div class="space50">&nbsp;</div>
			<div class="row">
				<div class="col-sm-8">
					<h2>Gửi Phản Hồi Cho Chúng Tôi</h2>
					<div class="space20">&nbsp;</div>
					<p>Nếu bạn có bất kỳ thắc mắc, góp ý hay yêu cầu nào, xin vui lòng gửi thông tin cho chúng tôi thông qua biểu mẫu dưới đây. Chúng tôi sẽ phản hồi bạn trong thời gian sớm nhất.</p>
					<div class="space20">&nbsp;</div>

					@if(Session::has('success'))
						<div class="alert alert-success">
							{{ Session::get('success') }}
						</div>
					@endif

					<form action="{{ route('banhang.postContact') }}" method="post" class="contact-form">	
						@csrf
						<div class="form-block">
							<input name="your-name" type="text" placeholder="Họ và tên (bắt buộc)" required>
						</div>
						<div class="form-block">
							<input name="your-email" type="email" placeholder="Email của bạn (bắt buộc)" required>
						</div>
						<div class="form-block">
							<input name="your-subject" type="text" placeholder="Tiêu đề">
						</div>
						<div class="form-block">
							<textarea name="your-message" placeholder="Nội dung tin nhắn" required></textarea>
						</div>
						<div class="form-block">
							<button type="submit" class="beta-btn primary" style="background-color: #f28902; color: white; border: none; padding: 10px 20px;">Gửi Tin Nhắn <i class="fa fa-chevron-right"></i></button>
						</div>
					</form>
				</div>
				<div class="col-sm-4">
					<h2>Thông Tin Liên Hệ</h2>
					<div class="space20">&nbsp;</div>

					<h6 class="contact-title">Pizza PMOD</h6>
					<p>
						Để đặt bánh pizza, vui lòng liên hệ tổng đài số:<br>
						<strong style="color: #f28902; font-size: 18px;">077.942.6584</strong>
					</p>
					<div class="space20">&nbsp;</div>
					
					<h6 class="contact-title">Địa Chỉ</h6>
					<p>
						99 Tô Hiến Thành,<br>
						Ngũ Hành Sơn, Đà Nẵng
					</p>
					<div class="space20">&nbsp;</div>
					
					<h6 class="contact-title">Chăm sóc khách hàng</h6>
					<p>
						Để phản ánh chất lượng dịch vụ, vui lòng gọi số:<br>
						<strong>077.942.6584</strong><br>
						Hoặc qua Email: <a href="mailto:phamdophuoc@gmail.com">phamdophuoc@gmail.com</a>
					</p>
				</div>
			</div>
		</div> <!-- #content -->
	</div> <!-- .container -->
@endsection

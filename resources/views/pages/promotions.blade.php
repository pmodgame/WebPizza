@extends('food.layout')

@section('content')
<style>
    .page-wrapper { background: rgba(255,255,255,0.95); padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
    .page-title { color: var(--accent); font-size: 32px; font-family: 'Playfair Display', serif; border-bottom: 2px solid var(--accent); padding-bottom: 15px; margin-bottom: 30px; }
    .promo-card { background: #fffcfbe6; border-left: 5px solid var(--accent); padding: 20px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.02); }
    .promo-title { font-size: 20px; color: #e1b12c; font-weight: bold; margin: 0 0 10px 0; }
</style>
<div class="page-wrapper">
    <h1 class="page-title">🎉 Chương Trình Khuyến Mãi 🎉</h1>
    <div class="page-content">
        <div class="promo-card">
            <h3 class="promo-title">🍓 Ngày Hội Trái Cây Nhập Khẩu - Giảm Giá Đến 30%</h3>
            <p>Từ ngày 15/04, toàn bộ Cherry Úc, Táo Envy và Nho Mẫu Đơn được giảm ngay trực tiếp 30%. MIỄN PHÍ ship đơn từ 500k!</p>
        </div>
        <div class="promo-card">
            <h3 class="promo-title">🥦 Mua Tặng Rau Sạch</h3>
            <p>Khách hàng mua hóa đơn từ 300,000đ sẽ được tặng ngay 1 bó Cải Kale Hữu Cơ tươi ngon tại cửa hàng.</p>
        </div>
        <div class="promo-card">
            <h3 class="promo-title">💳 Giảm 10% khi thanh toán VNPay</h3>
            <p>Nhập mã PHUOCFOOD10 - Giảm ngay 10% (tối đa 50k) khi quét mã QR thanh toán qua ứng dụng ngân hàng số hoặc Momo.</p>
        </div>
    </div>
</div>
@endsection

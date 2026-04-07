@extends('food.layout')

@section('content')
<style>
    .page-wrapper { background: rgba(255,255,255,0.95); padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
    .page-title { color: var(--primary-dark); font-size: 32px; font-family: 'Playfair Display', serif; border-bottom: 2px solid var(--primary); padding-bottom: 15px; margin-bottom: 30px; }
    .page-content p { font-size: 16px; line-height: 1.8; color: #555; margin-bottom: 20px; }
    .highlight { color: var(--primary); font-weight: bold; }
</style>
<div class="page-wrapper">
    <h1 class="page-title">Về Chúng Tôi - Phước Food</h1>
    <div class="page-content">
        <p>Chào mừng bạn đến với <span class="highlight">Phước Food</span>, tự hào là chuỗi cửa hàng cung cấp thực phẩm sạch, an toàn và cao cấp hàng đầu.</p>
        <p>Chúng tôi hoạt động với phương châm <strong>"Sức khỏe của bạn là sứ mệnh của chúng tôi"</strong>. Mọi sản phẩm từ Trái cây nhập khẩu, Thực phẩm khô, đến Rau hữu cơ đều được trải qua quy trình kiểm định khắt khe từ nông trại đến bàn ăn ngay trong ngày.</p>
        <p>Được thành lập vào năm 2024, Phước Food cam kết đem lại chất lượng, độ tươi ngon và nguồn gốc xuất xứ rõ ràng. Chúng tôi không chỉ bán thực phẩm, mà bán sự an tâm.</p>
    </div>
</div>
@endsection

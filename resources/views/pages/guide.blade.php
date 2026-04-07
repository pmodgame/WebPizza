@extends('food.layout')

@section('content')
<style>
    .page-wrapper { background: rgba(255,255,255,0.95); padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
    .page-title { color: #34495e; font-size: 32px; font-family: 'Playfair Display', serif; border-bottom: 2px solid #34495e; padding-bottom: 15px; margin-bottom: 30px; }
    .step-list { list-style-type: none; padding: 0; }
    .step-list li { display: flex; align-items: flex-start; margin-bottom: 25px; line-height: 1.6; color: #555; }
    .step-num { flex-shrink: 0; width: 40px; height: 40px; background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-weight: bold; font-size: 18px; margin-right: 20px; }
</style>
<div class="page-wrapper">
    <h1 class="page-title">🛒 Hướng Dẫn Mua Hàng</h1>
    <ul class="step-list">
        <li>
            <div class="step-num">1</div>
            <div><strong>Tìm sản phẩm:</strong> Bạn có thể sử dụng biểu tượng tìm kiếm hoặc xem các danh mục sản phẩm (Hoa quả, Thực phẩm khô, v.v.) bên ngoài Trang Chủ.</div>
        </li>
        <li>
            <div class="step-num">2</div>
            <div><strong>Xem Chi Tiết:</strong> Nhấn "Xem Chi Tiết" vào sản phẩm ưng ý để kiểm tra nguồn gốc xuất xứ, mức giá và thông tin phụ.</div>
        </li>
        <li>
            <div class="step-num">3</div>
            <div><strong>Thanh Toán:</strong> Bấm Mua hàng, chọn số lượng bạn cần mua. Phước Food sẽ Giao Hàng Siêu Tốc trong vòng 2H ở nội thành.</div>
        </li>
        <li>
            <div class="step-num">4</div>
            <div><strong>Nhận hàng và Kiểm tra:</strong> Vui lòng đồng kiểm cùng Shipper khi nhận kiện hàng. Nếu phát hiện trái cây dập nát, chúng tôi cam kết hoàn tiền 100%!</div>
        </li>
    </ul>
</div>
@endsection

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $subject }}</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #faf8f5; }
        .container { max-width: 600px; margin: 20px auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .header { background: #d32f2f; padding: 30px; text-align: center; color: #ffffff; }
        .header h1 { margin: 0; font-size: 24px; text-transform: uppercase; letter-spacing: 2px; }
        .content { padding: 30px; }
        .order-info { background: #fdfaf7; border: 1px solid #f0e6d2; border-radius: 8px; padding: 20px; margin-bottom: 25px; }
        .order-info h3 { margin-top: 0; color: #d32f2f; border-bottom: 1px solid #f0e6d2; padding-bottom: 10px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table th { text-align: left; padding: 10px; border-bottom: 2px solid #f0e6d2; color: #8d6e63; }
        .table td { padding: 10px; border-bottom: 1px solid #f0e6d2; }
        .total { text-align: right; font-weight: bold; font-size: 18px; color: #d32f2f; padding-top: 15px; }
        .status-badge { display: inline-block; padding: 5px 15px; border-radius: 20px; font-weight: bold; font-size: 13px; text-transform: uppercase; }
        .status-new { background: #e3f2fd; color: #1976d2; }
        .status-processing { background: #fff3e0; color: #f57c00; }
        .status-delivering { background: #f3e5f5; color: #7b1fa2; }
        .status-delivered { background: #e8f5e9; color: #388e3c; }
        .status-cancelled { background: #ffebee; color: #d32f2f; }
        .footer { background: #3e2723; padding: 20px; text-align: center; color: #ffffff; font-size: 12px; }
        .btn { display: inline-block; padding: 12px 25px; background: #d32f2f; color: #ffffff; text-decoration: none; border-radius: 8px; font-weight: bold; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>PIZZA PMOD</h1>
        </div>
        <div class="content">
            <h2>Chào {{ $bill->customer->name }},</h2>
            <p>{!! nl2br(e($content_message)) !!}</p>

            <div class="order-info">
                <h3>Thông tin đơn hàng #{{ $bill->id }}</h3>
                <p><strong>Ngày đặt:</strong> {{ date('d/m/Y', strtotime($bill->date_order)) }}</p>
                <p><strong>Trạng thái:</strong> 
                    @php
                        $status = strtolower($bill->status);
                        $status_class = 'status-new';
                        if(str_contains($status, 'xử lý')) $status_class = 'status-processing';
                        elseif(str_contains($status, 'đang giao')) $status_class = 'status-delivering';
                        elseif(str_contains($status, 'đã giao')) $status_class = 'status-delivered';
                        elseif(str_contains($status, 'hủy')) $status_class = 'status-cancelled';
                    @endphp
                    <span class="status-badge {{ $status_class }}">{{ $bill->status ?: 'Mới' }}</span>
                </p>
                
                <table class="table">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>SL</th>
                            <th>Giá</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bill->bill_detail as $detail)
                        <tr>
                            <td>{{ $detail->product->name }}</td>
                            <td>{{ $detail->quantity }}</td>
                            <td>{{ number_format($detail->unit_price) }}đ</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="total">
                    Tổng tiền: {{ number_format($bill->total) }}đ
                </div>
            </div>

            <p><strong>Địa chỉ giao hàng:</strong> {{ $bill->customer->address }}</p>
            <p><strong>Số điện thoại:</strong> {{ $bill->customer->phone_number }}</p>

            <div style="text-align: center;">
                <a href="{{ route('banhang.my_orders') }}" class="btn">Xem chi tiết đơn hàng</a>
            </div>
        </div>
        <div class="footer">
            <p>© 2026 Pizza PMOD. Tất cả quyền được bảo lưu.</p>
            <p>99 Tô Hiến Thành, Ngũ Hành Sơn, Đà Nẵng | Hotline: 077.942.6584</p>
        </div>
    </div>
</body>
</html>

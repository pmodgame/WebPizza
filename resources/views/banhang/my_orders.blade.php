@extends('banhang.layout.master')
@section('content')
<div class="inner-header">
    <div class="container">
        <div class="pull-left">
            <h6 class="inner-title">Theo dõi đơn hàng</h6>
        </div>
        <div class="pull-right">
            <div class="beta-breadcrumb font-large">
                <a href="{{ route('banhang.home') }}">Trang chủ</a> / <span>Đơn hàng của tôi</span>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>

<div class="container">
    <div id="content" class="space-top-none">
        
        <div class="space50">&nbsp;</div>
        @if(count($orders) > 0)
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Mã Đơn</th>
                    <th>Ngày đặt</th>
                    <th>Chi tiết sản phẩm</th>
                    <th>Tổng tiền</th>
                    <th>Hình thức TT</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $or)
                <tr>
                    <td>ORD-{{ $or->id }}</td>
                    <td>{{ \Carbon\Carbon::parse($or->date_order)->format('d/m/Y') }}</td>
                    <td>
                        <ul style="list-style-type: none; padding: 0;">
                            @foreach($or->bill_detail as $detail)
                            <li style="margin-bottom: 5px; border-bottom: 1px dashed #eee; padding-bottom: 5px;">
                                <div style="display: flex; align-items: center;">
                                    <img src="{{ str_starts_with($detail->product->image ?? '', 'http') ? $detail->product->image : asset('source/image/product/' . ($detail->product->image ?? 'default.jpg')) }}" alt="" width="50" height="50" style="margin-right: 15px; border-radius: 5px; object-fit: cover; border: 1px solid #ddd;">
                                    <div>
                                        <strong>{{ $detail->product->name ?? 'Sản phẩm đã xóa' }}</strong><br>
                                        <small>{{ $detail->quantity }} x {{ number_format($detail->unit_price) }} đ</small>
                                    </div>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                    </td>
                    <td style="color: #f28902; font-weight: bold;">{{ number_format($or->total) }} đồng</td>
                    <td>{{ $or->payment }}</td>
                    <td>
                        @if($or->status == 'Mới' || $or->status == 'new')
                            <span class="label label-primary" style="font-size: 14px;">Chờ xử lý</span>
                        @elseif($or->status == 'Đang giao')
                            <span class="label label-warning" style="font-size: 14px;">Đang giao hàng</span>
                        @elseif($or->status == 'Đã giao')
                            <span class="label label-success" style="font-size: 14px;">Đã giao thành công</span>
                        @else
                            <span class="label label-danger" style="font-size: 14px;">Đã hủy</span>
                        @endif

                        @if($or->admin_note)
                            <div style="margin-top: 10px; padding: 10px; background: #fff5f5; border: 1px solid #ffcfcf; border-radius: 5px; font-size: 13px; color: #d32f2f;">
                                <strong>Lưu ý từ cửa hàng:</strong><br>
                                {{ $or->admin_note }}
                            </div>
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; gap: 5px; flex-direction: column;">
                            @if($or->status == 'Mới' || $or->status == 'new')
                                <a href="{{ route('banhang.cancel_order', $or->id) }}" 
                                   class="btn btn-danger btn-sm" 
                                   style="background: #d32f2f; border: none; border-radius: 4px; padding: 6px 12px; font-weight: bold;"
                                   onclick="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này không?')">
                                    <i class="fa fa-times"></i> Hủy đơn
                                </a>
                            @else
                                <button class="btn btn-default btn-sm" disabled title="Chỉ có thể hủy đơn hàng đang chờ xử lý" style="border-radius: 4px; padding: 6px 12px; font-weight: bold; opacity: 0.5;">
                                    <i class="fa fa-times"></i> Hủy đơn
                                </button>
                                
                                @if($or->status != 'Đang giao')
                                    <a href="{{ route('banhang.delete_order', $or->id) }}" 
                                       class="btn btn-warning btn-sm" 
                                       style="background: #444; color: #fff; border: none; border-radius: 4px; padding: 6px 12px; font-weight: bold;"
                                       onclick="return confirm('Bạn có chắc chắn muốn xóa đơn hàng này khỏi lịch sử không?')">
                                        <i class="fa fa-trash"></i> Xóa đơn
                                    </a>
                                @endif
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="alert alert-info">Bạn chưa có đơn đặt hàng nào trong hệ thống.</div>
        @endif
        <div class="space50">&nbsp;</div>
    </div>
</div>
@endsection

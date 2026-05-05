@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Đơn hàng
                    <small>Danh sách</small>
                </h1>
                @if(Session::has('success'))
                    <div class="alert alert-success">{{ Session::get('success') }}</div>
                @endif
                <ul class="nav nav-tabs" style="margin-bottom: 20px; font-weight: 600;">
                  <li class="{{ request('status') == 'all' || !request()->has('status') ? 'active' : '' }}"><a href="?status=all">Tất cả</a></li>
                  <li class="{{ request('status') == 'new' ? 'active' : '' }}"><a href="?status=new">Mới</a></li>
                  <li class="{{ request('status') == 'Đang giao' ? 'active' : '' }}"><a href="?status=Đang giao">Đang giao</a></li>
                  <li class="{{ request('status') == 'Đã giao' ? 'active' : '' }}"><a href="?status=Đã giao">Đã giao</a></li>
                  <li class="{{ request('status') == 'Đã hủy' ? 'active' : '' }}"><a href="?status=Đã hủy">Đã hủy</a></li>
                </ul>
            </div>
            
            <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                <thead>
                    <tr align="center">
                        <th>Mã ĐH</th>
                        <th>Khách hàng</th>
                        <th>Ngày đặt hàng</th>
                        <th>Sản phẩm</th>
                        <th>Tổng tiền (VNĐ)</th>
                        <th>Thanh toán</th>
                        <th>Ghi chú</th>
                        <th>Trạng thái</th>
                        <th>Xóa</th>
                        <th>Sửa</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bills as $bill)
                    <tr class="odd gradeX" align="center">
                        <td>{{ $bill->id }}</td>
                        <td>{{ $bill->customer->name ?? 'N/A' }} <br> <small>{{ $bill->customer->phone_number ?? '' }}</small></td>
                        <td>{{ $bill->date_order }}</td>
                        <td align="left">
                            <ul style="list-style-type: none; padding: 0; margin: 0; font-size: 12px;">
                                @foreach($bill->bill_detail as $detail)
                                <li style="display: flex; align-items: center; margin-bottom: 5px;">
                                    <img src="{{ str_starts_with($detail->product->image ?? '', 'http') ? $detail->product->image : asset('source/image/product/' . ($detail->product->image ?? 'default.jpg')) }}" alt="" width="30" height="30" style="margin-right: 8px; border-radius: 3px; object-fit: cover;">
                                    <span>{{ $detail->product->name ?? 'Sản phẩm đã xóa' }} (x{{ $detail->quantity }})</span>
                                </li>
                                @endforeach
                            </ul>
                        </td>
                        <td>{{ number_format($bill->total) }}</td>
                        <td>{{ $bill->payment }}</td>
                        <td>
                            @if($bill->note)
                                <p><strong>Khách:</strong> {{ $bill->note }}</p>
                            @endif
                            @if($bill->admin_note)
                                <p style="color: #d32f2f;"><strong>Admin:</strong> {{ $bill->admin_note }}</p>
                            @endif
                        </td>
                        <td>
                            @if($bill->status == 'Mới' || $bill->status == 'new')
                                <span class="label label-primary">Mới</span>
                            @elseif($bill->status == 'Đang giao')
                                <span class="label label-warning">Đang giao</span>
                            @elseif($bill->status == 'Đã giao')
                                <span class="label label-success">Đã giao</span>
                            @else
                                <span class="label label-danger">Đã hủy</span>
                            @endif
                        </td>
                        <td class="center"><a href="{{ route('admin.getBillDelete', $bill->id) }}"> Xóa</a></td>
                        <td class="center"><a href="{{ route('admin.getBillEdit', $bill->id) }}"> Sửa</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

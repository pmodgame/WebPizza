@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Mã giảm giá
                    <small>Danh sách</small>
                </h1>
                @if(Session::has('thongbao'))
                    <div class="alert alert-success">{{ Session::get('thongbao') }}</div>
                @endif
                <div style="margin-bottom: 20px;">
                    <a href="{{ route('admin.getCouponAdd') }}" class="btn btn-primary">Thêm mã mới</a>
                </div>
            </div>
            <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                <thead>
                    <tr align="center">
                        <th>ID</th>
                        <th>Mã</th>
                        <th>Loại</th>
                        <th>Giá trị</th>
                        <th>Số lượng</th>
                        <th>Hết hạn</th>
                        <th>Trạng thái</th>
                        <th>Xóa</th>
                        <th>Sửa</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($coupons as $cp)
                    <tr class="odd gradeX" align="center">
                        <td>{{ $cp->id }}</td>
                        <td><strong>{{ $cp->code }}</strong></td>
                        <td>{{ $cp->type == 'percent' ? 'Phần trăm (%)' : 'Cố định (VNĐ)' }}</td>
                        <td>{{ number_format($cp->value) }}{{ $cp->type == 'percent' ? '%' : 'đ' }}</td>
                        <td>{{ $cp->quantity }}</td>
                        <td>{{ $cp->expiry_date ?? 'Không' }}</td>
                        <td>
                            @if($cp->status == 1)
                                <span class="label label-success">Đang chạy</span>
                            @else
                                <span class="label label-danger">Tạm dừng</span>
                            @endif
                        </td>
                        <td class="center"><a href="{{ route('admin.getCouponDelete', $cp->id) }}" onclick="return confirm('Xóa mã này?')"> Xóa</a></td>
                        <td class="center"><a href="{{ route('admin.getCouponEdit', $cp->id) }}"> Sửa</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

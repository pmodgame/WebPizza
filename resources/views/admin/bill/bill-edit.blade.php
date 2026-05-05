@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Đơn hàng
                    <small>Cập nhật trạng thái</small>
                </h1>
                @if(Session::has('success'))
                    <div class="alert alert-success">{{ Session::get('success') }}</div>
                @endif
            </div>
            
            <div class="col-lg-7" style="padding-bottom:120px">
                <form action="{{ route('admin.postBillEdit', $bill->id) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Mã Đơn Hàng</label>
                        <input class="form-control" value="{{ $bill->id }}" readonly />
                    </div>
                    <div class="form-group">
                        <label>Tổng Tiền (VNĐ)</label>
                        <input class="form-control" value="{{ number_format($bill->total) }}" readonly />
                    </div>
                    <div class="form-group">
                        <label>Sản Phẩm Trong Đơn</label>
                        <div class="well">
                            <ul style="padding-left: 20px;">
                                @foreach($bill->bill_detail as $detail)
                                <li>{{ $detail->product->name ?? 'N/A' }} (Số lượng: {{ $detail->quantity }} - Đơn giá: {{ number_format($detail->unit_price) }} đ)</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Trạng Thái Cập Nhật</label>
                        <select class="form-control" name="status">
                            <option value="Mới" {{ $bill->status == 'Mới' || $bill->status == 'new' ? 'selected' : '' }}>Mới</option>
                            <option value="Đang giao" {{ $bill->status == 'Đang giao' ? 'selected' : '' }}>Đang giao</option>
                            <option value="Đã giao" {{ $bill->status == 'Đã giao' ? 'selected' : '' }}>Đã giao</option>
                            <option value="Đã hủy" {{ $bill->status == 'Đã hủy' ? 'selected' : '' }}>Đã hủy</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Ghi chú của Admin (Ví dụ: Lý do hủy đơn)</label>
                        <textarea class="form-control" name="admin_note" rows="3">{{ $bill->admin_note }}</textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Xác nhận cập nhật</button>
                    <button type="reset" class="btn btn-default">Làm mới</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

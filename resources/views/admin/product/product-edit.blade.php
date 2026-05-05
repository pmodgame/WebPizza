@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Sản phẩm
                    <small>Sửa</small>
                </h1>
            </div>
            
            <div class="col-lg-7" style="padding-bottom:120px">
                <form action="{{ route('admin.postProductEdit', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label>Tên sản phẩm</label>
                        <input class="form-control" name="name" value="{{ $product->name }}" required />
                    </div>
                    <div class="form-group">
                        <label>Danh mục</label>
                        <select class="form-control" name="id_type">
                            @foreach($types as $type)
                            <option value="{{ $type->id }}" {{ $product->id_type == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Mô tả</label>
                        <textarea class="form-control" rows="3" name="description">{{ $product->description }}</textarea>
                    </div>
                    <div class="form-group">
                        <label>Giá gốc (VNĐ)</label>
                        <input class="form-control" name="unit_price" type="number" value="{{ $product->unit_price }}" required />
                    </div>
                    <div class="form-group">
                        <label>Giá khuyến mãi (VNĐ)</label>
                        <input class="form-control" name="promotion_price" type="number" value="{{ $product->promotion_price }}" />
                    </div>
                    <div class="form-group">
                        <label>Đơn vị (Hộp/Cái)</label>
                        <input class="form-control" name="unit" value="{{ $product->unit }}" required />
                    </div>
                    <div class="form-group">
                        <label>Trạng thái</label>
                        <select class="form-control" name="new">
                            <option value="1" {{ $product->new == 1 ? 'selected' : '' }}>Sản phẩm mới</option>
                            <option value="0" {{ $product->new == 0 ? 'selected' : '' }}>Sản phẩm cũ</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Hình ảnh hiện tại</label>
                        <br>
                        <img src="{{ asset('source/image/product/'.$product->image) }}" alt="" style="width: 150px;">
                        <input type="file" name="image" style="margin-top: 10px;" />
                        <small>Chỉ tải lên nếu muốn thay đổi ảnh</small>
                    </div>
                    
                    <button type="submit" class="btn btn-default">Lưu thay đổi</button>
                    <a href="{{ route('admin.getProductList') }}" class="btn btn-default">Trở về danh sách</a>
                <form>
            </div>
        </div>
    </div>
</div>
@endsection

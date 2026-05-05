@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Sản phẩm
                    <small>Thêm mới</small>
                </h1>
            </div>
            
            <div class="col-lg-7" style="padding-bottom:120px">
                <form action="{{ route('admin.postProductAdd') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label>Tên sản phẩm</label>
                        <input class="form-control" name="name" placeholder="Nhập tên sản phẩm" required />
                    </div>
                    <div class="form-group">
                        <label>Danh mục</label>
                        <select class="form-control" name="id_type">
                            @foreach($types as $type)
                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Mô tả</label>
                        <textarea class="form-control" rows="3" name="description"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Giá gốc (VNĐ)</label>
                        <input class="form-control" name="unit_price" type="number" required />
                    </div>
                    <div class="form-group">
                        <label>Giá khuyến mãi (VNĐ)</label>
                        <input class="form-control" name="promotion_price" type="number" value="0" />
                    </div>
                    <div class="form-group">
                        <label>Đơn vị (Hộp/Cái)</label>
                        <input class="form-control" name="unit" placeholder="Ví dụ: Hộp" required />
                    </div>
                    <div class="form-group">
                        <label>Trạng thái</label>
                        <select class="form-control" name="new">
                            <option value="1">Sản phẩm mới</option>
                            <option value="0">Sản phẩm cũ</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Hình ảnh</label>
                        <input type="file" name="image" required />
                    </div>
                    
                    <button type="submit" class="btn btn-default">Thêm Sản Phẩm</button>
                    <button type="reset" class="btn btn-default">Làm mới</button>
                <form>
            </div>
        </div>
    </div>
</div>
@endsection

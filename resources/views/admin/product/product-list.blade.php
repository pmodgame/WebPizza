@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Sản phẩm
                    <small>Danh sách</small>
                </h1>
            </div>
            
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                <thead>
                    <tr align="center">
                        <th>ID</th>
                        <th>Tên sản phẩm</th>
                        <th>Hình ảnh</th>
                        <th>Giá (VNĐ)</th>
                        <th>Khuyến mãi (VNĐ)</th>
                        <th>Mới</th>
                        <th>Xóa</th>
                        <th>Sửa</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $pd)
                    <tr class="odd gradeX" align="center">
                        <td>{{ $pd->id }}</td>
                        <td>{{ $pd->name }}</td>
                        <td>
                            <img src="{{ str_starts_with($pd->image, 'http') ? $pd->image : asset('source/image/product/'.$pd->image) }}" alt="" style="width: 80px; height: 80px; object-fit: cover; border-radius: 4px;">
                        </td>
                        <td>{{ number_format($pd->unit_price) }}</td>
                        <td>{{ number_format($pd->promotion_price) }}</td>
                        <td>{{ $pd->new == 1 ? 'Mới' : 'Cũ' }}</td>
                        <td class="center"><i class="fa fa-trash-o fa-fw"></i><a href="{{ route('admin.getProductDelete', $pd->id) }}"> Xóa</a></td>
                        <td class="center"><i class="fa fa-pencil fa-fw"></i> <a href="{{ route('admin.getProductEdit', $pd->id) }}"> Sửa</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

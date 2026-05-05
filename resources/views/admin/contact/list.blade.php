@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Liên hệ <small>Danh sách</small></h1>
                @if(Session::has('thongbao'))
                    <div class="alert alert-success">{{Session::get('thongbao')}}</div>
                @endif
            </div>
            <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                <thead>
                    <tr align="center">
                        <th>ID</th>
                        <th>Tên</th>
                        <th>Email</th>
                        <th>Tin nhắn</th>
                        <th>Ngày gửi</th>
                        <th>Trạng thái</th>
                        <th>Phản hồi</th>
                        <th>Xóa</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($contacts as $c)
                    <tr class="odd gradeX" align="center">
                        <td>{{$c->id}}</td>
                        <td>{{$c->name}}</td>
                        <td>{{$c->email}}</td>
                        <td align="left">{{$c->message}}</td>
                        <td>{{$c->created_at ? $c->created_at->format('d/m/Y H:i') : 'N/A'}}</td>
                        <td>
                            @if($c->status == 'Đã liên hệ')
                                <a href="{{route('admin.getContactStatus', $c->id)}}" class="label label-success">Đã liên hệ</a>
                            @else
                                <a href="{{route('admin.getContactStatus', $c->id)}}" class="label label-danger">Chưa liên hệ</a>
                            @endif
                        </td>
                        <td class="center">
                            <a href="{{route('admin.getContactReply', $c->id)}}">Phản hồi</a>
                        </td>
                        <td class="center">
                            <a href="{{route('admin.getContactDelete', $c->id)}}" onclick="return confirm('Bạn có chắc chắn muốn xóa?')">Xóa</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
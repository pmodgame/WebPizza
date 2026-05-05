@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Liên hệ <small>Phản hồi</small></h1>
            </div>
            
            <div class="col-lg-7" style="padding-bottom:120px">
                @if(Session::has('error'))
                    <div class="alert alert-danger">{{Session::get('error')}}</div>
                @endif
                <form action="{{route('admin.postContactReply', $contact->id)}}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Khách hàng</label>
                        <input class="form-control" value="{{$contact->name}}" readonly />
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input class="form-control" value="{{$contact->email}}" readonly />
                    </div>
                    <div class="form-group">
                        <label>Tin nhắn gốc</label>
                        <div class="well">{{$contact->message}}</div>
                    </div>
                    <div class="form-group">
                        <label>Nội dung phản hồi</label>
                        <textarea class="form-control" name="content" rows="10" placeholder="Nhập nội dung gửi cho khách..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Gửi phản hồi qua Email</button>
                    <a href="{{route('admin.getContactList')}}" class="btn btn-default">Hủy</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

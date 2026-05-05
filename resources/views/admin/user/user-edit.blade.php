@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Tài khoản
                    <small>Cấp quyền</small>
                </h1>
            </div>
            
            <div class="col-lg-7" style="padding-bottom:120px">
                <form action="{{ route('admin.postUserEdit', $user->id) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Tên người dùng</label>
                        <input class="form-control" value="{{ $user->full_name }}" readonly />
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input class="form-control" value="{{ $user->email }}" readonly />
                    </div>
                    <div class="form-group">
                        <label>Phân Quyền (Level)</label>
                        <select class="form-control" name="level">
                            <option value="0" {{ $user->level == 0 ? 'selected' : '' }}>Người dùng (0)</option>
                            <option value="1" {{ $user->level == 1 ? 'selected' : '' }}>Admin (1)</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Xác nhận cập nhật</button>
                    <button type="reset" class="btn btn-default">Làm mới</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

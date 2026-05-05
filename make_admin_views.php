<?php
$dirs = [
    'd:/LapTrinhCoLinh/resources/views/admin/slide',
    'd:/LapTrinhCoLinh/resources/views/admin/post',
    'd:/LapTrinhCoLinh/resources/views/admin/contact'
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) mkdir($dir, 0777, true);
}

// Slide List
file_put_contents('d:/LapTrinhCoLinh/resources/views/admin/slide/list.blade.php', <<<'EOT'
@extends('admin.layout.index')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Slide <small>Danh sách</small></h1>
            </div>
            <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                <thead>
                    <tr align="center">
                        <th>ID</th>
                        <th>Hình ảnh</th>
                        <th>Link</th>
                        <th>Delete</th>
                        <th>Edit</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($slides as $sl)
                    <tr class="odd gradeX" align="center">
                        <td>{{$sl->id}}</td>
                        <td><img src="{{ asset('source/image/slide/'.$sl->image) }}" width="200px"></td>
                        <td>{{$sl->link}}</td>
                        <td class="center"><i class="fa fa-trash-o  fa-fw"></i><a href="{{route('admin.getSlideDelete', $sl->id)}}"> Delete</a></td>
                        <td class="center"><i class="fa fa-pencil fa-fw"></i> <a href="{{route('admin.getSlideEdit', $sl->id)}}">Edit</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
EOT
);

// Post List
file_put_contents('d:/LapTrinhCoLinh/resources/views/admin/post/list.blade.php', <<<'EOT'
@extends('admin.layout.index')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Bài viết (Blog/Policy) <small>Danh sách</small></h1>
            </div>
            <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                <thead>
                    <tr align="center">
                        <th>ID</th>
                        <th>Tiêu đề</th>
                        <th>Loại</th>
                        <th>Hình ảnh</th>
                        <th>Delete</th>
                        <th>Edit</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($posts as $p)
                    <tr class="odd gradeX" align="center">
                        <td>{{$p->id}}</td>
                        <td>{{$p->title}}</td>
                        <td>{{$p->type}}</td>
                        <td><img src="{{ asset('source/image/blog/'.$p->image) }}" width="100px"></td>
                        <td class="center"><i class="fa fa-trash-o  fa-fw"></i><a href="{{route('admin.getPostDelete', $p->id)}}"> Delete</a></td>
                        <td class="center"><i class="fa fa-pencil fa-fw"></i> <a href="{{route('admin.getPostEdit', $p->id)}}">Edit</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
EOT
);

// Contact List
file_put_contents('d:/LapTrinhCoLinh/resources/views/admin/contact/list.blade.php', <<<'EOT'
@extends('admin.layout.index')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Liên hệ <small>Danh sách</small></h1>
            </div>
            <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                <thead>
                    <tr align="center">
                        <th>ID</th>
                        <th>Tên</th>
                        <th>Email</th>
                        <th>Tin nhắn</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($contacts as $c)
                    <tr class="odd gradeX" align="center">
                        <td>{{$c->id}}</td>
                        <td>{{$c->name}}</td>
                        <td>{{$c->email}}</td>
                        <td>{{$c->message}}</td>
                        <td class="center"><i class="fa fa-trash-o  fa-fw"></i><a href="{{route('admin.getContactDelete', $c->id)}}"> Delete</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
EOT
);
echo "done";

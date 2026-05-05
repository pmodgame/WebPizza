@extends('banhang.layout.master')
@section('content')
<div class="inner-header">
    <div class="container">
        <div class="pull-left">
            <h6 class="inner-title">Blog / Tin tức</h6>
        </div>
        <div class="pull-right">
            <div class="beta-breadcrumb font-large">
                <a href="{{route('banhang.home')}}">Trang chủ</a> / <span>Blog</span>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>
<div class="container">
    <div id="content">
        <div class="row">
            <div class="col-sm-9">
                @if(count($posts) > 0)
                    @foreach($posts as $post)
                        <div class="blog-item" style="margin-bottom: 30px; border-bottom: 1px solid #eee; padding-bottom: 20px;">
                            <div class="row">
                                <div class="col-sm-4">
                                    <a href="{{route('pages.blog.detail', $post->id)}}">
                                        <img src="{{asset('source/image/blog/'.$post->image)}}" alt="{{$post->title}}" style="width: 100%; border-radius: 5px;">
                                    </a>
                                </div>
                                <div class="col-sm-8">
                                    <h4 style="margin-top: 0;"><a href="{{route('pages.blog.detail', $post->id)}}">{{$post->title}}</a></h4>
                                    <p class="text-muted" style="font-size: 13px;"><i class="fa fa-calendar"></i> {{date('d/m/Y', strtotime($post->created_at))}}</p>
                                    <p>{{$post->summary}}</p>
                                    <a href="{{route('pages.blog.detail', $post->id)}}" class="btn btn-warning btn-sm" style="background-color: #f28902; color: white;">Xem chi tiết <i class="fa fa-angle-double-right"></i></a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    <div class="row">{{$posts->links()}}</div>
                @else
                    <p>Hiện chưa có bài viết nào.</p>
                @endif
            </div>
            <div class="col-sm-3">
                <div class="widget">
                    <h4 class="widget-title">Bài viết mới nhất</h4>
                    <div class="widget-body">
                        <ul class="recent-posts">
                            @foreach($posts->take(5) as $rp)
                            <li style="margin-bottom: 10px;">
                                <a href="{{route('pages.blog.detail', $rp->id)}}">{{$rp->title}}</a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- #content -->
</div> <!-- .container -->
@endsection

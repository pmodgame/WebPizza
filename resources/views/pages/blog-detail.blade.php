@extends('banhang.layout.master')
@section('content')
<div class="inner-header">
    <div class="container">
        <div class="pull-left">
            <h6 class="inner-title">Chi tiết bài viết</h6>
        </div>
        <div class="pull-right">
            <div class="beta-breadcrumb font-large">
                <a href="{{route('banhang.home')}}">Trang chủ</a> / <a href="{{route('pages.blog')}}">Blog</a> / <span>{{$post->title}}</span>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>
<div class="container">
    <div id="content">
        <div class="row">
            <div class="col-sm-9">
                <div class="post-content" style="margin-bottom: 50px;">
                    <h2 style="margin-bottom: 20px;">{{$post->title}}</h2>
                    <p class="text-muted"><i class="fa fa-calendar"></i> {{date('d/m/Y', strtotime($post->created_at))}}</p>
                    <div style="font-weight: bold; margin-bottom: 20px;">
                        {{$post->summary}}
                    </div>
                    @if($post->image)
                    <div style="margin-bottom: 20px; text-align: center;">
                        <img src="{{asset('source/image/blog/'.$post->image)}}" alt="{{$post->title}}" style="max-width: 100%;">
                    </div>
                    @endif
                    <div class="post-body">
                        {!! $post->content !!}
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="widget">
                    <h4 class="widget-title">Bài viết liên quan</h4>
                    <div class="widget-body">
                        <ul class="recent-posts">
                            @foreach($recentPosts as $rp)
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

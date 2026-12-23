@extends('site.layout')
@section('head')
    <title>Expert || {{$expert->name}}</title>
    <meta property="og:title" content="Eduaid || {{$expert->name}}">
    <meta property="og:image" content="{{asset('experts')}}/{{$expert->photo}}">
@endsection
@section('content')
    <!-- breadcumb-area-start -->
    <div class="breadcumb-area bg-with-black">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcumb">
                        <!--<h2 class="name">{{$expert->title}}</h2>-->
                        <ul class="links">
                            <li><a href="{{route('site-home')}}">Home</a></li>
                            <li><a href="{{route('site-news')}}">Expert</a></li>
                            <li><a href="#">{{$expert->name}}</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcumb-area-end -->
    <!-- page-blog-area-start -->
    <div class="page-blog-details-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="sd-sidebar">
                        <div class="sdsw-feature sd-sidebar-widget">
                            <img src="{{asset('/experts')}}/{{$expert->photo}}" class="img img-responsive">
                        </div>
                    </div>

                </div>
                <div class="col-lg-9">
                    <div class="page-blog-details">
                        <div class="single-page-blog" style="border:none;">
                            <div class="content" style="padding: 0px;">
                                <h4 class="title">{{$expert->name}}</h4>
                                <p class="text">
                                    {!!$expert->bio!!}
                                </p>
                            </div>
                        </div>
                        @if(count($expert->categories)>0)
                        <div class="sdsw-tags sd-sidebar-widget" style="border:none;"> 
                            <h4 class="title" style="border:none; margin-bottom: 10px; padding: 0px;">Categories</h4>
                            <ul class="tags" style="padding: 0px;">
                                @foreach($expert->categories as $value)
                                <li>
                                    <span class="btn btn-info" style="font-size: 11px;">{{ $value->category->name }}</span>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- page-blog-area-end -->
@endsection
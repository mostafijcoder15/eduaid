@extends('site.layout')
@section('head')
    <title>Knowledge || {{$knowledges->title}}</title>
    <meta property="og:title" content="Eduaid || {{$knowledges->title}}">
    <meta property="og:image" content="{{asset('site/img/knowledge')}}/{{$knowledges->image}}">
    <meta name="description" content="{{$knowledges->meta_description}}">
    <meta name="keywords" content="{{$knowledges->meta_keyword}}">
@endsection
@section('content')
    <style type="text/css">
        .knowledge{
            height: 300px; 
            overflow-x: auto;
        }

        .knowledge::-webkit-scrollbar {
            width: 3px;
            background-color: #f2f2f2;
        }
         
        .knowledge::-webkit-scrollbar-thumb {
          background-color: #dedede;
        }
    </style>
    <!-- breadcumb-area-start -->
    <div class="breadcumb-area bg-with-black">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcumb">

                        <ul class="links">
                            <li><a href="{{route('site-home')}}">Home</a></li>

                            <li><a href="#">{{$knowledges->title}}</a></li>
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
                <div class="col-lg-8 col-sm-12 col-12">
                    <div class="service-details">
                        <div class="bd-img">
                            @if(file_exists(public_path().'/site/img/knowledge/'.$knowledges->image) && $knowledges->image != null)
                                <img src="{{asset('site/img/knowledge')}}/{{$knowledges->image}}" alt="{{$knowledges->alt_tag}}">
                            @else
                                <img src="{{asset('site/img/knowledge/default.png')}}" alt="Default">
                            @endif

                        </div>

                        <h2 class="bd-title">{{$knowledges->title}}</h2>

                        <p class="bd-text">
                            {!!$knowledges->description!!}
                        </p>
                    </div>
                </div>


                <div class="col-lg-4 offset-lg-0 col-md-6 offset-md-3 col-sm-8 offset-sm-2 col-12">
                    <div class="sd-sidebar" id="sidebar">
                        <div class="sd-sidebar">
                            @if(count($webknowledge)>0)
                            <div class="sdsw-links sd-sidebar-widget">
                                <h4 class="title">More Knowledges</h4>
                                <div class="knowledge">
                                    <ul class="links">
                                        @foreach($webknowledge as $row)
                                            <li>
                                                <a href="{{url('/knowledge/details/')}}/{{$row->slug}}"><span><i class="fas fa-angle-right"></i></span> {{@$row->title}}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                            
                            @include('site.consultation')

                            @include('site.contact_sidebar')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- page-blog-area-end -->
@endsection
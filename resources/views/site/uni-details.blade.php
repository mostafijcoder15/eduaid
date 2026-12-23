@extends('site.layout')
@section('content')
    <!-- breadcumb-area-start -->
    <div class="breadcumb-area bg-with-black">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcumb">
                        <h2 class="name">{{$university->name}}</h2>
                        <ul class="links">
                            <li><a href="{{route('site-home')}}">Home</a></li>
                            <li><a href="{{url('/home#find_university_section')}}">Find University</a></li>
                            <li><a href="#">{{$university->name}}</a></li>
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
                    <div class="page-blog-details">
                        <div class="single-page-blog">
                            <div class="bimg">
                                @if(file_exists(public_path().'/web/university/logo/'.$university->logo))
                                <img src="{{asset('web/university/logo')}}/{{$university->logo}}" alt="{{$university->alt_tag}}">
                                @else
                                <img src="{{asset('web/university/logo/default.png')}}" alt="Default">
                                @endif

                            </div>
                            <div class="content">
                                <h4 class="title">{{$university->name}}</h4>
                                <p class="text">
                                    {!!$university->details!!}
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-lg-4 offset-lg-0 col-md-6 offset-md-3 col-sm-8 offset-sm-2 col-12">
                    <div class="sd-sidebar">
                        @include('site.consultation')

                        @include('site.contact_sidebar')
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- page-blog-area-end -->
@endsection
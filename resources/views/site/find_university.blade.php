@extends('site.layout')
@section('content')
    <style type="text/css">
        .bimg{
            width: 30%;
            float: left;
            padding: 15px;
        }
        .content{
            width: 70%;
            float: left;
            padding: 15px !important;
        }
        .content .meta>div::after {
            height: 0px !important;
            width: 0px !important;
        }
    </style>
    <!-- page-blog-area-start -->
    <div class="page-blog-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-sm-12 col-12 edu_news">
                    @if(count($result) >0)
                    <div class="page-blog">
                        @foreach($result as $data)
                            <div class="single-page-blog">
                                <div class="bimg">
                                    <a href="{{url('/university/details/')}}/{{$data->university->slug}}" title="{{$data->university->name}}" target="_blank">
                                        @if(file_exists(public_path().'/web/university/logo/'.$data->university->logo) && $data->university->logo != null)
                                        <img src="{{asset('web/university/logo')}}/{{$data->university->logo}}" alt="{{$data->university->alt_tag}}">
                                        @else
                                        <img src="{{asset('web/university/logo/default.png')}}" alt="Default">
                                        @endif
                                        <span class="icon"><i class="fas fa-link"></i></span>
                                    </a>
                                </div>
                                <div class="content">
                                    <h4 class="title">
                                        <a href="{{url('/university/details/')}}/{{$data->university->slug}}" target="_blank">
                                            {{$data->university->name}}
                                        </a>
                                    </h4>
                                    <div class="meta" style="display: inline-block;padding-right: 0px;margin:0px">
                                        <div class="date">
                                            <p>
                                                <span><i class="fa fa-university"></i></span>

                                                {{$data->program->name }}
                                            </p>
                                        </div>
                                        <div class="date">
                                            <p>
                                                <span><i class="fa fa-graduation-cap"></i></span>

                                                {{$data->name }}
                                            </p>
                                        </div>
                                        <div class="comment">
                                            <p><span><i class="fa fa-clock"></i></span> {{$data->duration}} years</p>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <!-- load more -->
                    <div class="row">


                    </div>
                    <!-- load more end -->
                    @else
                    <h4>No result Found! <a href="{{url('/home#find_university_section')}}">Go Back to Search.</a></h4>
                    @endif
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
@endsection
@extends('site.layout')
@section('content')
    <style type="text/css">
        .search-row{
            margin-bottom: 15px;
            padding: 10px;
            width: 100%;
        }
        .search-row .title a{
            color: #17a2b8;
            cursor: pointer;    
        }
        .search-row .title a:hover{
            color: #eb2227;    
        }
        .search-row label{
            background: #e8e8e8;
            color: #191919;
            font-size: 9px;
            padding: 5px;
            display: inline;
            border-radius: 3px;
            font-weight: bold;
            letter-spacing: 2px;
        }
        .search-row label i{
            margin-right: 5px;
            color: #e66464;
        }
        .search-row .details{
            color: #737373;
            line-height: 1.5;
        }

        .search-row .details .more{
            color: #eb2227
        }
    </style>
    <!-- breadcumb-area-start -->
    <div class="breadcumb-area bg-with-black">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcumb">
                        <h2 class="name">Search</h2>
                        <ul class="links">
                            <li><a href="{{route('site-home')}}">Home</a></li>
                            <li><a href="#">Search</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcumb-area-end -->
    <!-- contact-details-area-start -->
    <div class="page-blog-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-sm-12 col-12" style="margin-bottom: 15px;">
                    <form method="GET" action="{{ url('/web-search') }}">
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" name="search" class="form-control" placeholder="Search" style="padding: 7px;font-size: 17px;">
                            </div>
                            <div class="col-md-6">
                                <button class="btn btn-info">Search</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-lg-12 col-sm-12 col-12 edu_news">
                    <div class="page-blog">
                        @if(count($result) > 0)
                            @foreach($result as $row)
                                <div class="search-row single-page-blog">
                                    <h5 class="title">
                                        @if($row['subject'] != 'FAQ')
                                        <a href="{{url('/'.$row['link'].'/details/')}}/{{$row['slug']}}" target="_blank">
                                            {{$row['title']}}
                                        </a>
                                        @else
                                            {{$row['title']}}
                                        @endif
                                    </h5>
                                    <label class="label label-default"><i class="fa fa-tag"></i>{{$row['subject']}}</label>
                                    <p class="details">
                                        {{ str_limit(strip_tags($row['details']), 500) }}

                                        @if (strlen(strip_tags($row['details'])) > 500)
                                            @if($row['subject'] != 'FAQ')
                                                <a class="more" href="{{url('/'.$row['link'].'/details/')}}/{{$row['slug']}}">Read More <span><i class="fas fa-angle-right"></i></span></a>
                                            @else
                                                <a class="more" href="{{url('/faq')}}">Read More <span><i class="fas fa-angle-right"></i></span></a>
                                            @endif
                                        @endif
                                    </p>
                                </div>
                            @endforeach
                            <div class="row">


                            </div>
                        @else
                            <p class="text-danger">Result not found.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- contact-details-area-end -->
    <!-- map-start -->

    <!-- contact-send-msg-area-end -->
@endsection
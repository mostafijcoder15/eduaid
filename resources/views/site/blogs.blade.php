@extends('site.layout')

@section('head')
    @foreach($seo as $data)
        <title>{{$data->page_title}}</title>
        <meta property="og:title" content="{{$data->page_title}}">
        <meta property="og:image" content="{{asset('site/img/seo')}}/{{$data->image}}">
        <meta name="description" content="{{$data->description}}">
        <meta name="keywords" content="{{$data->keyword}}">
        <link rel="canonical" href="https://www.eduaid.net/blogs"/>
        <meta property="og:url" content="https://www.eduaid.net/blogs">
        <meta property="og:description" content="Australia, Canada and New Zealand Immigration Blog">
        
        <meta name="twitter:title" content="Immigration Blog | Australia Visa Blog | Canada Visa" />
        <meta name="twitter:description" content="Business Migration to Australia | Business Migration to Canada | Skilled Migration to Australia | Skilled Migration to Canada">
        <meta name="twitter:image:src" content="https://www.eduaid.net/site/img/seo/default.jpg">

    @endforeach

@endsection

@section('content')
    <!-- breadcumb-area-end -->
    <!-- page-blog-area-start -->
    <div class="page-blog-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-sm-12 col-12 edu_news">
                    <div class="page-blog">
                        @foreach($webBlog as $data)
                            <div class="single-page-blog">
                                @if(!empty($data->image))
                                    <div class="bimg">
                                        <a href="{{url('/blog/details/')}}/{{$data->slug}}" title="{{$data->title}}">
                                            <img src="{{asset('site/img/blog')}}/{{$data->image}}" alt="{{$data->alt_tag}}" title="{{$data->alt_tag}}">
                                            <span class="icon"><i class="fas fa-link"></i></span>
                                        </a>

                                    </div>
                                @else

                                @endif
                                <div class="content">
                                    <h1 class="title">
                                        <a href="{{url('/blog/details/')}}/{{$data->slug}}">
                                            {{$data->title}}
                                        </a>
                                    </h1>
                                    <div class="meta">
                                        <div class="author">
                                            <div class="img">
                                                <img src="https://www.eduaid.net/site/img/author.ico" alt="eduaid" title="eduaid">
                                            </div>
                                            <div class="name">
                                                <p>by eduaid</p>
                                            </div>
                                        </div>
                                        <div class="date">
                                            <p>
                                                <span><i class="far fa-calendar-alt"></i></span>

                                                {{$data->created_at->format('M j, Y') }}
                                            </p>
                                        </div>
                                        <div class="comment">
                                            <p><span><i class="fas fa-comments"></i></span> Comments</p>
                                        </div>

                                    </div>

                                    <p class="text">
                                        {{ str_limit(strip_tags($data->details), 500) }}
                                        @if (strlen(strip_tags($data->details)) > 500)
                                    </p>
                                    {{--<a class="more" href="{{route('site-blog-details')}}">Read More <span><i class="fas fa-angle-right"></i></span></a>--}}
                                    @endif
                                </div>
                            </div>
                        @endforeach

                    </div>
                    <!-- load more -->
                    <div class="row">


                    </div>
                    <!-- load more end -->
                </div>
                <div class="col-lg-4 offset-lg-0 col-md-6 offset-md-3 col-sm-8 offset-sm-2 col-12">
                    <div class="sd-sidebar" id="sidebar">
                        <div class="sdsw-feature sd-sidebar-widget">
                            <h4 class="title">Recent Blog</h4>
                            <ul class="list">
                                @foreach($recentblog as $data)
                                    <li>
                                        <a href="{{url('/blog/details')}}/{{$data->slug}}">
                                            <span class="img">
                                                @if(file_exists(public_path().'/site/img/blog/'.$data->image) && $data->image != null)
                                                    <img src="{{asset('site/img/blog')}}/{{$data->image}}" alt="{{$data->title}}" title="{{$data->title}}">
                                                @else
                                                    <img src="{{asset('site/img/default.png')}}" alt="Default">
                                                @endif
                                            </span>
                                            <span class="content">
                                                <span class="name">{{$data->title}}</span>
                                                <span class="date"><i class="fa fa-calendar-alt"></i>{{$data->created_at->format('M j, Y') }}</span>
                                            </span>
                                        </a>
                                    </li>
                                @endforeach

                            </ul>
                        </div>
                        
                        @include('site.consultation')

                        @include('site.contact_sidebar')

                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
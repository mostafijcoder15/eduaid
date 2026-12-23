@extends('site.layout')

@section('head')
    <title>eduaid Videos | Immigration Videos | Visa information Video</title>
    <meta property="og:title" content="{{$seo->page_title}}">
    <meta property="og:image" content="{{asset('site/img/seo')}}/{{$seo->image}}">
    <meta name="description" content="Immigration video | Australian citizenship | Canada citizenship | Migration video | Business immigration | Skilled Immigration | emigration video">
    <meta name="keywords" content="{{$seo->keyword}}">
    <link rel="canonical" href="https://www.eduaid.net/video-gallery"/>
    <meta property="og:url" content="https://www.eduaid.net/video-gallery">
    
    <meta name="twitter:description" content="Business Migration to Australia | Business Migration to Canada | Skilled Migration to Australia | Skilled Migration to Canada">
    <meta name="twitter:image:src" content="https://www.eduaid.net/site/img/seo/default.jpg">
    <meta name="twitter:image:alt" content="{{$seo->page_title}}">
    <meta name="twitter:domain" content="https://www.eduaid.net/video-gallery">
    <meta property="og:description" content="Business Migration to Australia, Canada, New Zealand">
    <meta name="twitter:title" content="{{$seo->page_title}}" />

@endsection

@section('content')
    <!-- breadcumb-area-end -->
    <!-- page-blog-area-start -->
    <div class="page-blog-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 col-md-10 col-sm-12 col-12 mx-auto">
                    <div class="page-blog">
                        @foreach($galleries as $gallery)
                            <div class="single-page-blog">
                                @if(!empty($gallery->file))
                                    <div class="bimg">
                                        <iframe width="100%" height="450" src="https://www.youtube.com/embed/{{$gallery->file}}" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>   
                                    </div>
                                @else

                                @endif
                                <div class="content">
                                    <h1 class="title">
                                        {{$gallery->title}}
                                    </h1>
                                    <div class="meta">
                                        <div class="author">
                                            <div class="img">
                                                <img src="{{asset('site/img/author.ico')}}" alt="author" title="eduaid">
                                            </div>
                                            <div class="name">
                                                <p>
                                                    by eduaid 
                                                    <span class="ml-5"><i class="far fa-calendar-alt"></i></span>
                                                    {{$gallery->created_at->format('M j, Y') }}
                                                </p>

                                            </div>
                                        </div>
                                       

                                    </div>

                                    <p class="text">
                                        {{ str_limit(strip_tags($gallery->description), 500) }}
                                        @if (strlen(strip_tags($gallery->news)) > 500)
                                    </p>
                                    @endif


                                </div>
                            </div>
                        @endforeach

                    </div>
                    <nav aria-label="Page navigation example">
                        {{ $galleries->links() }}
                   </nav>
                  
                </div>
                
            </div>
        </div>
    </div>
@endsection
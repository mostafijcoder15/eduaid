@extends('site.layout')
@section('head')
    <title>{{$seo->page_title}}</title>
    <meta property="og:title" content="{{$seo->page_title}}">
    <meta property="og:image" content="{{asset('site/img/seo')}}/{{$seo->image}}">
    <meta name="description" content="{{$seo->description}}">
    <meta name="keywords" content="{{$seo->keyword}}">
     <link rel="canonical" href="https://www.eduaid.net/faq"/>
         <meta name="twitter:title" content="business migration to australia" />
    <meta name="twitter:description" content="eduaid Bangladesh | eduaid Melbourne | eduaid Adelaide | eduaid Canada">
    <meta name="twitter:image:src" content="https://www.eduaid.net/site/img/seo/default.jpg">
     <meta property="og:url" content="https://www.eduaid.net/faq">
    <meta property="og:description" content="Migration to Australia, Canada and New Zealand">

@endsection
@section('content')
    <!-- breadcumb-area-start -->
    <div class="breadcumb-area bg-with-black">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcumb">
                        <h2 class="name">FAQ</h2>
                        <ul class="links">
                            <li>
                                <a href="#">Home</a>
                            </li>
                            <li>
                                <a href="#">FAQ</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcumb-area-end -->
    <div class="shortcode-title">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 col-md-10 offset-md-1 col-sm-12 col-12">
                    <div class="section-title">
                        <h6>Home</h6>
                        <h1>FAQ - Immigration & Visa Information </h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="sc-accordion">
        <div class="container">
            <div class="row">             
                <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                    <div class="bd-accordion">
                        <div id="scaccordion2">
                        @foreach($faqs as $faq)
                            <div class="card">
                                <div class="card-header" id="scheadingOne2">
                                    <h5 class="mb-0">
                                    <button class="btn btn-link" data-toggle="collapse" data-target="#h{{$faq->id}}" aria-expanded="true" aria-controls="sccollapseOne2">
                                       {{$faq->title}}
                                    </button>
                                    </h5>
                                </div>
                                <div id="h{{$faq->id}}" class="collapse" aria-labelledby="scheadingOne2" data-parent="#scaccordion2">
                                    <div class="card-body">
                                    <p class="ans">
                                        {!!$faq->details!!}
                                    </p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                            
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                    {{--@include('site/sidebar/sidebar1') --}}
                </div>
            </div>
        </div>
    </div>

   
@endsection
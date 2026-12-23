@extends('site.layout')

@section('head')
    @foreach($seo as $data)
        <title>Immigration Updates | Latest Immigration News| Visa News</title>
        <meta property="og:title" content="{{$data->page_title}}">
        <meta property="og:image" content="{{asset('site/img/seo')}}/{{$data->image}}">
        <meta name="description" content="Business Migration to Australia | Business Migration to Canada | Skilled Migration to Australia | Skilled Migration to Canada">
        <meta name="keywords" content="{{$data->keyword}}">
        <link rel="canonical" href="https://www.eduaid.net/news"/>
        <meta name="twitter:title" content="Immigration Updates | Immigration News| Visa News" />
        
         <meta property="og:url" content="https://www.eduaid.net/news">
         <meta property="og:description" content="Business Migration to Australia | Business Migration to Canada">
         
                 
        
        <meta name="twitter:description" content="Business Migration to Australia | Business Migration to Canada | Skilled Migration to Australia | Skilled Migration to Canada">
        <meta name="twitter:image:src" content="https://www.eduaid.net/site/img/seo/default.jpg">
        <meta name="twitter:image:alt" content="{{$data->page_title}}">
        <meta name="twitter:domain" content="https://www.eduaid.net/news">

    @endforeach

@endsection

@section('content')
    <!-- breadcumb-area-end -->
    <!-- page-blog-area-start -->
    <div class="page-blog-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-12 col-sm-12 col-12 edu_news">
                    <div class="page-blog">

                        @foreach($webnews as $data)
                         <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="single-page-blog">  
                                @if(!empty($data->image))
                                    <div class="bimg">
                                        <a href="{{url('/news/details/')}}/{{$data->slug}}" title="{{$data->title}}">
                                            
                                            @if(file_exists(public_path('/site/img/news/'.$data->image)))
                                                <img src="{{asset('site/img/news')}}/{{$data->image}}" class="img-fluid" alt="{{$data->alt_tag}}" title="{{$data->alt_tag}}">
                                            @else
                                                <img src="{{asset('site/img/news/default.png')}}" class="img-fluid" alt="{{$data->alt_tag}}" title="{{$data->alt_tag}}">
                                            @endif
                                            <span class="icon"><i class="fas fa-link"></i></span>
                                            
                                        </a>

                                    </div>
                                @else

                                @endif 
                          

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xl-12 content">
                               {{--  <div class="row news_res_title col-lg-12 col-md-12 col-sm-12 col-xl-12 "> --}}
                                    <h1 class="title news_res_title col-sm-12">
                                    <a href="{{url('/news/details/')}}/{{$data->slug}}" class="mb_title text-justify">
                                        {{$data->title}}
                                    </a>
                                </h1> 
                               {{--  </div>  --}}

                             <div class="col-lg-12 col-md-12 col-sm-12 col-xl-12 meta">
                                         <div class="author">
                                            <div class="img">
                                                <img src="{{asset('site/img/author.ico')}}" alt="eduaid" title="eduaid">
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
                                         <div class="col-lg-12 col-md-12 col-sm-12 col-xl-12 date" style="margin-right:-80px;">
                                           <p class="col-sm-12">
                                            <span class="float-left mr-2">Share: </span>
                                            <span><i class="fa fas-share"></i></span>
                                               <a href="https://www.facebook.com/sharer/sharer.php?u={{url('/news/')}}/{{$data->slug}}" title="Share on Facebook " target="_blank">
                                                <img src="{{asset('social/facebook.png')}}" alt="eduaid Facebook" class="img social-share-icon mb_icon_facebook" title="eduaid Facebook">
                                            </a>

                                            <a href="https://m.me/eduaid.au?fbclid=IwAR2rjg0EC_nyY5yoR531zDc7QQAKFUfEofXraB4nYfzcZ_VWY9ycuNwUG6E?u={{url('/news/')}}/{{$data->slug}}" title="Share on Facebook Messanger" target="_blank">
                                                    <img src="{{asset('social/facebookmessanger.png')}}" alt="eduaid FB messanger" class="img social-share-icon mb_icon_facebookmessanger" title="eduaid Facebook messanger">
                                                </a>

                                            <a href="https://twitter.com/intent/tweet?url={{url('/news/')}}/{{$data->slug}}" title="Share on Twitter" target="_blank">
                                                <img src="{{asset('social/twitter.png')}}" alt="eduaid twitter" class="img social-share-icon mb_icon_twitter" title="eduaid twitter">
                                            </a>

                                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{url('/news/')}}/{{$data->slug}}" target="_blank" title="Share on LinkedIn">
                                            <img src="{{asset('social/linkedin.png')}}" alt="eduaid linkedin" class="img social-share-icon mb_icon_linkedin" title="eduaid LinkedIn">
                                            </a>

                                            <a href="mailto:?Subject=Shared from eduaid news&body={{$data->slug}}" target="_blank" title="Share via Email">
                                            <img src="{{asset('social/email.png')}}" alt="eduaid email" class="img social-share-icon mb_icon_email" title="eduaid email">
                                          
      
                                             <a href="whatsapp://send?text={{url('/news/')}}/{{$data->slug}}" target="_blank" title="Share via whatsapp">
                                            <img src="{{asset('social/whatsapp.png')}}" alt="eduaid whatsapp" class="img social-share-icon mb_icon_whatsapp" title="eduaid WhatsApp">
                                            </a> 
                                           </p>
                                              
                                        </div> 

                                    </div>

                                    <p class="col-lg-12 col-md-12 col-sm-12 col-xl-12 text-justify news text">
                                        {{ str_limit(strip_tags($data->news), 500) }}
                                        @if (strlen(strip_tags($data->news)) > 500)
                                    </p> 
                                    {{--<a class="more" href="{{route('site-news-details')}}">Read More <span><i class="fas fa-angle-right"></i></span></a>--}}
                                   @endif 
                           </div> 

                         </div><!--single-page-blog-->
                         </div><!--col-12-->

                        @endforeach 
                    </div>
                    <!-- load more -->
                    <div class="row">


                    </div>
                    <!-- load more end -->
                </div>
                {{-- <div class="col-lg-4 offset-lg-0 col-md-6 offset-md-3 col-sm-8 offset-sm-2 col-12"> --}}
                     <div class="col-lg-4 offset-lg-0 col-md-12 col-sm-12 col-12">
                    <div class="sd-sidebar" id="sidebar">
                        <div class="sdsw-feature sd-sidebar-widget">
                            <h2 class="title">Recent News</h2>

                            <ul class="list">
                                @foreach($recentnews as $data)
                                    <li>
                                        <a href="{{url('/news/details/')}}/{{$data->slug}}">
                                            <span class="img">
                                                @if(file_exists(public_path().'/site/img/news/'.$data->image) && $data->image != null)
                                                    <img src="{{asset('site/img/news')}}/{{$data->image}}" alt="{{$data->title}}" title="image title">
                                                @else
                                                    <img src="{{asset('site/img/default.png')}}" alt="Default" title="image title">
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
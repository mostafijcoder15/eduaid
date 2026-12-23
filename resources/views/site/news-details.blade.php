@extends('site.layout')
@section('head')
    <title>{{$webnews->title}}</title>
    <meta property="og:title" content="{{$webnews->title}}">
    <meta property="og:url" content="https://www.eduaid.net/news/details/{{$webnews->slug}}">
    <link rel="canonical" href="https://www.eduaid.net/news/details/{{$webnews->slug}}"/>
    <meta name="twitter:title" content="{{$webnews->title}}" />
    
    <meta property="og:image" content="{{asset('site/img/news')}}/{{$webnews->image}}">
    <meta property="og:description" content="{{$webnews->meta_description}}">
    <meta name="description" content="{{$webnews->meta_description}}">
    <meta name="keywords" content="{{$webnews->meta_keyword}}">
   
    
    <meta name="twitter:description" content="{{$webnews->meta_description}}">
        <meta name="twitter:image:src" content="{{asset('site/img/news')}}/{{$webnews->image}}">
        <meta name="twitter:image:alt" content="{{$webnews->title}}">
        <meta name="twitter:domain" content="https://www.eduaid.net/news/details/{{$webnews->slug}}">
    
<style>
    /*@media only screen and (max-width: 600px) {*/
    /*    .nwes_details_single-page-blog .for_responsive{*/
    /*        width: 100% !important;*/
    /*    }*/
    /*}*/
    /*@media only screen and (min-width: 240px) and (max-width: 320px){*/
    /*.nwes_details_single-page-blog .for_responsive {*/
    /*    width: 100% !important;*/
    /*}*/
    /*}*/
</style>

   
@endsection
@section('content')
    <!-- breadcumb-area-start -->
    <div class="breadcumb-area bg-with-black">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcumb">
                        <!--<h2 class="name">{{$webnews->title}}</h2>-->
                        <ul class="links">
                            <li><a href="{{route('site-home')}}">Home</a></li>
                            <li><a href="{{route('site-news')}}">News</a></li>
                            <li><a href="#">{{$webnews->title}}</a></li>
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
                <div class="col-lg-8 col-md-12 col-sm-12">
                    <div class="page-blog-details">
                      
                        <div class="nwes_details_single-page-blog">
                            <div class="bimg">
                                @if(file_exists(public_path().'/site/img/news/'.$webnews->image) && !empty($webnews->image) )
                                    <img src="{{asset('site/img/news')}}/{{$webnews->image}}" alt="{{$webnews->alt_tag}}" title="{{$webnews->alt_tag}}">
                                @else
                                    <img src="{{asset('web/visatype/default.png')}}" alt="eduaid" title="eduaid">
                                @endif

                            </div>
                            <div class="content for_responsive" style="width: 100% !important;">
                                <h1 class="title">{{$webnews->h_title}}</h1>
                                <div class="col-lg-12 col-md-12 col-sm-12 meta">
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

                                            {{$webnews->created_at->format('M j, Y') }}
                                        </p>
                                    </div>

                                    <div class="business">
                                        <p><span><i class="fas fa-chart-bar"></i></span> News</p>
                                    </div>
                                    <!-- <div class="business">
                                       <p>
                                        <span class="float-left mr-2">Share: </span>
                                        <span><i class="fa fas-share"></i></span>
                                           <a href="https://www.facebook.com/sharer/sharer.php?u={{url('/news/details/')}}/{{$webnews->slug}}" title="Facebook Share" target="_blank">
                                                <img src="{{asset('social/facebook.png')}}" class="img social-share-icon">
                                            </a>

                                            <a href="https://twitter.com/intent/tweet?url={{url('/news/details/')}}/{{$webnews->slug}}" title="Twitter Share" target="_blank">
                                                <img src="{{asset('social/twitter.png')}}" class="img social-share-icon" style="width: 23px;">
                                            </a>
                                       </p>
                                          
                                    </div> -->
                                </div>
                                <div class="business" style="margin-top:-25px;">
                                       <p>
                                        <span class="float-left mr-2">Share: </span>
                                        <span><i class="fa fas-share"></i></span>  
                                         <a href="https://www.facebook.com/sharer/sharer.php?u={{url('/news/details/')}}/{{$webnews->slug}}" title="Share on Facebook " target="_blank">
                                                <img src="{{asset('social/facebook.png')}}" alt="eduaid Facebook" class="img social-share-icon" title="eduaid FB">
                                            </a>

                                            <a href="https://m.me/eduaid.au?fbclid=IwAR2rjg0EC_nyY5yoR531zDc7QQAKFUfEofXraB4nYfzcZ_VWY9ycuNwUG6E?u={{url('/news/details/')}}/{{$webnews->slug}}" title="Share on Facebook Messanger" target="_blank">
                                                    <img src="{{asset('social/facebookmessanger.png')}}" alt="eduaid Facebook messanger" class="img social-share-icon" style="width:23px;" title="eduaid FB">
                                                </a>

                                            <a href="https://twitter.com/intent/tweet?url={{url('/news/details/')}}/{{$webnews->slug}}" title="Share on Twitter" target="_blank">
                                                <img src="{{asset('social/twitter.png')}}" alt="eduaid twitter" class="img social-share-icon" style="width: 23px;" title="eduaid Twitter">
                                            </a>

                                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{url('/news/details/')}}/{{$webnews->slug}}" target="_blank" title="Share on LinkedIn">
                                            <img src="{{asset('social/linkedin.png')}}" alt="eduaid linkedin" class="img social-share-icon" style="width: 24px;" title="eduaid linkedin">
                                            </a>

                                            <a href="mailto:?Subject=Shared from eduaid news&body={{$webnews->slug}}" target="_blank" title="Share via Email">
                                            <img src="{{asset('social/email.png')}}" alt="eduaid email" class="img social-share-icon" style="width:35px;" title="eduaid">
                                          
      
                                             <a href="whatsapp://send?text={{url('/news/details/')}}/{{$webnews->slug}}" target="_blank" title="Share via whatsapp">
                                            <img src="{{asset('social/whatsapp.png')}}" alt="eduaid whatsapp" class="img social-share-icon" style="width: 28px;" title="eduaid whatsapp">
                                            </a>   
                                       </p>
                                          
                                    </div>
                                <p class="text">
                                  <div class="col-lg-12 col-md-12 col-sm-12 text-justify news-details">  {!!$webnews->news!!} </div>
                                </p>
                                <div class="business">
                                       <p>
                                        <span class="float-left mr-2">Share: </span>
                                        <span><i class="fa fas-share"></i></span>  
                                         <a href="https://www.facebook.com/sharer/sharer.php?u={{url('/news/details/')}}/{{$webnews->slug}}" title="Share on Facebook " target="_blank">
                                                <img src="{{asset('social/facebook.png')}}" alt="eduaid Facebook" class="img social-share-icon" title="eduaid Facebook">
                                            </a>

                                            <a href="https://m.me/eduaid.au?fbclid=IwAR2rjg0EC_nyY5yoR531zDc7QQAKFUfEofXraB4nYfzcZ_VWY9ycuNwUG6E?u={{url('/news/details/')}}/{{$webnews->slug}}" title="Share on Facebook Messanger" target="_blank">
                                                    <img src="{{asset('social/facebookmessanger.png')}}" alt="eduaid Facebook messanger" class="img social-share-icon" style="width:23px;" title="eduaid Facebook messanger">
                                                </a>

                                            <a href="https://twitter.com/intent/tweet?url={{url('/news/details/')}}/{{$webnews->slug}}" title="Share on Twitter" target="_blank">
                                                <img src="{{asset('social/twitter.png')}}" alt="eduaid twitter" class="img social-share-icon" style="width: 23px;" title="eduaid twitter">
                                            </a>

                                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{url('/news/details/')}}/{{$webnews->slug}}" target="_blank" title="Share on LinkedIn">
                                            <img src="{{asset('social/linkedin.png')}}" alt="eduaid linkedin" class="img social-share-icon" style="width: 24px;" title="eduaid linkedin">
                                            </a>

                                            <a href="mailto:?Subject=Shared from eduaid news&body={{$webnews->slug}}" target="_blank" title="Share via Email">
                                            <img src="{{asset('social/email.png')}}" alt="eduaid email" class="img social-share-icon" style="width:35px;" title="eduaid email">
                                          
      
                                             <a href="whatsapp://send?text={{url('/news/details/')}}/{{$webnews->slug}}" target="_blank" title="Share via whatsapp">
                                            <img src="{{asset('social/whatsapp.png')}}" alt="eduaid whatsapp" class="img social-share-icon" style="width: 28px;" title="eduaid whatsapp">
                                            </a>   
                                       </p>
                                          
                                    </div>
                            </div>
                        </div>
                    

                        @if(count($related_news)>0)
                        <div class="row">
                            <div class="col-md-12 col-sm-12">
                                <div class="bd-accordion">
                                    <h2 class="bda-title">Related News</h2>
                                    <div id="accordion">
                                        @foreach($related_news as $i => $related)
                                        <div class="card">
                                            <div class="card-header">
                                              <h5 class="mb-0">
                                                <a class="btn btn-link collapsed" href="{{url('/news/details/')}}/{{$related->slug}}">
                                                  {{$related->title}}
                                                </a>
                                              </h5>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="col-lg-4 offset-lg-0 col-md-12 offset-md-0 col-sm-12 offset-sm-0 col-12">
                    <div class="sd-sidebar">
                        <div class="sdsw-feature sd-sidebar-widget">
                            <h2 class="title">Recent News</h2>

                            <ul class="list">
                                @foreach($news as $data)
                                    <li>
                                        <a href="{{url('/news/details/')}}/{{$data->slug}}">
                                            <span class="img">
                                                @if(file_exists(public_path().'/site/img/news/'.$data->image) && $data->image != null)
                                                    <img src="{{asset('site/img/news')}}/{{$data->image}}" alt="{{$data->title}}" title="{{$data->title}}">
                                                @else
                                                    <img src="{{asset('site/img/default.png')}}" alt="Default" title="eduaid">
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
                        
                        @if(count($news_tags)>0)
                        <div class="sdsw-tags sd-sidebar-widget">
                            <h4 class="title">Tags</h4>
                            <ul class="tags">
                                @foreach($news_tags as $tag)
                                <li>
                                <a>{{ $tag }}</a>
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
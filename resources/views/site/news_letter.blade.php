@extends('site.layout')

@section('head')
    @foreach($seo as $data)
        <title>Immigration Newsletter | Immigration Update| Visa News</title>
        <meta property="og:title" content="{{$data->page_title}}">
        <meta property="og:image" content="{{asset('site/img/seo')}}/{{$data->image}}">
        <meta name="description" content="Immigration update | Canada Immigration update | Australia Visa update | Canada Visa update | Latest Immigration news | Update Visa News | Migration News">
        <meta name="keywords" content="{{$data->keyword}}">
        <link rel="canonical" href="https://www.eduaid.net/newsletter"/>
        
    <meta property="og:description" content="Business Migration to Australia | Business Migration to Canada">
    <meta name="twitter:title" content="Immigration News | Business Migration | Visa News" />
    <meta name="twitter:description" content="Business Migration to Australia | Business Migration to Canada | Skilled Migration to Australia | Skilled Migration to Canada">
    <meta name="twitter:image:src" content="https://www.eduaid.net/site/img/seo/default.jpg">
    <meta property="og:url" content="https://www.eduaid.net/newsletter">


    @endforeach

@endsection

@section('content')
    <!-- breadcumb-area-end -->
    <!-- page-blog-area-start -->
   <!--  style="background-image: url('https://mdbootstrap.com/img/Photos/Others/architecture.jpg'); background-repeat: no-repeat; background-size: cover; background-position: center center; height:100px;" -->
    <div class="page-blog-area">
        <div class="container"> 
            <div class="row">
                <div class="col-lg-8 col-md-12 col-sm-12 col-12 edu_news">  
                     <div class="col-lg-12 col-md-12 col-sm-12">
                     <div class="mb-3 nletter-subscribe-bg nletter-subscribe">
                        <div class="row nletter-subscribe-title">
                            <div class="col-lg-12 col-md-10 col-sm-12">
                                <span class="text-white font-weight-bold">Subscribe to our newsletter to get all our news in your inbox</span>
                            </div>
                        </div>
                       <div class="row justify-content-center mb-md-5 pb-xl-2">
                        <div class="col-md-10 col-lg-8 col-sm-12">
                        
                       {!!Form::open(array('route'=>'web-subscribes','id'=>'cf','class'=>'form-inline','method'=>'POST','enctype'=>'multipart/form-data'))!!}   
                                 <input type="text" class="text-width text-position" placeholder="Name" name="name" autocomplete="off"> 
                                <input type="email" class="text-width" autocomplete="off" placeholder=" Email" name="email" required > 
                                <button type="submit" class="btn btn-danger rounded-top btn-size rounded-bottom">Subscribe</button>  
                         {!!Form::close()!!}  
                    </div>
                </div>
            </div>
                </div>
                </div>
                <div class="col-lg-8 col-md-12 col-sm-12 col-12 edu_news">  
                    <div class="page-blog">
                        @foreach($webNewsLetter as $data)
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="news_letter_single-page-blog">  
                                
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xl-12 content"> 
                                    <h1 class="title news_letter_title">
                                        <a class="text-justify" href="{{url('/newsletter/details/')}}/{{$data->slug}}">
                                            {{$data->title}}
                                        </a>
                                    </h1>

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
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xl-12 date" style="margin-right:-100px;">
                                           <p>
                                            <span class="float-left mr-2">Share: </span>
                                            <span><i class="fa fas-share"></i></span>
                                               <a href="https://www.facebook.com/sharer/sharer.php?u={{url('/newsletter/')}}/{{$data->slug}}" title="Share on Facebook " target="_blank">
                                                <img src="{{asset('social/facebook.png')}}" alt="eduaid facebook" class="img social-share-icon" title="eduaid facebook">
                                            </a>

                                            <a href="https://m.me/eduaid.au?fbclid=IwAR2rjg0EC_nyY5yoR531zDc7QQAKFUfEofXraB4nYfzcZ_VWY9ycuNwUG6E?u={{url('/newsletter/')}}/{{$data->slug}}" title="Share on Facebook Messanger" target="_blank">
                                                    <img src="{{asset('social/facebookmessanger.png')}}" alt="eduaid fb messanger" class="img social-share-icon" style="width:23px;" title="eduaid FB">
                                                </a>

                                            <a href="https://twitter.com/intent/tweet?url={{url('/newsletter/')}}/{{$data->slug}}" title="Share on Twitter" target="_blank">
                                                <img src="{{asset('social/twitter.png')}}" alt="eduaid twitter" class="img social-share-icon" style="width: 23px;" title="eduaid twitter">
                                            </a>

                                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{url('/newsletter/')}}/{{$data->slug}}" target="_blank" title="Share on LinkedIn">
                                            <img src="{{asset('social/linkedin.png')}}" alt="eduaid linkedin" class="img social-share-icon" style="width: 24px;" title="eduaid linkedin">
                                            </a>

                                            <a href="mailto:?Subject=Shared from eduaid news&body={{$data->slug}}" target="_blank" title="Share via Email">
                                            <img src="{{asset('social/email.png')}}" alt="eduaid email" class="img social-share-icon" style="width:35px;" title="eduaid email">
                                          
      
                                             <a href="whatsapp://send?text={{url('/newsletter/')}}/{{$data->slug}}" target="_blank" title="Share via whatsapp">
                                            <img src="{{asset('social/whatsapp.png')}}" alt="eduaid whatsapp" class="img social-share-icon" style="width: 28px;" title="eduaid WhatsApp">
                                            </a>  
                                           </p>
                                              
                                        </div>

                                    </div>
                                    @foreach($data->get_news_details as $row)
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xl-12 text text-justify"> 

                                    {{ str_limit(strip_tags($row->details),500,'...')}}  

                                     @if (strlen(strip_tags(@$row->details)) > 500)
                                         
                                    </div>
                                    <a  href="{{url('/newsletter/details/')}}/{{$data->slug}}"><u class="text-info text-newletter"><span class="text-info">Click to See this Newsletter</span></u></a>  

                                    @endif 
                                    @endforeach
                                </div>
                            </div>
                            </div><!--col-12-->
                        @endforeach

                    </div>
                    <!-- load more -->
                    <div class="row">


                    </div>
                    <!-- load more end -->
                </div>
                <div class="col-lg-4 offset-lg-0 col-md-12 offset-md-0 col-sm-12 offset-sm-0 col-12">
                    <div class="sd-sidebar" id="sidebar">
                        <div class="sdsw-feature sd-sidebar-widget">
                            <h4 class="title">Recent Newsletter</h4>

                            <ul class="list">
                                @foreach($recentNewsLetter as $data)
                                    <li>
                                        <a href="{{url('/newsletter/details/')}}/{{$data->slug}}"> 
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
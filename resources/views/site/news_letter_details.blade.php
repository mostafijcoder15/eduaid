@extends('site.layout')
@push('css')
 
@endpush
@section('head')
    <title>{{$webNewsLetter->title}}</title>
    <meta property="og:title" content="{{$webNewsLetter->title}}">  
    
    <meta property="og:image" content="{{asset('uploads/newsletter.png')}}">
    <meta name="description" content="{{$webNewsLetter->meta_description}}">
    
           
    <meta property="og:description" content="{{$webNewsLetter->meta_description}}">
    <meta name="twitter:title" content="{{$webNewsLetter->title}}" />
    <meta name="twitter:description" content="{{$webNewsLetter->meta_description}}">
    <meta name="twitter:image:src" content="{{asset('uploads/newsletter.png')}}">
    <meta property="og:url" content="https://www.eduaid.net/newsletter/details/{{$webNewsLetter->slug}}">

    
    <meta property="fb:app_id" content="639763583378440">
    <link rel="canonical" href="https://www.eduaid.net/newsletter/details/{{$webNewsLetter->slug}}"/>


@endsection
@section('content')
    <!-- breadcumb-area-start -->
    <div class="breadcumb-area bg-with-black">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcumb">
                        
                        <ul class="links">
                            <li><a href="{{route('site-home')}}">Home</a></li>
                            <li><a href="{{route('newsletter')}}">Newsletter</a></li>
                            <li><a href="{{url('/newsletter/details/')}}/{{$webNewsLetter->slug}}">{{$webNewsLetter->title}}</a></li>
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
                        <div class="nletter_details_single-page-blog">
                            
                            <div class="content">
                                <h1 class="title">{{$webNewsLetter->title}}</h1>
                                <div class="meta">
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

                                            {{$webNewsLetter->created_at->format('M j, Y') }}
                                        </p>
                                    </div>

                                    <div class="business">
                                        <p><span><i class="fas fa-chart-bar"></i></span> Newsletter</p>
                                    </div>
                                    <!-- <div class="business">
                                       <p>
                                        <span class="float-left mr-2">Share: </span>
                                        <span><i class="fa fas-share"></i></span>
                                           <a href="https://www.facebook.com/sharer/sharer.php?u={{url('/newsletter/details/')}}/{{$webNewsLetter->slug}}" title="Facebook Share" target="_blank">
                                                <img src="{{asset('social/facebook.png')}}" alt="eduaid Facebook" class="img social-share-icon">
                                            </a>

                                            <a href="https://twitter.com/intent/tweet?url={{url('/newsletter/details/')}}/{{$webNewsLetter->slug}}" title="Twitter Share" target="_blank">
                                                <img src="{{asset('social/twitter.png')}}" class="img social-share-icon" style="width: 23px;">
                                            </a>
                                       </p>
                                          
                                    </div> -->
                                </div>
                                 <div class="business" style="margin-top:-25px;">
                                       <p>
                                        <span class="float-left mr-2">Share: </span>
                                        <span><i class="fa fas-share"></i></span> 

                                            <a href="https://www.facebook.com/sharer/sharer.php?u={{url('/newsletter/details/')}}/{{$webNewsLetter->slug}}" title="Share on Facebook " target="_blank">
                                                <img src="{{asset('social/facebook.png')}}" alt="eduaid Facebook" class="img social-share-icon" title="eduaid Facebook">
                                            </a>

                                            <a href="https://m.me/eduaid.au?fbclid=IwAR2rjg0EC_nyY5yoR531zDc7QQAKFUfEofXraB4nYfzcZ_VWY9ycuNwUG6E?u={{url('/newsletter/details/')}}/{{$webNewsLetter->slug}}" title="Share on Facebook Messanger" target="_blank">
                                                    <img src="{{asset('social/facebookmessanger.png')}}" alt="eduaid Facebook Messanger" class="img social-share-icon" style="width:23px;" title="eduaid Facebook Messanger">
                                                </a>

                                            <a href="https://twitter.com/intent/tweet?url={{url('/newsletter/details/')}}/{{$webNewsLetter->slug}}" title="Share on Twitter" target="_blank">
                                                <img src="{{asset('social/twitter.png')}}" alt="eduaid twitter" cwebNewsLetterlass="img social-share-icon" style="width: 23px;" title="eduaid twitter">
                                            </a>

                                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{url('/newsletter/details/')}}/{{$webNewsLetter->slug}}" target="_blank" title="Share on LinkedIn">
                                            <img src="{{asset('social/linkedin.png')}}" alt="eduaid linkedin" class="img social-share-icon" style="width: 24px;" title="eduaid linkedin">
                                            </a>

                                            <a href="mailto:?Subject=Shared from eduaid news&body={{$webNewsLetter->slug}}" target="_blank" title="Share via Email">
                                            <img src="{{asset('social/email.png')}}" alt="eduaid email" class="img social-share-icon" style="width:35px;" title="eduaid email">
                                          
      
                                             <a href="whatsapp://send?text={{url('/newsletter/details/')}}/{{$webNewsLetter->slug}}" target="_blank" title="Share via whatsapp">
                                            <img src="{{asset('social/whatsapp.png')}}" alt="eduaid whatsapp" class="img social-share-icon" style="width: 28px;" title="eduaid whatsapp">
                                            </a>
                                       </p>
                                          
                                    </div>
                            <div style="margin-top:35px;">
                                @if(file_exists( public_path().'/uploads/'.@$webNewsLetter->image ) && @$webNewsLetter->image != null)
                                      <img class="card-img" src="{{ asset('/uploads').'/'.$webNewsLetter->image }}" alt="eduaid Newsletter" title="eduaid Newsletter"> 
                                @endif 
                            </div>
                                @foreach($newsLetterDetails as $detailsNewsLetter)
                                <div id="{{ $detailsNewsLetter->serial }}" class="text-justify">
                                    {!!$detailsNewsLetter['details']!!}
                                </div>
                                @endforeach

                                 {{-- <div class="row">
                                    <div class="col-lg-8 col-sm-12 col-12 edu_news">  
                                         <div class="mb-3 nletter-subscribe-bg">
                                            <div class="row nletter-subscribe-title">
                                                <div class="col-md-12">
                                                    <span class="text-white font-weight-bold">Subscribe to our newsletter to get all our news in your inbox</span>
                                                </div>
                                            </div>
                                           
                                            
                                           {!!Form::open(array('route'=>'web-subscribes','id'=>'cf','method'=>'POST','enctype'=>'multipart/form-data'))!!}
                                            <div class="row nletter-subscribe-form"> 
                                                    <div class="col-md-4 col-sm-6 ">
                                                      <input type="text" class="text-width" placeholder="Name" name="name" autocomplete="off">
                                                    </div>
                                                    <div class="col-md-4 col-sm-6">
                                                         <input type="email" class="text-width" autocomplete="off" placeholder=" Email" name="email" required >
                                                    </div>
                                                    <div class="col-md-2 col-sm-6 mb-btn-subscribe">
                                                        <button type="submit" class="btn btn-danger rounded-top btn-size rounded-bottom">Subscribe</button>
                                                    </div>
                                                </div> 
                                             {!!Form::close()!!}
                                        </div>
                                    </div>
                                </div> --}}
                                <div class="business">
                                       <p>
                                        <span class="float-left mr-2">Share: </span>
                                        <span><i class="fa fas-share"></i></span>
                                           <a href="https://www.facebook.com/sharer/sharer.php?u={{url('/newsletter/details/')}}/{{$webNewsLetter->slug}}" title="Share on Facebook " target="_blank">
                                                <img src="{{asset('social/facebook.png')}}" alt="eduaid Facebook" class="img social-share-icon" title="eduaid Facebook">
                                            </a>

                                            <a href="https://m.me/eduaid.au?fbclid=IwAR2rjg0EC_nyY5yoR531zDc7QQAKFUfEofXraB4nYfzcZ_VWY9ycuNwUG6E?u={{url('/newsletter/details/')}}/{{$webNewsLetter->slug}}" title="Share on Facebook Messanger" target="_blank">
                                                    <img src="{{asset('social/facebookmessanger.png')}}" alt="eduaid Facebook Messanger" class="img social-share-icon" style="width:23px;" title="eduaid Facebook">
                                                </a>

                                            <a href="https://twitter.com/intent/tweet?url={{url('/newsletter/details/')}}/{{$webNewsLetter->slug}}" title="Share on Twitter" target="_blank">
                                                <img src="{{asset('social/twitter.png')}}" alt="eduaid twitter" class="img social-share-icon" style="width: 23px;" title="eduaid Facebook">
                                            </a>

                                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{url('/newsletter/details/')}}/{{$webNewsLetter->slug}}" target="_blank" title="Share on LinkedIn">
                                            <img src="{{asset('social/linkedin.png')}}" alt="eduaid linkedin" class="img social-share-icon" style="width: 24px;" title="eduaid Facebook">
                                            </a>

                                            <a href="mailto:?Subject=Shared from eduaid news&body={{$webNewsLetter->slug}}" target="_blank" title="Share via Email">
                                            <img src="{{asset('social/email.png')}}" alt="eduaid email" class="img social-share-icon" style="width:35px;" title="eduaid Facebook">
                                          
      
                                             <a href="whatsapp://send?text={{url('/newsletter/details/')}}/{{$webNewsLetter->slug}}" target="_blank" title="Share via whatsapp">
                                            <img src="{{asset('social/whatsapp.png')}}" alt="eduaid whatsapp" class="img social-share-icon" style="width: 28px;" title="eduaid Facebook">
                                            </a>
                                       </p>
                                          
                                    </div>
                            </div>
                        </div>

                       {{-- @if(count($related_news)>0)
                        <div class="row">
                            <div class="col-md-12">
                                <div class="bd-accordion">
                                    <h2 class="bda-title">Related Newsletter</h2>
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
                        @endif --}}
                    </div>
                </div>
                <div class="col-lg-4 offset-lg-0 col-md-6 offset-md-3 col-sm-8 offset-sm-2 col-12">
                    <div class="sd-sidebar">
                        <div class="sdsw-feature sd-sidebar-widget">
                            <h4 class="title">Recent Newsletter</h4>

                            <ul class="list">
                                @foreach($news as $data)
                                    <li>
                                        <a href="{{url('/newsletter/details/')}}/{{$data->slug}}">
                                            <!-- <span class="img">
                                                @if(file_exists(public_path().'/site/img/news/'.$data->image) && $data->image != null)
                                                    <img src="{{asset('site/img/news')}}/{{$data->image}}" alt="{{$data->title}}">
                                                @else
                                                    <img src="{{asset('site/img/default.png')}}" alt="Default">
                                                @endif
                                            </span> -->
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
                        
                       {{--  @if(count($news_tags)>0)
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
                        @endif --}}
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- page-blog-area-end -->
@endsection
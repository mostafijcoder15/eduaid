@extends('site.layout')
@section('head')
    <title>{{$seo->page_title}}</title>
    <meta property="og:title" content="{{$seo->page_title}}">
    <meta property="og:image" content="{{asset('site/img/seo')}}/{{$seo->image}}">
    <meta name="description" content="{{$seo->description}}">
    <meta name="keywords" content="{{$seo->keyword}}">
    <link rel="canonical" href="https://www.eduaid.net/services"/>
    <meta property="og:url" content="https://www.eduaid.net/services">
    <meta property="og:description" content="Skilled & Business Migration to Australia, Canada, New Zealand">
    <meta name="twitter:title" content="Business Migration to Australia, Canada, NZ" />
    
    <meta name="twitter:description" content="Skilled & Business Migration to Australia, Canada, New Zealand">
    <meta name="twitter:image:src" content="https://www.eduaid.net/site/img/seo/default.jpg">
    
    
    
@endsection
@section('content')
<!-- breadcumb-area-start -->
    <div class="breadcumb-area bg-with-black">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcumb">
                        <h1 class="name">Our Services - Skilled & Business Migration</h1>
                        <ul class="links">
                            <li><a href="{{route('site-home')}}">Home</a></li>
                            <li><a href="#">Services</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Services we offer -->
    <!-- explore-service-area-start -->
    <div class="explore-service-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 col-md-10 offset-md-1 col-sm-12 col-12">
                    <div class="section-title">
                        <h6>Services we offer</h6>
                        <h2>Australia Migration</h2>
                        <p>Australia is considered as one of the most migrant friendly countries in the world, with an eclectic combination of cultures and heritages from all around the world.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                @foreach($a_parent_visa_list as $row)
                <div class="col-lg-4 col-sm-6 col-md-6 col-12">
                    <div class="single-service box-mar">
                        <div class="img">
                                @if(file_exists(public_path().'/web/visatype/'.$row->img) && $row->img != null)
                                 <img src="{{asset('web/visatype/')}}/{{$row->img}}" alt="{{$row->name}}" title="{{$row->name}}e">
                                @else
                                 <img src="{{asset('site/img/default.png')}}" alt="img">
                                @endif
                        </div>
                        <div class="content">
                        @if($row->id==2)
                        
                        <a href="{{url('/business-migration-to-australia')}}">
                                <h2 class="title">{{$row->name}}</h2>
                            </a>
                            <p class="text"> 
                                    {{ str_limit(strip_tags($row->details), 75) }}
                            </p>
                            <div class="order-more">
                                <a class="order" href="{{url('/business-migration-to-australia')}}">Learn more about Australia Visas</a>   
                        
                        @else
                            <a href="{{url('/service/details/')}}/{{$row->slug}}">
                                <h2 class="title">{{$row->name}}</h2>
                            </a>
                            <p class="text"> 
                                    {{ str_limit(strip_tags($row->details), 75) }}
                            </p>
                            <div class="order-more">
                                <a class="order" href="{{url('/service/details/')}}/{{$row->slug}}">Learn more about Australia Visas</a>    
                                
                        @endif        
                            </div>
                        </div>
                    </div>
                </div> 
                @endforeach     
            </div>
            <div class="row"  id="candada_services">
                <div class="col-lg-8 offset-lg-2 col-md-10 offset-md-1 col-sm-12 col-12">
                    <div class="section-title">
                        <h2>Canada Migration</h2>
                        <p>Canada is considered as one of the most migrant friendly countries in the world, with an eclectic combination of cultures and heritages from all around the world.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                @foreach($c_parent_visa_list as $c_row)

                <div class="col-lg-4 col-sm-6 col-md-6 col-12">
                    <div class="single-service box-mar">
                        <div class="img">
                                @if(file_exists(public_path().'/web/visatype/'.$c_row->img) && $c_row->img != null)
                                 <img src="{{asset('web/visatype/')}}/{{$c_row->img}}" alt="{{$c_row->name}}" title="{{$c_row->name}}">
                                @else
                                 <img src="{{asset('site/img/default.png')}}" alt="img">
                                @endif
                        </div>
                        <div class="content">
                            
                            @if($c_row->id==94)
                        
                        <a href="{{url('/business-migration-to-canada')}}">
                                <h2 class="title">{{$c_row->name}}</h2>
                            </a>
                            <p class="text"> 
                                    {{ str_limit(strip_tags($c_row->details), 75) }}
                            </p>
                            <div class="order-more">
                                <a class="order" href="{{url('/business-migration-to-canada')}}">Learn more about Canada Visas</a>   
                        
                        @else

                            <a href="{{url('/service/details/')}}/{{$c_row->slug}}">
                                <h2 class="title">{{$c_row->name}}</h2>
                            </a>
                            <p class="text"> 
                                    {{ str_limit(strip_tags($c_row->details), 75) }}
                            </p>
                            <div class="order-more">
                                <a class="order" href="{{url('/service/details/')}}/{{$c_row->slug}}">Learn more about Canada Visas</a>     
                                @endif
                            </div>
                        </div>
                    </div>
                </div> 
                @endforeach     
            </div>
        </div>
    </div>
    <!-- explore-service-area-end -->

@endsection
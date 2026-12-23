@extends('site.layout')
@section('head')
    <title>{{$seo->page_title}}</title>
    <meta property="og:title" content="{{$seo->page_title}}">
    <meta property="og:image" content="{{asset('site/img/seo')}}/{{$seo->image}}">
    <meta name="description" content="{{$seo->description}}">
    <meta name="keywords" content="{{$seo->keyword}}">
    <link rel="canonical" href="https://www.eduaid.net/testimonials"/>
    <meta property="og:description" content="Business Migration to Australia | Business Migration to Canada">
    <meta name="twitter:title" content="{{$seo->page_title}}" />
    <meta name="twitter:description" content="Business Migration to Australia | Business Migration to Canada | Skilled Migration to Australia | Skilled Migration to Canada">
    <meta name="twitter:image:src" content="https://www.eduaid.net/site/img/seo/default.jpg">
    <meta property="og:url" content="https://www.eduaid.net/testimonials">

@endsection
@section('content')
    <!-- breadcumb-area-start -->
    <div class="breadcumb-area bg-with-black">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcumb">
                        <h1 class="name">Testimonials</h1>
                        <ul class="links">
                            <li><a href="#">Home</a></li>
                            <li><a href="https://www.eduaid.net/testimonials">Customer Testimonials</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcumb-area-end -->
<div class="container">
	<div class="row">
		<div class="col-lg-12">
			<div class="all_testimonial">
		         @foreach($testimonials as $testimonial) 
		        <div class="testimonial">
		            <div class="testimonial_quote">
		                <div class="testimonial_image">
		                    <img class="testimonial_image" src="{{asset('site/img/testimonial')}}/{{$testimonial->image}}" alt="{{$testimonial->quoter_name}}" title="business migration">
		                </div>
		               {!!strip_tags($testimonial->quote)!!}
		            </div>
		            <div class="testimonial_attribution ">
		                <h4>{{$testimonial->quoter_name}}</h4>		
		                <p>{{$testimonial->designation}}</p>              
		            </div>
		        </div>
		        @endforeach   
			</div>
		</div>
	</div>
</div>
@endsection
@extends('site.layout')
@section('head')
@foreach($seo as $data)
	<title>{{$data->page_title}}</title>
	<meta property="og:title" content="{{$data->page_title}}">
	<meta property="og:image" content="{{asset('site/img/seo')}}/{{$data->image}}">
	<meta name="description" content="{{$data->description}}">
	<meta name="keywords" content="{{$data->keyword}}">
	<link rel="canonical" href="https://www.eduaid.net/about"/>
	<meta property="og:url" content="https://www.eduaid.net/about">
    <meta property="og:description" content="Business Migration | Skilled Migration | Family Migration">
    <meta name="twitter:title" content="business migration to australia" />
    <meta name="twitter:description" content="Business Migration to Australia | Business Migration to Canada | Skilled Migration to Australia | Skilled Migration to Canada">
    <meta name="twitter:image:src" content="https://www.eduaid.net/site/img/seo/default.jpg">
    <meta name="twitter:image:alt" content="business migration">
    
    
@endforeach

@endsection
@section('content')
	<!-- breadcumb-area-start -->
	<div class="breadcumb-area bg-with-black">
		<div class="container">
			<div class="row">
				<div class="col-12">
					<div class="breadcumb">
						<h1 class="name">About Us</h1>
						<ul class="links">
							<li><a href="{{route('site-home')}}">Home</a></li>
							<li><a href="#">About Us</a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	   

	<!-- breadcumb-area-end -->
	<!-- about-tab-area-start -->
	@foreach($about_us as $row)
	<div class="about-tab-area">
		<div class="container">
			 <div class="row">
				<div class="col-lg-12">
					<div class="about_content text-center">
						 {!!$row->about_us!!}
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-lg-6 col-md-6 col-sm-12 col-12">
					<div class="about-tab-img">
						@if(file_exists(public_path().'/site/img/about/'.$row->tab_img) && $row->tab_img != null)
						 <img src="{{asset('site/img/about')}}/{{$row->tab_img}}" alt="business migration" title="business migration">
						@else
						<img src="{{asset('site/img/about/')}}tab-banner.jpg" alt="business migration" title="business migration">
						@endif
					</div>
				</div>
								<div class="col-lg-6 col-md-6 col-sm-12 col-12">
					<div class="about-tab">
						<nav>
							<div class="nav nav-tabs" id="nav-tab" role="tablist">
								<a class="nav-item nav-link active" id="nav-mission-tab" data-toggle="tab" href="#nav-mission" role="tab" aria-controls="nav-mission" aria-selected="true">Mission</a>
								<a class="nav-item nav-link" id="nav-vision-tab" data-toggle="tab" href="#nav-vision" role="tab" aria-controls="nav-vision" aria-selected="false">Vision</a>
								<a class="nav-item nav-link" id="nav-values-tab" data-toggle="tab" href="#nav-values" role="tab" aria-controls="nav-values" aria-selected="false">Values</a>
							</div>
						</nav>
						<div class="tab-content" id="nav-tabContent">
							<div class="tab-pane fade active show" id="nav-mission" role="tabpanel" aria-labelledby="nav-mission-tab">
								<div class="about-tab-box">
								   {!! $row->tab_1 !!}
								</div>
							</div>
							<div class="tab-pane fade" id="nav-vision" role="tabpanel" aria-labelledby="nav-vision-tab">
								<div class="about-tab-box">
									{!! $row->tab_2 !!}
								</div>
							</div>
							<div class="tab-pane fade" id="nav-values" role="tabpanel" aria-labelledby="nav-values-tab">
								<div class="about-tab-box">
								   {!! $row->tab_3 !!}
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- about-tab-area-end -->
	<!-- about-video-area-start -->
	
	<div class="about-video-area bg-with-black">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 col-12">
					<div class="about-video">
						@if(!empty($row->video_url))
						 <a class="popup-youtube" href="{{$row->video_url}}"><i class="fas fa-play"></i></a> 
						@else
							<a class="popup-youtube" href="https://www.youtube.com/watch?v=kNz82r5nyUw"><i class="fas fa-play"></i></a>
						@endif

						 @if(!empty($row->video_txt))
						   <div class="text video_txt">
							   {!!$row->video_txt!!}
						   </div>
						 @else
						<h2 class="title">Take a Video</h2>
						<p class="text">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since beenLorem Ipsum is simply ithe dummy.</p>
						 @endif
				
					   
					</div>
				</div>
			</div>
		</div>
	</div>

   @endforeach  
	<!-- about-video-area-end -->

	<!-- explore-service-area-start -->
	<div class="explore-service-area">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 col-md-10 offset-md-1 col-sm-12 col-12">
					<div class="section-title">
						<h6>Services we offer</h6>
						<h3>Australia Migration</h3>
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
								 <img src="{{asset('web/visatype/')}}/{{$row->img}}" alt="{{$row->name}}" title="{{$row->name}}">
								@else
								 <img src="{{asset('site/img/default.png')}}" alt="img">
								@endif
						</div>
						<div class="content">

							<a href="{{url('/service/details/')}}/{{$row->slug}}">
								<h2 class="title">{{$row->name}}</h2>
							</a>
							<p class="text"> 
									{{ str_limit(strip_tags($row->details), 75) }}
							</p>
							<div class="order-more">
								<a class="order" href="{{url('/service/details/')}}/{{$row->slug}}">Learn More about Australia Visas</a>                              
							</div>
						</div>
					</div>
				</div> 
				@endforeach     
			</div>
			<div class="row">
				<div class="col-lg-8 offset-lg-2 col-md-10 offset-md-1 col-sm-12 col-12">
					<div class="section-title">
						<h3>Canada Migration</h3>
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

							<a href="{{url('/service/details/')}}/{{$c_row->slug}}">
								<h2 class="title">{{$c_row->name}}</h2>
							</a>
							<p class="text"> 
									{{ str_limit(strip_tags($c_row->details), 75) }}
							</p>
							<div class="order-more">
								<a class="order" href="{{url('/service/details/')}}/{{$c_row->slug}}">Learn More about Canada Visas</a>                              
							</div>
						</div>
					</div>
				</div> 
				@endforeach     
			</div>
		</div>
	</div>

	
	<!-- explore-service-area-end -->
	
	<!-- team-area-start -->
	<div class="team-area" style="display: none;">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 col-md-10 offset-md-1 col-sm-12 col-12">
					<div class="section-title">
						<h6>Our Team</h6>
						<h3>We Are Team Of Professionals</h3>
						<p>There are many variations of passages of Lorem Ipsum available but the majority have suffered alteration in some form by injected humour or randomised words which even slightly believable.</p>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-lg-10 offset-lg-1 col-md-10 offset-md-2 col-sm-12 col-12">
					<div class="all-team">
						@foreach($teams as $team)
						<div class="single-team">
							<div class="img">
								@if(file_exists(public_path().'/site/img/team/'.$team->image) && $team->image != null)
								<img src="{{asset('site/img/team')}}/{{$team->image}}" alt="team" title="eduaid">
								@else
								<img src="{{asset('site/img/team/team-member-icon.png')}}" alt="{{$team->name}}" title="{{$team->name}}">
								@endif
								<div class="content">
									<span class="default"><i class="flaticon-network"></i></span>
									<ul class="social">
										<h5 class="text-white">{{$team->name}}</h5>
										<p class="text-white">{{$team->designation}}</p>
									
									</ul>
									
								</div>
							</div>
						</div>
						@endforeach
						
					</div>
				</div>
			</div>
		</div>
	</div>

  
	<!-- team-area-end -->


	<!-- need-consultant-area-start -->
	<div class="need-consultant-area bg-with-black">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 col-md-12 col-sm-12 col-12">
					<div class="need-consultant">
						<h3 class="title">Need a Consultant?</h3>
						<p class="text"> We are here to help you out.</p>
						<a class="contact" href="{{route('site-contacts')}}">Contact Us</a>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- need-consultant-area-end -->


@endsection

@push('js')
<script>
	$(document).ready(function () {
		if($(window).width() > 767){
			setTimeout(function () {
				set_box();
			},1000);
		}
	});

	function set_box() {
		var max = 0;
		$('.box-mar').each(function(){
			var curr = parseInt($(this).css('height'));
			if(curr > max){
				max = curr;
			}
		});
		$('.box-mar').css('height',max);
	}
</script>

@endpush
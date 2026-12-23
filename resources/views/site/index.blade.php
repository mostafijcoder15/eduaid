@extends('site.layout')
@section('head')

	@foreach($seo as $data)
		<title>{{$data->page_title}}</title>
		<meta property="og:title" content="{{$data->page_title}}">
		<meta property="og:image" content="{{asset('site/img/seo')}}/{{$data->image}}">
		<meta name="description" content="{{$data->description}}">
		<meta property="og:url" content="https://www.eduaid.net/">
        <meta property="og:description" content="{{$data->page_title}}">
		<meta name="keywords" content="{{$data->keyword}}">  
        <link rel="canonical" href="https://www.eduaid.net"/>    
        <meta name="twitter:title" content="{{$data->page_title}}" />
        
        <meta name="twitter:description" content="{{$data->page_title}}">
        <meta name="twitter:image" content="https://www.eduaid.net/site/img/seo/default.jpg">
        <meta name="twitter:image:alt" content="{{$data->page_title}}">
        <meta name="twitter:domain" content="https://www.eduaid.net">
        
        
	@endforeach
@endsection
@push('css')
<style>
	.link,.close{
		cursor: pointer;
	}
	.page-wrapper {
 max-width: 1600px;
 margin:  0 auto;
}

/*Video slider*/
#slider {
 width: 100%;
 margin: 0;
 border: 0;
 .slide {
   width: 100%;
   display: none;
   position: relative;
   &:first-child {
     display: block;
   }
   img {
     width: 100%;
   }
 }
}

/*Service area*/
.service-area{
    padding: 30px 8px 2px;
    margin-bottom: 4px;
}
.service-area .read_more{
    color: #eb2227;
}
.service-area .read_more{
    text-decoration: underline;
}
.service-area .read_more:hover{
    text-decoration: none;
}
.service-area .card{
    border: none;
}
.service-area .card-body{
    border-top: 4px solid #ed1c24;
}
.service-area-header h6{
    color: #eb2227;
    font-style: italic;
    font-weight: 400;
    margin-top: 23px;
    margin-bottom: 18px;
    font-size: 16px;
}
.single-contact-details{
	min-height: 360px;
	position: relative;
	padding: 30px 5px 25px;
}
.single-contact-details .link{
	position: absolute;
    bottom: 5%;
    left: 30%;
}
.service_img{
	width: 100%;
    float: left;
    height: 155px;
    object-fit: cover;
}

@media only screen and (max-width: 600px) {
  .slider-area {
    height: auto;
  }
}
</style>
<!-- <script type="text/javascript">
var win_location=window.location.href;
console.log(window.location.href);
if (win_location=='https://www.eduaid.net/' && screen.width <= 768) {
	if(screen.width <= 768){
		document.location = "/mobile";
	}
	else{
		document.location = "/";
	}

}

</script> -->
<script type="text/javascript">
// if (window.location.href=='https://www.eduaid.net/' && screen.width <= 768) {
// document.location = "/mobile";
// }
</script>
@endpush

@section('content')
<!-- slider-area-staort -->
<div class="slider-area">

	<div class="home-carousel owl-carousel">
		@foreach($web_sliders as $key=> $slider)
			@if($slider->type == "image")
			<div class="item">
			    <a href="{{@$slider->url}}" target="_blank">
				<img src="{{asset('site/img/slider')}}/{{$slider->src}}" alt="@if($key==0) eduaid Immigration Services @endif @if($key==1) Kazi AHS Ahsan @endif @if($key==2) business migration to australia @endif @if($key==3) business migration to canada @endif @if($key==4) business migration to New zealand @endif @if($key==5) skilled migration to australia @endif @if($key==6) skilled migration to canada @endif @if($key==7) eduaid newsletter @endif" title="@if($key==0) eduaid Immigration Services @endif @if($key==1) Kazi AHS Ahsan @endif @if($key==2) Business Migration @endif @if($key==3) Skilled Migration @endif @if($key==4) business migration to New zealand @endif @if($key==5) skilled migration to australia @endif @if($key==6) skilled migration to canada @endif @if($key==7) eduaid newsletter @endif"> </a>
				<div class="container">
					@if(!empty($slider->title || $slider->description))
					<div class="pss-box">
						{{--<h1 class="title-m ">{{$slider->title}}</h1>--}}
						<h2 class="title-b d-md-block">{{$slider->title}}</h2>
						<p class="text d-md-block">{!! strip_tags($slider->description) !!} </p>
						{{--<a class="more" href="#">Read More <span><i class="fas fa-angle-right"></i></span></a>--}}
					</div>
					@endif
				</div>
			</div>
			@else
			<div class="slide">
		         <div class="video-wrap">
		           <iframe width="1260" height="400" src="https://www.youtube.com/embed/{{$slider->src}}?autoplay=1" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe> 
		       </div>
		   </div>
		   @endif
		@endforeach
	</div>

	<div class="to-down">
		<a class="smoothscroll" href="#_top_agency"><img src="{{asset('site/img/home1/to-down.png')}}" alt="to-down" title="to Down"></a>
	</div>
	
</div>
	<!-- slider-area-end -->
	<!-- top-agency-area-start -->
	
	<!-- top-agency-area-end -->
<!-- Pricing -->

{{--
 <div class="pricing-area migration">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 col-md-10 offset-md-1 col-sm-12 col-12">
					<div class="section-title">
						<h6>Packages</h6>
						<h2>Our Pricing Plan for Skilled Migration</h2>
						<p>The entire Visa application procedure can be a tedious task, as it consists of a lot of paperwork, formalities, and assessment. All these tasks are difficult to accomplish by oneself. eduaid has introduced new plans for your visa application to help take this burden off your shoulders!</p>
						<p>With our global reputation, dedicated service, and clear terms and conditions, you can leave all your visa headaches to us, and give your full attention to the other tasks you have at hand.</p>
						<p>Have a look below at the different payment plans for skilled migration visa applications:</p>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-lg-6 offset-lg-0 col-md-6 offset-md-0 col-sm-8 offset-sm-2 col-12 col-xs-12 offset-xs-0">
					<div class="single-pricing">
						<div class="top">
							<h2 class="name">Basic</h2>
						</div>
						<div class="price">
							<h2 class="tag">Free</h2>
						</div>
						<div class="bottom">
							<ul class="feature">
								<li> AQF equivalence qualification assessment</li>
								<li> Resume assessment</li>
								<li> Points test</li>
								<li> Eligibility assessment based on given information</li>
							</ul>
							<div class="buy">
								<a class="button" href="{{url('/web-package/1')}}">Start Now</a>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-6 offset-lg-0 col-md-6 offset-md-0 col-sm-8 offset-sm-2 col-12 col-xs-12 offset-xs-0">
					<div class="single-pricing active">
						<div class="top">
							
							<h2 class="name">Standard</h2>
						</div>
						<div class="price">
							<h2 class="tag"><small>AUD</small><span>99</span></h2>
						</div>
						<div class="bottom">
							<ul class="feature">
								<li>All Basic plus</li>
								<li>Advice on all possible visa pathways</li>
								<li>An indicative processing time</li>
								<li> 4-email communications with Immigration Lawyer</li>
								<li>An Advice letter</li>
							</ul>
							<div class="buy">
								<a class="button" href="{{ url('/web-package/2') }}">Buy this Plan</a>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-6 offset-lg-0 col-md-6 offset-md-0 col-sm-8 offset-sm-2 col-12 col-xs-12 offset-xs-0">
					<div class="single-pricing">
						<div class="top">
							<h2 class="name">Premium</h2>
						</div>
						<div class="price">
							<h2 class="tag"><small>AUD</small><span>199</span></h2>
						</div>
						<div class="bottom">
							<ul class="feature">
								<li>All Standard plus</li>
								<li>1-on-1 consultation with Immigration Lawyer*</li>
								<li>Unlimited email communications*</li>
								<li>Advice on any upcoming changes on visa policy*</li>
								<li>Advice on any change on individual circumstance*</li>
							</ul>
							<div class="buy">
								<a class="button" href="{{ url('/web-package/3') }}">Buy this Plan</a>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-6 offset-lg-0 col-md-6 offset-md-0 col-sm-8 offset-sm-2 col-12 col-xs-12 offset-xs-0">
					<div class="single-pricing">
						<div class="top">
							<h2 class="name">Platinum</h2>
						</div>
						<div class="price">
							<h2 class="tag"><small>AUD</small><span>399+</span></h2>
						</div>
						<div class="bottom">
							<ul class="feature">
								<li>All Premium plus</li>
								<li>Handling all paper works</li>
								<li>Skills assessment, State nomination, Visa lodgement</li>
								<li>Unlimited access for consultation*</li>
							</ul>
							<div class="buy">
								<a class="button" href="{{ url('/web-package/4') }}">Buy this Plan</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

--}}


   
<!-- /Pricing -->
	<!-- testimonial-area-start -->
	<div class="testimonial-area bg-with-black" style="display: none;">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 col-md-10 offset-md-1 col-sm-12 col-12">
					<div class="section-title">
						<!-- <h6>With Respect To Each Client</h6> -->
						<h6>TESTIMONIALS</h6>
					</div>
				</div>
			</div>
			<div class="testimonial-carousel owl-carousel">
				
				@foreach($testimonials as $testimonial) 
				<div class="testimonial-box">
					<div class="content">
					
						<p class="text">
						   {{ str_limit(strip_tags($testimonial->quote), 200) }}
							@if (strlen(strip_tags($testimonial->quote)) > 200)

							<!--  <a class="more" href="#">Read More <span><i class="fas fa-angle-right"></i></span></a> -->
							@endif
						</p>
					</div>
					<div class="author">
						<div class="img">
							<img src="{{asset('site/img/testimonial')}}/{{$testimonial->image}}" alt="{{$testimonial->quoter_name}}" title="{{$testimonial->quoter_name}}">
						</div>
						<div class="details">
							<h4 class="name"> {{$testimonial->quoter_name}} </h4>
							<p class="desg"> {{$testimonial->designation}}</p>
						</div>
					</div>
				</div>
				@endforeach
				
			</div>
			<div class="row">
				 <div class="col-md-12 text-center">
					<a class="btn btn-style-4 btn-lg margin_auto" href="{{route('site-testimonials')}}" style="display: grid; width: 220px; color: #fff;">View All</a>
				   
				 </div>
			</div>
		</div>

	</div>
	<!-- testimonial-area-end -->
	<div class="clearfix"></div>
	<!-- welcome-area-start -->
	


	<!-- FIND UNIVERSITY-start -->
	{{--<div class="how-to-area" id="find_university_section">
		<div class="how-to-banner"></div>
		<div class="container">
			<div class="row">
				<div class="col-lg-6 offset-lg-6 col-md-8 offset-md-4 col-sm-12 col-12">
					<div class="how-to-content">
						<div class="section-title">
							<h6>Explore The Opportunities</h6>
							<h2>FIND UNIVERSITY</h2>
						</div>
										   
					   <div class="col-lg-12 col-sm-12 col-12">
						   {!!Form::open(array('route'=>'site-find-university','method'=>'POST'))!!}
								<div class="cf-box">
									<label for="find_uni">Country of Origin</label>
									<select name="find_university_country" id="find_uni">
										<option value="">-- Select Origin Country --</option>
										@foreach($countries as $country)
										 <option value="{{ $country->id}}">{{ $country->name}}</option>
										@endforeach
									</select>
								</div>
								
								<div class="cf-box">
									<label for="preferred_country">Preferred Country</label>
									<select name="country" id="preferred_country">
										<option value="" selected="">-- Select Preferred Country --</option> @foreach($web_countries as $country)
										 <option value="{{ $country->id}}" @if($country->id ==16){{'selected'}}@endif>{{ $country->name}}</option>
										@endforeach                                            
									</select>
								</div>
							   
								<div class="cf-box">
									<label for="program_type">Program Type</label>
									<select name="program_type" id="program_type">
										<option value="" selected="">-- Select Program Type --</option>@foreach($program_types as $program_type)
											<option value="{{$program_type->id}}">{{$program_type->name}}</option>
										@endforeach                                                               
									</select>
								</div>
								
								<div class="cf-box">
									<label for="course_group">Course Group</label>
									<select name="course_group" id="course_group"> 
										<option value="" selected="">-- Select Course Group --</option>@foreach($course_groups as $course_group)
											<option value="{{$course_group->id}}">{{$course_group->name}}</option>
										@endforeach                                              
									</select>
								</div>
								<
								<div class="cf-box">
									<button type="submit" id="submit" class="cont-submit btn-contact" name="submit">SUBMIT</button>
								</div>
							{!!Form::close()!!}
						</div>
					   
					</div>
				</div>
			</div>
		</div>
	</div>--}}
	<!-- /FIND UNIVERSITY-end -->
	<!-- Pricing -->


	<!--  Student  -->
{{--

 <div class="pricing-area student">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 col-md-10 offset-md-1 col-sm-12 col-12">
					<div class="section-title">
						<h6>Packages</h6>
						<h2>Our Pricing Plan for Students</h2>
						<p>These pricing plans have been done intelligently to suit your need and it is cost-effective, hassle free and save your precious time.</p>
						<h2 style="font-size: 25px; margin-top: 20px"> Offshore Students (Not currently in Australia) </h2>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-lg-6 offset-lg-0 col-md-6 offset-md-0 col-sm-8 offset-sm-2 col-12 col-xs-12 offset-xs-0">
					<div class="single-pricing">
						<div class="top">
							<h2 class="name">Basic</h2>
						</div>
						<div class="price">
							<h2 class="tag">Free</h2>
						</div>
						<div class="bottom">
							<ul class="feature">
								<li>Initial Eligibility Assessment</li>
								<li>Advice on necessary guidelines</li>
							</ul>
							<div class="buy">
								<a class="button" href="{{url('/web-package/5')}}">Start Now</a>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-6 offset-lg-0 col-md-6 offset-md-0 col-sm-8 offset-sm-2 col-12 col-xs-12 offset-xs-0">
					<div class="single-pricing active">
						<div class="top">
							
							<h2 class="name">Standard</h2>
						</div>
						<div class="price">
							<h2 class="tag"><small>AUD</small><span>79</span></h2>
						</div>
						<div class="bottom">
							<ul class="feature">
								<li>1-on-1 Consultation</li>
								<li>Obtaining Letter of Offer*</li>
								<li>Obtaining COE*</li>
								<li>Processing Visa application</li>
							</ul>
							<div class="buy">
								<a class="button" href="{{ url('/web-package/6') }}">Buy this Plan</a>
							</div>
						</div>
					</div>
				</div>
				
				<div class="col-lg-12 col-md-12 col-sm-12 offset-sm-0 col-12 col-xs-12 offset-xs-0">
					<div class="section-title">
						<h2 style="font-size: 25px;"> Onshore Students (Currently in Australia) </h2>
					</div>
				</div>
				<div class="col-lg-6 offset-lg-0 col-md-6 offset-md-0 col-sm-8 offset-sm-2 col-12 col-xs-12 offset-xs-0">
					<div class="single-pricing">
						<div class="top">
							<h2 class="name">Basic</h2>
						</div>
						<div class="price">
							<h2 class="tag">Free</h2>
						</div>
						<div class="bottom">
							<ul class="feature">
								<li>Initial Eligibility Assessment</li>
								<li>Advice on necessary guidelines</li>
								<li>Change Program*</li>
								<li>Change Provider*</li>
								<li>Enrolment to Professional Year*</li>
							</ul>
							<div class="buy">
								<a class="button" href="{{url('/web-package/7')}}">Start Now</a>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-6 offset-lg-0 col-md-6 offset-md-0 col-sm-8 offset-sm-2 col-12 col-xs-12 offset-xs-0">
					<div class="single-pricing">
						<div class="top">
							<h2 class="name">Standard</h2>
						</div>
						<div class="price">
							<h2 class="tag"><small>AUD</small><span>99+</span></h2>
						</div>
						<div class="bottom">
							<ul class="feature">
								<li>1-on-1 Consultation with Immigration Consultant</li>
								<li>Visa Application to Partner/Family members to join Student</li>
								<li>Processing Visa application</li>
								<li>Renewal of Student Visa</li>
								<li>Application to Temp Graduate Visa (sub 485)</li>
								<li>Overall advice on all relevant visa matters</li>
							</ul>
							<div class="buy">
								<a class="button" href="{{ url('/web-package/8') }}">Buy this Plan</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	
   --}}
<!-- /Pricing -->
	
	
	<!-- service-area-end -->
	<div class="service-area">
		<div class="container">
		   <div class="row">
			   	<div class="col-12 text-center">
					<h1 style='font-size:30px'>Business Migration to Australia, Canada & New Zealand</h1>
					<p  style="margin-bottom: 25px;">
						Select the visa service that best describes your query.<br/>
						Not sure where to start? Contact us now.
					</p>
				</div>
		   </div>
		   <div class="row centered_items">
				@foreach($a_parent_visa_list as $row)
			    <div class="col-lg-4 col-sm-12 col-md-4 col-12 d_inline_block">
                    <div class="single-service">
                        <div class="img">
                                @if(file_exists(public_path().'/web/visatype/'.$row->img) && $row->img != null)
                                 <img src="{{asset('web/visatype/')}}/{{$row->img}}" alt="{{$row->name}}" title="{{$row->name}}">
                                @else
                                 <img src="{{asset('site/img/default.png')}}" alt="img" title="{{$row->name}}">
                                @endif
                        </div>
                        <div class="home-content">
                            @if($row->id==2)
                             <a href="{{url('/business-migration-to-australia')}}">
                                <h2 class="title-home-service">{{$row->name}}</h2>
                            </a>
                            
                            @elseif($row->id==94)
                             <a href="{{url('/business-migration-to-canada')}}">
                                <h2 class="title-home-service">{{$row->name}}</h2>
                            </a>
                            
                               @else
                            
                            <a href="{{url('/service/details/')}}/{{$row->slug}}">
                                <h2 class="title-home-service">{{$row->name}}</h2>
                            </a>
                            @endif
                            <p class="text" style="min-height: 70px;"> 
                                {{ str_limit(strip_tags($row->details), 75) }}
                            </p>
                            <div class="learn-more">
                            	
                        		@if($row->country_id==16)
                        		    @if($row->id==2)
                        		    <a href="{{url('/business-migration-to-australia')}}" title="Migration to Australia" class="au_btn">Australia </a>
                        		    @else
                        			<a href="{{url('/service/details/')}}/{{$row->slug}}" title="Migration to Australia" class="au_btn">Australia</a>
                        			@endif
                        		@elseif($row->country_id==2)
                        		    @if($row->id==94)   
                        		    <a href="{{url('/business-migration-to-canada')}}" title="Migration to Australia" class="can_btn">Canada </a>
                        		    @else
                        			<a href="{{url('/service/details/')}}/{{$row->slug}}" title="Migration to Canada" class="can_btn">Canada</a>
                        			@endif
                        		@else
                        			<a href="{{url('/service/details/')}}/{{$row->slug}}" title="Migration to New Zealand" class="newz_btn">New Zealand</a>
                        		@endif
                            	
                                <a class="learn" href="@if($row->id==2) {{url('/business-migration-to-australia')}} @elseif($row->id==94) {{url('/business-migration-to-canada')}} @else {{url('/service/details/')}}/{{$row->slug}}" title="{{$row->name}} @endif">More Visas <i class="fa fa-arrow-right ml-2"></i></a>                              
                            </div>
                        </div>
                    </div>
                </div> 
			    @endforeach
			    
			</div>
   		</div>
   	</div>
   <!-- service-area-start -->


	{{-- @if(count($c_parent_visa_list)>0)
	<div class="service-area-header">
		<div class="container-fluid">
		   <div class="row">
			   	<div class="col-12 text-center">
					<h1>Our Services to Canada</h1>
				</div>
		   </div>
   		</div>
   	</div>

	<div class="service-area">
		<div class="container-fluid">
			<div class="row centered_items">
				@foreach($c_parent_visa_list as $c_row)
				 <div class="col-lg-3 col-sm-6 col-md-3 col-12 d_inline_block">
                    <div class="single-service">
                        <div class="img">
                                @if(file_exists(public_path().'/web/visatype/'.$c_row->img) && $c_row->img != null)
                                 <img src="{{asset('web/visatype/')}}/{{$c_row->img}}" alt="{{$c_row->name}}">
                                @else
                                 <img src="{{asset('site/img/default.png')}}" alt="img">
                                @endif
                        </div>
                        <div class="home-content">
                            <a href="{{url('/service/details/')}}/{{$c_row->slug}}">
                                <h2 class="title-home-service">{{$c_row->name}}</h2>
                            </a>
                            <p class="text" style="min-height: 70px;"> 
                                {{ str_limit(strip_tags($c_row->details), 75) }}
                            </p>
                            <div class="learn-more">
                                <a class="learn" href="{{url('/service/details/')}}/{{$c_row->slug}}" title="{{$c_row->name}}">Learn More <i class="fa fa-arrow-right ml-2"></i></a>                              
                            </div>
                        </div>
                    </div>
                </div> 
			    @endforeach
			</div>
		</div>
	</div>

	@endif --}}
	<div id="online_assesment" class="mb-5"></div>
	<div class="welcome-area" style="margin-top:-30px;">
		<div class="welcome-banner d-none d-lg-block"></div>
		<div class="container">
			<div class="row">
				<div class="col-lg-9 offset-lg-1 col-md-10 offset-md-1 col-sm-12 col-12">
					<div class="section-title pt-5">
						<h2>SKILLED MIGRATION - ONLINE ASSESSMENT</h2>
						
					</div> 
				</div>
			</div>
			<div class="row">
				<div class="col-lg-6 col-md-12 col-sm-12 col-12">
					<div class="sc-contact-form">
						<div class="container">
							<div class="row">
								<div class="col-12">
									<div class="about-tab">
									<nav>
										<div class="nav nav-tabs" id="nav-tab" role="tablist">
											<a class="nav-item nav-link active" id="nav-mission-tab" data-toggle="tab" href="#nav-mission" role="tab" aria-controls="nav-mission" aria-selected="true"><b>AUSTRALIA</b></a>
											<a class="nav-item nav-link" id="nav-vision-tab" data-toggle="tab" href="#nav-vision" role="tab" aria-controls="nav-vision" aria-selected="false"><b>CANADA</b></a>
									
										</div>
									</nav>
									<div class="tab-content" id="nav-tabContent">
										<div class="tab-pane fade active show" id="nav-mission" role="tabpanel" aria-labelledby="nav-mission-tab">
											<div class="about-tab-box">
												<div class="cf-msg"></div>
												<form id="myform" action="{{url('/aus_online_assessment')}}" method="POST" class="form-horizontal" enctype="multipart/form-data">
													<input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
													<input type="hidden" name="service_id" value="3">
													<input type="hidden"  id="lead_url" name="lead_url" value="{{ url()->current()}}">
													<div class="row">
													{{--	<div class="col-lg-12 col-sm-12 col-12">
															<div class="cf-box">
																<label for="CntryCityzen" class="text-dark">Your Country of Citizenship *</label>
																<select name="aus_country" required id="CntryCityzen">
																	<option value="">------Select Citizenship------</option>
																	@foreach($countries as $country)
																	 <option value="{{ $country->id}}">{{ $country->name}}</option>
																	@endforeach
																</select>
															</div>
														</div> --}}
														<div class="col-lg-12 col-sm-12 col-12">
															<div class="cf-box">
																<input placeholder="Your Name*" id="aus_name" name="aus_name" required type="text">
															</div>
														</div>
														<div class="col-lg-12 col-sm-12 col-12">
															<div class="cf-box">
																<input placeholder="E-mail Address*" id="aus_email" name="aus_email" required type="text">
															</div>
														</div>
														<div class="col-lg-12 col-sm-12 col-12">
															<div class="cf-box">
																<input placeholder="Contact Number*" id="aus_mob" name="aus_mob" required type="text">
															</div>
														</div>

												{{--		<div class="col-lg-12 col-sm-12 col-12">
															<div class="cf-box dob">
																<p class="text text-left">Date of Birth
																</p>
																<select class="custom-boxme col-xs-3 col-sm-3" id="aus_day" name="aus_day">
																	<option value="0">
																		DD
																	</option>
																	@for($i=1;$i<=31;$i++)
																		<option value="{{$i}}">
																			{{$i}}
																		</option>
																	@endfor
																</select>
																<select class="custom-boxme col-xs-3 col-sm-3" id="aus_month" name="aus_month">
																	<option value="0">
																		MM
																	</option>
																	<option value="1">
																		JAN
																	</option>
																	<option value="2">
																		FEB
																	</option>
																	<option value="3">
																		MAR
																	</option>
																	<option value="4">
																		APR
																	</option>
																	<option value="5">
																		MAY
																	</option>
																	<option value="6">
																		JUN
																	</option>
																	<option value="7">
																		JUL
																	</option>
																	<option value="8">
																		AUG
																	</option>
																	<option value="9">
																		SEP
																	</option>
																	<option value="10">
																		OCT
																	</option>
																	<option value="11">
																		NOV
																	</option>
																	<option value="12">
																		DEC
																	</option>
																</select>
														
															</div>
														</div> --}}

														<!-- age range-->
														 <div class="col-lg-12 col-sm-12 col-12">
															<div class="cf-box">
																<select name="aus_age_range" class="" id="age_range" required='required'>
																	<option value="" disabled selected> --  Select Age Range --</option> 
										                            <option value="18-24">18-24</option>
										                            <option value="25-32">25-32</option>
										                            <option value="33-36">33-36</option>
										                            <option value="37-39">37-39</option>
										                            <option value="40-44">40-44</option> 
																</select>
															</div>
															<input type="hidden" name="age_range_value" id="age_range_value" value=""/>
														</div> 
														<!-- Your Current Occupation-->
														 <div class="col-lg-12 col-sm-12 col-12">
															<div class="cf-box">
																<select name="aus_occupation"  id="aus_occupation" class="" required>
																	<option value="0"> --  Your Current Occupation --</option>
																	@foreach($occupations as $occupation)
																		<option value="{{$occupation->id}}">{{$occupation->title}}</option>
																	@endforeach
																</select>
															</div>
															
															<input type="hidden" name="occupation_value" id="occupation_value" value=""/>
														</div>
														<!-- Attach file-->
														<div class="col-lg-12 col-sm-12 col-12">
														   
															<div class="row">
																<div class="col-lg-7 col-md-7 col-sm-7 col-xs-7">
																   <p style="font-size: 14px;line-height: 35px;">Attach Resume (optional but recommended)</p> 
																</div>

																<div class="col-lg-5 col-md-5 col-sm-5 col-xs-5">
																	 <div class="cf-box">
																		<input type="file" name="aus_file" style="width: 100%;">
																	</div>

																</div>
															</div>
														</div>
														
														<!-- English Language Proficiency-->
														<div class="col-lg-12 col-sm-12 col-12">
															<div class="cf-box">
																<select name="aus_eng_lan">
																	<option value="N/A">N/A</option>
														              <option value="4.5">4.5</option>
														              <option value="5">5</option>
														              <option value="5.5">5.5</option>
														              <option value="6">6</option>
														              <option value="6.5">6.5</option>
														              <option value="7">7</option>
														              <option value="7.5">7.5</option>
														              <option value="8">8</option>
														              <option value="8.5">8.5</option>
														              <option value="9">9</option> 
																</select>
															</div>
														</div>
														<!-- Skilled Employment in Nominated Occupation-->
														<div class="col-lg-12 col-sm-12 col-12">
															<div class="cf-box">
																<select name="aus_skill">
																	<option value="0">Skilled Employment in Nominated Occupation</option>

																	<option value="0"> Less Than 3 Years</option>
																	<option value="5">At Least 3 Years</option>
																	<option value="10">At Least 5 Years</option>
																	<option value="15">8 Years or More</option>

																</select>
															</div>
														</div>
														<!-- Your Highest Academic Qualification Achieved-->
														<div class="col-lg-12 col-sm-12 col-12">
															<div class="cf-box">
																<select name="aus_qualification">
																	<option value="0">Your Highest Academic Qualification Achieved</option>
																	<option value="10">Diploma or Trade </option>
																	<option value="15">At least a Bachelor degree</option>
																	<option value="20">Doctorate</option>
																	
																</select>
															</div>
														</div>
														<!--Have you ever been to Australia?-->

														<div class="col-lg-12 col-sm-12 col-12">
															<div class="cf-box">
																<p class="text text-left">Have you ever been to Australia?</p>
																<select class="sel-aus-cls" id="AustYes">
																	<option value="0">
																		No
																	</option>
																	<option value="1">
																		Yes
																	</option>
																</select>
															</div>
														</div>

														<div id="showAust_div" style="display: none;">
															<div class="col-lg-12 col-sm-12 col-12">
																<div class="cf-box aus-cls">
																	<p class="text text-left">Australian Skilled Employment in Nominated Occupation
																	</p>
																	<select class="" id="aus_aus_skill" name="aus_aus_skill">
																		<option value="0">No</option>
																		<option value="5">One Year in Australia</option>
																		<option value="10">Three Years in Australia</option>
																		<option value="15">Five Years in Australia</option>
																		<option value="20">Eight Years in Australia</option>
																	</select>
																</div>
															</div>

															<div class="col-lg-12 col-sm-12 col-12">
																<div class="cf-box aus-cls">
																	<p class="text text-left">Australian Study Requirement
																	</p>
																	<select class="" id="aus_study" name="aus_study">
																		<option value="0">No</option>
																		<option value="5">Minimum two years full-time</option>
																	</select>
																</div>
															</div>

															<div class="col-lg-12 col-sm-12 col-12">
																<div class="cf-box aus-cls">
																	<p class="text text-left">Study in a Regional Area
																	</p>
																	<select class="" id="aus_area" name="aus_area">
																		<option value="0">No</option>
																		<option value="5">Must meet the Australian Study Requirement while studying in a regional area</option>
																	</select>
																</div>
															</div>

															<div class="col-lg-12 col-sm-12 col-12">
																<div class="cf-box aus-cls">
																	<p class="text text-left"> Professional Year
																	</p>
																	<select id="aus_prof_year" name="aus_prof_year">
																		<option value="0">No</option>
																		<option value="5">Completion of a recognized Professional year</option>
																	</select>
																</div>
															</div> 
														</div>

														<div class="col-lg-12 col-sm-12 col-12">
															<div class="cf-box aus-cls">
															@php

																	$n1 = rand(1,9);
																	$n2 = rand(1,9);
																	
																@endphp
																<p class="text text-left font-weight-bold"><span class="text-danger"> </span>  ({{ $n1 }} + {{ $n2 }} ) = ?
																</p>

																<input type="hidden" class="n1" name="n1" value="{{ $n1 }}">
																<input type="hidden" class="n2" name="n2" value="{{ $n2 }}">
																<input type="text" class="hidden_number random_number1" name="random_number" autocomplete="off" id="answer1" required>
																{{-- <p class="text text-left"> Professional Year
																</p> --}}
																{{-- {!! NoCaptcha::display() !!} --}}
																<!--<input type="hidden" class="hiddenRecaptcha1 required" name="hiddenRecaptcha1" id="hiddenRecaptcha1">-->
																@if ($errors->has('g-recaptcha-response'))
													                <span class="help-block">
													                    <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
													                </span>
													            @endif 
															</div>
														</div>



														<div class="col-lg-12 col-sm-12 col-12">
															<div class="cf-box">
																<button type="submit" id="submit-btn" class="cont-submit btn-contact">SUBMIT</button>
															</div>
														</div>
													</div>
												</form>
											</div>
										</div>
										{{-- Canada --}}
										<div class="tab-pane fade" id="nav-vision" role="tabpanel" aria-labelledby="nav-vision-tab">
											<div class="about-tab-box">
												<div class="cf-msg"></div>
												<form id="myform2" action="{{url('/aus_online_assessment')}}" method="POST" class="form-horizontal" enctype="multipart/form-data">
													 <input type="hidden" name="service_id" value="10">
													<input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
													<input type="hidden"  name="lead_url" value="{{ url()->current()}}">
													<div class="row">
													{{--	<div class="col-lg-12 col-sm-12 col-12">
															<div class="cf-box">
																<label for="CntryCityzen" class="text-dark">Your Country of Citizenship *</label>
															   <select name="aus_country" required id="CntryCityzen">
																	<option value="">------Your Country of Citizenship------</option>
																	@foreach($countries as $country)
																	 <option value="{{ $country->id}}">{{ $country->name}}</option>
																	@endforeach
																</select>
															</div>
														</div> --}}
														<div class="col-lg-12 col-sm-12 col-12">
															<div class="cf-box">
																<input placeholder="Your Name*" id="can_name" name="aus_name" required type="text">
															</div>
														</div>
														<div class="col-lg-12 col-sm-12 col-12">
															<div class="cf-box">
																<input placeholder="E-mail Address*" id="can_email" name="aus_email" required type="text">
															</div>
														</div>
														<div class="col-lg-12 col-sm-12 col-12">
															<div class="cf-box">
																<input placeholder="Contact Number*" id="can_mob" name="aus_mob" required type="text">
															</div>
														</div>
														
														{{--

														<div class="col-lg-12 col-sm-12 col-12">
															<div class="cf-box dob">
																<p class="text text-left">Date of Birth
																</p>
																<select class="custom-boxme col-xs-3 col-sm-3" id="can_day" name="aus_day">
																	<option value="0">
																		DD
																	</option>
																	@for($i=1;$i<=31;$i++)
																		<option value="{{$i}}">
																			{{$i}}
																		</option>
																	@endfor
																</select>
																<select class="custom-boxme col-xs-3 col-sm-3" id="can_month" name="aus_month">
																	<option value="0">
																		MM
																	</option>
																	<option value="1">
																		JAN
																	</option>
																	<option value="2">
																		FEB
																	</option>
																	<option value="3">
																		MAR
																	</option>
																	<option value="4">
																		APR
																	</option>
																	<option value="5">
																		MAY
																	</option>
																	<option value="6">
																		JUN
																	</option>
																	<option value="7">
																		JUL
																	</option>
																	<option value="8">
																		AUG
																	</option>
																	<option value="9">
																		SEP
																	</option>
																	<option value="10">
																		OCT
																	</option>
																	<option value="11">
																		NOV
																	</option>
																	<option value="12">
																		DEC
																	</option>
																</select>
														
															</div>
														</div> --}}

														<!-- age range-->
														 <div class="col-lg-12 col-sm-12 col-12">
															<div class="cf-box">
																<select name="can_age_range" class="" id="can_age_range" required>
																	<option value="" disabled selected> --  Select Age Range --</option> 
																  <option value="0-17">0-17</option>
									                              <option value="18-24">18-24</option>
									                              <option value="25-32">25-32</option>
									                              <option value="33-36">33-36</option> 
									                              <option value="37-39">37-39</option> 
									                              <option value="40-44">40-44</option> 
									                              <option value="45-55">45-55</option> 
									                              <option value="55+">55+</option> 
																	
																</select>
															</div>
															<input type="hidden" name="can_age_range_value" id="age_range_value" value=""/>
														</div> 
														<!-- Your Current Occupation-->
														 <div class="col-lg-12 col-sm-12 col-12">
															<div class="cf-box">
																<select name="aus_occupation"  id="can_aus_occupation" class="" required>
																	<option value="0"> --  Your Current Occupation --</option>
																	@foreach($occupations as $occupation)
																		<option value="{{$occupation->id}}">{{$occupation->title}}</option>
																	@endforeach
																</select>
															</div>
															
															<input type="hidden" name="occupation_value" id="can_occupation_value" value=""/>
														</div>
														<!-- Attach file-->
														<div class="col-lg-12 col-sm-12 col-12">
														   
															<div class="row">
																<div class="col-lg-7 col-md-7 col-sm-7 col-xs-7">
																   <p style="font-size: 14px;line-height: 35px;">Attach Resume (optional but recommended)</p> 
																</div>

																<div class="col-lg-5 col-md-5 col-sm-5 col-xs-5">
																	 <div class="cf-box">
																		<input type="file" name="aus_file" style="width: 100%;">
																	</div>

																</div>
															</div>
														</div>
														
														<!-- English Language Proficiency-->
														<div class="col-lg-12 col-sm-12 col-12">
															<div class="cf-box">
																<select name="can_eng_lan">  
																	<option value="N/A">N/A</option>
										                              <option value="4.5">4.5</option>
										                              <option value="5">5</option>
										                              <option value="5.5">5.5</option>
										                              <option value="6">6</option>
										                              <option value="6.5">6.5</option>
										                              <option value="7">7</option>
										                              <option value="7.5">7.5</option>
										                              <option value="8">8</option>
										                              <option value="8.5">8.5</option>
										                              <option value="9">9</option> 
																</select>
															</div>
														</div>
														<!-- Skilled Employment in Nominated Occupation-->
														<div class="col-lg-12 col-sm-12 col-12">
															<div class="cf-box">
																<select name="can_skill">
																	<option value="0">Work Experience</option>
                                                                    <option value="9">1 Year</option>    
																	<option value="11">2-3 Years </option> 
																	<option value="13">4-5 Years </option>							   
																	<option value="15">6+ Years </option>							   

																</select>
															</div>
														</div>
														<!-- Your Highest Academic Qualification Achieved-->
														<div class="col-lg-12 col-sm-12 col-12">
															<div class="cf-box">
																<select name="can_qualification">

																	<option value="0">Education</option>
																	<option value="25">Doctoral Level University Degree (PHD)</option>
																	<option value="23">Master's Level</option>
																	
																	<option value="22">Two or more postsecondary degrees (PGD) - at least one for a program of at least 3 years</option>
																	<option value="21">Bachelors</option>
																	<option value="19">Post-secondary degree (honors pass course) 2 years</option>
																	<option value="15">Honors Pass Course 1 year</option>


																	
																	
																</select>
															</div>
														</div>
														<!--Have you ever been to Canada?-->

														<div class="col-lg-12 col-sm-12 col-12">
															<div class="cf-box">
																<p class="text text-left">Have you ever been to Canada?</p>
																<select class="sel-aus-cls" id="CanadaYes">
																	<option value="0">
																		No
																	</option>
																	<option value="1">
																		Yes
																	</option>
																</select>
															</div>
														</div>

														<div id="showCanada_div" style="display: none;">
															<div class="col-lg-12 col-sm-12 col-12">
																<div class="cf-box aus-cls">
																	<p class="text text-left">Your Past Work in Canada
																	</p>
																	<select class="" id="can_aus_skill" name="can_aus_skill">
																		<option value="0">No</option>
																		<option value="10">YES</option>
																	</select>
																</div>
															</div>

															<div class="col-lg-12 col-sm-12 col-12">
																<div class="cf-box aus-cls">
																	<p class="text text-left">Your spouse or partner's full-time work in Canada
																	</p>
																	<select class="" id="can_study" name="can_study">
																		<option value="0">No</option>
																		<option value="5">YES</option>
																	</select>
																</div>
															</div>

															<div class="col-lg-12 col-sm-12 col-12">
																<div class="cf-box aus-cls">
																	<p class="text text-left"> Your past study in Canada
																	</p>
																	<select class="" id="can_area" name="can_area">
																		<option value="0">No</option>
																		<option value="5">YES</option>
																	</select>
																</div>
															</div>

															<div class="col-lg-12 col-sm-12 col-12">
																<div class="cf-box aus-cls">
																	<p class="text text-left"> Your spouse or partner's past study in Canada
																	</p>
																	<select id="can_prof_year" name="can_prof_year">
																		<option value="0">No</option>
																		<option value="5">YES</option>
																	</select>
																</div>
															</div> 
															 <div class="col-lg-12 col-sm-12 col-12">
																<div class="cf-box aus-cls">
																	<p class="text text-left"> Your spouse or partner's language level at CLB 4 level or higher in all four language abilities (IELTS Listening 4.0, Reading 4.5, Writing 3.5, Speaking 4.0)
																	</p>
																	<select id="can_part_ielts" name="can_part_ielts">
																		<option value="0">No</option>
																		<option value="5">YES</option>
																	</select>
																</div>
															</div>

															<div class="col-lg-12 col-sm-12 col-12">
																<div class="cf-box aus-cls">
																	<p class="text text-left"> Relatives in Canada: parent, grandparent, child, grandchild, child of a parent (sibling), child of a grandparent (aunt or uncle), or grandchild of a parent (niece or nephew)
																	</p>
																	<select id="can_relative" name="can_relative">
																		<option value="0">No</option>
																		<option value="5">YES</option>
																	</select>
																</div>
															</div>
														</div>

														<div class="col-lg-12 col-sm-12 col-12">
															<div class="cf-box aus-cls">
																@php

																	$n11 = rand(1,9);
																	$n22 = rand(1,9);
																	
																@endphp
																<p class="text text-left font-weight-bold"><span class="text-danger"> </span>  ({{ $n11 }} + {{ $n22 }} ) = ?
																</p>

																<input type="hidden" class="n11" name="n11" value="{{ $n11 }}">
																<input type="hidden" class="n22" name="n22" value="{{ $n22 }}">
																<input type="text" class="hidden_number random_number2" name="random_number2" autocomplete="off" required>
																{{-- <p class="text text-left"> Professional Year
																</p> --}}
																{{-- {!! NoCaptcha::display() !!} --}}
																<!--<input type="hidden" class="hiddenRecaptcha2 required" name="hiddenRecaptcha2" id="hiddenRecaptcha2">-->
																@if ($errors->has('g-recaptcha-response'))
													                <span class="help-block">
													                    <strong class="text-danger">{{ $errors->first('g-recaptcha-response') }}</strong>
													                </span>
													            @endif 
															</div>
														</div>

														<div class="col-lg-12 col-sm-12 col-12">
															<div class="cf-box">
																<button type="submit" id="can-submit-btn" class="cont-submit btn-contact">SUBMIT</button>
															</div>
														</div>
													</div>
												</form>
											</div>
										</div>
										
									</div>
								</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!--- news & events-->
 
	<!-- blog-area-start -->
	<div class="blog-area">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 col-md-10 offset-md-1 col-sm-12 col-12">

					<div class="section-title">
						<h2>NEWS & EVENTS</h2>
						<h6>Stay up to date - Read the latest Immigration and Visa related news</h6>
					</div>
				</div>
			</div>
			<div class="blog-carousel owl-carousel">
				 @foreach($news as $news_data)
				<div class="single-blog">
					<div class="bimg">
						<a href="{{url('/news/details/')}}/{{$news_data->slug}}">
							@if(file_exists(public_path().'/site/img/news/'.$news_data->image) && !empty($news_data->image) )
								<img src="{{asset('site/img/news')}}/{{$news_data->image}}" alt="{{$news_data->title}}" title="{{$news_data->slug}}">
							@else
								<img src="{{asset('web/visatype/default.png')}}" alt="Default">
							@endif
							<span class="icon"><i class="fas fa-link"></i></span>
						</a>
						
					</div>
					<div class="content">
						<h4 class="title">
							<a href="{{url('/news/details/')}}/{{$news_data->slug}}" title="{{$news_data->slug}}">
							 {{str_limit(strip_tags($news_data->title), 50)}}
							</a>
						</h4>

							<p class="text">
								{{ str_limit(strip_tags($news_data->news), 250) }}
								@if (strlen(strip_tags($news_data->news)) > 250)
								
								<!--  <a class="more" href="#">Read More <span><i class="fas fa-angle-right"></i></span></a> -->
								@endif
							</p>
						
							<div class="meta">
								<div class="author">
									<div class="img">
										<img src="{{asset('site/img/author.ico')}}" alt="author" title="eduaid">
									</div> 
									<div class="name">
										<p>by eduaid</p>
									</div>
								</div>
								<div class="date">
									<p><span><i class="far fa-calendar-alt"></i></span> 
										{{$news_data->created_at->format('M j, Y') }}
									</p>
								</div>
							</div>
						</div>
					</div>
					 @endforeach
				</div>
			   
			</div>
	</div>

	<!-- start::Subscribe Area -->
 <div class="col-md-12"> 
 	<div class="container">
 	
  <!--<div class="subscribe-area"> -->
  <!--	     <div class="row">-->
  <!--	     	<div class="col-md-12 text-center" style="margin-top:5px;">-->
  <!--	     		<p class="text-white text-size-subscribe">Subscribe to our newsletter to get all our news in your inbox</p>-->
  <!--	     	</div>-->
  <!--	     </div>-->
	 <!-- 	<div class="row">-->
	 <!-- 		<div class="col-md-12 text-field-left">-->
	 <!-- 			{!!Form::open(array('route'=>'web-subscribes','id'=>'cf','method'=>'POST','enctype'=>'multipart/form-data'))!!}-->
	 <!-- 			<div class="row">-->
	 <!-- 				<div class="col-md-3 col-sm-5 text-area-top">-->
	 <!-- 				  <input type="text" class="text-width" placeholder="Name" name="name" autocomplete="off">-->
		<!--  			</div>-->
		<!--  			<div class="col-md-3 col-sm-5 text-area-top">-->
		<!--  				 <input type="email" class="text-width" autocomplete="off" placeholder="Email" name="email" required >-->
		<!--  			</div>-->
		<!--  			<div class="col-md-1 col-sm-6 text-area-top">-->
		<!--  				<button type="submit" class="btn btn-danger rounded-top rounded-bottom mb-btn">Subscribe</button>-->
		<!--  			</div>-->
	 <!-- 			</div>-->
	 <!-- 		 {!!Form::close()!!}-->
	  			
	 <!-- 		</div>-->
	 <!-- 	</div>  -->
  </div>
</div>
  </div>
 
 

<!-- end::Subscribe Area -->
<div style="margin-top:60px;"></div>

	
	<!-- testimonial-area-start -->
	<div class="testimonial-area bg-with-black" style="margin-bottom: 50px;">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 col-md-10 offset-md-1 col-sm-12 col-12">
					<div class="section-title">
						<!-- <h6>With Respect To Each Client</h6> -->
						<h6 style="color:#fff; font-style:regular; font-size: 40px; font-weight: 500; letter-spacing: 0; line-height: 44px; margin: 0 0 12px;">TESTIMONIALS</h6>
					</div>
				</div>
			</div>
			<div class="testimonial-carousel owl-carousel">
				
				@foreach($testimonials as $testimonial) 
				<div class="testimonial-box">
					<div class="content">
						
						<p class="text">
						   {{ str_limit(strip_tags($testimonial->quote), 200) }}
							@if (strlen(strip_tags($testimonial->quote)) > 200)

							<!--  <a class="more" href="#">Read More <span><i class="fas fa-angle-right"></i></span></a> -->
							@endif
						</p>
					</div>
					<div class="author">
						<div class="img">
							<img src="{{asset('site/img/testimonial')}}/{{$testimonial->image}}" alt="{{$testimonial->quoter_name}}" title="{{$testimonial->quoter_name}}">
						</div>
						<div class="details">
							<h4 class="name"> {{$testimonial->quoter_name}} </h4>
							<p class="desg"> {{$testimonial->designation}}</p>
						</div>
					</div>
				</div>
				@endforeach
				
			</div>
			<div class="row">
				 <div class="col-md-12 text-center">
					<a class="btn btn-style-4 btn-lg margin_auto" href="{{route('site-testimonials')}}" style="display: grid; width: 220px; color: #fff;">View All</a>
				   
				 </div>
			</div>
		</div>

	</div>
	<!-- testimonial-area-end -->
	<!-- service-area-end -->
	<!-- contact-details-area-start -->
	<div class="contact-details-area">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
					<div class="all-contact-details">
						<div class="row">
							<div class="col-lg-3 col-sm-6 col-12">
								<div class="single-contact-details">
									<div class="icon">
										<span class="flaticon-placeholder"></span>
									</div>
									<h4 class="title"> eduaid - Melbourne</h4>
									<p class="desc">Level 6, 313 La Trobe St, Melbourne, VIC 3000 </p>
									<p class="desc">M: +61 (0) 401 224 465</p>
									<p class="desc">T: +61 3 9982 4458</p>
									<p class="desc">&nbsp;</p>
									<p class="desc">&nbsp;</p>
									<p class="desc">&nbsp;</p>

								   
								{{-- 	<span class="link" data-toggle="modal" data-target="#melbourne_map" >Directions</span> --}}
								</div>
							</div>
							 <div class="col-lg-2 col-sm-6 col-12">
								<div class="single-contact-details">
									<div class="icon">
										<span class="flaticon-placeholder"></span>
									</div>
										 <h4 class="title">eduaid - Adelaide</h4>
                                    <p class="desc"> Level 2, 1 Rundle Mall, (42 King William St),<br/>
                                        Adelaide , SA 5000 Australia </p>
                                    <p class="desc">M: +61 (0) 412 586 958</p>
                                   
                                   
                                     <p class="desc">&nbsp;</p>
                                     <p class="desc">&nbsp;</p>

								{{-- 	<span class="link" data-toggle="modal" data-target="#adelaide_office" >Directions</span> --}}
								</div>
							</div>
						   
							  <div class="col-lg-2 col-sm-6 col-12">
								<div class="single-contact-details">
									<div class="icon">
										<span class="flaticon-placeholder"></span>
									</div>
									<h4 class="title">eduaid - Dhaka</h4>
									
									<p class="desc">House 66-A (1st Floor), Road 8/A, Dhanmondi,</p>
									<p class="desc"> Dhaka-1209, Bangladesh</p>
									<p class="desc">T: +88 (02) 58156406</p>
									
									<p class="desc">M: +88017 3333 2269</p>
									<p class="desc">M: +88013 1821 8750</p>
								
								{{-- 		<span class="link" data-toggle="modal" data-target="#bangladesh_map" >Directions</span> --}}
								</div>

							</div> 
							<div class="col-lg-2 col-sm-6 col-12">
								<div class="single-contact-details">
									<div class="icon">
										<span class="flaticon-placeholder"></span>
									</div>
									<h4 class="title">eduaid - Dhaka</h4>
									<p class="desc">Plot - 6, Suite - D4, Level - 4,<br/>
										Block - SW(H), Gulshan Avenue,</p>
									<p class="desc"> Gulshan-1, Dhaka-1212, Bangladesh </p>
									
									<p class="desc">M: +88017 3333 2271</p>
                                    <p class="desc">M: +88017 3333 2272</p>
                                    <p class="desc">M: +88017 3333 2262</p>
                                    <p class="desc">M: +88017 3333 2264</p>
								
									
									{{-- 	<span class="link" data-toggle="modal" data-target="#bangladesh_map2" >Directions</span> --}}
								</div>
							</div>    
						   {{-- <div class="col-lg-2 col-sm-6 col-12">
								<div class="single-contact-details">
									<div class="icon">
										<span class="flaticon-placeholder"></span>
									</div>
									<h4 class="title">eduaid - Sydney</h4>
								   
									<p class="desc">Level 57, MLC Centre<br/>
										19-29 Martin Place, Sydney NSW 2000</p>
									<p class="desc">T: +61 2 9238 6352</p>
									<p class="desc">M: +61 (0) 401 224 465 ,  +61 (0) 412 586 958</p>
									<span class="link" data-toggle="modal" data-target="#sydney_map" >Directions</span>
								</div>
							</div> --}}
							
							 <div class="col-lg-3 col-sm-6 col-12">
								<div class="single-contact-details">
									<div class="icon">
										<span class="flaticon-placeholder"></span>
									</div>
									<h4 class="title"> eduaid - Canada</h4>
									<p class="desc">Suite 201 - 2680, Lawrence Ave East Toronto,<br/> Toronto M1P 4Y4</p>
                                   
                                    <p class="desc" href="tel:+16476294390">P: +1 (647) 629 4390</p>
									<p class="desc">&nbsp;</p>        
									<p class="desc">&nbsp;</p>        
									 <p class="desc">&nbsp;</p>                           
								{{-- 		<span class="link" data-toggle="modal" data-target="#canada_sunpark" >Directions</span> --}}
								</div>
							</div>
							
						   
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- contact-details-area-end -->
	<!-- map-start -->
	{{--<div class="map-area">
		<div class="gmap">
			 <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d12606.724411200687!2d144.9627996!3d-37.8209379!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x19bc9c34c1c8b5fb!2seduaid!5e0!3m2!1sen!2s!4v1484799899151" style="width:100%; height:450px;" frameborder="0" allowfullscreen="">
					</iframe>
		</div>
	</div>--}}
	<!-- map-end -->
	<!-- question-area-start -->
	<div class="question-area" id="contact_us" style="margin-top: 175px;">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 col-md-10 offset-md-1 col-sm-12 col-12">
					<div class="section-title">
						<h3>Write a Message</h3>
						<h2>Have Any Questions?</h2>
						<!-- <p>There are many variations of passages of Lorem Ipsum available but the majority have suffered alteration in some form by injected humour or randomised words which even slightly believable.</p> -->
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-lg-6 col-12">
					<div class="question-form-area">
						
						{!!Form::open(array('route'=>'home-contact','id'=>'cf','method'=>'POST','enctype'=>'multipart/form-data'))!!}
							<div class="row">
							    <input type="hidden"  name="lead_url" value="{{ url()->current()}}">
								<div class="col-lg-6 col-sm-6 col-xs-12">
								   <div class="cf-box">
										<select name="country" id="find_uni" required>
											<option value="">-- Select Country --</option>
											@foreach($countries as $country)
											 <option value="{{ $country->name}}">{{ $country->name}}</option>
											@endforeach
										</select>
								   </div> 
									<div class="cf-box">
										 <input type="text" placeholder="Mobile Number" name="mobile" required>
									</div>
								</div>
								<!--<div class="col-lg-6 col-sm-6 col-xs-12">-->
								<!--	<div class="cf-box">-->
								<!--		<input type="text" placeholder="Name" id="name" name="name" required>-->
								<!--	</div>-->
								<!--	<div class="cf-box">-->
								<!--		<input type="text" placeholder="Email" id="contact_email" name="email" required>       -->
								<!--	</div>-->
									
								<!--</div>-->
								
								<div class="col-lg-6 col-sm-6 col-xs-12">
									<div class="cf-box">
										<input type="text" placeholder="Name" id="name" name="name" required>
									</div>
									<div class="cf-box">
										<select name="service_id" class="form-control" id="service_id"  style="height: 52px;" required>
							                <option disabled="" selected="">--Service--</option>
							                <option value="4">Business Migration</option>
							                <option value="3">Skilled Migration</option>
							                option
							            </select>
							        </div>
									
								</div>

								<div class="col-lg-12 col-sm-6 col-xs-12"> 
									<div class="cf-box">
										<input type="text" placeholder="Email" id="contact_email" name="email" required>       
									</div>
									
								</div>
								<div class="col-lg-12 col-sm-12 col-xs-12">
									<div class="cf-box">
										<textarea class="contact-textarea" placeholder="Message" id="msg" name="msg" required></textarea>
									</div>
								</div>
								<!--<div class="col-lg-12 col-sm-12 col-12">-->
								<!--	<p style="font-size: 14px;">Attach Resume:</p>-->
								<!--	<div class="cf-box">-->
								<!--		<input type="file" name="file" style="width: 100%;">-->
								<!--	</div>-->
								<!--</div>-->
								<div class="col-lg-12 col-sm-12 col-12">
									<div class="cf-box aus-cls"> 
									    @php

											$nc1 = rand(1,9);
											$nc2 = rand(1,9);
											
										@endphp
										<p class="text text-left font-weight-bold"><span class="text-danger">Answer it </span>  ({{ $nc1 }} + {{ $nc2 }} ) = ?
										</p>

										<input type="hidden" class="nc1" name="nc1" value="{{ $nc1 }}">
										<input type="hidden" class="nc2" name="nc2" value="{{ $nc2 }}">
										<input type="text" class="hidden_number random_number3" name="random_number3" autocomplete="off" id="answer3" required>
										{{-- {!! NoCaptcha::display() !!} --}}
										<!--<input type="hidden" class="hiddenRecaptcha required" name="hiddenRecaptcha" id="hiddenRecaptcha">-->
										@if ($errors->has('random_number'))
                                        <span class="help-block">
                                            <strong class="text-danger">{{ $errors->first('random_number') }}</strong>
                                        </span>
                                        @endif
										<!--{!! NoCaptcha::display() !!}-->
										<!--<input type="hidden" class="hiddenRecaptcha required" name="hiddenRecaptcha" id="hiddenRecaptcha">-->
										 @if ($errors->has('g-recaptcha-response'))
                                        <span class="help-block">
                                            <strong class="text-danger">{{ $errors->first('g-recaptcha-response') }}</strong>
                                        </span>
                                    @endif 
									</div>
							    </div>
								<div class="col-lg-12 col-sm-12 col-xs-12">
									<div class="cf-box">
										<button id="submit" class="cont-submit btn-contact" name="submit">SEND MESSAGE</button>
									</div>
								</div>

								
							</div>
						{!!Form::close()!!}
					</div>
				</div>
				<div class="col-lg-6 d-none d-lg-block" style="bottom: -9px;">
					<div class="question-form-img">
						<img src="{{asset('site/img/home1/question-banner.png')}}" alt="question-banner" title="Question Banner">
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- question-area-end -->
{{--
	<div class="modal fade in" id="melbourne_map" aria-hidden="false">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title">eduaid Office - Melbourne, Australia</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				</div>
				<div class="modal-body">
					<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d12606.724411200687!2d144.9627996!3d-37.8209379!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x19bc9c34c1c8b5fb!2seduaid!5e0!3m2!1sen!2s!4v1484799899151" style="width:100%; height:450px;" frameborder="0" allowfullscreen="">
					</iframe>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade in" id="bangladesh_map" aria-hidden="false">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title">eduaid Office - Dhanmondi,Dhaka</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				</div>
				<div class="modal-body">
					<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3652.0534197121897!2d90.37269493859746!3d23.745474386139353!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755bf4ca94e3865%3A0x95d38fdec99ab6ff!2seduaid!5e0!3m2!1sen!2sbd!4v1445505304642"  style="width:100%; height:450px;" frameborder="0" style="border:0" allowfullscreen="">
					</iframe>
				</div>
			</div>
		</div>
	</div>
		  <!-- eduaid Office - Sydney, Australia-->
	<div class="modal fade in" id="sydney_map" aria-hidden="false">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title">eduaid Office - Sydney, Australia</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				</div>
				<div class="modal-body">
<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d13251.297227599172!2d151.2092!3d-33.8684185!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x3ba0d6da9e5c3365!2seduaid!5e0!3m2!1sen!2s!4v1484799974630" width="100%" height="450" frameborder="0" style="border:0" allowfullscreen="">
                    </iframe>
				</div>
			</div>
		</div>
	</div>
	<!-- eduaid Office - Sydney, Australia-->
	<div class="modal fade in" id="bangladesh_map2" aria-hidden="false">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title">eduaid Office - Gulshan,Dhaka</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				</div>
				<div class="modal-body">
					  <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3651.233991233653!2d90.4137091149818!3d23.77468058457738!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c74495ea078d%3A0x40857cd7700e191c!2seduaid%20-%20Immigration%20Services!5e0!3m2!1sen!2sbd!4v1576997571053!5m2!1sen!2sbd" style="width:100%; height:450px;" frameborder="0" style="border:0" allowfullscreen></iframe>                

				</div>
			</div>
		</div>
	</div>
	<!-- eduaid Office adelaide_office-->
	<div class="modal fade in" id="adelaide_office" aria-hidden="false">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title">eduaid Office Adelaide, Australia</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				</div>
				<div class="modal-body">
					<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2750.858191038624!2d138.59922361368436!3d-34.92300564977315!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ab0ced615b884ad%3A0x7e29e7b3021bb062!2s42%20King%20William%20Street%2C%20Adelaide%20SA%205000%2C%20Australia!5e0!3m2!1sen!2sbd!4v1568628085000!5m2!1sen!2sbd" frameborder="0" style="border:0; width:100%; height:450px;" allowfullscreen=""></iframe>
				</div>
			</div>
		</div>
	</div>
	<!-- eduaid Office adelaide_office-->
	<div class="modal fade in" id="canada_sunpark" aria-hidden="false">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title">eduaid Canada</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				</div>
				<div class="modal-body">
					<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2516.079911808879!2d-114.05728026868155!3d50.903737457505045!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x537176798ded243b%3A0x6055e30d44813d37!2s20%20Sunpark%20Plaza%20SE%20%23216%2C%20Calgary%2C%20AB%20T2X%203T2%2C%20Canada!5e0!3m2!1sen!2sbd!4v1568628178529!5m2!1sen!2sbd" frameborder="0" style="border:0; width:100%; height:450px;" allowfullscreen=""></iframe>
				</div>
			</div>
		</div>
	</div>
	
	--}}
@endsection

@push('js')
 {!! NoCaptcha::renderJs() !!}

 <script type="text/javascript">
 	$(document).ready(function () { 
 	    
 	    $('.random_number1').blur(function(){

 			var n1 = $("input[type=hidden][name=n1]").val();
 			var n2 = $("input[type=hidden][name=n2]").val();
 			var random_number = $("input[type=text][name=random_number]").val(); 
 			 
 		    var answer = parseInt(n1) + parseInt(n2);

 			if(answer != random_number){
 				alert('Please Enter the Value');  
 			} 

 		});

 		$('.random_number2').blur(function(){

 			var n1 = $("input[type=hidden][name=n11]").val();
 			var n2 = $("input[type=hidden][name=n22]").val();
 			var random_number = $("input[type=text][name=random_number2]").val(); 
 			 
 		    var answer = parseInt(n1) + parseInt(n2);

 			if(answer != random_number){
 				alert('Please Enter the Value'); 
 			} 

 		});
 		
 		$('.random_number3').blur(function(){

 			var nc1 = $("input[type=hidden][name=nc1]").val();
 			var nc2 = $("input[type=hidden][name=nc2]").val();
 			var random_number = $("input[type=text][name=random_number3]").val(); 
 			 
 		    var answer = parseInt(nc1) + parseInt(nc2);

 			if(answer != random_number){
 				alert('Please Enter the Value');
 				 
 			} 

 		});

 		$("#myform12344").validate({

            ignore: ".ignore",

            rules: {
                aus_email: {
                    required: true,
                    email: true,
                },
                aus_name: {
                    required: true,
                },

                aus_mob: {
                    required: true,
                },

                aus_age_range: {
                    required: true,
                },

                aus_occupation: {
                    required: true,
                },
 

                hiddenRecaptcha1: {
                required: function () {
                    if (grecaptcha.getResponse() == '') {
                        return true;
                    } else {
                        return false;
                    }
                }
            } 
 
            },
            messages: {
                aus_email: {
                    required: "<span style='color:red'>Please enter a valid email address</span>",
                    email: "<span style='color:red'>Please enter a valid email address</span>"
                },
                aus_name: {
                    required: "<span style='color:red'>Name  is required</span>",
                },

                aus_mob: {
                    required: "<span style='color:red'>Mobile  is required</span>",
                },

                aus_age_range: {
                    required: "<span style='color:red'>This field  is required</span>",
                }, 

                aus_occupation: {
                    required: "<span style='color:red'>This field  is required</span>",
                }, 

                hiddenRecaptcha1: {
                    required: "<span style='color:red'>Please verify that you are not a robot.</span>",   
                }  
               
            }
        }); 

        $("#myform2222").validate({

            ignore: ".ignore",

            rules: {
                aus_email: {
                    required: true,
                    email: true,
                },
                aus_name: {
                    required: true,
                },

                aus_mob: {
                    required: true,
                },

                can_age_range: {
                    required: true,
                },

                aus_occupation: {
                    required: true,
                },
 

                hiddenRecaptcha2: {
                required: function () {
                    if (grecaptcha.getResponse() == '') {
                        return true;
                    } else {
                        return false;
                    }
                }
            } 
 
            },
            messages: {
                aus_email: {
                    required: "<span style='color:red'>Please enter a valid email address</span>",
                    email: "<span style='color:red'>Please enter a valid email address</span>"
                },
                aus_name: {
                    required: "<span style='color:red'>Name  is required</span>",
                },

                aus_mob: {
                    required: "<span style='color:red'>Mobile  is required</span>",
                },

                can_age_range: {
                    required: "<span style='color:red'>This field  is required</span>",
                }, 

                aus_occupation: {
                    required: "<span style='color:red'>This field  is required</span>",
                }, 

                hiddenRecaptcha2: {
                    required: "<span style='color:red'>Please verify that you are not a robot.</span>",   
                }  
               
            }
        }); 

        $("#cf22").validate({

            ignore: ".ignore",

            rules: {
                email: {
                    required: true,
                    email: true,
                },
                name: {
                    required: true,
                },

                mobile: {
                    required: true,
                },

                country: {
                    required: true,
                },
                msg: {
                    required: true,
                },

                hiddenRecaptcha: {
                required: function () {
                    if (grecaptcha.getResponse() == '') {
                        return true;
                    } else {
                        return false;
                    }
                }
            } 
 
            },
            messages: {
                email: {
                    required: "<span style='color:red'>Please enter a valid email address</span>",
                    email: "<span style='color:red'>Please enter a valid email address</span>"
                },
                name: {
                    required: "<span style='color:red'>Name  is required</span>",
                },

                mobile: {
                    required: "<span style='color:red'>Mobile  is required</span>",
                },

                country: {
                    required: "<span style='color:red'>Country field is required</span>",
                },
                msg: {
                    required: "<span style='color:red'>Message field  is required</span>",
                }, 

                hiddenRecaptcha: {
                    required: "<span style='color:red'>Please verify that you are not a robot.</span>",   
                }  
               
            }
        });
 
    });
 </script>

<script>
	
	// aust
	$('#AustYes').on('change',function(){
		var check = $('#AustYes option:selected').val();
		if(check == 0){
			$('#showAust_div').hide('slow');
		}else{
			$('#showAust_div').show('slow');
		}
	});
	$('#CanadaYes').on('change',function(){
		var check = $('#CanadaYes option:selected').val();
		if(check == 0){
			$('#showCanada_div').hide('slow');
		}else{
			$('#showCanada_div').show('slow');
		}
	});
	
	$(document).ready(function () {
		if($(window).width() > 767){
			setTimeout(function () {
				set_box();
				migration_package();
				student_package();
			},1000);
		}
	});
	
	$('#age_range').on('change', function(){
		var selected = $('#age_range option:selected').html();
		$('#age_range_value').val(selected);
	});
	$('#aus_occupation').on('change', function(){
		var selected = $('#aus_occupation option:selected').html();
		$('#occupation_value').val(selected);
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

	function migration_package() {
		var max = 0;
		$('.pricing-area.migration .feature').each(function(){
			var curr = parseInt($(this).css('height'));
			if(curr > max){
				max = curr;
			}
		});
		$('.pricing-area.migration .feature').css('height',max);
	}

	function student_package() {
		var max = 0;
		$('.pricing-area.student .feature').each(function(){
			var curr = parseInt($(this).css('height'));
			if(curr > max){
				max = curr;
			}
		});
		$('.pricing-area.student .feature').css('height',max);
	}


	

	
</script>

@endpush
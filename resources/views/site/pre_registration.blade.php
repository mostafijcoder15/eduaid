<!DOCTYPE html>

<link rel="canonical" href="https://www.eduaid.net/registration"/>

    <meta property="og:url" content="https://www.eduaid.net/registration">
    <meta property="og:description" content="Business and Skilled Immigration Visa">
    <meta name="twitter:title" content="business migration to australia" />
    <meta name="twitter:description" content="Business and Skilled Immigration Visa">
    <meta name="twitter:image:src" content="https://www.eduaid.net/site/img/seo/default.jpg">
    
@extends('site.layout') @section('head') <title>{{$seo->page_title}}</title>
<meta property="og:title" content="{{$seo->
 page_title}}">
<meta property="og:image" content="{{asset('site/img/seo')}}/{{$seo->
 image}}">
<meta name="description" content="{{$seo->
 description}}">
<meta name="keywords" content="{{$seo->
 keyword}}">
 <link rel="stylesheet" type="text/css" href=" https://cdn.jsdelivr.net/npm/pretty-checkbox@3.0/dist/pretty-checkbox.min.css">
 <style type="text/css">
     #businessMigrate {
    display: none;
}

#skillMigrate {
    display: none;
}

input[value="businessMigrate"]:checked ~ #businessMigrate {
    display: block;
}

input[value="skillMigrate"]:checked ~ #skillMigrate {
    display: block;
}
.cursor-pointer{
    cursor:pointer;
}
 </style>
 @endsection @section('content') 
<!-- breadcumb-area-end -->
<!-- page-blog-area-start -->
<div class="page-blog-area">
	<div class="container">
		<div class="row">
			 @if($success=request()->session()->get('success'))
			<div class="col-lg-12">
				<h4 class="text-success">{{ $success }}</h4>
			</div>
			@endif
			<div class="col-lg-12 col-md-12 col-sm-12 col-12 mx-auto">
				<div class="page-blog">
				    <!--<p>
						 Welcome to eduaid, the Immigration Consultancy firm that cares about you and your ambitions. Whether you are a business owner, entrepreneur or professional, we can assist with all your Australia, Canada, or New Zealand immigration needs. 
<p></p>
eduaid has been serving with utmost sincerity and dedication to the business migrants and investors for the last 20 years and recognised by the government authorities of these countries.
eduaid also manages businesses and investments for its clients.
<p></p>
Since 2000 we worked consistently on every case to ensure our clients have the best possible chance of success.
					</p>-->
					<h1>Register your interest</h1>
					<p>
						 Please Register your interest with following details and one of our Relationship Officers will contact you soon
					</p>
				</div>
			</div>
			<div class="clearfix">
			</div>
			<div class="col-md-12 col-lg-12 col-12 mx-auto mt-5">
				<form id="myform" action="{{ route('site-registration-store') }}" method="POST" class="form-horizontal" role="form" enctype="multipart/form-data"> {{-- onsubmit="window.location.reload();" --}}
					<input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
					<input type="hidden"  id="lead_url" name="lead_url" value="{{ url()->current()}}">

					<input type="radio" name="action" value="businessMigrate" id="busMi" class="mr-2" @if(old('action') == 'businessMigrate'){{'checked'}}@endif/> 
					<label for="busMi" class="cursor-pointer">Business Migration</label>
					<input type="radio" name="action" value="skillMigrate" class="ml-3 mr-2" id="skMig" @if(old('action') == 'skillMigrate'){{'checked'}}@endif/> 
					<label for="skMig" class="cursor-pointer">Skilled Migration</label>
					<div id="businessMigrate" class="show-hide">
						 <div class="row">
							<div class="col-lg-6 col-sm-6 col-12">
								<label for="name">Name <small class="text-success">*</small></label>
								<div class="cf-box">
									<input placeholder="Name" id="name1" name="name1" type="text" value="{{old('name1')}}" >

                                    @if ($errors->has('name1'))
                                        <span class="help-block">
                                            <strong class="text-danger">{{ $errors->first('name1') }}</strong>
                                        </span>
                                    @endif
								</div>
							</div>
							<div class="col-lg-6 col-sm-6 col-12">
								<label for="number">Contact Number <small class="text-success">*</small></label>
								<div class="cf-box">
									<input placeholder="Contact Number*" id="number1" name="number1" type="text" value="{{ old('number1') }}">

                                    @if ($errors->has('number1'))
                                        <span class="help-block">
                                            <strong class="text-danger">{{ $errors->first('number1') }}</strong>
                                        </span>
                                    @endif
								</div>
							</div>
							<div class="col-lg-6 col-sm-6 col-12">
								<label for="email1">Email</label>
								<div class="cf-box">
									<input placeholder="email address" id="email1" name="email1" type="email" value="{{ old('email1') }}" style="background: #f2f2f2 none repeat scroll 0 0;border: 1px solid #d5d5d5;border-radius: 3px;color: #000000; font-size: 16px;height: 52px;letter-spacing: 0;padding: 0 10px;-webkit-transition: all 0.3s ease 0s;transition: all 0.3s ease 0s; width: 100%;">
								</div>
								<small class="text-warning"> {{ $errors->first('email') }}</small>
							</div>
							<div class="col-lg-6 col-sm-6 col-12">
								<label for="email" class="text-bold">Preferred Country & Service</label>
								<div class="cf-box">
									<label>
									<input value="Business Migration to Australia" type="checkbox" name="pref_service_business[]" @if(old('pref_service_business')=='Business Migration to Australia') checked @endif>
									<span>Business Migration to Australia</span>
									</label>
									<br/>
									<label>
									<input value="Business Migration to Canada" type="checkbox" name="pref_service_business[]" @if(old('pref_service_business')=='Business Migration to Canada') checked @endif>
									<span>Business Migration to Canada</span>
								</label>
									<br/>
									<label>
										
									<input value="Business Migration to Australia or Canada" type="checkbox" name="pref_service_business[]" @if(old('pref_service_business')=='Business Migration to Australia or Canada') checked @endif>
									<span>Business Migration to Australia or Canada</span>
									</label>
									<br/>
									<small class="text-warning"> {{ $errors->first('pref_service_business') }}</small>
								</div>
							</div>
							<!--<div class="col-lg-6 col-sm-6 col-12">-->
       <!--                         <label for="number">Occupation <small class="text-success"></small></label>-->
       <!--                         <div class="cf-box">-->
       <!--                             <select name="occupation" class="form-control" id="occupation" style="height: 45px;">-->
       <!--                               <option disabled="" selected="">Select A Occupation</option>-->
       <!--                               @foreach($occupations as $occupation)-->
       <!--                                 <option value="{{ $occupation->id }}">{{ $occupation->title }}</option>-->
       <!--                               @endforeach-->
       <!--                             </select>-->

       <!--                             @if ($errors->has('occupation'))-->
       <!--                                 <span class="help-block">-->
       <!--                                     <strong class="text-danger">{{ $errors->first('occupation') }}</strong>-->
       <!--                                 </span>-->
       <!--                             @endif-->
       <!--                         </div>-->
       <!--                     </div>-->

                            <div class="col-lg-6 col-sm-6 col-12">
                                <label for="number">Company Name <small class="text-success"></small></label>
                                <div class="cf-box">
                                    <input placeholder="Company Name" id="company" name="company" type="text" value="{{ old('company') }}">

                                    @if ($errors->has('company'))
                                        <span class="help-block">
                                            <strong class="text-danger">{{ $errors->first('company') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="col-lg-12 col-sm-12 col-12">
                                <label for="number">Designation <small class="text-success"></small></label>
                                <div class="cf-box">
                                    <div class="form-check-inline">
                                        <div class="pretty p-default p-curve">
                                            <input type="radio" name="designation" value="CEO" />
                                            <div class="state p-primary-o">
                                                <label class="text-dark">CEO</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-check-inline"> 
                                        <div class="pretty p-default p-curve">
                                            <input type="radio" name="designation" value="Founder"/>
                                            <div class="state p-primary-o">
                                                <label class="text-dark">Founder</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-check-inline">
                                        <div class="pretty p-default p-curve">
                                            <input type="radio" name="designation" value="Co-Founder"/>
                                            <div class="state p-primary-o">
                                                <label class="text-dark">Co-Founder</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-check-inline"> 
                                        <div class="pretty p-default p-curve">
                                            <input type="radio" name="designation" value="Owner" />
                                            <div class="state p-primary-o">
                                                <label class="text-dark">Owner</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-check-inline">
                                        <div class="pretty p-default p-curve">
                                            <input type="radio" name="designation" value="Director Level" />
                                            <div class="state p-primary-o">
                                                <label class="text-dark">Director Level</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-check-inline"> 
                                        <div class="pretty p-default p-curve">
                                            <input type="radio" name="designation" value="Managing Director"/>
                                            <div class="state p-primary-o">
                                                <label class="text-dark">Managing Director</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-check-inline">
                                        <div class="pretty p-default p-curve">
                                            <input type="radio" name="designation" value="Business Owner" />
                                            <div class="state p-primary-o">
                                                <label class="text-dark">Business Owner</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-check-inline"> 
                                        <div class="pretty p-default p-curve">
                                            <input type="radio" name="designation" value="Other"/>
                                            <div class="state p-primary-o">
                                                <label class="text-dark">Other</label>
                                            </div>
                                        </div>
                                    </div>

                                     

                                    @if ($errors->has('company'))
                                        <span class="help-block">
                                            <strong class="text-danger">{{ $errors->first('company') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
							<div class="col-lg-12 col-sm-12 col-12">
								<label for="msg1">Message</label>
								<div class="cf-box">
									<textarea class="contact-textarea" placeholder="Message" id="msg1" name="msg1">@if(old('msg')){{ old('msg') }}@endif</textarea>
								</div>
								<small class="text-warning"> {{ $errors->first('msg1') }}</small>
							</div>

							<div class="col-lg-12 col-sm-12 col-12">
								<label for=""></label>
								
								@php

                                    $n1 = rand(1,9);
                                    $n2 = rand(1,9);
                                    
                                @endphp
                                <p class="text text-left font-weight-bold"><span class="text-danger">Answer it </span>  ({{ $n1 }} + {{ $n2 }} ) = ?
                                </p>

                                <input type="hidden" class="n1" name="n1" value="{{ $n1 }}">
                                <input type="hidden" class="n2" name="n2" value="{{ $n2 }}">
                                <input type="text" class="hidden_number random_number1" name="random_number" autocomplete="off" id="answer1" required>
								<!--{!! NoCaptcha::display() !!} -->
							 <!--    <input type="hidden" class="hiddenRecaptcha required" name="bsg_hiddenRecaptcha" id="bsg_hiddenRecaptcha" value="1">-->
								<!--@if ($errors->has('g-recaptcha-response'))-->
					   <!--             <span class="help-block">-->
					   <!--                 <strong class="text-danger">{{ $errors->first('g-recaptcha-response') }}</strong>-->
					   <!--             </span>-->
					   <!--         @endif -->
							</div>
							<div class="col-lg-12 col-sm-12 col-12 mt-4">
								<div class="cf-box">
									<input type="submit" id="submit-btn" class="cont-submit btn-contact" value="SUBMIT">
								</div>
							</div>
						</div>
					</div>
					<div id="skillMigrate" class="show-hide">
						<div class="row">
							<div class="col-lg-6 col-sm-6 col-12">
								<label for="name">Name <small class="text-success">*</small></label>
								<div class="cf-box">
									<input placeholder="Name" id="name2" name="name2" type="text" value="{{old('name2')}}">

                                    @if ($errors->has('name2'))
                                        <span class="help-block">
                                            <strong class="text-danger">{{ $errors->first('name2') }}</strong>
                                        </span>
                                    @endif
								</div>
							</div>
							<div class="col-lg-6 col-sm-6 col-12">
								<label for="number">Contact Number <small class="text-success">*</small></label>
								<div class="cf-box">
									<input placeholder="Contact Number*" id="number2" name="number2" type="text" value="{{ old('number2') }}">

                                    @if ($errors->has('number2'))
                                        <span class="help-block">
                                            <strong class="text-danger">{{ $errors->first('number2') }}</strong>
                                        </span>
                                    @endif
								</div>
							</div>
							<div class="col-lg-6 col-sm-6 col-12">
								<label for="email2">Email</label>
								<div class="cf-box">
									<input placeholder="email address" id="email2" name="email2" type="email" value="{{ old('email2') }}" style="background: #f2f2f2 none repeat scroll 0 0;border: 1px solid #d5d5d5;border-radius: 3px;color: #000000; font-size: 16px;height: 52px;letter-spacing: 0;padding: 0 10px;-webkit-transition: all 0.3s ease 0s;transition: all 0.3s ease 0s; width: 100%;">
								</div>
								<small class="text-warning"> {{ $errors->first('email') }}</small>
							</div>
							<div class="col-lg-6 col-sm-6 col-12">
								<label for="email" class="text-bold">Preferred Country & Service</label>
								<div class="cf-box">
									<label>
									<input value="Skilled Migration to Australia" type="checkbox" name="pref_service_skill[]" @if(old('pref_service_skill')=='Skilled Migration to Australia') checked @endif>
									<span>Skilled Migration to Australia</span>
									</label>
									<br/>
									<label>
									<input value="Skilled Migration to Canada" type="checkbox" name="pref_service_skill[]" @if(old('pref_service_skill')=='Skilled Migration to Canada') checked @endif>
									<span>Skilled Migration to Canada</span>
								</label>
									<br/>
									<label>
									<input value="Skilled Migration to Australia or Canada" type="checkbox" name="pref_service_skill[]" @if(old('pref_service_skill')=='Skilled Migration to Australia or Canada') checked @endif>
									<span>Skilled Migration to Australia or Canada</span>
								</label>
									<br/>
									<small class="text-warning"> {{ $errors->first('pref_service_skill') }}</small>
								</div>
							</div>
							<div class="col-lg-12 col-sm-12 col-12">
								<div class="row">
									<div class="col-lg-4 col-sm-4 col-4">
										<label for="age_range">Age Range</label>
										<div class="cf-box"> 
											<select name="age_range" id="age_range">
											  <option value="" selected="">-- Select Your Age --</option>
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
									</div>
									<div class="col-lg-4 col-sm-4 col-4">
										<label for="education">Academic Qualification</label>
										<div class="cf-box">
											<select name="education" id="education">
												<option value="" selected="">-- Select Your Qualification --</option> 
												<option value="3">Doctorate</option>
				                                <option value="4">Masters</option>
				                                <option value="2">At least A Bachelor Degree</option>
				                                <option value="1">Diploma or Trade</option> 
											</select>
										</div>
									</div>
									<div class="col-lg-4 col-sm-4 col-4">
										<label for="english">English Language Proficiency</label>
										<div class="cf-box">
											<select name="english" id="english">
											  <option value="0" selected="">-- Please Select --</option>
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
									<div class="col-lg-4 col-sm-4 col-12">
										<label for="experience">Years of Experience </label>
										<div class="cf-box">
											{{-- <input placeholder="Years" id="experience" name="experience" type="text" value="{{old('experience')}}"> --}}
											<select name="experience" id="experience">
				                              <option selected="" disabled="">Years</option>
				                              <option value="1">1</option>
				                              <option value="2">2</option>
				                              <option value="3">3</option>
				                              <option value="4">4</option>
				                              <option value="5">5</option>
				                              <option value="6">6</option>
				                              <option value="7">7</option>
				                              <option value="8">8</option>
				                              <option value="9">9</option>
				                              <option value="10">10</option>
				                              <option value="11">11</option>
				                              <option value="12">12</option>
				                              <option value="13">13</option>
				                              <option value="14">14</option>
				                              <option value="15">15</option>
				                              <option value="16">16</option>
				                              <option value="17">17</option>
				                              <option value="18">18</option>
				                              <option value="19">19</option>
				                              <option value="20">20</option>  
				                            </select>
										</div>
									</div>
									<div class="col-lg-8 col-sm-8 col-12">
										<label for="city">Your Current City </label>
										<div class="cf-box">
											<input placeholder="City Name" id="city" name="city" type="text" value="{{old('city')}}">
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-6 col-sm-6 col-12">
								<label for="file">Attach file: Resume/ Relevant document <small class="text-info">(max:5MB)</small></label>
								<div class="cf-box">
									<input type="file" id="file" name="attached_file" accept="application/doc,application/docx,application/pdf,image/png,image/jpg,image/jpeg" class="form-control">
								</div>
								<small class="text-warning"> {{ $errors->first('attached_file') }}</small>
							</div>
							<div class="col-lg-12 col-sm-12 col-12">
								<label for="msg2">Message</label>
								<div class="cf-box">
									<textarea class="contact-textarea" placeholder="Message" id="msg2" name="msg2">@if(old('msg2')){{ old('msg2') }}@endif</textarea>
								</div>
								<small class="text-warning"> {{ $errors->first('msg2') }}</small>
							</div>

							<div class="col-lg-12 col-sm-12 col-12">
								<label for=""></label>
								
								@php

                                    $n11 = rand(1,9);
                                    $n22 = rand(1,9);
                                    
                                @endphp
                                <p class="text text-left font-weight-bold"><span class="text-danger">Answer it </span>  ({{ $n11 }} + {{ $n22 }} ) = ?
                                </p>

                                <input type="hidden" class="n11" name="n11" value="{{ $n11 }}">
                                <input type="hidden" class="n22" name="n22" value="{{ $n22 }}">
                                <input type="text" class="hidden_number random_number2" name="random_number2" autocomplete="off" required>
								<!--{!! NoCaptcha::display() !!} -->
								<!--<input type="hidden" class="hiddenRecaptcha required" name="skl_hiddenRecaptcha" id="skl_hiddenRecaptcha" value="2">-->
								<!--@if ($errors->has('g-recaptcha-response'))-->
					   <!--             <span class="help-block">-->
					   <!--                 <strong class="text-danger">{{ $errors->first('g-recaptcha-response') }}</strong>-->
					   <!--             </span>-->
					   <!--         @endif -->
							</div>
							<div class="col-lg-12 col-sm-12 col-12 mt-4">
								<div class="cf-box">
									<input type="submit" id="submit-btn" class="cont-submit btn-contact" value="SUBMIT">
								</div>
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

@push('js')
 <!--{!! NoCaptcha::renderJs() !!}-->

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
  

        $("#myform22").validate({

            ignore: ".ignore",

            rules: { 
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
                  

                hiddenRecaptcha2: {
                    required: "<span style='color:red'>Please verify that you are not a robot.</span>",   
                }  
               
            }
        }); 
        
    });
 </script>

 @endpush
@endsection
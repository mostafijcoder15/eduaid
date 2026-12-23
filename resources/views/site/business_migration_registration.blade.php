@extends('site.layout') @section('head') <title>Business Migration to Australia & Canada - Register your interest</title>
<meta property="og:title" content="Business Migration to Australia & Canada - Register your interest">
<meta property="og:image" content="https://www.eduaid.net/uploads/business.png">
<meta name="description" content="To check your eligibility for Business Migration to Australia or Canada, Provide following details, One of our Relationship Officers will contact you soon">
<meta name="keywords" content="{{$seo->
 keyword}}">
 <meta property="og:url" content="https://www.eduaid.net/global-business-migration">
 <meta property="og:description" content="To check your eligibility for Business Migration to Australia or Canada, Provide following details, One of our Relationship Officers will contact you soon">
 <link rel="canonical" href="https://www.eduaid.net/global-business-migration"/> 
 <meta name="twitter:title" content="Business Migration to Australia, Canada, New Zealand | eduaid" />
     <meta name="twitter:description" content="Business Migration to Australia & Canada - Register your interest">
        <meta name="twitter:image:src" content="https://www.eduaid.net/site/img/seo/default.jpg">
        <meta name="twitter:image:alt" content="Business Migration to Australia & Canada">
        <meta name="twitter:domain" content="https://www.eduaid.net/business-migration">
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
				    {{-- <p>
						 Welcome to eduaid, the Immigration Consultancy firm that cares about you and your ambitions. Whether you are a business owner, entrepreneur or professional, we can assist with all your Australia, Canada, or New Zealand immigration needs. 
<p></p>
eduaid has been serving with utmost sincerity and dedication to the business migrants and investors for the last 20 years and recognised by the government authorities of these countries.
eduaid also manages businesses and investments for its clients.
<p></p>
Since 2000 we worked consistently on every case to ensure our clients have the best possible chance of success.
					</p> --}}
					<h1><a href="https://www.eduaid.net/registration" >Business Migration - Register your interest</a></h1> 
					<p>
						 Register your interest with following details and one of our Relationship Officers will contact you soon
					</p>
				</div>
			</div>
			<div class="clearfix">
			</div>
			<div class="col-md-12 col-lg-12 col-12 mx-auto mt-5">
				<form id="myform" action="{{ route('site-business-registration-store') }}" method="POST" class="form-horizontal" role="form" enctype="multipart/form-data"> {{-- onsubmit="window.location.reload();" --}}
					<input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">  
					<input type="hidden"  name="lead_url" value="{{ url()->current()}}">
						 <div class="row">
							<div class="col-lg-6 col-sm-6 col-12">
								<label for="name">Name <small class="text-success">*</small></label>
								<div class="cf-box">
									<input placeholder="Name" id="name1" name="name1" type="text" value="{{old('name1')}}">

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
								{!! NoCaptcha::display() !!} 
								 <input type="hidden" class="hiddenRecaptcha required" name="hiddenRecaptcha" id="hiddenRecaptcha">
                                @if ($errors->has('g-recaptcha-response'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                                    </span>
                                @endif  
							</div>


							<div class="col-lg-12 col-sm-12 col-12 mt-5">
								<div class="cf-box">
									<input type="submit" id="submit-btn" class="cont-submit btn-contact" value="SUBMIT">
								</div>
							</div>
						</div>
					 
					 
				</form>
			</div>
		</div>
	</div>
</div>

@push('js')
 {!! NoCaptcha::renderJs() !!}

 <script type="text/javascript">
 	$(document).ready(function () { 

         var name1 =$('#name1').val();
         var email1 =$('#email1').val();
         var number1 =$('#number1').val(); 

        if(name1 =='' || email1 =='' || number1 ==''){

            $("#myform").validate({

             ignore: ".ignore",
             ignore: [],

            rules: {
                email1: {
                    required: true,
                    email: true,
                },
                name1: {
                    required: true,
                },

                number1: {
                    required: true,
                },

                msg1: {
                    required: true,
                },

                // 'pref_service_business[]': {
                //     required: true,
                // },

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
                email1: {
                    required: "<span style='color:red'>Please enter a valid email address</span>",
                    email: "<span style='color:red'>Please enter a valid email address</span>"
                },
                name1: {
                    required: "<span style='color:red'>Name  is required</span>",
                },

                number1: {
                    required: "<span style='color:red'>Mobile  is required</span>",
                },

                // 'pref_service_business[]': {
                //     required: "<span style='color:red; margin-top:-10px;'>This field is required</span>",
                // },

                msg1: {
                    required: "<span style='color:red'>This field is required</span>",
                }, 

                hiddenRecaptcha: {
                    required: "<span style='color:red'>Please verify that you are not a robot.</span>",   
                }  
               
            }
        });

        }else{
            window.location.reload();
        }  
        
        
    });
 </script>

 @endpush
@endsection
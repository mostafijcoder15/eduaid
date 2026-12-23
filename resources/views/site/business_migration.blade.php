@extends('site.layout')

@section('head')
    <title>Business Migration | eduaid Immigration Services</title>
    <meta name="description" content="Business migration allows a business person, an entrepreneur or an investor to take their business skills and experience to a new country and settle with their families.">
    <meta property="og:title" content="Business Migration | eduaid Immigration Services">
    <meta property="og:url" content="https://www.eduaid.net/business-migration">
    <meta property="og:image" content="https://www.eduaid.net/web/visatype/1611777441252811.jpg">
    <link rel="canonical" href="https://www.eduaid.net/business-migration"/> 
    <meta name="og:description" content="Business migration allows a business person, an entrepreneur or an investor to take their business skills and experience to a new country and settle with their families.">
    {{-- <title>{{$webvisa->name }}</title>
    <meta property="og:title" content="{{$webvisa->name }}">
    <meta property="og:image" content="{{asset('web/visatype')}}/{{$webvisa->img}}">
    <meta name="description" content="{{$webvisa->meta_description}}">
    <meta name="keywords" content="{{$webvisa->meta_keyword}}">
    <meta property="og:url" content="https://www.eduaid.net/service/details/{{$webvisa->slug}}">
    <meta property="og:description" content="{{$webvisa->meta_description}}">
    
    <meta name="twitter:title" content="{{$webvisa->name }}" />
    <meta name="twitter:description" content="{{$webvisa->meta_description}}">
    <meta name="twitter:image:src" content="{{asset('web/visatype')}}/{{$webvisa->img}}">
    <meta name="twitter:image:alt" content="{{$webvisa->name }}">
    <meta name="twitter:domain" content="https://www.eduaid.net/service/details/{{$webvisa->slug}}">
    
    <link rel="canonical" href="https://www.eduaid.net/service/details/{{$webvisa->slug}}"/> --}}
    <link rel="stylesheet" type="text/css" href=" https://cdn.jsdelivr.net/npm/pretty-checkbox@3.0/dist/pretty-checkbox.min.css">
@endsection

@section('content')

    <style type="text/css">
        .content{
            padding: 10px 20px !important;
        }

        .h2-title {
            color: #333333;
            font-size: 18px;
            font-weight: 500;
            letter-spacing: 0;
            line-height: 28px;
            margin: 0 0 15px;
        }

        .p-text {
            color: #333333;
            font-size: 15px;
            line-height: 25px;
            margin: 0 0 20px;
            text-align: justify;
        }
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
    <!-- breadcumb-area-start -->
    <div class="breadcumb-area bg-with-black">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcumb">

                        <ul class="links">
                            <li><a href="{{route('site-home')}}">Home</a></li>
                            <li><a href="{{route('business-migration')}}">Business Migration</a></li> 
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcumb-area-end -->
    <!-- service-details-area-start -->
    <div class="service-detials-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-12 col-sm-12 col-12">
                    <div class="service-details">
                       {{--  @if(file_exists(public_path().'/web/visatype/'.$webvisa->img) && $webvisa->img != null)
                            <div class="bd-img">
                                <img src="{{asset('web/visatype')}}/{{$webvisa->img}}" alt="{{$webvisa->alt_tag}}" title="{{$webvisa->alt_tag}}">
                            </div>
                        @else --}}
                            <!--<img src="https://www.eduaid.net/web/visatype/1611777441252811.jpg" alt="Business Migration">-->
                       {{--  @endif --}}
                        <h1 class="bd-title">Business Migration</h1>
                        <p class="p-text">When it comes to business migration, potential migrants can follow a number of pathways to travel abroad. They can either take their occupational skills and experience to their new migration destination, travel to pursue higher education overseas or even go on a vacation abroad to satiate their thirst for tourism. However, one of the most important forms of migration – and arguably the most beneficial – is business migration.</p>
                         <img src="https://www.eduaid.net/web/visatype/1611777441252811.jpg" alt="Business Migration">
                        <h2 class="h2-title">What is business migration?</h2>

                        <p class="p-text">Business migration allows a business person, an entrepreneur or an investor to take their business skills and experience to a new country and settle with their families in their business migration destination. Business migrants can set up new businesses in a country, invest in existing businesses, purchase a running business in the country or even propose ideas for startups that they can later turn into a new business in their business migration destination. With the help of business migration, investors, entrepreneurs and business people can become permanent residents in their new destinations, contribute to the country’s economic growth, see their businesses benefit and prosper, and create new employment opportunities for local workers.</p> 

                        <p class="p-text">Business migration is an integral part of any country’s economic growth and targets. Federal and Provincial or Territorial Governments of every leading country are always welcoming towards investors, entrepreneurs and business people who are on the lookout for new opportunities and challenges, and are always more than happy to offer them services to bring their expertise, start a new business and settle in their business migration destination along with their loved ones.</p>

                        <h2 class="h2-title">Business migration opportunities around the world</h2>

                        <p class="p-text">Even before the pandemic, business migration opportunities around the world were open aplenty. Countries were constantly looking to make hay of opportunities that could lead to increased and sustainable economic growth, and as a result, were more than happy to invite business migration candidates to apply for immigration. For example, in the United States, applicants could apply for business migration with an investment amount of as low as $500,000 and obtain a green card for permanent business migration to the US with their family.</p> 

                        <p class="p-text">In countries such as Canada and Australia, where there are vast territories and provinces still experiencing mass development projects en route to regional growth, business migration opportunities are still on the rise – even during the pandemic. Industries are still developing in such areas, and there are large-scale needs of investment and entrepreneurship in these regions. These opportunities open up yet more business migration avenues for investors, entrepreneurs and talented business people.</p> 

                        <p class="p-text">Almost every country in the world – whether developed or developing – welcomes successful business people to its shores for business migration with open arms. All of these countries have several visas and pathways to facilitate business migration for top investors and entrepreneurs and are more than happy to grant them – and their relatives – permanent residency status as successful business migrants.</p>

                        <h2 class="h2-title">Provisional and Permanent business migration visas</h2>

                        <p class="p-text">Business migration visas can be of two types – provisional and permanent. Provisional business migration visas are temporary visas, which have a fixed period of time for which business migrants can reside in a new country and conduct their business, investment and entrepreneurial operations while being onshore. The time for which provisional business migration visas remain valid is mentioned in the decision letter against a business migrant’s visa application. One of the most popular business migration visas among business migrants is Australia’s Business Innovation and Investment (Provisional) visa (subclass 188), which allows business people, entrepreneurs and investors to own, develop, significantly invest in and manage an Australian business. Business migrants who travel to Australia with this visa can also apply for a permanent business visa down the line.</p>

                        <p class="p-text">Permanent business visas allow investors and entrepreneurs to travel to a country and live there indefinitely as permanent residents. Permanent business migrants can enjoy every benefit of living in their business migration destination as a permanent resident of that country. For example, recipients of Australia’s Business Innovation and Investment (Permanent) visa (subclass 888) can live with their relatives as permanent residents in Australia. Moreover, they can also enjoy the same benefits as other permanent residents in Australia, including free education for their children in Australia’s reputable education infrastructure. Holders of permanent business migration visas to Australia can also avail free healthcare as part of MediCare – Australia’s public healthcare scheme for permanent residents.</p> 

                        <h2 class="h2-title">Business migration visa streams and subcategories</h2>

                        <p class="p-text">Both provisional and permanent business visas have several streams or subcategories, each tailored to investors and entrepreneurs’ needs and requirements when applying for business migration visas. For example, the aforementioned subclass 188 visa for business migration to Australia has an Investor Stream through which investors can invest AUD 1.5 million in an Australian state or territory and maintain their investment activities in the country. There is also a Significant Investor Stream, which allows applicants to invest a larger amount of AUD 5 million in an Australian state or territory and continue their investment activities in Australia. If an entrepreneur wishes to apply for business migration to Australia, he or she can do so via the Entrepreneur Stream of Australia’s subclass 188 visa, which lets entrepreneurs who have a funding agreement of at least AUD 200,000 conduct their business operations in Australia.</p>

                        <h2 class="h2-title">Business migration benefits</h2>

                        <p class="p-text">Business migration visas are designed to attract individuals with talented business minds, entrepreneurs and investors from all around the world who can bring their business expertise to their business migration destination. Such business migrants can contribute towards that country’s economic growth and are rewarded for successful business migration by being granted permanent residency in their new country. Business migration applicants are also exempted from the strict age restrictions seen in skilled migration requirements and enjoy faster visa application processing times.</p> 

                        <p class="p-text">In terms of their business ventures, business migration visa holders can own and manage their own business and conduct their business operations in their new country. This allows them to elevate their business skills to the next level and provides them with better opportunities for their business skills as well as greater business turnovers.</p> 

                        <p class="p-text">Moving to the leading countries in the world with their family members as permanent residents also opens a number of doors for business migrants; better lifestyle, greater security, multicultural diversity, higher education in the leading universities in the world, state-of-the-art healthcare facilities and superior quality of life makes business migration all the more worthwhile for business migrants and their loved ones. 
                        <h2 class="h2-title"><br><a href="https://www.eduaid.net/business-migration-to-australia" title="Business Migration To Australia">Learn more about Business Migration to Australia</a></h2>

                        <h2 class="h2-title"><br><a href="https://www.eduaid.net/business-migration-to-canada" title="Business Migration To Canada">Learn more about Business Migration to Canada</a></h2>
                        
                        <h2 class="h2-title"><br><a href="https://www.eduaid.net/service/details/188-visa" title="Business Innovation & Investment (Provisional) Visa | 188 visa">Learn more about Business Innovation & Investment (Provisional) Visa | 188 visa</a></h2>
                        
                        </p>
                        <br>
                        {{-- @if(count($webvisa->childs)>0)
                            <div class="row">
                                @foreach($webvisa->childs as $row)
                                    <div class="col-lg-6 col-sm-6 col-md-6 col-12">
                                        <div class="single-service box-mar">
                                            <div class="img">
                                                <a href="{{ url('/service/details')}}/{{$row->slug}}" >
                                                    @if(file_exists(public_path().'/web/visatype/'.$row->img) && $row->img != null)
                                                    <img src="{{asset('web/visatype')}}/{{$row->img}}" style="height: 220px;" alt="Australian Citizenship Application" title="Australian Citizenship Application">@else
                                                    <img src="{{asset('web/visatype/default.png')}}"  style="height: 220px;" alt="Default">
                                                    @endif
                                                </a>
                                            </div>
                                            <div class="content">
                                                <a href="{{ url('/service/details')}}/{{$row->slug}}">
                                                    <h2 class="title">{{$row->name}}</h2>
                                                </a>
                                                <p class="text">
                                                    {{ str_limit(strip_tags($row->details), 100) }}
                                                    @if (strlen(strip_tags($row->details)) > 100)
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                        <br/>
                                    </div>
                                @endforeach
                            </div>
                        @endif--}}
                        
                        <h6>
                         Register your interest with following details and one of our Relationship Officers will contact you soon
                        </h6>
                       <div class="clearfix">
                        </div>
                        <div class="col-md-12 col-lg-12 col-12 mx-auto mt-5">
                            <form id="myform" action="{{ route('site-business-registration-store') }}" method="POST" class="form-horizontal" role="form" enctype="multipart/form-data"> {{-- onsubmit="window.location.reload();" --}}
                                <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">  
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
                                            <br>
                                            <div class="cf-box"> 
                                                
                                                <input value="Business Migration to Australia" type="checkbox" name="pref_service_business[]" @if(old('pref_service_business')=='Business Migration to Australia') checked @endif>
                                                <span>Business Migration to Australia</span>
                                                
                                                <br/>
                                               
                                                <input value="Business Migration to Canada" type="checkbox" name="pref_service_business[]" @if(old('pref_service_business')=='Business Migration to Canada') checked @endif>
                                                <span>Business Migration to Canada</span>
                                           
                                                <br/>
                                               
                                                    
                                                <input value="Business Migration to Australia or Canada" type="checkbox" name="pref_service_business[]" @if(old('pref_service_business')=='Business Migration to Australia or Canada') checked @endif>
                                                <span>Business Migration to Australia or Canada</span>
                                                
                                            </div> 
                                            <br>
                                            <small class="text-warning"> {{ $errors->first('pref_service_business') }}</small>
                                            
                                        </div>
                                        
                                        <!--<div class="col-lg-6 col-sm-6 col-12">-->
                                        <!--    <label for="number">Occupation <small class="text-success"></small></label>-->
                                        <!--    <div class="cf-box">-->
                                        <!--        <select name="occupation" class="form-control" id="occupation" style="height: 45px;">-->
                                        <!--          <option disabled="" selected="">Select A Occupation</option>-->
                                        <!--          @foreach($occupations as $occupation)-->
                                        <!--            <option value="{{ $occupation->id }}">{{ $occupation->title }}</option>-->
                                        <!--          @endforeach-->
                                        <!--        </select>-->

                                        <!--        @if ($errors->has('occupation'))-->
                                        <!--            <span class="help-block">-->
                                        <!--                <strong class="text-danger">{{ $errors->first('occupation') }}</strong>-->
                                        <!--            </span>-->
                                        <!--        @endif-->
                                        <!--    </div>-->
                                        <!--</div>-->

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

                    {{--Spiecal Visa--}}
                    {{-- @if($webvisa->specialvisashow==1)
                    <div class="row">
                        <div class="col-md-12">
                            <h2 class="title">More Visa For Skilled People</h2>

                            <div class="bdcs-carousel owl-carousel" style="margin-top: 15px;">
                                @foreach($webspecialvisa as $row)
                                <div class="signle-bdcs specialvisa">
                                    <a class="bdcss-link" href="{{url('/specialvisa/details/')}}/{{$row->slug}}">
                                        <div class="img">
                                            @if(file_exists(public_path().'/web/visatype/'.$row->img) && $row->img != null)
                                                <img src="{{asset('web/visatype')}}/{{$row->img}}" alt="{{$row->alt_tag}}" title="{{$row->alt_tag}}">
                                            @else
                                                <img src="{{asset('site/img/default.png')}}" alt="Default">
                                            @endif
                                        </div>
                                        <div class="content">
                                            <p class="bdcss-title">{{@$row->name}}</p>
                                            <p class="bdcss-title-2">
                                                {{ str_limit(strip_tags($row->details), 100) }}
                                                @if (strlen(strip_tags($row->details)) > 100)
                                                @endif
                                            </p>
                                            <p class="bdcss-link">Learn More</p>
                                            
                                        </div>
                                    </a>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                    <br/> --}}
                    
                    
                    
                    {{--related visa--}}
                    
                    {{-- @if(count($webvisa->web_related_visa)>0)
					<div class="row">
						<div class="col-md-12">
							<h3 class="title">Related Visa</h3><br/>
							<div class="bdcs-carousel owl-carousel">
								@foreach($webvisa->web_related_visa as $row)
									<div class="signle-bdcs specialvisa">
										<a href="{{ url('/service/details')}}/{{@$row->visatype->slug}}">
											<div class="img">
												@if(file_exists(public_path().'/web/visatype/'.@$row->visatype->img) && @$row->visatype->img != null)
													<img src="{{asset('web/visatype')}}/{{@$row->visatype->img}}" alt="{{$row->visatype->alt_tag}}" title="{{$row->visatype->alt_tag}}">
												@else
													<img src="{{asset('site/img/default.png')}}" alt="Default">
												@endif
											</div>
											<div class="content">
												<p class="bdcss-title">{{@$row->visatype->name}}</p>
												<p class="bdcss-title-2">
													{{ str_limit(strip_tags(@$row->visatype->details), 100) }}
													@if (strlen(strip_tags(@$row->visatype->details)) > 100)
													@endif
												</p>
												<p class="bdcss-link">Learn More</p>
											</div>
										</a>
									</div>
								@endforeach
							</div>
						</div>
					</div>
					@endif
					<br/> --}}
                    
                    
                </div>
                {{-- Right Sidebar --}}

                <div class="col-lg-4 offset-lg-0 col-md-6 offset-md-3 col-sm-8 offset-sm-2 col-12">
                    <div class="sd-sidebar" id="sidebar">
                        <div class="sd-sidebar">
                            {{-- @if(count($casestudy)>0)
                            <div class="sdsw-feature sd-sidebar-widget">
                                <h3 class="title">Related Cases</h3>
                                <ul class="list">
                                    @foreach($casestudy as $row)
                                        <li>
                                            <a href="{{url('/case-study/details/')}}/{{@$row->case_study->slug}}">
                                                <span class="img">
                                                    @if(file_exists(public_path().'/site/img/case_study/'.@$row->case_study->image) && @$row->case_study->image != null)
                                                        <img src="{{asset('site/img/case_study')}}/{{@$row->case_study->image}}" alt="{{@$row->case_study->title}}" title="{{@$row->case_study->title}}">
                                                    @else
                                                        <img src="{{asset('site/img/default.png')}}" alt="Default">
                                                    @endif
                                                </span>
                                                <span class="content">
                                                    <span class="name">{{@$row->case_study->title}}</span>
                                                </span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif --}}
                            
                            @include('site.consultation')

                            {{-- @if(count($webknowledge) > 0)
                            <div class="sdsw-links sd-sidebar-widget">
                                <h3 class="title">Knowledge</h3>
                                <ul class="links">
                                    @foreach($webknowledge as $row)
                                        <li>
                                            <!--<a href="{{url('/knowledge/details')}}/{{@$row->knowledge->slug}}"><span><i class="fas fa-angle-right"></i></span> {{@$row->knowledge->title}}</a>-->
                                        </li>
                                    @endforeach

                                </ul>
                            </div>
                            @endif --}}


                            @include('site.contact_sidebar')
                        </div>
                    </div>
                </div>
                {{--End Right Sidebar--}}


            {{-- </div> --}}
        </div>
    </div>
    <!-- service-details-area-end -->

@endsection

@push('js') 
 
 {!! NoCaptcha::renderJs() !!}

 
<script>
    $(document).ready(function () {
        if($(window).width() > 767){
            setTimeout(function () {
                set_box();
                set_specialvisa();
                set_relatedvisa();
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
    function set_specialvisa() {
        var max = 0;
        $('.specialvisa').each(function(){
            var curr = parseInt($(this).css('height'));
            if(curr > max){
                max = curr;
            }
        });
        $('.specialvisa').css('height',max);
    }
    function set_relatedvisa() {
        var max = 0;
        $('.relatedvisa').each(function(){
            var curr = parseInt($(this).css('height'));
            if(curr > max){
                max = curr;
            }
        });
        $('.relatedvisa').css('height',max);
    }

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
<script type="application/ld+json">
{
"@context": "https://schema.org",
"@type": "BreadcrumbList",
"@id": "https://eduaid.net/business-migration#breadcrumb",
"itemListElement": [{
"@type": "ListItem",
"position": 1,
"item": {
"@id": "https://eduaid.net",
"url": "https://eduaid.net",
"@type": "WebPage",
"name": "Home",
"image": "https://www.eduaid.net/site/img/slider/5dbebee26c4f5.jpg"
}
},{
"@type": "ListItem",
"position": 2,
"item": {
"@id": "https://eduaid.net/business-migration",
"url": "https://eduaid.net/business-migration",
"@type": "WebPage",
"name": "Business Migration",
"image": "https://www.eduaid.net/web/visatype/1611777441252811.jpg"
}

}]
}
</script>

@endpush
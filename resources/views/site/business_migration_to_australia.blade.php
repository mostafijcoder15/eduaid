@extends('site.layout')

@section('head')
    <title>Business Migration to Australia | eduaid Immigration Services</title>
    <meta name="description" content="Business Innovation and Investment (Provisional) visa (subclass 188) is the leading pathway for business migration to Australia!">
    <meta property="og:title" content="Business Migration to Australia | eduaid Immigration Services">
    <meta property="og:url" content="https://www.eduaid.net/business-migration-to-australia">
    <meta property="og:image" content="https://www.eduaid.net/web/visatype/1613220310856058.jpg">
    <link rel="canonical" href="https://www.eduaid.net/business-migration-to-australia"/> 
    <meta name="og:description" content="Business Innovation and Investment (Provisional) visa (subclass 188) is the leading pathway for business migration to Australia!">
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

        .h3-title {
            color: #333333;
            font-size: 16px;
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
    </style>
    <!-- breadcumb-area-start -->
    <div class="breadcumb-area bg-with-black">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcumb">

                        <ul class="links">
                            <li><a href="{{route('site-home')}}">Home</a></li>
                            <li><a href="{{route('business-migration-to-australia')}}">Business Migration to Australia</a></li> 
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
                             <!--<img src="https://www.eduaid.net/web/visatype/1613220310856058.jpg" alt="Business Visa Australia">-->
                       {{--  @endif --}}
                        <h1 class="bd-title"> Business Migration to Australia</h1>
                       
                       <p>
                           For new or existing business investors and entrepreneurs interested in taking their business and investment activities to Australia, the Business Innovation and Investment (Provisional) visa (subclass 188) is the leading pathway for Australian business immigration!
                           
                           
                       </p>
                       
                       <p class="p-text">
                           The benefits of Australia’s subclass 188 visa include:
                           
                           <ul>
                               <li> Operating a new or an already existing business in Australia;
   </li>                       <li> Having a pathway to Australian PR leading to Australian citizenship and an Australian passport;   </li>
                               <li> Travelling to Australia with your partner and children;   </li>
                               <li> Free primary and secondary education for your children in Australia;    </li>
                               <li> Pathway to Australia’s public healthcare scheme - Medicare.  </li>
                               
                               
                               </ul>
                           </p>
                           
                           
 <p class="p-text">The subclass 188 visa has four streams for applicants with overall successful business careers:
     
     <ul>
                               <li> Business Innovation stream (subclass 188A);  </li>
                               <li> Investor stream (subclass 188B);  </li>
                               <li> Significant Investor stream (subclass 188C); and  </li>
                               <li> Entrepreneur stream (subclass 188E).   </li>
                              
                               
                               </ul>
                               
                               Each stream has its own set of eligibility requirements for business migrants looking to move to Australia. The eligibility requirements for each stream includes:
                           </p>
                           
                           
                           
                           
                           <h2 class="h2-title">Business Innovation stream (subclass 188A) </h2>
                            <p class="p-text">
                                
                               <li> Being nominated by an Australian State or Territory government; </li>
                               <li> Own personal and business assets worth AUD1.25 million;  </li>
                               <li> Having an annual turnover of AUD 750,000.  </li>
                               
                                
                           </p>
                           
                           <h2 class="h2-title"> Investor stream (subclass 188B) </h2>
                           
                            <p class="p-text">
                                
                                <li> Being nominated by an Australian State or Territory government; </li>
                               <li>  Making investments worth AUD2.5 million in Australian businesses;  </li>
                              
                           </p>
                           
                           <h2 class="h2-title"> Significant Investor stream (subclass 188C) </h2>
                            <p class="p-text">
                                
                                
                               <li> Being nominated by an Australian State or Territory government;  </li>
                               <li>  Being able to invest at least AUD5 million in qualifying businesses in Australia;</li>

                           </p>
                          
                            <h2 class="h2-title"> Entrepreneur stream (subclass 188E)</h2>
                           
                            <p class="p-text">
                                
                                <li>Being nominated by an Australian State or Territory government;  </li>
                               <li> Undertaking, or willing to undertake, a complying entrepreneur activity which will lead to the commercialisation of a product or service in Australia after immigration;  </li>
                               <li> Undertaking, or willing to undertake, a complying entrepreneur activity which will lead to the development of an enterprise or business in Australia after immigration;  </li>
                              
                           </p>
                           <h3 class="h3-title">How to apply </h3>
                           

                            <p class="p-text">
                                To register your interest, set up a meeting with our expert consultants at eduaid by clicking here!  <br/> 
You can also give us a call, send us an email, or visit any of our globally established offices for more information on the ins and outs of Australian immigration!

 <table border="1" cellspacing="0" style="width:100%">
	<tbody>
		<tr>
			<td style="width:233.75pt">
			<p><strong>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Visa Stream</strong></p>
			</td>
			<td style="width:233.75pt">
			<p><strong>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;Requirements</strong></p>
			</td>
		</tr>
		<tr>
			<td style="width:233.75pt">
			<p><strong>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Business Innovation Stream (188A)</strong></p>
			</td>
			<td style="width:233.75pt">
			<ul>
				<li>Own personal and business assets worth AUD1.25 million;</li>
				<li>Have an annual turnover of AUD750,000;</li>
				<li>Be nominated by an Australian State or Territory government.</li>
			</ul>
			</td>
		</tr>
		<tr>
			<td style="width:233.75pt">
			<p><strong>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Entrepreneur Stream(188E)</strong></p>
			</td>
			<td style="width:233.75pt">
			<ul>
				<li>Be nominated by an Australian State or Territory government;</li>
			</ul>
			</td>
		</tr>
		<tr>
			<td style="width:233.75pt">
			<p><strong>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Investor Stream(188B)</strong></p>
			</td>
			<td style="width:233.75pt">
			<ul>
				<li>Investment of AUD2.5 million;
				<ul style="list-style-type:disc">
					<li>AUD1.25 million in managed funds;</li>
					<li>AUD750,000 in approved managed funds;</li>
					<li>AUD500,000 in Australian VC and growth private equity funds;</li>
				</ul>
				</li>
			</ul>

			<ul>
				<li>Be nominated by an Australian State or Territory government;</li>
			</ul>
			</td>
		</tr>
		<tr>
			<td style="width:233.75pt">
			<p><strong>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;Significant Investor Stream (188C)</strong></p>
			</td>
			<td style="width:233.75pt">
			<p>&nbsp;</p>

			<ul>
				<li>Investment of AUD5 million;
				<ul style="list-style-type:disc">
					<li>AUD2.5 million in managed funds;</li>
					<li>AUD1.5 million in approved managed funds;</li>
					<li>AUD1 million in Australian VC and growth private equity funds;</li>
				</ul>
				</li>
			</ul>

			<ul>
				<li>Be nominated by an Australian State or Territory government;</li>
			</ul>
			</td>
		</tr>
	</tbody>
</table>

<strong>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Table: Business Innovation and Investment Program (BIIP) requirements for 2021-22 migration year</strong></p>


                          <h3 class="h3-title">FAQs</h3>      
                           
                           
                            <p class="p-text">
                                <ol>
                             
<li>How long is the processing time for business visas to Australia?

<br>- Business visas to Australia usually take between 1 to 1.5 years for processing. </li>

<li>Can I become an Australian citizen after applying for Australian immigration with the subclass 188 visa?
<br>- If you successfully obtain a subclass 188 visa, you will eventually become an Australian permanent resident. Afterwards, you can apply for Australian citizenship if you can satisfy certain qualifying conditions! </li>

<li> 	Is it mandatory for business visa applicants to Australia to be aged under 55?
<br>- No! There are exemptions to the age requirement when applying for a business visa to Australia. You can get more information on the age requirement waiver by contacting our expert consultants! </li>

<li> Can I apply for Australian business immigration with an unfavorable academic record or English language ability?
<br>- Yes, you can still apply for Australian business immigration even if you do not have any academic qualifications or English language ability! You can contact us for more information.</li>

<li> Do I need to establish the same business as my current one after immigrating to Australia?
<br>- No, it is not mandatory to establish the same as your existing business after you immigrate to Australia! </li>

<li> What are the risks I have to face when applying for a business visa to Australia?
<br>-The first step in applying for Australian business visas is evaluating your profile, which we do for free when you contact us. We also study and evaluate other risk analysis factors. You can get in touch with us to learn more about our risk analysis process! </li>

<li> Whom can I include in my application as dependent for a business visa to Australia?
<br>-You can include your spouse and children who are unmarried and under 23 years old in your application. You can find out more on this condition by contacting us! </li>
</ol>

                           </p>
                           
                           
                            <br/>
                       
                        <p class="p-text">Australia is one of the most pursued migration destinations in the world. Ever since the turn of the millennium, more than 100,000 permanent migrants travelled to Australia every year under its various migration programs. Since 2005-2006, the number of permanent migrants moving to Australia exceeded 150,000 people each year. Temporary migration numbers are even higher; Australia welcomed more than 135,000 temporary migrants in 1996-1997, and the number of temporary migrants to Australia increased to almost 400,000 in 2015-2016.</p> 
                        <img src="https://www.eduaid.net/web/visatype/1613220310856058.jpg" alt="Business migration Australia">
                        <p class="p-text">While Australia is a dream destination for international students and skilled migrants, it is business migration to Australia that stands out over all other Australian immigration programs. Australia’s business programs are extremely popular among successful business people, new or existing business entrepreneurs and investors, and rightly so – few countries can match what Australia has to offer in business and investment activities to investors and entrepreneurs looking to apply for business visas to Australia.</p> 

                        <h2 class="h2-title">What is Business Migration to Australia?</h2>

                        <p class="p-text">It is an Australia immigration program that allows successful businessmen and women, investors, venture capitalists and entrepreneurs to contribute to the Australian economy by either purchasing or investing in Australian businesses. Business migrants to Australia can conduct business operations as business owners in Australia, manifest startup ideas to start new businesses in the country or invest in existing Australian businesses. Many applicants who successfully obtain business visas for Australian immigration are granted permanent residency in the country by the Australian Federal Government and can travel to and live in Australia indefinitely with their family members, enjoying the same benefits as Australian permanent residents.</p> 

                        <h2 class="h2-title">Opportunities in Australia for business migrants</h2>

                        <p class="p-text">Australia has one of the strongest and most stable economies in the world. As a result, the country naturally attracts new or existing entrepreneurs, investors and business magnates from all around the world as business migrants.</p> 

                        <p class="p-text">Australia was buzzing with business opportunities before the pandemic disrupted international travel, leading to the highest levels of business migrant intake in recent years. However, it is the post-pandemic business innovation opportunities that stand out more.</p> 

                        <p class="p-text">While most would be forgiven for thinking that the screeching halt to international travel brought about by the coronavirus outbreak would signal a lengthy layoff for Australian business immigration, it is, in fact, the opposite that has happened. As a result of the global lockdowns and travel restrictions, Australia had to experience a clipped number of business migrants arriving in the country for the better part of a year. However, before international travel was halted by Covid-19, the Australian government had already sanctioned several development projects to urbanise the country’s regions and territories. After lockdowns were imposed and international travel was restricted, these development projects lost momentum.
As regional Australia experienced a surge in population throughout the lockdowns, the regions’ need for investors and entrepreneurs became increasingly apparent – so much so that the Commonwealth Bank of Australia even highlighted the increased opportunities for businesses in Australia. Now that international travel is slowly beginning to gather pace, business innovation, investment and entrepreneurial opportunities in Australia remain on the rise, leading to increased interest among investors and entrepreneurs for immigrating to Australia.
</p> 

                        

                        <h2 class="h2-title">Pathways and requirements for Australian business immigration</h2>

                        <p class="p-text">Applicants can apply for several business visas – both temporary and permanent – for Australian immigration. Temporary visas, such as the subclass 188 visa streams, allow existing business people to travel to Australia and conduct business affairs for a fixed period of time, while permanent visas, such as the Significant Business History Stream of the Business Talent visa and the Business Innovation Stream, lets business people travel to Australia with their families as permanent Australian residents.</p> 

                        <p class="p-text">For example, Australia’s Business Innovation and Investment (Provisional) visa (subclass 188) is a temporary business visa to Australia. To be eligible for this visa, applying business people are required to own business assets worth AUD 1.25 million, with an annual turnover of AUD 750,000. Candidates can apply for this visa under four streams – Business Innovation, Entrepreneur, Investor and Significant Investor. Although this is a five-year provisional business visa, it will still allow recipients to develop and establish a new business in Australia. Holders of this visa can also apply for a permanent business visa to Australia, sponsor eligible relatives to join them as permanent residents in Australia, and even go on to apply for Australian citizenship!</p> 

                        <p class="p-text">Another popular business visa to Australia among investors and entrepreneurs is the Business Innovation and Investment (Permanent) visa (subclass 888) – a permanent business visa to Australia. Holders of the previously mentioned subclass 188 visa can apply for this permanent visa after three years, provided they meet the requirements of this visa. With the subclass 888 visa, business migrants can continue their business affairs started under the previous provisional visa (subclass 188) and live in the country indefinitely. Business migrants holding this business innovation visa scheme can also sponsor their relatives to join them in Australia as permanent residents and apply for Australian citizenship down the line.</p> 

                        <p class="p-text">As part of the country’s business migration infrastructure shakeup, the requirements for the subclass 188 visa have been revamped, which came into effect from July 2021.</p>

                        <h2 class="h2-title">Benefits for Australian Business Migrants</h2>

                        <p class="p-text">Australia is always welcoming towards business migrants and provides several significant benefits to business migrants. Many temporary visas have pathways to permanent residency in Australia. Moreover, permanent business visas to Australia allows business migrants to travel to Australia with their relatives as permanent residents and enjoy the same benefits as every other Australian permanent resident – free healthcare under Australia’s public healthcare scheme, Medicare, free primary and secondary education for their children in Australia’s renowned education system, unparalleled safety and security for loved ones, and a higher quality of life in Australia’s culturally enriched and welcoming way of life.</p> 

                        <p class="p-text">Despite migration being slowed down by the pandemic, interest in business immigration to Australia remains as high as the pre-pandemic days – if not more. Australia has recently announced changes to its Business Innovation and Investment Program (BIIP) in order to boost the country’s economic benefits from incoming business migrants. As a result of the changes to Australia’s business immigration infrastructure, the country’s Department of Home Affairs is encouraging investors, entrepreneurs and talented businessmen and women to apply for business visas to Australia.</p> 

                        <p class="p-text">With vaccines already being administered to citizens of the world, it is only a matter of time before travel restrictions are lifted and borders are reopened for international travel in full force. As such, individuals keeping a keen eye on moving to Australia would be well advised to prepare for the application process, given that now is the right time to apply for business migration to Australia! 
                        <h2 class="h2-title"><br><a href="https://www.eduaid.net/service/details/188-visa" title="Business Innovation & Investment (Provisional) Visa | 188 visa">Learn more about Business Innovation & Investment (Provisional) Visa | 188 visa</a></h2>
                        
                        <h2 class="h2-title"><br><a href="https://www.eduaid.net/business-migration" title="Business Migration">Learn more about Business Migration</a></h2>
                        <h2 class="h2-title"><br><a href="https://www.eduaid.net/business-migration-to-canada" title="Business Migration To Canada">Learn more about Business Migration to Canada</a></h2>
                        
                        <h2 class="h2-title"><br><a href="https://www.eduaid.net/global-business-migration">Book a Consultation for Business Migration</a></h2>
                        <h2 class="h2-title"><br><a href="https://www.eduaid.net/skilled-migration">Book a Consultation for Skilled Migration</a></h2>
                        
                        
                        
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
</script>

<script type="application/ld+json">
{
"@context": "https://schema.org",
"@type": "BreadcrumbList",
"@id": "https://eduaid.net/business-migration-to-australia#breadcrumb",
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
},{
"@type": "ListItem",
"position": 3,
"item": {
"@id": "https://eduaid.net/business-migration-to-australia",
"url": "https://eduaid.net/business-migration-to-australia",
"@type": "WebPage",
"name": "Business Migration Australia",
"image": "https://www.eduaid.net/web/visatype/1613220310856058.jpg"
}
}]
}
</script>

@endpush
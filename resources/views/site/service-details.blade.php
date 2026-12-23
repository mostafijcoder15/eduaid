@extends('site.layout')

@section('head')

    <title>{{$webvisa->name }}</title>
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
    
    <link rel="canonical" href="https://www.eduaid.net/service/details/{{$webvisa->slug}}"/>
@endsection

@section('content')

    <style type="text/css">
        .content{
            padding: 10px 20px !important;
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
                            <li><a href="{{route('site-services')}}">Services</a></li>
                            <li><a href="#">{{$webvisa->name}}</a></li>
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
                        @if(file_exists(public_path().'/web/visatype/'.$webvisa->img) && $webvisa->img != null)
                            <div class="bd-img">
                                <img src="{{asset('web/visatype')}}/{{$webvisa->img}}" alt="{{$webvisa->alt_tag}}" title="{{$webvisa->alt_tag}}">
                            </div>
                        @else
                            <img src="{{asset('web/visatype/default.png')}}" alt="Default">
                        @endif
                        <h1 class="bd-title">{{$webvisa->name}}</h1>
                        <p class="bd-text">
                            {!! $webvisa->details !!}
                        </p>
                        <br>
                        @if(count($webvisa->childs)>0)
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
                        @endif
                    </div>

                    {{--Spiecal Visa--}}
                    @if($webvisa->specialvisashow==1)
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
                    <br/>
                    
                    
                    
                    {{--related visa--}}
                    
                    @if(count($webvisa->web_related_visa)>0)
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
					<br/>
                    
                    
                </div>
                {{-- Right Sidebar --}}

                <div class="col-lg-4 offset-lg-0 col-md-6 offset-md-3 col-sm-8 offset-sm-2 col-12">
                    <div class="sd-sidebar" id="sidebar">
                        <div class="sd-sidebar">
                            @if(count($casestudy)>0)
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
                            @endif
                            
                            @include('site.consultation')
                            {{--

                            @if(count($webknowledge) > 0)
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
                            @endif
                            --}}


                            @include('site.contact_sidebar')
                        </div>
                    </div>
                </div>
                {{--End Right Sidebar--}}


            </div>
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

@endpush
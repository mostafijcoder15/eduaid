@extends('site.layout')

@section('head')  
    <title>{{$seo->page_title}}</title>
    <meta property="og:title" content="{{$seo->page_title}}">
    <meta property="og:image" content="{{asset('site/img/seo')}}/{{$seo->image}}">
    <meta name="description" content="{{$seo->description}}">
    <meta name="keywords" content="{{$seo->keyword}}">
@endsection

@section('content')
    <!-- breadcumb-area-end -->
    <!-- page-blog-area-start -->
    <div class="page-blog-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12 mx-auto">
                    <div class="page-blog">
                       <h1>eduaid – Become a Partner</h1>
                        <p> 
                        Every year, we help hundreds of skilled individuals, investors and entrepreneurs realise their dream of moving abroad. With offices in two of the most popular migration destinations in the world – Australia and Canada, our pool of clients is reaching numbers higher than ever before. Our expert migration agents and lawyers are registered with the Migration Agents Registration Authority – MARA (Australia), Regulated Canadian Immigration Consultants – RCIC (Canada), and Immigration Advisers Authority – IAA (New Zealand). Their dedication and expertise ensure that scores of migrants get the chance to enjoy a new lifestyle, economic and social security, and new opportunities in life!
                        <br/>
                        <strong>Benefits of joining the eduaid Partner Community:</strong>

                        Gain reliability: MARA and RCIC consultants will handle all the cases, provides credibility in your service industry. 
                        <br/>
                         <strong>Empowering your business:</strong> Introducing eduaid’s services add value and enhance the position of your company in the marketplace. 
                        <br/>
                        <strong>Catch the pace:</strong> Migration policy is always changing. As our consultants are always up to date with the latest or upcoming information, it will help to serve your clients with conﬁdence and ease. 
                        <br/>
                        <strong>Earn profits:</strong> Put on our services, assures a valuable contribution to your business. 
                        <br/>
                        <strong>Enabling your growth:</strong> We always consider our partners as part of the company, so we are persistently acquainted with innovative programs speciﬁcally designed to drive demand
                        <br/>
                        In short, if you are in services industry or planning to step in this business your client pool or your network of connections, and our ability and expertise in helping aspiring migrants realise their dream of skilled and business migration, is a powerful yet welcome combination. Collaborating with us will help drive up your revenue and strengthen your reputation.
                        <br/>
                        After all, teamwork makes the dream work!
                        <br/>
                        We are hoping to hear back from you soon! 
                        <br/>
                        Team eduaid
                        <br/>
                        <a href="mailto:info@eduaid.net" title="Mail to us">info@eduaid.net</a>
                        </p>
                        <div class="video-box mt-5">
                            <video width="100%" height="450" poster="http://rivendellbd.com/eduaid-video/eduaid-video-poster.png" controls>
                              <source src="http://rivendellbd.com/eduaid-video/eduaid business visa proposition.mp4" type="video/mp4">
                              <source src="http://rivendellbd.com/eduaid-video/eduaid business visa proposition.ogg" type="video/ogg">
                              Your browser does not support the video tag.
                            </video>
                        </div>
                    </div>
                   
                </div>
                <div class="clearfix"></div>
                <div class="col-md-12 col-lg-12 col-12 mx-auto mt-5">
                    <h2 class="mb-5">Expression of interest form</h2>
                    <form id="myform" action="{{ route('became-a-partner-store') }}" method="POST" class="form-horizontal" role="form">
                        <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
                        
                        <div class="row">
                            <div class="col-lg-6 col-sm-6 col-12">
                                <div class="cf-box">
                                    <input placeholder="Your Name Company Name" id="company_name" name="company_name" type="text">
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6 col-12">
                                <div class="cf-box">
                                    <input placeholder="email Address*" id="email" name="email" required="" type="text">
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6 col-12">
                                <div class="cf-box">
                                    <input placeholder="Contact Number*" id="number" name="number" required="" type="text">
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6 col-12">
                                <div class="cf-box">

                                   <select name="country" required="required">
                                        <option value="">----- Location of the main office ------</option>
                                        @foreach($countries as $country)
                                         <option value="{{ $country->name}}">{{ $country->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-12 col-sm-12 col-12">
                                <div class="cf-box">
                                    <input placeholder="Where you want to offer our services?" id="offer_our_services" name="offer_our_services" type="text">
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
        </div>
    </div>
@endsection
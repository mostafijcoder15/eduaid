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
                       <h1>Registration</h1>
                        <p>Please Register your interest with following details and one of our Relationship Officers will contact you soon</p>
                    </div>
                   
                </div>
                <div class="clearfix"></div>
                <div class="col-md-12 col-lg-12 col-12 mx-auto mt-5">
                    <h2 class="mb-5">Expression of interest form</h2>
                    <form id="myform" action="{{ route('site-registration-store') }}" method="POST" class="form-horizontal" role="form">
                        <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
                        
                        <div class="row">
                            <div class="col-lg-6 col-sm-6 col-12">
                                <label for="name">Name <small class="text-success">*</small></label>
                                <div class="cf-box">
                                    <input placeholder="Name" id="name" name="name" type="text">
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6 col-12">
                                <label for="number">Contact Number <small class="text-success">*</small></label>
                                <div class="cf-box">
                                    <input placeholder="Contact Number*" id="number" name="number" required="" type="text">
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6 col-12">
                                <label for="email">Email<small class="text-success">*</small></label>
                                <div class="cf-box">
                                    <input placeholder="email Address*" id="email" name="email" required="" type="text">
                                </div>
                            </div>
                            
                            <div class="col-lg-6 col-sm-6 col-12">
                                <label for="file">Attach file: Resume/ Relevant document</label>
                                <div class="cf-box">
                                  <input type="file" id="file" name="file" accept="" class="form-control">
                                </div>
                            </div>
                            <div class="col-lg-12 col-sm-12 col-12">
                                <label for="msg">Message</label>
                                <div class="cf-box">
                                    <textarea class="contact-textarea" placeholder="Message" id="msg" name="msg"></textarea>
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
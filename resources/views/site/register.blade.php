@extends('site.layout')
@section('head')
@foreach($seo as $data)
    <title>Eduaid || {{$data->page_name}}</title>
    <meta property="og:title" content="{{$data->page_name}}">
    

    <meta property="og:image" content="{{asset('site/img/seo')}}/{{$data->image}}">
    <meta name="description" content="{{$data->description}}">
    <meta name="keywords" content="{{$data->keyword}}">

@endforeach

@endsection
@section('content')
 <!-- breadcumb-area-start -->
    <div class="breadcumb-area bg-with-black">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcumb">
                        <h2 class="name">Register</h2>
                        <ul class="links">
                            <li><a href="{{route('site-register')}}">Home</a></li>
                            <li><a href="#">Register</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>


        <div class="container">

            <div class="row">
                <div class="col-12">
                    <div class="question-form-area">
                        <div class="cf-msg"></div>
                        <form action="" method="post" id="cf">
                            <div class="row">
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="cf-box">
                                        <input type="text" placeholder="Name" id="fname" name="fname" required="" class="custom_input">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="cf-box">
                                        <input type="text" placeholder="Email" id="email" name="email" required="" class="custom_input">
                                    </div>
                                </div>



                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="cf-box">
                                        <input type="password" placeholder="*****" id="fname" name="fname" required="" class="custom_input">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="cf-box">
                                        <input type="password" placeholder="*****" id="email" name="email" required="" class="custom_input">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 col-12">
                                    <div class="cf-box">
                                        <input type="file"  name="email" class="custom_input">
                                    </div>
                                </div>



                                <div class="col-lg-12 col-sm-12 col-12">
                                    <div class="cf-box">
                                        <button id="submit" class="cont-submit btn-contact" name="submit">REGISTER</button><br/>
                                        <p class="text-left">
                                            <a href="{{ url('/login') }}"  class="text-small" title="Login Here">
                                            Already have an account?
                                            </a>
                                        </p>

                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    <!-- contact-send-msg-area-end -->
@endsection
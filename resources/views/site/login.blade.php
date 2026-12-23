@extends('site.layout')
@section('head')
    @foreach($seo as $data)
        <title>eduaid || {{$data->page_name}}</title>
        <meta property="og:title" content="{{$data->page_name}}">
        <meta property="og:image" content="{{asset('site/img/seo')}}/{{$data->image}}">
        <meta name="description" content="{{$data->description}}">
        <meta name="keywords" content="{{$data->keyword}}">
        <link rel="canonical" href="https://www.eduaid.net/web-profile/login"/>

    @endforeach

@endsection
@section('content')
    <!-- breadcumb-area-start -->
    <div class="breadcumb-area bg-with-black">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcumb">
                        <h1 class="name">Login</h1>
                        <ul class="links">
                            <li><a href="{{route('site-login')}}">Home</a></li>
                            <li><a href="#">Login</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>


        <div class="container">

            <div class="row">
                <div class="col-lg-12">
                    <div class="question-form-area">
                        <div class="cf-msg"></div>
                        <form action="" method="post" id="cf">
                            <div class="row">
                                <div class="col-lg-12 col-sm-6 col-12">
                                    <div class="cf-box">
                                        <input type="email" placeholder="Email" id="fname" name="fname" required="" class="custom_input">
                                    </div>
                                </div>
                                <div class="col-lg-12 col-sm-6 col-12">
                                    <div class="cf-box">
                                        <input type="password" placeholder="*****" id="email" name="email" required="" class="custom_input">
                                    </div>
                                </div>



                                <div class="col-lg-12 col-sm-12 col-12">
                                    <div class="cf-box">
                                        <button id="submit" class="cont-submit btn-contact" name="submit">LOGIN</button><br/>
                                        <p class="text-left">
                                            <a href="{{ url('/register') }}"  class="text-small" title="Register Here">
                                                Create an account?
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
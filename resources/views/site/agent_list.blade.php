@extends('site.layout')
@section('head')

        <title>Eduaid || Agent List</title>
        <meta property="og:title" content="">
        <meta property="og:image" content="">
        <meta name="description" content="">
        <meta name="keywords" content="">


@endsection
@section('content')
    <!-- breadcumb-area-start -->
    <div class="breadcumb-area bg-with-black">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcumb">
                        <h2 class="name">Agent list</h2>
                        <ul class="links">
                            <li><a href="#">Home</a></li>
                            <li><a href="#">Agent List</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <br/>
    <div class="container">
        <div class="row">

            <div class="col-lg-12">
                <h2 class="text-center">Our Agent List</h2>
                <br/>
            </div>
            <div class="col-lg-3 offset-lg-0 col-md-6 offset-md-0 col-sm-8 offset-sm-2 col-12">
                <div class="h2-single-case-study">
                    <div class="img">
                        <img src="{{asset('site/img/home2/case-1.jpg')}}" alt="Energy Solutions">
                    </div>
                    <div class="content">
                        <h6 class="name">Energy Solutions</h6>
                        <h6 class="link"><a href="{{route('web-agent-list-form')}}">Driving towards the Future of Logistic &amp; Transportation</a></h6>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 offset-lg-0 col-md-6 offset-md-0 col-sm-8 offset-sm-2 col-12">
                <div class="h2-single-case-study">
                    <div class="img">
                        <img src="{{asset('site/img/home2/case-1.jpg')}}" alt="Financing Management">
                    </div>
                    <div class="content">
                        <h6 class="name">Financing Management</h6>
                        <h6 class="link"><a href="{{route('web-agent-list-form')}}">Using Leading Edge Technology and Sources from Modern Tech</a></h6>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 offset-lg-0 col-md-6 offset-md-0 col-sm-8 offset-sm-2 col-12">
                <div class="h2-single-case-study">
                    <div class="img">
                        <img src="{{asset('site/img/home2/case-1.jpg')}}" alt="Business Services">
                    </div>
                    <div class="content">
                        <h6 class="name">Business Services</h6>
                        <h6 class="link"><a href="{{route('web-agent-list-form')}}">Consumer System Relationship and Management Services</a></h6>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 offset-lg-0 col-md-6 offset-md-0 col-sm-8 offset-sm-2 col-12">
                <div class="h2-single-case-study">
                    <div class="img">
                        <img src="{{asset('site/img/home2/case-1.jpg')}}" alt="Business Services">
                    </div>
                    <div class="content">
                        <h6 class="name">Business Services</h6>
                        <h6 class="link"><a href="{{route('web-agent-list-form')}}">Consumer System Relationship and Management Services</a></h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection

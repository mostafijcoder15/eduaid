@extends('site.layout')
@section('head')
    <title>{{$page_title}}</title>
    <meta name="description" content="Migration to Australia & Canada">
@endsection
@section('content')
<div class="breadcumb-area bg-with-black">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcumb">
                    <h2 class="name">{{$page_name}}</h2>
                    <ul class="links">
                        <li><a href="{{route('site-home')}}">Home</a></li>
                        <li><a href="#">{{$page_name}}</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="about-tab-area">
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <h3>Package: {{$package->name}} (for {{$package->package_for}})</h3>
                <div class="about_content">
                    <p>{!! $package->description !!}</p>
                </div>
                <br>
                <div class="text-center">
                    <div class="sc-consultant">
                        <a class="link text-uppercase" href="{{ url('/web-payment-proceed') }}/{{$package->id}}">Procced to Payment</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
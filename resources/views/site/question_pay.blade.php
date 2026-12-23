@extends('site.layout')
@section('head')
    <title>{{$page_title}}</title>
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
                <ul>
                    <li>Select a visa category and ask a question online 24/7. You will get your answer within 24 hours!</li>
                    <li>Your answer will be delivered by one of our highly experienced Registered Migration Agents of Australia.</li>
                    <li>You will be charged only AUD 19 for your question.</li>
                    <li>If your answer is not provided, you will get the full money back.</li>
                    <li>Secure payment powered by PayPal.</li>
                </ul>
                <br>
                <div class="text-center">
                    <div class="sc-consultant">
                        <a class="link text-uppercase" href="{{url('/ask-an-agent-proceed-to-pay')}}/{{$id}}">Procced to Payment</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
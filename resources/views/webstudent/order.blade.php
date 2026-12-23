@extends('site.layout')

@push('css')

    <style type="text/css">

        header{

            display: none;
        }



    </style>

@endpush

@section('content')
    <nav class="navbar navbar-expand-lg" style="background-color: #39444e !important;">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="{{asset('site/img/home1/footer-logo.png')}}" class="img-responsive" style="width: 150px;">
            </a>

            <a class="btn btn-style-1 btn-xs" href="{{ route('studentlogout') }}">Logout</a>

        </div>
    </nav>
    <div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 col-md-2 col-sm-3 col-xs-2">
            <div class="row">
                <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical" style="width: 100%; background: #fff; min-height: 500px; box-shadow: 1px 3px 7px rgba(0, 0, 0, 0.3);">
                    <br/>

                    @include('webstudent.nav')


                </div>
            </div>

        </div>
        <div class="col-md-9 col-lg-9 col-sm-9 col-xs-10">
            <div class="tab-content" id="v-pills-tabContent">

                @if (\Session::has('success'))
                    <div class="alert alert-success">

                            <h3>{!! \Session::get('success') !!}</h3>

                    </div>
                @endif




                    <form class="w3-container w3-display-middle w3-card-4 " method="POST" id="payment-form"  action="/payment/add-funds/paypal">
                        {{ csrf_field() }}
                        <h2 class="w3-text-blue">Payment Form</h2>
                        <p>Demo PayPal form - Integrating paypal in laravel</p>
                        <p>
                            <label class="w3-text-blue"><b>Enter Amount</b></label>
                            <input class="w3-input w3-border" name="amount" type="text"></p>
                        <button class="w3-btn w3-blue">Pay with PayPal</button></p>
                    </form>






            </div>
        </div>
    </div>
</div>
<br/>
@endsection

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
                <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical" style="width: 100%; background: #fff; min-height: 500px; box-shadow: 1px 3px 7px rgba(0, 0, 0, 0.3)">
                    <br/>

                    @include('webstudent.nav')


                </div>
            </div>

        </div>
        <div class="col-md-10 col-lg-10 col-sm-9 col-xs-10">

            <br/>
            <div class="tab-content" id="v-pills-tabContent">

                @if (\Session::has('success'))
                    <div class="alert alert-success">

                            <h3>{!! \Session::get('success') !!}</h3>

                    </div>
                @endif



                    <div class="container">
                        <div class='row'>
                            <div class='col-md-4'></div>
                            <div class='col-md-4'>
                                <form class="form-horizontal" method="POST" id="payment-form" role="form" action="{!!route('addmoney.stripe')!!}" >
                                    {{ csrf_field() }}

                                    <div class='form-row'>
                                        <div class='col-xs-12 form-group card required'>
                                            <label class='control-label'>Card Number</label>
                                            <input autocomplete='off' class='form-control card-number' size='20' type='text' name="card_no">
                                        </div>
                                    </div>
                                    <div class='form-row'>
                                        <div class='col-xs-4 form-group cvc required'>
                                            <label class='control-label'>CVV</label>
                                            <input autocomplete='off' class='form-control card-cvc' placeholder='ex. 311' size='4' type='text' name="cvvNumber">
                                        </div>
                                        <div class='col-xs-4 form-group expiration required'>
                                            <label class='control-label'>Expiration</label>
                                            <input class='form-control card-expiry-month' placeholder='MM' size='2' type='text' name="ccExpiryMonth">
                                        </div>
                                        <div class='col-xs-4 form-group expiration required'>
                                            <label class='control-label'> </label>
                                            <input class='form-control card-expiry-year' placeholder='YYYY' size='4' type='text' name="ccExpiryYear">
                                            <input class='form-control card-expiry-year' placeholder='YYYY' size='4' type='hidden' name="amount" value="300">
                                        </div>
                                    </div>
                                    <div class='form-row'>
                                        <div class='col-md-12'>
                                            <div class='form-control total btn btn-info'>
                                                Total:
                                                <span class='amount'>$300</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class='form-row'>
                                        <div class='col-md-12 form-group'>
                                            <button class='form-control btn btn-primary submit-button' type='submit'>Pay »</button>
                                        </div>
                                    </div>
                                    <div class='form-row'>
                                        <div class='col-md-12 error form-group hide'>
                                            <div class='alert-danger alert'>
                                                Please correct the errors and try again.
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class='col-md-4'></div>
                        </div>
                    </div>


                    <div class="row">

                        <div class="col-lg-4 offset-lg-0 col-md-4 col-sm-6 col-xs-12">

                            <form class="form-horizontal" method="POST" id="payment-form" role="form" action="{!! URL::route('addmoney.stripe') !!}" >

                                {{ csrf_field() }}

                            <div class="single-pricing active">
                                <div class="top">

                                    <h2 class="name">Standard</h2>
                                    <h5 class="type">Consulting Pack</h5>
                                </div>
                                <div class="price">
                                    <h2 class="tag"><span>$</span>89</h2>
                                </div>
                                <div class="bottom">
                                    <ul class="feature">
                                        <li>Full Business Analyzing</li>
                                        <li>Next Accounting</li>
                                        <li>Online staff training</li>
                                        <li>Business Idea Ready</li>
                                    </ul>

                                    <input id="amount" type="hidden" class="custom_input" name="amount" value="89" autofocus>


                                    @if ($errors->has('amount'))
                                        <span class="help-block">
                                        <strong>{{ $errors->first('amount') }}</strong>
                                    </span>
                                    @endif

                                    <div class="buy">
                                        <button type="submit" class="btn btn-danger">
                                            Paywith Paypal
                                        </button>
                                    </div>
                                </div>
                            </div>

                            </form>
                        </div>
                        <div class="col-lg-4 offset-lg-0 col-md-4 col-sm-6 col-xs-12">


                            <form class="form-horizontal" method="POST" id="payment-form" role="form" action="{!! URL::route('addmoney.paypal') !!}" >
                                {{ csrf_field() }}

                            <div class="single-pricing">
                                <div class="top">
                                    <h2 class="name">Complete</h2>
                                    <h5 class="type">Consulting Pack</h5>
                                </div>
                                <div class="price">
                                    <h2 class="tag"><span>$</span>99</h2>
                                </div>
                                <div class="bottom">
                                    <ul class="feature">
                                        <li>Digital Transformation</li>
                                        <li>Supply Optimization</li>
                                        <li>Management + People</li>
                                        <li>Business Idea Ready</li>
                                    </ul>
                                    <input id="amount" type="hidden" class="custom_input" name="amount" value="99" autofocus>


                                    @if ($errors->has('amount'))
                                        <span class="help-block">
                                        <strong>{{ $errors->first('amount') }}</strong>
                                    </span>
                                    @endif

                                    <div class="buy">
                                        <button type="submit" class="btn btn-danger">
                                            Paywith Paypal
                                        </button>
                                    </div>
                                </div>
                            </div>

                            </form>
                        </div>
                        <div class="col-lg-4 offset-lg-0 col-md-4 col-sm-6 col-xs-12">

                            <form class="form-horizontal" method="POST" id="payment-form" role="form" action="{!! URL::route('addmoney.paypal') !!}" >
                                {{ csrf_field() }}

                            <div class="single-pricing">
                                <div class="top">
                                    <h2 class="name">Complete</h2>
                                    <h5 class="type">Consulting Pack</h5>
                                </div>
                                <div class="price">
                                    <h2 class="tag"><span>$</span>99</h2>
                                </div>
                                <div class="bottom">
                                    <ul class="feature">
                                        <li>Digital Transformation</li>
                                        <li>Supply Chain </li>
                                        <li>Management + People </li>
                                        <li>Business Idea Ready</li>
                                    </ul>
                                    <input id="amount" type="hidden" class="custom_input" name="amount" value="99" autofocus>


                                    @if ($errors->has('amount'))
                                        <span class="help-block">
                                        <strong>{{ $errors->first('amount') }}</strong>
                                    </span>
                                    @endif

                                    <div class="buy">
                                        <button type="submit" class="btn btn-danger">
                                            Paywith Paypal
                                        </button>
                                    </div>
                                </div>
                            </div>

                            </form>
                        </div>
                    </div>



            </div>
        </div>
    </div>
</div>
<br/>
@endsection


<!DOCTYPE html>
<html lang="en">
<head>
    <title>Revinr CRM</title>
    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->


    <!-- Meta -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="description" content="codedthemes">
    <meta name="keywords"
          content=", Responsive, Landing, Bootstrap, App, Template, Mobile, iOS, Android, apple, creative app">
    <meta name="author" content="codedthemes">

    <!-- Favicon icon -->
    <link rel="shortcut icon" href="{{ asset('/others/favicon.png') }}" type="image/x-icon">
    <link rel="icon" href="{{ asset('/others/favicon.png') }}" type="image/x-icon">

    <!-- Google font-->
   <link href="https://fonts.googleapis.com/css?family=Ubuntu:400,500,700" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="{{ asset('/admin/assets/css/font-awesome.min.css')}}" rel="stylesheet" type="text/css">

    <!--ico Fonts-->
    <link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/icon/icofont/css/icofont.css') }}">

    <!-- Required Fremwork -->
    <link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/bootstrap.min.css') }}">

    <!-- waves css -->
    <link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/waves.min.css') }}">

    <!-- Style.css -->
    <link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/main.css')}}">

    <!-- Responsive.css-->
    <link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/responsive.css')}}">

    <!--color css-->
    <link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/color-1.min.css')}}" id="color"/>

</head>
<body>
<section class="login p-fixed d-flex text-center login-bg">
    <!-- Container-fluid starts -->
    <div class="container-fluid">
        <div class="row">

            <div class="col-sm-12">
                <div class="login-card card-block">
                    <form class="md-float-material" method="POST" action="{{ route('expert-login-check') }}">
                        {{ csrf_field() }}
                        <div class="text-center">
                            <img src="{{ asset('/others/logo_revinr_black.png') }}">
                        </div>
                        <h3 class="text-center txt-primary">
                            Sign In to your account
                        </h3>
                        @if (Session::has('error'))
                            <div class="alert alert-danger">
                                    <strong>{{Session::get('error')}}</strong>
                            </div>
                        @endif
                        <div class="row">
                            <div class="col-md-12">
                                <div class="md-input-wrapper{{ $errors->has('email') ? ' has-error' : '' }}">
                                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="md-form-control" required="required" autofocus />
                                    <label>Email</label>
                                </div>
                                @if ($errors->has('email'))
                                    <span class="help-block" style="color:red">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
                            </div>
                            <div class="col-md-12">
                                <div class="md-input-wrapper{{ $errors->has('password') ? ' has-error' : '' }}">
                                    <input id="password" type="password" name="password" class="md-form-control" required="required"/>
                                    <label>Password</label>
                                     @if ($errors->has('password'))
                                        <span class="help-block" style="color:red">
                                            <strong>{{ $errors->first('password') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-6 col-xs-12">
                            <div class="rkmd-checkbox checkbox-rotate checkbox-ripple m-b-25">
                                <label class="input-checkbox checkbox-primary">
                                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }} id="checkbox">
                                    <span class="checkbox"></span>
                                </label>
                                <div class="captions">Remember Me</div>

                            </div>
                                </div>
                            {{-- <div class="col-sm-6 col-xs-12 forgot-phone text-right">
                                <a href="forgot-password.html" class="text-right f-w-600"> Forget Password?</a>
                            </div> --}}
                        </div>
                        <div class="row">
                            <div class="col-xs-10 offset-xs-1">
                                <button type="submit" class="btn btn-primary btn-md btn-block waves-effect text-center m-b-20">LOGIN</button>
                            </div>
                        </div>
                        <!-- <div class="card-footer"> -->
                        {{-- <div class="col-sm-12 col-xs-12 text-center">
                            <span class="text-muted">Don't have an account?</span>
                            <a href="register2.html" class="f-w-600 p-l-5">Sign up Now</a>
                        </div> --}}

                        <!-- </div> -->
                    </form>
                    <!-- end of form -->
                </div>
                <!-- end of login-card -->
            </div>
            <!-- end of col-sm-12 -->
        </div>
        <!-- end of row -->
    </div>
    <!-- end of container-fluid -->
</section>

<!-- Warning Section Starts -->
<!-- Older IE warning message -->
<!--[if lt IE 9]>
<div class="ie-warning">
    <h1>Warning!!</h1>
    <p>You are using an outdated version of Internet Explorer, please upgrade <br/>to any of the following web browsers to access this website.</p>
    <div class="iew-container">
        <ul class="iew-download">
            <li>
                <a href="http://www.google.com/chrome/">
                    <img src="assets/images/browser/chrome.png" alt="Chrome">
                    <div>Chrome</div>
                </a>
            </li>
            <li>
                <a href="https://www.mozilla.org/en-US/firefox/new/">
                    <img src="assets/images/browser/firefox.png" alt="Firefox">
                    <div>Firefox</div>
                </a>
            </li>
            <li>
                <a href="http://www.opera.com">
                    <img src="assets/images/browser/opera.png" alt="Opera">
                    <div>Opera</div>
                </a>
            </li>
            <li>
                <a href="https://www.apple.com/safari/">
                    <img src="assets/images/browser/safari.png" alt="Safari">
                    <div>Safari</div>
                </a>
            </li>
            <li>
                <a href="http://windows.microsoft.com/en-us/internet-explorer/download-ie">
                    <img src="assets/images/browser/ie.png" alt="">
                    <div>IE (9 & above)</div>
                </a>
            </li>
        </ul>
    </div>
    <p>Sorry for the inconvenience!</p>
</div>
<![endif]-->
<!-- Warning Section Ends -->
<!-- Required Jqurey -->
<style type="text/css">
    .has-error .checkbox,
    .has-error .checkbox-inline,
    .has-error .control-label,
    .has-error .form-control-feedback,
    .has-error .help-block,
    .has-error .radio,
    .has-error .radio-inline,
    .has-error.checkbox label,
    .has-error.checkbox-inline label,
    .has-error.radio label,
    .has-error.radio-inline label {
        color: #a94442
    }

    .has-error .form-control {
        border-color: #a94442;
        box-shadow: inset 0 1px 1px rgba(0, 0, 0, .075)
    }

    .has-error .form-control:focus {
        border-color: #843534;
        box-shadow: inset 0 1px 1px rgba(0, 0, 0, .075), 0 0 6px #ce8483
    }

    .has-error .input-group-addon {
        color: #a94442;
        border-color: #a94442;
        background-color: #f2dede
    }

    .login-bg {
        background: rgba(0, 0, 0, 0) linear-gradient(-180deg, #35e9f2 0%, #fff 69%) no-repeat scroll 0 0;
        
    }
</style>
<script src="{{ asset('/admin/assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('/admin/assets/js/jquery-ui.min.js') }}"></script>
<!-- tether.js -->
<script src="{{ asset('/admin/assets/js/tether.min.js')}}"></script>
<!-- waves effects.js -->
<script src="{{ asset('/admin/assets/js/waves.min.js') }}"></script>
<!-- Required Framework -->
<script src="{{ asset('/admin/assets/js/bootstrap.min.js') }}"></script>
<!-- Custom js -->
<script type="text/javascript" src="{{ asset('/admin/assets/js/elements.js') }}"></script>



</body>
</html>

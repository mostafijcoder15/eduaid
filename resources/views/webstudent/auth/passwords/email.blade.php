@extends('site.layout')
@section('head')
<title> eduaid immigration Services - Student Reset Password </title>
<meta name="description" 
content="Reset Password form for student - eduaid immigration services - business migration">
<link rel="canonical" href="https://www.eduaid.net/web-profile/password/reset"/>
<meta property="og:title" content="eduaid Student Reset Password">
<meta property="og:image" content="https://www.eduaid.net/site/img/seo/default.jpg">
<meta property="og:url" content="https://www.eduaid.net/web-profile/password/reset">
<meta property="og:description" content="Business Migration to Australia, Canada, New Zealand">

    <meta name="twitter:description" content="Business Migration to Australia | Business Migration to Canada | Skilled Migration to Australia | Skilled Migration to Canada">
        <meta name="twitter:image:src" content="https://www.eduaid.net/site/img/seo/default.jpg">
        <meta name="twitter:image:alt" content="eduaid immigration Services - Student Reset Password">
        <meta name="twitter:title" content="eduaid immigration services" />

@endsection

<!-- Main Content -->
@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="panel panel-default">
                <h1 style="margin-left: 15px;">Reset Password</h1>
                <div class="panel-body">
                    @if (session('status'))
                        <div class="alert alert-success">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form class="form-horizontal" role="form" method="POST" action="{{ url('/web-profile/password/email') }}">
                        {{ csrf_field() }}

                        <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                            <label for="email" class="col-md-4 control-label">E-Mail Address</label>

                            <div class="col-md-12">
                                <div class="cf-box">

                                <input id="email" type="email" class="custom_input" name="email" value="{{ old('email') }}">
                                </div>

                                @if ($errors->has('email'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-6 col-md-offset-4">
                                <button type="submit" class="btn btn-danger">
                                    Send Password Reset Link
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <br/>
    </div>
</div>
@endsection

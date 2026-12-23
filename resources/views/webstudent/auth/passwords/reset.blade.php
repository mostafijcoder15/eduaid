@extends('site.layout')
<title> eduaid Student Reset Password </title>
<meta name="description" 
content="Reset Password form for student">
@section('content')
<link rel="canonical" href="https://www.eduaid.net/web-profile/password/reset"/>

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="panel panel-default">
                <h3 style="margin-left: 15px;">Reset Password</h3>

                <div class="panel-body">
                    <form class="form-horizontal" role="form" method="POST" action="{{ url('/web-profile/password/reset') }}">
                        {{ csrf_field() }}

                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                            <label for="email" class="col-md-4 control-label">E-Mail Address</label>

                            <div class="col-md-12">

                                <div class="cf-box">
                                <input id="email" type="email" class="custom_input" name="email" value="{{ $email or old('email') }}" autofocus>

                                </div>

                                @if ($errors->has('email'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
                            <label for="password" class="col-md-4 control-label">Password</label>

                            <div class="col-md-6">

                                <div class="cf-box">
                                <input id="password" type="password" class="custom_input" name="password">

                                </div>

                                @if ($errors->has('password'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('password_confirmation') ? ' has-error' : '' }}">
                            <label for="password-confirm" class="col-md-4 control-label">Confirm Password</label>
                            <div class="col-md-6">

                                <div class="cf-box">
                                <input id="password-confirm" type="password" class="custom_input" name="password_confirmation">

                                </div>

                                @if ($errors->has('password_confirmation'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('password_confirmation') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-6 col-md-offset-4">
                                <button type="submit" class="btn btn-danger">
                                    Reset Password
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

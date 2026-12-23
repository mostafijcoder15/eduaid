<!DOCTYPE html>
<html lang="en">
@extends('site.layout')
<title> eduaid Student Login - eduaid Immigration Services </title>
<meta name="description" 
content="One-stop portal for Skilled & Business Migration to Australia, Canada and New Zealand">
<link rel="canonical" href="https://www.eduaid.net/web-profile/login"/>
<meta property="og:url" content="https://www.eduaid.net/web-profile/login">
    <meta property="og:description" content="Business Migration to Australia, Canada, New Zealand">
    <meta name="twitter:title" content="business migration to australia" />
    <meta name="twitter:description" content="Business Migration to Australia | Business Migration to Canada | Skilled Migration to Australia | Skilled Migration to Canada">
    <meta name="twitter:image:src" content="https://www.eduaid.net/site/img/seo/default.jpg">
    <meta name="twitter:image:alt" content="business migration">
        <meta property="og:title" content="Immigration to Australia, Canada, New Zealand">
    <meta property="og:image" content="https://www.eduaid.net/site/img/seo/default.jpg">
@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="panel panel-default">
                <h1 style="margin-left: 15px;">Login</h1>
                <div class="panel-body">
                    @if (Session::has('error'))
                        <div class="col-md-12" style="margin-top: 10px;">
                            <div class="alert alert-danger">{!! \Session::get('error') !!}</div>
                        </div>
                    @endif
                    <form class="form-horizontal" role="form" method="POST" action="{{ url('/web-profile/login') }}">
                        {{ csrf_field() }}

                        <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                            <label for="email" class="col-md-4 control-label">E-Mail Address</label>

                            <div class="col-md-12">

                                <div class="cf-box">
                                <input id="email" type="email" class="custom_input" name="email" value="{{ old('email') }}" autofocus>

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

                            <div class="col-md-12">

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

                        <div class="form-group">
                            <div class="col-md-6 col-md-offset-4">
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" name="remember"> Remember Me
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-8 col-md-offset-4">
                                <button type="submit" class="btn btn-danger">
                                    Login
                                </button>

                                <a class="btn btn-link" href="{{ url('/web-profile/password/reset') }}">
                                    Forgot Your Password?
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <br/>
</div>
@endsection

@extends('site.layout')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="question-form-area">
                <h3 style="margin-left: 15px;">Register</h3>
                <div class="panel-body">
                    <form class="form-horizontal" role="form" method="POST" action="{{ url('/web-profile/register') }}">
                        {{ csrf_field() }}

                        <div class="form-group{{ $errors->has('name') ? ' has-error' : '' }}">
                            <label for="name" class="col-md-4 control-label">Name</label>

                            <div class="col-md-12">

                                <div class="cf-box">

                                <input id="name" type="text" class="form-control" name="name" value="{{ old('name') }}" autofocus>


                                </div>

                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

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
                            <label for="password" class="col-md-4 control-label">Mobile No</label>
                            <div class="col-md-12">
                                <div class="cf-box">
                                <input id="phone" type="tel" class="custom_input" name="phone">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password" class="col-md-4 control-label">Date of Birth</label>
                            <div class="col-md-12">
                                <div class="cf-box">
                                <input id="dob" type="date" class="custom_input" name="dob">
                                </div>
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
                            <label for="password" class="col-md-4 control-label">Password</label>

                            <div class="col-md-12">

                                <div class="cf-box">
                                <input id="password" type="password" class="custom_input" name="password" placeholder="Min 6 charecter">

                                </div>

                                @if ($errors->has('password'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- <div class="form-group">
                            <label for="password" class="col-md-4 control-label">Date of Birth</label>
                            <div class="col-md-12">
                                <div class="cf-box">
                                <input id="dob" type="date" class="custom_input" name="dob">
                                </div>
                            </div>
                        </div> -->

                        <div class="form-group{{ $errors->has('password_confirmation') ? ' has-error' : '' }}">
                            <label for="password-confirm" class="col-md-4 control-label">Confirm Password</label>
                            <div class="col-md-12">
                                <div class="cf-box">
                                <input id="password-confirm" type="password" class="custom_input" name="password_confirmation"  placeholder="Min 6 charecter">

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
                                    Register
                                </button>

                                <a class="btn btn-link" href="{{ url('/web-profile/login') }}">
                                    Already Have An Account ?
                                </a>

                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

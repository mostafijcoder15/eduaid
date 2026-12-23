@extends('site.layout')
@section('head')
@foreach($seo as $data)
    <title>{{$data->page_title}}</title>
    <meta property="og:title" content="{{$data->page_title}}">
    <meta property="og:image" content="{{asset('site/img/seo')}}/{{$data->image}}">
    <meta name="description" content="{{$data->description}}">
    <meta name="keywords" content="{{$data->keyword}}">

@endforeach

@endsection
@section('content')
 <!-- breadcumb-area-start -->
    <div class="breadcumb-area bg-with-black">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcumb">
                        <h1 class="name">Subscribe</h1>
                        <ul class="links">
                            <li><a href="{{route('site-contact')}}">Home</a></li>
                            <li><a href="#">Subscribe</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="panel panel-default">
                <h3 style="margin-left: 15px;" class="mt-5">Sign Up to recieve our newsletter via email</h3>
                <div class="panel-body">
                    @if (Session::has('error'))
                        <div class="col-md-12" style="margin-top: 10px;">
                            <div class="alert alert-danger">{!! \Session::get('error') !!}</div>
                        </div>
                    @endif
                    <form class="form-horizontal" role="form" method="POST" action="{{ url('/web-profile/login') }}">
                        {{ csrf_field() }}

                        <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                            <label for="email" class="col-md-4 control-label">Name</label>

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
                            <label for="password" class="col-md-4 control-label">Email</label>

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
                            <div class="col-md-8 col-md-offset-4">
                                <button type="submit" class="btn btn-danger">
                                    Subscribe
                                </button> 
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
@push('js')
<script>
    function initMap() {
        var locationRio = { lat: -37.814929, lng: 144.996617 };
        var map = new google.maps.Map(document.getElementById('googleMap'), {
            zoom: 13,
            center: locationRio,
            gestureHandling: 'cooperative'
        });
        var marker = new google.maps.Marker({
            position: locationRio,
            map: map,
            title: 'Hello Eduaid!'
        });
    }
</script>
<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAH5RWCDq3WYxQy9XSPDrreRX-CY8rxJcY&callback=initMap">
</script>
@endpush
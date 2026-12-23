@extends('site.layout')

@push('css')
    <title>{{$page_title}}</title>

    <style type="text/css">

        .header-upper-area{

            display: none;
        }
        .nav{
            background: #fff;
            margin: 15px;
            box-shadow: 1px 0px 7px rgba(0, 0, 0, 0.3);
        }
        .page-content{
            margin: 15px;
        }
    </style>

@endpush

@section('content')
    <div class="breadcumb-area bg-with-black" style="min-height: 100px;">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcumb">
                        <ul class="links">
                            <li><a href="{{route('site-home')}}">Home</a></li>
                            <li><a href="{{route('web-student-profile')}}">Profile</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
    <div class="row">
        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
            <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                @include('webstudent.nav')
            </div>
        </div>
        <div class="col-md-9 col-lg-9 col-sm-9 col-xs-9">
            <div class="page-content">
                @include('webstudent.'.$page)
            </div>
        </div>
    </div>
</div>
<br/>
@endsection

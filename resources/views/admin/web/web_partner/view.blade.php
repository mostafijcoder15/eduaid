@extends('admin.layout.master')
 
@section('content')
<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/adapters/jquery.js') }}"></script>
<div class="tab-list">
   <!-- Row Starts -->
    <div class="row">
        <div class="col-lg-12 p-0">
          <div class="main-header" style="margin-top: 0px;">
              <h4>Revinr CRM</h4>
          </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
          <div class="card">
              <div class="card-block breadcrumb-icon-block">
                  <ul id="breadcrumb-triangle">
                      <li>
                        <a href="{{ url('/home') }}">
                            <span class="icofont icofont-home"> </span>
                        </a>
                      </li>
                      
                      <li>
                        <a href="{{ route('web-partner-list') }}">
                            <span class="icofont icofont-double-right"> </span> 
                            {{ $page_name }}
                        </a>
                      </li>
                       <li>
                        <a href="#">
                            <span class="icofont icofont-double-right"> </span> 
                            View
                        </a>
                      </li>
                  </ul>
              </div>
          </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
          <div class="card">
            @if (count($errors) > 0)
                <div class="alert alert-danger">
                        <strong>Whoops!</strong> There were some problems with your input.<br><br>
                        <ul>
                            @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                </div>
            @endif
            <div class="card-block"> 
              <h6 style="margin-left: 10px;">{{$web_partner->name}}</h6>
              <p class="text-bold">Company: {{$web_partner->company_name}}</p>
              <p class="text-bold">Email: @if($web_partner->email){{$web_partner->email}}@else N/A @endif</p>
              <p class="text-bold">Phone: @if($web_partner->contact){{$web_partner->contact}}@else N/A @endif</p>
              <p class="text-bold">Date: {{date($web_partner->created_at->format('d-m-y h:i'))}}</p>
              @if($web_partner->country)
              <p class="text-bold">Country: {{$web_partner->country->country_name}}</p>
              @endif
              <p class="text-bold">Status: @if($web_partner->status ==1) Active @else Inactive @endif</p>
              <p>Message: <br/>
                {{$web_partner->offer_our_services}}
              </p>
              
            </div>
          </div>
        </div>
    </div>
</div>

@push('styles')
<style type="text/css" media="screen">
  .card-block{
    background: #fff;
  }
  .cke_editor_description{
      margin-top: 2% !important
  } 
</style>
@endpush
@endsection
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
                        <a href="{{ route('web-contact-message') }}">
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
              <p class="text-bold">{{$message->name}} contact with you</p> <br/>
              <p class="text-bold">Phone: @if($message->phone){{$message->phone}}@else N/A @endif</p>
              <p class="text-bold">Email: @if($message->email){{$message->email}}@else N/A @endif</p>
              <p class="text-bold">Date: {{date($message->created_at->format('d-m-y h:i'))}}</p>
              @if($message->country_id)
              <p class="text-bold">Country: {{$message->country_id}}</p>
              @endif
              <p class="text-bold">Status: {{ $message->status}}</p>
              @if($message->at_file)
              <p class="text-bold">
                File: 
                <a href="{{asset('site/img/contact')}}/{{ $message->at_file}}" download title="Download">Download</a>
              </p>
              @endif
              <p>Message: <br/>
                {{$message->mesage}}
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
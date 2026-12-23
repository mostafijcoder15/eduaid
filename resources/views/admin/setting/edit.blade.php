@extends('admin.layout.master')
 
@section('content')
<script type="text/javascript" src="{{ asset('/js/datepair.js')}}"></script>
<script type="text/javascript" src="{{ asset('/js/jquery.datepair.js') }}"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/timepicker@1.11.11/jquery.timepicker.css">
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/timepicker@1.11.11/jquery.timepicker.min.js"></script>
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
                        <a href="{{ url('crm/company_setup') }}">
                            <span class="icofont icofont-double-right"> </span> 
                            Company Setup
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
            @if ($message = Session::get('success'))
                <div class="alert alert-success" style="margin-top: 2%" role="alert">
                   <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                   </button>
                   <p style="color:#fff">{{ $message }}</p>
                </div>
             @endif
            <div class="card-block">
              {!! Form::open(array('route' => 'settings_edit','method'=>'POST','enctype'=>'multipart/form-data')) !!}
              <div class="row">
                <div class="col-md-6">
                  <div class="md-input-wrapper">
                    <input type="text" name="name" value="{{ $name }}" class="md-form-control" required="required">
                    <label>Company Name *</label>
                    <span class="md-line"></span>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="md-input-wrapper">
                    <input type="email" name="email" value="{{ $email }}" class="md-form-control" required="required">
                    <label>Email *</label>
                    <span class="md-line"></span>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="md-input-wrapper">
                    <textarea name="phone" class="md-form-control" required="required">{{ $phone }}</textarea>
                    <label>Phone *</label>
                    <span class="md-line"></span>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="md-input-wrapper">
                    <textarea name="address" class="md-form-control" required="required">{{ $address }}</textarea>
                    <label>Address *</label>
                    <span class="md-line"></span>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="md-input-wrapper">
                    <input type="text" name="fb" value="{{ $facebook }}" class="md-form-control" required="required">
                    <label>Facebook</label>
                    <span class="md-line"></span>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="md-input-wrapper">
                    <input type="text" name="twt" value="{{ $twitter }}" class="md-form-control" required="required">
                    <label>Twitter </label>
                    <span class="md-line"></span>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="md-input-wrapper">
                    <input type="text" name="g_plus" value="{{ $g_plus }}" class="md-form-control" required="required">
                    <label>Google + </label>
                    <span class="md-line"></span>
                  </div>
                </div>
                
                <div class="col-md-6">
                  <div class="md-input-wrapper">
                    <input type="text" name="linkedin" value="{{ $linkedin }}" class="md-form-control" required="required">
                    <label>Linkedin </label>
                    <span class="md-line"></span>
                  </div>
                </div>
                <div class="col-md-12" style="margin-bottom: 4%">
                  <div class="md-input-wrapper">
                    <label style="color: #1b8bf9">Office Hour </label>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="md-input-wrapper" id="datepairExample">
                    <div class="col-md-5">
                      <input type="text" name="from" class="time start md-form-control" value="{{ $from }}" />
                    </div>
                    <div class="col-md-2">To</div>
                    <div class="col-md-5">
                      <input type="text" name="to" class="time end md-form-control" value="{{ $to }}" />
                    </div>
                  </div>
                </div>

                <div class="col-md-12" style="margin-bottom: 4%">
                  <div class="md-input-wrapper">
                    <label style="color: #1b8bf9">Logo </label>
                  </div>
                </div>
                @if(file_exists(public_path('/').'others/'.$logo))
                  <div class="col-md-6">
                    <div class="md-input-wrapper">
                      <img src="{{ asset('/others') }}/{{ $logo }}" style="margin-top: 2%;" class="img-responsive img-sm">
                      <label style="top: -20px;color: #1b8bf9">Current logo </label>
                      <span class="md-line"></span>
                    </div>
                  </div>
                @endif
                <div class="col-md-6">
                    <div class="md-input-wrapper">
                      <input type="file" name="logo" class="md-form-control" style="background:#efefef">
                      <label style="top: -22px;color: #1b8bf9">Change logo </label>
                      <span class="md-line"></span>
                    </div>
                </div>
                <div class="col-md-12">
                  <div class="md-input-wrapper">
                    <input type="submit" class="btn btn-success md-form-control" style="margin-left: 92%;margin-top: 2%;" value="Save" >
                  </div>
                </div>

              </div>
            {!! Form::close() !!}
            </div>
          </div>
        </div>
    </div>
</div>
<script type="text/javascript">
  $('#datepairExample .time').timepicker({
    'showDuration': true,
    'timeFormat': 'g:ia'
  });
  $('#datepairExample').datepair();
</script>
@push('styles')
<style type="text/css" media="screen">
  .card-block{
    background: #fff;
  } 
</style>
@endpush
@endsection
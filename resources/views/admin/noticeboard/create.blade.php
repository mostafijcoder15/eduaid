@extends('admin.layout.master')

@section('content')
<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="{{ asset('/css/select2.min.css') }}">
<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/adapters/jquery.js') }}"></script>
<!-- Bootstrap Date-Picker css -->
<link rel="stylesheet" href="{{ asset('/admin/assets/css/bootstrap-datetimepicker.css') }}" />
<link rel="stylesheet" href="{{ asset('/admin/assets/css/bootstrap-tagsinput.css') }}" />
<script src="{{ asset('/admin/assets/js/moment-with-locales.min.js') }}"></script>

<!-- Bootstrap Datepicker js -->
<script type="text/javascript" src="{{ asset('/admin/assets/js/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('/admin/assets/js/bootstrap-datetimepicker.min.js') }}"></script>
<script src="{{ asset('/admin/assets/js/bootstrap-tagsinput.js') }}"></script>
<link rel="stylesheet" href="{{ asset('/admin/assets/select2/css/select2.css')}}">
<div class="tab-list">
  <!-- Row Starts -->
  <div class="row">
    <div class="col-lg-12">
      <div class="main-header" style="margin-top: 0px;">
        <h4>Revinr CRM</h4>
        @if (Session::has('FlsMsg'))
          <div class="alert alert-info">{{ Session::get('FlsMsg') }}</div>
        @endif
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
            <a href="{{ url('crm/notice-list') }}">
              <span class="icofont icofont-double-right"> </span> 
              Notice List
            </a>
          </li>
          <li>
            <a href="{{ url('crm/notice-board') }}">
              <span class="icofont icofont-double-right"> </span> 
              Add Notice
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
        <div class="col-md-12 text-right">
          <a href="{{ url('crm/notice-list') }}" class="btn btn-primary waves-effect waves-light">
            <span class="icofont icofont-double-right"> </span> 
            Notice List
          </a>
        </div>
        {!! Form::open(array('route' => 'notice-create','method'=>'POST')) !!}
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Title *</label>
                <input type="text" name="title" value="{{ @$title }}" class="form-control" required="required">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Date *</label>
                <input type="text" name="notice_date" value="{{ @$notice_date }}" class="form-control rkdate" required="required">
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Choose user *</label>
                <select class="md-form-control select2" multiple="multiple" id="input2" name="users[]" data-placeholder="Choose users those who will be able to see Notice." style="width: 100%;">
                  <option value="0" id="all">All</option>
                @foreach($users as $key=>$row)
                  <option value="{{ $row->id }}" @if(in_array($row->id,@$selected)){{'selected'}}@endif>{{ $row->name }}</option>
                @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Deadline *</label>
                <input type="text" name="deadline" value="{{ @$deadline }}" class="form-control rkdate" required="required">
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label>Description *</label>
                <textarea name="description" class="form-control" rows="4" required="required">{{ @$description }}</textarea>
              </div>
            </div>
          </div>
            @if ( !empty( $id ))
                <input type="hidden" name="notice_id" value="{{ $id }}">
            @endif

          <div class="col-md-12">
            <div class="md-input-wrapper">
              <input type="submit" class="btn btn-success pull-right md-form-control" value="Save" >
            </div>
          </div>
        {!! Form::close() !!}
      </div>
    </div>
  </div>
</div>
</div>
@push('styles')
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="{{ asset('/admin/assets/js/select2.full.min.js')}}"></script>
<style type="text/css" media="screen">
  .card-block{
    background: #fff;
  } 
</style>

@endpush

@push('js')
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
  $(document).ready(function(){
    $('.select2').select2();
  });
  $('#input2').on('change',function(){
    if($('#all').prop('selected')){
      $('#input2 option').prop('selected','selected');
      $('#all').prop('selected','');
    }
  });
  $( ".rkdate" ).datepicker({
      dateFormat : 'yy-mm-dd',
      changeMonth : true,
      changeYear : true,
      yearRange: '-100y:c+nn',
      // maxDate: '1d'
  });
</script>
@endpush
@endsection
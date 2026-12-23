@extends('admin.layout.master')
 
@section('content')

<div class="tab-list">
   <!-- Row Starts -->
    <div class="row">
        <div class="col-lg-12 p-0">
          <div class="main-header" style="margin-top: 0px;">
              <h4>Revinr CRM</h4>
              <!-- <ol class="breadcrumb breadcrumb-title breadcrumb-arrow">
                  <li class="breadcrumb-item">
                    <a href="{{ url('/home') }}">
                       <i class="icofont icofont-home"></i>
                    </a>
                  </li>
                  <li class="breadcrumb-item">
                      <a href="{{ url('crm/permission') }}">{{ $page_name }}</a>
                  </li>
              </ol> -->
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
                        <a href="{{ url('crm/document') }}">
                            <span class="icofont icofont-double-right"> </span> 
                            Documents
                        </a>
                      </li>
                      <li>
                        <a href="{{ url('crm/document/create') }}">
                            <span class="icofont icofont-double-right"> </span> 
                            {{ $page_name }}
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
              {!! Form::open(array('route' => 'document-store','method'=>'POST')) !!}
              <div class="row">
                <div class="col-md-12">
                  <div class="md-input-wrapper">
                    <select name="country_id" id="country_id" class="md-form-control" >
                      <option>Select A Country</option>
                      @foreach($countries as $country)
                        <option value="{{ $country->id }}">{{ $country->country_name }}</option>
                      @endforeach
                    </select>
                    <label>Country *</label>
                    <span class="md-line"></span>
                  </div>
                </div>

                <div class="col-md-12 ser" style="display:none">
                  <div class="md-input-wrapper">
                    <select name="service_id" id="service_id" class="md-form-control" required="required">
                      
                    </select>
                    <label>Service *</label>
                    <span class="md-line"></span>
                  </div>
                </div>

                <div class="col-md-12 sub" style="display:none">
                  <div class="md-input-wrapper">
                    <select name="sub_group" id="sub_group" class="md-form-control" required="required">
                      
                    </select>
                    <label>Sub Group *</label>
                    <span class="md-line"></span>
                  </div>
                </div>
                <div class="col-md-12" style="margin-bottom: 30px;">
                  <div class="row">
                    <div class="col-md-2">
                        <label for="chkcustom" class="form-control-label">Documents List</label>
                    </div>
                    <div class="col-md-10">
                          @foreach($document_list as $k => $doc)
                              <label class="custom-control custom-checkbox">
                                  <input type="checkbox" name="doc_id[]" class="custom-control-input" value="{{$doc->id}}">
                                  <span class="custom-control-indicator"></span>
                                  <span class="custom-control-description">{{$doc->name}}</span>
                              </label>
                              <br>
                          @endforeach
                    </div>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="md-input-wrapper">
                    <input type="submit" class="btn btn-success pull-right md-form-control" value="Save" >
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
  $('document').ready(function(){
    $('#country_id').on('change',function(){
      var country_id = $(this).val();
      var url ="{{ url('crm/get_service_by_country') }}/"+country_id;
      $.get(url, function(data) {
        $('#service_id').html('');
        $('#service_id').append(data);
      });
      $('.ser').show();
    });
    $('#service_id').on('change',function(){
      var service_id = $(this).val();
      var url ="{{ url('crm/get_sub_group_by_service') }}/"+service_id;
      $.get(url, function(data) {
        $('#sub_group').html('');
        $('#sub_group').append(data);
      });
      $('.sub').show();
    });
  });
</script>
@push('styles')
<style type="text/css" media="screen">
  .card-block{
    background: #fff;
  } 
</style>
@endpush
@endsection
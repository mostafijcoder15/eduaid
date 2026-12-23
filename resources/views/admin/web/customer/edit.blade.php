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
                        <a href="{{ url('web/university') }}">
                            <span class="icofont icofont-double-right"> </span> 
                            Universities
                        </a>
                      </li>
                      <li>
                        <a href="{{ url('web/university/create') }}">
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

                {!!Form::model($university,['method'=>'PETCH', 'enctype'=>'multipart/form-data', 'route'=>['web-university-update',$university->id]])!!}
              <div class="row">
                <div class="col-md-12">
                  <div class="md-input-wrapper">
                    <input type="text" name="name" class="md-form-control" required="required" value="{{$university->name}}">
                    <label>Name *</label>
                    <span class="md-line"></span>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="md-input-wrapper">
                    <select name="country_id" id="country_id" class="md-form-control" >


                            @foreach ($webcountry as $row)


                                <option value="{{$row->id}}" @if($university->country_id == $row->id){{ 'selected' }}@endif>{{$row->name}}

                                </option>
                            @endforeach

                      
                    </select>
                    <label>Country *</label>
                    <span class="md-line"></span>
                  </div>
                </div>

                <div class="col-md-6 state">
                  <div class="md-input-wrapper">
                      <select name="states_id" id="states_id" class="md-form-control" >


                          @foreach ($webstate as $row)


                              <option value="{{$row->id}}" @if($university->states_id == $row->id){{ 'selected' }}@endif>{{$row->name}}

                              </option>
                          @endforeach


                      </select>
                    <label>State *</label>
                    <span class="md-line"></span>
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="md-input-wrapper">
                    <textarea name="address" class="md-form-control" required="required">{{$university->address}}</textarea>
                    <label>Address *</label>
                    <span class="md-line"></span>
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="md-input-wrapper">
                      <textarea name="details"  style="margin-top: 1%" class="md-form-control my-editor" required="required">{!! Request::old('details', $university->details) !!}</textarea>
                      <label>Description</label>
                      <span class="md-line"></span>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="md-input-wrapper">
                    <input type="file" name="logo" class="md-form-control">
                    <label style="margin-top: -8px;">Logo (jpg/png/gif) *</label>
                    <span class="md-line"></span>
                  <span class="md-line"></span></div>
                </div>

                  {{--@if($university->logo)--}}

                  {{--<img src="{{ asset('/web/university/logo') }}/{{$university->logo}}" class="img-responsive" height="50" >--}}
                  {{--@else--}}

                    {{--not found--}}
                  {{--@endif--}}

                <div class="col-md-6">
                  <div class="md-input-wrapper">
                    <input type="file" name="banner"  class="md-form-control">
                    <label style="margin-top: -8px;">Banner (jpg/png/gif) *</label>
                    <span class="md-line"></span>
                  <span class="md-line"></span></div>
                </div>
                
                <div class="col-md-12">
                  <div class="md-input-wrapper">
                    <input type="number" name="ielts" value="{{$university->ielts}}" step="0.50" min="0" class="md-form-control">
                    <label>IELTS </label>
                    <span class="md-line"></span>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="md-input-wrapper">
                    <input type="number" name="tofel" value="{{$university->tofel}}" step="0.50" min="0" class="md-form-control">
                    <label>TOFEL </label>
                    <span class="md-line"></span>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="md-input-wrapper">
                    <input type="number" name="sat" value="{{$university->sat}}"  step="0.50" min="0" class="md-form-control">
                    <label>SAT </label>
                    <span class="md-line"></span>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="md-input-wrapper">
                    <input type="number" name="gmat" value="{{$university->gmat}}" step="0.50" min="0" class="md-form-control">
                    <label>GMAT </label>
                    <span class="md-line"></span>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="md-input-wrapper">
                    <input type="number" name="gre" alue="{{$university->gre}}"step="0.50" min="0" class="md-form-control">
                    <label>GRE </label>
                    <span class="md-line"></span>
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="md-input-wrapper">
                    <input type="submit" class="btn btn-success pull-right md-form-control f-right" value="Save" >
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
  $(document).ready(function(){
    $('#country_id').on('change',function(){
      var country_id = $(this).val();
      var url ="{{ url('crm/get_state_by_country') }}/"+country_id;
      $.get(url, function(data) {
        $('#state_id').append(data);
      });
      $('.state').show();
    });
  });
  $('textarea.my-editor').ckeditor({
      filebrowserImageBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Images',
      filebrowserImageUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Images&_token={{csrf_token()}}',
      filebrowserBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Files',
      filebrowserUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Files&_token={{csrf_token()}}'
  });
</script>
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
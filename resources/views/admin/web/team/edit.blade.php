@extends('admin.layout.master')
 
@section('content')
<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/adapters/jquery.js') }}"></script>
<div class="tab-list">
   <!-- Row Starts -->
    <div class="row">
        <div class="col-lg-12 p-0">
          <div class="main-header" style="margin-top: 0px;">
              <h4>Revinr WEB</h4>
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
                        <a href="{{ route('web-team-list') }}">
                            <span class="icofont icofont-double-right"> </span> 
                            Manage Team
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
              <h5>Edit Team Member</h5>           
               {!!Form::model($team,['method'=>'POST', 'enctype'=>'multipart/form-data', 'route'=>['web-team-update',$team->id]])!!}
              <div class="row">
                <div class="col-md-12">
                  {{--Member Name--}}
                  <div class="md-input-wrapper">
                    <input type="text" name="name" value="{{$team->name}}" class="md-form-control" required="required">
                    <label>Member Name *</label>
                    <span class="md-line"></span>
                  </div>
                  {{--Designation--}}
                  <div class="md-input-wrapper">
                    <input type="text" name="designation" value="{{$team->designation}}" class="md-form-control" required="required">
                    <label>Designation *</label>
                    <span class="md-line"></span>
                  </div>
                  {{--facebook--}}
                  <div class="md-input-wrapper">
                    <input type="text" name="facebook" value="{{$team->facebook}}" class="md-form-control" required="required">
                    <label>Facebook</label>
                    <span class="md-line"></span>
                  </div>
                  {{--twitter--}}
                   <div class="md-input-wrapper">
                    <input type="text" name="twitter" value="{{$team->twitter}}"" class="md-form-control" required="required">
                    <label>Twitter</label>
                    <span class="md-line"></span>
                  </div>
                   {{--linkedin--}}
                   <div class="md-input-wrapper">
                    <input type="text" name="linkedin" value="{{$team->linkedin}}"" class="md-form-control" required="required">
                    <label>Linkedin</label>
                    <span class="md-line"></span>
                  </div>
                  {{--Work Experience--}}
                  <div class="md-input-wrapper">
                    <input type="text" name="work_experience" value="{{$team->work_experience}}"" class="md-form-control">
                    <label>Work Experience</label>
                    <span class="md-line"></span>
                  </div>
                  {{--Academic Qualification--}}
                  <div class="md-input-wrapper">
                    <input type="text" name="academic_qualification" value="{{$team->academic_qualification}}"" class="md-form-control">
                    <label>Academic Qualification</label>
                    <span class="md-line"></span>
                  </div>
                  {{-- Excerpt --}}
                  <div class="md-input-wrapper">
                    <textarea name="excerpt" class="md-form-control my-editor" required="required">
                      {{$team->excerpt}}
                    </textarea>
                    <label>Details *</label>
                    <span class="md-line"></span>
                  </div>
                   {{-- Excerpt --}}
                  <div class="md-input-wrapper">
                    <textarea name="quote" class="md-form-control" required="required">  
                      {{$team->address}}
                    </textarea>
                    <label>address</label>
                    <span class="md-line"></span>
                  </div>

                  {{-- image --}}
                  <div class="md-input-wrapper">
                      <input type="file" name="image" style="background:#fff0f0;"  class="md-form-control">
                      <label style="margin-top: -8px;">Image - (jpg/png/gif) *</label>
                      <span class="md-line"></span>
                    <span class="md-line"></span>
                  </div>


                    <div class="col-md-6">
                        @if(!empty($team->image))
                            <img src="{{asset('/site/img/team')}}/{{$team->image}}" width="100px">
                        @else
                            <p>No Image</p>
                        @endif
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
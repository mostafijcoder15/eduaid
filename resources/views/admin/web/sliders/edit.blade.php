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
                        <a href="{{ route('web-slider-list') }}">
                            <span class="icofont icofont-double-right"> </span> 
                            Slider
                        </a>
                      </li>
                      <li>
                        <a href="{{ route('web-slider-create') }}">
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
              <h5>Add New Slider</h5>           
                <form action="{{ route('web-slider-update', $web_slider->id) }}" method="post" enctype="multipart/form-data">
                  {{ csrf_field() }}
              <div class="row">
                <div class="col-md-12">
                  {{--Quoter Name--}}
                  <div class="md-input-wrapper">
                    <input type="text" name="title" class="md-form-control" value="{{ $web_slider->title }}">
                    <label>Slider Title *</label>
                    <span class="md-line"></span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="md-input-wrapper" style="display: none;">
                    <select name="category" id="category" class="md-form-control" >
                      <option>Select A Category</option>
                        <option value="1">1</option>
                    </select>
                    <label>Category</label>
                    <span class="md-line"></span>
                  </div>
                  <div class="md-input-wrapper">
                    <input type="number" name="serial" class="md-form-control" value="{{ $web_slider->serial }}">
                    <label>Slider Serial *</label>
                    <span class="md-line"></span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="md-input-wrapper">
                    <select name="type" id="type" class="md-form-control" >
                      <option>Select A Type</option>
                        <option value="image" {{ ( "image" == $web_slider->type) ? 'selected' : '' }}>Image</option>
                        <option value="video" {{ ( "video" == $web_slider->type) ? 'selected' : '' }}>Video</option>
                    </select>
                    <label>Type *</label>
                    <span class="md-line"></span>
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="md-input-wrapper" id="image" style="display: none;">
                    <div class="row">
                      <div class="col-md-10">
                        <input type="file" name="image" style="background:#fff0f0;"  class="md-form-control">
                        <label style="margin-top: -8px;">Image - (jpg/jpeg/png/bmp) *</label>
                        <span class="md-line"></span>
                        <span class="md-line"></span>
                      </div>
                      <div class="col-md-2 text-right">
                        @if(file_exists( public_path().'/site/img/slider/'.$web_slider->src ) && $web_slider->src != null)
                              <img class="img-thumbnail img-fluid" width="100" src="{{ asset('/site/img/slider').'/'.$web_slider->src }}" alt="Image" style="height:50px;">
                          @else
                              <img class="img-thumbnail img-fluid" width="100" src="{{asset('site/img/default.png')}}" itemprop="thumbnail" alt="Image" style="height:50px;" >
                          @endif
                      </div>
                    </div>
                  </div>
                  <div class="md-input-wrapper" id="video" style="display: none;">
                      <input type="text" name="video" class="md-form-control" value="{{ $web_slider->src }}">
                      <label>Video Id *</label>
                      <span class="md-line"></span>
                  </div>
                  <div class="md-input-wrapper">
                    <textarea name="description" class="md-form-control my-editor">{{ $web_slider->description }}</textarea>
                    <label>Description</label>
                    <span class="md-line"></span>
                  </div>

                </div>
                
                 <div class="col-md-12">
                  <div class="md-input-wrapper" id="url">
                    <input type="text" name="url" class="md-form-control" value={{@$web_slider->url }}> 
                    <label>URL </label>
                    <span clas="md-line"></span>
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="md-input-wrapper">
                    <input type="submit" class="btn btn-success pull-right md-form-control f-right" value="Update" >
                  </div>
                </div>

              </div>
            </form>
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

<script>
  $('#type').on('change', function() {
  //  alert( this.value ); // or $(this).val()
  if(this.value == "image") {
    $('#image').show();
    $('#video').hide();
  } else {
    $('#image').hide();
    $('#video').show();
  }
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
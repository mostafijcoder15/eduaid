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
                        <a href="{{ route('web-page-seo-list') }}">
                            <span class="icofont icofont-double-right"> </span> 
                            Manage Page SEO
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
                         
               {!!Form::model($page_seo,['method'=>'POST', 'enctype'=>'multipart/form-data', 'route'=>['web-page-seo-update',$page_seo->id]])!!}

               <h4>Edit SEO For The Page <span class="text-primary">{{$page_seo->page_name}}</span></h4><br/>

              <div class="row">
                <div class="col-md-12">
                  {{--Page name--}}
                  <div class="md-input-wrapper">
                    <input type="text" name="name" value="{{$page_seo->page_name}}" class="md-form-control" required="required">
                    <label>Page Name *</label>
                    <span class="md-line"></span>
                  </div>
                  {{--Page Title--}}
                  <div class="md-input-wrapper">
                    <input type="text" name="page_title" value="{{$page_seo->page_title}}" class="md-form-control" required="required">
                    <label>Page Title *</label>
                    <span class="md-line"></span>
                  </div>
                  {{--Keywords--}}
                  <div class="md-input-wrapper">
                    <input type="text" name="keyword" value="{{$page_seo->keyword}}" class="md-form-control" required="required">
                    <label>Keywords(Separate with comma)</label>
                    <span class="md-line"></span>
                  </div>
                  
                  {{-- Description --}}
                  <div class="md-input-wrapper">
                    <textarea name="description" class="md-form-control" required="required">{!!$page_seo->description!!}</textarea>
                    <label>Description *</label>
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
                        @if(!empty($page_seo->image))
                            <img src="{{asset('/site/img/seo')}}/{{$page_seo->image}}" width="100px">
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
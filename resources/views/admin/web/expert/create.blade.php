@extends('admin.layout.master')
 
@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.min.css">
<div class="tab-list">
   <!-- Row Starts -->
   	<div class="row">
      	<div class="col-lg-12 p-0">
         	<div class="main-header" style="margin-top: 0px;">
            	<h4>Revinr web</h4>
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
                     		<a href="{{ url('web/experts') }}">
                        		<span class="icofont icofont-double-right"> </span> 
                        		Experts
                     		</a>
                  		</li>
                  		<li>
                     		<a href="{{ url('web/experts/create') }}">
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
            	{!! Form::open(array('route' => 'expert-create','method'=>'POST','enctype'=>'multipart/form-data')) !!}
            	<div class="row">
                <div class="col-md-12">
                  <div class="md-input-wrapper">
                    <input type="text" name="name" class="md-form-control" required="required">
                    <label>Name*</label>
                    <span class="md-line"></span>
                  </div>
                </div>

      					<div class="col-md-12">
      						<div class="md-input-wrapper">
      							<input type="text" name="mobile" class="md-form-control" required="required">
      							<label>Mobile*</label>
      							<span class="md-line"></span>
      						</div>
      					</div>

                <div class="col-md-12">
                  <div class="md-input-wrapper">
                    <input type="number" name="experience" min="0" step="1" class="md-form-control" required="required">
                    <label>Experience (in Year)*</label>
                    <span class="md-line"></span>
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="md-input-wrapper">
                    <input type="text" name="license" class="md-form-control" required="required">
                    <label>License Number*</label>
                    <span class="md-line"></span>
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="md-input-wrapper">
                    <textarea name="bio" class="md-form-control my-editor" rows="4" required="required"></textarea>
                    <label>Short Profile (Bio)*</label>
                    <span class="md-line"></span>
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="md-input-wrapper">
                    <select name="categories[]" multiple="" id="categories" class="md-form-control" required="">
                        @foreach($categories as $value)
                          <option value="{{$value->id}}">{{$value->name}}</option>
                        @endforeach
                    </select>
                    <label>Choose Categories*</label>
                    <span class="md-line"></span>
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="md-input-wrapper">
                    <input type="file" name="photo" class="md-form-control" required="required">
                    <span class="md-line"></span>
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="md-input-wrapper">
                    <input type="email" name="email" class="md-form-control" required="required">
                    <label>Email*</label>
                    <span class="md-line"></span>
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="md-input-wrapper">
                    <input type="password" name="password" class="md-form-control" required="required">
                    <label>Password*</label>
                    <span class="md-line"></span>
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="md-input-wrapper">
                    <input type="password" name="confirm-password" class="md-form-control" required="required">
                    <label>Confirm Password*</label>
                    <span class="md-line"></span>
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
@push('styles')
<style type="text/css" media="screen">
	.card-block{
		background: #fff;
	}	
</style>
@endpush
@push('js')
<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/adapters/jquery.js') }}"></script>
<script>
     $(document).ready(function () {
         $('#categories').select2();
     });
     $('textarea.my-editor').ckeditor({
          filebrowserImageBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Images',
          filebrowserImageUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Images&_token={{csrf_token()}}',
          filebrowserBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Files',
          filebrowserUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Files&_token={{csrf_token()}}'
      });
 </script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js"></script>
@endpush
@endsection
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
                     		<a href="{{ url('crm/university') }}">
                        		<span class="icofont icofont-double-right"> </span> 
                        		universitys
                     		</a>
                  		</li>
                  		<li>
                     		<a href="{{ url('crm/university/edit') }}/{{ $university->id }}">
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
	            	{!! Form::model($university, 
	                        [
	                            'method' => 'PATCH',
	                            'route' =>  [
	                                            'university-update', $university->id
	                                        ],
	                            'enctype'=>'multipart/form-data',
	                            'class'=>'md-form-horizontal',
	                            'id'=>'university_update',
	                        ]
	                    ) 
	                !!}
	            	<div class="row">

	            		<div class="col-md-12">
		                  <div class="md-input-wrapper">
		                    <input type="text" name="name" value="{{ $university->name }}" class="md-form-control" required="required">
		                    <label>Name *</label>
		                    <span class="md-line"></span>
		                  </div>
		                </div>

		                <div class="col-md-6">
		                  <div class="md-input-wrapper">
		                    <select name="country_id" id="country_id" class="md-form-control" >
		                      <option>Select A Country</option>
		                      @foreach($countries as $country)
		                        <option value="{{ $country->id }}" @if($university->country_id == $country->id ) {{ "selected" }} @endif>{{ $country->country_name }}</option>
		                      @endforeach
		                    </select>
		                    <label>Country *</label>
		                    <span class="md-line"></span>
		                  </div>
		                </div>

		                <div class="col-md-6 state">
		                  <div class="md-input-wrapper">
		                    <select name="state_id" id="state_id" class="md-form-control" required="required">
		                      <option value="0">Select A State</option>
		                      @foreach($states as $state)
		                      	<option value="{{ $state->id }}" @if($university->states_id == $state->id ) {{ "selected" }} @endif>{{ $state->name }}</option>
		                      @endforeach
		                    </select>
		                    <label>State *</label>
		                    <span class="md-line"></span>
		                  </div>
		                </div>

		                <div class="col-md-12">
		                  <div class="md-input-wrapper">
		                    <textarea name="address" class="md-form-control" required="required">{{ $university->address }}</textarea>
		                    <label>Address *</label>
		                    <span class="md-line"></span>
		                  </div>
		                </div>

		                <div class="col-md-12">
		                  <div class="md-input-wrapper">
		                      <textarea name="description"  style="margin-top: 1%" class="md-form-control my-editor" required="required">{{ $university->details }}</textarea>
		                      <label>Description</label>
		                      <span class="md-line"></span>
		                  </div>
		                </div>

		                <div class="col-md-6">
		                	@if(file_exists(public_path('/').'university/'.$university->logo))
			                	<div class="col-md-12" style="min-height:100px;max-height: 101px">
			                		<img class="img-responsive img-md" src="{{ asset('/university') }}/{{ $university->logo }}">
			                	</div>
		                	@endif
		                	<div class="col-md-12" style="margin-top:3%">
			                  	<div class="md-input-wrapper">
				                    <input type="file" name="logo" style="background:#fff0f0;"  class="md-form-control">
				                    <label style="margin-top: -8px;">Change Logo (jpg/png/gif)</label>
				                    <span class="md-line"></span>
				                  	<span class="md-line"></span>
			                  	</div>
		                  	</div>
		                </div>

		                <div class="col-md-6">
		                	@if(file_exists(public_path('/').'university/'.$university->banner))
			                	<div class="col-md-12" style="min-height:100px;max-height: 101px">
			                		<img class="img-responsive img-sm" width="100px" height="100px"  src="{{ asset('/university') }}/{{ $university->banner }}">
			                	</div>
		                	@endif
		                	<div class="col-md-12" style="margin-top:3%">
			                  	<div class="md-input-wrapper">
				                    <input type="file" name="banner" style="background:#fff0f0;" class="md-form-control">
				                    <label style="margin-top: -8px;">Change Banner (jpg/png/gif) </label>
				                    <span class="md-line"></span>
				                  	<span class="md-line"></span>
			              		</div>
			              	</div>
		                </div>
		                
		                <div class="col-md-12">
		                  <div class="md-input-wrapper">
		                    <input type="number" name="ielts" value="{{ $university->ielts }}" step="0.50" min="0" class="md-form-control">
		                    <label>IELTS </label>
		                    <span class="md-line"></span>
		                  </div>
		                </div>

		                <div class="col-md-6">
		                  <div class="md-input-wrapper">
		                    <input type="number" name="tofel" value="{{ $university->tofel }}" step="0.50" min="0" class="md-form-control">
		                    <label>TOFEL </label>
		                    <span class="md-line"></span>
		                  </div>
		                </div>

		                <div class="col-md-6">
		                  <div class="md-input-wrapper">
		                    <input type="number" name="sat" value="{{ $university->sat }}" step="0.50" min="0" class="md-form-control">
		                    <label>SAT </label>
		                    <span class="md-line"></span>
		                  </div>
		                </div>

		                <div class="col-md-6">
		                  <div class="md-input-wrapper">
		                    <input type="number" name="gmat" value="{{ $university->gmat }}" step="0.50" min="0" class="md-form-control">
		                    <label>GMAT </label>
		                    <span class="md-line"></span>
		                  </div>
		                </div>

		                <div class="col-md-6">
		                  <div class="md-input-wrapper">
		                    <input type="number" name="gre" value="{{ $university->gre }}" step="0.50" min="0" class="md-form-control">
		                    <label>GRE </label>
		                    <span class="md-line"></span>
		                  </div>
		                </div>
						<div class="col-md-12">
							<div class="md-input-wrapper">
								<input type="submit" class="btn btn-success f-right md-form-control" value="Update" >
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
      $('#state_id').html('');
      $.get(url, function(data) {
        $('#state_id').append(data);
      });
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
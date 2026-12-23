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
                     		<a href="{{ url('crm/course_group') }}">
                        		<span class="icofont icofont-double-right"> </span> 
                        		Course Groups
                     		</a>
                  		</li>
                  		<li>
                     		<a href="{{ url('crm/course_group/edit') }}/{{ $course_group->id }}">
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
	            	{!! Form::model($course_group, 
	                        [
	                            'method' => 'PATCH',
	                            'route' =>  [
	                                            'course_group-update', $course_group->id
	                                        ],
	                            'enctype'=>'multipart/form-data',
	                            'class'=>'md-form-horizontal',
	                            'id'=>'permission_update',
	                        ]
	                    ) 
	                !!}
	            	<div class="row">
						<div class="col-md-12">
							<div class="md-input-wrapper">
								<input type="text" name="name" value="{{ $course_group->name }}" class="md-form-control" required="required">
								<label>Name *</label>
								<span class="md-line"></span>
							</div>
						</div>
						
						
						<div class="col-md-12">
		                  	<div class="md-input-wrapper">
		                    	<select class="md-form-control" name="program_type_id" required="required">
		                      		<option>Select A Program Type</option>
		                      		@foreach($program_types as $program_type)
		                        		<option value="{{ $program_type->id }}" @if($course_group->program_type_id == $program_type->id) selected @endif>{{ $program_type->name }}</option>
		                      		@endforeach
		                    	</select>
		                    	<label>Program Type</label>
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
@push('styles')
<style type="text/css" media="screen">
	.card-block{
		background: #fff;
	}	
</style>
@endpush
@endsection
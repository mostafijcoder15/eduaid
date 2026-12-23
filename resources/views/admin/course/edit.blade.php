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
                     		<a href="{{ url('crm/course') }}">
                        		<span class="icofont icofont-double-right"> </span> 
                        		Services
                     		</a>
                  		</li>
                  		<li>
                     		<a href="{{ url('crm/course/edit') }}/{{ $course->id }}">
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
	            	{!! Form::model($course, 
	                        [
	                            'method' => 'PATCH',
	                            'route' =>  [
	                                            'course-update', $course->id
	                                        ],
	                            'enctype'=>'multipart/form-data',
	                            'class'=>'md-form-horizontal',
	                            'id'=>'course_update',
	                        ]
	                    ) 
	                !!}
	            	<div class="row">
						<div class="col-md-12">
							<div class="md-input-wrapper">
								<input type="text" name="name" value="{{ $course->name }}" class="md-form-control" required="required">
								<label>Name</label>
								<span class="md-line"></span>
							</div>
						</div>
		                <div class="col-md-6 course">
		                    <div class="md-input-wrapper">
		                        <select name="program_type_id" id="program_type_id" class="md-form-control" required="required">
		                          <option value="0">Select An Program Type</option>
		                          @foreach($program_types as $program_type)
		                            <option value="{{ $program_type->id }}" @if($course->program_type_id == $program_type->id) {{ "selected" }} @endif> {{ $program_type->name }}</option>
		                          @endforeach
		                        </select>
		                        <label>Program Type *</label>
		                        <span class="md-line"></span>
		                    </div>
		                </div>
		                <div class="col-md-6 course_group">
		                    <div class="md-input-wrapper">
		                        <select name="course_group_id" id="course_group_id" class="md-form-control" required="required">
		                          <option value="0">Select A Course Group</option>
		                          @foreach($course_groups as $course_group)
		                            <option value="{{ $course_group->id }}" @if($course->course_group_id == $course_group->id) {{ "selected" }} @endif>{{ $course_group->name }}</option>
		                          @endforeach
		                        </select>
		                        <label>Course Group *</label>
		                        <span class="md-line"></span>
		                    </div>
		                </div>

		                <div class="col-md-6 uni">
		                    <div class="md-input-wrapper">
		                        <select name="university_id" id="university_id" class="md-form-control" required="required">
		                          <option value="0">Select An University</option>
		                          @foreach($universities as $university)
		                            <option value="{{ $university->id }}" @if($course->university_id == $university->id) {{ "selected" }} @endif>{{ $university->name }}</option>
		                          @endforeach
		                        </select>
		                        <label>University *</label>
		                        <span class="md-line"></span>
		                    </div>
		                </div>
		                

		                <div class="col-md-6">
		                  <div class="md-input-wrapper">
		                    <input type="number" name="duration" value="{{ $course->duration }}" step="1.00" min="0" class="md-form-control" required="required">
		                    <label>Duration *</label>
		                    <span class="md-line"></span>
		                  </div>
		                </div>

		                <div class="col-md-6">
		                  <div class="md-input-wrapper">
		                    <input type="number" name="credit" value="{{ $course->credit }}" step="0.25" min="0" class="md-form-control" required="required">
		                    <label>Credit *</label>
		                    <span class="md-line"></span>
		                  </div>
		                </div>

		                <div class="col-md-6">
		                  <div class="md-input-wrapper">
		                    <textarea name="requirement" class="md-form-control" required="required">{{ $course->requirement }}</textarea>
		                    <label>Requirement *</label>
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
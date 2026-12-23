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
                     		<a href="{{ url('crm/local-university') }}">
                        		<span class="icofont icofont-double-right"> </span> 
                        		Local University
                     		</a>
                  		</li>
                  		<li>
                     		<a href="{{ url('crm/local-university/edit') }}/{{ $editLocalUniversity->id }}">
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
	            	{!! Form::model($editLocalUniversity, 
	                        [
	                            'method' => 'PATCH',
	                            'route' =>  [
	                                            'local-university-update', $editLocalUniversity->id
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
								<input type="text" name="name" value="{{ $editLocalUniversity->name }}" class="md-form-control" required="required">
								<label>Name</label>
								<span class="md-line"></span>
							</div>
						</div>
		                <div class="col-md-6 course">
		                    <div class="md-input-wrapper">
		                        <select name="country_id" id="country_id" class="md-form-control">
		                          <option value="0">Select Country</option>
		                          @foreach($countries as $row)
		                            <option value="{{ $row->id }}" @if($row->id== $editLocalUniversity->country_id){{'selected'}}@endif>{{ $row->country_name }}</option>
		                          @endforeach
		                        </select>
		                        <label>Country </label>
		                        <span class="md-line"></span>
		                    </div>
		                </div>
		                <div class="col-md-6 course_group">
		                    <div class="md-input-wrapper">
		                        <select name="type" id="type" class="md-form-control" required="required">
		                          <option value="College" @if($editLocalUniversity->type=='College'){{'selected'}}@endif>College</option>
		                          <option value="University" @if($editLocalUniversity->type=='University'){{'selected'}}@endif>University</option>
		                           
		                        </select>
		                        <label>Type</label>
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
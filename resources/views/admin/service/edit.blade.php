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
                     		<a href="{{ url('crm/service') }}">
                        		<span class="icofont icofont-double-right"> </span> 
                        		Services
                     		</a>
                  		</li>
                  		<li>
                     		<a href="{{ url('crm/service/edit') }}/{{ $service->id }}">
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
	            	{!! Form::model($service, 
	                        [
	                            'method' => 'PATCH',
	                            'route' =>  [
	                                            'service-update', $service->id
	                                        ],
	                            'enctype'=>'multipart/form-data',
	                            'class'=>'md-form-horizontal',
	                            'id'=>'permission_update',
	                        ]
	                    ) 
	                !!}
	            	<div class="row">
						<div class="col-md-6">
							<div class="md-input-wrapper">
								<input type="text" name="name" value="{{ $service->name }}" class="md-form-control" required="required">
								<label>Name</label>
								<span class="md-line"></span>
							</div>
						</div>
						<div class="col-md-6">
		                  	<div class="md-input-wrapper">
		                    	<select class="md-form-control" name="account_id" required="required">
			                      @foreach($account_heads as $account_head)
			                        <option value="{{ $account_head->id }}" @if($service->account_id == $account_head->id) {{ "selected" }} @endif>{{ $account_head->name }}</option>
			                      @endforeach
			                    </select>
			                    <label>Account Head *</label>
			                    <span class="md-line"></span>
		                  	</div>
		                </div>
						<div class="col-md-12">
							<div class="md-input-wrapper">
								<textarea name="description" class="md-form-control" required="required">{{ $service->description }}</textarea>
								<label>Description</label>
								<span class="md-line"></span>
							</div>
						</div>
						@if($service->id !=9)
						<div class="col-md-6">
		                  	<div class="md-input-wrapper">
		                    	<select class="md-form-control" name="country_id" required="required">
		                      		<option>Select A Country</option>
		                      		@foreach($countries as $country)
		                        		<option value="{{ $country->id }}" @if($service->country_id == $country->id) selected @endif>{{ $country->country_name }}</option>
		                      		@endforeach
		                    	</select>
		                    	<label>Name</label>
		                    	<span class="md-line"></span>
		                  	</div>
		                </div>

						<div class="col-md-6">
		                  	<div class="md-input-wrapper">
		                    	<select class="md-form-control" name="parent_id">
		                      		<option value="0">No Parent</option>
		                      		@foreach($parents as $parent)
		                        		<option value="{{ $parent->id }}" @if($service->parent_id == $parent->id) selected @endif>{{ $parent->name }}</option>
		                      		@endforeach
		                    	</select>
		                    	<label>Parent</label>
		                    	<span class="md-line"></span>
		                  	</div>
		                </div>
						@endif

						<div class="col-md-12">
							<div class="md-input-wrapper">
								<input type="submit" class="btn btn-success pull-right md-form-control" value="Update" >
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
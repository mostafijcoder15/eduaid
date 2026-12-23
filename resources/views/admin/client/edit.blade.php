@extends('admin.layout.master')
 
@section('content')
<link rel="stylesheet" type="text/css" href="{{ asset('/css/select2.min.css') }}">
<script src="{{ asset('/js/select2.full.min.js') }}"></script>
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
                     		<a href="{{ url('crm/client') }}">
                        		<span class="icofont icofont-double-right"> </span> 
                        		Account Heads
                     		</a>
                  		</li>
                  		<li>
                     		<a href="{{ url('crm/client/edit') }}/{{ $client->id }}">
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
	            	{!! Form::model($client, 
	                        [
	                            'method' => 'PATCH',
	                            'route' =>  [
	                                            'client-update', $client->id
	                                        ],
	                            'enctype'=>'multipart/form-data',
	                            'class'=>'md-form-horizontal',
	                            'id'=>'client_update',
	                        ]
	                    ) 
	                !!}
	            	<div class="row">
						<div class="col-md-6">
      						<div class="md-input-wrapper">
      							<input type="text" value="{{ $client->name }}" name="name" class="md-form-control" required="required">
      							<label>Name *</label>
      							<span class="md-line"></span>
      						</div>
      					</div>
	                <div class="col-md-6">
	                  <div class="md-input-wrapper">
	                    <input type="text" name="web" value="{{ $client->web }}" class="md-form-control">
	                    <label>Web </label>
	                    <span class="md-line"></span>
	                  </div>
	                </div>
	                <div class="col-md-6">
	                  <div class="md-input-wrapper">
	                    <input type="email" name="email1" value="{{ $client->email1 }}" class="md-form-control" required="required">
	                    <label>Email 1 *</label>
	                    <span class="md-line"></span>
	                  </div>
	                </div>
	                <div class="col-md-6">
	                  <div class="md-input-wrapper">
	                    <input type="email" name="email2" value="{{ $client->email2 }}" class="md-form-control">
	                    <label>Email 2 </label>
	                    <span class="md-line"></span>
	                  </div>
	                </div>
	                <div class="col-md-6">
	                  <div class="md-input-wrapper">
	                    <input type="text" name="mob1" value="{{ $client->mob1 }}" class="md-form-control" required="required">
	                    <label>Mobile 1 *</label>
	                    <span class="md-line"></span>
	                  </div>
	                </div>
	                <div class="col-md-6">
	                  <div class="md-input-wrapper">
	                    <input type="text" name="mob2" value="{{ $client->mob2 }}" class="md-form-control">
	                    <label>Mobile 2 </label>
	                    <span class="md-line"></span>
	                  </div>
	                </div>
	                <?php
	                	$required_services = explode(',', $client->service_required);
	                ?>
	                <div class="col-md-6 client" style="margin-top: 2%">
	                    <div class="md-input-wrapper">
	                        <select name="service_required[]" multiple="multiple" id="service_required" class="md-form-control" required="required">
	                          <option value="0">Select A Service Required</option>
	                          @foreach($services as $service)
	                            <option value="{{ $service->id }}" @if(in_array($service->id, $required_services)) {{ "selected" }} @endif>{{ $service->name }}</option>
	                          @endforeach
	                        </select>
	                        <label style="top: -20px;">Service Required *</label>
	                        <span class="md-line"></span>
	                    </div>
	                </div>
	                <div class="col-md-6 client_group" style="margin-top: 1%">
	                    <div class="md-input-wrapper">
	                        <select name="counselor" id="counselor" class="md-form-control" required="required">
	                          <option value="0">Select A Counselor</option>
	                          @foreach($counselors as $counselor)
	                            <option value="{{ $counselor->id }}" @if($client->counselor ==  $counselor->id) {{ "selected" }} @endif>{{ $counselor->name }}</option>
	                          @endforeach
	                        </select>
	                        <label>Counselor *</label>
	                        <span class="md-line"></span>
	                    </div>
	                </div>
	                <div class="col-md-12">
	                  <div class="md-input-wrapper">
	                    <textarea name="address" class="md-form-control" required="required">{{ $client->address }}</textarea>
	                    <label>Address * </label>
	                    <span class="md-line"></span>
	                  </div>
	                </div>
	                <div class="col-md-6">
	                  <div class="md-input-wrapper">
	                    <textarea name="details" class="md-form-control">{{ $client->details }}</textarea>
	                    <label>Details</label>
	                    <span class="md-line"></span>
	                  </div>
	                </div>
	                <div class="col-md-6">
	                  <div class="md-input-wrapper">
	                    <textarea name="remarks" class="md-form-control">{{ $client->remarks }}</textarea>
	                    <label>Remarks</label>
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
	    $('#service_required').select2();
	});
</script>
@push('styles')
<style type="text/css" media="screen">
	.card-block{
		background: #fff;
	}	
</style>
@endpush
@endsection
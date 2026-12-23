@extends('admin.layout.master')
 
@section('content')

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
                     		<a href="{{ url('crm/service_status') }}">
                        		<span class="icofont icofont-double-right"> </span> 
                        		Service Statuses
                     		</a>
                  		</li>
                  		<li>
                     		<a href="{{ url('crm/service_status/edit') }}/{{ $service_status->id }}">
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
	            	{!! Form::model($service_status, 
	                        [
	                            'method' => 'PATCH',
	                            'route' =>  [
	                                            'service_status-update', $service_status->id
	                                        ],
	                            'enctype'=>'multipart/form-data',
	                            'class'=>'md-form-horizontal',
	                            'id'=>'document_update',
	                        ]
	                    ) 
	                !!}
	            	<div class="row">

	            		<div class="col-md-12">
		                  	<div class="md-input-wrapper">
		                    	<select name="country_id" id="country_id" class="md-form-control" >
		                      		<option>Select A Country</option>
		                      		@foreach($countries as $country)
		                        		<option value="{{ $country->id }}" @if($country->id==$country_id){{ "selected" }}@endif>{{ $country->country_name }}</option>
		                      		@endforeach
		                    	</select>
		                    	<label>Country *</label>
		                    	<span class="md-line"></span>
		                  	</div>
		                </div>

		                <div class="col-md-12 ser">
		                  	<div class="md-input-wrapper">
		                    	<select name="service_id" id="service_id" class="md-form-control" required="required">
	                      			<option>Select A Service</option>
	                      			@foreach($services as $service)
	                        			<option value="{{ $service->id }}" @if($service->id==$service_id){{ "selected" }}@endif>{{ $service->name }}</option>
	                      			@endforeach
	                    		</select>
		                    	<label>Service *</label>
		                    	<span class="md-line"></span>
		                  	</div>
		                </div>
		                <div class="col-md-12 sub">
		                  <div class="md-input-wrapper">
		                    <select name="sub_group" id="sub_group" class="md-form-control">
		                      	<option option value="0">Select A Sub Group</option>
                      			@foreach($sub_groups as $sub)
                        			<option value="{{ $sub->id }}" @if($sub_id==$sub->id){{ "selected" }}@endif>{{ $sub->name }}</option>
                      			@endforeach
		                    </select>
		                    <label>Sub Group </label>
		                    <span class="md-line"></span>
		                  </div>
		                </div>
						<div class="col-md-12">
							<div class="md-input-wrapper">
								<input type="text" name="name" value="{{ $service_status->name }}" class="md-form-control" required="required">
								<label>Name *</label>
								<span class="md-line"></span>
							</div>
						</div>
						
						
						<div class="col-md-12">
							<div class="md-input-wrapper">
								<select name="lead_status" id="lead_status" class="md-form-control" >
								  <option>Select Lead Status</option>
								  @foreach($lead_status as $row)
								    <option value="{{ $row->id }}" @if($service_status->lead_status == $row->id){{ "selected" }}@endif>{{ $row->name }}</option>
								  @endforeach
								</select>
								<label>Lead Status *</label>
								<span class="md-line"></span>
							</div>
		                </div>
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
<script type="text/javascript">
  $('document').ready(function(){
    $('#country_id').on('change',function(){
      var country_id = $(this).val();
      $('#service_id').html('');
      var url ="{{ url('crm/get_service_by_country') }}/"+country_id;
      $.get(url, function(data) {
        $('#service_id').append(data);
      });
    });
    $('#service_id').on('change',function(){
      var service_id = $(this).val();
      $('.sub').hide();
      $('#sub_group').html('');
      var url ="{{ url('crm/get_sub_group_by_service') }}/"+service_id;
      $.get(url, function(data) {
        $('#sub_group').append(data);
      });
      $('.sub').show();
    });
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
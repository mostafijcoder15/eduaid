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
                     		<a href="{{ url('crm/document') }}">
                        		<span class="icofont icofont-double-right"> </span> 
                        		Documents
                     		</a>
                  		</li>
                  		<li>
                     		<a href="{{ url('crm/document/edit') }}/{{ $document->id }}">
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
	            	{!! Form::model($document, 
	                        [
	                            'method' => 'PATCH',
	                            'route' =>  [
	                                            'document-update', $document->id
	                                        ],
	                            'enctype'=>'multipart/form-data',
	                            'class'=>'md-form-horizontal',
	                            'id'=>'document_update',
	                        ]
	                    ) 
	                !!}
	            	<div class="row">

	            		<div class="col-md-12" style="margin-top: 2%">
		                  	<div class="md-input-wrapper">
		                    	<select name="country_id" id="country_id" class="md-form-control" required="required">
		                      		<option>Select A Country</option>
		                      		@foreach($countries as $country)
		                        		<option value="{{ $country->id }}" @if($country->id==$service_country_id){{ "selected" }}@endif>{{ $country->country_name }}</option>
		                      		@endforeach
		                    	</select>
		                    	<label style="margin-top: -23px;color:#1976d2">Country *</label>
		                    	<span class="md-line"></span>
		                  	</div>
		                </div>

		                <div class="col-md-12 ser" style="margin-top: 2%">
		                  	<div class="md-input-wrapper">
		                    	<select name="service_id" id="service_id" class="md-form-control" required="required" >
	                      			<option>Select A Service</option>
	                      			@foreach($services as $service)
	                        			<option value="{{ $service->id }}" @if($service_id==$service->id){{ "selected" }}@endif>{{ $service->name }}</option>
	                      			@endforeach
	                    		</select>
		                    	<label style="margin-top: -23px;color:#1976d2">Service *</label>
		                    	<span class="md-line"></span>
		                  	</div>
		                </div>
		                <div class="col-md-12 sub" style="margin-top:1% ">
		                  	<div class="md-input-wrapper">
		                    	<select name="sub_group" id="sub_group" class="md-form-control" >
	                      			<option value="0">Select A Sub Group</option>
	                      			@foreach($sub_groups as $sub_group)
	                        			<option value="{{ $sub_group->id }}" @if($sub_id==$sub_group->id){{ "selected" }}@endif>{{ $sub_group->name }}</option>
	                      			@endforeach
	                    		</select>
		                    	<label style="margin-top: -23px;color:#1976d2">Sub Group </label>
		                    	<span class="md-line"></span>
		                  	</div>
		                </div>

						<div class="col-md-12" style="margin-top: 2%">
		                  	<div class="md-input-wrapper">
		                    	<select name="doc_id" id="doc_id" class="md-form-control" required="required">
		                      		<option>Select A Document</option>
		                      		@foreach($document_list as $doc)
		                        		<option value="{{ $doc->id }}" @if($doc->id == $document->document_list_id){{ "selected" }}@endif>{{ $doc->name }}</option>
		                      		@endforeach
		                    	</select>
		                    	<label>Document Name*</label>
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
      var url ="{{ url('crm/get_service_by_country') }}/"+country_id;
      $('#service_id').html('');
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
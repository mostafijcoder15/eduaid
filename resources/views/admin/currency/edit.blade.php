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
                     		<a href="{{ url('crm/currency') }}">
                        		<span class="icofont icofont-double-right"> </span> 
                        		Currencies
                     		</a>
                  		</li>
                  		<li>
                     		<a href="{{ url('crm/currency/edit') }}/{{ $currency->id }}">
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
	            	{!! Form::model($currency, 
	                        [
	                            'method' => 'PATCH',
	                            'route' =>  [
	                                            'currency-update', $currency->id
	                                        ],
	                            'enctype'=>'multipart/form-data',
	                            'class'=>'md-form-horizontal',
	                            'id'=>'currency_update',
	                        ]
	                    ) 
	                !!}
	            	<div class="row">
      					<div class="col-md-6">
      						<div class="md-input-wrapper">
      							<input type="text" name="name" value="{{ $currency->name }}" class="md-form-control" required="required">
      							<label>Name *</label>
      							<span class="md-line"></span>
      						</div>
      					</div>
		                <div class="col-md-6">
		                  <div class="md-input-wrapper">
		                    <input type="text" name="short_code" value="{{ $currency->short_code }}" class="md-form-control" required="required">
		                    <label>Short Code *</label>
		                    <span class="md-line"></span>
		                  </div>
		                </div>
		                <div class="col-md-6 currency">
		                    <div class="md-input-wrapper">
		                        <select name="country_id" id="country_id" class="md-form-control" required="required">
		                          <option value="0">Select A Country</option>
		                          @foreach($countries as $country)
		                            <option value="{{ $country->id }}" 
		                            	@if($currency->country_id == $country->id) {{ "selected" }} @endif>
		                            	{{ $country->country_name }}
		                            </option>
		                          @endforeach
		                        </select>
		                        <label>Country *</label>
		                        <span class="md-line"></span>
		                    </div>
		                </div>

		                <div class="col-md-6">
		                  <div class="md-input-wrapper">
		                    <input type="number" name="rate" value="{{ $currency->rate }}" step="0.01" min="1" class="md-form-control" required="required">
		                    <label>Rate *</label>
		                    <span class="md-line"></span>
		                  </div>
		                </div>

      					<div class="col-md-12">
      						<div class="md-input-wrapper">
      							<input type="submit" class="btn btn-success f-right md-form-control" value="Save" >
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
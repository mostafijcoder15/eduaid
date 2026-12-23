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
                     		<a href="{{ url('crm/account_head') }}">
                        		<span class="icofont icofont-double-right"> </span> 
                        		Account Heads
                     		</a>
                  		</li>
                  		<li>
                     		<a href="{{ url('crm/account_head/create') }}">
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
            	{!! Form::open(array('route' => 'account_head-create','method'=>'POST')) !!}
            	<div class="row">
      					<div class="col-md-12">
      						<div class="md-input-wrapper">
      							<input type="text" name="name" class="md-form-control" required="required">
      							<label>Name *</label>
      							<span class="md-line"></span>
      						</div>
      					</div>
                <div class="col-md-6 account_head">
                    <div class="md-input-wrapper">
                        <select name="account_type_id" id="account_type_id" class="md-form-control" required="required">
                          <option value="0">Select An Account Type</option>
                          @foreach($account_types as $account_type)
                            <option value="{{ $account_type->id }}">{{ $account_type->name }}</option>
                          @endforeach
                        </select>
                        <label>Account Type *</label>
                        <span class="md-line"></span>
                    </div>
                </div>
                <div class="col-md-6 account_head_group">
                    <div class="md-input-wrapper">
                        <select name="parent_id" id="parent_id" class="md-form-control">
                          <option value="0">Select A Parent</option>
                          @foreach($parents as $parent)
                            <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                          @endforeach
                        </select>
                        <label>Parent </label>
                        <span class="md-line"></span>
                    </div>
                </div>

                <div class="col-md-12">
                  <div class="md-input-wrapper">
                    <input type="number" name="opening_balance" value="0.00" step="0.50" min="0" class="md-form-control">
                    <label>Opening Balance</label>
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
<script type="text/javascript">
  


</script>
@push('styles')
<style type="text/css" media="screen">
	.card-block{
		background: #fff;
	}	
</style>
@endpush
@endsection
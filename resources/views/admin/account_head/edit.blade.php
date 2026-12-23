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
                     		<a href="{{ url('crm/account_head') }}">
                        		<span class="icofont icofont-double-right"> </span> 
                        		Account Heads
                     		</a>
                  		</li>
                  		<li>
                     		<a href="{{ url('crm/account_head/edit') }}/{{ $account_head->id }}">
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
	            	{!! Form::model($account_head, 
	                        [
	                            'method' => 'PATCH',
	                            'route' =>  [
	                                            'account_head-update', $account_head->id
	                                        ],
	                            'enctype'=>'multipart/form-data',
	                            'class'=>'md-form-horizontal',
	                            'id'=>'account_head_update',
	                        ]
	                    ) 
	                !!}
	            	<div class="row">
						<div class="col-md-12">
							<div class="md-input-wrapper">
								<input type="text" name="name" value="{{ $account_head->name }}" class="md-form-control" required="required">
								<label>Name</label>
								<span class="md-line"></span>
							</div>
						</div>
		                <div class="col-md-6 account_head">
		                    <div class="md-input-wrapper">
		                        <select name="account_type_id" id="account_type_id" class="md-form-control" required="required">
		                          <option value="0">Select An Account Type</option>
		                          @foreach($account_types as $account_type)
		                            <option value="{{ $account_type->id }}" @if($account_head->type_id == $account_type->id) {{ "selected" }} @endif> {{ $account_type->name }}</option>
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
		                            <option value="{{ $parent->id }}" @if($account_head->parent_head == $parent->id) {{ "selected" }} @endif>{{ $parent->name }}</option>
		                          @endforeach
		                        </select>
		                        <label>Parent</label>
		                        <span class="md-line"></span>
		                    </div>
		                </div>

		                <div class="col-md-12">
		                  <div class="md-input-wrapper">
		                    <input type="number" name="opening_balance" value="{{ $account_head->opening_balance }}" step="0.50" min="0" class="md-form-control">
		                    <label>Opening Balance </label>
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
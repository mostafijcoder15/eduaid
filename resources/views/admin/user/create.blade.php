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
                     		<a href="{{ url('crm/user') }}">
                        		<span class="icofont icofont-double-right"> </span> 
                        		Users
                     		</a>
                  		</li>
                  		<li>
                     		<a href="{{ url('crm/user/create') }}">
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
            	{!! Form::open(array('route' => 'user-create','method'=>'POST')) !!}
            	<div class="row">
      					<div class="col-md-12">
      						<div class="md-input-wrapper">
      							<input type="text" name="name" class="md-form-control" required="required">
      							<label>Name</label>
      							<span class="md-line"></span>
      						</div>
      					</div>
                
      					<div class="col-md-12">
      						<div class="md-input-wrapper">
      							<input type="email" name="email" class="md-form-control" required="required">
      							<label>Email</label>
      							<span class="md-line"></span>
      						</div>
      					</div>

                <div class="col-md-12">
                  <div class="md-input-wrapper">
                    <input type="password" name="password" class="md-form-control" required="required">
                    <label>Password</label>
                    <span class="md-line"></span>
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="md-input-wrapper">
                    <input type="password" name="confirm-password" class="md-form-control" required="required">
                    <label>Confirm Password</label>
                    <span class="md-line"></span>
                  </div>
                </div>

                 <div class="col-md-12">
                  <div class="md-input-wrapper">
                    <input type="text" name="mobile" class="md-form-control" required="required">
                    <label>Mobile</label>
                    <span class="md-line"></span>
                  </div>
                </div>

                <div class="col-md-12" style="margin-bottom: 3%">
                  <div class="md-input-wrapper">
                    <label class="f-left"><h3>Roles</h3></label>
                    <span class="md-line"></span>
                  </div>
                </div>
                <hr>
                @foreach($roles as $row)
                  <div class="col-md-12" style="margin-bottom: 3%;margin-top: 2%">
                    <label class="f-left m-l-5">{{ $row->display_name }}</label>
                    <label class="f-right">
                      <input type="checkbox" name="roles[]" value="{{ $row->id }}" class="ios-switch success" >
                        <div>
                            <div></div>
                        </div>
                    </label>
                  </div>
                @endforeach
      					<div class="col-md-12">
      						<div class="md-input-wrapper">
      							<input type="submit" class="btn btn-success pull-right md-form-control" value="Save" >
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
@push('js')
<script type="text/javascript">
  $(document).ready(function(){
    //$('.success').on('click',funct)
  });
</script>
@endpush
@endsection
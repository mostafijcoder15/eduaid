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
                     		<a href="{{ url('crm/user/profile') }}">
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
	            @if ($message = Session::get('success'))
	                <div class="alert alert-success" style="margin-top: 2%" role="alert">
	                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
	                        <span aria-hidden="true">&times;</span>
	                    </button>
	                    <p style="color:#fff">{{ $message }}</p>
	                </div>
	            @endif
	            @if ($message = Session::get('failure'))
	                <div class="alert alert-danger" style="margin-top: 2%" role="alert">
	                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
	                        <span aria-hidden="true">&times;</span>
	                    </button>
	                    <p style="color:#fff">{{ $message }}</p>
	                </div>
	            @endif
	            <div class="card-block">
	            	{!! Form::open(array('route' => 'user_profile_update','method'=>'POST','enctype'=>'multipart/form-data','class'=>'md-form-horizontal')) !!}
	            	<div class="row">
						<div class="col-md-12">
							<div class="md-input-wrapper">
								<input type="text" name="name" value="{{ $user->name }}" class="md-form-control" required="required" readonly>
								{{--<label>Name</label>--}}
								<span class="md-line"></span>
							</div>
						</div>
						<div class="col-md-12">
							<div class="md-input-wrapper">


								<input type="email" name="email" value="{{ $user->email }}" class="md-form-control" required="required" readonly>

								{{--<label>Email</label>--}}

								<span class="md-line"></span>
							</div>
						</div>
						<div class="col-md-12">
		                  <div class="md-input-wrapper {{ $errors->has('old') ? ' has-error' : '' }}">
		                    <input type="password" name="old" class="md-form-control">
		                    <label>Old Password</label>
		                    <span class="md-line"></span>
		                  </div>
		                </div>

						<div class="col-md-12">
		                  <div class="md-input-wrapper" {{ $errors->has('password') ? ' has-error' : '' }}>
		                    <input type="password" name="password" class="md-form-control">
		                    <label>New Password</label>
		                    <span class="md-line"></span>
		                  </div>
		                </div>

		                <div class="col-md-12">
		                  <div class="md-input-wrapper">
		                    <input type="password" name="confirm-password" class="md-form-control">
		                    <label>Confirm Password</label>
		                    <span class="md-line"></span>
		                  </div>
		                </div>
		                
		                <div class="col-md-12">
		                  <div class="md-input-wrapper">
		                    <input type="file" name="photo" class="md-form-control">
		                    <label>Photo</label>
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
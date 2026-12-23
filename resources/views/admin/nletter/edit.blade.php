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
                     		<a href="{{ url('crm/newsletter') }}">
                        		<span class="icofont icofont-double-right"> </span> 
                        		Newsletter List
                     		</a>
                  		</li>
                  		<li>
                     		<a href="{{ url('crm/newsletter-edit') }}/{{ $editNletters->id }}">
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
	            	{!! Form::model($editNletters, 
	                        [
	                            'method' => 'PATCH',
	                            'route' =>  [
	                                            'news-letter-update', $editNletters->id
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
		                    <textarea name="title" class="md-form-control" required="required">{{ $editNletters->title }}</textarea>
		                    <label>Title *</label>
		                    <span class="md-line"></span>
		                  </div>
		                </div>
		                <div class="col-md-10">
			             <div class="md-input-wrapper">
			                <input type="file" name="image" style="background:#fff0f0;"  class="md-form-control">
			                <label style="margin-top:-3px;">Cover Image - (jpg/png/gif) 560 X 148 *</label>
			                <span class="md-line"></span>
			              <span class="md-line"></span>
			            </div>
			          </div> 

			          <div class="col-md-2 pt-3 text-right">
			              @if(file_exists( public_path().'/uploads/'.@$editNletters->image ) && @$editNletters->image != null)
			                  <img class="card-img img-thumbnail" src="{{ asset('/uploads').'/'.$editNletters->image }}" alt="Image" style="height:60px;max-width:100px;"> 
			              @endif 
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
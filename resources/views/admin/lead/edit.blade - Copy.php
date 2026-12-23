@extends('admin.layout.master')
 
@section('content')
<link rel="stylesheet" type="text/css" href="{{ asset('/css/select2.min.css') }}">
<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/adapters/jquery.js') }}"></script>
<!-- Bootstrap Date-Picker css -->
<link rel="stylesheet" href="{{ asset('/admin/assets/css/bootstrap-datetimepicker.css') }}" />
<link rel="stylesheet" href="{{ asset('/admin/assets/css/bootstrap-tagsinput.css') }}" />
<script src="{{ asset('/admin/assets/js/moment-with-locales.min.js') }}"></script>

<!-- Bootstrap Datepicker js -->
<script type="text/javascript" src="{{ asset('/admin/assets/js/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('/admin/assets/js/bootstrap-datetimepicker.min.js') }}"></script>
<script src="{{ asset('/admin/assets/js/bootstrap-tagsinput.js') }}"></script>
<div class="tab-list">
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
                     		<a href="{{ url('crm/lead') }}">
                        		<span class="icofont icofont-double-right"> </span> 
                        		Leads
                     		</a>
                  		</li>
                  		<li>
                     		<a href="{{ url('crm/lead/edit') }}/{{ $lead->id }}">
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
	            	{!! Form::model($lead, 
	                        [
	                            'method' => 'PATCH',
	                            'route' =>  [
	                                            'lead-update', $lead->id
	                                        ],
	                            'enctype'=>'multipart/form-data',
	                            'class'=>'md-form-horizontal',
	                            'id'=>'lead_update',
	                        ]
	                    ) 
	                !!}
	            	<div class="row">
						        <div class="col-md-12">
	                  		<div class="md-input-wrapper">
  			                    <select name="title" class="md-form-control" required="required">
  			                      <option value="none">Select A Title</option>
  			                      <option value="Mr" @if($lead->title=="Mr"){{ "selected" }} @endif>Mr.</option>
  			                      <option value="Mrs." @if($lead->title=="Mrs."){{ "selected" }} @endif>Mrs</option>
  			                      <option value="Miss" @if($lead->title=="Miss"){{ "selected" }} @endif>Miss</option>
  			                    </select>
  	                    		<label>Title *</label>
  	                    		<span class="md-line"></span>
  	                  	</div>
  	                </div>

          					<div class="col-md-6">
          						<div class="md-input-wrapper">
          							<input type="text" name="first_name" value="{{ $lead->first_name }}" class="md-form-control" required="required">
          							<label>First Name *</label>
          							<span class="md-line"></span>
          						</div>
          					</div>

		                <div class="col-md-6">
		                  	<div class="md-input-wrapper">
		                    	<input type="text" name="last_name" value="{{ $lead->last_name }}" class="md-form-control" required="required">
		                    	<label>Last Name *</label>
		                    	<span class="md-line"></span>
		                  	</div>
		                </div>

		                <div class="col-md-6">
		                  	<div class="md-input-wrapper">
		                    	<input type="email" name="email" value="{{ $lead->email }}" class="md-form-control" required="required">
		                    	<label>Email *</label>
		                    	<span class="md-line"></span>
		                  	</div>
		                </div>

		                <div class="col-md-6">
		                  	<div class="md-input-wrapper">
		                    	<input type="text" name="phone" value="{{ $lead->phone }}" class="md-form-control" required="required">
		                    	<label>Mobile No *</label>
		                    	<span class="md-line"></span>
		                  	</div>
		                </div>

		                <div class="col-md-12">
                        <div class="md-input-wrapper">
                          <label style="top:4px;color:#1b8bf9">Date of Birth *</label>
                        </div>
                        <div class="md-input-wrapper">
                          <div class="input-group date datetimepicker11">
                              <input type="text" name="dob" value="{{ date('d/m/Y',strtotime($lead->dob)) }}" id="date1" class="form-control">
                          </div>
                          <span class="md-line"></span>
                        </div>
		                </div>
                    <div class="col-md-6">
                        <div class="md-input-wrapper">
                          <select name="country" class="md-form-control" required="required">
                              <option value="0">Select A Country</option>
                              @foreach($countries as $country)
                                <option value="{{ $country->id }}" @if($lead->country==$country->id){{ "selected" }}@endif>{{ $country->country_name }}</option>
                              @endforeach
                          </select>
                          <label>Country *</label>
                          <span class="md-line"></span>
                        </div>
                    </div>

		                <div class="col-md-6">
		                  	<div class="md-input-wrapper">
		                    	<textarea name="address" class="md-form-control">{{ $lead->address }}</textarea>
		                    	<label>Address</label>
		                    	<span class="md-line"></span>
		                  	</div>
		                </div>

                    <div class="col-md-6">
                      <div class="md-input-wrapper">
                        <input type="text" name="city" value="{{ $lead->city }}" class="md-form-control">
                        <label>City </label>
                        <span class="md-line"></span>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="md-input-wrapper">
                        <input type="text" name="zip" value="{{ $lead->zip }}" class="md-form-control">
                        <label>Zip </label>
                        <span class="md-line"></span>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="md-input-wrapper">
                        <select name="highest_edu" class="md-form-control">
                          <option value="">Select A Education Level</option>
                          <option value="Diploma or Trade" @if($lead->highest_edu=="Diploma or Trade"){{ "selected" }}@endif>Diploma or Trade</option>
                          <option value="Bachelor Degree" @if($lead->highest_edu=="Bachelor Degree"){{ "selected" }}@endif>Atleast A Bachelor Degree</option>
                          <option value="Doctorate" @if($lead->highest_edu=="Doctorate"){{ "selected" }}@endif>Doctorate</option>
                        </select>
                        <label>Highest Education Level </label>
                        <span class="md-line"></span>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="md-input-wrapper">
                        <select name="occupation" class="md-form-control" required="required">
                          <option value="0">Select A Occupation</option>
                          @foreach($occupations as $occupation)
                            <option value="{{ $occupation->id }}" @if($lead->occupation==$occupation->id){{ "selected" }}@endif>{{ $occupation->name }}</option>
                          @endforeach
                        </select>
                        <label>Occupation *</label>
                        <span class="md-line"></span>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="md-input-wrapper">
                        <input type="number" value="{{ number_format($lead->job_exp,2) }}" name="job_exp" step=".50" min="0.00" value="0.00" class="md-form-control">
                        <label>Job Experience (In Years) *</label>
                        <span class="md-line"></span>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="md-input-wrapper">
                        <input type="text" name="company" value="{{ $lead->company }}" class="md-form-control">
                        <label>Company </label>
                        <span class="md-line"></span>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="md-input-wrapper">
                        <input type="number" name="ielts" step=".50" min="0.00" value="0.00" max="9.00" value="{{ number_format($lead->ielts,2) }}" class="md-form-control">
                        <label>IELTS</label>
                        <span class="md-line"></span>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="md-input-wrapper">
                        <input type="number" name="gre" value="{{ number_format($lead->gre,2) }}" step="1.00" min="0.00" value="0.00" class="md-form-control">
                        <label>GRE</label>
                        <span class="md-line"></span>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="md-input-wrapper">
                        <input type="number" name="toffel" value="{{ number_format($lead->toffel,2) }}" step="1.00" min="0.00" value="0.00" class="md-form-control">
                        <label>TOFFEL</label>
                        <span class="md-line"></span>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="md-input-wrapper">
                        <input type="number" name="gmat" value="{{ number_format($lead->gmat,2) }}" step="1.00" min="0.00" value="0.00" class="md-form-control">
                        <label>GMAT</label>
                        <span class="md-line"></span>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="md-input-wrapper">
                        <select name="prof_level" class="md-form-control" required="required">
                          <option value="0">Select Level</option>
                          <option value="0" @if($lead->prof_level==0){{ "selected" }}@endif>Competent English</option>
                          <option value="10" @if($lead->prof_level==10){{ "selected" }}@endif>Proficient English</option>
                          <option value="20" @if($lead->prof_level==20){{ "selected" }}@endif>Superior English</option>
                        </select>
                        <label>Einglish Proficency Lavel *</label>
                        <span class="md-line"></span>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="md-input-wrapper">
                        <input type="number" value="{{ number_format($lead->score,2) }}" name="score" step=".50" min="0.00" value="0.00" class="md-form-control">
                        <label>Score </label>
                        <span class="md-line"></span>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="md-input-wrapper">
                        <select name="status_id" class="md-form-control" required="required">
                          <option value="1">Select A Status</option>
                          @foreach($statuses as $status)
                            <option value="{{ $status->id }}" @if($lead->status_id==$status->id){{ "selected" }}@endif>{{ $status->name }}</option>
                          @endforeach
                        </select>
                        <label>Status *</label>
                        <span class="md-line"></span>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="md-input-wrapper">
                        <select name="source_id" class="md-form-control" required="required">
                          <option value="2">Select A Source</option>
                          @foreach($sources as $source)
                            <option value="{{ $source->id }}" @if($lead->source_id==$source->id){{ "selected" }}@endif>{{ $source->name }}</option>
                          @endforeach
                        </select>
                        <label>Source *</label>
                        <span class="md-line"></span>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="md-input-wrapper">
                        <select name="service_id[]" multiple="multiple" id="my" class="md-form-control my-select">
                          <option>Select A Service</option>
                          @foreach($services as $service)
                            <option value="{{ $service->id }}" @if(in_array($service->id, $lead_services)){{ "selected" }}@endif>  @if($service->country_id !=0){{ $service->country->country_code }} - @endif {{ $service->name }}</option>
                          @endforeach
                        </select>
                        <label style="top:-16px">Service *</label>
                        <span class="md-line"></span>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="md-input-wrapper">
                        <select name="priority" class="md-form-control">
                          <option value="0">Select Priority</option>
                          <option value="0" @if($lead->priority==0){{ "selected" }}@endif>Low</option>
                          <option value="1" @if($lead->priority==1){{ "selected" }}@endif>Midium</option>
                          <option value="2" @if($lead->priority==2){{ "selected" }}@endif>High</option>
                        </select>
                        <label>Priority *</label>
                        <span class="md-line"></span>
                      </div>
                    </div>

                    @if($lead->cv_name))
                      <div class="col-md-6" id="already_cv">
                        <div class="md-input-wrapper">
                        <span  style="margin-top: 1%">Already Uploaded a Resume for this Lead. To change Resume <a href="#" id="change_cv">Click here</a></span>
                        </div>
                      </div>
                    @else
                      <div class="col-md-6">
                        <div class="md-input-wrapper">
                          <input type="file" name="cv"  class="md-form-control">
                          <label>Resume (pdf/doc/docx) *</label>
                          <span class="md-line"></span>
                        </div>
                      </div>
                    @endif
                    <div class="col-md-6" id="chng_cv" style="display: none">
                      <div class="md-input-wrapper">
                          <input type="file" name="cv"  class="md-form-control">
                        <label>Resume (pdf/doc/docx) *</label>
                        <span class="md-line"></span>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="md-input-wrapper">
                        <input type="text" name="reference" value="{{ $lead->reference }}" class="md-form-control">
                        <label>Reference</label>
                        <span class="md-line"></span>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="md-input-wrapper">
                        <input type="text" name="tags" class="md-form-control" value="@foreach($lead_tags as $lead_tag){{ $lead_tag }} , @endforeach" data-role="tagsinput" > 
                        {{-- <select name="tags[]" multiple="multiple" id="my-select" class="md-form-control my-select">
                          <option>Select Tag/Tags</option>
                          @foreach($tags as $tag)
                            <option value="{{ $tag->id }}" @if(in_array($tag->id, $lead_tags)){{ "selected" }}@endif>{{ $tag->name }}</option>
                          @endforeach
                        </select> --}}
                        <label style="margin-top: -1%;">Tags</label>
                        <span class="md-line"></span>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="md-input-wrapper">
                        <select class="md-form-control" name="assigned_to" @if(!Auth::id() ==1) disabled="disabled" @endif>
                          <option>Select A User</option>
                          @foreach($users as $user)
                            <option value="{{ $user->id }}" @if($lead->assigned_to==$user->id){{ "selected" }}@endif>{{ $user->name }}</option>
                          @endforeach
                        </select>
                        <label>Assign User *</label>
                        <span class="md-line"></span>
                      </div>
                    </div>
          					<div class="col-md-12">
          						<div class="md-input-wrapper">
          							<textarea name="description" style="margin-top: 1%" class="md-form-control my-editor">{{ $lead->description }}</textarea>
          							<label>Description</label>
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
@push('styles')
<style type="text/css" media="screen">
	.card-block{
		background: #fff;
	}
  .cke_editor_description{
    margin-top: 2% !important
  }	
</style>
@endpush
@push('js')
  <script src="{{ asset('/admin/assets/js/inputmask.js') }}"></script>
  <script src="{{ asset('/admin/assets/js/jquery.inputmask.js') }}"></script>
  <script src="{{ asset('/admin/assets/js/autoNumeric.js') }}"></script>
  <script src="{{ asset('/admin/assets/js/form-mask.js') }}"></script>
  <script src="{{ asset('/js/select2.full.min.js') }}"></script>


  <script type="text/javascript">
    $('textarea.my-editor').ckeditor({
        filebrowserImageBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Images',
        filebrowserImageUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Images&_token={{csrf_token()}}',
        filebrowserBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Files',
        filebrowserUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Files&_token={{csrf_token()}}'
    });
    $(document).ready(function(){
      $('body').on('click','#change_cv',function(e){
        e.preventDefault();
        $('#already_cv').hide();
        $('#chng_cv').show();
      });
    });
    $('.my-select').select2();
    //$('#my').select2();
    $('#date1').datepicker({
        icons: {
            time: "icofont icofont-clock-time",
            date: "icofont icofont-ui-calendar",
            up: "icofont icofont-rounded-up",
            down: "icofont icofont-rounded-down",
            next: "icofont icofont-rounded-right",
            previous: "icofont icofont-rounded-left"
        }
    });
  </script>
@endpush
@endsection
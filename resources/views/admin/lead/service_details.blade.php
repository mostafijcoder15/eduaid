@extends('admin.layout.master')
 
@section('content')

<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/adapters/jquery.js') }}"></script>
<!-- bash syntaxhighlighter css -->
<link type="text/css" rel="stylesheet" href="{{ asset('/admin/assets/css/shCoreDjango.css') }}" />
   <!-- Font Awesome -->
<link href="{{ asset('/admin/assets/css/font-awesome.min.css') }}" rel="stylesheet" type="text/css">
<!-- Bootstrap Date-Picker css -->
<link rel="stylesheet" href="{{ asset('/admin/assets/css/bootstrap-datetimepicker.css') }}" />
<script src="{{ asset('/admin/assets/js/moment-with-locales.min.js') }}"></script>

<!-- Bootstrap Datepicker js -->
<script type="text/javascript" src="{{ asset('/admin/assets/js/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('/admin/assets/js/bootstrap-datetimepicker.min.js') }}"></script>
<!-- Dropzone css -->
<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/dropzone.css') }}">
<!-- Dropzone js -->
<script src="{{ asset('/admin/assets/js/dropzone.js') }}"></script>

<div class="tab-list">

	<div class="row mt-20">
        <div class="col-md-12 p-0">
            <div class="card">
	            <div class="card-block breadcrumb-icon-block">
	                <div id="brad"></div>
	            </div>
	         </div>
        </div>
    </div>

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
    </div>
    <div class="card">
        @if ($message = Session::get('success'))
            <div class="alert alert-success" style="margin-top: 2%" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <p style="color:#fff">{{ $message }}</p>
            </div>
        @endif

        @if ($message = Session::get('wrong'))
            <div class="alert alert-danger" style="margin-top: 2%" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <p style="color:#fff">{{ $message }}</p>
            </div>
        @endif
    </div>
    <!-- Row end -->
	<!-- Row Starts -->

	<div class="row">
        <div class="col-xl-4 col-lg-5 col-md-6 push-lg-7 push-xl-8 push-md-6 task-detail-right">
            
            <div class="card">
                <div class="card-header">
                    <h5 class="card-header-text"><i class="icofont icofont-ui-note"></i> Essential Info</h5>
                </div>
                <div class="card-block" style="padding: 0.25rem;">
                    
                    <div id="info">
                        
                    </div>
                </div>
            </div>

            {{-- Lead Documents Start --}}

            <div class="card">
                <div class="card-header">
                    <h5 class="card-header-text">
                        <i class="icofont icofont-file-alt"></i> Service Forms
                    </h5>
                </div>
                <div class="card-block">
                    <div class="new-task">
                        <div class="service-document">
                        @if(count($leadServiceForm) > 0)
                            <?php $d = 1; ;?>
                            @foreach($leadServiceForm as $lead_doc)

                            @php
                                $check = $lead_doc->check_download($lead->id,$serv_id,$lead_doc->id);
                            @endphp

                            <h4 class="header-label">Main file</h4>
                            <a class="file-title" href="{{ url('/documentslead/'.$lead_doc->document) }}" download="{{ $lead_doc->document }}">{{ $lead_doc->title }}</a>
                                
                            @if($check != false)
                                <h4 class="header-label">New file</h4>
                                <a class="file-title" href="{{ url('/documentslead/'.$check->document) }}" download="{{ $check->document }}">{{ $check->document }}</a>
                            @endif
                                <form action="{{ url('crm/upload_docleadfile') }}/{{ $lead->id }}/{{ $serv_id }}" method="POST" name="dead_doc{{ $d }}" enctype="multipart/form-data">
                                    {{ csrf_field() }}
                                    <input type="hidden" name="file_id" value="{{ $lead_doc->id }}">
                                    <div class="input-group custome-labelbtn">
                                       <div class="input-group-btn">
                                            <label class="btn btn-default">
                                                File<input type="file" name="file" hidden id="testrk{{ $d }}">
                                            </label>
                                             <button class="btn btn-default" type="submit" id="upload{{ $d }}">Upload</button>
                                             <label class="btn btn-default" onclick="return sendEmailmodel('<?=$lead_doc->id;?>','<?=$lead_doc->document;?>');">Email</label>
                                            @if( $check != false )
                                                <label class="btn btn-default orange">&nbsp;</label>
                                            @else
                                                <label class="btn btn-default yellow">&nbsp;</label>
                                            @endif

                                        </div>
                                    </div>
                                </form>
                                <ul class="list-unstyled list-inline">
                                    <li></li>
                                </ul>
                                <div class="to-do-list">
                                    <div class="rkmd-checkbox checkbox-rotate">
                                       
                                    </div>
                                </div>
                            <?php $d++;?>
                            @endforeach
                        @else
                        <label class="label label-md  label-warning">
                            Currently not Available!
                        </label>
                        @endif
                        </div>
                    </div>
                </div>
            </div>


                <!-- <div class="card">
                    <div class="card-header">
                        <h5 class="card-header-text">
                            <i class="icofont icofont-file-alt"></i> Uploaded Lead Documents 
                        </h5>
                    </div>
                    <div class="card-block">
                        <div class="new-task">
                            <div id="other_docs_lead"></div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-header-text">
                           <i class="zmdi zmdi-file"></i> Upload Lead Docs
                        </h5>
                    </div>



                    <div class="card-block">
                        <div id="myDropZoneLead" class="dropzone"></div>
                    </div>
                </div> -->
                
            {{-- Lead Documents End --}}
            <div class="card">
                <div class="card-header">
                    <h5 class="card-header-text"><i class="icofont icofont-edit"></i> Last Remarks</h5>
                </div>
                <div class="card-block">
                    <div class="col-md-12">
                        <div class="md-input-wrapper">
                            <textarea name="remarks"  style="margin-top: 1%" class="md-form-control" id="remarks" required="required"></textarea>
                            <label>Remarks</label>
                            <span class="md-line"></span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="md-input-wrapper">
                            <span class="btn btn-success pull-right md-form-control sub34" >Save</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h5 class="card-header-text">
                       <i class="icofont icofont-edit"></i> Remarks
                    </h5>
                </div>
                <div class="card-block">
                    <div id="remarks_load" style="max-height: 250px;overflow-y: auto;" class="test_scroller">
                        
                    </div>
                </div>
            </div>
            <div class="card">
				<div class="card-header">
					<h5 class="card-header-text">
						<i class="icofont icofont-file-alt"></i> Required Documents (Service)
					</h5>
				</div>
				<div class="card-block">
					<div class="new-task">
                        @foreach($documents as $document)
                            @php
                                $check = $lead->check_download($lead->id,$document->id);
                            @endphp
    						<div class="to-do-list">
    							<div class="rkmd-checkbox checkbox-rotate">
    								<label class="input-checkbox checkbox-primary check-task ">
        								    <input type="checkbox" id="checkbox_{{ $document->id }}"
                                                    @if($check != false)
                                                        @if(file_exists(public_path('/').'documents/'.$check)) 
                                                            checked 
                                                        @endif 
                                                    @endif
                                                disabled="disabled">
        								    <span class="checkbox"></span>
    								</label>
    								<label>
                                        @if($check != false)
			                            <a href="{{ url('/documents/'.$check) }}" download="{{ $document->doc_details->name.'-file_'.$check }}">
                                            {{ $document->doc_details->name }}  
                                        </a>
                                        @else
                                            {{ $document->doc_details->name }}
                                        @endif
                                    </label>
    							</div>

    							<div class="f-right">
    								<a href="#" class="delete_todolist up_{{ $document->id }}" data-toggle="tooltip" data-placement="left" title="" data-original-title="Change or Upload file" data-doc_id="{{ $document->id }}">
                                        <i class="zmdi zmdi-upload"></i>
                                    </a>
    							</div>
                                <div class="doc_{{ $document->id }}" style="display: none">
                                    {!! Form::open(
                                        [
                                            'method' => 'POST',
                                            'url' => ['crm/file-upload/'. $lead->id.'/'.$document->id],
                                            'enctype'=>'multipart/form-data',
                                            'id'=>'form_'.$document->id,
                                            'style'=>'display:inline'
                                        ]) 
                                    !!}
                                        <input type="file" name="doc_{{ $document->id }}" class="up_doc_{{ $document->id }}">
                                    {!! Form::close() !!}
                                </div>
    						</div>
                        @endforeach
                        <div id="other_docs">
                            
                        </div>
					</div>
				</div>
			</div>
            <div class="card">
                <div class="card-header">
                    <h5 class="card-header-text">
                       <i class="zmdi zmdi-file"></i> Upload Other Docs
                    </h5>
                </div>
                <div class="card-block">
                    <div id="myDropZone" class="dropzone"></div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-header-text">
                        <i class="icofont icofont-listing-box"></i> Activity Log 
                    </h5>
                </div>
                <div id="acc_list" style="max-height: 250px;overflow-y: auto;" class="test_scroller">
                    
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h5 class="card-header-text">
                       <i class="icofont icofont-plus"></i> Add Note
                    </h5>
                </div>
                <div class="card-block">
                    <div class="col-md-12">
                        <div class="md-input-wrapper">
                            <textarea name="description4"  style="margin-top: 1%" class="md-form-control" id="note" required="required"></textarea>
                            <label>Description</label>
                            <span class="md-line"></span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="md-input-wrapper">
                            <span class="btn btn-success pull-right md-form-control sub33" >Save</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h5 class="card-header-text">
                       <i class="icofont icofont-edit"></i> Notes
                    </h5>
                </div>
                <div class="card-block">
                    <div id="notes" style="max-height: 250px;overflow-y: auto;" class="test_scroller">
                        
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-8 col-lg-7 col-md-6 pull-lg-5 pull-xl-4 pull-md-6">
            @if($special_info != '')
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-header-text" style="color: #1b8bf9;">
                            Student Visa Required Information
                        </h5>
                    </div>
                    <div class="card-block">
                        <div class="col-md-12">
                            <div class="md-input-wrapper">
                                <select name="country_id" id="country_id" class="md-form-control" >
                                    <option value="0">Select A Country</option>
                                        @foreach($service_countries as $country)
                                            <option value="{{ $country->id }}" @if($special_info->country_id ==  $country->id){{ "selected" }}@endif >{{ $country->country_name }}</option>
                                        @endforeach
                                </select>
                                <label>Preferred Country *</label>
                                <span class="md-line"></span>
                            </div>
                        </div>
                        <div class="col-md-12 uni">
                            <div class="md-input-wrapper">
                                <select name="university_id" id="university_id" class="md-form-control" required="required">
                                    <option value="0"></option>
                                    @foreach($universities as $university)
                                        <option value="{{ $university->id }}" @if($special_info->university_id ==  $university->id){{ "selected" }}@endif >{{ $university->name }}</option>
                                    @endforeach
                                </select>
                                <label>University *</label>
                                <span class="md-line"></span>
                            </div>
                        </div>
                        <div class="col-md-12 course_group" style="display:none">
                            <div class="md-input-wrapper">
                                <select name="course_group_id" id="course_group_id" class="md-form-control" required="required">
                              
                                </select>
                                <label>Course Group *</label>
                                <span class="md-line"></span>
                            </div>
                        </div>
                        <div class="col-md-12 course">
                            <div class="md-input-wrapper">
                                <select name="course_id" id="course_id" class="md-form-control" required="required">
                                    <option value="0"></option>
                                    @foreach($courses as $course)
                                        <option value="{{ $course->id }}" @if($special_info->course_id ==  $course->id){{ "selected" }}@endif >{{ $course->name }}</option>
                                    @endforeach
                                </select>
                                <label>Course *</label>
                                <span class="md-line"></span>
                            </div>
                        </div>
                        
                    </div>
                    <div class="card-footer">
                        <span class="btn btn-primary md-form-control waves-effect pull-right update_service_special" data-special_id="{{ $special_info->id }}" style="color:#fff;" ">Update Info</span>
                    </div>
                </div>
            @endif
            <div class="card">
				<div class="card-header">
                    <a href="{{ url('crm/lead-details') }}/{{ $lead->slug }}" style="cursor: pointer;">
					<h5 class="card-header-text" style="color: #1b8bf9;">
						{{ $lead->title }} {{ $lead->first_name }} {{ $lead->last_name }}
					</h5>
                    </a>
					<label class="label label-md label-info f-right m-0">
						<a href="{{ url('crm/lead-edit') }}/{{ $lead->id }}" style="color:#fff;font-size:16px;padding: 5px">
                            <i class="ion-edit"></i>  Edit
                        </a>
                        {{-- @if($lead->priority==0)
                            Low
                        @elseif($lead->priority==1) 
                            Medium 
                        @else 
                            High
                        @endif --}}
					</label>
				</div>
				<div class="card-block">
					<div class="new-task">
						<div class="to-do-list">
							<div class="rkmd-checkbox checkbox-rotate">
								<span class="font-blue">Date Of Birth :</span>
								<label>{{ date('d/m/Y',strtotime($lead->dob)) }}</label>
							</div>
						</div>
						<div class="to-do-list">
							<div class="rkmd-checkbox checkbox-rotate">
								<span class="font-blue">Email :</span>
								<label style="text-transform: none">{{ $lead->email }}</label>
							</div>
						</div>
						<div class="to-do-list">
							<div class="rkmd-checkbox checkbox-rotate">
								<span class="font-blue">Phone :</span>
								<label>{{ $lead->phone }}</label>
							</div>
						</div>
						<div class="to-do-list">
							<div class="rkmd-checkbox checkbox-rotate">
								<span class="font-blue">Address :</span>
								<label>{{ $lead->address }}</label>
							</div>
                            <div class="f-right" id="sl" style="display: none">
                                <label class="label label-md label-info pull-right m-0" style="margin-left: 40%;">
                                    <a href="#" id="show_less_btn" style="color:#fff;font-size:16px;padding: 5px;"> Show Less
                                    </a>
                                </label>
                            </div>

                            <div class="f-right" id="vm" style="margin-right: 5px">
                                <label class="label label-md label-info pull-right m-0" style="margin-left: 40%;">
                                    <a href="#" id="view_more_btn" style="color:#fff;font-size:16px;padding: 5px"> View More
                                    </a>
                                </label>
                            </div>
						</div>
                        <div id="view_more" style="display: none">
    						<div class="to-do-list">
    							<div class="rkmd-checkbox checkbox-rotate">
    								<span class="font-blue">Country :</span>
    								<label>
    									@foreach($countries as $country)
    										@if($country->id == $lead->country)
    											{{ $country->country_name }}
    										@endif
    									@endforeach
    								</label>
    							</div>
    						</div>
    						@if($lead->city !='')
    							<div class="to-do-list">
    								<div class="rkmd-checkbox checkbox-rotate">
    									<span class="font-blue">City :</span>
    									<label>{{ $lead->city }}</label>
    								</div>
    							</div>
    						@endif
    						@if($lead->zip !='')
    							<div class="to-do-list">
    								<div class="rkmd-checkbox checkbox-rotate">
    									<span class="font-blue">Zip Code :</span>
    									<label>{{ $lead->zip }}</label>
    								</div>
    							</div>
    						@endif
    						<div class="to-do-list">
    							<div class="rkmd-checkbox checkbox-rotate">
    								<span class="font-blue">Highest Education Label :</span>
    								<label>{{ $lead->highest_edu }}</label>
    							</div>
    						</div>
    						@if($lead->job_exp !=0)
    							<div class="to-do-list">
    								<div class="rkmd-checkbox checkbox-rotate">
    									<span class="font-blue">Job Experience :</span>
    									<label>{{ number_format($lead->job_exp,1) }} Years</label>
    								</div>
    							</div>
    						@endif
    						<div class="to-do-list">
    							<div class="rkmd-checkbox checkbox-rotate">
    								<span class="font-blue">Occupation :</span>
    								<label>
    									@foreach($occupations as $occupation)
    										@if($occupation->id == $lead->occupation)
    											{{ $occupation->name }}
    										@endif
    									@endforeach
    								</label>
    							</div>
    						</div>
    						<div class="to-do-list">
    							<div class="rkmd-checkbox checkbox-rotate">
    								<span class="font-blue">English Proficency Lavel :</span>
    								<label>
    									@if($lead->prof_level == 0)
    										Competent English
    									@elseif($lead->prof_level == 10)
    										Proficent English
    									@else
    										Superior English
    									@endif
    								</label>
    							</div>
    						</div>
    						@if($lead->ielts !=0)
    							<div class="to-do-list">
    								<div class="rkmd-checkbox checkbox-rotate">
    									<span class="font-blue">IELTS :</span>
    									<label>{{ number_format($lead->ielts,1) }}</label>
    								</div>
    							</div>
    						@endif
    						@if($lead->gre !=0)
    							<div class="to-do-list">
    								<div class="rkmd-checkbox checkbox-rotate">
    									<span class="font-blue">GRE :</span>
    									<label>{{ number_format($lead->gre,1) }}</label>
    								</div>
    							</div>
    						@endif
    						@if($lead->gmat !=0)
    							<div class="to-do-list">
    								<div class="rkmd-checkbox checkbox-rotate">
    									<span class="font-blue">GMAT :</span>
    									<label>{{ number_format($lead->gmat,1) }}</label>
    								</div>
    							</div>
    						@endif
    						@if($lead->toffel !=0)
    							<div class="to-do-list">
    								<div class="rkmd-checkbox checkbox-rotate">
    									<span class="font-blue">TOFFEL :</span>
    									<label>{{ number_format($lead->toffel,1) }}</label>
    								</div>
    							</div>
    						@endif
    						@if($lead->score !=0)
    							<div class="to-do-list">
    								<div class="rkmd-checkbox checkbox-rotate">
    									<span class="font-blue">Score :</span>
    									<label>{{ number_format($lead->score,1) }}</label>
    								</div>
    							</div>
    						@endif
                        </div>
					</div>
				</div>
			</div>
			<div class="row m-b-10">
				<div class="col-md-12">
					<ul class="nav nav-tabs md-tabs" role="tablist">
						<li class="nav-item">
							<a class="nav-link active task_btn" data-toggle="tab" id="task_add_form" href="#home3" role="tab">
                                <i class="fa fa-tasks"></i> 
                                New Task
                            </a>
							<div class="slide"></div>
						</li>
						<li class="nav-item app_btn">
							<a class="nav-link" data-toggle="tab" href="#profile3" role="tab">
                                <i class="zmdi zmdi-account-calendar"></i> 
                                Appointment
                            </a>
							<div class="slide"></div>
						</li>
						<li class="nav-item phn_btn">
							<a class="nav-link" data-toggle="tab" href="#messages3" role="tab">
                                <i class="zmdi zmdi-account-box-phone"></i> 
                                Phone
                            </a>
							<div class="slide"></div>
						</li>
						<li class="nav-item">
							<a class="nav-link" data-toggle="tab" href="#settings3" role="tab">
                                <i class="zmdi zmdi-email"></i> 
                                Email
                            </a>
							<div class="slide"></div>
						</li>
					</ul>
					<!-- Tab panes -->
					<div class="card">
						<div class="tab-content">
							<div class="tab-pane active" id="home3" role="tabpanel">
                                <div class="card" style="padding: 10px">
                                    <div id="task_add">
                                        
                                    </div>
                                    
                                </div> 
							</div>
							<div class="tab-pane" id="profile3" role="tabpanel">
								<div class="card" style="padding: 10px">
                                    <div id="app_add">
                                        
                                    </div>

                                </div> 
							</div>
							<div class="tab-pane" id="messages3" role="tabpanel">
								<div class="card" style="padding: 10px">
                                    <div id="phone_add">
                                        
                                    </div>
                                </div>
							</div>
							<div class="tab-pane" id="settings3" role="tabpanel">
								{{-- <div class="card" style="padding: 10px">
                                    {!! Form::open(
                                        [
                                            'method' => 'POST',
                                            'url' => ['crm/lead-email/'. $lead->id],
                                            'enctype'=>'multipart/form-data',
                                            'id'=>'form_lead_4',
                                        ]) 
                                    !!}
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="md-input-wrapper">
                                                <input type="email" name="email" id="email" class="md-form-control" required="required">
                                                <label>Email</label>
                                                <span class="md-line"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="md-input-wrapper">
                                                <input type="text" name="subject" id="subject" class="md-form-control" required="required">
                                                <label>Subject</label>
                                                <span class="md-line"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="md-input-wrapper">
                                                <textarea name="message"  style="margin-top: 1%" class="md-form-control" id="editor4" required="required" required="required"></textarea>
                                                <label>Message</label>
                                                <span class="md-line"></span>
                                            </div>
                                        </div>
                                        
                                        <input type="hidden" name="type" value="3">
                                        <div class="col-md-12">
                                            <div class="md-input-wrapper">
                                                <input type="submit" class="btn btn-success pull-right md-form-control" value="send" >
                                            </div>
                                        </div>
                                      </div>
                                    {!! Form::close() !!}
                                </div> --}}
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="card">
				<div class="card-header">
					<h5 class="card-header-text text-center" style="color: #1b8bf9;">Tasks</h5>
				</div>
			</div>
			
			<div id="ajaxContent">
				
			</div>
			
        </div>
    </div>
    <!-- Row end -->
    <!-- Task Details end -->
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                
                <div class="card-block button-list notifications" style="display: none">
                   

                   

                   <a href="#!" class="btn btn-success s6 waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>

                   <a href="#!" class="btn btn-success s12 waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>

                   <a href="#!" class="btn btn-warning waves-effect" data-type="warning">Warning</a>

                   <a href="#!" class="btn btn-danger waves-effect d6" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>

                   <a href="#!" class="btn btn-danger waves-effect d12" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>

                   <a href="#!" class="btn btn-success s99 waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>
                   <a href="#!" class="btn btn-success sk waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>
                   <a href="#!" class="btn btn-danger waves-effect dk" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>
                   <a href="#!" class="btn btn-success sk1 waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>
                   <a href="#!" class="btn btn-danger waves-effect dk1" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>

                </div>
            </div>
        </div>
    </div>
    
</div>

<!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Send an email</h4>
      </div>
      <div class="modal-body">
        <form action="{{ url('crm/document_mail_send') }}" method="POST" name="maildoc">
            {{ csrf_field() }}

            <div class="form-group">
                <label for="mailto">Email to</label>
                <input type="email" name="email" id="" class="form-control" value="{{ $lead->email }}">
            </div>

            <input type="hidden" name="document_file" id="document_file" value="">
            <input type="hidden" name="lead_id" id="leadID" value="{{ $lead->id }}">
            <input type="hidden" name="name_slug" id="slug" value="{{ $lead->slug }}">
            <input type="hidden" name="service_id" id="service_id" value="{{ $serv_id }}">
            <input type="hidden" name="file_id" id="file_id" value="">

            <div class="form-group">
                <textarea name="message" id="" rows="4" class="form-control">Hi {{ $lead->first_name }},&#13;&#10;Please check your email for download the document.
                </textarea>
            </div>


        <input type="submit" class="btn btn-primary" value="Send Email">
       
      </div>
      
     
       </form>
    </div>
  </div>
</div>

{{-- Email Modal End --}}

@push('styles')
<style type="text/css" media="screen">
    .table td, .table th {
        padding: 0.55rem;
    }
    .card-block{
    	background: #fff;
    }	
    .cke_editor_description{
        margin-top: 2% !important
    }
    .cke_editor_description1{
        margin-top: 2% !important
    }
    .cke_editor_description2{
        margin-top: 2% !important
    }
    .cke_editor_description3{
        margin-top: 2% !important
    }
    .cke_editor_description4{
        margin-top: 2% !important
    }
    .font-blue{
  	     color: #1b8bf9;
    }
    .test_scroller::-webkit-scrollbar {
        width: 5px;
    }
    .test_scroller::-webkit-scrollbar-thumb {
        background: #ab00ff;
        background: -moz-linear-gradient(top, #ab00ff 0%, #89fbff 100%);
        background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,#89fbff), color-stop(100%,#ab00ff));
        background: -webkit-linear-gradient(top, #89fbff 0%,#ab00ff 100%);
        background: -o-linear-gradient(top, #89fbff 0%,#ab00ff 100%);
        background: -ms-linear-gradient(top, #89fbff 0%,#ab00ff 100%);
        background: linear-gradient(to bottom, #89fbff 0%,#ab00ff 100%);
        filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#ab00ff', endColorstr='#89fbff',GradientType=0 );
    }
    .card{
        margin-bottom: 10px !important;
    }
    .to-do-list{
        padding-bottom: 10px !important;
        margin-bottom: 10px !important;
    }


    h4.header-label {
        margin: 0;
        padding: 0;
        font-size: 16px;
        font-weight: normal;
        border-bottom: 1px solid #f3f3f3;
        padding-bottom: 4px;
        margin-bottom: 3px;
    }

    a.file-title {
        font-size: 14px;
        line-height: 22px;
        margin-bottom: 10px;
        display: inline-block;
    }

    .input-group.custome-labelbtn label.btn.btn-default {
        margin-bottom: 0px;
    }

    .yellow{ background-color: yellow; }
    .orange{ background-color: orange; }
    .green{ background-color: green; }
</style>
@endpush

@push('js')

<!-- counter js -->
<script src="{{ asset('/admin/assets/js/jquery.countdown.js') }}"></script>
<!-- custom task detail js -->
<script type="text/javascript" src="{{ asset('/admin/assets/js/task-detail.js') }}"></script>
<script type="text/javascript">
    /*CKEDITOR.replace( 'description', {
        height: '70px',
    });*/ 
    $('textarea.my-editor3').ckeditor({
        filebrowserImageBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Images',
        filebrowserImageUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Images&_token={{csrf_token()}}',
        filebrowserBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Files',
        filebrowserUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Files&_token={{csrf_token()}}'
    });
	</script>
<!-- Highliter js -->
<script type="text/javascript" src="{{ asset('/admin/assets/js/shCore.js') }}"></script>
<script type="text/javascript" src="{{ asset('/admin/assets/js/shBrushJScript.js') }}"></script>
<script type="text/javascript" src="{{ asset('/admin/assets/js/shBrushXml.js') }}"></script>

 
 <script type="text/javascript">
      SyntaxHighlighter.all();
    var lead_id  =  "{{ $lead->id }}";
    $('document').ready(function(){


        $('#upload').on('click', function() {
            var file_data = $('#testrk').prop('files')[0];    
            var form_data = new FormData();                  
            form_data.append('file', file_data);
            alert(form_data);                             
            $.ajax({
                url: "{{ url('crm/upload_docleadfile') }}/{{ $lead->id }}/{{ $serv_id }}",
    
                dataType: 'text',  // what to expect back from the PHP script, if anything
                cache: false,
                contentType: false,
                processData: false,
                data: form_data,                         
                type: 'post',
                success: function(php_script_response){
                    alert(php_script_response); // display response from the PHP script, if any
                }
             });
        });




        var advance1;
        var falseMsg;
        var trueMsg;
        var title;
        var msg;
      	load_tasks();
        load_activity();
       //load_statuses();
        load_notes();
        task_add();
        lead_remarks();
        lead_info();
        load_user_other_docs();
        load_user_lead_docs();
        load_lead_services();
        Dropzone.autoDiscover = false;
        $("#myDropZone").dropzone({ 
            url: "{{ url('crm/upload_doc') }}/{{ $lead->id }}",
            method:"POST",
            success:function(file, responseText){
                if(responseText.success){
                    load_user_other_docs();
                    alert(responseText.success);
                }
            } 
        });


        $("#myDropZoneLead").dropzone({ 
            url: "{{ url('crm/upload_docleadfile') }}/{{ $lead->id }}/{{ $serv_id }}",
            method:"POST",
            success:function(file, responseText){
                if(responseText.success){
                    load_user_lead_docs();
                    alert(responseText.success);
                }
            } 

         });
        $('.sub34').on('click',function(e){
            e.preventDefault();
            var lead_id = "{{ $lead->id }}";
            var remarks    = $('#remarks').val();
            var CSRF_TOKEN = "{{csrf_token()}}";
            $.ajax({
                url:"{{url('crm/remarks_add')}}/"+lead_id,
                type:"POST",
                dataType:'json',
                data:{"_token": "{{ csrf_token() }}","remarks":remarks},
                success: function(data) {
                    if(data.success){
                        title = "Success ! ";
                        msg   = data.success;
                        $('#remarks').val('');
                        $('#rmrk').html(remarks);
                        lead_remarks();
                        lead_info();
                        load_activity();
                        //$('.sk1').click();
                        $('.sub34').html('<i class="ion-checkmark-round"></i> Saved');

                    } else if(data.error) {
                        title = "Error !";
                        msg   = data.error;
                        //$('.dk1').click();
                    }
                },
                error: function(e) {
                    var obj = $.parseJSON(e.responseText);
                    var err_msg='';
                    $.each(obj,function (i,error){
                        err_msg+= error +"<br>";
                    });
                    title = "Error ! <br> ";
                    msg   = err_msg;
                    $('.dk1').click();
                }
            });
        });
        $('#view_more_btn').on('click',function(e){
            e.preventDefault();
            $('#view_more').show();
            $('#sl').show();
            $('#vm').hide();
        });
        $('#show_less_btn').on('click',function(e){
            e.preventDefault();
            $('#view_more').hide();
            $('#vm').show();
            $('#sl').hide();
        });
        $('.datetimepicker1').datetimepicker({
            defaultDate: new Date(),
            icons: {
                time: "icofont icofont-clock-time",
                date: "icofont icofont-ui-calendar",
                up: "icofont icofont-rounded-up",
                down: "icofont icofont-rounded-down",
                next: "icofont icofont-rounded-right",
                previous: "icofont icofont-rounded-left"
            }
        });
        $('.delete_todolist').click(function(e){
            e.preventDefault();
            var doc_id =    $(this).data('doc_id');
            $('body').find('.doc_'+doc_id).show();
            $('body').on('change','.up_doc_'+doc_id , function(){ 
                uploadFile(doc_id);
            });
        });
        $('#country_id').on('change',function(){
            $('.uni').hide();
            $('.course_group').hide();
            $('.course').hide();
            $('#university_id').html('');
            var country_id = $(this).val();
            var url ="{{ url('crm/get_country_uni') }}/"+country_id;
            $.get(url, function(data) {
                $('#university_id').append(data);
                if(data != ''){
                    $('.uni').show();
                }
            });
            
        });

        $('#university_id').on('change',function(){
            $('#course_group_id').html('');
            var university_id = $(this).val();
            var url ="{{ url('crm/get_uni_course_group') }}/"+university_id;
            $.get(url, function(data) {
                $('#course_group_id').append(data);
            });
            $('.course_group').show();
        });

        $('#course_group_id').on('change',function(){
            $('#course_id').html('');
            var university_id   = $('#university_id').val();
            if(university_id !=''){
                var course_group_id = $(this).val();
                var url ="{{ url('crm/get_uni_courses') }}/"+university_id+'/'+course_group_id;
                $.get(url, function(data) {
                    $('#course_id').append(data);
                });
                $('.course').show();
            } else {
                alert('Please Select A University');
            }
            
        });
        $('.update_service_special').on('click',function(e){
            e.preventDefault();
            var lead_id              = "{{ $lead->id }}";
            var special_id              = $(this).data('special_id');
            var course_id       = $('#course_id').val();
            var university_id   = $('#university_id').val();

            var CSRF_TOKEN = "{{csrf_token()}}";
            if(country_id != 0 && course_id != 0 && university_id != 0){
                $.ajax({
                    url:"{{ url('crm/lead_special_service_update') }}/"+special_id+'/'+university_id+'/'+course_id,
                    type:"GET",
                    /*data:{"_token": "{{ csrf_token() }}","country_id":country_id,"course_id":course_id,'university_id':university_id,'date':date},
                    processData:false,*/
                    success: function(data) {
                        $('.update_service_special').html('<i class="ion-checkmark-round"></i> Updated');
                        title = "Success ! ";
                        msg   = data.success;
                        $('.sk').click();
                    },
                    error: function(e) {
                        var obj = $.parseJSON(e.responseText);
                        var err_msg='';
                        $.each(obj,function (i,error){
                            err_msg+= error +"<br>";
                        });
                        title = "Error ! <br> ";
                        msg   = err_msg;
                        $('.dk').click();
                    }
                });
            } else {
                alert("Error ! Country or University or Course or Start Date missing ! Please Try Again !");
            }
        });
        
        $('body').on('click','.cv_btn',function(e){
            e.preventDefault();
            $('.cv').show();
        });
        $('body').on('click','.app_btn',function(){
            appointment_add();
        });
        $('body').on('click','.task_btn',function(){
            task_add();
        });
        $('body').on('click','.phn_btn',function(){
            phone_add();
        });
        
        function load_user_other_docs(){
            var url = "{{ url('crm/other_docs') }}/{{ $lead->id }}";
            $('#other_docs').load(url);
        }
        function load_user_lead_docs(){
            var url = "{{ url('crm/lead_docs') }}/{{ $lead->id }}/{{ $serv_id }}";
            $('#other_docs_lead').load(url);
        }
        
        $('.sub33').on('click',function(e){
            e.preventDefault();
            var lead_id = "{{ $lead->id }}";
            var service = "{{ $serv_id }}";
            var note    = $('#note').val();
            var CSRF_TOKEN = "{{csrf_token()}}";
            $.ajax({
                url:"{{url('crm/note-add')}}/"+lead_id,
                type:"POST",
                dataType:'json',
                data:{"_token": "{{ csrf_token() }}","note":note,'name':name,'service':service},
                success: function(data) {
                    if(data.success){
                        title = "Success ! ";
                        msg   = data.success;
                        load_notes();
                        $('#note').val('');
                        $('.s12').click();
                        
                    } else if(data.error) {
                        title = "Error !";
                        msg   = data.error;
                        $('.d12').click();
                    }
                },
                error: function(e) {
                    var obj = $.parseJSON(e.responseText);
                    var err_msg='';
                    $.each(obj,function (i,error){
                        err_msg+= error +"<br>";
                    });
                    title = "Error ! <br> ";
                    msg   = err_msg;
                    $('.d12').click();
                }
            });
        });
        
        
    });
    function load_tasks(){
        var url = "{{ url('crm/get_sevice_tasks') }}/{{ $lead->id }}/{{ $serv_id }}";
        $('#ajaxContent').load(url);
    }
    function load_activity(){
        var url = "{{ url('crm/get_service_activity') }}/{{ $lead->id }}/{{ $serv_id }}";
        $('#acc_list').load(url);
    }
    // function load_statuses(){
    //     var url = "{{ url('crm/get_service_statuses') }}/{{ $lead->id }}/{{ $serv_id }}";
    //     $('#brad').load(url);
    // }

     function load_lead_services(){
        var url = "{{ url('crm/lead_service_details') }}/{{ $lead->id }}";
        $('#brad').load(url);
    }

    function load_notes(){
        var url = "{{ url('crm/get_service_notes') }}/{{ $lead->id }}/{{ $serv_id }}";
        $('#notes').load(url);
    }
    function uploadFile(doc_id){
        var CSRF_TOKEN = "{{csrf_token()}}";
        var form=$('#form_'+doc_id);
        var formdata = false;
        if (window.FormData){
            formdata = new FormData(form[0]);
        }
        $.ajax({
            url: form.attr('action'), // form action url
            type: 'POST', // form submit method get/post
            dataType: 'html', // request type html/json/xml
            data: formdata ? formdata : form.serialize(),'_token': CSRF_TOKEN, // serialize form data 
            cache       : false,
            contentType : false,
            processData : false,
            beforeSend: function() {
                
            },
            success: function(data) {
                console.log(data);
                if(data == 'success'){
                    $('body').find('#checkbox_'+doc_id).prop("checked", true);
                    $('body').find('.doc_'+doc_id).hide();
                }
            },
            error: function(e) {
                /*form.fadeIn('fast');
                var obj = $.parseJSON(e.responseText);
                var err_msg='';
                $.each(obj,function (i,error){
                    err_msg+=error+"<br>";
                });
                $.notify({
                    title: '',
                    message: '<b>'+err_msg+'</b>'
                },{
                        type: 'danger'
                });*/
            }
        });
    }
    function task_add(){
        var url = "{{ url('crm/task_add_form') }}/{{ $serv_id }}";
        $('#task_add').load(url);
    }
    function appointment_add(){
        var url = "{{ url('crm/app_add_form') }}/{{ $serv_id }}";
        $('#app_add').load(url);
    }
    function phone_add(){
        var url = "{{ url('crm/phone_add_form') }}/{{ $serv_id }}";
        $('#phone_add').load(url);
    }
    $('.datetimepickeraa').datetimepicker({

        icons: {
            time: "icofont icofont-clock-time",
            date: "icofont icofont-ui-calendar",
            up: "icofont icofont-rounded-up",
            down: "icofont icofont-rounded-down",
            next: "icofont icofont-rounded-right",
            previous: "icofont icofont-rounded-left"
        }
    });
    $('.notifications > .sk').on('click',function(e){
        e.preventDefault();
        var nFrom = $(this).attr('data-from');
        var nAlign = $(this).attr('data-align');
        var nIcons = $(this).attr('data-icon');
        var nType = $(this).attr('data-type');
        var nAnimIn = $(this).attr('data-animation-in');
        var nAnimOut = $(this).attr('data-animation-out');
        notify(nFrom, nAlign, nIcons, nType, nAnimIn, nAnimOut,title,msg);
    });
    $('.notifications > .sk1').on('click',function(e){
        e.preventDefault();
        var nFrom = $(this).attr('data-from');
        var nAlign = $(this).attr('data-align');
        var nIcons = $(this).attr('data-icon');
        var nType = $(this).attr('data-type');
        var nAnimIn = $(this).attr('data-animation-in');
        var nAnimOut = $(this).attr('data-animation-out');
        notify(nFrom, nAlign, nIcons, nType, nAnimIn, nAnimOut,title,msg);
    });
    function lead_remarks(){
        var url = "{{ url('crm/get_remarks') }}/{{ $lead->id }}";
        $('#remarks_load').load(url);
    }
    function lead_info(){
        var url = "{{ url('crm/load_info') }}/{{ $lead->id }}";
        $('#info').load(url);
    }
    function toJSDate (dateTime) {

        var dateTime = dateTime.split(" ");
        var date = dateTime[0].split("-");
        var time = dateTime[1].split(":");
        return date;
        //return new Date(date[0], date[1], date[2], time[0], time[1], time[2], 0);

    }


    function sendEmailmodel(file_id,text) {
       if ( text == '') {
           alert('Have no new document');
           return false;
       } else {
            document.getElementById('document_file').value  = text;
            document.getElementById('file_id').value  = file_id;
            $('#myModal').modal('show'); 
       }
    }

   </script>
 <script src="{{ asset('/admin/assets/js/custom_notification.js') }}"></script>

@endpush


@endsection
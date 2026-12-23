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


<div class="tab-list">
	<!-- Row Starts -->
    <div class="row">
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
    </div>
    <!-- Row end -->
    <!-- Task Details start -->
    <!-- Row start -->
    <div class="row">
        <div class="col-xl-4 col-lg-5 col-md-6 push-lg-7 push-xl-8 push-md-6 task-detail-right">
            
            <div class="card">
                <div class="card-header">
                    <h5 class="card-header-text"><i class="icofont icofont-ui-note"></i> Essential Info</h5>
                </div>
                <div class="card-block">
                    <table class="table table-borderless table-xs">
                        <tbody>
                            <tr>
                                <td>
                                    <i class="zmdi zmdi-collection-plus"></i> 
                                    Added by:
                                </td>
                                <td class="text-right">
                                    {{ $created_by->name }}
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <i class="zmdi zmdi-inbox"></i> 
                                    Source:
                                </td>
                                <td class="text-right">
                                    <span class="f-right" style="color: #1b8bf9;">
                                        @foreach($lead_sources as $lead_source)
                                            @if($lead->source_id == $lead_source->id)
                                                {{ $lead_source->name }}
                                            @endif
                                        @endforeach
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><i class="zmdi zmdi-group-work"></i> Service Required:</td>
                                <td class="text-right">
                                    <span class="f-right">
                                        @foreach($services as $service)

                                            <label class="label label-md label-info f-right m-0">
                                                {{ $service->name }}
                                            </label>
                                        @endforeach
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><i class="icofont icofont-washing-machine"></i> Status:</td>
                                <td class="text-right">
                                    <span class="f-right" style="color: #1b8bf9;">
                                        @foreach($lead_statuses as $lead_status)
                                            @if($lead->status_id == $lead_status->id)
                                                {{ $lead_status->name }}
                                            @endif
                                        @endforeach
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><i class="icofont icofont-spinner-alt-5"></i> Priority:</td>
                                <td class="text-right">
                                    <label class="label label-md @if($lead->priority==0) label-info @elseif($lead->priority==1) label-success @else label-danger @endif f-right m-0">
                                        @if($lead->priority==0)
                                            Low
                                        @elseif($lead->priority==1) 
                                            Medium 
                                        @else 
                                            High
                                        @endif
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <i class="zmdi zmdi-link"></i> 
                                    Reference:
                                </td>
                                <td class="text-right">
                                    <span class="f-right">
                                        {{ $lead->reference }}
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <i class="icofont icofont-id-card"></i> 
                                    Created:
                                </td>
                                <td class="text-right">
                                    {{ date('F j,Y',strtotime($lead->created_at)) }}
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <i class="icofont icofont-meeting-add"></i> 
                                    Updated:
                                </td>
                                <td class="text-right">
                                    {{ date('F j,Y',strtotime($lead->updated_at)) }}
                                </td>
                            </tr>
                            
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
				<div class="card-header">
					<h5 class="card-header-text">
						<i class="icofont icofont-file-alt"></i> Required Documents 
					</h5>
				</div>
				<div class="card-block">
					<div class="new-task">
						<div class="to-do-list">
							<div class="rkmd-checkbox checkbox-rotate">
                                <label class="input-checkbox checkbox-primary check-task ">
                                    <input type="checkbox" id="checkbox2" @if(file_exists(public_path('/').'cv/'.$lead->cv_name)) checked @endif disabled="disabled">
                                    <span class="checkbox"></span>
                                </label>
								<label>Resume</label>
							</div>
                            @if(!file_exists(public_path('/').'cv/'.$lead->cv_name))
    							<div class="f-right">
    								<a href="" class="delete_todolist cv_btn">
                                        <i class="zmdi zmdi-upload"></i>
                                    </a>
    							</div>
                            @endif
                            <div class="cv" style="display: none">
                                <input type="file" name="cv">
                            </div>
						</div>
                        @foreach($documents as $document)
                       
    						<div class="to-do-list">
    							<div class="rkmd-checkbox checkbox-rotate">
    								<label class="input-checkbox checkbox-primary check-task ">
                                        
        								    <input type="checkbox" id="checkbox_{{ $document->id }}" 
                                                @foreach($lead->leaddocument as $docs)
                                                    @if($docs->document_id == $document->id)
                                                        @if(file_exists(public_path('/').'documents/'.$docs->name)) 
                                                            checked 
                                                        @endif 
                                                    @endif
                                                @endforeach 
                                                disabled="disabled">
        								    <span class="checkbox"></span>
    								</label>
    								<label>
    					 @foreach($lead->leaddocument as $docs)
                                                    @if($docs->document_id == $document->id)
                                        @if(file_exists(public_path('/').'documents/'.$docs->name))
                                            <a href="{{ asset('/documents') }}/{{ $docs->name }}" target="_blank">
                                        @endif 
                                            {{ $document->name }}
                                        @if(file_exists(public_path('/').'documents/'.$docs->name)) 
                                            </a>
                                        @endif
                                         @endif
                                                @endforeach 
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
					</div>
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
            {{-- <div class="card">
                <div class="card-header">
                    <h5 class="card-header-text"><i class="icofont icofont-wheel"></i>Task settings</h5>
                </div>
                <div class="card-block">
                    <div class="form-group">
                        <div class="row">
                            <label class="f-left m-l-15">Publish after save</label>
                            <label class="f-right">
                                <input type="checkbox" class="ios-switch success" checked="">
                                <div>
                                    <div></div>
                                </div>
                            </label>
                        </div>
                        <div class="row">
                            <label class="f-left m-l-15">Allow comments</label>
                            <label class="f-right">
                                <input type="checkbox" class="ios-switch success" checked="">
                                <div>
                                    <div></div>
                                </div>
                            </label>
                        </div>
                        <div class="row">
                            <label class="f-left m-l-15">Allow users to edit the task</label>
                            <label class="f-right">
                                <input type="checkbox" class="ios-switch success">
                                <div>
                                    <div></div>
                                </div>
                            </label>
                        </div>
                        <div class="row">
                            <label class="f-left m-l-15">Use task timer</label>
                            <label class="f-right">
                                <input type="checkbox" class="ios-switch success" checked="">
                                <div>
                                    <div></div>
                                </div>
                            </label>
                        </div>
                        <div class="row">
                            <label class="f-left m-l-15">Auto saving</label>
                            <label class="f-right">
                                <input type="checkbox" class="ios-switch success">
                                <div>
                                    <div></div>
                                </div>
                            </label>
                        </div>
                        <div class="row">
                            <label class="f-left m-l-15">Auto saving</label>
                            <label class="f-right">
                                <input type="checkbox" class="ios-switch success" checked="">
                                <div>
                                    <div></div>
                                </div>
                            </label>
                        </div>
                        <div class="row">
                            <label class="f-left m-l-15">Allow attachments</label>
                            <label class="f-right">
                                <input type="checkbox" class="ios-switch success" checked="">
                                <div>
                                    <div></div>
                                </div>
                            </label>
                        </div>
                        <div class="row text-center">
                            <button type="button" class="btn btn-inverse-default waves-effect p-l-40 p-r-40  m-r-30">Reset
                            </button>
                            <button type="button" class="btn btn-primary waves-effect waves-light p-l-40 p-r-40">Save</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h5 class="card-header-text"><i class="icofont icofont-certificate-alt-2"></i> Revisions</h5>
                </div>
                <div class="card-block">
                    <div class="form-group">
                        <div class="row">
                            <ul class="media-list">
                                <li class="media d-flex m-b-15">
                                    <span class="p-l-15 p-r-20 d-inline-block v-middle"><a href="#" class="btn border-primary txt-primary btn-icon btn-sm b-2-primary"><i class="icon-ghost f-18 v-middle"></i></a></span>
                                    <span class="d-inline-block">
                                Drop the IE <a href="#">specific hacks</a> for temporal inputs
                                <div class="media-annotation">4 minutes ago</div>
                            </span>
                                </li>
                                <li class="media d-flex m-b-15">
                                    <span class="p-l-15 p-r-20 d-inline-block v-middle"><a href="#" class="btn border-primary txt-primary btn-icon btn-sm b-2-primary"><i class="icon-vector f-18 v-middle"></i></a></span>
                                    <span class="d-inline-block">
                                Add full font overrides for popovers and tooltips
                                <div class="media-annotation">36 minutes ago</div>
                            </span>
                                </li>
                                <li class="media d-flex m-b-15">
                                    <span class="p-l-15 p-r-20 d-inline-block v-middle"><a href="#" class="btn border-primary txt-primary btn-icon btn-sm b-2-primary"><i class="icon-share-alt f-18 v-middle"></i></a></span>
                                    <span class="d-inline-block">
                                created a new Design branch
                                <div class="media-annotation">36 minutes ago</div>
                            </span>
                                </li>
                                <li class="media d-flex m-b-15">
                                    <span class="p-l-15 p-r-20 d-inline-block v-middle"><a href="#" class="btn border-primary txt-primary btn-icon btn-sm b-2-primary"><i class="icon-equalizer f-18 v-middle"></i></a></span>
                                    <span class="d-inline-block">
                                merged Master and Dev branches
                                <div class="media-annotation">48 minutes ago</div>
                            </span>
                                </li>
                                <li class="media d-flex">
                                    <span class="p-l-15 p-r-20 d-inline-block v-middle"><a href="#" class="btn border-primary txt-primary btn-icon btn-sm b-2-primary"><i class="icon-graph f-18 v-middle"></i></a></span>
                                    <span class="d-inline-block">
                               Have Carousel ignore keyboard events
                                <div class="media-annotation">Dec 12, 05:46</div>
                            </span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h5 class="card-header-text"><i class="icofont icofont-attachment"></i> Attached files</h5>
                </div>
                <div class="card-block">
                    <ul class="media-list">
                        <li class="media d-flex m-b-10">
                            <div class="m-r-20 v-middle">
                                <i class="icofont icofont-file-word f-28 text-muted"></i>
                            </div>
                            <div class="media-body">
                                <a href="#" class="m-b-5 d-block">Overdrew_scowled.doc</a>
                                <div class="text-muted">
                                    <span>Size: 1.2Mb</span>
                                    <span>
                              Added by <a href="">Winnie</a>
                         </span>
                                </div>
                            </div>
                            <div class="f-right v-middle text-muted">
                                <i class="icofont icofont-download-alt f-18"></i>
                            </div>
                        </li>
                        <li class="media d-flex m-b-10">
                            <div class="m-r-20 v-middle">
                                <i class="icofont icofont-file-powerpoint f-28 text-muted"></i>
                            </div>
                            <div class="media-body">
                                <a href="#" class="m-b-5 d-block">And_less_maternally.pdf</a>
                                <div class="text-muted">
                                    <span>Size: 0.11Mb</span>
                                    <span>
                              Added by <a href="">Eugene</a>
                         </span>
                                </div>
                            </div>
                            <div class="f-right v-middle text-muted">
                                <i class="icofont icofont-download-alt f-18"></i>
                            </div>
                        </li>
                        <li class="media d-flex m-b-10">
                            <div class="m-r-20 v-middle">
                                <i class="icofont icofont-file-pdf f-28 text-muted"></i>
                            </div>
                            <div class="media-body">
                                <a href="#" class="m-b-5 d-block">The_less_overslept.pdf</a>
                                <div class="text-muted">
                                    <span>Size:5.9Mb</span>
                                    <span>
                              Added by <a href="">Natalie</a>
                         </span>
                                </div>
                            </div>
                            <div class="f-right v-middle text-muted">
                                <i class="icofont icofont-download-alt f-18"></i>
                            </div>
                        </li>
                        <li class="media d-flex m-b-10">
                            <div class="m-r-20 v-middle">
                                <i class="icofont icofont-file-exe f-28 text-muted"></i>
                            </div>
                            <div class="media-body">
                                <a href="#" class="m-b-5 d-block">Well_equitably.mov</a>
                                <div class="text-muted">
                                    <span>Size:20.9Mb</span>
                                    <span>
                              Added by <a href="">Jenny</a>
                         </span>
                                </div>
                            </div>
                            <div class="f-right v-middle text-muted">
                                <i class="icofont icofont-download-alt f-18"></i>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h5 class="card-header-text"><i class="icofont icofont-users-alt-4"></i>  Assigned users</h5>
                </div>
                <div class="card-block user-box assign-user">
                    <div class="media">
                        <div class="media-left media-middle photo-table">
                            <a href="#">
                    			<img class="img-circle" src="{{ asset('/admin/assets/images/avatar-3.png') }}" alt="chat-user">
                 			</a>
                        </div>
                        <div class="media-body">
                            <h6>Sortino media</h6>
                            <p>Software Engineer</p>
                        </div>
                        <div>
                            <a href="#!" class="text-muted"> <i class="icon-options-vertical"></i></a>
                        </div>
                    </div>
                    <div class="media">
                        <div class="media-left media-middle photo-table">
                            <a href="#">
                    			<img class="img-circle" src="{{ asset('/admin/assets/images/avatar-2.png') }}" alt="chat-user">
                 			</a>
                        </div>
                        <div class="media-body">
                            <h6>Larry heading </h6>
                            <p>Web Designer</p>
                        </div>
                        <div>
                            <a href="#!" class="text-muted"> <i class="icon-options-vertical"></i></a>
                        </div>
                    </div>
                    <div class="media">
                        <div class="media-left media-middle photo-table">
                            <a href="#">
                    			<img class="img-circle" src="{{ asset('/admin/assets/images/avatar-1.png') }}" alt="chat-user">
                 			</a>
                        </div>
                        <div class="media-body">
                            <h6>Mark</h6>
                            <p>Chief Financial Officer (CFO)</p>
                        </div>
                        <div>
                            <a href="#!" class="text-muted"> <i class="icon-options-vertical"></i></a>
                        </div>
                    </div>
                    <div class="media p-0 d-flex">
                        <div class="media-left media-middle photo-table">
                            <a href="#">
                    			<img class="img-circle" src="{{ asset('/admin/assets/images/avatar-4.png') }}" alt="chat-user">
                 			</a>
                        </div>
                        <div class="media-body">
                            <h6>John Doe</h6>
                            <p>Senior Marketing Designer</p>
                        </div>
                        <div>
                            <a href="#!" class="text-muted"> <i class="icon-options-vertical"></i></a>
                        </div>
                    </div>
                </div>
            </div> --}}
        </div>
        <div class="col-xl-8 col-lg-7 col-md-6 pull-lg-5 pull-xl-4 pull-md-6">
            
            <div class="card">
				<div class="card-header">
					<h5 class="card-header-text" style="color: #1b8bf9;">
						{{ $lead->title }} {{ $lead->first_name }} {{ $lead->last_name }}
					</h5>
					<label class="label label-md label-info f-right m-0">
						@if($lead->priority==0)
							Low
						@elseif($lead->priority==1) 
							Medium 
						@else 
							High
						@endif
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
								<label>{{ $lead->email }}</label>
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
						</div>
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

			<div class="row m-b-30">
				<div class="col-md-12">
					<ul class="nav nav-tabs md-tabs" role="tablist">
						<li class="nav-item">
							<a class="nav-link active" data-toggle="tab" id="task_add_form" href="#home3" role="tab">
                                <i class="fa fa-tasks"></i> 
                                New Task
                            </a>
							<div class="slide"></div>
						</li>
						<li class="nav-item">
							<a class="nav-link" data-toggle="tab" href="#profile3" role="tab">
                                <i class="zmdi zmdi-account-calendar"></i> 
                                Appointment
                            </a>
							<div class="slide"></div>
						</li>
						<li class="nav-item">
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
                                    {!! Form::open(
                                        [
                                            'method' => 'POST',
                                            'url' => ['crm/task-add/'. $lead->id],
                                            'enctype'=>'multipart/form-data',
                                            'id'=>'form_lead_1',
                                        ]) 
                                    !!}
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="md-input-wrapper">
                                                <input type="text" name="name" id="name1" class="md-form-control" required="required">
                                                <label>Title</label>
                                                <span class="md-line"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="md-input-wrapper">
                                                <textarea name="description"  style="margin-top: 1%" class="md-form-control my-editor" required="required"></textarea>
                                                <label>Description</label>
                                                <span class="md-line"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="md-input-wrapper">
                                                <label>Due Date</label>
                                                <span class="md-line"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-12" style="margin-top: 3%">
                                            <div class="form-group">
                                                <div class="input-group date datetimepicker1">
                                                    <input type="text" name="date" id="date1" class="form-control">
                                                    <span class="input-group-addon bg-primary">
                                                                 <span class="icofont icofont-ui-calendar"></span>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <input type="hidden" name="type" id="type1" value="0">
                                        <div class="col-md-12">
                                            <div class="md-input-wrapper">
                                                <span class="btn btn-success pull-right md-form-control sub" >Save</span>
                                            </div>
                                        </div>
                                      </div>
                                    {!! Form::close() !!}
                                </div> 
							</div>
							<div class="tab-pane" id="profile3" role="tabpanel">
								<div class="card" style="padding: 10px">
                                    {!! Form::open(
                                        [
                                            'method' => 'POST',
                                            'url' => ['crm/appointment-add/'. $lead->id],
                                            'enctype'=>'multipart/form-data',
                                            'id'=>'form_lead_2',
                                        ]) 
                                    !!}
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="md-input-wrapper">
                                                <input type="text" name="name1" id="name2" class="md-form-control" required="required">
                                                <label>Title</label>
                                                <span class="md-line"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="md-input-wrapper">
                                                <textarea name="description1"  style="margin-top: 1%" class="md-form-control my-editor1" required="required" ></textarea>
                                                <label>Description</label>
                                                <span class="md-line"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="md-input-wrapper">
                                                <label>Appointment Date</label>
                                                <span class="md-line"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-12" style="margin-top: 3%">
                                            <div class="form-group">
                                                <div class="input-group date datetimepicker1">
                                                    <input type="text"  name="date1" id="date2" class="form-control">
                                                    <span class="input-group-addon bg-primary">
                                                                 <span class="icofont icofont-ui-calendar"></span>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="md-input-wrapper">
                                                <input type="text" name="location" id="loc" class="md-form-control" required="required">
                                                <label>Location</label>
                                                <span class="md-line"></span>
                                            </div>
                                        </div>
                                        <input type="hidden" name="type" id="type2" value="1">
                                        <div class="col-md-12">
                                            <div class="md-input-wrapper">
                                                <span class="btn btn-success pull-right md-form-control sub1">Save</span>
                                            </div>
                                        </div>
                                      </div>
                                    {!! Form::close() !!}
                                </div> 
							</div>
							<div class="tab-pane" id="messages3" role="tabpanel">
								<div class="card" style="padding: 10px">
                                    {!! Form::open(
                                        [
                                            'method' => 'POST',
                                            'url' => ['crm/call-add/'. $lead->id],
                                            'enctype'=>'multipart/form-data',
                                            'id'=>'form_lead_3',
                                        ]) 
                                    !!}
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="md-input-wrapper">
                                                <input type="text" name="name" id="name3" class="md-form-control" required="required">
                                                <label>Title</label>
                                                <span class="md-line"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="md-input-wrapper">
                                                <textarea name="description2" style="margin-top: 1%" class="md-form-control my-editor2" required="required" required="required"></textarea>
                                                <label>Description</label>
                                                <span class="md-line"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="md-input-wrapper">
                                                <label>Call Date</label>
                                                <span class="md-line"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-12" style="margin-top: 3%">
                                            <div class="form-group">
                                                <div class="input-group date datetimepicker1">
                                                    <input type="text" name="date" id="date3" class="form-control">
                                                    <span class="input-group-addon bg-primary">
                                                                 <span class="icofont icofont-ui-calendar"></span>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <input type="hidden" name="type" id="type3" value="2">
                                        <div class="col-md-12">
                                            <div class="md-input-wrapper">
                                                <span class="btn btn-success pull-right md-form-control sub22" >Save</span>
                                            </div>
                                        </div>
                                      </div>
                                    {!! Form::close() !!}
                                </div>
							</div>
							<div class="tab-pane" id="settings3" role="tabpanel">
								 <div class="card" style="padding: 10px">
                                    {{--{!! Form::open(
                                        [
                                            'method' => 'POST',
                                            'url' => ['crm/lead-email/'. $lead->id],
                                            'enctype'=>'multipart/form-data',
                                            'id'=>'form_lead_4',
                                        ]) 
                                    !!} --}}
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
                                                <textarea name="description4"  style="margin-top: 1%" class="md-form-control my-editor3" required="required" required="required"></textarea>
                                                <label>Message</label>
                                                <span class="md-line"></span>
                                            </div>
                                        </div>
                                        
                                        <input type="hidden" name="type" value="3">
                                        <div class="col-md-12">
                                            <div class="md-input-wrapper">
                                                <sapn class="btn btn-success pull-right md-form-control" >Send</span>
                                            </div>
                                        </div>
                                      </div>
                                   {{-- {!! Form::close() !!}--}}
                                </div>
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
                   <a href="#!" class="btn btn-success s2 waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>

                   <a href="#!" class="btn btn-success s4 waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>

                   <a href="#!" class="btn btn-success s5 waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>

                   <a href="#!" class="btn btn-success s6 waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>

                   <a href="#!" class="btn btn-success s12 waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>
                   

                   <a href="#!" class="btn btn-warning waves-effect" data-type="warning">Warning</a>


                   <a href="#!" class="btn btn-danger waves-effect d2" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>

                   <a href="#!" class="btn btn-danger waves-effect d4" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>
                   <a href="#!" class="btn btn-danger waves-effect d5" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>
                   <a href="#!" class="btn btn-danger waves-effect d6" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>

                   <a href="#!" class="btn btn-danger waves-effect d12" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>

                   <a href="#!" class="btn btn-success s99 waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>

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
        
	    $('textarea.my-editor').ckeditor({
	        filebrowserImageBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Images',
	        filebrowserImageUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Images&_token={{csrf_token()}}',
	        filebrowserBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Files',
	        filebrowserUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Files&_token={{csrf_token()}}'
	    });
        $('textarea.my-editor1').ckeditor({
            filebrowserImageBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Images',
            filebrowserImageUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Images&_token={{csrf_token()}}',
            filebrowserBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Files',
            filebrowserUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Files&_token={{csrf_token()}}'
        });
        $('textarea.my-editor2').ckeditor({
            filebrowserImageBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Images',
            filebrowserImageUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Images&_token={{csrf_token()}}',
            filebrowserBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Files',
            filebrowserUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Files&_token={{csrf_token()}}'
        });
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
    $('document').ready(function(){
        var advance1;
        var falseMsg;
        var trueMsg;
        var title;
        var msg;
      	load_tasks();
        load_activity();
        load_statuses();
        load_notes();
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
        
        $('body').on('click','.cv_btn',function(e){
            e.preventDefault();
            $('.cv').show();
        });
        $('.sub').on('click',function(e){
            e.preventDefault();
            var lead_id  =  "{{ $lead->id }}";
            var description = $( 'textarea.my-editor' ).val();
            var name    = $('#name1').val();
            var date    = $('#date1').val();
            var type    = $('#type1').val();
            var CSRF_TOKEN = "{{csrf_token()}}";
            $.ajax({
                url:"{{url('crm/task-add')}}/"+lead_id,
                type:"POST",
                dataType:'json',
                data:{"_token": "{{ csrf_token() }}","lead_id":lead_id,"description":description,'name':name,'date':date,'type':type},
                success: function(data) {
                    if(data.success){
                        title = "Success ! ";
                        msg   = data.success;
                        $('#name1').val('');
                        $('#date1').val('');
                        $( 'textarea.my-editor' ).val('');
                        $('.s2').click();
                        load_tasks();
                        load_activity();
                    } else if(data.error) {
                        title = "Error !";
                        msg   = data.error;
                        $('.d2').click();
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
                    $('.d4').click();
                }
            });
        });

        $('.sub1').on('click',function(e){
            e.preventDefault();
            var lead_id  =  "{{ $lead->id }}";
            var description1 = $( 'textarea.my-editor1' ).val();
            var name1    = $('#name2').val();
            var date1    = $('#date2').val();
            var type1    = $('#type2').val();
            var location = $('#loc').val();
            var CSRF_TOKEN = "{{csrf_token()}}";
            $.ajax({
                url:"{{url('crm/appointment-add')}}/"+lead_id,
                type:"POST",
                dataType:'json',
                data:{"_token": "{{ csrf_token() }}","lead_id":lead_id,"description1":description1,'name1':name1,'date1':date1,'type1':type1,'location':location},
                success: function(data) {
                    if(data.success){
                        title = "Success ! ";
                        msg   = data.success;
                        $('#name2').val('');
                        $( 'textarea.my-editor1' ).val('');
                        $('#date2').val('');
                        $('#loc').val('');
                        $('.s4').click();
                        load_tasks();
                        load_activity();
                    } else if(data.error) {
                        title = "Error !";
                        msg   = data.error;
                        $('.d4').click();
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
                    $('.d4').click();
                }
            });
        });
        $('.sub22').on('click',function(e){
            e.preventDefault();
            var lead_id  =  "{{ $lead->id }}";
            var description = $( 'textarea.my-editor2' ).val();
            var name    = $('#name3').val();
            var date    = $('#date3').val();
            var type    = $('#type3').val();
            var CSRF_TOKEN = "{{csrf_token()}}";
            $.ajax({
                url:"{{url('crm/call-add')}}/"+lead_id,
                type:"POST",
                dataType:'json',
                data:{"_token": "{{ csrf_token() }}","lead_id":lead_id,"description":description,'name':name,'date':date,'type':type},
                success: function(data) {
                    if(data.success){
                        title = "Success ! ";
                        msg   = data.success;
                        $('#name3').val('');
                        $('#date3').val('');
                        $( 'textarea.my-editor2' ).val('');
                        load_tasks();
                        load_activity();
                        $('.s5').click();
                        
                    } else if(data.error) {
                        title = "Error !";
                        msg   = data.error;
                        $('.d5').click();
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
                    $('.d5').click();
                }
            });
        });
        $('.sub33').on('click',function(e){
            e.preventDefault();
            var lead_id = "{{ $lead->id }}";
            var note    = $('#note').val();
            var CSRF_TOKEN = "{{csrf_token()}}";
            $.ajax({
                url:"{{url('crm/note-add')}}/"+lead_id,
                type:"POST",
                dataType:'json',
                data:{"_token": "{{ csrf_token() }}","note":note,'name':name},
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
        $('.notifications > .btn').on('click',function(e){
            e.preventDefault();
            var nFrom = $(this).attr('data-from');
            var nAlign = $(this).attr('data-align');
            var nIcons = $(this).attr('data-icon');
            var nType = $(this).attr('data-type');
            var nAnimIn = $(this).attr('data-animation-in');
            var nAnimOut = $(this).attr('data-animation-out');
            notify(nFrom, nAlign, nIcons, nType, nAnimIn, nAnimOut,title,msg);
        });
        
    });
    function load_tasks(){
        var url = "{{ url('crm/get_tasks') }}/{{ $lead->id }}";
        $('#ajaxContent').load(url);
    }
    function load_activity(){
        var url = "{{ url('crm/get_activity') }}/{{ $lead->id }}";
        $('#acc_list').load(url);
    }
    function load_statuses(){
        var url = "{{ url('crm/get_statuses') }}/{{ $lead->id }}";
        $('#brad').load(url);
    }
    function load_notes(){
        var url = "{{ url('crm/get_notes') }}/{{ $lead->id }}";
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
    
   </script>
   
   <script src="{{ asset('/admin/assets/js/custom_notification.js') }}"></script>
@endpush
@endsection
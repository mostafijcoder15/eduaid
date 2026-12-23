@extends('admin.layout.master')
 
@section('content')

<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/adapters/jquery.js') }}"></script>
<!-- bash syntaxhighlighter css -->
<link type="text/css" rel="stylesheet" href="{{ asset('/admin/assets/css/shCoreDjango.css') }}" />
   <!-- Font Awesome -->
<link href="{{ asset('/admin/assets/css/font-awesome.min.css') }}" rel="stylesheet" type="text/css">
<!-- Dropzone css -->
<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/dropzone.css') }}">

<!-- Bootstrap Date-Picker css -->
<link rel="stylesheet" href="{{ asset('/admin/assets/css/bootstrap-datetimepicker.css') }}" />
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="{{ asset('/admin/assets/js/moment-with-locales.min.js') }}"></script>

<!-- Bootstrap Datepicker js -->
<script type="text/javascript" src="{{ asset('/admin/assets/js/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('/admin/assets/js/bootstrap-datetimepicker.min.js') }}"></script>

<!-- Dropzone js -->
<script src="{{ asset('/admin/assets/js/dropzone.js') }}"></script>



<div class="tab-list">
	<!-- Row Starts -->
	<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-block button-list notifications" style="display: none">
                <a href="#!" class="btn btn-success s5 waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>
                <a href="#!" class="btn btn-danger waves-effect d5" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>
            </div>
        </div>
    </div>
</div>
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
                <div class="card-block" style="padding: 0.25rem;">
                    <div id="info">
                        
                    </div>
                </div>
            </div>
             @if(!empty($lead->description))
            <div class="card">
                <div class="card-header">
                    <h5 class="card-header-text"><i class="icofont icofont-ui-note"></i> Description</h5>
                </div>
                <div class="card-block">  
                    <label class="text-justify">{!! $lead->description !!}</label>
                    <span style="font-size:12px; float:right">Last updated By {{$lead->user->name ?? ''}}</span>
                </div>
            </div>
             @endif
            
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
						<i class="icofont icofont-file-alt"></i> Required Documents (Lead)
					</h5>
				</div>
				<div class="card-block">
					<div class="new-task">
						@foreach($documents as $document)
                        
                            @php 
                                $check = $lead->check_download($lead->id,$document->id);  
                                  
                            @endphp

                            <div class="to-do-list">
                                {{-- <input type="text" name="" value=""> --}}
                                
                                <div class="rkmd-checkbox checkbox-rotate">
                                    <label class="input-checkbox checkbox-primary check-task ">
                                            <input type="checkbox" id="checkbox_{{ $document->id }}"
                                                @if($check != false)
                                                    @php
                                                        $lead_doc = App\Model\Lead_document::where('lead_id',$lead->id)->where('document_id',$document->id)->first();
                                                        
                                                    @endphp
                                                        {{-- @if(file_exists(public_path('/').'documents/'.$check)) 
                                                            checked 
                                                        @endif --}}
                                                   @if($lead_doc->is_verified==1) checked @endif  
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

                                    <label class="check-task" style="float: right;">
                                        @if($check != false)

                                        @php
                                            $lead_doc = App\Model\Lead_document::where('lead_id',$lead->id)->where('document_id',$document->id)->first();
                                            
                                        @endphp
                                        <div class="pretty p-default">
                                            <input type="checkbox" class="is_verified_rqdoc" id="is_verified_{{ $document->id }}"  name="is_verified"  data-id ="{{ $document->id }}" data-lid="{{ $lead->id  }}" data-toggle="tooltip" title="Verified" @if($lead_doc->is_verified==1) checked @endif/>
                                            <div class="state p-info">
                                                <label></label>
                                            </div>
                                        </div>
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

                                @if($check != false) 
                                    @php
                                        $lead_doc = App\Model\Lead_document::where('lead_id',$lead->id)->where('document_id',$document->id)->first();
                                        
                                    @endphp 
                                    
                                    <label> 
                                        <div class="col-md-12 d-flex" style="margin-top: 8px;">
                                        <div class="col-md-8">
                                            <input type="text" name="documents_remarks" class="form-control documents_remarks" value="{{ $lead_doc->documents_remarks }}" id="doc_{{ $lead_doc->id}}">
                                             
                                           
                                        </div>

                                        <div class="col-md-4 ml-2">
                                             @if(!empty($lead_doc->documents_remarks)) 
                                                <button type="submit" data-id ="{{ $lead_doc->id }}" class="btn btn-sm btn-success doc_note_save">Edit</button>
                                             @else
                                                <button type="submit" data-id ="{{ $lead_doc->id }}" class="btn btn-sm btn-success doc_note_save">Save</button>
                                             @endif
                                        </div> 
                                    </div>  
                                    </label>    
                                @endif 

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
                            <textarea name="note"  style="margin-top: 1%" class="md-form-control" id="d_note" required="required"></textarea>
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
            
            <div class="card">
				<div class="card-header">
                   {{--  <a href="{{ url('crm/lead_details_by_service') }}/{{ $lead->slug }}/{{ $lead_service_id->service_id }}" style="cursor: pointer;"> --}}
					<h5 class="card-header-text" style="color: #1b8bf9;">
						{{ $lead->title }} {{ $lead->first_name }} {{ $lead->last_name }}
					</h5>
                   {{--  </a> --}}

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
				<div class="card-block col-md-12">
                    <div class="row">
                        <div class="col-md-6">
                        <div class="new-task">
                            @if(!empty($lead_service_id))
                                <div class="to-do-list" style="padding-bottom: 10px;margin-bottom: 10px;">
                                    <div class="rkmd-checkbox checkbox-rotate" style="font-size: 14px">
                                    <span class="font-blue">Service :</span>
                                    <a href="{{ url('crm/lead_details_by_service') }}/{{ $lead->slug }}/{{ $lead_service_id->service->id }}" style="cursor: pointer;">
                                         <label>{{ $lead_service_id->service->name ?? '' }}</label>
                                    </a> 
                                   </div>
                                </div>
                            @endif

                            @if(!empty($lead->assigned_user))
                                <div class="to-do-list" style="padding-bottom: 10px;margin-bottom: 10px;">
                                    <div class="rkmd-checkbox checkbox-rotate" style="font-size: 14px">
                                    <span class="font-blue">Assigned User :</span> 
                                         <label>{{ $lead->assigned_user->name ?? '' }}</label> 
                                   </div>
                                </div>
                            @endif


                            <div class="to-do-list" style="padding-bottom: 10px;margin-bottom: 10px;">
                                <div class="rkmd-checkbox checkbox-rotate" style="font-size: 14px">
                                <span class="font-blue">Name :</span> 
                                    {{-- <h5 class="card-header-text" style="color: #1b8bf9;"> --}}
                                    <label>
                                        {{ $lead->title }} {{ $lead->first_name }} {{ $lead->last_name }}
                                    </label>
                                    {{-- </h5> --}} 
                               </div>
                            </div>

                            @if($lead_sources) 
                            <div class="to-do-list" style="padding-bottom: 10px;margin-bottom: 10px;">
                                <div class="rkmd-checkbox checkbox-rotate" style="font-size: 14px">
                                <span class="font-blue">Source :</span>  
                                    <label>
                                        @foreach($lead_sources as $lead_source)
                                            @if($lead->source_id == $lead_source->id)
                                                {{ $lead_source->name }}
                                            @endif
                                        @endforeach
                                    </label> 
                               </div>
                            </div>
                            @endif

                            

                            @if(!empty($lead->dob))
                            <div class="to-do-list" style="padding-bottom: 10px;margin-bottom: 10px;">
                                <div class="rkmd-checkbox checkbox-rotate" style="font-size: 14px">
                                    <span class="font-blue">Date Of Birth :</span>
                                    <label>{{ date('d M Y',strtotime($lead->dob)) }}</label>
                                </div>
                            </div>
                            @endif

                            
                            @if(!empty($lead->email))
                            <div class="to-do-list">
                                <div class="rkmd-checkbox checkbox-rotate">
                                    <span class="font-blue">Email :</span>
                                    <label style="text-transform: none">{{ $lead->email }}</label>
                                </div>
                            </div>
                            @endif

                            @if(!empty($lead->phone))
                            <div class="to-do-list">
                                <div class="rkmd-checkbox checkbox-rotate">
                                    <span class="font-blue">Phone :</span>
                                    <label>{{ $lead->phone }}</label>
                                </div>
                            </div
                            @endif>

                            @if(!empty($lead->age_range))
                            <div class="to-do-list">
                                <div class="rkmd-checkbox checkbox-rotate">
                                    <span class="font-blue">Age Range :</span>
                                    <label>{{ $lead->age_range }}</label>
                                </div>
                            </div>
                            @endif

                            @if(!empty($lead->address))
                            <div class="to-do-list">
                                <div class="rkmd-checkbox checkbox-rotate">
                                    <span class="font-blue">Address :</span>
                                    <label>{{ $lead->address }}</label>
                                </div>
                            </div>
                            @endif


                            @if(!empty($lead->country))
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
                            @endif

                            

                            @if($lead->occupation)
                             <div class="to-do-list">
                                <div class="rkmd-checkbox checkbox-rotate">
                                    <span class="font-blue">Occupation : </span>
                                    <label>
                                        @foreach($occupations as $occupation) 
                                            @if($occupation->id == $lead->occupation)
                                                {{ $occupation->title }}
                                            @endif
                                        @endforeach
                                    </label>
                                </div>
                            </div>
                            @endif

                            @if(!empty($lead->prof_level))
                            <div class="to-do-list">
                                <div class="rkmd-checkbox checkbox-rotate">
                                    <span class="font-blue">English Proficiency Level :</span>
                                    <label>
                                       {{  $lead->prof_level  }} 
                                    </label>
                                </div>
                            </div>
                            @endif

                            @if($lead->job_exp !=0)
                                <div class="to-do-list">
                                    <div class="rkmd-checkbox checkbox-rotate">
                                        <span class="font-blue">Job Experience :</span>
                                        <label>{{ number_format($lead->job_exp,1) }} Years</label>
                                    </div>
                                </div>
                            @endif

                            @if(count($accademic_info) >0)
                                <div class="to-do-list">
                                    <div class="rkmd-checkbox checkbox-rotate">
                                        <span class="font-blue">University Name :</span> 
                                        @foreach($accademic_info as $row)
                                           @foreach($local_university as $uni)
                                                @if($row->university_id ==$uni->id)
                                                  <label>{{ $uni->name}}</label>
                                                @endif
                                            @endforeach
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if($accademic_info && count($accademic_info)>0)
                                <div class="to-do-list">
                                    <div class="rkmd-checkbox checkbox-rotate">
                                        <span class="font-blue">Subject :</span> 
                                        @foreach($accademic_info as $row) 
                                              <label>{{ $row->subject }}</label> 
                                        @endforeach
                                    </div>
                                </div>
                            @endif 
 
                            @if($accademic_info && count($accademic_info)>0)
                                <div class="to-do-list">
                                    <div class="rkmd-checkbox checkbox-rotate">
                                        <span class="font-blue">Highest Education Label :</span> 
                                        @foreach($accademic_info as $row) 
                                            @if($row->level_id==4)
                                              <label>Masters</label> 
                                            @elseif($row->level_id==3)
                                                <label>Doctorate</label> 
                                            @elseif($row->level_id==2)
                                                <label>At least A Bachelor Degree</label> 
                                            @elseif($row->level_id==1)
                                                <label>Diploma or Trade</label> 
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            {{-- <label style="font-size: 15px;font-weight: 600;color: #fff;background: #2bb931;padding: 0 10px;border-radius: 6px;">Spouse Info</label> --}}

                           @if($lead->is_married)
                                <div class="to-do-list">
                                    <div class="rkmd-checkbox checkbox-rotate">
                                        <span class="font-blue">Marital Status :</span>
                                        @if($lead->is_married ==1)
                                            <label>{{ 'Yes' }}</label>
                                        @else
                                            <label>{{ 'No' }}</label>
                                        @endif
                                       
                                    </div>
                                </div>
                            @endif

                            @if(!empty($spouse_accademic->level_id) )
                            <div class="to-do-list"> 
                                <div class="rkmd-checkbox checkbox-rotate">
                                    <span class="font-blue">Spouse Education Level :</span>
                                    @if($spouse_accademic->level_id ==1)
                                        <label>{{ 'Diploma or Trade'}}</label>
                                    @elseif($spouse_accademic->level_id ==2)
                                        <label>{{ 'At least A Bachelor Degree'}}</label>
                                    @elseif($spouse_accademic->level_id ==3)
                                        <label>{{ 'Doctorate'}}</label>
                                    @elseif($spouse_accademic->level_id ==4)
                                        <label>{{ 'Masters'}}</label>
                                    @else
                                        <label>{{ 'N/A'}}</label>
                                    @endif 
                                </div>
                            </div>
                            @endif

                            @if(!empty($lead->spouse_prof_level))
                            <div class="to-do-list">
                                <div class="rkmd-checkbox checkbox-rotate">
                                    <span class="font-blue">Spouse English Proficiency :</span>
                                    <label>{{ $lead->spouse_prof_level }}</label>
                                </div>
                            </div>
                            @endif

                            @if($spouse_accademic)
                                <div class="to-do-list">
                                    <div class="rkmd-checkbox checkbox-rotate">
                                        <span class="font-blue">Spouse University :</span>
                                        <label>
                                            {{ $spouse_accademic->university->name ?? '' }}
                                        </label>
                                    </div>
                                </div>
                             @endif  
                            </div>
                        </div>
                       {{--  spouse Info --}}
                        <div class="col-md-6">  
                            <div class="new-task">  
                              @if(!empty($lead->preferred_state ))
                                    <div class="to-do-list">
                                        <div class="rkmd-checkbox checkbox-rotate">
                                            <span class="font-blue">Preferred State :</span>

                                            <label>
                                            @foreach($preferred_states as $row) 
                                                @if($row->id == $lead->preferred_state)
                                                    {{ $row->name }}
                                                @endif
                                            @endforeach

                                            </label>
                                        </div>
                                    </div>
                                @endif 

                               
                                <div class="to-do-list" style="padding-bottom: 10px;margin-bottom: 10px;">
                                    <div class="rkmd-checkbox checkbox-rotate" style="font-size: 14px">
                                    <span class="font-blue">Priority :</span>  
                                        <label class="label label-md  @if($lead->priority==0) label-info @elseif($lead->priority==1) label-warning @else label-danger @endif f-right" style="margin-left:5px;">
                                            @if($lead->priority==0)
                                                Low
                                            @elseif($lead->priority==1) 
                                                Medium 
                                            @else 
                                                High
                                            @endif
                                        </label> 
                                   </div>
                                </div>
                               

                                @if(!empty($trading_start_year_main))
                                    <div class="to-do-list">
                                        <div class="rkmd-checkbox checkbox-rotate">
                                            <span class="font-blue">Year Started Trading :</span>
                                            <label>{{ $trading_start_year_main  }}</label>
                                        </div>
                                    </div>
                                @endif

                                @if(!empty($business_name_main))
                                    <div class="to-do-list">
                                        <div class="rkmd-checkbox checkbox-rotate">
                                            <span class="font-blue">Business name :</span>
                                            <label>{{ $business_name_main  }}</label>
                                        </div>
                                    </div>
                                @endif

                                @if( !empty( $type_of_business_main ))
                                    <div class="to-do-list">
                                        <div class="rkmd-checkbox checkbox-rotate">
                                            <span class="font-blue">Type Of Business :</span>
                                            <label>{{ $type_of_business_main  }}</label>
                                        </div>
                                    </div>
                                @endif

                                @if( !empty( $share_percent_main ))
                                    <div class="to-do-list">
                                        <div class="rkmd-checkbox checkbox-rotate">
                                            <span class="font-blue">Sharholdeing(%) :</span>
                                            <label>{{ $share_percent_main  }}</label>
                                        </div>
                                    </div>
                                @endif

                                 @if( !empty( $business_name_sec ))
                                   {{--  <h4>Secondary Business Details (If applicable)</h4>
                                    <hr> --}}
                                    <div class="to-do-list">
                                        <div class="rkmd-checkbox checkbox-rotate">
                                            <span class="font-blue">Secondary Business Name :</span>
                                            <label>{{ $business_name_sec  }}</label>
                                        </div>
                                    </div>
                                @endif

                                @if( !empty( $type_of_business_sec ))
                                    <div class="to-do-list">
                                        <div class="rkmd-checkbox checkbox-rotate">
                                            <span class="font-blue">Secondary Type Of Business :</span>
                                            <label>{{ $type_of_business_sec  }}</label>
                                        </div>
                                    </div>
                                @endif

                                @if( !empty( $share_percent_sec ))
                                    <div class="to-do-list">
                                        <div class="rkmd-checkbox checkbox-rotate">
                                            <span class="font-blue">Secondary Sharholdeing(%) :</span>
                                            <label>{{ $share_percent_sec  }}</label>
                                        </div>
                                    </div>
                                @endif

                                @if( !empty( $business_turnover ))
                                    <div class="to-do-list">
                                        <div class="rkmd-checkbox checkbox-rotate">
                                            <span class="font-blue">Total Business Turnover :</span>
                                            <label>{{ $business_turnover  }}</label>
                                        </div>
                                    </div>
                                @endif

                                @if( !empty( $financial_assets_sec ))
                                    <div class="to-do-list">
                                        <div class="rkmd-checkbox checkbox-rotate">
                                            <span class="font-blue">Financial Assets :</span>
                                            <label>{{ $financial_assets_sec  }}</label>
                                        </div>
                                    </div>
                                @endif

                                @if( !empty( $additional_information_sec ))
                                    <div class="to-do-list">
                                        <div class="rkmd-checkbox checkbox-rotate">
                                            <span class="font-blue">Additional Information :</span>
                                            <label>{{ $additional_information_sec  }}</label>
                                        </div>
                                    </div>
                                @endif
                            </div>   
                            </div>
                        </div> 
					   
				</div>
			</div>

            <div class="row m-b-10">
                <div id="serv"></div>
            </div>

             <div class="row m-b-10">
                <div id="academic_info"></div>
            </div>

            <div class="row m-b-10">
                <div id="employment_info"></div>
            </div>

			<div class="row m-b-10">
				<div class="col-md-12">
					<ul class="nav nav-tabs md-tabs" role="tablist">
						<li class="nav-item">
							<a class="nav-link active task_btn task_type" data-toggle="tab" id="task_add_form" href="#home3" role="tab" data-type_id="0">
                                <i class="fa fa-tasks"></i> 
                                New Task
                            </a>
							<div class="slide"></div>
						</li>
						<li class="nav-item app_btn task_type_1" data-type_id="1">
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
						<li class="nav-item msg_btn">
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
                                <input type="hidden" name="task_type" value="1">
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
                                <div class="card" style="padding: 10px">
                                    <div id="msg_add">
                                        
                                    </div>
                                </div> 
							</div>
						</div>
					</div>
				</div>
			</div>

            {{-- <div class="row m-b-10">
                <div class="col-md-12">
        			<div class="card">
        				<div class="card-header">
        					<h5 class="card-header-text text-center" style="color: #1b8bf9;">Tasks</h5>
        				</div>
        			</div>
        			
        			<div id="ajaxContent">
        				
        			</div>
                </div>
            </div> --}}

            @if($lead->source_id == 4)
            <div class="row m-b-10">
                <div class="col-md-12">
                    <ul class="nav nav-tabs md-tabs" role="tablist">
                        <li class="nav-item" style="width: calc(100% / 2);">
                            <a class="nav-link active" data-toggle="tab" href="#conversations" role="tab">
                                <i class="fa fa-comments"></i> 
                                Messages
                            </a>
                            <div class="slide" style="width: calc(100% / 2);"></div>
                        </li>
                        <li class="nav-item"  style="width: calc(100% / 2);">
                            <a class="nav-link" data-toggle="tab" href="#new-msg" role="tab">
                                <i class="fa fa-comment"></i> 
                                Create new
                            </a>
                            <div class="slide" style="width: calc(100% / 2);"></div>
                        </li>
                    </ul>
                    <!-- Tab panes -->
                    <div class="card">
                        <div class="tab-content">
                            <div class="tab-pane active" id="conversations" role="tabpanel">
                                <div class="card" style="padding: 10px">
                                    @if(count($conversations)>0)
                                        @foreach($conversations as $row)
                                            <a href="{{url('crm/conversation')}}/{{$row->id}}" data-toggle="tooltip" data-placement="right" title="View Conversation" target="_blank">
                                                <div style="width: 100%; padding: 5px !important; border-bottom: 1px solid #e6e6e6; margin-bottom: 10px;">
                                                    <label>
                                                      {{$row->subject}}
                                                    </label>
                                                </div>
                                            </a>
                                        @endforeach
                                    @else
                                    <p class="text-danger">No conversation found!</p>
                                    @endif
                                </div> 
                            </div>
                            <div class="tab-pane" id="new-msg" role="tabpanel">
                                <div class="card" style="padding: 10px">
                                    {!!Form::open(array('route'=>'lead-conversation-store','method'=>'POST'))!!}
                                        <input type="hidden" name="lead_id" value="{{ $lead->id }}">
                                        <input type="hidden" name="student_id" value="{{ $customer_details->id }}">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="md-input-wrapper">
                                                    <input type="text" name="subject" id="subject" class="md-form-control" required="required">
                                                    <label>Subject</label>
                                                    <span class="md-line"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="md-input-wrapper">
                                                    <textarea name="message" class="md-form-control" required="required"></textarea>
                                                    <label>Message</label>
                                                    <span class="md-line"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="md-input-wrapper">
                                                    <input type="submit" value="Send Message" class="btn btn-success pull-right md-form-control" />
                                                </div>
                                            </div>
                                        </div>
                                    {!!Form::close()!!}
                                </div> 
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        
            @if(!empty($invoices) && count($invoices) > 0 )
            <div class="row m-b-10">
                <div class="col-md-12 m-b-5">
                    <table id="advanced-table" class="table dt-responsive table-striped table-bordered nowrap" style="margin-top:2%;overflow: scroll;">
                      <thead>
                         <tr>
                            <th>Invoice Code</th>
                            <th>Client</th>
                            <th>Service</th>
                            <th>Date</th>
                            <th>Due Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Created By</th>
                         </tr>
                      </thead>
                      <tbody>
                         @foreach($invoices as $i=>$row)
                            <tr>
                              <td class="text-center" style="font-size: 12px">
                                {{ $row->invoice_code }}
                              </td>
                              <td style="font-size: 12px">
                                {{ $row->client?$row->client->first_name:'' }}
                              </td>
                              <td style="font-size: 12px">
                                @if($row->items)
                                  @foreach($row->items as $itm)
                                    {{ $itm->service?$itm->service->name:'' }} <br>
                                  @endforeach
                                @endif
                              </td>
                              <td style="font-size: 12px">
                                {{ date('d M, Y',strtotime($row->invoice_date)) }}
                              </td>
                              <td style="font-size: 12px">
                                {{ date('d M, Y',strtotime($row->due_date)) }}
                              </td>

                              <td style="font-size: 12px">
                                {{ $row->total_amount }} {{ $row->conv_rate->short_code }}
                              </td>
                              <td style="font-size: 12px">
                                @if($row->status==0)
                                  <span class='label label-danger'>Due</span>
                                @elseif($row->status==1)
                                  <span class='label label-success'>Paid</span>
                                @endif
                              </td>
                              <td>
                                @if($row->user)
                                  {{ $row->user->name }}
                                @endif
                              </td>
                            </tr>
                         @endforeach
                      </tbody>
                   </table>
                </div>
            </div>
            @else

            <div class="col-md-12">
               {{ "No invoice generated for this user yet!" }}  <a href="{{ url('crm/invoice/create') }}" class="btn btn-primary waves-effect waves-light pull-right cus" data-toggle="tooltip" data-placement="top" title="" data-original-title="Creat New Invoice">
                    <i class="fa fa-plus"></i> Create New Invoice
                </a>
            </div>
            @endif
			
        </div>
    </div>
    <!-- Row end -->
    <!-- Task Details end -->
    



<script type="text/javascript">
    
    
</script>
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
    .cke_editor_description22{
        margin-top: 2% !important
    }
    .to-do-list{
        padding-bottom: 10px !important;
        margin-bottom: 10px !important;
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
    #advanced-table_filter label{
        position: relative !important;
        float: left !important;
        right: 0px !important;
        top: 0px !important;
    }
    #advanced-table_wrapper{
        background: #fff;
        padding: 10px;
    }
</style>
@endpush

@push('js')

    <!-- counter js -->
  	<script src="{{ asset('/admin/assets/js/jquery.countdown.js') }}"></script>
    <!-- custom task detail js -->
  	<script type="text/javascript" src="{{ asset('/admin/assets/js/task-detail.js') }}"></script>
  	<script type="text/javascript">
        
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
  
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
   <script type="text/javascript">
      SyntaxHighlighter.all();
    var lead_id  =  "{{ $lead->id }}";   

      $(document).ready(function(){
          advance = $('#advanced-table').DataTable( {
            dom: 'Bfrtip',
            buttons: [],
          } );
         $("div.dt-buttons").css("float", "");
         $('.dt-buttons').addClass("f-right");
    });
    
    $(function(){ 
        
        $(".date").flatpickr({
                maxDate : "today",
                dateFormat:"d M Y",
        });
        
        $('.is_verified_rqdoc').on('change',function(){ 

            var id =$(this).data('id'); 
            var lead_id =$(this).data('lid'); 
            var checked =$('#is_verified_'+id).is(':checked'); 
            
            if(checked == true){
                var is_verified = 1;
            }else{
                var is_verified = 0;
            } 
    
            var CSRF_TOKEN = "{{csrf_token()}}"; 
    
            swal({
                  title: "Are you sure?", 
                  text: "Do you want to change this",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonClass: "btn btn-sm btn-danger",
                  cancelButtonClass: 'btn btn-sm btn-light',
                  confirmButtonText: "Yes"
              }, function(isConfirm){
    
                   if(isConfirm) {
                       $.ajax({
                        url:"{{url('crm/required-document-verified')}}/"+id,
                        type:"POST",
                        dataType:'json',
                        data:{"_token": "{{ csrf_token() }}","lead_id":lead_id,"is_verified":is_verified},
                        success: function(data) {
                            if(data.success){
                                title = "Success ! ";
                                msg   = data.success;  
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
                   }
    
              }); 
        });

            $('.doc_note_save').on('click',function(e){
            e.preventDefault();
            var id =$(this).data('id'); 
            var documents_remarks    = $('#doc_'+id).val();
             
            var CSRF_TOKEN = "{{csrf_token()}}";
            $.ajax({
                url:"{{url('crm/req_documents_remarks_update')}}/"+id,
                type:"POST",
                dataType:'json',
                data:{"_token": "{{ csrf_token() }}","documents_remarks":documents_remarks},
                success: function(data) {
                    if(data.success){
                        title = "Success ! ";
                        msg   = data.success; 
                        $('.s5').click();
                        //lead_info();
                        location.reload();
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

        });

    $('document').ready(function(){

        var advance1;
        var falseMsg;
        var trueMsg;
        var title;
        var msg;
        //load_tasks();
        load_activity();
        load_statuses();
        load_notes();
        task_add();
        lead_remarks();
        get_enrolled_services();
        lead_info();
        load_user_other_docs();
        load_academic_details();
        load_employment_details();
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

        $('#view_more_btn_2').on('click',function(e){
            e.preventDefault();
            $('#view_more_2').show();
            $('#sl2').show();
            $('#vm2').hide();
        });
        $('#show_less_btn_2').on('click',function(e){
            e.preventDefault();
            $('#view_more_2').hide();
            $('#vm2').show();
            $('#sl2').hide();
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

        $('body').on('click','.msg_btn',function(){
            msg_add();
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
                        $('.sk').click();
                        lead_remarks();
                        lead_info();
                        load_activity();
                    } else if(data.error) {
                        title = "Error !";
                        msg   = data.error;
                        $('.dk').click();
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
                    $('.dk').click();
                }
            });
        });
        
        $('.sub33').on('click',function(e){
            e.preventDefault();
            var lead_id = "{{ $lead->id }}";
            var note    = $('#d_note').val();
            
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
                        $('#d_note').val('');
                        load_notes(); 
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
        var url = "{{ url('crm/get_tasks') }}/{{ $lead->id }}";
        $('#ajaxContent').load(url);
    }

    function load_app_tasks(){ 
        var url = "{{ url('crm/get_app_tasks') }}/"+lead_id;
        $('#ajaxAppContent').load(url);
    }

    function load_phone_tasks(){ 
        var url = "{{ url('crm/get_phone_tasks') }}/"+lead_id;
        $('#ajaxPhoneContent').load(url);
    }

    function get_enrolled_services(){
        var url = "{{ url('crm/get_enrolled_services') }}/{{ $lead->id }}";
        $('#serv').load(url);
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

    function load_academic_details(){
        var url = "{{ url('crm/get_academic_info') }}/{{ $lead->id }}";
        $('#academic_info').load(url);
    }

    function load_employment_details(){
        var url = "{{ url('crm/get_emplployment_info') }}/{{ $lead->id }}";
        $('#employment_info').load(url);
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
        var url = "{{ url('crm/task_add_form') }}";
        $('#task_add').load(url);
    }
    function appointment_add(){
        var url = "{{ url('crm/app_add_form') }}";
        $('#app_add').load(url);
    }
    function phone_add(){
        var url = "{{ url('crm/phone_add_form') }}";
        $('#phone_add').load(url);
    }

    function msg_add(){
        var url = "{{ url('crm/msg_add_form') }}/{{ $lead->id }}";
        $('#msg_add').load(url);
    }
    function lead_remarks(){
        var url = "{{ url('crm/get_remarks') }}/{{ $lead->id }}";
        $('#remarks_load').load(url);
    }
    function lead_info(){
        var url = "{{ url('crm/load_info') }}/{{ $lead->id }}";
        $('#info').load(url);
    }
    function load_user_other_docs(){
        var url = "{{ url('crm/other_docs') }}/{{ $lead->id }}";
        $('#other_docs').load(url);
    }
    $('.notifications > .s5').on('click',function(e){
        e.preventDefault();
        var nFrom = $(this).attr('data-from');
        var nAlign = $(this).attr('data-align');
        var nIcons = $(this).attr('data-icon');
        var nType = $(this).attr('data-type');
        var nAnimIn = $(this).attr('data-animation-in');
        var nAnimOut = $(this).attr('data-animation-out');
        notify(nFrom, nAlign, nIcons, nType, nAnimIn, nAnimOut,title,msg);
    });
    $('.notifications > .btn_up').on('click',function(e){
        e.preventDefault();
        var nFrom = $(this).attr('data-from');
        var nAlign = $(this).attr('data-align');
        var nIcons = $(this).attr('data-icon');
        var nType = $(this).attr('data-type');
        var nAnimIn = $(this).attr('data-animation-in');
        var nAnimOut = $(this).attr('data-animation-out');
        notify(nFrom, nAlign, nIcons, nType, nAnimIn, nAnimOut,title,msg);
    });
    function toJSDate (dateTime) {

        var dateTime = dateTime.split(" ");
        var date = dateTime[0].split("-");
        var time = dateTime[1].split(":");
        return date;
        //return new Date(date[0], date[1], date[2], time[0], time[1], time[2], 0);

    }
   </script>
   
   <script src="{{ asset('/admin/assets/js/custom_notification.js') }}"></script>
@endpush
@endsection
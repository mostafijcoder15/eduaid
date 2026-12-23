<?php
date_default_timezone_set("Asia/Dhaka");
?>

<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/pretty-checkbox@3.0/dist/pretty-checkbox.min.css">
<script src="{{ asset('/admin/assets/js/bootstrap-datetimepicker.min.js') }}"></script>
<table class="table table-borderless table-xs">
    <tbody>
        {{-- <tr>
            <td>
                <i class="zmdi zmdi-collection-plus"></i> 
                Added by:
            </td>
            <td class="text-right">
                {{ $created_by->name }}
            </td>
        </tr> --}}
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

                    @if($available_service !='')
                         <a href="{{ url('crm/lead_details_by_service') }}/{{ $lead->slug }}/{{ $available_service->service->id }}" style="cursor: pointer;">
                            <label class="label label-md f-right m-2" style=" background-color: #30a096; font-size: 13px;">
                                ({{ $available_service->service->country->country_code ?? ''}}) {{ $available_service->service->name ?? ''}}
                            </label>
                         </a>
                    @endif

                    {{-- @foreach($services as $service)
                        <a href="{{ url('crm/lead_details_by_service') }}/{{ $lead->slug }}/{{ $service->id }}" style="cursor: pointer;">
                            <label class="label label-md label-info f-right m-2">
                               @if($service->id !=9)({{ $service->country->country_code }})@endif {{ $service->name }}<br> 
                                <span style="color:#fff">
                                    @foreach($lead_services_status as $status)
                                        @if($service->id == $status->service_id)
                                            ({{ $status->name }})
                                        @elseif($service->child)
                                            @foreach($service->child as $service_child)
                                                @if($service_child->id==$status->service_id)
                                                    ({{ $service_child->name }}) ({{ $status->name }})
                                                @endif
                                            @endforeach
                                        @endif
                                    @endforeach
                                </span>
                            </label> <br>
                        </a>
                    @endforeach --}}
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
                <i class="ion-chatboxes"></i> 
                Remark:
            </td>
            @if($lead_remark)
                <td class="text-right">
                    <span class="f-right" id="rmrk">
                        {{ $lead_remark->remarks }}
                    </span><br>
                    <span class="f-right">
                        {{ date('F j,Y g:ia',strtotime($lead_remark->created_at)) }}
                    </span>
                </td>
            @endif
        </tr>

        <tr>
            <td>
                <i class="ion-chatboxes"></i> 
                Payment Status: 
            </td>
            <td class="text-right"> 
                {{-- <label class="label label-md @if($lead->payment_status==0) label-danger @elseif($lead->payment_status==1) label-warning @else label-success @endif" id="chng">
                    @if($lead->payment_status==0)
                        Unpaid
                    @elseif($lead->payment_status==1) 
                        Partially Paid 
                    @else 
                        Fully Paid
                    @endif
                </label> --}}
                {{--  <label class="label label-md label-info pay_edit f-right">Note</label> --}}
                  <button  data-toggle="modal" data-target="#lead_payment_{{ $lead->id }}" class="btn btn-warning f-right ml-1" style="padding: 2px 5px; font-size: 12px;" title="Add Payment">Add Payment</button>
                  <button href="#" data-toggle="modal" data-target="#view_{{ $lead->id }}" class="btn btn-info f-right" style="padding: 2px 5px; font-size: 12px; margin-right: 4px;" title="Add Payment">Add Note</button>
                  <br><br>
                  @if($payment_note)
                    <span class="f-right">{{ $payment_note->note }}</span>
                  @endif 
                
            </td>
        </tr>
        
        <tr>
            <td>
                <i class="ion-chatboxes"></i>  
                Agreement Sent: 
            </td>
            <td class="text-right">   
                <div class="pretty p-switch p-fill">
                    <input type="checkbox" class="agent_sent" name="agrement_sent" value="1"  data-toggle="modal" data-target="#agrement_{{ $lead->id }}" @if($lead->agrement_sent ==1) checked @endif/>
                    <div class="state  p-success">
                        <label></label>
                    </div>
                </div>
                

               @if($lead->agrement_sent ==1) 
                     <span class="f-right" style="margin-left: 20px;" data-toggle="modal" data-target="#agrement_{{ $lead->id }}"><i class="fa fa-info" data-toggle="tooltip" aria-hidden="true" data-placement="left" data-html="true"  title="<span class='text-justify'>{{ $lead->agrement_note }}</span><br> Created By : {{ $lead->agrement_user->name ?? ''}} <br> Date: <span class=''>{{ date('d-m-Y', strtotime($lead->agrement_date))  }}<span>"></i></span>
                @endif
                
            </td>
        </tr>
        
        <tr>
            <td>
                <i class="ion-chatboxes"></i>   
                Deadline: 
            </td>
            <td class="text-left"> 
                  @if($lead->critical_date)
                    <span class="" style="font-size:13px;">Date : <span class="badge badge-pill badge-default">{{ date('d-m-Y', strtotime($lead->critical_date)) }}</span> </span>
                  @endif
                  
                  @if($lead->status==2)
                     <span class="badge badge-pill badge-success" style="font-size:11px;">Complete</span>
                  @else
                    <span class="badge badge-pill badge-warning" style="font-size:11px;">Pending</span>
                  @endif
                 <span class="f-right ml-1" style="" data-toggle="modal" data-target="#critical_{{ $lead->id }}"><i class="fa fa-info" data-toggle="tooltip" data-placement="left" aria-hidden="true"  data-html="true"    title="{{ $lead->critical_info }}<br> Created By : {{ $lead->critical_user->name ?? ''}}"></i></span> 
            </td>
        </tr>

       {{--  <tr>
            <td>
                <i class="ion-chatboxes"></i> 
                Payment Deadline:
            </td>
            <td class="text-right">
                <label class="label label-md label-info pay_edit f-right"><i class="ion ion-edit"></i></label>
                <span class="f-right m-5" id="payment_deadline">
                    @if($lead->payment_deadline !=null)
                        {{ date('F j,Y g:ia',strtotime($lead->payment_deadline)) }}
                    @else
                        N/A
                    @endif
                </span>
                <div class="md-input-wrapper" id="pay_dead" style="margin-top: 2%;display: none">
                    <div class="input-group date datetimepickerakib">
                        <input type="text" name="date" id="pay_deadline" class="form-control">
                        <span class="input-group-addon bg-primary">
                            <span class="icofont icofont-ui-calendar"></span>
                        </span>
                    </div>
                    <span class="btn btn-success f-right sub35">Save</span>
                </div>
            </td>
        </tr> --}}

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
                <i class="zmdi zmdi-link"></i> 
                Surveyer:
            </td>
            <td class="text-right">
                <span class="f-right">
                    @if($lead->surveyer_id !='') 
                    <span class="f-rights">{{ $lead->surveyer_name->name ?? '' }}</span>
                    <span class="f-right" style="margin-left: 20px;" data-toggle="modal" data-target="#surveyer_{{ $lead->id }}"><i class="fa fa-info" data-toggle="tooltip" aria-hidden="true" data-placement="left"></i></span> 
                    @else

                     <span class="f-right text-info" style="margin-left: 20px; cursor: pointer;" data-toggle="modal" data-target="#surveyer_{{ $lead->id }}">Click Surveyer</span> 

                    @endif
                     
                </span>
            </td>
        </tr>
        
        <tr>
            <td>
                <i class="zmdi zmdi-link"></i> 
                FCA:
            </td>
            <td class="text-right">
                <span class="f-right">
                    @if($lead->fca_id !='') 
                    <span class="f-rights">{{ $lead->fca_name->name ?? '' }}</span>
                    <span class="f-right" style="margin-left: 20px;" data-toggle="modal" data-target="#fca_{{ $lead->id }}"><i class="fa fa-info" data-toggle="tooltip" aria-hidden="true" data-placement="left"></i></span> 
                    @else

                     <span class="f-right text-info" style="margin-left: 20px; cursor: pointer;" data-toggle="modal" data-target="#fca_{{ $lead->id }}">Click FCA</span> 

                    @endif
                     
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


<div class="modal fade" tabindex="-1" role="dialog" id="surveyer_{{$lead->id}}">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Surveyer</h4>
      </div>
      <div class="modal-body modal-clander">   
        <div class="row">
          <div class="col-xs-12">
            <div class="form-group">
                <label for="ends-at">Surveyer</label>

                <select name="surveyer_id" id="surveyer_id" class="form-control">
                    <option disabled="" selected="">Choose one</option>
                    @foreach ($surveyer as $row)
                        <option value="{{ $row->id }}" @if($row->id == $lead->surveyer_id) selected @endif>{{ $row->name }}</option>
                    @endforeach
                    
                </select>
                                
            </div>
          </div>
        </div>
        <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> 
        <span  class="btn btn-primary surveyer" id="save-event">Submit</span>
      </div>
   
      </div> 
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->


<div class="modal fade" tabindex="-1" role="dialog" id="fca_{{$lead->id}}">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">FCA</h4>
      </div>
      <div class="modal-body modal-clander">   
        <div class="row">
          <div class="col-xs-12">
            <div class="form-group">
                <label for="ends-at">FCA</label>

                <select name="fca_id" id="fca_id" class="form-control">
                    <option disabled="" selected="">Choose one</option>
                    @foreach ($fca as $row)
                        <option value="{{ $row->id }}" @if($row->id == $lead->fca_id) selected @endif>{{ $row->name }}</option>
                    @endforeach
                    
                </select>
                                
            </div>
          </div>
        </div>
        <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> 
        <span  class="btn btn-primary fca" id="save-event">Submit</span>
      </div>
   
      </div> 
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->



<div class="modal fade" tabindex="-1" role="dialog" id="view_{{$lead->id}}">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Payment Note</h4>
      </div>
      <div class="modal-body modal-clander">  
        <div id="payment_notes"></div> 
       
        <div class="row">
          <div class="col-xs-12">
            <div class="form-group">
                <label for="ends-at">Note</label>
                {{-- <input type="text" name="note"  id="note" class="form-control"> --}} 
                 <textarea name="note" id="note" rows="4" class="form-control"></textarea>                
            </div>
          </div>
        </div>
        <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> 
        <span  class="btn btn-primary payment_note" id="save-event">Submit</span>
      </div>
   
      </div> 
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal --> 

<div class="modal fade" tabindex="-1" role="dialog" id="payment_{{$lead->id}}">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Payment Note</h4>
      </div>
      <div class="modal-body modal-clander">  
        <div id="payment_notes"></div> 
       
        <div class="row">
          <div class="col-xs-12">
            <div class="form-group">
                <label for="ends-at">Note</label>
                {{-- <input type="text" name="note"  id="note" class="form-control"> --}} 
                 <textarea name="note" id="note" rows="4" class="form-control"></textarea>                
            </div>
          </div>
        </div>
        <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> 
        <span  class="btn btn-primary payment_note" id="save-event">Submit</span>
      </div>
   
      </div> 
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal --> 


<div class="modal fade" tabindex="-1" role="dialog" id="agrement_{{$lead->id}}">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Agrement Info</h4>
      </div>
      <div class="modal-body modal-clander">  
        <div id="payment_notes"></div> 
       
        <div class="row">
          <div class="col-xs-12">
            <div class="form-group">
                <label for="ends-at">Note</label> 
                 <textarea name="agrement_note" id="agrement_note"  rows="4" class="form-control">{{ $lead->agrement_note }}</textarea>                
            </div>
          </div>
          
           <div class="col-xs-12">
            <div class="form-group">
                <label for="ends-at">Date</label> 
                 <input name="agrement_date" id="agrement_date" class="form-control date" value="@if(!empty($lead->agrement_date)){{ date('d-m-Y', strtotime($lead->agrement_date)) }}@else @endif"></input>                
            </div>
          </div>
        </div>
        <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> 
        <span  class="btn btn-primary agrement_note" id="save-event">Submit</span>
      </div>
   
      </div> 
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal --> 

<div class="modal fade" tabindex="-1" role="dialog" id="critical_{{$lead->id}}">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Deadline</h4>
      </div>
      <div class="modal-body modal-clander">  
        <div id="payment_notes"></div> 
       
        <div class="row">
          <div class="col-xs-12">
            <div class="form-group">
                <label for="ends-at">Note</label>
                {{-- <input type="text" name="note"  id="note" class="form-control"> --}} 
                 <textarea name="critical_info" id="critical_info" rows="4" class="form-control">{{ $lead->critical_info }}</textarea>                
            </div>
          </div>
          <div class="col-xs-12">
            <div class="form-group">
                <label for="ends-at">Date</label> 
                 <input name="critical_date" id="critical_date" class="form-control date" value="@if(!empty($lead->critical_date)){{ date('d-m-Y', strtotime($lead->critical_date)) }}@else @endif"></input>                
            </div>
          </div>
          <div class="col-xs-12">
            <div class="form-group">
               <div class="pretty p-switch p-fill">
                   <label for="ends-at">Status</label>  <input type="checkbox" class="checked_status" name="status" value="1"   @if($lead->status ==2) checked @endif/>
                    <div class="state  p-success">
                        <label></label>
                    </div>
                </div>
            </div>
        </div>
        </div>
        <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> 
        <span  class="btn btn-primary critical_info" id="save-event"><i class="fa fa-deadline" aria-hidden="true"></i> Submit</span>
      </div>
   
      </div> 
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal --> 


<div class="modal fade" tabindex="-1" role="dialog" id="lead_payment_{{$lead->id}}" style="padding-right: 220px;">
  <div class="modal-dialog" role="document">
    <div class="modal-content" style="width: max-content;">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Lead Payment</h4>
      </div>
      <div class="modal-body modal-clander">  
        <div id="payment_notes"></div> 
            
        @php 
          $lead_payment = App\Model\LeadPayment::where('lead_id',$lead->id)->get();
        @endphp
         @if(count($lead_payment) > 0) 
        <table class="table table-bordered" style="background: #f1d7c1;">
              
            <thead>
                <tr>
                    <th>Payment Status</th>
                    <th colspan="3"><input type="text" name="lead_payment_info" value="{{ $lead->lead_payment_info ?? ''}}" id="lead_payment_info" style="border:1px solid #272727;"></th>
                     
                </tr>
                <tr>
                    <th>Stage</th>
                    <th>Payment Description</th>
                    <th>Amount( BDT)</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $lead_payment1 = App\Model\LeadPayment::where('lead_id',$lead->id)->where('stage_no',1)->where('sl_no',1)->first();
                @endphp
                @if($lead_payment1)
                <tr>
                    <td style="font-weight: bold;">Stage:1</td>
                    <td><input type="text" name="stage_name_1" id="stage_name_1" value="{{ $lead_payment1->stage_name}}" readonly="readonly" style="border:none;"></td>
                    <td><input type="text" name="stage_amount_1" id="stage_amount_1" value="{{$lead_payment1->amount}}" style="border:1px solid #272727;"></td>
                    <td><input type="text" name="stage_remarks_1" id="stage_remarks_1" value="{{ $lead_payment1->remarks}}" style="border:1px solid #272727;"></td>
                </tr>
                @endif
                
                @php
                    $lead_payment2 = App\Model\LeadPayment::where('lead_id',$lead->id)->where('stage_no',2)->where('sl_no',2)->first();
                @endphp
                @if($lead_payment2)
                <tr>
                    <td rowspan="2" style="font-weight: bold;">Stage:2</td>
                    <td><input type="text" name="stage_name_2" id="stage_name_2" value="{{ $lead_payment2->stage_name}}" readonly="readonly" style="border:none;"></td>
                    <td><input type="text" name="stage_amount_2" id="stage_amount_2" value="{{$lead_payment2->amount}}" style="border:1px solid #272727;"></td>
                    <td><input type="text" name="stage_remarks_2" id="stage_remarks_2" value="{{ $lead_payment2->remarks}}" style="border:1px solid #272727;"></td> 
                </tr>
                @endif
                
                @php
                    $lead_payment22 = App\Model\LeadPayment::where('lead_id',$lead->id)->where('stage_no',2)->where('sl_no',3)->first();
                @endphp
                @if($lead_payment22)
                <tr> 
                    <td><input type="text" name="stage_name_22" id="stage_name_22" value="{{ $lead_payment22->stage_name}}" readonly="readonly" style="border:none;"></td>
                    <td><input type="text" name="stage_amount_22" id="stage_amount_22" value="{{$lead_payment22->amount}}" style="border:1px solid #272727;"></td>
                    <td><input type="text" name="stage_remarks_22" id="stage_remarks_22" value="{{ $lead_payment22->remarks}}" style="border:1px solid #272727;"></td> 
                </tr>
                @endif
                
                @php
                    $lead_payment3 = App\Model\LeadPayment::where('lead_id',$lead->id)->where('stage_no',3)->where('sl_no',4)->first();
                @endphp
                @if($lead_payment3)
                <tr>
                    <td style="font-weight: bold;">Stage:3</td>
                    <td><input type="text" name="stage_name_3" id="stage_name_3" value="{{ $lead_payment3->stage_name}}" readonly="readonly" style="border:none;"></td>
                    <td><input type="text" name="stage_amount_3" id="stage_amount_3" value="{{$lead_payment3->amount}}" style="border:1px solid #272727;"></td>
                    <td><input type="text" name="stage_remarks_3" id="stage_remarks_3" value="{{ $lead_payment3->remarks}}" style="border:1px solid #272727;"></td>
                </tr>
                @endif
                
                @php
                    $lead_payment4 = App\Model\LeadPayment::where('lead_id',$lead->id)->where('stage_no',4)->where('sl_no',5)->first();
                @endphp
                @if($lead_payment4)
                <tr>
                    <td rowspan="3" style="font-weight: bold;">Stage:4</td>
                    <td><input type="text" name="stage_name_4" id="stage_name_4" value="{{ $lead_payment4->stage_name}}" readonly="readonly" style="border:none;"></td>
                    <td><input type="text" name="stage_amount_4" id="stage_amount_4" value="{{$lead_payment4->amount}}" style="border:1px solid #272727;"></td>
                    <td><input type="text" name="stage_remarks_4" id="stage_remarks_4" value="{{ $lead_payment4->remarks}}" style="border:1px solid #272727;"></td>
                </tr>
                @endif
                
                @php
                    $lead_payment41 = App\Model\LeadPayment::where('lead_id',$lead->id)->where('stage_no',4)->where('sl_no',6)->first();
                @endphp
                @if($lead_payment41)
                <tr>
                     
                    <td><input type="text" name="stage_name_41" id="stage_name_41" value="{{ $lead_payment41->stage_name}}" readonly="readonly" style="border:none;"></td>
                    <td><input type="text" name="stage_amount_41" id="stage_amount_41" value="{{$lead_payment41->amount}}" style="border:1px solid #272727;"></td>
                    <td><input type="text" name="stage_remarks_41" id="stage_remarks_41" value="{{ $lead_payment41->remarks}}" style="border:1px solid #272727;"></td>
                </tr>
                @endif
                
                @php
                    $lead_payment42 = App\Model\LeadPayment::where('lead_id',$lead->id)->where('stage_no',4)->where('sl_no',7)->first();
                @endphp
                @if($lead_payment42)
                <tr>
                     
                    <td><input type="text" name="stage_name_42" id="stage_name_42" value="{{ $lead_payment42->stage_name}}" readonly="readonly" style="border:none;"></td>
                    <td><input type="text" name="stage_amount_42" id="stage_amount_42" value="{{$lead_payment42->amount}}" style="border:1px solid #272727;"></td>
                    <td><input type="text" name="stage_remarks_42" id="stage_remarks_42" value="{{ $lead_payment42->remarks}}" style="border:1px solid #272727;"></td>
                </tr>
                @endif
                
                @php
                    $lead_payment5 = App\Model\LeadPayment::where('lead_id',$lead->id)->where('stage_no',5)->where('sl_no',8)->first();
                @endphp
                @if($lead_payment5)
                <tr>
                    <td style="font-weight: bold;">Stage:5</td>
                    <td><input type="text" name="stage_name_5" id="stage_name_5" value="{{ $lead_payment5->stage_name}}" readonly="readonly" style="border:none;"></td>
                    <td><input type="text" name="stage_amount_5" id="stage_amount_5" value="{{$lead_payment5->amount}}" style="border:1px solid #272727;"></td>
                    <td><input type="text" name="stage_remarks_5" id="stage_remarks_5" value="{{ $lead_payment5->remarks}}" style="border:1px solid #272727;"></td>
                </tr>
                @endif
            </tbody>
        </table>
        <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button> 
            <span  class="btn btn-success payment_update_btn"> <i class="fa fa-payment" aria-hidden="true"></i> Update</span>
        </div>
         
        @else
        <table class="table table-bordered" style="background: #f1d7c1;">
              
            <thead>
                <tr>
                    <th>Payment Status</th>
                    <th colspan="3"><input type="text" name="lead_payment_info" id="lead_payment_info" style="border:1px solid #272727;"></th>
                     
                </tr>
                <tr>
                    <th>Stage</th>
                    <th>Payment Description</th>
                    <th>Amount( BDT)</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="font-weight: bold;">Stage:1</td>
                    <td><input type="text" name="stage_name_1" id="stage_name_1" value="Enlistment Fee & EOI Fees" readonly="readonly" style="border:none;"></td>
                    <td><input type="text" name="stage_amount_1" id="stage_amount_1" value="0" style="border:1px solid #272727;"></td>
                    <td><input type="text" name="stage_remarks_1" id="stage_remarks_1" style="border:1px solid #272727;"></td>
                </tr>
                
                <tr>
                    <td rowspan="2" style="font-weight: bold;">Stage:2</td>
                    <td><input type="text" name="stage_name_2" id="stage_name_2" value="Immigration Lawyar 1st Installment" readonly="readonly" style="border:none;"></td>
                    <td><input type="text" name="stage_amount_2" id="stage_amount_2" value="0" style="border:1px solid #272727;"></td>
                    <td><input type="text" name="stage_remarks_2" id="stage_remarks_2" style="border:1px solid #272727;"></td> 
                </tr>
                <tr> 
                    <td><input type="text" name="stage_name_22" id="stage_name_22" value="State Govt Fees" readonly="readonly" style="border:none;"></td>
                    <td><input type="text" name="stage_amount_22" id="stage_amount_22" value="0" style="border:1px solid #272727;"></td>
                    <td><input type="text" name="stage_remarks_22" id="stage_remarks_22" style="border:1px solid #272727;"></td>
                </tr>
                
                <tr>
                    <td style="font-weight: bold;">Stage:3</td>
                    <td><input type="text" name="stage_name_3" id="stage_name_3" value="Immigration Lawyar 2nd Installment" readonly="readonly" style="border:none;"></td>
                    <td><input type="text" name="stage_amount_3" id="stage_amount_3" value="0" style="border:1px solid #272727;"></td>
                    <td><input type="text" name="stage_remarks_3" id="stage_remarks_3" style="border:1px solid #272727;"></td>
                </tr>
                
                <tr>
                    <td rowspan="3" style="font-weight: bold;">Stage:4</td>
                    <td><input type="text" name="stage_name_4" id="stage_name_4" value="On lodgement visa application fee" readonly="readonly" style="border:none;"></td>
                    <td><input type="text" name="stage_amount_4" id="stage_amount_4" value="0" style="border:1px solid #272727;"></td>
                    <td><input type="text" name="stage_remarks_4" id="stage_remarks_4" style="border:1px solid #272727;"></td> 
                </tr>
                <tr> 
                    <td><input type="text" name="stage_name_41" id="stage_name_41" value="Visa application Govt Fees" readonly="readonly" style="border:none;"></td>
                    <td><input type="text" name="stage_amount_41" id="stage_amount_41" value="0" style="border:1px solid #272727;"></td>
                    <td><input type="text" name="stage_remarks_41" id="stage_remarks_41" style="border:1px solid #272727;"></td>
                </tr>
                <tr> 
                    <td><input type="text" name="stage_name_42" id="stage_name_42" value="VAC 2 Payment ( If Needed )" readonly="readonly" style="border:none;"></td>
                    <td><input type="text" name="stage_amount_42" id="stage_amount_42" value="0" style="border:1px solid #272727;"></td>
                    <td><input type="text" name="stage_remarks_42" id="stage_remarks_42" style="border:1px solid #272727;"></td>
                </tr>
                <tr>
                    <td style="font-weight: bold;">Stage:5</td>
                    <td><input type="text" name="stage_name_5" id="stage_name_5" value="After visa grant notification" readonly="readonly" style="border:none;"></td>
                    <td><input type="text" name="stage_amount_5" id="stage_amount_5" value="0" style="border:1px solid #272727;"></td>
                    <td><input type="text" name="stage_remarks_5" id="stage_remarks_5" style="border:1px solid #272727;"></td>
                </tr>
            </tbody>
        </table>
        <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button> 
            <span  class="btn btn-success payment_save_btn"> <i class="fa fa-payment" aria-hidden="true"></i> Submit</span>
        </div>
        @endif
        
   
      </div> 
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal --> 
 <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script type="text/javascript">
        
    $('textarea.my-editor3').ckeditor({
        filebrowserImageBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Images',
        filebrowserImageUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Images&_token={{csrf_token()}}',
        filebrowserBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Files',
        filebrowserUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Files&_token={{csrf_token()}}'
    });
    
    $(function () {
      $('[data-toggle="tooltip"]').tooltip()
    });
</script>

<script type="text/javascript">
    $(document).ready(function(){
        load_payment_note();
    });
    
    $('.payment_save_btn').on('click', function(e){
        e.preventDefault(); 
        $('.fa-payment').addClass('fa-refresh fa-spin');
        var lead_id = "{{ $lead->id }}"; 
        var lead_payment_info    = $('#lead_payment_info').val();  
        var stage_name_1    = $('#stage_name_1').val();  
        var stage_amount_1  = $('#stage_amount_1').val();  
        var stage_remarks_1    = $('#stage_remarks_1').val(); 
        
        var stage_name_2    = $('#stage_name_2').val();  
        var stage_amount_2  = $('#stage_amount_2').val();  
        var stage_remarks_2    = $('#stage_remarks_2').val();
        
        var stage_name_22    = $('#stage_name_22').val();  
        var stage_amount_22  = $('#stage_amount_22').val();  
        var stage_remarks_22    = $('#stage_remarks_22').val();
        
        var stage_name_3    = $('#stage_name_3').val();  
        var stage_amount_3  = $('#stage_amount_3').val();  
        var stage_remarks_3    = $('#stage_remarks_3').val();
        
        var stage_name_4    = $('#stage_name_4').val();  
        var stage_amount_4  = $('#stage_amount_4').val();  
        var stage_remarks_4    = $('#stage_remarks_4').val();
        
        
        var stage_name_41    = $('#stage_name_41').val();  
        var stage_amount_41  = $('#stage_amount_41').val();  
        var stage_remarks_41    = $('#stage_remarks_41').val();
        
        var stage_name_42    = $('#stage_name_42').val();  
        var stage_amount_42  = $('#stage_amount_42').val();  
        var stage_remarks_42    = $('#stage_remarks_42').val();
        
        var stage_name_5    = $('#stage_name_5').val();  
        var stage_amount_5  = $('#stage_amount_5').val();  
        var stage_remarks_5    = $('#stage_remarks_5').val();
        
        var CSRF_TOKEN = "{{csrf_token()}}";
        $.ajax({
            url:"{{url('crm/lead-payment-add')}}/"+lead_id,
            type:"POST",
            dataType:'json',
            data:{"_token": "{{ csrf_token() }}","lead_payment_info":lead_payment_info,"stage_name_1":stage_name_1,"stage_amount_1":stage_amount_1,"stage_remarks_1":stage_remarks_1 ,"stage_name_2":stage_name_2,"stage_amount_2":stage_amount_2,"stage_remarks_2":stage_remarks_2,"stage_name_22":stage_name_22,"stage_amount_22":stage_amount_22,"stage_remarks_22":stage_remarks_22,"stage_name_3":stage_name_3,"stage_amount_3":stage_amount_3,"stage_remarks_3":stage_remarks_3,"stage_name_4":stage_name_4,"stage_amount_4":stage_amount_4,"stage_remarks_4":stage_remarks_4,"stage_name_41":stage_name_41,"stage_amount_41":stage_amount_41,"stage_remarks_41":stage_remarks_41,"stage_name_42":stage_name_42,"stage_amount_42":stage_amount_42,"stage_remarks_42":stage_remarks_42,"stage_name_5":stage_name_5,"stage_amount_5":stage_amount_5,"stage_remarks_5":stage_remarks_5},
            success: function(data) {
                if(data.success){
                    title = "Success ! ";
                    msg   = data.success;  
                    location.reload(); 
                    $('.sk').click(); 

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
    
    $('.payment_update_btn').on('click', function(e){
        e.preventDefault(); 
        $('.fa-payment').addClass('fa-refresh fa-spin');
        var lead_id = "{{ $lead->id }}"; 
        var lead_payment_info    = $('#lead_payment_info').val();  
         
        var stage_name_1    = $('#stage_name_1').val();  
        var stage_amount_1  = $('#stage_amount_1').val();  
        var stage_remarks_1    = $('#stage_remarks_1').val(); 
        
        var stage_name_2    = $('#stage_name_2').val();  
        var stage_amount_2  = $('#stage_amount_2').val();  
        var stage_remarks_2    = $('#stage_remarks_2').val();
        
        var stage_name_22    = $('#stage_name_22').val();  
        var stage_amount_22  = $('#stage_amount_22').val();  
        var stage_remarks_22    = $('#stage_remarks_22').val();
        
        var stage_name_3    = $('#stage_name_3').val();  
        var stage_amount_3  = $('#stage_amount_3').val();  
        var stage_remarks_3    = $('#stage_remarks_3').val();
        
        var stage_name_4    = $('#stage_name_4').val();  
        var stage_amount_4  = $('#stage_amount_4').val();  
        var stage_remarks_4    = $('#stage_remarks_4').val();
        
        
        var stage_name_41    = $('#stage_name_41').val();  
        var stage_amount_41  = $('#stage_amount_41').val();  
        var stage_remarks_41    = $('#stage_remarks_41').val();
        
        var stage_name_42    = $('#stage_name_42').val();  
        var stage_amount_42  = $('#stage_amount_42').val();  
        var stage_remarks_42    = $('#stage_remarks_42').val();
        
        var stage_name_5    = $('#stage_name_5').val();  
        var stage_amount_5  = $('#stage_amount_5').val();  
        var stage_remarks_5    = $('#stage_remarks_5').val();
        
        var CSRF_TOKEN = "{{csrf_token()}}";
        $.ajax({
            url:"{{url('crm/lead-payment-add')}}/"+lead_id,
            type:"POST",
            dataType:'json',
            data:{"_token": "{{ csrf_token() }}","lead_payment_info":lead_payment_info,"stage_name_1":stage_name_1,"stage_amount_1":stage_amount_1,"stage_remarks_1":stage_remarks_1 ,"stage_name_2":stage_name_2,"stage_amount_2":stage_amount_2,"stage_remarks_2":stage_remarks_2,"stage_name_22":stage_name_22,"stage_amount_22":stage_amount_22,"stage_remarks_22":stage_remarks_22,"stage_name_3":stage_name_3,"stage_amount_3":stage_amount_3,"stage_remarks_3":stage_remarks_3,"stage_name_4":stage_name_4,"stage_amount_4":stage_amount_4,"stage_remarks_4":stage_remarks_4,"stage_name_41":stage_name_41,"stage_amount_41":stage_amount_41,"stage_remarks_41":stage_remarks_41,"stage_name_42":stage_name_42,"stage_amount_42":stage_amount_42,"stage_remarks_42":stage_remarks_42,"stage_name_5":stage_name_5,"stage_amount_5":stage_amount_5,"stage_remarks_5":stage_remarks_5},
            success: function(data) {
                if(data.success){
                    title = "Success ! ";
                    msg   = data.success;  
                    location.reload(); 
                    $('.sk').click(); 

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
    
    $('.pay_edit').on('click',function(){
        $('#pay_dead').show();
    });
    
    $(".date").flatpickr({
            // maxDate : "today",
            // enableTime: true,
            dateFormat:"d-m-Y",
    });
    $('.datetimepickerakib').datetimepicker({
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
    $('.sub35').on('click',function(e){
        e.preventDefault();
        var lead_id = "{{ $lead->id }}";
        var pay_deadline    = $('#pay_deadline').val();
        var CSRF_TOKEN = "{{csrf_token()}}";
        $.ajax({
            url:"{{url('crm/pay_deadline_update')}}/"+lead_id,
            type:"POST",
            dataType:'json',
            data:{"_token": "{{ csrf_token() }}","pay_deadline":pay_deadline},
            success: function(data) {
                if(data.success){
                    title = "Success ! ";
                    msg   = data.success;
                    $('#payment_deadline').html(toJSDate(pay_deadline));
                    $('.sub35').html('<i class="ion-checkmark-round"></i> Saved');
                    $('#pay_dead').hide();
                    $('.sub35').html('Save');
                    $('.sk').click();
                    lead_info();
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


    function load_payment_note(){

       var url ="{{ url('crm/get-payment-note') }}/{{ $lead->id }}";

       $('#payment_notes').load(url); 
    }
    
    
    $('.surveyer').on('click',function(e){  
        e.preventDefault();  
        var lead_id = "{{ $lead->id }}";   
        var surveyer_id    = $('#surveyer_id option:selected').val();   
        var CSRF_TOKEN = "{{csrf_token()}}";
        $.ajax({
            url:"{{url('crm/surveyer-add')}}/"+lead_id,
            type:"POST",
            dataType:'json',
            data:{"_token": "{{ csrf_token() }}","surveyer_id":surveyer_id},
            success: function(data) {
                if(data.success){
                    title = "Success ! ";
                    msg   = data.success; 
                    location.reload();
                    $('#agrement_note').val('');
                    $('.sk').click();  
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
    
    
     $('.fca').on('click',function(e){  
        e.preventDefault();  
        var lead_id = "{{ $lead->id }}";   
        var fca_id    = $('#fca_id option:selected').val();   
        var CSRF_TOKEN = "{{csrf_token()}}";
        $.ajax({
            url:"{{url('crm/fca-add')}}/"+lead_id,
            type:"POST",
            dataType:'json',
            data:{"_token": "{{ csrf_token() }}","fca_id":fca_id},
            success: function(data) {
                if(data.success){
                    title = "Success ! ";
                    msg   = data.success; 
                    location.reload(); 
                    $('.sk').click();
 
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


     $('.payment_note').on('click',function(e){
        e.preventDefault();
        var lead_id = "{{ $lead->id }}"; 
        var note    = $('#note').val(); 
        var CSRF_TOKEN = "{{csrf_token()}}";
        $.ajax({
            url:"{{url('crm/payment-note-add')}}/"+lead_id,
            type:"POST",
            dataType:'json',
            data:{"_token": "{{ csrf_token() }}","note":note},
            success: function(data) {
                if(data.success){
                    title = "Success ! ";
                    msg   = data.success; 
                     //location.reload();
                    $('#note').val('');
                    $('.sk').click();
                   
                    load_payment_note();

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
    
    $('.agrement_note').on('click',function(e){ 
        e.preventDefault(); 
        var lead_id = "{{ $lead->id }}";   
        var note    = $('#agrement_note').val(); 
        var date    = $('#agrement_date').val();
        
        var checked =$('.agent_sent').prop("checked");
        //alert(checked);
        
        if(checked == true){
            var agrement_sent =1;
            //alert(agrement_sent);
        }else{
           var agrement_sent =0; 
            //alert(agrement_sent);
        }
        var CSRF_TOKEN = "{{csrf_token()}}";
        $.ajax({
            url:"{{url('crm/agrement-info-add')}}/"+lead_id,
            type:"POST",
            dataType:'json',
            data:{"_token": "{{ csrf_token() }}","note":note,"agrement_sent":agrement_sent,"date":date},
            success: function(data) {
                if(data.success){
                    title = "Success ! ";
                    msg   = data.success; 
                     location.reload();
                    $('#agrement_note').val('');
                    $('.sk').click();
                   
                    load_payment_note();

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
    
     $('.critical_info').on('click',function(e){ 
        e.preventDefault(); 
        $('.fa-deadline').addClass('fa-refresh fa-spin');
        var lead_id = "{{ $lead->id }}";   
        var note    = $('#critical_info').val(); 
        var date =$('#critical_date').val();
        var checked =$('.checked_status').prop("checked");  
        if(checked == true){
            var status =2;
            
        }else{
           var status =1; 
             
        }
        
        
        var CSRF_TOKEN = "{{csrf_token()}}";
        $.ajax({
            url:"{{url('crm/critical-info-add')}}/"+lead_id,
            type:"POST",
            dataType:'json',
            data:{"_token": "{{ csrf_token() }}","note":note,"date":date,"status":status},
            success: function(data) {
                if(data.success){
                    title = "Success ! ";
                    msg   = data.success; 
                    location.reload();
                    $('#critical_info').val('');
                    $('.sk').click(); 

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
</script>
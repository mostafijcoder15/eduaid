@extends('admin.layout.master')
 
@section('content')

<?php
	date_default_timezone_set("Asia/Dhaka");
?>



<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/dataTables.bootstrap4.min.css') }}">

<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/buttons.dataTables.min.css') }}">

<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/css/adv_search.css') }}">
<link rel="stylesheet" href="{{ asset('/css/jquery-ui.css') }}">
<!-- Bootstrap Date-Picker css -->
<link rel="stylesheet" href="{{ asset('/admin/assets/css/bootstrap-datetimepicker.css') }}" />
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/pretty-checkbox@3.0/dist/pretty-checkbox.min.css" />
<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-sweetalert/1.0.1/sweetalert.css" />

<style type="text/css">
  #rounded-corner tbody tr:hover td {
    background: #d0dafd !important;
}

#rounded-corner tbody tr:hover td {
    background: #d0dafd !important;
}

 #rounded-corner tbody td {
    /* background: #e8edff !important; */
    background: #e8edff !important;
    border-top: 1px solid #fff !important;
    color: #669 !important;
    padding: 8px !important;
}

#rounded-corner thead tr {
    font-weight: normal !important;
    font-size: 13px !important;
    color: #039 !important;
    background: #d0dafd !important;
    padding: 8px !important;
}

#rounded-corner tr {
    border-bottom: 4px solid #fff !important;
}

 .btn_excel {
        background-color: #0e7e77 !important;
        border-width: 1px !important;
        border-color: #0e7e77 !important;
        color: #fff !important;
       /*  border-radius: 30px !important; */
        padding: 0 15px 20px 15px !important;
        height: 28px;
    }

</style>
<script src="{{ asset('/admin/assets/js/moment-with-locales.min.js') }}"></script>

<!-- Bootstrap Datepicker js -->
<script type="text/javascript" src="{{ asset('/admin/assets/js/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('/admin/assets/js/bootstrap-datetimepicker.min.js') }}"></script>
<script src="{{ asset('/admin/assets/js/bootstrap-tagsinput.js') }}"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-sweetalert/1.0.1/sweetalert.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<div class="tab-list">
   <!-- Row Starts -->
    <div class="row">
      <div class="col-lg-12 p-0">
         <div class="main-header" style="margin-top: 0px;">
            <h4>{{ Auth::user()->name ?? 'Revinr CRM' }}</h4>
           {{--  <h4>Revinr CRM</h4> --}}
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
                        {{ $page_name }}
                     </a>
                  </li>
               </ul>
            </div>
         </div>
      </div>
    </div>
    <div class="alert alert-danger" id="alert" style="margin-top: 2%;display: none" role="alert">
       <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
       </button>
       <p style="color:#fff" id="msg"></p>
    </div>
    <div class="card">
      <div class="row">
        <div class="col-md-12">

          <div class="input-group" id="adv-search" style="width: auto">
            <input type="text" name="search" id="search_text" class="md-form-control autocomplete" placeholder="Search with Name and Email"/>
            <div class="input-group-btn">
              <div class="btn-group" role="group">
                <div class="dropdown dropdown-lg">
                  <button type="button" class="btn btn-default dropdown-toggle t1" data-toggle="dropdown" aria-expanded="true"></button>
                  <div class="dropdown-menu dropdown-menu-right t2" role="menu" style="min-width: 950px;">
                  <form id="filter_form" action="{{ url()->current() }}" method="GET"> 
                    <div class="row">
                      <div class="col-md-12" style="margin-top: 2%;margin-bottom: 2%">
                        <div class="col-md-12">
                          <div class="md-input-wrapper">
                            <input type="text" name="tags" id="tags" class="md-form-control" ><label>Tags </label>
                            <span class="md-line"></span>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                              <input type="text" name="from" id="from" class="md-form-control datetimepicker111" autocomplete="off">
                              <label>From </label>
                              <span class="md-line"></span>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                              <input type="text" name="to" id="to" class="md-form-control datetimepicker111" autocomplete="off">
                              <label>To </label>
                              <span class="md-line"></span>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                              <input type="text"  name="name" id="name" class="md-form-control" autocomplete="off">
                              <label>Name</label>
                              <span class="md-line"></span>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                              <input type="text" name="dob" id="dob" class="md-form-control datetimepicker111" autocomplete="off">
                              <label>DOB</label>
                              <span class="md-line"></span>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="md-input-wrapper"> 
                            <select class="md-form-control" name="age_range" id="age_range">
                              <option disabled="" selected="">Select</option>
                              <option value="0-17">0-17</option>
                              <option value="18-24">18-24</option>
                              <option value="25-32">25-32</option>
                              <option value="33-36">33-36</option>
                              <option value="37-39">37-39</option>
                              <option value="40-44">40-44</option>
                              <option value="45-55">45-55</option>
                              <option value="55+">55+</option> 
                            </select>
                              <label>Age Range</label>
                              <span class="md-line"></span>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                              <input type="text" name="email" id="email" class="md-form-control" autocomplete="off">
                              <label>Email</label>
                              <span class="md-line"></span>
                          </div>
                        </div>

                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                              <input type="text" name="phone" id="phone" class="md-form-control" autocomplete="off">
                              <label>Phone</label>
                              <span class="md-line"></span>
                          </div>
                        </div>

                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                              <input type="text" name="address" id="address" class="md-form-control" autocomplete="off">
                              <label>Address</label>
                              <span class="md-line"></span>
                          </div>
                        </div> 
                        
                        @if(Auth::user()->hasRole('Admin')) 
                         <div class="col-md-6">
                          <div class="md-input-wrapper">
                            <select class="md-form-control" name="user_id" id="user_id">
                              <option value="0">Select Assigned User</option>
                              @foreach($assigned_users->where('is_relation_office',0) as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                              @endforeach
                              <label>Assigned User</label>
                              <span class="md-line"></span>
                            </select>
                          </div>
                        </div>
                        
                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                            <select class="md-form-control" name="relation_id" id="relation_id">
                              <option value="0">Relation Officer</option>
                              @foreach($assigned_users->where('is_relation_office',1) as $user)
                                <option value="{{ $user->id }}" @if(Auth::user()->is_relation_office ==1)@if(Auth::id() == $user->id) {{ "selected" }} @endif @endif >{{ $user->name }}</option>
                              @endforeach
                              <label>Relation Officer</label>
                              <span class="md-line"></span>
                            </select>
                          </div>
                        </div>
                         @endif
                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                            <select class="md-form-control" name="source_id" id="source_id">
                              <option value="0">Select Source</option>
                              @foreach($lead_sources as $lead_source)
                                <option value="{{ $lead_source->id }}">{{ $lead_source->name }}</option>
                              @endforeach 
                              <span class="md-line"></span>
                            </select>
                             <label>Source </label>
                          </div>
                        </div> 
 
                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                            <select class="md-form-control" name="status_id" id="status_id">
                              <option value="0">Select Status</option>
                              <option value="1">Initiated</option>
                              <option value="2">Registered</option>
                              <option value="3">EOI</option>
                              <option value="4">Business Plan in Progress</option>
                              <option value="5">Business Plan Completed</option>
                              <option value="6">State Nomination Submitted</option>
                              <option value="7">Invitation/Nomination Received </option>
                              <option value="8">DHA</option>
                              <option value="15">Further Request Received</option>
                              <option value="16">Further Request Sent</option>
                              <option value="9">Finalized: Visa Granted</option>
                              <option value="10">Finalized: Visa Refused</option>
                              <option value="11">Settled</option>
                              <option value="12">Business Started</option>
                              <option value="13">Condition Fulfilled</option>
                              <option value="14">888 Lodged/132 Review</option>
                              
                              
                              <!--@foreach($statuses as $status)-->
                              <!--  <option value="{{ $status->id }}">{{ $status->name }}</option>-->
                              <!--@endforeach-->
                              <label>Status</label>
                              <span class="md-line"></span>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                            <select class="md-form-control" name="nationality" id="nationality">
                              <option value="0">Select Nationality </option>
                              @foreach($countries as $country)
                                <option value="{{ $country->id }}">{{ $country->country_name }}</option>
                              @endforeach 
                              <span class="md-line"></span>
                            </select>
                             <label>Nationality </label>
                          </div>
                        </div>

                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                              <input type="text" name="remarks" id="remarks" class="md-form-control" autocomplete="off">
                              <label>Remarks or Note</label>
                              <span class="md-line"></span>
                          </div>
                        </div> 
                         <div class="col-md-6">
                          <div class="md-input-wrapper">
                              <select name="priority" class="md-form-control" id="priority">
                                <option disabled="" selected="">Select Priority</option>
                                <option value="0">*</option>
                                <option value="1">**</option>
                                <option value="2">***</option>
                              </select>
                              <span class="md-line"></span>
                          </div>
                        </div> 

                       

                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                            <select class="md-form-control" name="srv_id" id="srv_id">
                              <option disabled="" selected="">Select Surveyer </option>
                              @foreach($surveyer as $row)
                                <option value="{{ $row->id }}">{{ $row->name }}</option>
                              @endforeach 
                              <span class="md-line"></span>
                            </select>
                             <label>Surveyer </label>
                          </div>
                        </div>

                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                            <select class="md-form-control" name="fca_id" id="fca_id">
                              <option disabled="" selected="">Select FCA </option>
                              @foreach($fca as $row)
                                <option value="{{ $row->id }}">{{ $row->name }}</option>
                              @endforeach 
                              <span class="md-line"></span>
                            </select>
                             <label>FCA </label>
                          </div>
                        </div>
                        
                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                              <input type="text" name="critical_date" id="critical_date" class="md-form-control datetimepicker111" autocomplete="off">
                              <label>Deadline </label>
                              <span class="md-line"></span>
                          </div>
                        </div>
                        
                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                            <select class="md-form-control" name="agrement_sent" id="agrement_sent">
                              <option disabled="" selected="">Select Agrement</option> 
                                <option value="1">Yes</option> 
                                <option value="0">No</option> 
                              <span class="md-line"></span>
                            </select>
                             <label>Agrement Sent </label>
                          </div>
                        </div>
                        {{-- <div class="col-md-6">
                          <div class="md-input-wrapper">
                            <select class="md-form-control" name="occupation_id" id="occupation_id">
                              <option value="0">Select Occupation</option>
                              @foreach($occupations as $occupation)
                                <option value="{{ $occupation->id }}">{{ $occupation->title }}</option>
                              @endforeach
                              <label>Occupation</label>
                              <span class="md-line"></span>
                            </select>
                          </div>
                        </div> --}}
                        {{-- <div class="col-md-6">
                          <div class="md-input-wrapper">
                              <input type="number" min="0" max="9.00" step=".5" value="0.00" name="ielts" id="ielts" class="md-form-control">
                              <label>IELTS!</label>
                              <span class="md-line"></span>
                          </div>
                        </div> --}}
                        {{-- <div class="col-md-6">
                          <div class="md-input-wrapper">
                              <input type="number" min="0" value="0.00" max="100" step=".5" name="score" id="score" class="md-form-control">
                              <label>Score!</label>
                              <span class="md-line"></span>
                          </div>
                        </div> --}}
                        <div class="col-md-12" style="margin-bottom: 2%">
                          <div class="md-input-wrapper">
                            <label class="text-center" style="color:#000;text-transform: uppercase;font-size: 14px;font-weight: bold; text-decoration-line: underline; text-decoration-style: solid">Service</label>
                            <span class="md-line"></span>
                          </div>
                        </div>
                        <div class="col-md-12">
                          <div class="md-input-wrapper">
                            <select name="country_id" id="country_id" class="md-form-control" >
                              <option value="0">Select A Country</option>
                              @foreach($service_countries as $service_country)
                                <option value="{{ $service_country->id }}">{{ $service_country->country_name }}</option>
                              @endforeach
                            </select>
                            <label>Destination Country</label>
                            <span class="md-line"></span>
                          </div>
                        </div>


                        {{-- <div class="col-md-6 ser" style="display:none">
                          <div class="md-input-wrapper">
                            <select name="service_id" id="service_id" class="md-form-control">
                              
                            </select>
                            <label>Service *</label>
                            <span class="md-line"></span>
                          </div>
                        </div>
                        <div class="col-md-6 sub" style="display:none">
                          <div class="md-input-wrapper">
                            <select name="sub_group" id="sub_group" class="md-form-control">
                              
                            </select>
                            <label>Sub Group *</label>
                            <span class="md-line"></span>
                          </div>
                        </div> --}}

                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                            <select name="service_id" id="service_id" class="md-form-control" >
                              <option disabled selected>Select A Service</option> 
                                <option value="1">Business </option>
                                <option value="2">Skilled</option> 
                            </select>
                            <label>Service</label>
                            <span class="md-line"></span>
                          </div>
                        </div>

                        <div class="business_div" style="display: none;">

                          <div class="col-md-6">
                          <div class="md-input-wrapper">

                            <select name="business_exp" id="business_exp" class="md-form-control" >
                              <option disabled selected value="0">Business Experience</option> 
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                                <option value="6">6</option>
                                <option value="7">7</option>
                                <option value="8">8</option>
                                <option value="9">9</option>
                                <option value="10">10</option>
                                <option value="11">11</option>
                                <option value="12">12</option>
                                <option value="13">13</option>
                                <option value="14">14</option>
                                <option value="15">15</option>
                                <option value="16">16</option>
                                <option value="17">17</option>
                                <option value="18">18</option>
                                <option value="19">19</option>
                                <option value="20">20</option>  
                            </select>
                            <label></label>
                            <span class="md-line"></span>
                          </div>
                        </div> 
                        
                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                              {{-- <input type="text" name="business_turnover" id="business_turnover" class="md-form-control" autocomplete="off"> --}}
                              <select name="business_turnover" id="business_turnover" class="md-form-control" >
                              <option disabled selected>Business Turnover (AUD MILLION)</option> 
                                <option value="0.75">Less than 0.75M</option>
                                <option value="0.751">At least 0.75M</option>
                                <option value="1.25">At least 1.25M</option>
                                <option value="1.75">At Least 1.75M</option>
                                <option value="2.25">At Least 2.25M</option> 
                            </select>
                              <label></label>
                              <span class="md-line"></span> 
                          </div>
                        </div>

                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                            <select name="total_asset" id="total_asset" class="md-form-control" >
                              <option disabled selected>Total Asset (AUD MILLION)</option> 
                                <option value="1.25">Less than 1.25M</option>
                                <option value="1.251">At least 1.25M</option>
                                <option value="1.75">At least 1.75M</option>
                                <option value="2.25">At least 2.25M</option>
                                <option value="2.75">At least 2.75M</option> 
                            </select>
                              {{-- <input type="text" name="total_asset" id="total_asset" class="md-form-control" autocomplete="off"> --}}
                              <label>Total Asset</label>
                              <span class="md-line"></span>
                          </div>
                        </div> 

                        <div class="col-md-6">
                          <div class="md-input-wrapper"> 
                              <select name="preferred_state" id="preferred_state" class="md-form-control" >
                              <option disabled selected value="0">Select Preferred State</option>
                              @foreach($preferred_states as $row) 
                                <option value="{{ $row->id }}">{{ $row->name }} </option>
                                
                              @endforeach
                            </select>
                              <label></label>
                              <span class="md-line"></span>
                          </div>
                        </div>

                        {{-- <div class="col-md-6">
                          <div class="md-input-wrapper">
                            <input type="text" name="business_owner" id="business_owner" class="md-form-control" autocomplete="off"> 
                            <label>Business Ownership</label>
                            <span class="md-line"></span>
                          </div>
                        </div> --}}

                        
                          
                        </div>

                        <div class="skilled_div" style="display: none;">

                         <div class="col-md-6">
                          <div class="md-input-wrapper"> 
                            <select name="highest_edu" id="highest_edu" class="md-form-control">
                              <option disabled selected>Highest Education Level</option>  
                                <option value="3">Doctorate</option>
                                <option value="4">Masters</option>
                                <option value="2">At least A Bachelor Degree</option>
                                <option value="1">Diploma or Trade</option> 
                            </select>
                              <label></label>
                              <span class="md-line"></span>
                          </div>
                        </div> 

                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                            <select class="md-form-control" name="skill_occupation_id" id="skill_occupation_id">
                              <option value="0">Select Occupation</option>
                              @foreach($occupations as $occupation)
                                <option value="{{ $occupation->id }}">{{ $occupation->title }}</option>
                              @endforeach 
                            </select>
                            <label></label>
                              <span class="md-line"></span>
                          </div>
                        </div> 

                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                            <select class="md-form-control" name="eng_proficiency" id="eng_proficiency"> 
                              <option disabled="" selected="">English Proficiency</option>
                              <option value="N/A">N/A</option>
                              <option value="4.5">4.5</option>
                              <option value="5">5</option>
                              <option value="5.5">5.5</option>
                              <option value="6">6</option>
                              <option value="6.5">6.5</option>
                              <option value="7">7</option>
                              <option value="7.5">7.5</option>
                              <option value="8">8</option>
                              <option value="8.5">8.5</option>
                              <option value="9">9</option> 
                            </select>
                            <label></label>
                              <span class="md-line"></span>
                          </div>
                        </div> 
                        <div class="col-md-6">
                          <div class="md-input-wrapper"> 
                              <input type="number" min="0" value="0.00" max="100" step=".5" name="skill_score" id="skill_score" class="md-form-control">
                              <label>Score!</label>
                              <span class="md-line"></span>
                          </div>
                        </div>

                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                            
                            <select class="md-form-control" name="work_exp" id="work_exp">
                              <option selected="" disabled="">Work Experience</option>
                              <option value="1">1</option>
                              <option value="2">2</option>
                              <option value="3">3</option>
                              <option value="4">4</option>
                              <option value="5">5</option>
                              <option value="6">6</option>
                              <option value="7">7</option>
                              <option value="8">8</option>
                              <option value="9">9</option>
                              <option value="10">10</option>
                              <option value="11">11</option>
                              <option value="12">12</option>
                              <option value="13">13</option>
                              <option value="14">14</option>
                              <option value="15">15</option>
                              <option value="16">16</option>
                              <option value="17">17</option>
                              <option value="18">18</option>
                              <option value="19">19</option>
                              <option value="20">20</option>  
                            </select>
                            <label></label>
                              <span class="md-line"></span>
                          </div>
                        </div>
                          
                        </div>
                        <div class="col-md-12" style="margin-top: 2%">
                          <button type="submit" class="btn btn-primary search2 f-right"><span class="icofont icofont-search" aria-hidden="true"></span></button>
                        </div>
                      </div>
                    </div>
                  </form>
                  </div>
                </div>
                <button type="button" class="btn btn-primary search1"><span class="icofont icofont-search" aria-hidden="true"></span></button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-sm-12">
         <div class="card">
            <div class="card-header">
              <div class="col-md-12">
                <div class="row d-flex">
                  <div class="col-md-8">
                    <h5 class="card-header-text">{{ $page_name }}</h5>
                  </div>
                  <div class="col-md-2 text-right" style="margin-right: -60px;">
                      @php
                          $currentURL = \Request::fullUrl();
                          $parameters = [];
                          $parameters = (explode("?",$currentURL));

                            if(isset($parameters[1]) != null){
                                $param = $parameters[1];
                            }else{
                                $param ='';
                            } 
                        @endphp
                    <!--<form action="{{ route('lead-list-export',$param) }}" method="POST"> -->
                        <a class="p-2 badge badge-primary font-weight-bold text-uppercase" href="{{ route('lead-list-export',$param) }}" style="background: none;"><span class="btn btn-md btn_excel"><i class="fa fa-cloud-download excel_icon" aria-hidden="true"></i> <span style="text-transform: capitalize !important;"> Export</span></span></a> 
                    <!--</form>-->
                   
                  </div>
                  @if(Auth::user()->is_relation_office !=1)
                  <div class="col-md-2" style="margin-right: -60px;">
                     <a href="{{ url('crm/lead/create') }}" class="btn btn-primary waves-effect waves-light pull-right cus" data-toggle="tooltip" data-placement="top" title="" data-original-title="Add Lead">Add Lead
                    </a>
                  </div>
                  @endif
                </div>
              </div>  
            </div>
            
            <div class="card-block button-list notifications" style="display: none">
               <a href="#!" class="btn btn-success waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>


               <a href="#!" class="btn btn-warning waves-effect" data-type="warning">Warning</a>


               <a href="#!" class="btn btn-danger waves-effect d1" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>

            </div>
            <div class="card-block" id="rounded-corner">
               @if ($message = Session::get('success'))
                  <div class="alert alert-success" style="margin-top: 2%" role="alert">
                     <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                     </button>
                     <p style="color:#fff">{{ $message }}</p>
                  </div>
               @endif
               {{-- <table id="search-table" class="table dt-responsive table-striped table-bordered nowrap" style="margin-top:2%"> --}}

                 <div class="col-md-12 d-flex">
                  <div class="col-md-2">
                    <button id="delete_btn_div" type="button" class="btn btn-danger quick-report submit_button d-none">Delete</button>
                  </div>
                  @if(Auth::user()->hasRole('Admin'))  
                  <div class="col-md-3 d-none" id="user_div">
                    <div class="md-input-wrapper">
                        <select class="form-control p-5" name="user_id" id="user_id_update">
                          <option value="0">Select Assigned User</option>
                          @foreach($assigned_users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                          @endforeach
                          <label>Assigned User</label>
                          <span class="md-line"></span>
                        </select>
                      </div>
                  </div>
                  @endif
                  <div class="col-md-4"></div>
                  
                </div>
               <table id="search-table" class="table" style="margin-top:5%">
                  <thead>
                    <tr class="text-center">
                        <th class="text-center" colspan="3">
                           <h5>Total Results : {{ $leads->total() }} </h5>
                         </th>
                      </tr>
                     <tr>
                        <th style="width: 3%;">
                            <div class="pretty p-default p-curve m-0">
                                <input type="checkbox" class="check-all" />
                                <div class="state p-success">
                                    <label></label>
                                </div>
                            </div>
                        </th>
                        <th class="text-center">SL.</th>
                        <th class="text-left">Name</th>
                        <th class="text-left">Phone</th>
                        <th class="text-left">Source</th>
                        <th class="text-left">Service</th>
                        <th class="text-left">Assigned User</th>
                        {{-- @if(Auth::id()==1)
                           <th class="text-center">Created By</th>
                        @endif --}}
                        <th class="text-left">Created At</th>
                        <th class="text-left">Status</th>
                        <th class="text-center">Action</th>
                     </tr>
                  </thead>
                  <tbody>
                     @foreach($leads as $i=>$row)
                        
                        <tr>
                          <td>
                            <div class="pretty p-default p-curve m-0" title="{{$row->id}}">
                                <input type="checkbox" class="check-single-new" value="{{$row->id}}"/>
                                <div class="state p-success">
                                        <label></label>
                                </div>
                            </div>
                          </td>
                          <td style="font-size:12px">
                            
                            {{ $page_sl->sl($i) }}
                          </td>
                          <td style="font-size:12px">
                              <a href="{{ url('crm/lead-details') }}/{{ $row->slug }}" style="text-decoration: none;cursor: pointer;">
                                {{ $row->first_name }} {{ $row->last_name }}
                              </a>
                          </td>
                          
                          <td style="font-size:12px">
                            {{ $row->phone }}
                          </td>
                          
                          <td style="font-size:12px">
                              {{ @$row->source->name }}
                          </td>

                          <td style="font-size:12px">

                            @php
                              $lead_service_id =App\Model\Lead_service::where(
                                'lead_id',$row->id
                              )->pluck('service_id')->toArray();

                              $service =App\Model\Service::whereIn(
                                'id',$lead_service_id
                              )->select('id','name')->first();
                            @endphp
                            @if ($service)
                              {{ $service->name ?? '' }} 
                            @endif 
                          </td>
                          <td style="font-size:12px">
                           {{ @$row->assigned_user->name ?? 'N/A'}} 
                          </td>
                          {{-- @if(Auth::id()==1)
                            <td style="font-size:12px">
                               {{ @$row->user->name }}
                            </td>
                          @endif --}}
                          <td style="font-size:12px">
                            {{ date('d/m/y',strtotime($row->created_at)) }}
                          </td>
                          <td style="font-size:12px">  
                             @php 
                                $lead_status =\App\Model\Lead_status::where('id',$row->status_id)->first(); 
                             @endphp
                             
                              {{ $lead_status->name ?? 'N/A' }} 
                              
                          </td>
                          <td class="text-center">
                            <a class="btn badge badge-pill badge-info waves-effect waves-light" style="font-size:12px; padding: 5px 7px;" href="{{ route('lead-edit', $row->id) }}">Edit</a>
                            @if(Auth::user()->hasRole('Admin'))
                              {!! Form::open(['method' => 'DELETE','url' => ['crm/lead-delete/'. $row->id],'style'=>'display:inline']) !!}
                                  {!! Form::submit('Delete', ['class' => 'btn badge badge-pill badge-danger waves-effect waves-light','style'=>'font-size:12px; padding: 5px; margin-left:3px;']) !!}
                              {!! Form::close() !!}
                              @endif
                          </td>
                        </tr>
                     @endforeach
                  </tbody>
               </table>
               <div class="pagination">
                  {{ $leads->appends(request()->input())->links() }}
              </div>
            </div>
         </div>
      </div>
    </div>
</div>

@push('styles')
<style type="text/css" media="screen">
  .pagination {
    display: inline-flex;
  } 
  .pagination li{
    padding: 3px 7px;
  }
  .pagination li.active{
    background: #00a8ff; 
    color: #fff;
    border-radius: 3px;
  }
 

ul.pagination li {
    display: inline;
    font-size: 12px;
    font-weight: bold;
}

 ul.pagination li a {
    color: black;
    padding: 3px 11px;
    text-decoration: none;
    transition: background-color .3s;
    border: 1px solid #eceff4;
    /* border-radius: 50%; */
    border-radius: unset;
    margin: 5px;
    margin: unset;
}

ul.pagination li.disabled {
    color: #a9a9a9;
    padding: 10px 15px;
    border: 1px solid #eceff4;
    border-radius: 50%;
    margin: 4px;
    cursor: default;
}

ul.pagination li.active, ul.pagination li.disabled {
    border-radius: unset;
    margin: unset;
    padding: 3px 11px;
}

ul.pagination li span {
    cursor: default;
    color: black;
}



  #advanced-table_wrapper{
      margin-top: 2%;
  }
  .alert alert-success p{
      color:#fff;
  }
  .switchery-small small{
        background-color: rgb(255, 255, 255) !important;
  }
  .cus{
   	margin-left:85%;
  }
  .dt-buttons{
   	margin-left:71%;
  }
  #adv-search .md-line{
    display: none !important;
  }
  
  .autocomplete-suggestions { border: 1px solid #999; background: #FFF; overflow: auto; }
  .autocomplete-suggestion { padding: 2px 5px; white-space: nowrap; overflow: hidden; }
  .autocomplete-selected { background: #F0F0F0; }
  .autocomplete-suggestions strong { font-weight: normal; color: #3399FF; }
  .autocomplete-group { padding: 2px 5px; }
  .autocomplete-group strong { display: block; border-bottom: 1px solid #000; }
  .page-item.active .page-link, .page-item.active .page-link:focus, .page-item.active .page-link:hover {
    z-index: 1;
  }
  .ui-menu-divider .ui-widget-content{
    display: none !important;
  }    
</style>
@endpush
@push('js')


    <script type="text/javascript">  
      
      $(document).ready(function(){
        $('.ui-menu-divider').hide();
        $('.dropdown-menu').click(function(event){
           event.stopPropagation();
        });
        advance = $('#advanced-table').DataTable( {
          dom: 'Bfrtip',
          buttons: [
              'copy', 'csv', 'excel', 'pdf', 'print'
          ]
        });
        $("div.dt-buttons").css("float", "");
        $('.dt-buttons').addClass("pull-right");
      });
      var countries = [
        @foreach($leads as $lead)
          { value: '{{ $lead->first_name }}' },
          { value: '{{ $lead->last_name }}' },
          { value: '{{ $lead->email }}' },
          { value: '{{ $lead->city }}' },
          { value: '{{ $lead->zip }}' },
          { value: '{{ $lead->address }}' },
          { value: '{{ $lead->reference }}' },
          { value: '{{ $lead->highest_edu }}' },
          { value: '{{ $lead->company }}' },
        @endforeach
      ];
      $('.autocomplete').autocomplete({
          source: countries
      });
      var val=$('.ui-menu-divider .ui-widget-content div').html();
      if(val == ''){
        $('.ui-menu-divider .ui-widget-content div').hide();
      }
      $('.search1').on('click',function(e){
        e.preventDefault();
        var search_text = $( '#search_text' ).val();
        var CSRF_TOKEN = "{{csrf_token()}}";
        $.ajax({
            url:"{{url('crm/search_lead')}}",
            type:"POST",
            dataType:'html',
            data:{"_token": "{{ csrf_token() }}","search_text":search_text},
            success: function(data) {
              console.log($('#search-table').html());
              $('#search-table').html('');
              $('#search-table').html(data);
              $('.pagination').hide();
              if(data.success){
              } else if(data.error) {
              }
            },
            error: function(e) {
              var obj = $.parseJSON(e.responseText);
              var err_msg='';
              $.each(obj,function (i,error){
                  err_msg+= error +"<br>";
              });
            }
        });
      });
      
      $(".date").flatpickr({
                 maxDate : "today",
                // enableTime: true,
                dateFormat:"d-m-Y",
        });
      
      $('.datetimepicker111').datepicker({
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
      $('.search2').on('click',function(){
        $('.dropdown').removeClass('open');
      });
      $('document').ready(function(){

        $('#service_id').on('change', function(){
          var service =$(this).val();
          console.log(service);

          if(service ==1){
            $('.business_div').attr('style', 'display:block');
            $('.skilled_div').attr('style', 'display:none');

          }else if(service ==2){
            $('.skilled_div').attr('style', 'display:block');
             $('.business_div').attr('style', 'display:none');
          }else{
            $('.business_div').attr('style', 'display:none');
            $('.skilled_div').attr('style', 'display:none');
          } 
        });
        // $('#country_id').on('change',function(){
        //   var country_id = $(this).val();
        //   var url ="{{ url('crm/get_service_by_country') }}/"+country_id;
        //   $.get(url, function(data) {
        //     $('#service_id').append(data);
        //   });
        //   $('.ser').show();
        // });
        // $('#service_id').on('change',function(){
        //   var service_id = $(this).val();
        //   var url ="{{ url('crm/get_sub_group_by_service') }}/"+service_id;
        //   $.get(url, function(data) {
        //     $('#sub_group').append(data);
        //   });
        //   $('.sub').show();
        // });
      });


      $('.search222').on('click',function(e){
        e.preventDefault();
        // var search_text   = $('#search_text').val(); 
        var from          = $('#from').val();
        var to            = $('#to').val();
        var name          = $('#name').val();
         
        var dob           = $('#dob').val();
        var age_range     = $('#age_range').val();
        var email         = $('#email').val();
        var phone         = $('#phone').val();
        var address       = $('#address').val();
        
        var user_id       = $('#user_id').val(); 
        var source_id     = $('#source_id').val();
        var status_id     = $('#status_id').val();
        var nationality   = $('#nationality').val();
        // var occupation_id = $('#occupation_id').val();
        // var ielts         = $('#ielts').val();
        // var score         = $('#score').val();
        // var country_id    = $('#country_id').val(); 
        // var service_id = $('#service_id').val();
        var relation_id = $('#relation_id').val();
        //var priority      = $('#priority').val();
        // var service_id    = 0;
        // var sub_group     = 0;
        //var tags          = $('#tags').val();

        // if(service_id ==1){ // Business
          // var business_exp  = $('#business_exp').val();
          // //var business_owner = $('#business_owner').val();
          // var business_turnover  = $('#business_turnover').val();
        var remarks       = $('#remarks').val(); 
        var srv_id = $('#srv_id').val();
          // var total_asset   = $('#total_asset').val();
          // var preferred_state = $('#preferred_state').val(); 
        // }

        // if(service_id ==2){ // skilled
          // var highest_edu   = $('#highest_edu').val();
          // var skill_occupation_id = $('#skill_occupation_id').val();
          // var eng_proficiency = $('#eng_proficiency').val();
          // var skill_score = $('#skill_score').val();
          // var work_exp = $('#work_exp').val(); 
          // var fca_id = $('#fca_id').val();
          
          //var surveyer_id = $('#surveyer_id').val();


        // }

        //console.log('form: '+from);
        // if(country_id !=0){
        //   service_id      = $('#service_id').val();
        // }
        // if(service_id !=0){
        //   sub_group       = $('#sub_group').val();
        // }
         // console.log('form: '+from+'-to: '+to+'-name: '+name+'-dob: '+dob+'-age_range: '+age_range+'-email: '+email+'-phone: '+phone+'-address: '+address+'-user_id: '+user_id+'-business_exp: '+business_exp+'-business_turnover: '+business_turnover+'-remarks: '+remarks+'-total_asset: '+total_asset+'-preferred_state: '+preferred_state+'-highest_edu: '+highest_edu+'-skill_occupation_id: '+skill_occupation_id+'-eng_proficiency: '+eng_proficiency+'-work_exp: '+work_exp+'-skill_score: '+skill_score+'-source: '+source_id+'-status: '+status_id+'-nation: '+nationality+'-service: '+service_id+'-srv_id: '+srv_id+'-fca: '+fca_id+'-tags: '+tags);

         console.log('form: '+from+'-to: '+to+ '-name:'+name+'-dob: '+dob+'-age_range: '+age_range+'-email: '+email+'-phone: '+phone+'-address: '+address+'-user_id: '+user_id+'-relation: '+relation_id+'-source: '+source_id+'-status: '+status_id+'-nation: '+nationality+'-remarks: '+remarks+'-srv_id: '+srv_id);

        // if(from == '' && to == '' && source_id == 0 && status_id == 0 && nationality == 0 && occupation_id == 0 && ielts == 0.00 && score ==0.00 && service_id==0 && sub_group==0 && tags ==''){

         // if(from == null || from == '', to == null || to == '', source_id == null || source_id == 0, nationality == null || nationality == 0, name =='' || name == null, dob ==''  || dob == null,  age_range ==''  || age_range == null, email ==null || email =='',tags ==null || tags =='', phone ==null || phone =='', source_id ==null || source_id =='', status_id ==null ||  status_id =='', country_id ==null || country_id =='', service_id ==null || service_id =='', user_id ==null || user_id =='', business_exp ==null || business_exp =='', business_owner ==null || business_owner =='', business_turnover ==null || business_turnover =='', remarks ==null || remarks =='', total_asset ==null || total_asset =='',  preferred_state ==null || preferred_state =='', highest_edu ==null || highest_edu =='', skill_occupation_id ==null || skill_occupation_id =='', eng_proficiency ==null || eng_proficiency =='', work_exp ==null || work_exp =='', skill_score ==null || skill_score =='' || priority ==''){ 

          // if(from == null , to == null , source_id == null , nationality == null ,name == null,  dob == null,  age_range == null, email ==null,tags ==null, phone ==null, source_id ==null, status_id ==null, country_id ==null, service_id ==null, user_id ==null, relation_id==null, business_exp ==null, business_turnover ==null, remarks ==null , total_asset ==null,  preferred_state ==null, highest_edu ==null, skill_occupation_id ==null, eng_proficiency ==null, work_exp ==null, skill_score ==null, fca_id ==null,srv_id ==null){


          if(from == null , to == null ,name == null , dob == null, age_range == null, email ==null, phone ==null, address==null, user_id ==null, relation_id==null, source_id == null, status_id ==null,nationality == null, remarks ==null, srv_id == null){
          $('#alert').show();
          $('#msg').html('<h5 class="text-center">Please Select OR Type Something To Search</h5>');
        } else {
          $.ajax({
            url:"{{url('crm/search_lead_advanced')}}",
            type:"POST",
            dataType:'html',
            // data:{"_token": "","search_text":search_text,"from":from,"to":to,"name":name,"dob":dob,"age_range":age_range,"email":email,"phone":phone,"source_id":source_id,"status_id":status_id,"nationality":nationality,"country_id":country_id,"service_id":service_id,"user_id":user_id,"relation_id":relation_id,"business_exp":business_exp,"business_turnover":business_turnover,"remarks":remarks,"total_asset":total_asset,"preferred_state":preferred_state,"highest_edu":highest_edu,"skill_occupation_id":skill_occupation_id,"eng_proficiency":eng_proficiency,"work_exp":work_exp,"skill_score":skill_score,"priority":priority,"fca_id":fca_id,"srv_id":srv_id,'tags':tags},

            data:{"_token": "{{ csrf_token() }}","from":from,"to":to,"name":name,"dob":dob,"age_range":age_range,"email":email,"address":address,"relation_id":relation_id,"source_id":source_id,"nationality":nationality,"remarks":remarks,"srv_id":srv_id},
            success: function(data) {
              console.log(data)
              $('#alert').hide();
              $('#msg').html('');
              $('#search-table').html('');
              $('#search-table').html(data);
              $('.pagination').css('display','none');
            },
            error: function(e) {
              var obj = $.parseJSON(e.responseText);
              var err_msg='';
              $.each(obj,function (i,error){
                  err_msg+= error +"<br>";
              });
            }
          });
        }
        
      });

    $(function(){

        $('.check-all').on('change', function(){
          $('.check-single-new').prop('checked', $(this).prop('checked'));
          if($(this).prop("checked") == true){
              $('.check-form').removeClass('d-none');
          }else if($(this).prop("checked") == false){
              $('.check-form').addClass('d-none');
          }
        });

          var delete_url=null;
          $('.check-single-new,.check-all').on('change', function(){

              var selected=0;
              $('.check-single-new').each(function(){

                  if($(this).prop("checked")) ++selected;
                  //console.log(selected); 
              });

              if(selected){
                  $('#delete_btn_div').removeClass('d-none'); 
                   $('#user_div').removeClass('d-none');
              } 
              else {
                  $('#delete_btn_div').addClass('d-none'); 
                   $('#user_div').addClass('d-none');
              }

              var checkbox_ids=[];

              $('.check-single-new').each(function(){

                  var id=$(this).val();
                  var status=0;

                  if($(this).prop('checked')) status=1;

                  checkbox_ids.push({
                      id: id,
                      status: status
                  });

              });
              checked_ids=[];
              checkbox_ids.filter(function (el) {
                if (el.status) {
                  checked_ids.push(el.id);
                  
                }
              });   
              
             delete_url="{{ route('lead-checked-list-delete') }}?lead_list_id="+checked_ids;
             });


            $('#delete_btn_div').click(function (e) {
              e.preventDefault(); 
              swal({
                  title: "Are you sure?",
                  text: "You want to deleted!",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonClass: "btn-danger",
                  confirmButtonText: "Yes",
                  cancelButtonText: "No",
                  closeOnConfirm: false,
                  closeOnCancel: false
              });
              $('button.confirm').on('click', function () {
                  $.get(delete_url)
                  .done(function(res){
                      swal("Deleted!", "Your data has been deleted.", "success");
                      location.reload();
                  })
                  .fail(function(res){
                      swal("Cancelled", "Your data is safe :)", "error");
                      location.reload();
                  });
              });
          });
          
          
          $('#user_id_update').on('change', function(){ 
                var user_id = $(this).find('option:selected').val();   
                
                var selected_url = "{{ route('lead-checked-list-user-update') }}?lead_list_id="+checked_ids+"&user_id="+user_id;  
                
                swal({
                  title: "Are you sure?",
                  text: "You want to chage assigned user!",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonClass: "btn-danger",
                  confirmButtonText: "Yes",
                  cancelButtonText: "No",
                  closeOnConfirm: false,
                  closeOnCancel: false
              });
              $('button.confirm').on('click', function () {
                  $.get(selected_url)
                  .done(function(res){
                      console.log(res);
                      swal("Updated!", "Your data has been updated.", "success");
                      location.reload();
                  })
                  .fail(function(res){
                      swal("Cancelled", "Your data is safe :)", "error");
                      location.reload();
                  });
              });
                
         });


      });
    </script>
@endpush
@endsection
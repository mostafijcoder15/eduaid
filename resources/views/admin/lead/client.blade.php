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
<script src="{{ asset('/admin/assets/js/moment-with-locales.min.js') }}"></script>

<!-- Bootstrap Datepicker js -->
<script type="text/javascript" src="{{ asset('/admin/assets/js/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('/admin/assets/js/bootstrap-datetimepicker.min.js') }}"></script>
<script src="{{ asset('/admin/assets/js/bootstrap-tagsinput.js') }}"></script>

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
            <input type="text" name="search" id="search_text" class="md-form-control autocomplete" placeholder="Search"/>
            <div class="input-group-btn">
              <div class="btn-group" role="group">
                <div class="dropdown dropdown-lg">
                  <button type="button" class="btn btn-default dropdown-toggle t1" data-toggle="dropdown" aria-expanded="true"></button>
                  <div class="dropdown-menu dropdown-menu-right t2" role="menu" style="min-width: 950px;">
                    <div class="row">
                      <div class="col-md-12" style="margin-top: 2%;margin-bottom: 2%">
                        <div class="col-md-12">
                          <div class="md-input-wrapper">
                            <input type="text" name="tags" id="tags" class="md-form-control" ><label>Tags</label>
                            <span class="md-line"></span>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                              <input type="text" name="from" id="from" class="md-form-control datetimepicker111">
                              <label>From</label>
                              <span class="md-line"></span>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                              <input type="text" name="to" id="to" class="md-form-control datetimepicker111">
                              <label>To</label>
                              <span class="md-line"></span>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                            <select class="md-form-control" name="source_id" id="source_id">
                              <option value="0">Select Source</option>
                              @foreach($lead_sources as $lead_source)
                                <option value="{{ $lead_source->id }}">{{ $lead_source->name }}</option>
                              @endforeach
                              <label>Source</label>
                              <span class="md-line"></span>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                            <select class="md-form-control" name="status_id" id="status_id">
                              <option value="0">Select Status</option>
                              @foreach($statuses as $status)
                                <option value="{{ $status->id }}">{{ $status->name }}</option>
                              @endforeach
                              <label>Status</label>
                              <span class="md-line"></span>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                            <select class="md-form-control" name="nationality" id="nationality">
                              <option value="0">Select Nationality</option>
                              @foreach($countries as $country)
                                <option value="{{ $country->id }}">{{ $country->country_name }}</option>
                              @endforeach
                              <label>Nationality</label>
                              <span class="md-line"></span>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                            <select class="md-form-control" name="occupation_id" id="occupation_id">
                              <option value="0">Select Occupation</option>
                              @foreach($occupations as $occupation)
                                <option value="{{ $occupation->id }}">{{ $occupation->name }}</option>
                              @endforeach
                              <label>Occupation</label>
                              <span class="md-line"></span>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                              <input type="number" min="0" max="9.00" step=".5" value="0.00" name="ielts" id="ielts" class="md-form-control">
                              <label>IELTS</label>
                              <span class="md-line"></span>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="md-input-wrapper">
                              <input type="number" min="0" value="0.00" max="100" step=".5" name="score" id="score" class="md-form-control">
                              <label>Score</label>
                              <span class="md-line"></span>
                          </div>
                        </div>
                        <div class="col-md-12" style="margin-bottom: 2%">
                          <div class="md-input-wrapper">
                            <label class="text-center" style="color:#000;text-transform: uppercase;font-size: 14px;font-weight: bold">Service</label>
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
                            <label>Country *</label>
                            <span class="md-line"></span>
                          </div>
                        </div>
                        <div class="col-md-6 ser" style="display:none">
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
                        </div>
                        <div class="col-md-12" style="margin-top: 2%">
                          <button type="submit" class="btn btn-primary search2 f-right"><span class="icofont icofont-search" aria-hidden="true"></span></button>
                        </div>
                      </div>
                    </div>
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
               <h5 class="card-header-text">{{ $page_name }}</h5>
               <a href="{{ url('crm/lead/create') }}" class="btn btn-primary waves-effect waves-light pull-right cus" data-toggle="tooltip" data-placement="top" title="" data-original-title="Add Lead">Add Lead
               </a>
            </div>
            
            <div class="card-block button-list notifications" style="display: none">
               <a href="#!" class="btn btn-success waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>


               <a href="#!" class="btn btn-warning waves-effect" data-type="warning">Warning</a>


               <a href="#!" class="btn btn-danger waves-effect d1" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>

            </div>
            <div class="card-block">
               @if ($message = Session::get('success'))
                  <div class="alert alert-success" style="margin-top: 2%" role="alert">
                     <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                     </button>
                     <p style="color:#fff">{{ $message }}</p>
                  </div>
               @endif
               <table id="advanced-table" class="table dt-responsive table-striped table-bordered nowrap" style="margin-top:2%">
                  <thead>
                     <tr>
                        <th class="text-center">SL.</th>
                        <th class="text-center">Name</th>
                        <th class="text-center">Phone</th>
                        <th class="text-center">Source</th>
                        <th class="text-center">Assigned User</th>
                        @if(Auth::id()==1)
                           <th class="text-center">Created By</th>
                        @endif
                        <th class="text-center">Created At</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Action</th>
                     </tr>
                  </thead>
                  <tbody>
                     @foreach($leads as $i=>$row)
                        
                        <tr>
                          <td style="font-size:12px">
                            {{ ++$i }}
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
                           {{ @$row->assigned_user->name }} 
                          </td>
                          @if(Auth::id()==1)
                            <td style="font-size:12px">
                               {{ @$row->user->name }}
                            </td>
                          @endif
                          <td style="font-size:12px">
                            {{ date('d/m/y',strtotime($row->created_at)) }}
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
                            {{--{{ $row->status?$row->status->name:'N/A' }}--}}
                          </td>
                          <td>
                            <a class="btn btn-primary waves-effect waves-light" style="font-size:12px" href="{{ route('lead-edit', $row->id) }}">Edit</a>
                              {!! Form::open(['method' => 'DELETE','url' => ['crm/lead-delete/'. $row->id],'style'=>'display:inline']) !!}
                                  {!! Form::submit('Delete', ['class' => 'btn btn-danger waves-effect waves-light','style'=>'font-size:12px']) !!}
                              {!! Form::close() !!}
                          </td>
                        </tr>
                     @endforeach
                  </tbody>
               </table>
            </div>
         </div>
      </div>
    </div>
</div>

@push('styles')
<style type="text/css" media="screen">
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
              console.log($('#advanced-table').html());
              $('#advanced-table').html('');
              $('#advanced-table').html(data);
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
        $('#country_id').on('change',function(){
          var country_id = $(this).val();
          var url ="{{ url('crm/get_service_by_country') }}/"+country_id;
          $.get(url, function(data) {
            $('#service_id').append(data);
          });
          $('.ser').show();
        });
        $('#service_id').on('change',function(){
          var service_id = $(this).val();
          var url ="{{ url('crm/get_sub_group_by_service') }}/"+service_id;
          $.get(url, function(data) {
            $('#sub_group').append(data);
          });
          $('.sub').show();
        });
      });
      $('.search2').on('click',function(e){
        e.preventDefault();
        var search_text   = $('#search_text').val();
        var from          = $('#from').val();
        var to            = $('#to').val();
        var source_id     = $('#source_id').val();
        var status_id     = $('#status_id').val();
        var nationality   = $('#nationality').val();
        var occupation_id = $('#occupation_id').val();
        var ielts         = $('#ielts').val();
        var score         = $('#score').val();
        var country_id    = $('#country_id').val();
        var service_id    = 0;
        var sub_group     = 0;
        var tags          = $('#tags').val();
        if(country_id !=0){
          service_id      = $('#service_id').val();
        }
        if(service_id !=0){
          sub_group       = $('#sub_group').val();
        }
        console.log('form: '+from+'-to: '+to+'-source: '+source_id+'-status: '+status_id+'-nation: '+nationality+'-occu: '+occupation_id+'-ielts: '+ielts+'-score: '+score+'-service: '+service_id+'-sub_group: '+sub_group+'-tags: '+tags);
        if(from == '' && to == '' && source_id == 0 && status_id == 0 && nationality == 0 && occupation_id == 0 && ielts == 0.00 && score ==0.00 && service_id==0 && sub_group==0 && tags ==''){
          $('#alert').show();
          $('#msg').html('<h5 class="text-center">Please Select OR Type Something To Search</h5>');
        } else {
          $.ajax({
            url:"{{url('crm/search_lead_advanced')}}",
            type:"POST",
            dataType:'html',
            data:{"_token": "{{ csrf_token() }}","search_text":search_text,"from":from,"to":to,"source_id":source_id,"status_id":status_id,"nationality":nationality,"occupation_id":occupation_id,"ielts":ielts,"score":score,"country_id":country_id,"service_id":service_id,"sub_group":sub_group,tags},
            success: function(data) {
              $('#alert').hide();
              $('#msg').html('');
              $('#advanced-table').html('');
              $('#advanced-table').html(data);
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
    </script>
@endpush
@endsection
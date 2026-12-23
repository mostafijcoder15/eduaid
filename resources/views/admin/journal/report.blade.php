@extends('admin.layout.master')
 
@section('content')



<link rel="stylesheet" href="{{ asset('/admin/assets/css/bootstrap-datetimepicker.css') }}" />
<script src="{{ asset('/admin/assets/js/moment-with-locales.min.js') }}"></script>

<!-- Bootstrap Datepicker js -->
<script type="text/javascript" src="{{ asset('/admin/assets/js/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('/admin/assets/js/bootstrap-datetimepicker.min.js') }}"></script>

<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/dataTables.bootstrap4.min.css') }}">

<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/buttons.dataTables.min.css') }}">

<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/responsive.bootstrap4.min.css') }}">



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
                     <a href="{{ url('crm/client') }}">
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
            <div class="card-header">
               <h5 class="card-header-text">{{ $page_name }}</h5>
            </div>
            <div class="card-block">
              {!! Form::open(array('route' => 'journal_search','method'=>'POST')) !!}
              <div class="col-md-3">
                <div class="md-input-wrapper">
                    <input type="text" name="from" id="from" class="md-form-control datetimepicker111" required="required">
                    <label>From *</label>
                    <span class="md-line"></span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="md-input-wrapper">
                    <input type="text" name="to" id="to" class="md-form-control datetimepicker111" required="required">
                    <label>To *</label>
                    <span class="md-line"></span>
                </div>
              </div>
              <div class="col-md-4 expanse">
                  <div class="md-input-wrapper">
                      <select name="account_head" id="account_head" class="md-form-control">
                        <option value="0">Select Account Head</option>
                        @foreach($account_heads as $account_head)
                          <option value="{{ $account_head->id }}">{{ $account_head->name }}</option>
                        @endforeach
                      </select>
                      <label>Account Head </label>
                      <span class="md-line"></span>
                  </div>
              </div>
              <div class="col-md-2">
                <div class="md-input-wrapper">
                  <button type="submit" class="btn btn-primary search2 f-right"><span class="icofont icofont-search" aria-hidden="true"></span></button>
                </div>
              </div>
              {!! Form::close() !!}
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
               @if ($msg !='')
                  <div class="card-block" style="margin-top: 2%">
                     <h3>{{ $msg }}</h3>
                  </div>
               @endif
               <table id="advanced-table" class="table dt-responsive table-striped table-bordered nowrap" style="margin-top:2%;overflow: scroll;">
                  <thead>
                     <tr>
                        <th class="text-center">SL.</th>
                        <th class="text-center">Client Name</th>
                        <th class="text-center">Date</th>
                        <th class="text-center">Reference</th>
                        <th class="text-center">Debit Amount</th>
                        <th class="text-center">Credit Amount</th>
                        <th class="text-center">Description</th>
                        <th class="text-center">Approve</th>
                        <th class="text-center">Action</th>
                     </tr>
                  </thead>
                  <tbody>
                     @foreach($journals as $i=>$row)
                        <tr>
                          <td class="text-center" style="font-size: 12px">
                            {{ ++$i }}
                          </td>
                          <td style="font-size: 12px">
                            @if($row->client)
                              {{ $row->client->name }}
                            @else
                              {{ "N/A" }}
                            @endif
                          </td>
                          <td style="font-size: 12px">
                            {{ date('F j,Y',strtotime($row->created_at)) }}
                          </td>
                          <td style="font-size: 12px">
                            @if($row->purpose)
                              {{ $row->purpose->name }}
                            @else
                              {{ "N/A" }}
                            @endif
                          </td>
                          <td style="font-size: 12px">
                            <b>Account:</b> 
                              @if($row->debit)
                                {{ $row->debit->name }}
                              @else
                                {{ "N/A" }}
                              @endif
                            <br>
                            <b>Amount:</b> {{ $row->amount }}
                          </td>
                          <td style="font-size: 12px">
                            <b>Account:</b> 
                              @if($row->credit)
                                {{ $row->credit->name }}
                              @else
                                {{ "N/A" }}
                              @endif
                            <br>
                            <b>Amount:</b> {{ $row->amount }}
                          </td>
                          <td style="font-size: 12px">
                            {{ str_limit($row->description,20) }}
                          </td>
                          <td style="font-size: 12px">
                            <input class='switchery' type="checkbox"
                              data-id="{{ $row->id }}" 
                                data-truemsg='{{ "Approved" }}' 
                                  data-falsemsg='{{ "Unapproved" }}'
                                    data-field_name='is_approaved'
                                    @if($row->display == 1)
                                      checked
                                    @endif 
                            />
                          </td>
                          <td style="font-size: 10px">
                            <a class="btn btn-info waves-effect waves-light" style="font-size: 10px" href="{{ route('client-edit', $row->id) }}">Details</a>
                            <a class="btn btn-primary waves-effect waves-light" style="font-size: 10px" href="{{ route('client-edit', $row->id) }}">Edit</a>
                            {!! Form::open(['method' => 'DELETE','url' => ['crm/client-delete/'. $row->id],'style'=>'display:inline']) !!}
                                {!! Form::submit('Delete', ['class' => 'btn btn-danger waves-effect waves-light','style'=>'font-size:10px']) !!}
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
   .cus {
      margin-left:81%;
   }
   
  #advanced-table_filter label {
    position: unset !important;
  }       
</style>
@endpush
@push('js')
   <script type="text/javascript">
      var advance1;
      var falseMsg;
      var trueMsg;
      var title;
      var msg;
      $(document).ready(function(){
           set_switchery();
            advance = $('#advanced-table').DataTable( {
              dom: 'Bfrtip',
              buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
              ]
            } );
           $("div.dt-buttons").css("float", "");
           $('.dt-buttons').addClass("f-right");
      });
      function set_switchery(){
         $(".switchery").each(function(){
            new Switchery($(this).get(0), {
                color:'rgb(91, 93, 89)', 
                secondaryColor: '#cc2424', 
                jackSecondaryColor: '#c8ff77',
                size: 'small'
            });
            var changeCheckbox = $(this).get(0);
            changeCheckbox.onchange = function() {
                falseMsg = $(this).data('falsemsg');
                trueMsg = $(this).data('truemsg');
                var field_name = $(this).data('field_name');
                var id=$(this).data('id');
                if(changeCheckbox.checked == true){
                    var yesUrl="{{ url('crm/client') }}/updateStatus/"+id+"/1/"+field_name;
                    $.ajax({
                        url:yesUrl,
                        success: function(data) {
                           //advance.draw();
                           //alert(trueMsg);
                           msg=trueMsg;
                           title="Success ! ";
                           $('.btn-success').click();
                           
                        }
                    });
                } else if(changeCheckbox.checked == false) {
                    var noUrl="{{ url('crm/client') }}/updateStatus/"+id+"/0/"+field_name;
                    $.ajax({
                        url:noUrl,
                        success: function(data) {
                           //advance.draw();
                           title=" ";
                           //alert(falseMsg);
                           msg=falseMsg;
                           $('.d1').click();
                        }
                    });
                }
             
            };
         });
       }
       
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
   </script>
   <script src="{{ asset('/admin/assets/js/data-table.js') }}"></script>
   <script src="{{ asset('/admin/assets/js/custom_notification.js') }}"></script>
@endpush
@endsection
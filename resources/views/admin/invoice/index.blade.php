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
            <h4>{{ Auth::user()->name ?? 'Revinr CRM' }}</h4>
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
                     <a href="{{ url('crm/invoice') }}">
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
               <a href="{{ url('crm/invoice/create') }}" class="btn btn-primary waves-effect waves-light pull-right cus" data-toggle="tooltip" data-placement="top" title="" data-original-title="New Invoice">New Invoice
               </a>
            </div>
            <div class="card-block">
              {!! Form::open(array('route' => 'invoice_list','method'=>'GET')) !!}
              <div class="col-md-2">
                <div class="md-input-wrapper">
                    <input type="text" name="code"  id="code"  class="md-form-control">
                    <label>Code </label>
                    <span class="md-line"></span>
                </div>
              </div>
              <div class="col-md-2 invoice">
                  <div class="md-input-wrapper">
                      <select name="status" id="status" class="md-form-control">
                        <option value="">All Status</option>
                        <option {{ $status=='0'?'selected':'' }} value="0">Due</option>
                        <option {{ $status=='1'?'selected':'' }} value="1">Paid</option>
                      </select>
                      <label>Status </label>
                      <span class="md-line"></span>
                  </div>
              </div>
              <div class="col-md-3 invoice">
                  <div class="md-input-wrapper">
                      <select name="counsellor" id="counsellor" class="md-form-control">
                        <option value="">All User</option>
                        @if($counsellors)
                          @foreach($counsellors as $coun)
                            <option value="{{ $coun->id }}"  {{ $coun->id==$sel_counsellor?'selected':'' }}>{{ $coun->name }}</option>
                          @endforeach
                        @endif
                      </select>
                      <label>User </label>
                      <span class="md-line"></span>
                  </div>
              </div>
              <div class="col-md-3 invoice">
                  <div class="md-input-wrapper">
                      <select name="client" id="client" class="md-form-control">
                        <option value="">All Client</option>
                        @if($clients)
                        @foreach($clients as $client)
                          <option {{ $client->id==$sel_client?'selected':'' }} value="{{ $client->id }}">{{ $client->first_name }} {{ $client->last_name }}</option>
                        @endforeach
                        @endif
                      </select>
                      <label>invoice </label>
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
               {{-- @if ($msg !='')
                  <div class="card-block" style="margin-top: 2%">
                     <h3>{{ $msg }}</h3>
                  </div>
               @endif --}}

              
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
                        <th>Action</th>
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
                          <td>
                            <a class="btn btn-info waves-effect waves-light" target="_blank" href="{{ route('invoice-preview', $row->id) }}"><i class="zmdi zmdi-eye"></i></a>
                            @if($row->status == 0)
                              {{-- <a class="btn btn-info waves-effect waves-light btn_payment" href="#" data-toggle="modal" data-target="#exampleModal" data-client={{ $row->client_id }} data-id='{{ $row->id }}' data-amount='{{ $row->total_amount }}'><i class="zmdi zmdi-money"></i></a> --}}
                              <a class="btn btn-primary waves-effect waves-light" href="{{ route('invoice-edit', $row->id) }}"><i class="zmdi zmdi-edit"></i></a>
                            @endif
                            <a class="btn btn-info waves-effect waves-light" href="{{ route('invoice-download', $row->invoice_code) }}"><i class="zmdi zmdi-download"></i></a>

                            <a class="btn btn-info waves-effect waves-light btn_payment" href="#"  onclick="return PaymentConfirm('{{ $row->id }}','{{ $row->client_id }}','{{ $row->total_amount }}');"><i class="zmdi zmdi-money"></i></a>
                            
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
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Payment</h4>
      </div>
      <div class="modal-body modal-clander">
        {!! Form::open(array('route' => 'pay_invoice','method'=>'POST')) !!}
        <input type="hidden" name="id" id="invoiceid">
        <input type="hidden" name="client" id="invoiceclient">
        <input type="hidden" name="amount" id="amount">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label>Mode *</label>
              <select name="mode_of_payment" id="mode_of_payment" class="form-control" required="required">
                @foreach($account_heads as $account_head)
                  <option value="{{ $account_head->id }}">{{ $account_head->name }}</option>
                @endforeach
              </select>
              
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label for="">Description</label>
              <textarea name="description" placeholder="Description" class="form-control"></textarea>
            </div>
          </div>
        </div>
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Confirm Payment</button>
      </div>
      {!! Form::close() !!}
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
  .modal-body.modal-clander .form-control {
      border-radius: 0;
  }
  .modal-body.modal-clander select#type {
      height: 36px;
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
              ],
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
                    var yesUrl="{{ url('crm/invoice') }}/updateStatus/"+id+"/1/"+field_name;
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
                    var noUrl="{{ url('crm/invoice') }}/updateStatus/"+id+"/0/"+field_name;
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
   <script type="text/javascript">
     $('.btn_payment').click(function(e){
      var id=$(this).data('id');
      var amount=$(this).data('amount');
      var client=$(this).data('client');


      $('#exampleModal').find('input[name="wid"]').val(id);
      $('#exampleModal').find('input[name="wamount"]').val(amount);
      $('#exampleModal').find('input[name="wclient"]').val(client);



    });

     function PaymentConfirm(id,client,amount) {
       document.getElementById('invoiceid').value       = id;
       document.getElementById('invoiceclient').value   = client;
       document.getElementById('amount').value          = amount;
       $('#exampleModal').modal('show');
       return false;
     }
   </script>
   <script src="{{ asset('/admin/assets/js/data-table.js') }}"></script>
   <script src="{{ asset('/admin/assets/js/custom_notification.js') }}"></script>
@endpush
@endsection
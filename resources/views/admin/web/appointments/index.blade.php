@extends('admin.layout.master')
 
@section('content')

<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/responsive.bootstrap4.min.css') }}">
<style type="text/css">
  .paginate_div .pagination{display: flex;}
  .pagination > li > a, .pagination > li > span {margin: 0 5px 0 5px;}
  .pagination > li > a, .pagination > li > .active {background: aliceblue;}
  body{
    font-size: 13px;
  }
</style>
<div class="tab-list">
   <!-- Row Starts -->
   <div class="row">
      <div class="col-lg-12 p-0">
         <div class="main-header" style="margin-top: 0px;">
            <h4>eduaid Appointments</h4>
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
                     <a href="{{ route('web-appointment-list') }}">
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
              {{--  <a href="" class="btn btn-primary waves-effect waves-light pull-right cus" data-toggle="tooltip" data-placement="top" title="" data-original-title="Add New Appointment">Add New Appointment
               </a> --}}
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
               <table class="table dt-responsive table-striped table-bordered nowrap" style="margin-top:2%">
                  <thead>
                     <tr>
                        <th class="text-center">SL</th> 
                        <th class="text-center">Date</th>
            
                        <th class="text-center">Apt No</th>
                        <th class="text-center">Office</th>

                        <th class="text-center">Name</th>
                        <th class="text-center">Contact Info</th>
                        <th class="text-center">Service</th>
                        <th class="text-center">Counselor</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Action</th>
                     </tr>
                  </thead>
                  <tbody>
                    @foreach($appointments as $key => $appointment)
                    @php
                    $i=$appointments->currentPage();
                    @endphp
                      <tr role="row" class="odd">
                        <td class="text-center sorting_1" tabindex="0">
                            {{ ($i-1)*10+$key+1}}
                        </td>
                        <td class="text-left">
                          {{date('d M Y', strtotime($appointment->created_at))}}
                        </td>

                        <td class="text-left">
                          {{ $appointment->appointment_number }}
                        </td>
                        <td class="text-center">
                          {{$appointment->office->name}}

                        </td>
                        <td class="text-left">
                          {{ $appointment->full_name }}
                        </td>
                        <td class="text-left">
                          <span class="icofont icofont-envelope"> </span> {{ $appointment->email }} <br/>
                         <span class="icofont icofont-ui-cell-phone"> </span> {{$appointment->contact_number}}
                        </td>
                         <td class="text-left">
                          {{@$appointment->service->name}},&nbsp;  {{@$appointment->preferred_country}}
                         </td>
                         <td>
                          @if($appointment->counsellor_id>0)
                           {{@$appointment->counsellor->name}}
                           @else
                            <a href="{{ route('take-the-lead', ['id'=>$appointment->id]) }}" class="btn btn-sm btn-outline-success btn-block"> Take the Lead</a>                     
                           @endif
                         </td>
                        <td class="text-left">
                         @if($appointment->status==0)
                         Pending 
                         @else 
                         Completed
                         @endif
                        </td>
                        <td class="text-center" style="display: -webkit-box;">
                          
                          <a class="btn btn-info waves-effect waves-light btn-sm" href="{{ route('web-appointment-view', $appointment->id) }}">View</a>
                            
                        </td>
                      </tr>
                    @endforeach
              
                  </tbody>
               </table>
               <div class="paginate_div">
                 {{ $appointments->links() }}
               </div>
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
      position: absolute;
      right: 20px;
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
          $('.dt-buttons').addClass("pull-right");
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
                    var yesUrl="{{ url('crm/university') }}/updateStatus/"+id+"/1/"+field_name;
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
                    var noUrl="{{ url('crm/university') }}/updateStatus/"+id+"/0/"+field_name;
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

   </script>

   <script src="{{ asset('/admin/assets/js/custom_notification.js') }}"></script>

   <script type="text/javascript">
    $('.status').on('click',function(){
        $form = $(this);
       $form.submit();
    });
    </script>
@endpush
@endsection
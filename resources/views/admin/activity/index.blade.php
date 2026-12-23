@extends('admin.layout.master')
 
@section('content')





<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/dataTables.bootstrap4.min.css') }}">

<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/buttons.dataTables.min.css') }}">

<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/responsive.bootstrap4.min.css') }}">
<!-- Bootstrap Date-Picker css -->
<link rel="stylesheet" href="{{ asset('/admin/assets/css/bootstrap-datetimepicker.css') }}" />
<script src="{{ asset('/admin/assets/js/moment-with-locales.min.js') }}"></script>

<!-- Bootstrap Datepicker js -->
<script type="text/javascript" src="{{ asset('/admin/assets/js/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('/admin/assets/js/bootstrap-datetimepicker.min.js') }}"></script>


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
                     <a href="{{ url('crm/activity') }}">
                        <span class="icofont icofont-double-right"> </span> 
                        {{ $page_name }}
                     </a>
                  </li>
               </ul>
            </div>
         </div>
      </div>
   </div>
   @if(Auth::id()==1)
      <div class="row">
         <div class="col-md-12">
            <div class="card">
               <div class="card-block breadcrumb-icon-block">
                  {!! Form::open(array('route' => 'search_log','method'=>'POST')) !!}
                  <div class="col-md-5">
                     <label>From</label>
                     <input type="text" name="from" id="date1" class="form-control datetimepicker11" required="required">
                  </div>
                  <div class="col-md-5">
                     <label>To</label>
                     <input type="text" name="to" id="date1" class="form-control datetimepicker11" required="required">
                  </div>
                  <div class="col-md-2">
                     <label></label>
                     <input type="submit" name="submit" style="margin-top: 20%;" value="submit" class="btn btn-success f-right">
                  </div>
                  {!! Form::close() !!}
               </div>
            </div>
         </div>
      </div>
   @endif
   @if($extra_info!='')
      <div class="row">
         <div class="col-sm-12">
            <div class="card">
               <div class="card-header">
                  <h5 class="card-header-text text-center">{{ $extra_info }}</h5>
               </div>
            </div>
         </div>
      </div>
   @endif
   <div class="row">
      <div class="col-sm-12">
         <div class="card">
            <div class="card-header">
               <h5 class="card-header-text">{{ $page_name }}</h5>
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
                        <th class="text-center">Description</th>
                        <th class="text-center">Task</th>
                        <th class="text-center">Time</th>
                     </tr>
                  </thead>
                  <tbody>
                     @foreach($activities as $i=>$row)
                        <tr>
                           <td class="text-center">
                              {{ ++$i }}
                           </td>
                           
                           <td class="text-center">
                              {{ @$row->user->name }}
                           </td>
                           <td>
                              {{ $row->description }}
                           </td>
                           <td class="text-center">
                              @if($row->task)
                                {{ $row->task->name }}
                              @else
                                {{ "N/A" }}
                              @endif
                           </td>
                           <td class="text-center">
                              {{ date('F j,g:ia',strtotime($row->created_at)) }}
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
            advance = $('#advanced-table').DataTable( {
              dom: 'Bfrtip',
              buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
              ]
            } );
           
           $("div.dt-buttons").css("float", "");
           $('.dt-buttons').addClass("f-right");
      });
      $('.datetimepicker11').datepicker({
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
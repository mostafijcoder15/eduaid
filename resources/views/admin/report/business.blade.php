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
                     <a href="{{ url('crm/report/business') }}">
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
               @if ($message = Session::get('success'))
                  <div class="alert alert-success" style="margin-top: 2%" role="alert">
                     <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                     </button>
                     <p style="color:#fff">{{ $message }}</p>
                  </div>
               @endif
               <div class="card-block" >
              {!! Form::open(array('route' => 'business_migration_search','method'=>'POST')) !!}
              @if($msg !='')
                <div class="col-md-12" style="margin-top: 2%">
                  <div class="text-center">
                    <h5>{{ $msg }}</h5>
                  </div>
                </div>
              @endif
              <div class="col-md-5">
                <div class="form-group">
                    <label>From</label>
                    <div class="input-group date">
                        <input type="text" name="from" id="date1" class="form-control datetimepicker11">
                    </div>
                </div>
              </div>
              <div class="col-md-5">
                <div class="form-group">
                    <label>To</label>
                    <div class="input-group date">
                        <input type="text" name="to" id="date1" class="form-control datetimepicker11">
                    </div>
                </div>
              </div>
              <div class="col-md-2" style="margin-top:3%">
                <input type="submit" class="btn btn-primary f-right" value="Search">
              </div>
              {!! Form::close() !!}
            </div>


            <div class="table-responsive">
                <table id="advanced-table" class="table dt-responsive table-striped table-bordered nowrap">
                    <thead>
                   <tr>
                      {{-- <th class="text-center">SL.</th> --}}
                      <th class="text-center">User Name</th>

                      @foreach ($dataArray as $sName => $sVal)
                        <th class="text-center">{{ $sName }}</th>
                      @endforeach
                   </tr>
                    </thead>
                    <tbody>
                   @foreach($userArray as $user)
                        @if( !empty( $user ))
                            <tr>
                               {{-- <td class="text-center"></td> --}}
                               <td class="text-center">
                                @if( $user == '')
                                  No Users
                                @else
                                  {{ $user }}
                                @endif
                               </td>

                               @foreach ($dataArray as $sName => $sVal)
                                <td class="text-center">
                                <?php
                                if (isset($dataArray[$sName][$user])) {
                                  echo $dataArray[$sName][$user];
                                } else {
                                  echo 0;
                                }
                                ?>
                                </td>
                               @endforeach
                            </tr>
                        @endif
                      
                   @endforeach
                    </tbody>
                </table>                
            </div>

               {{-- <table id="advanced-table" class="table dt-responsive table-striped table-bordered nowrap" style="margin-top:2%">
                  <thead>
                     <tr>
                        <th class="text-center">SL.</th>
                        <th class="text-center">User Name</th>
                        <th class="text-center">Initiated</th>
                        <th class="text-center">Registered</th>
                        <th class="text-center">EOI</th>
                        <th class="text-center">Business Plan</th>
                        <th class="text-center">State Sponsorship</th>
                        <th class="text-center">Invitation</th>
                        <th class="text-center">DIBP</th>
                        <th class="text-center">Finalised</th>
                        <th class="text-center">Settled</th>
                        <th class="text-center">Business Started</th>
                        <th class="text-center">Total</th>
                     </tr>
                  </thead>
                  <tbody>
                     @foreach($final_array as $i=>$row)
                        <tr>
                           <td class="text-center">
                              {{ ++$i }}
                           </td>
                           <td class="text-center">
                              {{ $row['name'] }}
                           </td>
                           <td class="text-center">
                              {{ $row['count'] }}
                           </td><td class="text-center">
                              {{ $row['count'] }}
                           </td><td class="text-center">
                              {{ $row['count'] }}
                           </td><td class="text-center">
                              {{ $row['count'] }}
                           </td><td class="text-center">
                              {{ $row['count'] }}
                           </td><td class="text-center">
                              {{ $row['count'] }}
                           </td><td class="text-center">
                              {{ $row['count'] }}
                           </td><td class="text-center">
                              {{ $row['count'] }}
                           </td><td class="text-center">
                              {{ $row['count'] }}
                           </td><td class="text-center">
                              {{ $row['count'] }}
                           </td><td class="text-center">
                              {{ $row['count'] }}
                           </td>
                        </tr>
                     @endforeach
                  </tbody>
               </table> --}}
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
      $(document).ready(function(){
            advance = $('#advanced-table').DataTable( {
              dom: 'Bfrtip',
              buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
              ]
            } );
           $("div.dt-buttons").css("float", "");
           $('.dt-buttons').addClass("pull-right");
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
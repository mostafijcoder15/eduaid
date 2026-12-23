@extends('admin.layout.master')
 
@section('content')

<?php
	date_default_timezone_set("Asia/Dhaka");
?>



<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/dataTables.bootstrap4.min.css') }}">

<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/buttons.dataTables.min.css') }}">

<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/responsive.bootstrap4.min.css') }}">

<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-sweetalert/1.0.1/sweetalert.css" />
<script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-sweetalert/1.0.1/sweetalert.js"></script>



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
                        <span class="icofont icofont-home" style="line-height: 2.6;"> </span>
                     </a>
                  </li>
                  <li>
                     <a href="{{ url('crm/lead_unassigned') }}">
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
              <!-- <div class="col-lg-12 text-right">-->
              <!--  <a class="btn btn-info btn-sm mark_as_btn" onclick="markAllAsRead();">Mark all as read</a>-->
              <!--</div>-->
            </div>
            
            
            <div class="card-block button-list notifications" style="display: none">
               <a href="#!" class="btn btn-success sa1 waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>


               <a href="#!" class="btn btn-warning waves-effect" data-type="warning">Warning</a>


               <a href="#!" class="btn btn-danger waves-effect a1" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>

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
                
                 <div style="overflow-x:auto !important;"> 
                    <table id="search-table" class="table table-striped table-bordered nowrap" style="margin-top:2%">
                  <thead>
                     <tr>
                        <th class="text-center">SL.</th>
                        <th class="text-center">Name</th>
                        <th class="text-center">Phone</th>
                        <th class="text-center">Source</th>
                        <th class="text-center" width="200">Services</th>
                        <th class="text-center">Occupation</th>
                        <th class="text-center">Assign</th>
                        <th class="text-center">Created At</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Action</th>
                     </tr>
                  </thead>
                  <tbody>
                    

                     @foreach($leads as $i=>$row)
                        
                        <tr>
                          <td class="text-center" style="font-size:12px">
                            {{ $leads->firstItem() + $i}}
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
                          <td class="text-center" width="200" style="font-size:12px">
                              @foreach($row->leadservice as $lead_service)
                              @foreach($services as $service)
                               @if($service->id == $lead_service->service_id)
                               @foreach($countries as $country)
                                @if($country->id==$service->country_id){{ $country->country_code }} @endif
                               @endforeach
                                {{ $service->name }} @if(!$loop->last), @endif
                               @endif
                              @endforeach
                              @endforeach
                          </td>
                          <td class="text-center" style="font-size:12px">
                              {{-- {{ $row->occupation }} --}}
                              {{-- {{ $row->OccupationName }} --}}
                              <?php
                                foreach ($row->OccupationName as $key => $value) {
                                    
                                    echo $value->name;
                                }

                               ;?>
                          </td>
                          
                          <td style="font-size:12px">
                            <select name="user_id" class="assign_user" data-id="{{ $row->id }}">
                              <option>Select An User</option>
                              @foreach($users as $userdddd)
                                <option value="{{ $userdddd->id }}">{{ $userdddd->name }}</option>
                              @endforeach
                            </select>
                          </td>
                          <td style="font-size:12px">
                            {{ date('d/m/y',strtotime($row->created_at)) }}
                          </td>
                          <td style="font-size:12px">
                             @php 
                                $lead_status =\App\Model\Lead_status::where('id',$row->status_id)->first(); 
                             @endphp
                             
                              {{ $lead_status->name ?? 'N/A' }} 
                          </td>
                          <td style="font-size:12px">
                            <a class="btn btn-sm btn-primary waves-effect waves-light" href="{{ route('lead-edit', $row->id) }}"><span class="icofont icofont-edit"> </span></a>  
                              {!! Form::open(['method' => 'DELETE','url' => ['crm/lead-delete/'. $row->id],'style'=>'display:inline']) !!}
                                  {!! Form::submit('Delete', ['class' => 'btn btn-sm btn-danger waves-effect waves-light']) !!} 
                              {!! Form::close() !!}
                          </td>
                        </tr>
                     @endforeach
                  </tbody>
                    </table> 
                </div>
                
                <div class="pagination">
                  {{ $leads->appends(request()->input())->links() }}
                </div>

            </div>
         </div>
      </div>
   </div>
</div>
<input type="hidden" id="base" value="{{url('/')}}">
@push('styles')
<style type="text/css" media="screen">

   table {
      border-collapse: collapse;
      border-spacing: 0;
      width: 100%;
      border: 1px solid rgb(0, 0, 0);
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

           
          $('.assign_user').on('change',function(){
            var user =  $(this).val();
            var lead_id = $(this).data('id');
            var r = confirm("Do You Really Want To Assign This User For This Lead?");
            if (r == true) {
                var url = "{{ url('crm/assign_user') }}";
                $.ajax({
                    url:url,
                    type:"POST",
                    data:{"_token": "{{ csrf_token() }}","lead_id":lead_id,"user":user},
                    success: function(data) {
                      if(data.success){
                        advance.draw();
                        title = "Success ! ";
                        msg   = data.success;
                        $('.sa1').click();
                        /*setTimeout(function(){
                          location.reload(); 
                        }, 1000);*/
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
                        $('.a1').click();
                    }
                });
            } else {
                
            }
          });
      });
      $('.notifications > .sa1').on('click',function(e){
        e.preventDefault();
        var nFrom = $(this).attr('data-from');
        var nAlign = $(this).attr('data-align');
        var nIcons = $(this).attr('data-icon');
        var nType = $(this).attr('data-type');
        var nAnimIn = $(this).attr('data-animation-in');
        var nAnimOut = $(this).attr('data-animation-out');
        notify(nFrom, nAlign, nIcons, nType, nAnimIn, nAnimOut,title,msg);
      });
    </script>
    <script src="{{ asset('/admin/assets/js/custom_notification.js') }}"></script>
@endpush
@endsection

<style>
    select.assign_user {
        height: 30px;
        width: 120px !important;
        border: 1px solid #edeaea;
        border-radius: 6px;
        font-size: 11px;
    }
</style>
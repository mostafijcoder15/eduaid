@extends('admin.layout.master')
 
@section('content')

<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/dataTables.bootstrap4.min.css') }}">

<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/buttons.dataTables.min.css') }}">

<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/responsive.bootstrap4.min.css') }}">

<div class="tab-list">
   <!-- Row Starts -->
   <div class="row">
      <div class="col-lg-12 p-0">
         <div class="main-header" style="margin-top: 0px;">
            <h4>Revinr CRM</h4>
            <!-- <ol class="breadcrumb breadcrumb-title breadcrumb-arrow">
               <li class="breadcrumb-item">
                  <a href="{{ url('/home') }}">
                     <i class="icofont icofont-home"></i>
                  </a>
               </li>
               <li class="breadcrumb-item">
                  <a href="{{ url('crm/permission') }}">{{ $page_name }}</a>
               </li>
            </ol> -->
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
                     <a href="{{ url('crm/user') }}">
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
               <a href="{{ url('crm/user/create') }}" class="btn btn-primary waves-effect waves-light pull-right cus" data-toggle="tooltip" data-placement="top" title="" data-original-title="Add Role">Add User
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
              <div class="table-responsive">
               <table id="advanced-table" class="table table-striped table-bordered nowrap" style="margin-top:2%">
                  <thead>
                     <tr>
                        <th class="text-center">SL.</th>
                        <th class="text-center">Name</th>
                        <th class="text-center">Contacts</th>
                        @if(Auth::id()==1)
                           <th class="text-center">Created By</th>
                        @endif
                        <th class="text-center">Roles</th>
                        <th class="text-center">Services</th>
                        <th class="text-center">Approval</th>
                        <th class="text-center">Active Status</th>
                        <th class="text-center">Action</th>
                     </tr>
                  </thead>
                  <tbody>
                     @foreach($users as $i=>$row)
                        <tr>
                          <td class="text-left">
                            {{ ++$i }}
                          </td>
                          <td class="text-left">
                            {{ $row->name }}
                          </td>
                          <td class="text-left">
                            {{ $row->email }} <br/>
                            {{@$row->mobile}}
                          </td>

                          @if(Auth::id()==1)
                            <td class="text-left">
                              {{ $row->user_name->name }}
                            </td>
                          @endif

                          <td>
                            @if(!empty($row->roles))
                              @foreach($row->roles as $v)
                                <label class="label label-success">{{ $v->display_name }}</label><br>
                              @endforeach
                            @endif
                          </td>

                          <td>
                            @foreach($services as $inner_row)

                              <label>
                                <input
                                  type="checkbox"
                                  data-user="{{ $row->id }}"
                                  data-service="{{ $inner_row->id }}"
                                  class="service"
                                  @if($row->services()->where('service_id', $inner_row->id)->exists())
                                  checked
                                  @endif
                                />
                                <small>{{ $inner_row->name }}</small>
                              </label><br>

                            @endforeach
                          </td>

                          <td class="text-left">
                            <input class='switchery' type="checkbox"
                              data-id="{{ $row->id }}" 
                                 data-truemsg='User Published' 
                                     data-falsemsg='User Unpublished'
                                         data-field_name='status'
                                         @if($row->status == 1)
                                             checked
                                         @endif 
                              />
                          </td>

                          <td class="text-left">
                            <input class='switchery' type="checkbox"
                              data-id="{{ $row->id }}" 
                                 data-truemsg='User is active now' 
                                     data-falsemsg='User is not active now'
                                         data-field_name='active_status'
                                         @if($row->active_status == 1)
                                             checked
                                         @endif 
                              />
                          </td>

                          <td class="text-left">
                            <a class="btn btn-primary waves-effect waves-light" href="{{ route('user-edit', $row->id) }}">Edit</a>
                              {!! Form::open(['method' => 'DELETE','url' => ['crm/user-delete/'. $row->id],'style'=>'display:inline']) !!}
                              {!! Form::submit('Delete', ['class' => 'btn btn-danger waves-effect waves-light']) !!}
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
</div>
@endsection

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
      margin-left:85%;
   }
         
</style>
@endpush

@push('js')
<script type="text/javascript" src="{{ asset('js/notify.min.js') }}"></script>
<script type="text/javascript">

var advance1;
var falseMsg;
var trueMsg;
var title;
var msg;

$(document).ready(function(){

  $('.service').on('change', function(){

    let status=$(this).prop('checked');

    if(status) status=1;
    else status=0;

    let data={
      _token: "{{ csrf_token() }}",
      _method: 'PUT',
      user_id: $(this).data('user'),
      service_id: $(this).data('service'),
      status: status
    };

    $.post("{{ route('update_user_service') }}", data).done(function(res){

      $.notify(res.msg, 'success');
      
    });

  });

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
              var yesUrl="{{ url('crm/user') }}/updateStatus/"+id+"/1/"+field_name;
              $.ajax({
                  url:yesUrl,
                  success: function(data) {
                     advance.draw();
                     //alert(trueMsg);
                     msg=trueMsg;
                     title="Success ! ";
                     $('.btn-success').click();
                     
                  }
              });
          } else if(changeCheckbox.checked == false) {
              var noUrl="{{ url('crm/user') }}/updateStatus/"+id+"/0/"+field_name;
              $.ajax({
                  url:noUrl,
                  success: function(data) {
                     advance.draw();
                     title="Error ! ";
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

  $.notify(msg, 'info');
  //notify(nFrom, nAlign, nIcons, nType, nAnimIn, nAnimOut,title,msg);

});
</script>
<script src="{{ asset('/admin/assets/js/data-table.js') }}"></script>
<script src="{{ asset('/admin/assets/js/custom_notification.js') }}"></script>
@endpush
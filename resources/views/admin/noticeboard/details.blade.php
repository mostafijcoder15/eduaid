@extends('admin.layout.master')

@section('content')
<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="{{ asset('/css/select2.min.css') }}">
<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/adapters/jquery.js') }}"></script>
<!-- Bootstrap Date-Picker css -->
<link rel="stylesheet" href="{{ asset('/admin/assets/css/bootstrap-datetimepicker.css') }}" />
<link rel="stylesheet" href="{{ asset('/admin/assets/css/bootstrap-tagsinput.css') }}" />
<script src="{{ asset('/admin/assets/js/moment-with-locales.min.js') }}"></script>

<!-- Bootstrap Datepicker js -->
<script type="text/javascript" src="{{ asset('/admin/assets/js/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('/admin/assets/js/bootstrap-datetimepicker.min.js') }}"></script>
<script src="{{ asset('/admin/assets/js/bootstrap-tagsinput.js') }}"></script>
<link rel="stylesheet" href="{{ asset('/admin/assets/select2/css/select2.css')}}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-sweetalert/1.0.1/sweetalert.min.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-sweetalert/1.0.1/sweetalert.min.js"></script>
<div class="tab-list">
  <!-- Row Starts -->
  <div class="row">
    <div class="col-lg-12">
      <div class="main-header" style="margin-top: 0px;">
        <h4>Revinr CRM</h4>
        @if (Session::has('FlsMsg'))
          <div class="alert alert-info">{{ Session::get('FlsMsg') }}</div>
        @endif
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
            <a href="{{ url('crm/notice-list') }}">
              <span class="icofont icofont-double-right"> </span> 
              Notice List
            </a>
          </li>
          <li>
            <a href="{{ url('crm/notice-board') }}">
              <span class="icofont icofont-double-right"> </span> 
              Add Notice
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
      @if (count($errors) > 0)
      <div class="alert alert-danger">
        <strong>Whoops!</strong> There were some problems with your input.<br><br>
        <ul>
          @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif
      <div class="card-block">
        {{-- <div class="col-md-12 text-right">
          <a href="{{ url('crm/notice-list') }}" class="btn btn-primary waves-effect waves-light">
            <span class="icofont icofont-double-right"> </span> 
            Notice List
          </a>
        </div> --}}
        <div class="col-md-12">
          <div class="row">
             <div class="col-md-4">
               <strong>Title</strong> : {{ $notice->title }}
             </div>
             <div class="col-md-4">
               <strong>Date</strong> : {{ date('d-m-Y', strtotime($notice->notice_date)) }}
             </div>
             <div class="col-md-4">
                <strong>Deadline</strong> : {{ date('d-m-Y', strtotime($notice->deadline)) }}
             </div>  
          </div>
          <hr>
            <div class="row" style="margin-top: 15px;">
              <div class="col-md-12">
                <strong>Description</strong> : <br> {{ $notice->description }}
             </div> 
            </div>
        </div> 
      </div>
      </div>

      <div class="card-block">
        <h5>User Info</h5>

        <div class="table-responsive mt-5">
            <table class="table dt-responsive table-striped table-bordered nowrap" style="margin-top:2%">
               <thead>
                  <tr>
                     <th class="text-left">Name</th>
                     <th class="text-center">Status</th>
                     <th class="text-left">Remarks</th> 
                  </tr>
               </thead>
               <tbody>
                @foreach ($user_notice as $row)
                <tr>
                  <td>{{ $row->user_name->name ?? '' }}</td>
                  <td class="text-center">
                   {{-- @if($row->status==1)
                      <span class="badge badge-pill badge-info">Complete</span>
                   @else
                      <span class="badge badge-pill badge-danger">Incomplete</span>
                   @endif --}}

                   <div class="dropdown">
                    <button class="btn dropdown-toggle @if($row->status == 1) btn-success @elseif($row->status == NULL) btn-warning  @endif" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="border-radius: 20px;padding: 1px 10px;font-size: 12.5px;font-weight: 500;line-height: 1.3; text-transform: capitalize;">
                      @if($row->status == null)
                      Incomplete
                      @elseif($row->status == 1)
                       Complete
                      @endif
                    </button>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                      <button class="dropdown-item change_status"   @if($row->status == 1) active @endif" data-id="{{ $row->id }}" data-sval="1" style="border: 0px">Complete</button>
                      <button class="dropdown-item change_status"   @if($row->status == NULL) active @endif" data-id="{{ $row->id }}" data-sval="0" style="border: 0px">Incomplete</button>
                      
                    </div>
                  </div>

                   <style type="text/css">
                     .dropdown-toggle:after{
                        display: none;
                      }
                   </style> 
                    
                  </td>
                  <td>
                     <div id="load_remrks">
                       <ul>
                        @php
                          $remarks =App\Model\UserNoticeRemark::where(
                            'user_id',$row->user_id
                          )->where('notice_id',$row->notice_id)->get();
                        @endphp
                        @foreach ($remarks as $value)
                          <li>{{ $value->remarks }} <br><span style="font-size: 12px;">Added By : {{ $value->user_name->name ?? '' }} <span style="margin-left: 5px;"> Date :{{ date('d-m-Y',strtotime($value->added_at)) }}</span></span></li>
                          
                        @endforeach
                        
                       </ul>
                         
                      </div>  
                    <span href="#" data-toggle="modal" data-id="{{ $row->id }}" data-notice-id="{{ $row->notice_id }}" data-user-id="{{ $row->user_id }}" class="remarks_add" style="padding: 2px 5px; font-size: 13px; cursor:pointer; color:#3f00ff;" title="Add Remarks">Add Remarks</span> 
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

<div class="modal fade" tabindex="-1" role="dialog" id="remarks_add_modal">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title">Remarks</h4>
        </div>
        <div class="modal-body modal-clander">   
          <div class="row">
            <div class="col-xs-12">
              <div class="form-group">
                  <label for="ends-at">Remarks</label> 

                  <input type="text" name="remarks" class="form-control remarks">
                  <input type="hidden" name="user_notice_id" class="user_notice_id" value="">
                  <input type="hidden" name="notice_id" class="notice_id" value=""> 
                  <input type="hidden" name="user_id" class="user_id" value="">
                                  
              </div>
            </div>
          </div>
          <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> 
          <span  class="btn btn-primary user_remarks" id="save-event">Submit</span>
        </div>
     
        </div> 
      </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
  </div><!-- /.modal -->


@push('styles')
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="{{ asset('/admin/assets/js/select2.full.min.js')}}"></script>
<style type="text/css" media="screen">
  .card-block{
    background: #fff;
  } 
</style>

@endpush

@push('js')
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
  $(document).ready(function(){
    $('.select2').select2();
  });
  $('#input2').on('change',function(){
    if($('#all').prop('selected')){
      $('#input2 option').prop('selected','selected');
      $('#all').prop('selected','');
    }
  });
  $( ".rkdate" ).datepicker({
      dateFormat : 'yy-mm-dd',
      changeMonth : true,
      changeYear : true,
      yearRange: '-100y:c+nn',
      // maxDate: '1d'
  });

$(document).ready(function(){
  $(".remarks_add").click(function(){ 
    $("input[type=hidden][name=user_notice_id]").val($(this).data('id'));
    $("input[type=hidden][name=notice_id]").val($(this).data('notice-id'));
    $("input[type=hidden][name=user_id]").val($(this).data('user-id'));
    $("#remarks_add_modal").modal();
  });
}); 


  
$('.user_remarks').on('click',function(e){ 
      e.preventDefault();  
      var user_notice_id    = $("input[type=hidden][name=user_notice_id]").val(); 
      var notice_id         = $("input[type=hidden][name=notice_id]").val(); 
      var user_id           = $("input[type=hidden][name=user_id]").val(); 
      var remarks           = $("input[type=text][name=remarks]").val();   

      var CSRF_TOKEN = "{{csrf_token()}}";
      $.ajax({
          url:"{{url('crm/user-remarks')}}/"+user_notice_id,
          type:"POST",
          dataType:'json',
          data:{"_token": "{{ csrf_token() }}","remarks":remarks,"user_id":user_id,"notice_id":notice_id},
          success: function(data) {
              if(data.success){
                  title = "Success ! ";
                  msg   = data.success; 
                  location.reload();
                  $('.remarks').val('');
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


  $('.change_status').on('click',function(e){ 
        e.preventDefault();  
        var self =$(this);
        var id    = $(this).data('id'); 
        var sval  = $(this).data('sval');  

        var CSRF_TOKEN = "{{csrf_token()}}";

        swal({
              title: "Are you sure?", 
              text: "Do you want to change this",
              type: "warning",
              showCancelButton: true,
              confirmButtonClass: "btn btn-sm btn-danger",
              cancelButtonClass: 'btn btn-sm btn-light',
              confirmButtonText: "Yes"
          }, function(isConfirm){

               if(isConfirm) {
                   $.ajax({
                    url:"{{url('crm/noticeboard-details/change_status')}}/"+id,
                    type:"POST",
                    dataType:'json',
                    data:{"_token": "{{ csrf_token() }}","sval":sval},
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
               }

          });
        
    });
</script>
@endpush
@endsection
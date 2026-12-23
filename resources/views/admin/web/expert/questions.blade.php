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
            <h4>Revinr web</h4>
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
                     <a href="{{ url('web/expert-questions') }}">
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
            
            <div class="card-block button-list notifications" style="display: none">
               <a href="#!" class="btn btn-success waves-effect sa1" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>


               <a href="#!" class="btn btn-warning waves-effect d5" data-from="bottom" data-align="right" data-type="warning" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Warning</a>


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
               <table id="advanced-table" class="table dt-responsive table-striped table-bordered" style="margin-top:2%">
                  <thead>
                     <tr>
                        <th class="text-center">SL.</th>
                        <th class="text-center">Question</th>
                        <th class="text-center">Category</th>
                        <th class="text-center">Call Back</th>
                        <th class="text-center">File</th>
                        <th class="text-center">Customer name</th>
                        <th class="text-center">Payment Status</th>
                        <th class="text-center">Assign Expert</th>
                        <th class="text-center">Action</th>
                     </tr>
                  </thead>
                  <tbody>
                     @foreach($questions as $i=>$row)
                        <tr>
                          <td class="text-center">
                            {{ ++$i }}
                          </td>
                          <td class="text-center">
                            {{ $row->question }}
                          </td>
                          <td class="text-center">
                            {{ $row->category_data->name }}
                          </td>
                          <td class="text-center">
                            @if($row->callback == 0)
                              <span class="label label-danger">No</span>
                            @else
                              <span class="label label-success">Yes</span>
                            @endif
                          </td>
                          <td class="text-center">
                            @if($row->file == null)
                              <span class="label label-danger">None</span>
                            @else
                              <a href="{{ asset('/user_question_files') }}/{{$row->file}}" target="_blank">Attach file</a>
                            @endif
                          </td>

                          <td class="text-center">
                              {{@$row->user->name}}
                          </td>
                          <td class="text-center">
                            @if($row->paid == 0)
                              <span class="label label-danger">Unpaid</span>
                            @else
                              <span class="label label-success">Paid</span>
                            @endif
                          </td>
                          <td class="text-center">
                            <select name="expert_id" class="assign_expert" data-id="{{ $row->id }}">
                              <option>Select An Expert</option>
                              @foreach($experts as $userdddd)
                                <option value="{{ $userdddd->id }}" @if($userdddd->id == $row->assigned_expert){{'selected'}}@endif>{{ $userdddd->name }}</option>
                              @endforeach
                            </select>
                          </td>
                          <td class="text-center">
                              {!! Form::open(['method' => 'DELETE','url' => ['web/experts-questions-delete/'. $row->id],'style'=>'display:inline']) !!}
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

      $('.assign_expert').on('change',function(){
          var expert =  $(this).val();
          var question = $(this).data('id');
          var r = confirm("Do You Really Want To Assign This Expert For This Question?");
          if (r == true) {
              var url = "{{ url('web/assign_expert') }}";
              $.ajax({
                  url:url,
                  type:"POST",
                  data:{"_token": "{{ csrf_token() }}","question":question,"expert":expert},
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
                      $('.d1').click();
                  }
              });
          } 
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
                    var yesUrl="{{ url('web/experts') }}/updateStatus/"+id+"/1/"+field_name;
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
                    var noUrl="{{ url('web/experts') }}/updateStatus/"+id+"/0/"+field_name;
                    $.ajax({
                        url:noUrl,
                        success: function(data) {
                           advance.draw();
                           title="Warning ! ";
                           msg=falseMsg;
                           $('.d5').click();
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
   </script>
   <script src="{{ asset('/admin/assets/js/data-table.js') }}"></script>
   <script src="{{ asset('/admin/assets/js/custom_notification.js') }}"></script>
@endpush
@endsection
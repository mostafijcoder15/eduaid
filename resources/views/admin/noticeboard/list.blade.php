@extends('admin.layout.master')

@section('content')
<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="{{ asset('/css/select2.min.css') }}">
<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/adapters/jquery.js') }}"></script>
<!-- Bootstrap Date-Picker css -->
<link rel="stylesheet" href="{{ asset('/admin/assets/css/bootstrap-datetimepicker.css') }}" />
<link rel="stylesheet" href="{{ asset('/admin/assets/css/bootstrap-tagsinput.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/dataTables.bootstrap4.min.css') }}">

<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/buttons.dataTables.min.css') }}">
<script src="{{ asset('/admin/assets/js/moment-with-locales.min.js') }}"></script>

<!-- Bootstrap Datepicker js -->
<script type="text/javascript" src="{{ asset('/admin/assets/js/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('/admin/assets/js/bootstrap-datetimepicker.min.js') }}"></script>
<script src="{{ asset('/admin/assets/js/bootstrap-tagsinput.js') }}"></script>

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
            <a href="{{ url('crm/notice-board') }}">
              <span class="icofont icofont-double-right"> </span> 
              Add Notice
            </a>
          </li>
          <li>
            <a href="{{ url('crm/notice-list') }}">
              <span class="icofont icofont-double-right"> </span> 
              Notice List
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

      <div class="card-block button-list notifications" style="display: none">
	       <a href="#!" class="btn btn-success waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>


	       <a href="#!" class="btn btn-warning waves-effect" data-type="warning">Warning</a>


	       <a href="#!" class="btn btn-danger waves-effect d1" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>

	    </div>
      <div class="card-block">
          <div class="col-md-12 text-right" style="margin-bottom: 6px;">
            <a href="{{ url('crm/notice-board') }}" class="btn btn-primary waves-effect waves-light">
              <span class="icofont icofont-double-right"> </span> 
              Add Notice
            </a>
          </div>

          <div class="table-responsive mt-5">
            <table id="advanced-table" class="table dt-responsive table-striped table-bordered nowrap" style="margin-top:2%">
               <thead>
                  <tr>
                     <th class="text-center">SL.</th>
                     <th class="text-center">Title</th>
                     <th class="text-center">Date</th>
                     <th class="text-center">Status</th>
                     <th class="text-center">Action</th>
                  </tr>
               </thead>
               <tbody>
                  <?php $i =1;?>
                  @foreach($notice as $row)
                    
                     <tr>
                        <td>{{ $i }}</td>
                        <td>{{ $row->title }}</td>
                        <td>{{ date('Y-m-d',strtotime( $row->notice_date )) }}</td>
                        {{-- <td>{{ $row->status }}</td> --}}

                        <td class="text-center">
                              <input class='switchery' type="checkbox"
                                       data-id="{{ $row->id }}" 
                                           data-truemsg='{{ "Notice Published" }}' 
                                               data-falsemsg='{{ "Notice UnPublished" }}'
                                                   data-field_name='status'  
                                                   @if($row->status == 1)
                                                       checked
                                                   @endif 
                                   />
                        </td>

                       <td>
                       	@if(Auth::user()->hasRole('Admin'))
                         <a class="btn btn-primary waves-effect waves-light" style="font-size:12px" href="{{ url('crm/noticeboard-update').'/'.$row->id }}">Edit</a>
                        @endif
                         <a class="btn btn-danger waves-effect waves-light" style="font-size:12px" href="{{ url('crm/noticeboard-delete').'/'.$row->id }}">Delete</a>

                         <a class="btn btn-info waves-effect waves-light" style="font-size:12px" href="{{ url('crm/noticeboard-details').'/'.$row->id }}">Details</a>
                       </td>
                     </tr>
                      <?php $i++;?>
                  @endforeach
               </tbody>
            </table>
          </div>
      </div>
    </div>
  </div>
</div>
</div>
@push('styles')
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<style type="text/css" media="screen">
  .card-block{
    background: #fff;
  } 

  .switchery-small small{
        background-color: rgb(255, 255, 255) !important;
   }
</style>

@endpush

@push('js')
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
  $( "#rkdate" ).datepicker({
      dateFormat : 'yy-mm-dd',
      changeMonth : true,
      changeYear : true,
      yearRange: '-100y:c+nn',
      // maxDate: '1d'
  });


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
                    var yesUrl="{{ url('crm/notice-list') }}/updateStatus/"+id+"/1/"+field_name;
                    $.ajax({
                        url:yesUrl,
                        success: function(data) { 
                           msg=trueMsg;
                           title="Success ! ";
                           $('.btn-success').click();
                           
                        }
                    });
                } else if(changeCheckbox.checked == false) {
                    var noUrl="{{ url('crm/notice-list') }}/updateStatus/"+id+"/0/"+field_name;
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
</script>
<script src="{{ asset('/admin/assets/js/data-table.js') }}"></script>
<script src="{{ asset('/admin/assets/js/custom_notification.js') }}"></script>
@endpush
@endsection
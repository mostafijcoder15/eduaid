@extends('admin.layout.master')
 @push('styles')
<style type="text/css" media="screen">
    .table td, .table th {
        padding: 0.55rem;
    }
    .card-block{
        background: #fff;
        padding: 0 1.25rem 1.25rem 1.25rem;
    }   
    .cke_editor_description{
        margin-top: 2% !important
    }
    .cke_editor_description1{
        margin-top: 2% !important
    }
    .cke_editor_description2{
        margin-top: 2% !important
    }
    .cke_editor_description3{
        margin-top: 2% !important
    }
    .cke_editor_description4{
        margin-top: 2% !important
    }
    .cke_editor_description22{
        margin-top: 2% !important
    }
    .to-do-list{
        padding-bottom: 10px !important;
        margin-bottom: 10px !important;
    }
    .font-blue{
         color: #1b8bf9;
    }
    .test_scroller::-webkit-scrollbar {
        width: 5px;
    }
    .test_scroller::-webkit-scrollbar-thumb {
        background: #ab00ff;
        background: -moz-linear-gradient(top, #ab00ff 0%, #89fbff 100%);
        background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,#89fbff), color-stop(100%,#ab00ff));
        background: -webkit-linear-gradient(top, #89fbff 0%,#ab00ff 100%);
        background: -o-linear-gradient(top, #89fbff 0%,#ab00ff 100%);
        background: -ms-linear-gradient(top, #89fbff 0%,#ab00ff 100%);
        background: linear-gradient(to bottom, #89fbff 0%,#ab00ff 100%);
        filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#ab00ff', endColorstr='#89fbff',GradientType=0 );
    }
    .card{
        margin-bottom: 10px !important;
    }
    #advanced-table_filter label{
        position: relative !important;
        float: left !important;
        right: 0px !important;
        top: 0px !important;
    }
    #advanced-table_wrapper{
        background: #fff;
        padding: 10px;
    }
    .card-header-text{
        font-size: 12px;
    }
    .rkmd-checkbox .label, .rkmd-checkbox label{
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 0;
    }
    body{
        font-size: 13px;
    }
</style>
@endpush
@section('content')

<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/adapters/jquery.js') }}"></script>
<!-- bash syntaxhighlighter css -->
<link type="text/css" rel="stylesheet" href="{{ asset('/admin/assets/css/shCoreDjango.css') }}" />
   <!-- Font Awesome -->
<link href="{{ asset('/admin/assets/css/font-awesome.min.css') }}" rel="stylesheet" type="text/css">
<!-- Dropzone css -->
<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/dropzone.css') }}">

<!-- Bootstrap Date-Picker css -->
<link rel="stylesheet" href="{{ asset('/admin/assets/css/bootstrap-datetimepicker.css') }}" />
<script src="{{ asset('/admin/assets/js/moment-with-locales.min.js') }}"></script>

<!-- Bootstrap Datepicker js -->
<script type="text/javascript" src="{{ asset('/admin/assets/js/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('/admin/assets/js/bootstrap-datetimepicker.min.js') }}"></script>

<!-- Dropzone js -->
<script src="{{ asset('/admin/assets/js/dropzone.js') }}"></script>

<div class="tab-list">
	<!-- Row Starts -->
    <div class="row">
        <div class="col-md-12 p-0">
            <div class="card">
	            <div class="card-block breadcrumb-icon-block">
	                <div id="brad"></div>
	            </div>
	         </div>
        </div>
    </div>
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
    </div>
    <div class="card">
        @if ($message = Session::get('success'))
            <div class="alert alert-success" style="margin-top: 2%" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <p style="color:#fff">{{ $message }}</p>
            </div>
        @endif
    </div>
    <!-- Row end -->
    <!-- Task Details start -->
    <!-- Row start -->
    <div class="row">
        <div class="col-xl-4 col-lg-5 col-md-6 push-lg-7 push-xl-8 push-md-6 task-detail-right">
            
            <div class="card">
                <div class="card-header">
                    <h5 class="card-header-text"><i class="icofont icofont-ui-note"></i> Status</h5>
                </div>
                <div class="card-block">
                    <div id="remarks_load" style="max-height: 250px;overflow-y: auto;display: flex;" class="test_scroller">
                        @if($appointment->status == 1)
                        <span class="badge badge-success" style="margin-right: 5%;">Completed</span>
                        @else
                        <span class="badge badge-danger" style="margin-right: 5%;">Not Completed</span>
                        @endif
                        <form action="{{url('web/appointment/status/')}}/{{$appointment->id}}" method="post" class="status">
                              {{ csrf_field() }}
                          <input class='switchery' type="checkbox" @if($appointment->status == 1) checked @endif name="status" />
                        </form>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h5 class="card-header-text">
                       <i class="icofont icofont-edit"></i> Created At
                    </h5>
                </div>
                <div class="card-block">
                    <div id="remarks_load" style="max-height: 250px;overflow-y: auto;" class="test_scroller">
                        {{ date('d M Y', strtotime($appointment->created_at)) }} at 
                        {{ date('H:i:s', strtotime($appointment->created_at)) }}
                    </div>
                </div>
            </div>
            <div class="card">
				<div class="card-header">
					<h5 class="card-header-text">
						<i class="icofont icofont-file-alt"></i> Required Documents (Lead)
					</h5>
				</div>
			
			</div>

     
            <div class="card">
                <div class="card-header">
                    <h5 class="card-header-text">
                       <i class="icofont icofont-edit"></i> Notes
                    </h5>
                </div>
                <div class="card-block">
                    <div id="notes" style="max-height: 250px;overflow-y: auto;" class="test_scroller">
                        {{ $appointment->message }}
                    </div>
                </div>
            </div>

        </div>
        <div class="col-xl-8 col-lg-7 col-md-6 pull-lg-5 pull-xl-4 pull-md-6">
            
            <div class="card">
				<div class="card-header" style="position: relative;">
					<h5 class="card-header-text" style="color: #1b8bf9;font-size: 15px;">
						{{ $appointment->full_name }} 
					</h5>
					<span style="position: absolute;bottom: -10px;left: 20px;">Appointment Number : <span style="font-weight: bold;">{{ $appointment->appointment_number }}</span></span>
				</div>
				<div class="card-block" style="padding: 1.25rem;">
					<div class="new-task">
						<div class="to-do-list" style="padding-bottom: 10px;margin-bottom: 10px;">
							
						</div>
						<div class="to-do-list">
                            <div class="rkmd-checkbox checkbox-rotate">
                                <span class="font-blue" data-toggle="tooltip" title="Office"><span class="icofont icofont-institution"> </span></span>
                                <label style="text-transform: none" data-toggle="tooltip" title="Office">{{$appointment->office->name}}</label>
                            </div>
                        </div>
                        <div class="to-do-list">
							<div class="rkmd-checkbox checkbox-rotate">
								<span class="font-blue" data-toggle="tooltip" title="Email"><span class="icofont icofont-envelope"> </span></span>
								<label style="text-transform: none" data-toggle="tooltip" title="Email">{{ $appointment->email }}</label>
							</div>
						</div>
						<div class="to-do-list">
							<div class="rkmd-checkbox checkbox-rotate">
								<span class="font-blue" data-toggle="tooltip" title="Contact"><span class="icofont icofont-ui-cell-phone"> </span> </span>
								<label style="text-transform: none" data-toggle="tooltip" title="Contact">{{ $appointment->contact_number }}</label>
							</div>
						</div>
						<div class="to-do-list">
							<div class="rkmd-checkbox checkbox-rotate">
								<span class="font-blue" data-toggle="tooltip" title="Service"><span class="icofont icofont-network"> </span></span>
								<label style="text-transform: none" data-toggle="tooltip" title="Service">{{@$appointment->service->name}},&nbsp;{{@$appointment->preferred_country}}</label>
							</div>
						</div>
                        <div class="to-do-list">
                            <div class="rkmd-checkbox checkbox-rotate">
                                <span class="font-blue" data-toggle="tooltip" title="Counselor"><span class="icofont icofont-military"> </span></span>
                                <label style="text-transform: none" data-toggle="tooltip" title="Counselor">{{@$appointment->counsellor->name}}</label>
                            </div>
                        </div>
					</div>
				</div>
			</div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-header-text"><i class="icofont icofont-edit"></i> Last Remarks</h5>
                </div>
                <div class="card-block">
                    {!! Form::open(array('route' => ['web-appointment_note-store', $appointment->id],'method'=>'POST','enctype'=>'multipart/form-data')) !!}
                    <div class="col-md-12">
                        <div class="md-input-wrapper">
                            <textarea name="remarks" style="margin-top: 1%" class="md-form-control" id="remarks" required="required"></textarea>
                            <label>Remarks</label>
                            <span class="md-line"></span>
                            <span class="md-line"></span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="md-input-wrapper">
                            <input type="submit" class="btn btn-success pull-right md-form-control f-right" value="Save" >
                        </div>
                    </div>
                    {!! Form::close() !!}
                    @if(count($remark_notes)>0)
                    <div class="col-md-12" style="position: relative;">
                        <div class="md-input-wrapper">
                            <div class="card-header" style="position: absolute;padding-left: 0px;top: 0;left: -11px;">
                                <h5 class="card-header-text">All Remarks</h5>
                            </div>
                            <ol style="padding-left: 0px;margin-top: 47px;">
                                @foreach($remark_notes as $remark)
                                <li style="margin-bottom: 3px;padding-left: 8px;">{{ $remark->note }}&nbsp;(Created By : {{ $remark->user->name }} at 
                                    {{ date('d M Y', strtotime($remark->created_at)) }} - 
                                    {{ date('H:i:s', strtotime($remark->created_at)) }})
                                </li>
                                @endforeach
                            </ol>
                        </div>
                    </div>
                    @else
                    @endif
            </div>
    </div>
</div>


@push('js')

    <!-- counter js -->
  	<script src="{{ asset('/admin/assets/js/jquery.countdown.js') }}"></script>
    <!-- custom task detail js -->
  	<script type="text/javascript" src="{{ asset('/admin/assets/js/task-detail.js') }}"></script>
  	<script type="text/javascript">
        
        $('textarea.my-editor3').ckeditor({
            filebrowserImageBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Images',
            filebrowserImageUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Images&_token={{csrf_token()}}',
            filebrowserBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Files',
            filebrowserUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Files&_token={{csrf_token()}}'
        });
  	</script>
  <!-- Highliter js -->
   <script type="text/javascript" src="{{ asset('/admin/assets/js/shCore.js') }}"></script>
   <script type="text/javascript" src="{{ asset('/admin/assets/js/shBrushJScript.js') }}"></script>
   <script type="text/javascript" src="{{ asset('/admin/assets/js/shBrushXml.js') }}"></script>
   
   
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
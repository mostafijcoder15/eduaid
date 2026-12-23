@extends('admin.layout.master')
 
@section('content')

<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/adapters/jquery.js') }}"></script>
<!-- bash syntaxhighlighter css -->
<link type="text/css" rel="stylesheet" href="{{ asset('/admin/assets/css/shCoreDjango.css') }}" />
   <!-- Font Awesome -->
<link href="{{ asset('/admin/assets/css/font-awesome.min.css') }}" rel="stylesheet" type="text/css">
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
                            <a href="{{ url('crm/user_tasks') }}">
                                <span class="icofont icofont-double-right"> </span> 
                                {{ $page_name }}
                            </a>
                        </li>
                    </ul>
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
        {{-- <div class="col-xl-4 col-lg-5 col-md-6 push-lg-7 push-xl-8 push-md-6 task-detail-right">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-header-text">
                       <i class="icofont icofont-plus"></i> Add Note
                    </h5>
                </div>
                <div class="card-block">
                    <div class="col-md-12">
                        <div class="md-input-wrapper">
                            <textarea name="description4"  style="margin-top: 1%" class="md-form-control" id="note" required="required"></textarea>
                            <label>Description</label>
                            <span class="md-line"></span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="md-input-wrapper">
                            <span class="btn btn-success pull-right md-form-control sub33" >Save</span>
                        </div>
                    </div>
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
                        
                    </div>
                </div>
            </div>
        </div> --}}
        <div class="col-xl-12 col-lg-12 col-md-12">

			<div class="row m-b-30">
				<div class="col-md-12">
					<ul class="nav nav-tabs md-tabs" role="tablist">
						<li class="nav-item">
							<a class="nav-link active task_btn" data-toggle="tab" id="task_add_form" href="#home3" role="tab">
                                <i class="fa fa-tasks"></i> 
                                New Task
                            </a>
							<div class="slide"></div>
						</li>
						<li class="nav-item app_btn">
							<a class="nav-link" data-toggle="tab" href="#profile3" role="tab">
                                <i class="zmdi zmdi-account-calendar"></i> 
                                Appointment
                            </a>
							<div class="slide"></div>
						</li>
						<!--<li class="nav-item phn_btn">-->
						<!--	<a class="nav-link" data-toggle="tab" href="#messages3" role="tab">-->
      <!--                          <i class="zmdi zmdi-account-box-phone"></i> -->
      <!--                          Phone-->
      <!--                      </a>-->
						<!--	<div class="slide"></div>-->
						<!--</li>-->
						<!--<li class="nav-item msg_btn">-->
						<!--	<a class="nav-link" data-toggle="tab" href="#settings3" role="tab">-->
      <!--                          <i class="zmdi zmdi-email"></i> -->
      <!--                          Email-->
      <!--                      </a>-->
						<!--	<div class="slide"></div>-->
						<!--</li>-->
					</ul>
					<!-- Tab panes -->
					<div class="card">
						<div class="tab-content">
							<div class="tab-pane active" id="home3" role="tabpanel">
                                <div class="card" style="padding: 10px">
                                    <div id="task_add">
                                        
                                    </div>
                                    
                                </div> 
							</div>
							<div class="tab-pane" id="profile3" role="tabpanel">
								<div class="card" style="padding: 10px">
                                    <div id="app_add">
                                        
                                    </div>

                                </div> 
							</div>
							<div class="tab-pane" id="messages3" role="tabpanel">
								<div class="card" style="padding: 10px">
                                    <div id="phone_add">
                                        
                                    </div>
                                </div>
							</div>
							<div class="tab-pane" id="settings3" role="tabpanel">
								<div class="card" style="padding: 10px">
                                    <div id="msg_add">
                                        
                                    </div>                        
                                </div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!--<div class="card">-->
			<!--	<div class="card-header">-->
			<!--		<h5 class="card-header-text text-center" style="color: #1b8bf9;">Tasks</h5>-->
			<!--	</div>-->
			<!--</div>-->
			
			<!--<div id="ajaxContent">-->
				
			<!--</div>-->
			
        </div>
    </div>
    <!-- Row end -->
    <!-- Task Details end -->
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                
                <div class="card-block button-list notifications" style="display: none">
                   

                   

                   <a href="#!" class="btn btn-success s6 waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>

                   <a href="#!" class="btn btn-success s12 waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>

                   <a href="#!" class="btn btn-warning waves-effect" data-type="warning">Warning</a>

                   <a href="#!" class="btn btn-danger waves-effect d6" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>

                   <a href="#!" class="btn btn-danger waves-effect d12" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>

                   <a href="#!" class="btn btn-success s99 waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>

                </div>
            </div>
        </div>
    </div>
</div>


<script type="text/javascript">
    
    
</script>
@push('styles')
<style type="text/css" media="screen">
    .card-block{
    	background: #fff;
    }	
    .cke_editor_description{
        margin-top: 2% !important
    }
    .cke_editor_description1{
        margin-top: 2% !important
    }
    .cke_editor_description22{
        margin-top: 2% !important
    }
    .cke_editor_description3{
        margin-top: 2% !important
    }
    .cke_editor_description4{
        margin-top: 2% !important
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
</style>
@endpush

@push('js')

    <!-- counter js -->
  	<script src="{{ asset('/admin/assets/js/jquery.countdown.js') }}"></script>
    <!-- custom task detail js -->
  	<script type="text/javascript" src="{{ asset('/admin/assets/js/task-detail.js') }}"></script>
  	<script type="text/javascript">
        /*CKEDITOR.replace( 'description', {
            height: '70px',
        });*/
        
	    
        
        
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
      SyntaxHighlighter.all();
    
    $('document').ready(function(){

        var advance1;
        var falseMsg;
        var trueMsg;
        var title;
        var msg;
      	load_tasks();
      	load_tasks_app();
        //load_activity();
        //load_statuses();
        //load_notes();
        task_add();
        $('.datetimepicker1').datetimepicker({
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
        $('body').on('click','.app_btn',function(){
            appointment_add();
        });
        $('body').on('click','.task_btn',function(){
            task_add();
        });
        $('body').on('click','.phn_btn',function(){
            phone_add();
        });
        $('body').on('click','.msg_btn',function(){
            msg_add();
        });
        
        
        

        
        
    });
    function task_add(){
        var url = "{{ url('crm/user/task_add_form') }}";
        $('#task_add').load(url);
    }
    function load_tasks(){
        var url = "{{ url('crm/user/get_user_tasks') }}";
        $('#ajaxContent').load(url);
    }
    function appointment_add(){
        var url = "{{ url('crm/user/app_add_form') }}";
        $('#app_add').load(url);
    }
    
    function load_tasks_app(){
        var url = "{{ url('crm/user/get_user_tasks_app') }}";
        $('#ajaxAppContent').load(url);
    }
    
    function phone_add(){
        var url = "{{ url('crm/user/phone_add_form') }}";
        $('#phone_add').load(url);
    }
    function msg_add(){
        var url = "{{ url('crm/user/msg_add_form') }}";
        $('#msg_add').load(url);
    }
    /*
    function load_activity(){
        var url = "{{ url('crm/get_activity') }}/";
        $('#acc_list').load(url);
    }
    function load_statuses(){
        var url = "{{ url('crm/get_statuses') }}/";
        $('#brad').load(url);
    }
    function load_notes(){
        var url = "{{ url('crm/get_notes') }}/";
        $('#notes').load(url);
    }
    */
   </script>
   
   <script src="{{ asset('/admin/assets/js/custom_notification.js') }}"></script>
@endpush
@endsection
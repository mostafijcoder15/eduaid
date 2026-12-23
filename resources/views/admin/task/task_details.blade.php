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
<div class="card">
    
    <div class="card-block button-list notifications" style="display: none">
       <a href="#!" class="btn btn1 btn-success s3 waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>

       <a href="#!" class="btn btn1 btn-success s7 waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>

       <a href="#!" class="btn btn1 btn-success s8 waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>

       <a href="#!" class="btn btn1 btn-warning waves-effect" data-type="warning">Warning</a>


       <a href="#!" class="btn btn1 btn-danger waves-effect d3" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>

       <a href="#!" class="btn btn1 btn-danger waves-effect d7" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>

       <a href="#!" class="btn btn1 btn-danger waves-effect d8" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>


    </div>
</div>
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
                        @if(!empty($lead))
                        <li>
                            <a href="{{ url('crm/lead-details') }}/{{ $lead->slug }}">
                                <span class="icofont icofont-double-right"> </span> 
                                {{ $lead->first_name }} {{ $lead->last_name }}
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
	<div class="row" >
		<div class="col-xl-12 col-md-12">
				<div class="card b-l-primary">
					<div class="card-header">
						<a href="" class="card-title">
							{{ $task->name }}
						</a>
						<br>
						@if(!empty($lead))
						<a href="{{ url('crm/lead-details') }}/{{ $lead->slug }}">{{ $lead->first_name }} {{ $lead->last_name }}</a>
						@else
						<span style="font-size: 11px;   font-weight: bold;">
							Created By :
						<a href="{{ url('crm/lead-details') }}/{{ $task->id }}" style="color:#272727;font-size: 11px;"> {{ $task->user->name ?? '' }}</a>
						</span>
						

						 
						@endif
						<span class="label label-default f-right m-t-5"> {{ date('F j,Y',strtotime($task->created_at)) }} </span>
					</div>
					<div class="card-block">
						<div class="row">
							<div class="col-sm-12">
								<p class="task-detail">
									{!! $task->description !!}
								</p>
								@if($task->due_date || $task->call_date)
									<p>
										<strong> @if($task->due_date) Due @elseif($task->call_date) Call Time @endif  : </strong><strong class="label label-danger">
											@if($task->due_date)
												{{ date('F j,Y',strtotime($task->due_date)) }}
											@elseif($task->call_date)
												{{ date('F j,Y',strtotime($task->call_date)) }}
											@endif
										</strong>
									</p>
								@endif
							</div>
							<!-- end of col-sm-8 -->
						</div>
						<!-- end of row -->
					</div>
					<!-- end of card-block -->
					<div class="card-footer">
						<div class="task-list-table">
							
						</div>
						<div class="task-board">
							
							<div class="dropdown-secondary dropdown">
								<button class="btn btn-@if($task->priority_level==0)primary @elseif($task->priority_level==1)warning @elseif($task->priority_level==2)danger @endif  btn-mini dropdown-toggle waves-effect waves-light" type="button" id="dropdown1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
									<span class="value_text_{{ $task->id }}">
										@if($task->priority_level==0)
											Low
										@elseif($task->priority_level==1)
											Medium
										@elseif($task->priority_level==2)
											High
										@endif
									</span>
									
								</button>
								<div class="dropdown-menu" aria-labelledby="dropdown1" data-dropdown-in="fadeIn" data-dropdown-out="fadeOut">
									<a class="dropdown-item waves-light waves-effect @if($task->priority_level==2) active @endif task_priority" href="#!" data-task_id="{{ $task->id }}" data-value="2">
										<span class="point-marker bg-danger"></span>
										Highest priority
									</a>
									<a class="dropdown-item waves-light waves-effect task_priority @if($task->priority_level==1) active @endif" href="#!" data-task_id="{{ $task->id }}" data-value="1">
										<span class="point-marker bg-warning"></span>
										Medium priority
									</a>
									<a class="dropdown-item waves-light waves-effect @if($task->priority_level==0) active @endif task_priority" href="#!" data-task_id="{{ $task->id }}" data-value="0">
										<span class="point-marker bg-info"></span>
										Low priority
									</a>
								</div>
								<!-- end of dropdown menu -->
							</div>
							<div class="dropdown-secondary dropdown" style="min-height:26px">
								<button class="btn btn-@if($task->status==0)danger @elseif($task->status==1)success @endif btn-mini dropdown-toggle waves-light bg-white b-none txt-muted " type="button"  id="dropdown2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
									<span class="btn_text_{{ $task->id }}" style="color:#fff">
										@if($task->status==0)
											Open
										@elseif($task->status==1)
											Closed
										@endif
									</span>
									
								</button>
									<div class="dropdown-menu" aria-labelledby="dropdown2" data-dropdown-in="fadeIn" data-dropdown-out="fadeOut">
										<a class="dropdown-item waves-light waves-effect @if($task->status==0) active @endif task_status" href="#!" data-task_id="{{ $task->id }}" data-value="0">
											Open
										</a>
										<a class="dropdown-item waves-light waves-effect @if($task->status==1) active @endif task_status" href="#!" data-task_id="{{ $task->id }}" data-value="1">
											Closed
										</a>
									</div>
								<!-- end of dropdown menu -->
							</div>
							<div class="dropdown-secondary dropdown" style="min-height:26px">
								
								<button class="btn btn-primary btn-mini waves-effect waves-light task_edit_btn" type="button" data-task_id="{{ $task->id }}">
									<i class="icofont icofont-edit"></i> 
									Edit
								</button>
							</div>
						</div>
						<!-- end of pull-right class -->
					</div>
					<!-- end of card-footer -->
				</div>
				<div class="card edit_{{ $task->id }}" style="display:none">
					<div class="task_edit_{{ $task->id }}">
						
					</div>
				</div>
				<div class="card view_comment">
				    <div class="card-header">
				        <h5 class="card-header-text"><i class="icofont icofont-comment m-r-5"></i>Comments</h5>
				    </div>
				    <div class="card-block">
				        <ul class="media-list">
				        	@foreach($task->comments as $comment)
				            <li class="media">
				                <div class="media-body">
				                    <h6 class="media-heading txt-primary">
				                    @foreach($users as $author)
				                    	@if($comment->created_by==$author->id)
				                    		{{ $author->name }}
				                    	@endif
				                    @endforeach
				                    <span class="f-12 text-muted m-l-5">{{ date('F j,Y g:ia',strtotime($comment->created_at)) }}</span></h6>
				                    <p>{{ $comment->comment }}</p>
				                  
				                    <hr>
				                </div>
				            </li>
				            @endforeach
				        </ul>
				        <div class="md-float-material d-flex">
				            <div class="md-group-add-on p-relative col-lg-8">
				                <span class="md-add-on">
				          <i class="icofont icofont-comment"></i>
				          </span>
				                <div class="md-input-wrapper">
				                    <input type="text" name="comment_{{ $task->id }}" id="comment_{{ $task->id }}" class="md-form-control">
				                    <label>Write Comment</label>
				                </div>
				            </div>
				            <div class="col-lg-4 text-right">
				                <button type="button" class="btn btn-primary waves-effect waves-light cmnt_add_btn" data-task_id="{{ $task->id }}">
				                    <i class="icofont icofont-plus"></i>
				                    <span class="m-l-10">Add Comment</span>
				                </button>
				            </div>
				        </div>
				    </div>
				</div>
			<!-- end of card -->
		</div>
	</div>
</div>
<style type="text/css">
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
<script type="text/javascript">
	var title;
    var msg;
	$('.task_priority').on('click',function(e){
		e.preventDefault();
		var task_id = $(this).data('task_id');
		var value 	= $(this).data('value');
		$('.task_priority').removeClass("active");
		$(this).addClass("active")
		if(value == 0){
			if($("#dropdown1").hasClass("btn-warning")){
				$("#dropdown1").removeClass("btn-warning");
			}
			if($("#dropdown1").hasClass("btn-danger")){
				$("#dropdown1").removeClass("btn-danger");
			}
			$("#dropdown1").addClass("btn-primary");
			$(".value_text_"+task_id).html('Low');
		} else if(value == 1){
			if($("#dropdown1").hasClass("btn-primary")){
				$("#dropdown1").removeClass("btn-primary");
			}
			if($("#dropdown1").hasClass("btn-danger")){
				$("#dropdown1").removeClass("btn-danger");
			}
			$("#dropdown1").addClass("btn-warning");
			$(".value_text_"+task_id).html('Medium');
		} else if(value == 2){
			if($("#dropdown1").hasClass("btn-primary")){
				$("#dropdown1").removeClass("btn-primary");
			}
			if($("#dropdown1").hasClass("btn-warning")){
				$("#dropdown1").removeClass("btn-warning");
			}
			$("#dropdown1").addClass("btn-danger");
			$(".value_text_"+task_id).html('High');
		}
		var r = confirm("Do You Really Want To Cahnage The Priority?");
		if (r == true) {
		    var url = "{{ url('crm/change_priority') }}/"+task_id+'/'+value;
	        $.get(url, function(data, status){
		        if(data.success){
                    title = "Success ! ";
                    msg   = data.success;
                    load_tasks();
                    $('.s8').click();
                    
                } else if(data.error) {
                    title = "Error !";
                    msg   = data.error;
                    $('.d8').click();
                }  
		    });
		} else {
		    
		}
	});
	$('.task_status').on('click',function(e){
		e.preventDefault();
		var task_id = $(this).data('task_id');
		var value 	= $(this).data('value');
		$('.task_status').removeClass("active");
		$(this).addClass("active")
		if(value == 0){
			if($("#dropdown2").hasClass("btn-success")){
				$("#dropdown2").removeClass("btn-success");
			}
			$("#dropdown2").addClass("btn-danger");
			$(".btn_text_"+task_id).html('Open');
		} else if(value == 1){
			if($("#dropdown2").hasClass("btn-danger")){
				$("#dropdown2").removeClass("btn-danger");
			}
			$("#dropdown2").addClass("btn-success");
			$(".btn_text_"+task_id).html('Closed');
		} 
		var r = confirm("Do You Really Want To Cahnage The Status?");
		if (r == true) {
		    var url = "{{ url('crm/change_user_task_status') }}/"+task_id+'/'+value;
	        $.get(url, function(data, status){
		        if(data.success){
                    title = "Success ! ";
                    msg   = data.success;
                    load_tasks();
                    $('.s7').click();
                    
                } else if(data.error) {
                    title = "Error !";
                    msg   = data.error;
                    $('.d7').click();
                }
		    });
		} else {
		    
		}
	});
	$(document).ready(function(){
		
		$('.cmnt_add_btn').on('click',function(e){
	        e.preventDefault();
	        var task_id = $(this).data('task_id');
	        var comment = $('#comment_'+task_id).val();
	        var u_name = "{{ Auth::user()->name }}";
	        if(comment != ''){
	            $.ajax({
	                url:"{{url('crm/comment_add')}}/"+task_id,
	                type:"POST",
	                dataType:'json',
	                data:{"_token": "{{ csrf_token() }}","task_id":task_id,"comment":comment},
	                success: function(data) {
	                	if(data.success){
	                		$('#comment_'+task_id).val('');
	                		title = "Success ! ";
	                    	msg   =	"Comment Added Successfully !";
	                    	$('.media-list').append('<li class="media">'
				                +'<div class="media-body">'
				                +'    <h6 class="media-heading txt-primary">'+u_name+'<span class="f-12 text-muted m-l-5">Just now</span></h6>'
				                +'    <p>'+comment+'</p>'
				                +'    <hr>'
				                +'</div>'
				            	+'</li>'
			            	);
			            	$('.s3').click();
	                	} else if(data.error){
	                		title = "Error !";
	                    	msg   =	data.error;
	                    	$('.d3').click();
	                	}
	                    
	                    
	                }
	            });
	        } else {
	        	title = "Error  !";
	            msg   =" Please Enter Comment !";
	            $('.d3').click();
	        }
	    });
	    $('.task_edit_btn').on('click',function(e){
	    	e.preventDefault();
	    	var task_id = $(this).data('task_id');
	    	var aurl = "{{ url('crm/user_task_edit') }}/"+task_id;
	    	$('.edit_'+task_id).show();
	    	$('.task_edit_'+task_id).load(aurl);
	    	
	    })
	});
	
    $('.notifications > .btn1').on('click',function(e){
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
    .cke_editor_description2{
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
    
    </script>
   
   <script src="{{ asset('/admin/assets/js/custom_notification.js') }}"></script>
@endpush
@endsection
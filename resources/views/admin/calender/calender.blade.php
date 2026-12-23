@extends('admin.layout.master')
 
@section('content')

<link rel='stylesheet' href='{{ asset('/lib/cupertino/jquery-ui.min.css') }}' />
<link href='{{ asset('/css/fullcalendar.min.css')}}' rel='stylesheet' />
<link href='{{ asset('/css/fullcalendar.print.min.css')}}' rel='stylesheet' media='print' />
{{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.42/css/bootstrap-datetimepicker.min.css"> --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src='{{ asset('/lib/moment.min.js')}}'></script>
<script src='{{ asset('/js/fullcalendar.min.js')}}'></script>
{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.42/js/bootstrap-datetimepicker.min.js"></script> --}}
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<div class="clearfix"></div>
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

    @if ($message = Session::get('FlsMsg'))
        <div class="alert alert-success" style="margin-top: 2%" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <p style="color:#fff">{{ $message }}</p>
        </div>
    @endif

</div>
<div class="tab-list">
	<!-- Row Starts -->
    <div class="row">
        <div class="col-md-12 p-0">
            <div class="card">
            	<div class="card-header">
                    <h5 class="card-header-text">Task Calender</h5>
                </div>
                <div class="card-block">
                	<div id='calendar'></div>
                </div>
           	</div>
        </div>
    </div>
</div>


<form action="{{ url('crm/addTask') }}" method="POST" name="dead_doc">
    {{ csrf_field() }}

<div class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Create new task</h4>
      </div>
      <div class="modal-body modal-clander">
        <div class="row">
          <div class="col-xs-12">
          	<div class="form-group">
	            <label for="title">Task title</label>
	            <input type="text" name="name" id="name" class="form-control">          		
          	</div>
          </div>
        </div>
        <div class="row">
          <div class="col-xs-6">
          	<div class="form-group">
	            <label for="starts-at">Task Type</label>
	            <select name="type" id="type" class="form-control">
	            	<option value="1">New Task</option>
	            	<option value="2">Appointment</option>
	            	<option value="3">Phone</option>
	            	<option value="4">Email</option>
	            </select>          		
          	</div>
          </div>
          <div class="col-xs-6">
          	<div class="form-group">
	            <label for="starts-at">Date</label>
	            <input type="text" name="due_date" id="starts-at" class="form-control">          		
          	</div>

          </div>
        </div>
        <div class="row">
          <div class="col-xs-12">
          	<div class="form-group">
	            <label for="ends-at">Details</label>
	            <textarea name="description" id="" rows="4" class="form-control"></textarea>          		
          	</div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" id="save-event">Submit</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
</form>

<style type="text/css">
	.fc-time{
		/*display: none !important;*/
	}
	.modal-body.modal-clander .form-control {
	    border-radius: 0;
	}
	.modal-body.modal-clander select#type {
    	height: 36px;
	}
</style>
<script>

	$(document).ready(function() {


		$('#calendar').fullCalendar({
			theme: true,
			header: {
				left: 'prev,next today',
				center: 'title',
				right: 'month,agendaWeek,agendaDay,listMonth'
			},
			defaultDate: '{{ date('Y-m-d',time()) }}',
			navLinks: true, // can click day/week names to navigate views

			selectable: true,
			selectHelper: true,
			select: function(start, end) {

			 var strdate = new Date(start);
			 var date = moment(strdate).format('DD/MM/YYYY HH:MM');
			 // document.getElementById('starts-at').value = date;
			 // alert(date); 

			    // Display the modal.
			    // You could fill in the start and end fields based on the parameters
			    if(moment().isBefore(end)){
    				$('#starts-at').val(date);
    				$("#starts-at").flatpickr({
    					enableTime: true,
    		   		    dateFormat: "d/m/Y H:i",
    				});
    			    $('.modal').modal('show');
		    	} 

			  },

			editable: false,
			eventLimit: true, // allow "more" link when too many events

			events: [
				@foreach($tasks as $task)
					{
						title: '{{ $task->name }} -{{ $task->user->name  }}  @if($task->priority_level==0){{ "(Low)" }}@elseif($task->priority_level==1){{ "(Medium)" }}@else {{ "(High)" }}@endif',
						textColor :'#fff',
						url:'{{ url("crm/task_details") }}/{{ $task->id }}',
						@if($task->priority_level==2 && $task->status==0)
							color  : '#ff5252',	
						@elseif($task->priority_level==1 && $task->status==0)
							color  : '#f57c00',
						@elseif($task->priority_level==0 && $task->status==0)
							color  : '#40c4ff',
						@elseif($task->status==1)
							color  : '#4CAF50',
						@else
							color  : '#f57c00',
						@endif
						@if($task->call_date)
						start: '{{ date('Y-m-d H:i:s',strtotime($task->call_date)) }}'
						@else
						start: '{{ date('Y-m-d H:i:s',strtotime($task->due_date)) }}'
						@endif
					}@if(!$loop->last),@endif
				@endforeach
			]

		});

	//	$("#starts-at").datetimepicker();
		
	});

</script>
@endsection
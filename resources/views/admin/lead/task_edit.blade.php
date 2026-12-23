<div class="row" style="display: none">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-block button-list notifications" >
                <a href="#!" class="btn btn-success a2 waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>
                <a href="#!" class="btn btn-danger waves-effect b2" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>
            </div>
        </div>
    </div>
</div>
<div class="row" style="padding: 20px">
    <div class="col-md-12">
        <span class="btn btn-danger waves-effect pull-right edit_hide" data-task_id="{{ $task->id }}"><i class="icofont icofont-close-line"></i></span>
    </div>
</div>
<div class="row" style="padding: 20px">
    <div class="col-md-12">
        <div class="md-input-wrapper">
            <input type="text" name="name" value="{{ $task->name }}" id="name113" class="md-form-control" required="required">
            <label>Title</label>
            <span class="md-line"></span>
        </div>
    </div>
    <div class="col-md-12">
        <div class="md-input-wrapper">
            <textarea name="description" style="margin-top: 1%" class="md-form-control my-editora" required="required">
                {{ $task->description }}
            </textarea>
            <label>Description</label>
            <span class="md-line"></span>
        </div>
    </div>
    <div class="col-md-12">
        <div class="md-input-wrapper">
            <label>
                @if($task->type != 2)
                    Due Date
                @else
                    Call Time
                @endif
            </label>
            <span class="md-line"></span>
        </div>
    </div>
    <div class="col-md-12" style="margin-top: 3%">
        <div class="form-group">
            <div class="input-group date datetimepicker1a">
                <input type="text" name="date" id="date113"  class="form-control">
                <span class="input-group-addon bg-primary">
                             <span class="icofont icofont-ui-calendar"></span>
                </span>
            </div>
        </div>
    </div>
    @if($task->location)
    <div class="col-md-12">
        <div class="md-input-wrapper">
            <input type="text" name="location" value="{{ $task->location }}" id="loc113" class="md-form-control" required="required">
            <label>Location</label>
            <span class="md-line"></span>
        </div>
    </div>
    @endif
    <input type="hidden" name="type" id="type11" value="{{ $task->type }}">
    <div class="col-md-12">
        <div class="md-input-wrapper">
            <span class="btn btn-success pull-right md-form-control suba" data-task_id="{{ $task->id }}">Update</span>
        </div>
    </div>
</div>
<script type="text/javascript">
    $('textarea.my-editora').ckeditor({
        filebrowserImageBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Images',
        filebrowserImageUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Images&_token={{csrf_token()}}',
        filebrowserBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Files',
        filebrowserUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Files&_token={{csrf_token()}}'
    });
    $('.suba').on('click',function(e){
        e.preventDefault();
        var location ='';
        var description = $( 'textarea.my-editora' ).val();
        var name    = $('#name113').val();
        var date    = $('#date113').val();
        var type    = $('#type113').val();
        var task_id = $(this).data('task_id');
        @if($task->location)
             location    = $('#loc113').val();
        @endif
        var CSRF_TOKEN = "{{csrf_token()}}";
        $.ajax({
            url:"{{url('crm/task-edit')}}/"+lead_id+"/"+task_id,
            type:"POST",
            dataType:'json',
            data:{"_token": "{{ csrf_token() }}","description":description,'name':name,'date':date,'type':type,"location":location},
            success: function(data) {
                if(data.success){
                    title = "Success ! ";
                    msg   = data.success;
                    $('#name1').val('');
                    $('#date1').val('');
                    $( 'textarea.my-editor' ).val('');
                    $('.a2').click();
                    load_tasks();
                    load_activity();
                } else if(data.error) {
                    title = "Error !";
                    msg   = data.error;
                    $('.b2').click();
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
                $('.b2').click();
            }
        });
    });
    $('.notifications > .a2').on('click',function(e){
        e.preventDefault();
        var nFrom = $(this).attr('data-from');
        var nAlign = $(this).attr('data-align');
        var nIcons = $(this).attr('data-icon');
        var nType = $(this).attr('data-type');
        var nAnimIn = $(this).attr('data-animation-in');
        var nAnimOut = $(this).attr('data-animation-out');
        notify(nFrom, nAlign, nIcons, nType, nAnimIn, nAnimOut,title,msg);
    });
    $('.datetimepicker1a').datetimepicker({
        defaultDate: "@if($task->type != 2){{ date('Y-m-d h:i',strtotime($task->due_date)) }} @else {{ date('Y-m-d h:i',strtotime($task->call_date)) }}  @endif",
        icons: {
            time: "icofont icofont-clock-time",
            date: "icofont icofont-ui-calendar",
            up: "icofont icofont-rounded-up",
            down: "icofont icofont-rounded-down",
            next: "icofont icofont-rounded-right",
            previous: "icofont icofont-rounded-left"
        }
    });
    $('.edit_hide').on('click',function(){
        var task_id   =   $(this).data('task_id');
        $('.edit_'+task_id).hide();
    });
</script>
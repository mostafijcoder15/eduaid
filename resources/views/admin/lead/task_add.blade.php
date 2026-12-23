<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-block button-list notifications" style="display: none">
                <a href="#!" class="btn btn-success s2 waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>
                <a href="#!" class="btn btn-danger waves-effect d2" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="md-input-wrapper">
            <input type="text" name="name" id="name1" class="md-form-control" required="required">
            <label>Title</label>
            <span class="md-line"></span>
        </div>
    </div>
    <div class="col-md-12">
        <div class="md-input-wrapper">
            <textarea name="description"  style="margin-top: 1%" class="md-form-control my-editor" required="required"></textarea>
            <label>Description</label>
            <span class="md-line"></span>
        </div>
    </div>
    <div class="col-md-12">
        <div class="md-input-wrapper">
            <label>Due Date</label>
            <span class="md-line"></span>
        </div>
    </div>
    <div class="col-md-12" style="margin-top: 3%">
        <div class="form-group">
            <div class="input-group date datetimepicker11">
                <input type="text" name="date" id="date1" class="form-control">
                <span class="input-group-addon bg-primary">
                             <span class="icofont icofont-ui-calendar"></span>
                </span>
            </div>
        </div>
    </div>
    <input type="hidden" name="type" id="type1" value="0">
    <div class="col-md-12">
        <div class="md-input-wrapper">
            <span class="btn btn-success pull-right md-form-control sub" >Save</span>
        </div>
    </div>
</div> 

 <div class="row" style="margin-top: 20px;">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header" style="background: #f5f4f0;">
                <h5 class="card-header-text text-center" style="color: #1b8bf9;">Tasks</h5>
            </div>
        </div>
        
        <div id="ajaxContent">
            
        </div>
    </div>
</div> 
 
<script type="text/javascript"> 

    $(document).ready(function(){ 
        load_tasks();  

    });
 

    $('textarea.my-editor').ckeditor({
        filebrowserImageBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Images',
        filebrowserImageUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Images&_token={{csrf_token()}}',
        filebrowserBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Files',
        filebrowserUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Files&_token={{csrf_token()}}'
    });
    $('.sub').on('click',function(e){
        e.preventDefault();
        
        var description = $( 'textarea.my-editor' ).val();
        var name    = $('#name1').val();
        var date    = $('#date1').val();
        var type    = $('#type1').val();
        var CSRF_TOKEN = "{{csrf_token()}}";
        $.ajax({
            url:"{{url('crm/task-add')}}/"+lead_id,
            type:"POST",
            dataType:'json',
            data:{"_token": "{{ csrf_token() }}","lead_id":lead_id,"description":description,'name':name,'date':date,'type':type},
            success: function(data) {
                if(data.success){
                    title = "Success ! ";
                    msg   = data.success;
                    $('#name1').val('');
                    $('#date1').val('');
                    $( 'textarea.my-editor' ).val('');
                    $('.s2').click();
                    load_tasks();
                    load_activity(); 
                } else if(data.error) {
                    title = "Error !";
                    msg   = data.error;
                    $('.d2').click();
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
                $('.d2').click();
            }
        });
    });
    $('.notifications > .s2').on('click',function(e){
        e.preventDefault();
        var nFrom = $(this).attr('data-from');
        var nAlign = $(this).attr('data-align');
        var nIcons = $(this).attr('data-icon');
        var nType = $(this).attr('data-type');
        var nAnimIn = $(this).attr('data-animation-in');
        var nAnimOut = $(this).attr('data-animation-out');
        notify(nFrom, nAlign, nIcons, nType, nAnimIn, nAnimOut,title,msg);
    });
    $('.datetimepicker11').datetimepicker({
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


</script>
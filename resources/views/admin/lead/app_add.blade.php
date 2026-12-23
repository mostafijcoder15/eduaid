<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-block button-list notifications" style="display: none">
               <a href="#!" class="btn btn-success s4 waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>
               <a href="#!" class="btn btn-danger waves-effect d4" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="md-input-wrapper">
            <input type="text" name="name1" id="name2" class="md-form-control" required="required">
            <label>Title</label>
            <span class="md-line"></span>
        </div>
    </div>
    <div class="col-md-12">
        <div class="md-input-wrapper">
            <textarea name="description1"  style="margin-top: 1%" class="md-form-control my-editor1" required="required" ></textarea>
            <label>Description</label>
            <span class="md-line"></span>
        </div>
    </div>
    <div class="col-md-12">
        <div class="md-input-wrapper">
            <label>Appointment Date</label>
            <span class="md-line"></span>
        </div>
    </div>
    <div class="col-md-12" style="margin-top: 3%">
        <div class="form-group">
            <div class="input-group date datetimepicker111">
                <input type="text"  name="date1" id="date2" class="form-control">
                <span class="input-group-addon bg-primary">
                             <span class="icofont icofont-ui-calendar"></span>
                </span>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="md-input-wrapper">
            <input type="text" name="location" id="loc" class="md-form-control">
            <label>Location</label>
            <span class="md-line"></span>
        </div>
    </div>
    <input type="hidden" name="type" id="type2" value="1">
    <div class="col-md-12">
        <div class="md-input-wrapper">
            <span class="btn btn-success pull-right md-form-control sub1">Save</span>
        </div>
    </div>
</div> 

 <div class="row" style="margin-top: 20px;">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header" style="background: #f5f4f0;">
                <h5 class="card-header-text text-center" style="color: #1b8bf9;">Appointments</h5>
            </div>
        </div>
        
        <div id="ajaxAppContent">
            
        </div>
    </div>
</div>
 
<script type="text/javascript">

    $(document).ready(function(){ 
        load_app_tasks();
    }); 
     
    $('textarea.my-editor1').ckeditor({
        filebrowserImageBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Images',
        filebrowserImageUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Images&_token={{csrf_token()}}',
        filebrowserBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Files',
        filebrowserUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Files&_token={{csrf_token()}}'
    });
    $('.sub1').on('click',function(e){
        e.preventDefault();
        var description1 = $( 'textarea.my-editor1' ).val();
        var name1    = $('#name2').val();
        var date1    = $('#date2').val();
        var type1    = $('#type2').val();
        var location = $('#loc').val();
        var CSRF_TOKEN = "{{csrf_token()}}";
        $.ajax({
            url:"{{url('crm/appointment-add')}}/"+lead_id,
            type:"POST",
            dataType:'json',
            data:{"_token": "{{ csrf_token() }}","lead_id":lead_id,"description1":description1,'name1':name1,'date1':date1,'type1':type1,'location':location},
            success: function(data) {
                if(data.success){
                    title = "Success ! ";
                    msg   = data.success;
                    $('#name2').val('');
                    $( 'textarea.my-editor1' ).val('');
                    $('#date2').val('');
                    $('#loc').val('');
                    $('.s4').click();
                    //load_tasks();
                    load_activity();
                    load_app_tasks();
                } else if(data.error) {
                    title = "Error !";
                    msg   = data.error;
                    $('.d4').click();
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
                $('.d4').click();
            }
        });
    });
    $('.notifications > .s4').on('click',function(e){
        e.preventDefault();
        var nFrom = $(this).attr('data-from');
        var nAlign = $(this).attr('data-align');
        var nIcons = $(this).attr('data-icon');
        var nType = $(this).attr('data-type');
        var nAnimIn = $(this).attr('data-animation-in');
        var nAnimOut = $(this).attr('data-animation-out');
        notify(nFrom, nAlign, nIcons, nType, nAnimIn, nAnimOut,title,msg);
    });
    $('.datetimepicker111').datetimepicker({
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
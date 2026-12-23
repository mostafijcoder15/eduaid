<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-block button-list notifications" style="display: none">
                <a href="#!" class="btn btn-success s5 waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>
                <a href="#!" class="btn btn-danger waves-effect d5" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="md-input-wrapper">
            <input type="text" name="name" id="name3" class="md-form-control" required="required">
            <label>Title</label>
            <span class="md-line"></span>
        </div>
    </div>
    <div class="col-md-12">
        <div class="md-input-wrapper">
            <textarea name="description2" style="margin-top: 1%" class="md-form-control my-editor2" required="required" required="required"></textarea>
            <label>Description</label>
            <span class="md-line"></span>
        </div>
    </div>
    <div class="col-md-12">
        <div class="md-input-wrapper">
            <label>Call Date</label>
            <span class="md-line"></span>
        </div>
    </div>
    <div class="col-md-12" style="margin-top: 3%">
        <div class="form-group">
            <div class="input-group date datetimepicker1111">
                <input type="text" name="date" id="date3" class="form-control">
                <span class="input-group-addon bg-primary">
                             <span class="icofont icofont-ui-calendar"></span>
                </span>
            </div>
        </div>
    </div>
    <input type="hidden" name="type" id="type3" value="2">
    <div class="col-md-12">
        <div class="md-input-wrapper">
            <span class="btn btn-success pull-right md-form-control sub22" >Save</span>
        </div>
    </div>
</div>

<div class="row" style="margin-top: 20px;">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header" style="background: #f5f4f0;">
                <h5 class="card-header-text text-center" style="color: #1b8bf9;">Phone</h5>
            </div>
        </div>
        
        <div id="ajaxPhoneContent">
            
        </div>
    </div>
</div>
<script type="text/javascript">

    $(document).ready(function(){ 
        load_phone_tasks();
    });

    $('textarea.my-editor2').ckeditor({
        filebrowserImageBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Images',
        filebrowserImageUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Images&_token={{csrf_token()}}',
        filebrowserBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Files',
        filebrowserUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Files&_token={{csrf_token()}}'
    });
    $('.sub22').on('click',function(e){
        e.preventDefault();
        var description = $( 'textarea.my-editor2' ).val();
        var name    = $('#name3').val();
        var date    = $('#date3').val();
        var type    = $('#type3').val();
        var CSRF_TOKEN = "{{csrf_token()}}";
        $.ajax({
            url:"{{url('crm/call-add')}}/"+lead_id,
            type:"POST",
            dataType:'json',
            data:{"_token": "{{ csrf_token() }}","lead_id":lead_id,"description":description,'name':name,'date':date,'type':type},
            success: function(data) {
                if(data.success){
                    title = "Success ! ";
                    msg   = data.success;
                    $('#name3').val('');
                    $('#date3').val('');
                    $( 'textarea.my-editor2' ).val('');
                    //load_tasks();
                    load_activity();
                    load_phone_tasks();
                    $('.s5').click();
                    
                } else if(data.error) {
                    title = "Error !";
                    msg   = data.error;
                    $('.d5').click();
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
                $('.d5').click();
            }
        });
    });
    $('.notifications > .s5').on('click',function(e){
        e.preventDefault();
        var nFrom = $(this).attr('data-from');
        var nAlign = $(this).attr('data-align');
        var nIcons = $(this).attr('data-icon');
        var nType = $(this).attr('data-type');
        var nAnimIn = $(this).attr('data-animation-in');
        var nAnimOut = $(this).attr('data-animation-out');
        notify(nFrom, nAlign, nIcons, nType, nAnimIn, nAnimOut,title,msg);
    });
    $('.datetimepicker1111').datetimepicker({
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
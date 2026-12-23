<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-block button-list notifications" style="display: none">
                <a href="#!" class="btn btn-success s55 waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>
                <a href="#!" class="btn btn-danger waves-effect d55" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>
            </div>
        </div>
    </div>
</div>
<div class="row">

    <div class="col-md-12">
        <div class="md-input-wrapper">
            <input type="email" name="email" id="email" value="{{ $lead->email }}" class="md-form-control" required="required">
            <label>To</label>
            <span class="md-line"></span>
        </div>
    </div>
    <div class="col-md-12">
        <div class="md-input-wrapper">
            <input type="text" name="subject" id="subject" class="md-form-control" required="required">
            <label>Subject</label>
            <span class="md-line"></span>
        </div>
    </div>
    <div class="col-md-12">
        <div class="md-input-wrapper">
            <textarea name="description22" style="margin-top: 1%" class="md-form-control my-editor22" required="required" required="required"></textarea>
            <label {{-- style="top:-16px" --}}>Message </label>
            <span class="md-line"></span>
        </div>
    </div>
    <div class="col-md-12">
        <div class="md-input-wrapper">
            <span class="btn btn-success pull-right md-form-control sub222" >Send</span>
        </div>
    </div>
</div>
<script type="text/javascript">
    $('textarea.my-editor22').ckeditor({
        filebrowserImageBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Images',
        filebrowserImageUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Images&_token={{csrf_token()}}',
        filebrowserBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Files',
        filebrowserUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Files&_token={{csrf_token()}}'
    });
    $('.sub222').on('click',function(e){
        e.preventDefault();
        var lead_id = "{{ $lead->id }}";
        var msg = $( 'textarea.my-editor22' ).val();
        var email    = $('#email').val();
        var subject    = $('#subject').val();
        var CSRF_TOKEN = "{{csrf_token()}}";
        $.ajax({
            url:"{{url('crm/mail_send')}}/"+lead_id,
            type:"POST",
            dataType:'json',
            data:{"_token": "{{ csrf_token() }}","lead_id":lead_id,"msg":msg,'email':email,'subject':subject},
            success: function(data) {
                if(data.success){
                    title = "Success ! ";
                    msg   = data.success;
                    $('#email').val('');
                    $('#subject').val('');
                    $( 'textarea.my-editor22' ).val('');
                    load_tasks();
                    load_activity();
                    $('.s55').click();
                    
                } else if(data.error) {
                    title = "Error !";
                    msg   = data.error;
                    $('.d55').click();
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
                $('.d55').click();
            }
        });
    });
    $('.notifications > .s55').on('click',function(e){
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
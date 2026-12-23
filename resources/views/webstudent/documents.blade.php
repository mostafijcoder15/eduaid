<style type="text/css">
.text-red{
	color: #eb2227;
}
mark {
	background-color: transparent;
	color: #232323;
}

.checkbox {
    text-align: justify;
    direction: rtl;
    position: relative;
    line-height: 0;
}
.checkbox:after {
    content: "";
    width: 100%;
    display: inline-block;
}
.checkbox input,
.checkbox .label,
.checkbox .check {
    display: inline-block;
    vertical-align: middle;
}
.checkbox .label {
    max-width: 200px;
}
.checkbox .check {
    position: relative;
}
.checkbox input[type="checkbox"] {
    opacity: 0;
    width: 100%;
    height: 100%;
    position: absolute;
    cursor: pointer;
    border-color: #232323;
}
.checkbox input[type="checkbox"]:focus {
    outline: 0;
}
.checkbox input[type="checkbox"]:checked + .check-container .check-off {
    border-color: #eb2227;
}

.checkbox input[type="checkbox"]:checked + .check-container .check-on:after {
    content: "✓";
    color: #eb2227;
    position: absolute;
    font-size: 1em;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%)
}

.checkbox input[type="checkbox"] + .check-container {
    width: auto;
    position: relative;
    display: inline-block;
    width: 29px;
    height: 29px;
    top: 2px;
    pointer-events: none;
}

.checkbox input[type="checkbox"] + .check-container .check-off {
    position: absolute;
    width: 25px;
    height: 25px;
    left: 0;
    top: 0;
    border-radius: 2px;
    border: 2px solid #232323;
    transition: border-color ease 0.28s;
}

.task-list {
    position: relative;
    padding: 15px 25px;
}
.task-list mark {
    color: #232323;
    display: inline-block;
    margin-bottom: 3px;
}
.task-list time {
    font-weight: 300;
    font-size: 12px;
}

.task-list ul {
    list-style-type: none;
    margin: 0;
    padding: 0;
    position: relative;
    z-index: 1;
}

.task-list ul li {
    -webkit-transition: all 0.2s ease-out;
    -moz-transition: all 0.2s ease-out;
    transition: all 0.2s ease-out;
    padding: 15px 0;
    position: relative;
    margin: 0;
}
.task-list ul li .label {
    -webkit-transition: all 0.2s ease-out;
    -moz-transition: all 0.2s ease-out;
    transition: all 0.2s ease-out;
    margin-bottom: 2px;
    line-height: 1.2;
    direction: ltr;
    text-align: left;
    opacity: 1;
    max-width: unset;
}

.task-list ul li.task-checked .label {
    opacity: 0.5;
}

.task-list.current ul li {
    border-top: 1px solid #b2b4b9;
}

.task-list.current ul li:first-child {
    border-top: 0;
}
.upload_btn{
    display: inline-block;
    padding: 3px;
    border: 2px solid #8e8e8e;
    border-radius: 2px;
    float: left;
    margin-right: 10px;
    margin-top: 2px;
    color: #333333;
    cursor: pointer;
    font-size: 10px;
}
</style>
<section class="task-list current">
    <div class="row">
    	<div class="col-md-12">
    		@if(count($documents) >0)
    		<h2 class="bd-title">Required Documents</h2>
    			<ul>
        			@foreach($documents as $doc)
        			@php
                        $check = $lead->check_download($lead->id,$doc->id);
                    @endphp
        			<li>
                        <div class="checkbox">
                            <div class="check">
                                <input type="checkbox" name="check_00" disabled="" @if($check != false){{'checked'}}@endif>
                                <div class="check-container">
                                    <div class="check-off"></div>
                                    <div class="check-on"><i></i></div>
                                </div>
                            </div>
                            <div class="label">
                                <div class="upload_btn up_{{ $doc->id }}" data-toggle="tooltip" data-placement="left" title="Change or Upload file" data-doc_id="{{ $doc->id }}">
                                    <i class="fa fa-upload"></i>
                                </div>
                                @if($check != false)
                                <mark>
                                <a href="{{ url('/documents/'.$check) }}" download="{{ $doc->doc_details->name.'-file_'.$check }}">
                                {{$doc->doc_details->name}}
                                </a>
                                </mark>
                                @else
                                <mark>{{$doc->doc_details->name}}</mark>
                                @endif
                            </div>
                        </div>
                        <div class="doc_{{ $doc->id }}" style="display: none">
                            {!! Form::open(
                                [
                                    'method' => 'POST',
                                    'url' => ['/web-profile/file-upload/'. $lead->id.'/'.$doc->id],
                                    'enctype'=>'multipart/form-data',
                                    'id'=>'form_'.$doc->id,
                                    'style'=>'display:inline'
                                ]) 
                            !!}
                                <input type="file" name="doc_{{ $doc->id }}" class="up_doc_{{ $doc->id }}">
                            {!! Form::close() !!}
                        </div>
        			</li>
        			@endforeach
    			</ul>
    		@else
    			<span class="text-red">No Document is Required!</span>
    		@endif
    	</div>
    </div>
</section>
<script type="text/javascript">
    $('.upload_btn').on('click',function(e){
        e.preventDefault();
        var doc_id =    $(this).data('doc_id');
        $('body').find('.doc_'+doc_id).show();
        $('body').on('change','.up_doc_'+doc_id , function(){ 
            uploadFile(doc_id);
        });
    });

    function uploadFile(doc_id){
        var CSRF_TOKEN = "{{csrf_token()}}";
        var form=$('#form_'+doc_id);
        var formdata = false;
        if (window.FormData){
            formdata = new FormData(form[0]);
        }
        $.ajax({
            url: form.attr('action'), // form action url
            type: 'POST', // form submit method get/post
            dataType: 'html', // request type html/json/xml
            data: formdata ? formdata : form.serialize(),'_token': CSRF_TOKEN, // serialize form data 
            cache       : false,
            contentType : false,
            processData : false,
            beforeSend: function() {
                
            },
            success: function(data) {
                console.log(data);
                if(data == 'success'){
                    window.location.reload();
                }
            },
            error: function(e) {

            }
        });
    }
</script>


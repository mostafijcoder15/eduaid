@extends('admin.layout.master')
 
@section('content')
<style>
.chat-top{
    width: 100%;
    padding-bottom: 10px;
    clear: both;
    text-shadow: 0px 1px 1px #7d7d7d;
    border-bottom: 1px solid #e2e2e2;
}
.chat-top span{
    background: #ece0a0;
    padding: 3px 12px;
    border-radius: 2px;
}
.client-message-section{
    width: 60%;
    float: right;
}
.client-message{
    background: #2c99ff;
    color: #fff;
    border-radius: 10px;
    width: 100%;
    float: right;
    padding: 15px;
    margin: 15px 0 0px;
    position:relative;
}
.client-message:after {
    bottom: 100%;
    left: 94%;
    border: solid transparent;
    content: " ";
    height: 0;
    width: 0;
    position: absolute;
    pointer-events: none;
    border-bottom-color: #2c99ff;
    border-width: 10px;
    margin-left: -8px;
}
.admin-message-section{
    width: 60%;
    float: left;
}
.admin-message{
    background: #86BB71;
    color: #fff;
    border-radius: 10px;
    width: 100%;
    float: left;
    padding: 15px;
    margin: 15px 0 0px;
    position:relative;
}
.admin-message:after{
    bottom: 100%;
    left: 7%;
    border: solid transparent;
    content: " ";
    height: 0;
    width: 0;
    position: absolute;
    pointer-events: none;
    border-bottom-color: #86BB71;
    border-width: 10px;
    margin-left: -10px;
}

.chat-history-box{
    background: #f1f1f1;
    padding: 15px;
    border-radius: 4px;
    margin-top: 15px;
}
.sms-box{
    padding: 10px;
    max-height: 500px;
    overflow-y: auto;
}
.sms-box::-webkit-scrollbar {
    width: 5px;
    background: #fff;
}
 
.sms-box::-webkit-scrollbar-thumb {
    background-color: #39444e;
    border-radius: 5px;
}
.contact-textarea{
    height: auto !important;
}
.text-red{
    color: #eb2227;
}
.pull-right{
    float: right !important;
}
</style>
<section>
    @if ($message = Session::get('success'))
        <div class="alert alert-success" style="margin-top: 2%" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <p style="color:#fff">{{ $message }}</p>
        </div>
    @endif
    <div class="col-md-12">
        <div class="chat-history-box">
            <div class="row">
                <div class="col-lg-12">
                    <div class="chat-top">
                        <span class="pull-left"><strong>Lead:</strong> <a href="{{ url('crm/lead-details') }}/{{ $lead->slug }}" style="text-decoration: none; cursor: pointer;">
                            {{ $lead->first_name }} {{ $lead->last_name }}
                          </a></span>

                        <span class="pull-right"><strong>Subject:</strong> {{ $conversation->subject }}</span>
                    </div>
                    <div class="sms-box" id="message-box">
                        @foreach ($messages as $row)
                            @if($row->msg_from == 0)
                            <div class="client-message-section">
                                <p class="client-message">{{ $row->message }}</p>
                                <p class="text-right"><span class="text-muted">{{ $row->created_at->diffForHumans() }}</span></p>
                            </div>
                            @else
                            <div class="admin-message-section">
                                <p class="admin-message">{{ $row->message }}</p>
                                <p class="text-left"><span class="text-muted">{{ $row->created_at->diffForHumans() }}</span></p>
                            </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <br>
    <div class="col-md-12" style="margin:15px 0px;">
        {!!Form::open(array('route'=>'lead-reply-message','method'=>'POST'))!!}
            <input type="hidden" name="conversation_id" value="{{ $conversation->id }}">
            <div class="row">
                <div class="col-md-12">
                    <div class="md-input-wrapper">
                        <textarea name="message" class="md-form-control" required="required"></textarea>
                        <label>Message</label>
                        <span class="md-line"></span>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="md-input-wrapper">
                        <input type="submit" value="Reply" class="btn btn-success pull-right md-form-control" />
                    </div>
                </div>
            </div>
        {!!Form::close()!!}
    </div>
</section>
<script type="text/javascript">
    $(document).ready(function(){
        scrollToBottom();
    });
    function scrollToBottom() {
        var objDiv = document.getElementById("message-box");
        objDiv.scrollTop = objDiv.scrollHeight;
    }
</script>
@endsection
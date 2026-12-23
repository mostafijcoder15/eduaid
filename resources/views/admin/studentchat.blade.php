
@extends('admin.layout.master')
<style type="text/css">

    .chat-top{

        width: 100%;
        padding: 0px 0;
        clear: both;
        height: 52px;
        border-bottom: 1px solid #c6c6c6;


    }
    .chat-top img{
        width: 45px;
    }
    .chat-list-area{
        background: #39444e;
        color: #fff;
        padding: 20px;
        min-height: 100vh;
    }
    .chat-list li span{
        padding: 14px 20px;
        background: green;
        font-size: 20px;
        color: #fff;
        border-radius: 50%;
        border: none;
        float: left;
    }
    .chat-list li img{
        border-radius: 50%;
        width: 50px;
        margin-right: 5px;
    }
    .chat-list{
        display: block;
        list-style: none;
    }
    .chat-list li a{
        width: 100%;
        float: left;
        color: #fff;

    }
    .chat-list li a:hover{
        color: #fff;

    }
    .chat-list li{
        margin: 15px 0;
        float: left;
        width: 100%;

    }
    .chat-list li:hover{
        background: #41515f;
        border-radius: 10px;
        color: #fff;


    }
    .client-message-section{
        width: 300px;
        float: right;
    }
    .client-message{
        background: #94C2ED;
        color: #fff;
        border-radius: 10px;
        width: 100%;
        float: right;
        padding: 20px;
        margin: 15px 0;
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
        border-bottom-color: #94c2ed;
        border-width: 10px;
        margin-left: -8px;
    }
    .admin-message-section{
        width: 500px;
        float: left;
    }
    .admin-message{
        background: #86BB71;
        color: #fff;
        border-radius: 10px;
        width: 100%;
        float: left;
        padding: 20px;
        margin: 15px 0;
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
        background: #ddd;
        padding: 20px;
        height: 100vh;
        float: left;


    }
    .sms-box{
        max-height: 300px;
        overflow-y: auto;
    }

    .chat-textarea-box{
        padding: 30px 50px;
        border-top: 1px solid #c6c6c6;
    }

    .chat-textarea-box textarea{
        border: none;
        min-height: 120px;
        margin-bottom: 20px;
        width: 100%;

    }
    .chat-textarea-box textarea:focus{
        border: 2px solid #94C2ED;
    }
</style>
@section('content')


    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-3">
                <div class="row">
                    <div class="chat-list-area">
                        <ul class="chat-list">
                            <li>
                                <a href="#">
                                    <img src="{{asset('others/user_image.png')}}" class="img-circle">
                                    Sajib
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <img src="{{asset('others/user_image.png')}}" class="img-circle">
                                    Sajib
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <img src="{{asset('others/user_image.png')}}" class="img-circle">
                                    Sajib
                                </a>
                            </li>


                        </ul>
                    </div>
                </div>


            </div>
            <div class="col-lg-9 col-md-9">
                <div class="row">
                    <div class="chat-history-box">

                        <div class="row">


                            <div class="col-lg-12">

                                {{-- chat head--}}
                                <div class="chat-top">
                                    <a href="#">
                                        <img src="{{asset('others/user_image.png')}}" class="img-circle">
                                        Sajib
                                    </a>
                                </div>

                                <div class="sms-box">

                                    @foreach ($message as $row)


                                        <div class="client-message-section">
                                            <p class="text-right">Maruf <span class="text-muted"> 20 minute ago</span></p>
                                            <p class="client-message">{{ $row->message }}</p>
                                        </div>

                                        <div class="admin-message-section">
                                            <p class="text-left">Admin <span class="text-muted"> 20 minute ago</span></p>
                                            <p class="admin-message">{{ $row->message }}</p>
                                        </div>


                                    @endforeach

                                </div>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="chat-textarea-box">
                                    <form action="{{ url('studenttest') }}" method="post">

                                        {{ csrf_field() }}
                                        <input  type="hidden" name="id" value="{{$id}}">
                                        <textarea name="message" id="" class="form-control" rows="3"></textarea>
                                        <input type="submit" class="btn btn-success f-right md-form-control" value="Send">

                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>



            </div>
        </div>
    </div>





@endsection
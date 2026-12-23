@extends('site.layout')

@section('head')  
    <title>Skilled & Business Migration to Australia, Canada, NZ</title>
    <meta property="og:title" content="Immigration to Australia, Canada, New Zealand">
    <meta property="og:image" content="{{asset('site/img/seo')}}/{{$seo->image}}">
    <meta name="description" content="Have any Question on Business and Skilled Immigration in Australia, Canada, New Zealand, Ask a Cousultant at eduaid">
    <meta name="keywords" content="{{$seo->keyword}}">
    <link rel="canonical" href="https://www.eduaid.net/ask-an-agent"/>
    
    <meta property="og:url" content="https://www.eduaid.net/ask-an-agent">
    <meta property="og:description" content="Business Migration to Australia, Canada, New Zealand">
    <meta name="twitter:title" content="business migration to australia" />
    <meta name="twitter:description" content="Business Migration to Australia | Business Migration to Canada | Skilled Migration to Australia | Skilled Migration to Canada">
    <meta name="twitter:image:src" content="https://www.eduaid.net/site/img/seo/default.jpg">
    <meta name="twitter:image:alt" content="business migration">
    
@endsection
@section('content')
<style type="text/css">   
.ask-an-agent-area{
    background: rgba(0, 0, 0, 0) url({{asset('/site/img/ask-an-agent-banner.jpg')}}) no-repeat fixed center center;
    background-size: cover;
    min-height: 250px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.ask_an_agent_form_area{
    background: rgba(0,0,0,.65);
    padding: 20px 25px;
    color: #fff;
}
.ask_an_agent_note_area{
    background: rgba(0,0,0,.65);
    padding: 10px;
    margin:15px 0px;
    border-radius: 0px 10px 0px 10px;
}
.ask_an_agent_note_area p{
    font-size: 16px;
    margin-bottom: 0px;
    color: #fff;
}
.ask_an_agent_form_area h3{
    color: #fff;
    text-align: center;
    margin-bottom: 10px;
}
.ask_an_agent_form_area .cf-box {
    color: #fff;
}
.category-area{

}
.category-area .btn{
    margin-bottom: 10px;
}

.single-expertise{
    text-align: center;
    border: 1px solid #f5eeee;
    box-shadow: 0px 0px 28px 0px #ddd;
    background: #fff;
    border-radius: 3px;
    padding: 15px ;
}
.single-expertise:hover{
    border: 1px solid #e0d8d8;

}
.single-expertise img{
   width: auto;
   height: 200px;
   margin-bottom: 5px;
}

.controls {
  display: inline-block;
}
div:not(#foo) > input[type='radio'],
div:not(#foo) > input[type='checkbox'] {
  /* Hide the input, but have it still be clickable */
  opacity: 0;
  float: left;
  width: 1px;
}
div:not(#foo) > input[type='radio'] + label,
div:not(#foo) > input[type='checkbox'] + label {
  margin: 0 0.2em;
  clear: none;
  padding: 2px 15px;
  cursor: pointer;
  background: #f2f2f0;
  -webkit-border-radius: 3px;
  -moz-border-radius: 3px;
  border-radius: 3px;
  color: #7a7a69;
  font-weight: 700;
  text-transform: uppercase;
}
/*
    Change from unchecked to checked graphic
*/
div:not(#foo) > input[type='radio']:checked + label,
div:not(#foo) > input[type='checkbox']:checked + label {
  background-image: url(radio.png);
    background: #28a745;
    color: #fff;
    font-weight: 900;
}

.control-label {
  margin-right: 10px;
}
.control-group {
  -webkit-border-radius: 4px;
  -moz-border-radius: 4px;
  border-radius: 4px;
  display: inline-block;
  overflow: hidden;
  width: auto;
}
input[type='radio']:checked + label.no{
    background: #eb2227 !important;
}
</style>
<div class="ask-an-agent-area bg-with-black">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 col-md-5 col-sm-6 col-xs-12">
                <div class="ask_an_agent_note_area">
                    <p>Online 24/7.</p>
                </div>
                <div class="ask_an_agent_note_area">
                    <p>Get answer within 24 hours.</p>
                </div>
                <div class="ask_an_agent_note_area">
                    <p>Highly experienced Registered Migration Agents.</p>
                </div>
                <div class="ask_an_agent_note_area">
                    <p>Charged only AUD 19.</p>
                </div>
                <div class="ask_an_agent_note_area">
                    <p>Get the full money back.</p>
                </div>
                <div class="ask_an_agent_note_area">
                    <p>Secure payment powered by PayPal..</p>
                </div>
            </div>
            <div class="col-lg-2 col-md-2 col-sm-0">
            </div>
            <div class="col-lg-5 col-md-5 col-sm-6 col-xs-12">
                <div class="ask_an_agent_form_area">
                    <h1 style="color: #fff; text-align: center; margin-bottom: 10px; font-size: 25px;">Ask a Consultant</h1>
                    <div class="row">
                        <form action="{{route('ask-an-agent-procced')}}" enctype="multipart/form-data" method="post">
                            {{ csrf_field() }}
                            <div class="col-lg-12 col-sm-12 col-12">
                                <div class="cf-box">
                                    <label for="category_select"> Category Select</label>
                                    <select name="category" id="category_select">
                                        <option name="" value=""> -- Select Category --</option>
                                        @foreach($categories as $value)
                                        <option value="{{$value->id}}">{{$value->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-12 col-sm-12 col-12">
                                <div class="cf-box">
                                    <label for="question"> Question</label>
                                    <textarea placeholder="Your Question*" id="question" name="question" required="" style="height:160px;"></textarea>
                                </div>
                            </div>
                            <!-- Attach file-->
                            <div class="col-lg-12 col-sm-12 col-12">
                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-3">
                                        <p style="color: #fff;line-height: 2.2;">
                                            File Upload
                                        </p>
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-9">
                                        <div class="cf-box">
                                            <input type="file"  name="file">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-sm-12 col-12">
                                <div class="cf-box">
                                    <div class="control-group">
                                        <label class="control-label">Callback</label>
                                        <div class="controls">
                                            <input type="radio" name="callback" id="optionsRadios1" value="1" checked="checked">
                                            <label class="radio" for="optionsRadios1">
                                            Yes </label>
                                            <input type="radio" name="callback" id="optionsRadios2" value="0">
                                            <label class="radio no" for="optionsRadios2">
                                            No </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-sm-12 col-12">
                                <div class="cf-box">
                                    <button id="submit" class="btn btn-success btn-lg float-right" name="submit">Next</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- breadcumb-area-end -->
<!-- contact-details-area-start -->
<div class="page-contact-details contact-details-area">
    <div class="container">
        <!-- <div class="row">
            <div class="col-12">
                <div class="category-area">
                    <h3 class="text-center">Question Categories</h3>
                    <br/>
                    <div class="text-center">
                    @foreach($categories as $value)
                        <span class="btn btn-inline btn-primary btn-sm">{{$value->name}}</span>
                    @endforeach
                    </div>
                </div>
            </div>
        </div>
        <br/> -->
        <div class="row">
            <div class="col-12">
                <div class="expertise">
                    <h3 class="text-center">Our Experts</h3>
                    <br/>
                    <div class="row">
                        @foreach($experts as $value)
                        <div class="col-lg-3 col-md-3 col-sm-4 col-xs-12">
                            <div class="single-expertise">
                                <img src="{{asset('/experts')}}/{{$value->photo}}" class="img img-responsive">
                                <a href="{{url('/expert-details')}}/{{$value->id}}" class="link"><h5>{{$value->name}}</h5></a>
                                <p>
                                     {{ str_limit(strip_tags($value->bio), 100) }}
                                </p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
    $(document).ready(function () {
        setTimeout(function () {
            set_box();
        },1000);
    });

    function set_box() {
        var max = 0;
        $('.single-expertise').each(function(){
            var curr = parseInt($(this).css('height'));
            if(curr > max){
                max = curr;
            }
        });
        $('.single-expertise').css('height',max);
    }
</script>

@endpush
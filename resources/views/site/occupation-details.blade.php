@extends('site.layout')
@section('head')
    <title>{{$occupation->title}}</title>
    <meta property="og:title" content=" {{$occupation->title}} | eduaid ">
    <meta property="og:image" content="{{asset('site/img/knowledge')}}/{{$occupation->image}}">
    
    <meta name="description" content="{{$occupation->meta_description}}">
    
    <meta name="keywords" content="{{$occupation->meta_keyword}}">
    <meta property="og:url" content="https://www.eduaid.net/occupation/details/{{$occupation->slug}}"/>
    <meta property="og:description" content="{{$occupation->meta_description}}">
    <link rel="canonical" href="https://www.eduaid.net/occupation/details/{{$occupation->slug}}"/>
    
            <meta name="twitter:title" content="{{$occupation->title}}" />
        <meta name="twitter:description" content="{{$occupation->meta_description}}">
        <meta name="twitter:image:src" content="https://www.eduaid.net/site/img/seo/default.jpg">

    
    
@endsection
@section('content')
    <style type="text/css">
        .sc-newsletter-widget .search {
            background: #f2f2f2 none repeat scroll 0 0;
            border: 1px solid #d5d5d5;
            border-radius: 3px;
            color: #333333;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            letter-spacing: 0;
            line-height: 20px;
            margin: 0 0 20px;
            outline: medium none;
            padding: 20px 40px;
            text-transform: capitalize;
            -webkit-transition: all 0.3s ease 0s;
            transition: all 0.3s ease 0s;
        }
        .fa-check{
            color: green !important;
        }
        .fa-times{
            color: red !important;
        }
    </style>
    <!-- breadcumb-area-start -->
    <div class="breadcumb-area bg-with-black">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcumb">

                        <ul class="links">
                            <li><a href="{{route('site-home')}}">Home</a></li>

                            <li><a href="#">{{$occupation->title}}</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcumb-area-end -->
    <!-- page-blog-area-start -->
    <div class="page-blog-details-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-sm-12 col-12">
                    <div class="sc-newsletter">
                        <div class="container">
                            <div class="row">
                                <div class="col-12">
                                    <div class="row justify-content-center">
                                        <div class="col-lg-7 col-sm-8 col-12">
                                            <div class="sc-newsletter-widget">
                                                <div class="autocomplete">
                                                    <input type="text" placeholder="Type ANZSCO code or name" id="code">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-sm-4 col-12">
                                            <div class="sc-newsletter-widget">
                                                <span class="btn btn-style-1 search">
                                                    <i class="fa fa-search" style="margin-right: 5px;"></i>
                                                    Search
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- after search area-->
                    <div class="container">
                        <div id="load">
                            <div class="row">
                                <div class="col-lg-12">
                                    <h1 class="text-center">{{$occupation->anzseo}}: {{$occupation->title}}</h1>
                                </div>           
                            </div>
                            <br/>
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                    <div class="about-tab">
                                        <nav>
                                            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                                <a class="nav-item nav-link active" id="nav-values-tab" data-toggle="tab" href="#nav-values" role="tab" aria-controls="nav-values" aria-selected="false">Details</a>
                                                <a class="nav-item nav-link" id="nav-mission-tab" data-toggle="tab" href="#nav-mission" role="tab" aria-controls="nav-mission" aria-selected="true">Visa Option</a>
                                            </div>
                                        </nav>
                                        <div class="tab-content" id="nav-tabContent">
                                            <div class="tab-pane fade active show" id="nav-values" role="tabpanel" aria-labelledby="nav-values-tab">
                                                <div class="about-tab-box">
                                                    {!! $occupation->details !!}
                                                    <br>
                                                    <center>
                                                        <span class="btn btn-style-4 btn-lg margin_auto" id="know_more" style="cursor: pointer;">Need to know more</span>
                                                    </center>
                                                    <div class="row" id="know_more_div" style="display: none;">
                                                        <div class="col-lg-12 col-md-12">
                                                            <div class="question-form-area">
                                                                <div class="cf-msg"></div>
                                                                {!!Form::open(array('route'=>'occupation-more-details','id'=>'cf','method'=>'POST'))!!}
                                                                  <div class="row">
                                                                      <div class="col-lg-12 col-sm-12 col-xs-12">
                                                                          <div class="cf-box">
                                                                              <input type="text" placeholder="Name" id="name" name="name" required="">
                                                                          </div>
                                                                          <div class="cf-box">
                                                                              <input type="text" placeholder="Email" id="email" name="email" required="">       
                                                                          </div>
                                                                          <div class="cf-box">
                                                                               <input type="text" placeholder="Mobile Number" id="mobile" name="mobile" required="">
                                                                          </div>
                                                                          <input type="hidden" name="occupation" value="{{$occupation->id}}">
                                                                      </div>
                                                                      <div class="col-lg-12 col-sm-12 col-xs-12">
                                                                          <div class="cf-box">
                                                                              <button id="submit" class="btn btn-style-3" name="submit" style="cursor: pointer;">Subscribe</button>
                                                                          </div>
                                                                      </div>
                                                                  </div>
                                                              {!!Form::close()!!}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="nav-mission" role="tabpanel" aria-labelledby="nav-mission-tab">
                                                <div class="about-tab-box">
                                                    @if($occupation->notice !=='') <p>{!! $occupation->notice !!}</p> @endif
                                                    <table class="table table-striped">
                                                      <thead>
                                                        <tr>
                                                          <th scope="col"></th>
                                                          @foreach($states as $col)
                                                          <th scope="col">{{$col->name}}</th>
                                                          @endforeach
                                                        </tr>
                                                      </thead>
                                                      <tbody>
                                                        @php
                                                          $count = 0;
                                                        @endphp

                                                        @foreach($visa_list as $row)
                                                            @php
                                                                $check = 0;
                                                                foreach($states as $test){
                                                                    if($state_occupation->check_state($row->id,$occupation->id,$test->id) == true){
                                                                        $check = 1;
                                                                    }
                                                                }
                                                            @endphp

                                                            @if($check == 1)
                                                                @php
                                                                    $count = $count+1;
                                                                @endphp
                                                            <tr>
                                                              <th scope="row">{{$row->name}}</th>
                                                              @foreach($states as $col)
                                                              <td class="text-center">
                                                                @if($state_occupation->check_state($row->id,$occupation->id,$col->id) == true)
                                                                <i class="fa fa-check"></i>
                                                                @else
                                                                <i class="fa fa-times"></i>
                                                                @endif
                                                              </td>
                                                              @endforeach
                                                            </tr>
                                                            @endif
                                                        @endforeach
                                                    </table>
                                                    @if($count == 0)
                                                      <p>Currently this <b>occupation</b> is not available in any <b>state</b> or <b>territory</b>.</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>   
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-lg-4 offset-lg-0 col-md-6 offset-md-3 col-sm-8 offset-sm-2 col-12">
                    <div class="sd-sidebar" id="sidebar">
                        <div class="sd-sidebar">
                            @include('site.consultation')

                            @include('site.contact_sidebar')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- page-blog-area-end -->
    <input type="hidden" id="list" value="{{str_replace('&quot;','"',json_encode($list))}}">
@endsection
@push('js')
<script type="text/javascript">
$('#code').on('keyup',function(){
    var list = JSON.parse($('#list').val());
    $( "#code" ).autocomplete({
      source: list
    });
});

$('.search').on('click', function(){
    var text = $('#code').val();
    if(text != ''){
        $('#load').load('search/'+encodeURIComponent(text));
    }
});

$('#know_more').on('click', function(){
    $('#know_more_div').show('slow');
});
</script>
@endpush
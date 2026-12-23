@extends('site.layout')
@section('head')
    <title>Special Visa || {{$specialvisa->name}}</title>
    <meta property="og:title" content="eduaid || {{$specialvisa->name}}">
    <meta property="og:image" content="{{asset('site/img/knowledge')}}/{{$specialvisa->image}}">
    <meta name="description" content="{{$specialvisa->meta_description}}">
    <meta name="keywords" content="{{$specialvisa->meta_keyword}}">
    <link rel="canonical" href="https://www.eduaid.net/specialvisa/details/{{$specialvisa->slug}}"/>
    
    <meta property="og:url" content="https://www.eduaid.net/specialvisa/details/{{$specialvisa->slug}}">
    <meta property="og:description" content="{{$specialvisa->meta_description}}">
    <meta name="twitter:title" content="{{$specialvisa->name}}" />
            
        <meta name="twitter:description" content="{{$specialvisa->meta_description}}">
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
    </style>
    <!-- breadcumb-area-start -->
    <div class="breadcumb-area bg-with-black">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcumb">

                        <ul class="links">
                            <li><a href="{{route('site-home')}}">Home</a></li>

                            <li><a href="#">{{$specialvisa->name}}</a></li>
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
                    <div class="service-details">
                        @if(file_exists(public_path().'/web/visatype/'.$specialvisa->img) && $specialvisa->img != null)
                            <div class="bd-img">
                                <img src="{{asset('web/visatype')}}/{{$specialvisa->img}}" alt="{{$specialvisa->alt_tag}}" title="{{$specialvisa->alt_tag}}">
                            </div>
                        @else
                            <img src="{{asset('web/visatype/default.png')}}" alt="Default">
                        @endif
                        <h1 class="bd-title">Special Visa | {{$specialvisa->name}}</h1>

                        <p class="bd-text">
                            {!!$specialvisa->details!!}
                        </p>
                    </div>

                    <div class="sc-newsletter" style="margin-bottom: 15px;">
                        <div class="row">
                            <div class="col-12">
                                <div class="row justify-content-center">
                                    <div class="col-lg-9 col-md-9 col-sm-12">
                                        <div class="sc-newsletter-widget">
                                            <div class="autocomplete">
                                                <input type="text" placeholder="Type ANZSCO code or Occupation name" id="code">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-12">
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
                    @if(count($weboccupations)>0)
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bd-accordion">
                                <h2 class="bda-title">Related Occupations</h2>
                                <div id="accordion">
                                    @foreach($weboccupations as $i => $row)
                                    <div class="card">
                                        <div class="card-header">
                                          <h3 class="mb-0">
                                            <a class="btn btn-link collapsed" href="{{url('/occupation/details/')}}/{{$row->slug}}">
                                              {{$row->title}}
                                            </a>
                                          </h3>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if(count($webspecialvisa)>0)
                    <div class="row">
                        <div class="col-md-12">
                            <h4 class="title">Related Visa</h4><br/>
                            <div class="service-carousel owl-carousel">
                                @foreach($webspecialvisa as $row)
                                    <div class="signle-bdcs relatedvisa">
                                        <div class="img">
                                            @if(file_exists(public_path().'/web/visatype/'.$row->img) && $row->img != null)
                                                <img src="{{asset('web/visatype')}}/{{$row->img}}" alt="{{$row->alt_tag}}" title="{{$row->alt_tag}}">
                                            @else
                                                <img src="{{asset('site/img//default.png')}}" alt="Default">
                                            @endif
                                        </div>
                                        <div class="content">
                                            <p class="bdcss-title">{{$row->name}}</p>
                                            <p class="bdcss-title-2">
                                                {{ str_limit(strip_tags($row->details), 100) }}
                                                @if (strlen(strip_tags($row->details)) > 100)
                                                @endif
                                            </p>
                                            <a class="bdcss-link" href="{{ url('/specialvisa/details')}}/{{$row->id}}/{{$row->slug}}">Learn More</a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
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
    <input type="hidden" id="base" value="{{url('/')}}">
@endsection

@push('js')
<script>
    $(document).ready(function () {
        setTimeout(function () {
            set_relatedvisa();
        },1000);
    });
    function set_relatedvisa() {
        var max = 0;
        $('.relatedvisa').each(function(){
            var curr = parseInt($(this).css('height'));
            if(curr > max){
                max = curr;
            }
        });
        $('.relatedvisa').css('height',max);
    }
</script>
<script type="text/javascript">
$('#code').on('keyup',function(){
    var list = JSON.parse($('#list').val());
    $( "#code" ).autocomplete({
      source: list
    });
});

$('.search').on('click', function(){
    var base = $('#base').val();
    var text = $('#code').val();
    if(text != ''){
        $(location).attr('href', base+'/find_occupation/'+encodeURIComponent(text));
    }
});

</script>

@endpush
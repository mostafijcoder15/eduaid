@extends('site.layout')
@section('head')
@foreach($seo as $data)
    <title>{{$data->page_title}}</title>
    <meta property="og:title" content="{{$data->page_title}}">
    <meta property="og:image" content="{{asset('site/img/seo')}}/{{$data->image}}">
    <meta name="description" content="{{$data->description}}">
    <meta name="keywords" content="{{$data->keyword}}">
    <link rel="canonical" href="{{url('contacts')}}"/>
     
    <meta property="og:url" content="{{url('contacts')}}">
    <meta property="og:description" content="{{$data->description}}">
    
        <meta name="twitter:title" content="{{$data->page_title}}" />
        
        <meta name="twitter:description" content="{{$data->description}}">
        <meta name="twitter:image:src" content="https://www.eduaid.net/site/img/seo/default.jpg">
        <meta name="twitter:image:alt" content="{{$data->page_title}}">
        


@endforeach


@endsection
@section('content')
 <!-- breadcumb-area-start -->
    <div class="breadcumb-area bg-with-black">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcumb">
                        <h1 class="name">Contact</h1>
                        <ul class="links">
                            <li><a href="{{url('/')}}">Home</a></li>
                            <li><a href="#">Contacts</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcumb-area-end -->
    <div class="contact-details-area" id="maps">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="all-contact-details">
                        <div class="row">
                            <div class="col-lg-3 col-sm-6 col-12">
                                <div class="single-contact-details">
                                    <div class="icon">
                                        <span class="flaticon-placeholder"></span>
                                    </div>
                                    <h4 class="title"> eduaid - Melbourne</h4>
                                    <p class="desc">Level 6, 313 La Trobe St, Melbourne, VIC 3000 </p>
                                    
                                    <p class="desc">M: +61 (0) 401 224 465</p>
                                    <p class="desc">T: +61 3 9982 4458</p>
                                    <p class="desc">&nbsp;</p>
                                    <p class="desc">&nbsp;</p>
                                    <p class="desc">&nbsp;</p>

                                   
                                    <span class="link" data-toggle="modal" data-target="#melbourne_map" >Directions</span>
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-6 col-12">
                                <div class="single-contact-details">
                                    <div class="icon">
                                        <span class="flaticon-placeholder"></span>
                                    </div>
                                    <h4 class="title">eduaid - Adelaide</h4>
                                    <p class="desc"> Level 2, 1 Rundle Mall,<br/>
                                    <p class="desc"> (42 King William St)</p>
                                    <p class="desc"> Adelaide , SA 5000 Australia</p>
                                     
                                    <p class="desc">M: +61 (0) 412 586 958</p>
                                   
                                   
                                     <p class="desc">&nbsp;</p>
                                     <p class="desc">&nbsp;</p>
                                    <span class="link" data-toggle="modal" data-target="#adelaide_office" >Directions</span>

                                </div>
                            </div>
                           
                            <div class="col-lg-2 col-sm-6 col-12">
                                <div class="single-contact-details">
                                    <div class="icon">
                                        <span class="flaticon-placeholder"></span>
                                    </div>
                                    <h4 class="title">eduaid - Dhaka</h4>
                                    
                                    <p class="desc">House 66-A (1st Floor), Road 8/A, Dhanmondi,</p>
                                    <p class="desc"> Dhaka-1209, Bangladesh</p>
                                    <p class="desc">T: +88 (02) 58156406</p>
                                    <p class="desc">M: +88017 3333 2269</p>
                                    <p class="desc">M: +88013 1821 8750</p>
                                    
                                    <span class="link" data-toggle="modal" data-target="#bangladesh_map" >Directions</span>
                                </div>
                            </div>  
                            <div class="col-lg-2 col-sm-6 col-12">
                                <div class="single-contact-details">
                                    <div class="icon">
                                        <span class="flaticon-placeholder"></span>
                                    </div>
                                    <h4 class="title">eduaid - Dhaka</h4>
                                    <p class="desc">Plot - 6, Suite - D4,<br/>
                                        Level - 4, Block - SW(H), Gulshan Avenue,</p>
                                    <p class="desc">Gulshan-1, Dhaka-1212, Bangladesh </p>
                                    <p class="desc">M: +88017 3333 2271</p>
                                    <p class="desc">M: +88017 3333 2272</p>
                                    <p class="desc">M: +88017 3333 2262</p>
                                    <p class="desc">M: +88017 3333 2264</p>
                                    
                                    <span class="link" data-toggle="modal" data-target="#bangladesh_map2" >Directions</span>
                                </div>
                            </div>   
                           {{-- <div class="col-lg-2 col-sm-6 col-12">
                                <div class="single-contact-details">
                                    <div class="icon">
                                        <span class="flaticon-placeholder"></span>
                                    </div>
                                    <h4 class="title">eduaid - Sydney</h4>
                                   
                                    <p class="desc">Level 57, MLC Centre<br/>
                                        19-29 Martin Place, Sydney NSW 2000</p>
                                    <p class="desc">T: +61 2 9238 6352</p>
                                    <p class="desc">M: +61 (0) 401 224 465 ,  +61 (0) 412 586 958</p>
                                    <span class="link" data-toggle="modal" data-target="#sydney_map" >Directions</span>
                                </div>
                            </div> --}}
                            
                            <div class="col-lg-3 col-sm-6 col-12">
                                <div class="single-contact-details">
                                    <div class="icon">
                                        <span class="flaticon-placeholder"></span>
                                    </div>
                                    <h4 class="title"> eduaid - Canada</h4>
                                   
                                    <p class="desc">Suite 201 - 2680, Lawrence Ave East Toronto</p>
                                    <p class="desc">Toronto M1P 4Y4</p>
                                    <p class="desc" href="tel:+16476294390">P: +1 (647) 629 4390</p>
                                    <p class="desc">&nbsp;</p>        
                                     <p class="desc">&nbsp;</p>                           
                                    <span class="link" data-toggle="modal" data-target="#canada_sunpark" >Directions</span>
                                </div>
                            </div>
                            
                           
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- contact-details-area-end -->
    <!-- map-start -->
    <div class="map-area">
        <div class="gmap">
             <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d12606.724411200687!2d144.9627996!3d-37.8209379!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x19bc9c34c1c8b5fb!2seduaid!5e0!3m2!1sen!2s!4v1484799899151" style="width:100%; height:450px;" frameborder="0" allowfullscreen="">
                    </iframe>
        </div>
    </div>
    <!-- map-end -->
    <!-- contact-send-msg-area-start -->
    <div class="contact-send-msg-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 col-md-10 offset-md-1 col-sm-12 col-12">
                    <div class="section-title">
                        <h6>Write a Message</h6>
                        <h2>Have Any Questions?</h2>
                        <!-- <p>There are many variations of passages of Lorem Ipsum available but the majority have suffered alteration in some form by injected humour or randomised words which even slightly believable.</p> -->
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="question-form-area">
                        <div class="cf-msg">
                             @if(session()->has('message'))
                            <div class="alert alert-success alert-dismissible fade in">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <strong>Success!</strong> {{ session()->get('message') }}
                            </div>
                            @endif 
                             
                            @if(session()->has('error'))
                            <div class="alert alert-danger alert-dismissible fade in">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <strong>Error!</strong> {{ session()->get('error') }}
                            </div>
                            @endif
                        </div>

                        {!!Form::open(array('route'=>'contact-msg','id'=>'cf','method'=>'POST','enctype'=>'multipart/form-data'))!!}
                            
                            <div class="row">
                                <div class="col-lg-6 col-sm-12 col-12">
                                    <div class="cf-box">
                                        <input type="hidden"  id="lead_url" name="lead_url" value="{{ url()->current()}}">
                                        <input type="text" placeholder="Name" id="name" name="name" value="{{old('name')}}" required>
                                        @if ($errors->has('name'))
                                        <span class="help-block">
                                            <strong class="text-warning">{{ $errors->first('name') }}</strong>
                                        </span>
                                        @endif 
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-12 col-12">
                                    <div class="cf-box">
                                        <input type="text" placeholder="Email" id="email" name="email" value="{{old('email')}}" required>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-12 col-12">
                                    <div class="cf-box">
                                        <input type="text" placeholder="Mobile" id="mobile" name="mobile"  value="{{old('mobile')}}" required>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-sm-12 col-12">
                                    <div class="cf-box">
                                        <select name="service_id" >
                                            <option disabled="" selected="">Service</option>
                                            <option value="4"> Business Migration</option>
                                            <option value="3"> Skilled Migration</option>
                                            option
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-sm-12 col-12">
                                    <div class="cf-box">
                                        <textarea class="contact-textarea" placeholder="Message" id="msg" name="msg">{{old('msg')}}</textarea>
                                    </div>
                                </div>

                                 
                                <!--<div class="col-lg-12 col-sm-12 col-12">-->
                                <!--    <p style="font-size: 14px;">Attach Resume:</p>-->
                                <!--    <div class="cf-box">-->
                                <!--        <input type="file" name="file" style="width: 100%;">-->
                                <!--    </div>-->
                                <!--</div>-->
                                <div class="col-lg-12 col-sm-12 col-12">
                                    <div class="cf-box"> 
                                        {!! NoCaptcha::display() !!}

                                        <input type="hidden" class="hiddenRecaptcha required" name="hiddenRecaptcha" id="hiddenRecaptcha">
                                        @if ($errors->has('g-recaptcha-response'))
                                        <span class="help-block">
                                            <strong class="text-danger">{{ $errors->first('g-recaptcha-response') }}</strong>
                                        </span>
                                    @endif 
                                    </div>
                                    
                                </div>
                                <div class="col-lg-12 col-sm-12 col-12">
                                    <div class="cf-box">
                                        <button type="submit" class="cont-submit btn-contact">SEND MESSAGE</button>
                                    </div>
                                </div>
                            </div>
                        {!!Form::close()!!}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- contact-send-msg-area-end -->

    <div class="modal fade in" id="melbourne_map" aria-hidden="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">eduaid Office - Melbourne, Australia</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d12606.724411200687!2d144.9627996!3d-37.8209379!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x19bc9c34c1c8b5fb!2seduaid!5e0!3m2!1sen!2s!4v1484799899151" width="100%" height="450" frameborder="0" style="border:0" allowfullscreen="">
                    </iframe>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade in" id="bangladesh_map" aria-hidden="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">eduaid Office - Dhanmondi, Dhaka</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3652.0534197121897!2d90.37269493859746!3d23.745474386139353!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755bf4ca94e3865%3A0x95d38fdec99ab6ff!2seduaid!5e0!3m2!1sen!2sbd!4v1445505304642" width="100%" height="450" frameborder="0" style="border:0" allowfullscreen="">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
    {{-- bangladesh map 2 --}}
    <div class="modal fade in" id="bangladesh_map2" aria-hidden="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">eduaid Office - Gulshan, Dhaka</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                    
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3651.233991233653!2d90.4137091149818!3d23.77468058457738!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c74495ea078d%3A0x40857cd7700e191c!2seduaid%20-%20Immigration%20Services!5e0!3m2!1sen!2sbd!4v1576997571053!5m2!1sen!2sbd" style="width:100%; height:450px;" frameborder="0" style="border:0" allowfullscreen></iframe>                

                </div>
            </div>
        </div>
    </div>
          <!-- eduaid Office - Sydney, Australia-->
    <div class="modal fade in" id="sydney_map" aria-hidden="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">eduaid Office - Sydney, Australia</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d13251.297227599172!2d151.2092!3d-33.8684185!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x3ba0d6da9e5c3365!2seduaid!5e0!3m2!1sen!2s!4v1484799974630" width="100%" height="450" frameborder="0" style="border:0" allowfullscreen="">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
     <!-- eduaid Office adelaide_office-->
    <div class="modal fade in" id="adelaide_office" aria-hidden="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">eduaid Office - Adelaide, Australia</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2750.858191038624!2d138.59922361368436!3d-34.92300564977315!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ab0ced615b884ad%3A0x7e29e7b3021bb062!2s42%20King%20William%20Street%2C%20Adelaide%20SA%205000%2C%20Australia!5e0!3m2!1sen!2sbd!4v1568628085000!5m2!1sen!2sbd" frameborder="0" style="border:0; width:100%; height:450px;" allowfullscreen=""></iframe>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade in" id="canada_map" aria-hidden="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">eduaid Office - Canada</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                    
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2883.325789945326!2d-79.28692528801903!3d43.72455852978757!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89d4ce74bedd071b%3A0xa3856f3e89b358f7!2s777+Warden+Ave+%23209%2C+Scarborough%2C+ON+M1L+4C3%2C+Canada!5e0!3m2!1sen!2sbd!4v1563888415046!5m2!1sen!2sbd"  style="width:100%; height:450px;" frameborder="0" style="border:0" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
    <!-- eduaid Office canada office-->
    <div class="modal fade in" id="canada_sunpark" aria-hidden="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">eduaid Canada</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2516.079911808879!2d-114.05728026868155!3d50.903737457505045!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x537176798ded243b%3A0x6055e30d44813d37!2s20%20Sunpark%20Plaza%20SE%20%23216%2C%20Calgary%2C%20AB%20T2X%203T2%2C%20Canada!5e0!3m2!1sen!2sbd!4v1568628178529!5m2!1sen!2sbd" frameborder="0" style="border:0; width:100%; height:450px;" allowfullscreen=""></iframe>
                </div>
            </div>
        </div>
    </div>
    
@endsection
@push('js')
{{-- <script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script> --}}

 {!! NoCaptcha::renderJs() !!}
<script>

    function initMap() {
        var locationRio = { lat: -37.814929, lng: 144.996617 };
        var map = new google.maps.Map(document.getElementById('googleMap'), {
            zoom: 13,
            center: locationRio,
            gestureHandling: 'cooperative'
        });
        var marker = new google.maps.Marker({
            position: locationRio,
            map: map,
            title: 'Hello Eduaid!'
        });
    }

    $(document).ready(function () { 
  

        $("#cf").validate({

             ignore: ".ignore",

            rules: {
                email: {
                    required: true,
                    email: true,
                },
                name: {
                    required: true,
                },
                service_id: {
                    required: true,
                },

                mobile: {
                    required: true,
                },

                hiddenRecaptcha: {
                required: function () {
                    if (grecaptcha.getResponse() == '') {
                        return true;
                    } else {
                        return false;
                    }
                }
            } 
 
            },
            messages: {
                email: {
                    required: "<span style='color:red'>Please enter a valid email address</span>",
                    email: "<span style='color:red'>Please enter a valid email address</span>"
                },
                name: {
                    required: "<span style='color:red'>Name  is required</span>",
                },

                service_id: {
                    required: "<span style='color:red'>Service  is required</span>",
                },

                mobile: {
                    required: "<span style='color:red'>Mobile  is required</span>",
                }, 

                hiddenRecaptcha: {
                    required: "<span style='color:red'>Please verify that you are not a robot.</span>",   
                }  
               
            }
        });

        $.validator.addMethod("phonenumber", function(value, element) {
            return this.optional(element) ||/[0-9 -()+]+$/.test(value);
        }); 
        
    });

    
</script>
<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAH5RWCDq3WYxQy9XSPDrreRX-CY8rxJcY&callback=initMap">
</script>
@endpush
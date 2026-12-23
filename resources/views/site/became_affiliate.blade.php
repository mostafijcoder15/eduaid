@extends('site.layout')

@section('head')  
    <title>Become A Partner - Business Immigration</title>
    <meta property="og:title" content="Become A Partner with eduaid">
    <meta property="og:image" content="{{asset('site/img/seo')}}/{{$seo->image}}">
    <meta name="description" content="Business Migration to Australia, Canada and New Zealand - Get the Benefits of joining in the eduaid Partner Community and empowering your Business">
    <meta name="keywords" content="{{$seo->keyword}}">
    <link rel="canonical" href="https://www.eduaid.net/become-a-partner"/>
    
    <meta property="og:url" content="https://www.eduaid.net/become-a-partner">
    <meta property="og:description" content="Business Migration to Australia, Canada, New Zealand">
    <meta name="twitter:title" content="business migration to australia" />
    <meta name="twitter:description" content="Business Migration to Australia | Business Migration to Canada | Skilled Migration to Australia | Skilled Migration to Canada">
    <meta name="twitter:image:src" content="https://www.eduaid.net/site/img/seo/default.jpg">
    <meta name="twitter:image:alt" content="business migration">

    
    
@endsection

@push('css')
<style type="text/css">
    .page-blog p{margin: 15px 0px 15px 0px;word-spacing: 2px;}
    .page-blog h1{margin-bottom: -17px;letter-spacing: 1px;font-weight: 600;font-size: 37px;}
    .page-blog h6{font-weight: 600;font-size: 16px;}
    .team_edu{margin-top: 30px;}
    .team_edu p{margin-bottom: 0px;}
</style>
@endpush
@section('content')
    <!-- breadcumb-area-end -->
    <!-- page-blog-area-start -->
    <div class="page-blog-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12 mx-auto">
                    <div class="page-blog">
                       <h1>Become a Partner</h1>
                       <p>Every year, we help hundreds of skilled individuals, investors and entrepreneurs realise their dream of moving abroad. With offices in two of the most popular migration destinations in the world – Australia and Canada, our pool of clients is reaching numbers higher than ever before.</p>
                       <p>Our expert migration agents and lawyers are registered with the Migration Agents Registration Authority – MARA (Australia), Regulated Canadian Immigration Consultants – RCIC (Canada), and Immigration Advisers Authority – IAA (New Zealand). Their dedication and expertise ensure that scores of migrants get the chance to enjoy a new lifestyle, economic and social security, and new opportunities in life!</p>
                       <h6>Benefits of joining the eduaid Partner Community:</h6>
                       <p>Gain reliability: MARA and RCIC consultants will handle all the cases, provides credibility in your service industry.</p>
                       <h6>Empowering your Business:</h6>
                       <p>Introducing eduaid’s services add value and enhance the position of your company in the marketplace.</p>
                       <h6>Catch the Pace:</h6>
                       <p>Migration policy is always changing. As our consultants are always up to date with the latest or upcoming information, it will help to serve your clients with conﬁdence and ease.</p>
                       <h6>Earn Profits:</h6>
                       <p>Put on our services, assures a valuable contribution to your business.</p>
                       <h6>Enabling your Growth:</h6>
                       <p>We always consider our partners as part of the company, so we are persistently acquainted with innovative programs speciﬁcally designed to drive demand <br> In short, if you are in services industry or planning to step in this business your client pool or your network of connections, and our ability and expertise in helping aspiring migrants realise their dream of skilled and business migration, is a powerful yet welcome combination. </p>
                       <p>Collaborating with us will help drive up your revenue and strengthen your reputation.After all, teamwork makes the dream work!</p>
                       <p>We are hoping to hear back from you soon!</p>
                       <div class="team_edu">
                           <p>Team eduaid</p>
                           <a href="mailto:info[at]eduaid[dot]net" title="Mail to us">info[at]eduaid[dot]net</a>
                       </div>


                        <div class="video-box mt-5">
                            <video width="100%" height="450" poster="http://rivendellbd.com/eduaid-video/eduaid-video-poster.png" controls>
                              <source src="http://rivendellbd.com/eduaid-video/eduaid business visa proposition.mp4" type="video/mp4">
                              <source src="http://rivendellbd.com/eduaid-video/eduaid business visa proposition.ogg" type="video/ogg">
                              Your browser does not support the video tag.
                            </video>
                        </div>
                    </div>
                   
                </div>
                <div class="clearfix"></div>
                <div class="col-md-12 col-lg-12 col-12 mx-auto mt-5">
                    <h2 class="mb-5">Expression of interest form</h2>
                    <form id="myform" action="{{ route('became-a-partner-store') }}" method="POST" class="form-horizontal" role="form">
                        <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
                        
                        <div class="row">
                            <div class="col-lg-6 col-sm-6 col-12">
                                <div class="cf-box">
                                    <input placeholder="Your Name" id="name" name="name" type="text">
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6 col-12">
                                <div class="cf-box">
                                    <input placeholder="Company Name" id="company_name" name="company_name" type="text">
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6 col-12">
                                <div class="cf-box">
                                    <input placeholder="email Address*" id="email" name="email" required="" type="text">
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6 col-12">
                                <div class="cf-box">
                                    <input placeholder="Contact Number*" id="number" name="number" required="" type="text">
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6 col-12">
                                <div class="cf-box">

                                   <select name="country" required="" class="required">
                                        <option value="">----- Location of the main office * ------</option>
                                        @foreach($countries as $country)
                                         <option value="{{ $country->id}}">{{ $country->name}}</option>
                                        @endforeach
                                    </select>
                                     @if ($errors->has('country'))
                                          <span class="help-block">
                                              <strong class="text-danger">{{ $errors->first('country') }}</strong>
                                          </span>
                                      @endif 
                                </div>
                            </div>
                            <div class="col-lg-12 col-sm-12 col-12">
                                <div class="cf-box">
                                  <textarea id="offer_our_services" name="offer_our_services" placeholder="Please Type Your Message" style="min-height: 100px;"></textarea >
                                    
                                </div>
                            </div>

                            <div class="col-lg-12 col-sm-12 col-12">
                                <label for=""></label>
                                {!! NoCaptcha::display() !!} 
                                <input type="hidden" class="hiddenRecaptcha required" name="hiddenRecaptcha" id="hiddenRecaptcha">
                                @if ($errors->has('hiddenRecaptcha'))
                                          <span class="help-block">
                                              <strong class="text-danger">{{ $errors->first('hiddenRecaptcha') }}</strong>
                                          </span>
                                      @endif 
                              </div>

                            <div class="col-lg-12 col-sm-12 col-12 mt-5">
                                <div class="cf-box">
                                    <button type="submit" id="submit-btn" class="cont-submit btn-contact">SUBMIT</button>
                                </div>
                            </div>
                        </div>
                    </form>
                    
                </div>
                
            </div>
        </div>
    </div>

  @push('js') 

  {!! NoCaptcha::renderJs() !!}

  <script type="text/javascript">
    $(document).ready(function () { 
  

        $("#myform").validate({

            ignore: ".ignore",

            rules: {
                email: {
                    required: true,
                    email: true,
                },
                name: {
                    required: true,
                },

                company_name: {
                    required: true,
                },

                number: {
                    required: true,
                },

                country: {
                    required: true,
                }, 

                offer_our_services: {
                  required: true,
                  //valueNotEquals: "default", 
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

                company_name: {
                    required: "<span style='color:red'>Company Name  is required</span>",
                },

                number: {
                    required: "<span style='color:red'>Mobile  is required</span>",
                },

                offer_our_services: {
                    required: "<span style='color:red'>Please select an item!</span>",
                   // valueNotEquals: "<span style='color:red'>Please select an item!</span>"
                },



                hiddenRecaptcha: {
                    required: "<span style='color:red'>Please verify that you are not a robot.</span>",   
                }  
               
            }
        });

       

        // $.validator.addMethod("valueNotEquals", function(value, element, arg){
        //   alert(value);
        //   return arg !== value;
        //  }, "Value must not equal arg.");

        
    });

    
 
  </script>

  @endpush
@endsection
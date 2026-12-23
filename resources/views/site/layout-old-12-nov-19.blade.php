<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    @yield('head')   
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale = 1">
    <meta name="geo.position" CONTENT="144.962819; -37.821043">
    <meta name="geo.placename" CONTENT="1 Southbank Blvd, Southbank VIC 3006, Australia">
    <meta property="og:locale" content="en_GB">
    <meta property="og:type" content="article">
    <meta name="Classification" content="Business">
    <meta name="identifier-URL" content="https://www.eduaid.net">
    <meta name="coverage" content="Worldwide">
    <meta name="distribution" content="Global">
    <meta name="rating" content="General">
    <meta name="fb:page_id" content="eduaid.au">
    <!--Apple Meta Tags-->
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta content="yes" name="apple-touch-fullscreen" />
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="format-detection" content="telephone=no">
    <!--Apple Meta Tags -->
    <meta name="theme-color" content="#eb2227">
    <meta property="og:site_name" content="Eduaid">
    <!-- CSS -->
    <link rel="stylesheet"  href="{{asset('site/css/bootstrap.min.css')}}">
    {{-- <link rel="stylesheet"  href="{{asset('site/css/jquery-ui.min.css')}}"> --}}
    
    <link rel="stylesheet"  href="{{asset('site/css/fontawesome-all.min.css')}}">
    <link rel="stylesheet"  href="{{asset('site/css/flaticon.min.css')}}">
    <link rel="stylesheet"  href="{{asset('site/css/owl.carousel.min.css')}}">
    
    <link rel="stylesheet"  href="{{asset('site/css/pogo-slider.min.css')}}">
    <link rel="stylesheet"  href="{{asset('site/css/jquery.fancybox.min.css')}}">
    <link rel="stylesheet"  href="{{asset('site/css/magnific-popup.min.css')}}">
    <link rel="stylesheet"  href="{{asset('site/css/animate.min.css')}}">
    <link rel="stylesheet"  href="{{asset('site/css/meanmenu.min.css')}}">
    <link rel="stylesheet" href="{{asset('site/css/style.css')}}">
    <link rel="stylesheet" href="{{asset('site/css/responsive.css')}}">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('site/img/favicon.png')}}">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <style>
    .nav-pills .nav-link {
        border-radius: 0;
        background: #fff;
        border-bottom: 1px solid #dddfe2;
        font-size: 17px;
        padding: 13px 20px;

    }
    #google_translate_element{
            background: #00324c;
        padding: .5px 7px;
        float: right;
        margin-left: 15px;
        border-radius: 5px;
        margin-top: 1px;
    }
    .goog-te-gadget-simple{
        border: none !important;
        background: none !important;
        padding: 0 !important;
    }

    .goog-te-gadget-simple img{
        display: none !important;
    }

    .goog-te-gadget-simple span{
        color: #ffffff !important;
        border: none !important; 
    }

    /*Menu border*/
    #mobile_menu_active ul li a:hover{
        border-bottom: 2px solid #eb2227 !important;
       /* padding-bottom: 5px !important;*/
    }
    #mobile_menu_active ul li .search_border:hover{
        border-bottom: none !important;
    }
    #mobile_menu_active{
        margin-top: 0px;
        margin-left: 25px;
    }
    
    </style>

    @stack('css')

    <script src="{{asset('site/js/jquery-3.2.0.min.js')}}"></script>
    
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script src="https://www.googletagmanager.com/gtag/js?id=UA-145144140-1" async></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'UA-145144140-1');
    </script>
    <meta name="google-site-verification" content="oHGkqnot-5vnK-dphweRdUgWF-6ywxINHp203mNBq58" />
    <!-- Global site tag (gtag.js) - Google Ads: 715584838 -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-715584838"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

    </script>
</head>
<!-- oncontextmenu="return false;" oncopy="return false" oncut="return false" onpaste="return false" -->
<body>
<!-- <div id="preloader" class="d-md-none d-lg-none"></div> -->
<!-- header-start -->
<header>
    <div class="header-upper-area"> 
     <div class="container">
            <div class="row">
                <div class="col-lg-5 d-md-block col-md-5 col-12 xs-text-center">
                    <div class="lang-time">
                        <div class="lt-language d-xl-block mt-4">
                            <div id="google_translate_element"></div>
                            <script async type="text/javascript">
                                function googleTranslateElementInit() {
                                        new google.translate.TranslateElement({pageLanguage: 'en', includedLanguages: 'ar,bn,zh-CN,zh-TW,en,es,ja,ko,ms,pt', layout: google.translate.TranslateElement.InlineLayout.SIMPLE}, 'google_translate_element');
                                }
                            </script>
                            <script async src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
                        </div>
                        <div class="lt-time">
                            <p class="time text-left">
                                One-stop portal for Australia,<br/> Canada and New Zealand visa services
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 col-sm-12 col-md-7 col-12">
                    <div class="address-phone">
                        <div class="ap-address col-8">
                            <p class="address"><span><i class="fas fa-map-marker-alt"></i></span> 313 La Trobe St, Melbourne, VIC 3000</p>
                        </div>
                        <div class="ap-phone col-4">
                            <p class="phone"><a href="tel:+61399824458" title="Call Now"><span><i class="fas fa-phone"></i></span> +61399824458</a></p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-1 col-sm-6 col-md-6 col-6">
                    <div class="header-social">
                        <ul>
                            <li><a href="https://www.facebook.com/eduaid.au" target="_blank" title="Eduaid  Facebook"><i class="fab fa-facebook-f"></i></a></li>
                           
                            <li><a href="https://www.linkedin.com/company/eduaid/" target="_blank" title="Eduaid Linkedin"><i class="fab fa-linkedin-in"></i></a></li>
                            <li><a href="https://www.youtube.com/channel/UC41yFzw9C9BNGlMR4KudbDA" target="_blank" title="Eduaid Youtube"><i class="fab fa-youtube"></i></a></li>

                        </ul>
                    </div>
                </div>
                <div class="col-lg-1 col-sm-6 col-md-6 col-6">
                    <a href="{{ route('studentlogin') }}" class="btn btn-sm btn-success" style="color: #FFF;background: #00324c;border-radius: 5px;display: table;margin: auto;" title="Student Login">Client Login</a>
                </div>
            </div>
        </div> 
    </div>
    <div class="menu-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-2 col-sm-12 col-12">
                    <div class="logo">
                        <a href="{{route('site-home')}}"><img src="{{asset('site/img/home1/logo.png')}}" alt="Australia Immigration" title="eduaid Home"></a>
                    </div>
                </div>
                <div class="col-lg-10 offset-lg-0 col-md-10 offset-md-2 col-sm-12 offset-sm-0 col-12">
                    <div class="row menu">
                        <nav id="mobile_menu_active">
                            <ul>

                                <li><a href="{{route('site-about')}}" title="About">About</a></li>
                                <li><a href="{{route('site-services')}}" title="Services">Services</a></li>
                                @include('site.service-menu')

                                <li>
                                    <a href="{{route('site-home')}}#online_assesment" title="Assessment">Assessment</a>
                                </li>
                             {{--   <li>
                                    <a href="{{route('site-home')}}#find_university_section" title="">Find University</a>
                                </li> --}}

                                <li><a href="{{route('site-news')}}" title="News">News</a></li>

                                <li style="border-right: none;"><a href="{{route('site-contact')}}" title="Contact">Contact</a></li>

                                <li style="border-right: none;">
                                    <a href="#" data-toggle="modal" data-target="#search_modal" title="Search" class="search_border">
                                        <i class="fa fa-search"></i>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                    <div class="search-consultant">
                        <div class="sc-search">
                            <!-- search-modal-start -->
                            <div id="search_modal" class="search-modal modal fade" tabindex="-1" role="dialog" aria-hidden="true">
                                <div class="modal-dialog">

                                    <!-- Modal content-->
                                    <div class="modal-content">
                                        <div class="modal-close">
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true"><i class="fa fa-times fa-2x"></i> </span>
                                            </button>
                                        </div>

                                        <h4 class="modal-title">Type and Press Enter</h4>
                                        <form method="GET" action="{{ url('/web-search') }}" class="form-group">
                                            <input type="text" name="search" class="form-control" placeholder="Keyword Here">
                                            <br/>

                                            <input type="submit" value="Search" class="btn btn-success btn-lg">

                                        </form>

                                    </div>
                                </div>
                            </div>
                            <!-- search-modal-end -->
                        </div>

                        <div class="sc-consultant" style="margin-top: 3px;">
                            <a class="link" href="{{route('ask-an-agent')}}" title="Ask a Lawyer">Ask a Lawyer</a>
                            <div id="google_translate_element"></div>
                            <script async type="text/javascript">
                                function googleTranslateElementInit() {
                                        new google.translate.TranslateElement({pageLanguage: 'en', includedLanguages: 'ar,bn,zh-CN,zh-TW,en,es,ja,ko,ms,pt', layout: google.translate.TranslateElement.InlineLayout.SIMPLE}, 'google_translate_element');
                                }
                            </script>
                            <script async src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    @yield('header')
</header>
<!-- header-end -->
<!-- content -->
@yield('content')
<!-- footer-start -->
<footer>
    <div class="footer-top-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="fw-info footer-widget">
                        <div class="flogo">
                            <img src="{{asset('site/img/home1/footer-logo.png')}}" alt="Australia Immigration" title="eduaid">
                        </div>
                        <p class="text">eduaid Immigration Services is a One-stop portal for Australia, Canada and New Zealand Visa Services.</p>
                        <div class="address">
                            <h5><span><i class="fas fa-phone"></i></span> Contact :</h5><br/>
                            <p>Melbourne <br/>
                                T : +61 3 9982 4458
                            </p>
                            <p>Adelaide <br/>
                                T : 0422455704
                                <br/>
                                M: +61 (0) 412 586 958
                            </p>

                            <!--<p>Sydney Office<br/>
                                T : +61 2 9238 6352<br/>
                                M : +61 (0) 401 224 465,<br/>
                                 +61 (0) 412 586 958
                            </p>-->
                            <p>Dhaka (Dhanmondi)<br/>
                                T : +88 (02) 9110246<br/>
                                M : +88017 3333 2267 - 72
                            </p>
                            <p>Dhaka (Gulshan)<br/>
                               M: +8801318 218751 - 54
                            </p>
                            <p>Canada (Ontario)<br/>
                                T: +164 7835 1855
                            </p>
                            <p>Canada (Calgary)<br/>
                                T: +1403 991 8795
                            </p>
                           

                        </div>
                        <ul class="social">
                            <li><a href="https://www.facebook.com/eduaid.au" target="_blank" title="eduaid facebook"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="https://www.youtube.com/channel/UC41yFzw9C9BNGlMR4KudbDA" target="_blank" title="eduaid Youtube"><i class="fab fa-youtube"></i></a></li>
                            <li><a href="https://twitter.com/eduaid" target="_blank" title="eduaid twitter"><i class="fab fa-twitter"></i></a></li>
                            <li><a href="https://www.linkedin.com/company/eduaid" target="_blank" title="eduaid linkedin"><i class="fab fa-linkedin-in"></i></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6 col-12">
                    <div class="fw-categories footer-widget">
                        <h4 class="title">Quick Links</h4>
                        <ul class="list">
                            <li><a href="{{route('site-blogs')}}" title="Blog">Blog</a></li>
                            <li><a href="{{ route('site-services') }}" title="Services"> Services</a></li>
                            <li><a href="{{route('site-faq')}}" title="FAQs"> FAQs</a></li>
                            <li><a href="{{route('site-about')}}" title="About"> About</a></li>
                            <li><a href="https://www.mara.gov.au/becoming-an-agent/professional-standards-and-obligations/code-of-conduct" target="_blank" title="Code of Conduct"> Code of Conduct</a></li>
                            <li><a href="{{ route('studentlogin') }}" title="Client Login">Client Login</a></li>
                            <li><a href="{{ route('site-became-a-partner') }}" title="Become A Partner">Become A Partner</a></li>
                            <li><a href="{{ route('site-registration') }}" title="Registration">Registration</a></li>
                            <li><a href="{{ route('site-video-gallery') }}" title="Video Gallery">Video Gallery</a></li>
                        </ul>
                    </div>

                </div>
                <div class="col-lg-7">
                    <div id="footer_widget" style="width: 100%;">
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-sm-12 col-12">
                    <div class="fba-left">
                        <p><a href="{{route('site-home')}}" title="eduaid">eduaid</a> © {{ date('Y') }}. All Rights Reserved.</p>
                    </div>
                </div>
                <div class="col-lg-6 col-sm-12 col-12">
                    <div class="fba-right">
                        <p>Designed & Developed By <a href="http://www.revinr.com" target="_blank" style="color: #fff;" title="revinr">revinr</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @yield('footer')
    <a href="#" class="go-top"><i class="fa fa-angle-up fa-2x"></i></a>
    <input type="hidden" id="base" value="{{url('/')}}">
</footer>
<!-- footer-end -->
<!-- gmap-script -->
<script>
    $(document).ready(function(){
        var base = $('#base').val();
        $('#footer_widget').load(base+'/footer_widget');
    });
</script>

<script src="{{asset('site/js/jquery.sticky.min.js')}}"></script>
{{--  <script >
    $(document).ready(function(){
        $("#sidebar").sticky({topSpacing:100});
    });
</script> 
<script src="{{asset('site/js/jquery-ui.min.js')}}"></script>  --}}
<script src="{{asset('site/js/owl.carousel.min.js')}}"></script>
<script src="{{asset('site/js/jquery.pogo-slider.min.js')}}"></script>
{{--
    

<script src="{{asset('site/js/jquery.counterup.min.js')}}"></script>
 <script src="{{asset('site/js/parallax.min.js')}}"></script>
<script src="{{asset('site/js/countdown.min.js')}}"></script>  --}}
<script src="{{asset('site/js/jquery.fancybox.min.js')}}"></script>
<script src="{{asset('site/js/imagesLoaded-PACKAGED.js')}}"></script>
 <script src="{{asset('site/js/isotope-packaged.min.js')}}"></script>
<script src="{{asset('site/js/jquery.meanmenu.min.js')}}"></script>

<script src="{{asset('site/js/jquery.scrollUp.min.js')}}"></script>

<script src="{{asset('site/js/jquery.magnific-popup.min.js')}}"></script>
<script src="{{asset('site/js/jquery.mixitup.min.js')}}"></script>
<script src="{{asset('site/js/jquery.waypoints.min.js')}}"></script>
<script src="{{asset('site/js/popper.min.js')}}"></script>
<script src="{{asset('site/js/bootstrap.min.js')}}"></script>
<script src="{{asset('site/js/theme.min.js')}}"></script>

<script src="{{asset('site/js/loadMoreResults.min.js')}}"></script>



<script>
    // $('.page-blog .single-page-blog').loadMoreResults();
    $('.edu_news .page-blog').loadMoreResults({
        tag: {
            name: 'div',
            'class': 'single-page-blog'
        },
        displayedItems: 5,
        showItems: 5
    });
    $('.all_testimonial').loadMoreResults({
        tag: {
            name: 'div',
            'class': 'testimonial'
        },
        displayedItems: 5,
        showItems: 5
    });
</script>

@yield('scripts')
@stack('js')
</body>
</html>
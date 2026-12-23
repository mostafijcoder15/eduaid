<div class="menu-area hide_in_mobile">
    <div class="container-fluid">
        <div class="row" style="background: #30393a;">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-6 p-0">
                        <nav class="navbar navbar-expand-lg navbar-dark bg-dark top_nav">
                            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                            </button>
                            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                                <ul class="navbar-nav mx-auto navbar-top">
                                     <li class="nav-item active">
                                        <a class="nav-link" href="{{route('site-home')}}" title="Home">Home</a>
                                    </li>
                                    <li class="nav-item active">
                                        <a class="nav-link" href="{{route('site-about')}}" title="About">About</a>
                                    </li>
                                    <li class="nav-item active">
                                        <a class="nav-link" href="{{route('site-home')}}#online_assesment">Online Assessment</a>
                                    </li>
                                    <li class="nav-item active">
                                        <a class="nav-link" href="{{ route('site-services') }}" title="Services">Services</a>
                                    </li>
                                    <li class="nav-item active">
                                        <a class="nav-link" href="{{ route('site-registration') }}" title="Registration">Registration</a>
                                    </li>

                                     <li class="nav-item">
                                        <a class="nav-link" href="{{ route('site-became-a-partner') }}" title="Become A Partner">Become A Partner</a>
                                    </li> 
                                    <li class="nav-item">
                                        <a href="{{route('ask-an-agent')}}" title="Ask A Consultant" class="nav-link">Ask A Consultant</a>
                                    </li>
                                    <li class="nav-item">
                                         <a href="{{route('site-faq')}}" title="FAQ" class="nav-link">FAQ</a>
                                    </li>
                                    <li class="nav-item">
                                         <!--<a href="{{ route('site-video-gallery') }}" title="Media" class="nav-link">Video</a>-->
                                         <a href="https://www.eduaid.net/blogs" title="Blog">Blog</a>
                                    </li>
                                 
                                </ul>
                                 
                                <form class="form-inline search_form" method="GET" action="{{ url('/web-search') }}">
                                     <button class="search_btn" type="submit">
                                        <i class="fa fa-search"></i>
                                    </button>
                                    <input class="form-control mr-sm-2 search_field" type="search" placeholder="Search Here" aria-label="Search" name="search">
                                </form>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- --}}
    <div class="container-fluid">
        <div class="row gradient_bg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5">
                        <div class="row menu">
                            @include('site.service-menu')                           
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="logo-holder">
                            <div class="logo-box">
                                <a href="{{route('site-home')}}" title="Home">
                                    <img src="{{asset('site/img/home1/logo.png')}}" alt="eduaid" title="eduaid">   
                                </a>
                            </div>
                        </div>
                         
                    </div>
                    <div class="col-lg-5 p-0">
                       <div class="row">
                           <div class="col-md-6 col-lg-6 col-xl-6">
                                <ul class="list menu_2">
                                    <li>
                                        <a href="{{url('service/details/skilled-migration-new-zealand')}}" title="New Zealand">New Zealand</a>
                                    </li>
                                     <li>
                                        <a href="{{ route('newsletter') }}" title="News Letter">Newsletter</a>
                                    </li>
                                </ul>
                           </div>
                            <div class="col-md-6 col-lg-6 col-xl-6">
                                <ul class="list menu_2">
                                    <li>
                                        <a href="{{route('site-contacts')}}" title="">Contact Us</a>
                                    </li>
                                    <li>
                                        
                                        
                                         <a href="{{ route('site-video-gallery') }}" title="Media" class="nav-link">Video</a>
                                    </li>
                                    
                                </ul>
                           </div>
                       </div>
                       
                      
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>


{{-- show in mobile hide_in_desktop --}}

<div class="menu-area hide_in_desktop">
    <div class="container-fluid">
        <div class="row" style="background: #343a40;">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <nav class="navbar navbar-expand-lg navbar-dark bg-dark top_nav">
                           
                              <a href="{{route('site-home')}}" title="Home" class="navbar-brand" style="background: #fff;">
                                    <img src="{{asset('site/img/home1/logo.png')}}" alt="eduaid" title="eduaid" width="100">   
                                </a>
                            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#onlyMobile" aria-controls="onlyMobile" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                            </button>
                            <div class="collapse navbar-collapse" id="onlyMobile">
                                <ul class="navbar-nav mx-auto mobile-navbar-top">
                                    <li class="nav-item active">
                                        <a class="nav-link" href="{{route('site-about')}}" title="About">About</a>
                                    </li>
                                   
                                    <li class="nav-item active">
                                        <a class="nav-link" href="{{ route('site-services') }}" title="Services">Services</a>
                                    </li>
                                    <li class="nav-item active">
                                        <a class="nav-link" href="{{ route('site-contacts') }}" title="Contact">Contact Us</a>
                                    </li>
                                     <li class="nav-item active">
                                        <a class="nav-link" href="{{route('site-home')}}#online_assesment">Assessment</a>
                                    </li>
                                    <li class="nav-item active">
                                        <a class="nav-link" href="{{ route('site-news') }}" title="News">News</a>
                                    </li>

                                    <li class="nav-item active">
                                        <a class="nav-link" href="{{ route('newsletter') }}" title="News Letter">Newsletter</a>
                                    </li>
                                    

                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('site-became-a-partner') }}" title="Become A Partner">Become A Partner</a>
                                    </li> 
                                    <li class="nav-item">
                                        <a href="{{route('ask-an-agent')}}" title="Ask A Consultant" class="nav-link">Ask A Consultant</a>
                                    </li>
                                    
                                </ul>
                                 
                                <form class="form-inline search_form" method="GET" action="{{ url('/web-search') }}">
                                     <button class="search_btn" type="submit">
                                        <i class="fa fa-search"></i>
                                    </button>
                                    <input class="form-control mr-sm-2 search_field" type="search" placeholder="Keyword Here" aria-label="Search" name="search">
                                </form>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{{--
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
                             

                                <li><a href="{{route('site-news')}}" title="News">News</a></li>

                                <li style="border-right: none;"><a href="{{route('site-contacts')}}" title="Contact">Contact</a></li>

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
                            
                            <div id="search_modal" class="search-modal modal fade" tabindex="-1" role="dialog" aria-hidden="true">
                                <div class="modal-dialog">

                                   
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
                            
                        </div>

                        <div class="sc-consultant" style="margin-top: 3px;">
                            <a class="link" href="{{route('ask-an-agent')}}" title="Ask a Consultant">Ask a Consultant</a>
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

--}}

<nav class="navbar navbar-default navbar-mobile bootsnav">
        <div class="top-search">
            <div class="container">
                <form method="GET" action="{{ url('/web-search') }}">
                    

                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-search"></i></span>
                        <input type="text" class="form-control" placeholder="Type here & press enter ..." name="search">
                        <span class="input-group-addon close-search"><i class="fa fa-times"></i></span>
                    </div>
                </form>

            </div>
        </div>
        <!-- End Top Search -->

        <div class="container">            
            <!-- Start Atribute Navigation -->
            <div class="attr-nav">
                <ul class="">
                   
                    <li class="search"><a href="#"><i class="fa fa-search"></i></a></li>
                </ul>
            </div>
            <!-- End Atribute Navigation -->

            <!-- Start Header Navigation -->
            <div class="navbar-header">
                 <a href="{{route('site-home')}}" class="navbar-brand" href="#brand">
                    <img src="{{asset('site/img/home1/logo.png')}}" alt="Australia Immigration" title="eduaid Home" class="logo" width="100">
                
                </a>
                <a class="navbar-link" href="https://eduaid.net/ask-an-agent" title="Ask a Lawyer" style="font-size: 13px;padding: 5px 7px;background: #eb2227;color: #fff;border-radius: 10%;"><span class="ask_agent">Ask a Consultant</span></a>

                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu">
                    <i class="fa fa-bars"></i>
                </button>
                 
            </div>
            <!-- End Header Navigation -->

            <!-- Collect the nav links, forms, and other content for toggling -->
            <div class="collapse navbar-collapse" id="navbar-menu">
                <ul class="nav navbar-nav navbar-right" data-in="fadeInDown" data-out="fadeOutUp">
                    <li class="active"><a href="/">Home</a></li>
                    <li><a href="{{route('site-about')}}" title="About">About</a></li>
                    <li><a href="{{route('site-services')}}" title="Services">Services</a></li>
                    <li><a href="{{ route('site-registration') }}" title="Registration">Registration</a></li>

                  

                   {{--  <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" >Australia</a>
                        @foreach($visa_list as $i => $row)
                        <ul class="dropdown-menu">
                            <li class="dropdown">
                                <a href="{{ url('/service/details')}}/{{$row['parent_slug']}}" title="{{$row['parent']}}">
                                    {{$row['parent']}}
                                </a> --}}
                               {{--
                                    @foreach($row['childs'] as $value)
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a href="{{ url('/service/details')}}/{{$row['parent_slug']}}" title="{{$row['parent']}}">
                                                {{$row['parent']}}
                                            </a>
                                        </li>
                                        <li><a href="{{ url('/service/details')}}/{{$value->slug}}" title="{{$value->name}}">{{$value->name}}</a></li>
                                        
                                    </ul>
                                    @endforeach
                                --}}
                               
                           {{--  </li>
                        </ul>
                        @endforeach
                    </li> --}}
                    {{--canada --}}
                    
                        {{-- <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" >Canada</a>
                        @foreach($c_visa_list as $j => $crow)
                        <ul class="dropdown-menu">
                            <li class="dropdown">
                                <a href="{{ url('/service/details')}}/{{$crow['parent_slug']}}" title="{{$crow['parent']}}">
                                    {{$crow['parent']}}
                                </a> --}}
                               {{--
                                     @foreach($crow['childs'] as $cvalue)
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a href="{{ url('/service/details')}}/{{$crow['parent_slug']}}" title="{{$crow['parent']}}">
                                                {{$row['parent']}}
                                            </a>
                                        </li>
                                        <li><a href="{{ url('/service/details')}}/{{$cvalue->slug}}" title="{{$cvalue->name}}">{{$cvalue->name}}</a></li>
                                        
                                    </ul>
                                    @endforeach
                                --}}
                               
                          {{--   </li>
                        </ul>
                        @endforeach
                    </li> --}}
                    
                    <li><a href="{{route('site-news')}}" title="News">News</a></li>
                    <li><a href="{{ route('newsletter') }}" title="News Letter">Newsletter</a></li>
                    <li><a href="{{ route('site-video-gallery') }}" title="Media">Media</a></li>
                    <li><a href="{{url('service/details/skilled-migration-new-zealand')}}" title="New Zealand">New Zealand</a></li>
                    <li><a href="{{route('site-contact')}}" title="Contact">Contact Us</a></li>

                  
                </ul>
            </div><!-- /.navbar-collapse -->
        </div>   

</nav>
    <!-- End Navigation -->

    <div class="clearfix"></div>


    <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
    <script src="{{asset('site/mobile')}}/js/bootstrap.min.js"></script>

    <script src="{{asset('site/mobile')}}/js/bootsnav.js"></script>



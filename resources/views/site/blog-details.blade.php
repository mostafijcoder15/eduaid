@extends('site.layout')
@section('head')
    <title>{{$webBlog->title}}</title>
    <meta property="og:title" content="{{$webBlog->title}}">
    <meta property="og:image" content="{{asset('site/img/blog')}}/{{$webBlog->image}}">
    <meta name="description" content="{{$webBlog->meta_description}}">
    <meta name="keywords" content="{{$webBlog->meta_keyword}}">
    <link rel="canonical" href="https://www.eduaid.net/blog/details/{{$webBlog->slug}}"/>
    
    <meta property="og:url" content="https://www.eduaid.net/blog/details/{{$webBlog->slug}}">
    <meta property="og:description" content="{{$webBlog->meta_description}}">
            
            <meta name="twitter:title" content="{{$webBlog->title}}" />
        <meta name="twitter:description" content="Business Migration to Australia | Business Migration to Canada | Skilled Migration to Australia | Skilled Migration to Canada">
        <meta name="twitter:image:src" content="https://www.eduaid.net/site/img/seo/default.jpg">

    
    
@endsection
@section('content')
    <!-- breadcumb-area-start -->
    <div class="breadcumb-area bg-with-black">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcumb">
                        <ul class="links">
                            <li><a href="{{route('site-home')}}">Home</a></li>
                            <li><a href="{{route('site-blogs')}}">Blog</a></li>
                            <li><a href="#">{{$webBlog->title}}</a></li>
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
                    <div class="page-blog-details">
                        <div class="single-page-blog">
                            <div class="bimg">
                                @if(file_exists(public_path().'/site/img/blog/'.$webBlog->image) && $webBlog->image != null)
                                    <img src="{{asset('site/img/blog')}}/{{$webBlog->image}}" alt="{{$webBlog->alt_tag}}" title="{{$webBlog->alt_tag}}d">
                                @else
                                    <img src="{{asset('site/img//default.png')}}" alt="Default">
                                @endif
                            </div>
                            <div class="content">
                                <h1 class="title">{{$webBlog->h_title}}</h1>
                                <div class="meta">
                                    <div class="author">
                                        <div class="img">
                                            <img src="{{asset('site/img/author.ico')}}" alt="eduaid" title="eduaid">
                                        </div>
                                        <div class="name">
                                            <p>by eduaid</p>
                                        </div>
                                    </div>
                                    <div class="date">
                                        <p>
                                            <span><i class="far fa-calendar-alt"></i></span>

                                            {{$webBlog->created_at->format('M j, Y') }}
                                        </p>
                                    </div>

                                    <div class="business">
                                        <p><span><i class="fas fa-chart-bar"></i></span> Blog</p>
                                    </div>
                                </div>
                                <p class="text">
                                    {!!$webBlog->details!!}
                                </p>

                                <div class="row">
                                    <div class="col-sm-12">
                                        <div id="disqus_thread"></div>
                                        <script>

                                        /**
                                        *  RECOMMENDED CONFIGURATION VARIABLES: EDIT AND UNCOMMENT THE SECTION BELOW TO INSERT DYNAMIC VALUES FROM YOUR PLATFORM OR CMS.
                                        *  LEARN WHY DEFINING THESE VARIABLES IS IMPORTANT: https://disqus.com/admin/universalcode/#configuration-variables*/
                                        var disqus_config = function () {
                                        this.page.url = '{{ Request::url() }}';  // Replace PAGE_URL with your page's canonical URL variable
                                        this.page.identifier = '{{ $webBlog->id }}'; // Replace PAGE_IDENTIFIER with your page's unique identifier variable
                                        };
                                        (function() { // DON'T EDIT BELOW THIS LINE
                                        var d = document, s = d.createElement('script');
                                        s.src = 'https://eduaid-1.disqus.com/embed.js';
                                        s.setAttribute('data-timestamp', +new Date());
                                        (d.head || d.body).appendChild(s);
                                        })();
                                        </script>
                                        <noscript>Please enable JavaScript to view the <a href="https://disqus.com/?ref_noscript">comments powered by Disqus.</a></noscript>
                                    </div>                                    
                                </div>
                            </div>
                        </div>


                        @if(count($related_blogs)>0)
                        <div class="row">
                            <div class="col-md-12">
                                <div class="bd-accordion">
                                    <h2 class="bda-title">Related Blogs</h2>
                                    <div id="accordion">
                                        @foreach($related_blogs as $i => $related)
                                        <div class="card">
                                            <div class="card-header">
                                              <h5 class="mb-0">
                                                <a class="btn btn-link collapsed" href="{{url('/blog/details/')}}/{{$related->slug}}">
                                                  {{$related->title}}
                                                </a>
                                              </h5>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="col-lg-4 offset-lg-0 col-md-6 offset-md-3 col-sm-8 offset-sm-2 col-12">
                    <div class="sd-sidebar">
                        <div class="sdsw-feature sd-sidebar-widget">
                            <h4 class="title">Recent Blog</h4>

                            <ul class="list">
                                @foreach($blogs as $data)
                                    <li>
                                        <a href="{{url('/blog/details/')}}/{{$data->slug}}">
                                            <span class="img">
                                                @if(file_exists(public_path().'/site/img/blog/'.$data->image) && $data->image != null)
                                                    <img src="{{asset('site/img/blog')}}/{{$data->image}}" alt="{{$data->title}}" title="{{$data->title}}">
                                                @else
                                                    <img src="{{asset('site/img/default.png')}}" alt="Default">
                                                @endif
                                            </span>
                                            <span class="content">
                                                <span class="name">{{$data->title}}</span>
                                                <span class="date"><i class="fa fa-calendar-alt"></i>{{$data->created_at->format('M j, Y') }}</span>
                                            </span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        @include('site.consultation')

                        @include('site.contact_sidebar')
                        
                        @if(count($blog_tags)>0)
                        <div class="sdsw-tags sd-sidebar-widget">
                            <h4 class="title">Tags</h4>
                            <ul class="tags">
                                @foreach($blog_tags as $tag)
                                <li>
                                    <a>{{ $tag }}</a>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- page-blog-area-end -->
@endsection
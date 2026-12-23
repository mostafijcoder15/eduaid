<div class="col-md-6 p-0">
    <ul class="menu_2">
        <li class="mega"><a class="disable menu_2_txt" href="{{ route('site-services') }}" title="Australia">Australia</a>
            <ul class="mega-menu" style="left: 0%;">
                @foreach($visa_list as $i => $row)
                <li>
                   @if($row['parent_slug']=='business-migration-australia')
                    <a href="{{ url('/business-migration-to-australia')}}" title="{{$row['parent']}}"  class="text-uppercase">  {{$row['parent']}}</a>
                   
                   @else
                    <a href="{{ url('/service/details')}}/{{$row['parent_slug']}}" title="{{$row['parent']}}"  class="text-uppercase">  {{$row['parent']}}</a>
                   @endif
                    <ul class="">
                        @foreach($row['childs'] as $value)
                        <li><a href="{{ url('/service/details')}}/{{$value->slug}}" title="{{$value->name}}">{{$value->name}}</a></li>
                        @endforeach
                    </ul>
                </li>
                
                @if(($i+1)% 4 != 0 || $i == 0)
                    <li class="seperator_menu"></li>
                @endif

   
                @endforeach
            </ul>
        </li>
        <li>
            <a href="{{route('site-news')}}" title="News & Events" class="menu_2_txt">News & Events</a>
        </li>
    </ul>
</div>
<div class="col-md-6 p-0">
<ul class="menu_2">
    <li class="mega menu_2_txt">
        <a class="disable menu_2_txt" href="#">Canada</a>
        <ul class="mega-menu" style="left: -99%;">
            @foreach($c_visa_list as $j => $crow)
                <li>
                    
                    @if($crow['parent_slug']=='business-migration-to-canada')
                    <a href="{{ url('/business-migration-to-canada')}}" title="{{$crow['parent']}}"  class="text-uppercase">  BUSINESS MIGRATION</a>
                   
                   @else
                    <a href="{{ url('/service/details')}}/{{@$crow['parent_slug']}}" title="{{$crow['parent']}}" class="text-uppercase">  {{@$crow['parent']}}</a>
                    @endif
                    <ul class="">
                        @foreach($crow['childs'] as $cvalue)
                        <li><a href="{{ url('/service/details')}}/{{@$cvalue->slug}}" title="{{@$cvalue->name}}">{{@$cvalue->name}}</a></li>
                        @endforeach
                    </ul>
                </li>
                @if(($j+1) % 4 != 0 || $j == 0)
                    <li class="seperator_menu" style="height: 100px;"></li>
                @endif
            @endforeach

        </ul>
    </li>
    <li>
        <a href="{{route('site-testimonials')}}" title="Testimonial" class="menu_2_txt">Testimonial</a>
    </li>
</ul>
</div>



<li class="mega"><a class="disable" href="{{ route('site-services') }}">Australia</a>
    <ul class="mega-menu">
        @foreach($visa_list as $i => $row)
        <li>
            <a href="{{ url('/service/details')}}/{{$row['parent_slug']}}" title="{{$row['parent']}}"  class="text-uppercase">  {{$row['parent']}}</a>

            <ul class="">
                @foreach($row['childs'] as $value)
                <li><a href="{{ url('/service/details')}}/{{$value->slug}}" title="{{$value->name}}">{{$value->name}}</a></li>
                @endforeach
            </ul>
        </li>
        @if(($i+1) % 4 != 0 || $i == 0)
        <li class="seperator_menu"></li>
        @endif
        @endforeach
    </ul>
</li>
<li class="mega">
    <a class="disable" href="#">Canada</a>
    <ul class="mega-menu">
        @foreach($c_visa_list as $j => $crow)
            <li>
                <a href="{{ url('/service/details')}}/{{@$crow['parent_slug']}}" title="{{$crow['parent']}}" class="text-uppercase">  {{@$crow['parent']}}</a>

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

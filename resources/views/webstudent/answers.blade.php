<div class="row">
    <div class="col-md-12">
        <div class="page-blog">
            @foreach($questions as $data)
                <div class="single-page-blog">
                    <div class="content">
                        <h4 class="title">
                            {{$data->question}}
                        </h4>
                        <div class="meta">
                            <div class="author">
                                <div class="name">
                                    <p>{{$data->category_data->name}}</p>
                                </div>
                            </div>
                            <div class="date">
                                <p>
                                    <span><i class="far fa-calendar-alt"></i></span>

                                    {{$data->created_at->format('M j, Y') }}
                                </p>
                            </div>

                        </div>

                        <p class="text">
                            @if($data->answer != null)
                                {!! $data->answer !!}
                            @else
                                <span style="background: yellow;">Please wait for Expert's response.</span>
                            @endif
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
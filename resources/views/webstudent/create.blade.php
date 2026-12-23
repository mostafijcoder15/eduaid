@extends('site.layout')

@push('css')

    <style type="text/css">

        header{

            display: none;
        }



    </style>

@endpush

@section('content')




    <nav class="navbar navbar-expand-lg" style="background-color: #39444e !important;">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="{{asset('site/img/home1/footer-logo.png')}}" class="img-responsive" style="width: 150px;">
            </a>

            <a class="btn btn-style-1 btn-xs" href="{{ route('studentlogout') }}">Logout</a>

        </div>
    </nav>


    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-2">
                <div class="row">
                    <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical" style="width: 100%; background: #fff; min-height: 500px; box-shadow: 1px 3px 7px rgba(0, 0, 0, 0.3);">
                        <br/>

                        @include('webstudent.nav')


                    </div>
                </div>

            </div>
            <div class="col-md-10 col-lg-10 col-sm-9 col-xs-10">
                <br/>
                <div class="tab-content" id="v-pills-tabContent">

                    @if (\Session::has('success'))
                        <div class="alert alert-success">

                            <h3>{!! \Session::get('success') !!}</h3>

                        </div>
                    @endif




                    {!! Form::open(array('route' => 'web-studentdocument-add','method'=>'POST','enctype'=>'multipart/form-data')) !!}


                    <div class="input-group control-group increment" >
                        <input type="text" name="title[]" class="form-control" placeholder="Title">
                        <input type="file" name="files[]" class="form-control" placeholder="Upload">
                        <div class="input-group-btn">
                            <button class="btn btn-success" type="button"><i class="glyphicon glyphicon-plus"></i>Add</button>
                        </div>
                    </div>
                    <div class="clone hide">
                        <div class="control-group input-group" style="margin-top:10px">

                            <input type="text" name="title[]" class="form-control" placeholder="Title">

                            <input type="file" name="files[]" class="form-control" placeholder="Upload">

                            <div class="input-group-btn">
                                <button class="btn btn-danger" type="button"><i class="glyphicon glyphicon-remove"></i> Remove</button>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-danger" style="margin-top:10px">Submit</button>

                    {!! Form::close() !!}



                </div>
            </div>
        </div>
    </div>
    <br/>
@endsection

@push('js')
    <script type="text/javascript">

        $(document).ready(function() {

            $(".btn-success").click(function(){
                var html = $(".clone").html();
                $(".increment").after(html);
            });

            $("body").on("click",".btn-danger",function(){
                $(this).parents(".control-group").remove();
            });

        });

    </script>


@endpush
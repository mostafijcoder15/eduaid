@extends('site.layout')
@section('content')


    <div class="container">
        @if(session()->has('msg'))
            <div class="alert alert-info">
                <a class="close" href="#">&times;</a>
                <strong><i class="fa fa-info"></i></strong>&nbsp;
                &nbsp;
                {{session()->get('msg')}}
            </div>
        @endif

        <br>
        <h3 class='text-center'>{{@$result}}</h3>
        <br>
    </div>

   
@endsection
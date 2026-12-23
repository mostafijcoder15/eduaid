@extends('site.layout')

@push('css')

    <style type="text/css">

        header{

            display: none;
        }



    </style>

@endpush

@section('content')
    <br/>
<div class="container">
    <div class="row">
        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-2">
            <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">

                @include('webstudent.nav')


            </div>
        </div>
        <div class="col-md-9 col-lg-9 col-sm-9 col-xs-10">
            <div class="tab-content" id="v-pills-tabContent">

                @if (\Session::has('success'))
                    <div class="alert alert-success">

                            <h3>{!! \Session::get('success') !!}</h3>

                    </div>
                @endif

                <div>
                    {!!Form::model($wedocument,['method'=>'PETCH', 'enctype'=>'multipart/form-data', 'route'=>['web-studentdocument-update',$wedocument->id]])!!}
                        <div class="row">



                            @if($wedocument->academic_document)

                                <div class="col-md-6">
                                    <img src="{{asset('/site/documents/academic')}}/{{$wedocument->academic_document}} "   width="80px">
                                </div>

                            @endif


                            <div class="col-lg-6 col-sm-6 col-12">

                                <label for="file">Academic Documents</label>
                                <div class="cf-box">
                                    <input type="file"  name="academic_document" class="custom_input" value="{{ $wedocument->academic_document }}">
                                </div>
                            </div>






                                @if($wedocument->bank_statement)

                                    <div class="col-md-6">
                                        <img src="{{asset('/site/documents/bank')}}/{{$wedocument->bank_statement}} "   width="80px">
                                    </div>

                                @endif

                            <div class="col-lg-6 col-sm-6 col-12">
                                <label for="file">Bank Statement</label>
                                <div class="cf-box">
                                    <input type="file"  name="bank_statement" class="custom_input" value="{{ $wedocument->bank_statement }}">
                                </div>
                            </div>


                                @if($wedocument->birth_certificate)

                                    <div class="col-md-6">
                                        <img src="{{asset('/site/documents/birth')}}/{{$wedocument->birth_certificate}}"   width="80px">
                                    </div>

                                @endif


                            <div class="col-lg-6 col-sm-6 col-12">
                                <label for="file">Birth Certificate</label>
                                <div class="cf-box">
                                    <input type="file"  name="birth_certificate" class="custom_input" value="{{$wedocument->birth_certificate}}">
                                </div>
                            </div>





                            <div class="col-lg-12 col-sm-12 col-12">
                                <div class="cf-box">
                                    <button id="submit" class="cont-submit btn-contact" name="submit">UPDATE</button><br/>


                                </div>
                            </div>
                        </div>
                    {!! Form::close() !!}
                </div>


            </div>
        </div>
    </div>
</div>
<br/>
@endsection

@extends('expert.layout.master')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.min.css">
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card" style="padding-left: 15px; margin-top: 15px;">
                            <h5 class="card-header-text notice-head">Give Answer</h5>
                            <hr>
                            {!! Form::model($question, 
                                          [
                                              'method' => 'PETCH',
                                              'route' => [
                                                  'question-update',
                                                  $question->id
                                              ],
                                              'class'=>'md-form-horizontal'
                                          ]
                                      ) 
                                  !!}
                                <div class="row">
                                  <div class="col-md-12">
                                      <h4><strong>Question : </strong>{{$question->question}}</h4>
                                  </div>
                                  <div class="col-md-12">
                                      <h6><strong>Category : </strong>{{$question->category_data->name}}</h6>
                                  </div>

                                  <div class="col-md-12" style="margin-top: 30px;">
                                    <div class="md-input-wrapper">
                                      <textarea name="answer" class="md-form-control my-editor" rows="4" required="required">{!!$question->answer!!}</textarea>
                                      <label>Answer*</label>
                                      <span class="md-line"></span>
                                    </div>
                                  </div>

                                  <div class="col-md-12">
                                    <div class="md-input-wrapper">
                                      <input type="submit" class="btn btn-success pull-right md-form-control" value="Save" >
                                    </div>
                                  </div>
                                </div>
                            {!! Form::close() !!}
                        </div>
                    </div>
            </div>
            </div>
        </div>
    </div>
</div>
@push('js')
<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/adapters/jquery.js') }}"></script>
<script>
     $(document).ready(function () {
         $('#categories').select2();
     });
     $('textarea.my-editor').ckeditor({
          filebrowserImageBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Images',
          filebrowserImageUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Images&_token={{csrf_token()}}',
          filebrowserBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Files',
          filebrowserUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Files&_token={{csrf_token()}}'
      });
 </script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js"></script>
@endpush
@endsection

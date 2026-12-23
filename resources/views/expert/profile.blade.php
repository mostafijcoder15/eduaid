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
                            <h5 class="card-header-text notice-head">Profile</h5>
                            <hr>
                            {!! Form::model($expert, 
                                          [
                                              'method' => 'POST',
                                              'url' => url('expert/profile-update'),
                                              'enctype'=>'multipart/form-data',
                                              'class'=>'md-form-horizontal'
                                          ]
                                      ) 
                                  !!}
                                <div class="row">
                                  <div class="col-md-12">
                                      <div class="md-input-wrapper">
                                        <input type="text" name="name" value="{{$expert->name}}" class="md-form-control" required="required">
                                        <label>Name*</label>
                                        <span class="md-line"></span>
                                      </div>
                                    </div>

                                <div class="col-md-12">
                                  <div class="md-input-wrapper">
                                    <input type="text" name="mobile" value="{{$expert->mobile}}" class="md-form-control" required="required">
                                    <label>Mobile*</label>
                                    <span class="md-line"></span>
                                  </div>
                                </div>

                                    <div class="col-md-12">
                                      <div class="md-input-wrapper">
                                        <input type="number" name="experience" value="{{$expert->experience}}" min="0" step="1" class="md-form-control" required="required">
                                        <label>Experience (in Year)*</label>
                                        <span class="md-line"></span>
                                      </div>
                                    </div>

                                    <div class="col-md-12">
                                      <div class="md-input-wrapper">
                                        <input type="text" name="license" value="{{$expert->license}}" class="md-form-control" required="required">
                                        <label>License Number*</label>
                                        <span class="md-line"></span>
                                      </div>
                                    </div>

                                    <div class="col-md-12">
                                      <div class="md-input-wrapper">
                                        <textarea name="bio" class="md-form-control my-editor" rows="4" required="required">{!!$expert->bio!!}</textarea>
                                        <label>Short Profile (Bio)*</label>
                                        <span class="md-line"></span>
                                      </div>
                                    </div>

                                    <div class="col-md-12">
                                      <div class="md-input-wrapper">
                                        <select name="categories[]" multiple="" id="categories" class="md-form-control" required="">
                                            @foreach($categories as $value)
                                              <option value="{{$value->id}}" @if(in_array($value->id,$expertCategory)){{'selected'}}@endif>{{$value->name}}</option>
                                            @endforeach
                                        </select>
                                        <label>Choose Categories*</label>
                                        <span class="md-line"></span>
                                      </div>
                                    </div>

                                    <div class="col-md-12">
                                      <div class="md-input-wrapper">
                                        <img src="{{asset('experts')}}/{{$expert->photo}}" height="80">
                                        <input type="file" name="photo" class="md-form-control">
                                        <span class="md-line"></span>
                                      </div>
                                    </div>

                                    <div class="col-md-12">
                                      <div class="md-input-wrapper">
                                        <input type="email" name="email" value="{{$expert->email}}" class="md-form-control" required="required">
                                        <label>Email*</label>
                                        <span class="md-line"></span>
                                      </div>
                                    </div>

                                    <div class="col-md-12">
                                      <div class="md-input-wrapper">
                                        <input type="password" name="password" class="md-form-control">
                                        <label>Password</label>
                                        <span class="md-line"></span>
                                      </div>
                                    </div>

                                    <div class="col-md-12">
                                      <div class="md-input-wrapper">
                                        <input type="password" name="confirm-password" class="md-form-control">
                                        <label>Confirm Password</label>
                                        <span class="md-line"></span>
                                      </div>
                                    </div>

                            <div class="col-md-12">
                              <div class="md-input-wrapper">
                                <input type="submit" class="btn btn-success pull-right md-form-control" value="Update" >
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

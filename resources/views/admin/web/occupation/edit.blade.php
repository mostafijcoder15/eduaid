@extends('admin.layout.master')

@section('content')

<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/dataTables.bootstrap4.min.css') }}">

<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/buttons.dataTables.min.css') }}">

<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/responsive.bootstrap4.min.css') }}">

<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/adapters/jquery.js') }}"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.min.css">

<div class="tab-list">
   <!-- Row Starts -->
   <div class="row">
      <div class="col-lg-12 p-0">
         <div class="main-header" style="margin-top: 0px;">
            <h4>Revinr WEB</h4>
            <!-- <ol class="breadcrumb breadcrumb-title breadcrumb-arrow">
               <li class="breadcrumb-item">
                  <a href="{{ url('/home') }}">
                     <i class="icofont icofont-home"></i>
                  </a>
               </li>
               <li class="breadcrumb-item">
                  <a href="{{ url('crm/permission') }}">{{ $page_name }}</a>
               </li>
            </ol> -->
         </div>
      </div>
   </div>
   <div class="row">
      <div class="col-md-12">
         <div class="card">

            <div class="card-block breadcrumb-icon-block">
               <ul id="breadcrumb-triangle">
                  <li>
                     <a href="{{ url('/home') }}">
                        <span class="icofont icofont-home"> </span>
                     </a>
                  </li>
                  <li>
                     <a href="{{ route('web-occupations-list') }}">
                        <span class="icofont icofont-double-right"> </span>
                        Occupations
                     </a>
                  </li>
               </ul>
            </div>
         </div>
      </div>
   </div>
  <div class="card-block">
              <h5>Update Occupation</h5>
              <br>
      {!!Form::model($weboccupation,['method'=>'PETCH', 'enctype'=>'multipart/form-data', 'route'=>['web-occupations-update',$weboccupation->id]])!!}
              <div class="row">
                <div class="col-md-12">
                  {{--Occupation title--}}
                  <div class="md-input-wrapper">
                    <input type="text" name="title" class="md-form-control" required="required" value="{{$weboccupation->title}}">
                    <label>Title *</label>
                    <span class="md-line"></span>
                  </div>
                  </div>


                  <div class="col-md-12">
                      {{--Occupation title--}}
                      <div class="md-input-wrapper">
                          <input type="text" name="slug" class="md-form-control" required="required" value="{{$weboccupation->slug}}">
                          <label>Slug *</label>
                          <span class="md-line"></span>
                      </div>
                  </div>

                  {{--Occupation Short code--}}
                  <div class="col-md-6">
                    <div class="md-input-wrapper">
                      <input type="text" name="shortcode" class="md-form-control" required="required" value="{{$weboccupation->shortcode}}">
                      <label>Short Code</label>
                      <span class="md-line"></span>
                    </div>
                  </div>
                  {{-- Occupation ANZSEO code--}}
                   <div class="col-md-6">
                    <div class="md-input-wrapper">
                        <input type="text" name="anzseo" class="md-form-control" required="required" value="{{$weboccupation->anzseo}}">
                        <label>ANZSEO Code</label>
                        <span class="md-line"></span>
                    </div>
                   </div>

                    <div class="col-md-12">
                        <div class="md-input-wrapper">
                          <textarea name="details" class="md-form-control my-editor">{{$weboccupation->details}}</textarea>

                          <span class="md-line"></span>
                           <label>Description</label>
                        </div>
                    </div>
                    <div class="col-md-12">
                      <div class="md-input-wrapper">
                           <textarea name="notice" class="md-form-control my-editor">{{$weboccupation->notice}}</textarea>
                          <label>Notice</label>
                          <span class="md-line"></span>
                      </div>
                    </div>
                    <div class="col-md-12">
                    <div class="md-input-wrapper">
                        <select name="type" class="md-form-control" required="">
                            <option disabled="" selected="" value="">Choice One</option>
                            @foreach ($webspacialvisa as $row)
                                <option value="{{ $row->occupation_type}}" @if($row->occupation_type==$weboccupation->type) {{'selected'}} @endif>{{ $row->name }}</option>
                            @endforeach
                        </select>
                        <span class="md-line"></span>
                    </div>
                </div>
                {{-- Occupation State --}}

                <div class="col-md-12">
                    <div class="md-input-wrapper">
                        <select multiple="multiple" name="states_id" class="md-form-control" id="state">


                            @foreach ($webstates as $row)

                                <option value="{{$row->id}}" @if(in_array($row->id,$web_states)){{ 'selected' }}@endif>{{$row->name}}

                                </option>
                            @endforeach

                        </select>
                        <span class="md-line"></span>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="visa_type_div">
                        @foreach($list as $i => $row)
                            <div class="form-group row">
                                <div class="col-md-2">
                                    <label for="chkcustom" class="form-control-label">{{$row['state']}}</label>
                                    <input type="hidden" name="state_id[]" value="{{$row['state_id']}}">
                                </div>
                                <div class="col-md-10">
                                    @foreach($row['visa_list'] as $j => $visalist)
                                        <h6>{{$visalist['parent']}}</h6>
                                        @foreach($visalist['childs'] as $k => $child)
                                            <label class="custom-control custom-checkbox">
                                                <input type="checkbox" name="visatype_id_{{$i}}[]" class="custom-control-input" value="{{$child->id}}" @if($model->check_state($child->id,$weboccupation->id,$row['state_id']) == true){{'checked'}}@endif>
                                                <span class="custom-control-indicator"></span>
                                                <span class="custom-control-description">{{$child->name}}</span>
                                            </label>
                                            <br>
                                        @endforeach
                                        <br>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                 <div class="col-md-12">
                    <div class="md-input-wrapper">
                      <input type="submit" class="btn btn-success pull-right md-form-control f-right" value="Update" >
                    </div>
                  </div>
              </div>

      {!! Form::close() !!}
  </div>
</div>

@push('styles')
<style type="text/css" media="screen">
   #advanced-table_wrapper{
      margin-top: 2%;
   }
   .alert alert-success p{
      color:#fff;
   }
   .switchery-small small{
        background-color: rgb(255, 255, 255) !important;
   }
   .cus {
      position: absolute;
      right: 20px;
   }

</style>
@endpush
@push('js')

    <script type="text/javascript">
          $('#state').on('change', function(){
              var state = $('#state').val();
              var array = JSON.stringify(state);

              if(state != null){
                  $('.visa_type_div').load('get_visatypes/'+array);
              }else{
                  $('.visa_type_div').html('');
              }
              
          });
      </script>

    <script type="text/javascript">

        $('textarea.my-editor').ckeditor({
            filebrowserImageBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Images',
            filebrowserImageUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Images&_token={{csrf_token()}}',
            filebrowserBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Files',
            filebrowserUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Files&_token={{csrf_token()}}'
        });
    </script>


    <script>
        $(document).ready(function () {
            $('#state').select2();
        });
    </script>

    <script>
        $(document).ready(function () {
            $('#visa').select2();
        });
    </script>

   <script type="text/javascript">
      var advance1;
      var falseMsg;
      var trueMsg;
      var title;
      var msg;
      $(document).ready(function(){
          set_switchery();
          advance = $('#advanced-table').DataTable( {
            dom: 'Bfrtip',
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
          } );

          $("div.dt-buttons").css("float", "");
          $('.dt-buttons').addClass("pull-right");
      });
      function set_switchery(){
         $(".switchery").each(function(){
            new Switchery($(this).get(0), {
                color:'rgb(91, 93, 89)',
                secondaryColor: '#cc2424',
                jackSecondaryColor: '#c8ff77',
                size: 'small'
            });
            var changeCheckbox = $(this).get(0);
            changeCheckbox.onchange = function() {
                falseMsg = $(this).data('falsemsg');
                trueMsg = $(this).data('truemsg');
                var field_name = $(this).data('field_name');
                var id=$(this).data('id');
                if(changeCheckbox.checked == true){
                    var yesUrl="{{ url('crm/university') }}/updateStatus/"+id+"/1/"+field_name;
                    $.ajax({
                        url:yesUrl,
                        success: function(data) {
                           //advance.draw();
                           //alert(trueMsg);
                           msg=trueMsg;
                           title="Success ! ";
                           $('.btn-success').click();

                        }
                    });
                } else if(changeCheckbox.checked == false) {
                    var noUrl="{{ url('crm/university') }}/updateStatus/"+id+"/0/"+field_name;
                    $.ajax({
                        url:noUrl,
                        success: function(data) {
                           //advance.draw();
                           title=" ";
                           //alert(falseMsg);
                           msg=falseMsg;
                           $('.d1').click();
                        }
                    });
                }
            };
         });
       }

      $('.notifications > .btn').on('click',function(e){
        e.preventDefault();
        var nFrom = $(this).attr('data-from');
        var nAlign = $(this).attr('data-align');
        var nIcons = $(this).attr('data-icon');
        var nType = $(this).attr('data-type');
        var nAnimIn = $(this).attr('data-animation-in');
        var nAnimOut = $(this).attr('data-animation-out');
        notify(nFrom, nAlign, nIcons, nType, nAnimIn, nAnimOut,title,msg);
      });
   </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js"></script>
   <script src="{{ asset('/admin/assets/js/data-table.js') }}"></script>
   <script src="{{ asset('/admin/assets/js/custom_notification.js') }}"></script>
@endpush
@endsection
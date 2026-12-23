@extends('admin.layout.master')
 
@section('content')

<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/dataTables.bootstrap4.min.css') }}">

<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/buttons.dataTables.min.css') }}">

<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/responsive.bootstrap4.min.css') }}">


<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/adapters/jquery.js') }}"></script>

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
                       <a href="{{ route('web-general-settings-list') }}">
                          <span class="icofont icofont-double-right"> </span> 
                          Manage General Settings
                        </a>
                    </li>
               </ul>
            </div>
         </div>
      </div>
   </div>
   <h4 class="text-center">Update General Settings</h4><br/>
 <div class="card-block">
    
    {!!Form::model($general,['method'=>'PETCH', 'enctype'=>'multipart/form-data', 'route'=>['web-general-settings-update',$general->id]])!!}
    <div class="row">
        <div class="col-md-6">
          {{--slider_text--}}
          <div class="md-input-wrapper">
          <h5>Homepage Heading</h5>      
            <textarea name="slider_text" class="md-form-control my-editor">
              {{$general->slider_text}}
            </textarea>     
            <span class="md-line"></span>
          </div>
        </div> 
        
        <div class="col-md-6">
          {{--facebook--}}
          <div class="md-input-wrapper">   
           <h6>Facebook Link</h6>   
            <input type="url" name="facebook"class="form-control"  value=" {{$general->facebook}}">              
          </div>
        </div>
        <div class="col-md-6">
          {{--twitter--}}
          <div class="md-input-wrapper"> 
           <h6>Twitter Link</h6>     
            <input type="url" name="twitter" class="form-control" value=" {{$general->twitter}}">            
          </div>
        </div>
        <div class="col-md-6">
          {{--google_plus --}}
          <div class="md-input-wrapper">  
           <h6>Google Plus Link</h6>    
            <input type="url" name="google_plus" class="form-control" value=" {{$general->twitter}}">
           
            <span class="md-line"></span>
          </div>
        </div>
        <div class="col-md-6">
          {{--linkedin --}}
          <div class="md-input-wrapper"> 
            <h6>Linkedin Link</h6>     
            <input type="url" name="linkedin" class="form-control" value=" {{$general->linkedin}}">
            <span class="md-line"></span>
          </div>
        </div>
        <div class="col-md-6">
          {{--youtube --}}
          <div class="md-input-wrapper"> 
            <h6>Youtube Link</h6>     
            <input type="url" name="youtube" class="form-control" value=" {{$general->youtube}}">
            <span class="md-line"></span>
          </div>
        </div>
      </div>
      <div class="row">    
    
      </div>     
     
      {{-- image --}}
      <div class="row">       
         <div class="col-md-6">
           <div class="md-input-wrapper">
                <input type="file" name="slider_image" style="background:#fff0f0;"  class="md-form-control">
                <label style="margin-top: -8px;">Slider Image - (jpg/png/gif) *</label>
                <span class="md-line"></span>             
            </div>             
          </div>
         <div class="col-md-6">
           @if(!empty($general->slider_image))
           <img src="{{asset('site/img/general')}}/{{$general->slider_image}}" width="150px">
           @else
           <p>No Image</p>
          @endif
         </div>
    </div>
    <div class="row">
      <div class="col-md-6">
           <div class="md-input-wrapper">
                <input type="file" name="logo" style="background:#fff0f0;"  class="md-form-control">
                <label style="margin-top: -8px;">Logo Image - (jpg/png/gif) *</label>
                <span class="md-line"></span>             
            </div>             
          </div>
         <div class="col-md-6">
           @if(!empty($general->logo))
           <img src="{{asset('site/img/general')}}/{{$general->logo}}" width="150px">
           @else
           <p>No Image</p>
          @endif
         </div>
    </div>
    <div class="row">
          <div class="col-md-12">
      <div class="md-input-wrapper">
        <input type="submit" class="btn btn-success pull-right md-form-control f-right" value="Save" >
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

      // editor - my editor
      $('textarea.my-editor').ckeditor({
          filebrowserImageBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Images',
          filebrowserImageUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Images&_token={{csrf_token()}}',
          filebrowserBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Files',
          filebrowserUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Files&_token={{csrf_token()}}'
      });
   </script>
   <script src="{{ asset('/admin/assets/js/data-table.js') }}"></script>
   <script src="{{ asset('/admin/assets/js/custom_notification.js') }}"></script>
@endpush
@endsection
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
                     <a href="{{ route('visa-type-list-create') }}">
                        <span class="icofont icofont-double-right"> </span> 
                        {{ $page_name }}
                     </a>
                  </li>
               </ul>
            </div>
         </div>
      </div>
   </div>
  <div class="card-block">
              <h5>Add New Visa Type</h5>  <br/>


      {!! Form::open(array('route' => 'visa-type-list-store','method'=>'POST','enctype'=>'multipart/form-data')) !!}
              <div class="row">
                <div class="col-md-12">
                  {{--Select Country --}}
                  <div class="row">
                    <div class="col-md-6">
                      <div class="md-input-wrapper">
                        <input type="text" name="name" class="md-form-control" required="required">
                        <label>Title *</label>
                        <span class="md-line"></span>
                      </div>
                    </div>


                      <div class="col-md-12">
                          <div class="md-input-wrapper">
                              <textarea name="details"  style="margin-top: 1%" class="md-form-control my-editor" required="required"></textarea>
                              <label>Description</label>
                              <span class="md-line"></span>
                          </div>
                      </div>


                  </div>
                  <div class="row">
                      <div class="col-md-6">
                          <div class="md-input-wrapper">
                              <select name="country_id" id="country_id" class="md-form-control" required="">
                                  <option>Select A Country</option>
                                  @foreach($countries as $country)
                                      <option value="{{$country->id}}">{{$country->name}}</option>
                                  @endforeach
                              </select>
                              <label>Country *</label>
                              <span class="md-line"></span>
                          </div>
                      </div>
                    <div class="col-md-6">
                      <div class="md-input-wrapper">
                        <select name="parent_id" id="country_id" class="md-form-control" required="">
                            <option>--------Select A Parent---------</option>
                            <option value="0">No Parent</option>
                            @foreach($visa_type_lists as $visa_type_list)
                              <option value="{{$visa_type_list->id}}">{{$visa_type_list->name}}</option>
                            @endforeach
                        </select>
                        <label>Parent *</label>
                      </div>
                    </div>
                    <div class="col-md-6">
                      {{--Meta Kewword--}}
                      <div class="md-input-wrapper">
                        <input type="text" name="meta_keyword" class="md-form-control">
                        <label>Meta Keywords(Separate with Comma)</label>
                        <span class="md-line"></span>
                      </div>
                    </div>
                    <div class="col-md-6">
                      {{--Meta description--}}
                      <div class="md-input-wrapper">
                        <input type="text" name="meta_description" class="md-form-control">
                        <label>Meta Description</label>
                        <span class="md-line"></span>
                      </div>
                    </div>

                  </div>
                  
                  <div class="row">

                      <div class="col-md-6">
                          <div class="md-input-wrapper">
                              <input type="file" name="img"  class="md-form-control">
                              <label>Image <span>(Best size: 800x400)</span></label>
                          </div>
                      </div>


                      <div class="col-md-6">
                          <div class="md-input-wrapper">
                              <input type="file" name="icon"  class="md-form-control">
                              <label>Icon </label>
                          </div>
                      </div>

                      <div class="col-md-6">
                          <div class="md-input-wrapper">
                              <input type="text" name="alt_tag" class="md-form-control">
                              <label>Alt Tag </label>
                              <span class="md-line"></span>
                          </div>
                      </div>
                  
                    
                  </div>


                    <div class="col-md-4">
                        <div class="md-input-wrapper">
                            <select  name="menushow" class="md-form-control">



                                    <option value="1">Yes</option>
                                    <option value="0">No</option>



                            </select>
                            <label>Show In Website</label>
                            <span class="md-line"></span>
                        </div>
                    </div>



                    <div class="col-md-4">
                        <div class="md-input-wrapper">
                            <select  name="occupationshow" class="md-form-control">



                                <option value="1">Yes</option>
                                <option value="0">No</option>



                            </select>
                            <label>Show Occupation</label>
                            <span class="md-line"></span>
                        </div>
                    </div>



                    <div class="col-md-4">
                        <div class="md-input-wrapper">
                            <select  name="specialvisashow" class="md-form-control">



                                <option value="1">Yes</option>
                                <option value="0">No</option>



                            </select>
                            <label>Show Special Visa</label>
                            <span class="md-line"></span>
                        </div>
                    </div>



                    <div class="col-md-12">
                        <div class="md-input-wrapper">
                            <select multiple="multiple" name="visa_id[]" class="md-form-control" id="visa">

                                @foreach ($visa_type_lists as $row)

                                    <option value="{{ $row->id }}">{{ $row->name }}</option>

                                @endforeach

                            </select>
                            <label>Related Visa</label>
                            <span class="md-line"></span>
                        </div>
                    </div>




                </div>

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

   <script>
       $(document).ready(function () {
           $('#visa').select2();
       });
   </script>


   <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js"></script>
   <script src="{{ asset('/admin/assets/js/data-table.js') }}"></script>
   <script src="{{ asset('/admin/assets/js/custom_notification.js') }}"></script>
@endpush
@endsection
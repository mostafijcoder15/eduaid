@extends('admin.layout.master')
 
@section('content')





<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/dataTables.bootstrap4.min.css') }}">

<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/buttons.dataTables.min.css') }}">

<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/responsive.bootstrap4.min.css') }}"> 

<div class="tab-list">
   <!-- Row Starts -->
   <div class="row">
      <div class="col-lg-12 p-0">
         <div class="main-header" style="margin-top: 0px;">
            <h4>Revinr CRM</h4>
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
                     <a href="{{ url('crm/newsletter') }}">
                        <span class="icofont icofont-double-right"> </span> 
                        {{ $page_name }}
                     </a>
                  </li>
               </ul>
            </div>
         </div>
      </div>
   </div>
   <div class="row">
      <div class="col-sm-12">
         <div class="card">
            <div class="card-header">
               <h5 class="card-header-text">{{ $nletters->title }}</h5>
               <a href="#" class="btn btn-primary waves-effect waves-light pull-right cus" data-toggle="tooltip" data-placement="top" title="" data-original-title="Add News Details" onclick="newsDetails()">Add Newsletter Details
               </a>
            </div>
            
            <div class="card-block button-list notifications" style="display: none">
               <a href="#!" class="btn btn-success waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>


               <a href="#!" class="btn btn-warning waves-effect" data-type="warning">Warning</a>


               <a href="#!" class="btn btn-danger waves-effect d1" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>

            </div>
            <div class="card-block">
               @if ($message = Session::get('success'))
                  <div class="alert alert-success" style="margin-top: 2%" role="alert">
                     <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                     </button>
                     <p style="color:#fff">{{ $message }}</p>
                  </div>
               @endif
               
               <div class="card-block" id="showNewsDetails" style="display: none;">

                <form action="{{ route('news-letter-details-create')}}" enctype="multipart/form-data" method="post">
                 {{ csrf_field() }} 
                <div class="row">  
                     <!-- <div class="col-md-12">
                         <div class="md-input-wrapper">
                          <input type="file" name="image" style="background:#fff0f0;"  class="md-form-control">
                          <label style="margin-top: -8px;">Cover Image - (jpg/png/gif) 560 X 148 *</label>
                          <span class="md-line"></span>
                        <span class="md-line"></span>
                      </div>
                    </div>  -->
                    <div class="col-md-12">
                      <input type="hidden" name="nletter_id" value="{{ $nletters->id }}">
                      <div class="md-input-wrapper"> 
                        <textarea name="details" class="md-form-control textEditor"  required="required"></textarea> 
                         <label style="margin-top:-30px;">Details *</label>
                        <span class="md-line"></span>
                      </div>
                    </div>

                    <div class="col-md-12">
                      <div class="md-input-wrapper">
                        <input type="number" name="serial" class="md-form-control" required="required">
                        <label>Serial No *</label>
                        <span class="md-line"></span>
                      </div>
                    </div>

                <div class="col-md-12">
                    <div class="md-input-wrapper">
                      <input type="submit" class="btn btn-success f-right md-form-control" value="Save" >
                    </div>
                  </div>
                </div>
              </form>
          
              </div>

               <table id="advanced-table" class="table dt-responsive table-striped table-bordered nowrap" style="margin-top:2%">
                  <thead>
                     <tr>
                        <th class="text-center">SL.</th>
                        <th class="text-center">Serial</th> 
                        <th class="text-center">Details</th> 
                        <th class="text-center">Action</th>
                     </tr>
                  </thead>
                <tbody>
                     @foreach($nletterDetails as $i=>$row)
                        <tr class="{{ $row->id }}">
                           <td class="text-center">
                              {{ ++$i }}
                           </td>
                           <td>
                              {{ $row->serial }}
                           </td> 

                           <td>
                              
                              {!! str_limit(strip_tags($row->details),100) !!}
                           </td>
                           
                           <td class="text-center"> 

                              <a class="btn btn-info waves-effect waves-light edit_details_btn" href="#" data-toggle="modal" data-target="#exampleModal{{ $row->id }}">
                              Edit
                            </a>  
                                <a href="{!!route('news-letter-details-delete',$row->id )!!}" class="btn btn-sm btn-danger deleteBtn pull-right py-0"  data-token="{!! csrf_token() !!}" data-id="{!! $row->id !!}"><span class="icofont icofont-trash"> </span></a> 
                                
                           </td>
                        </tr>
                     @endforeach
                  </tbody>
               </table>
            </div>
         </div>
      </div>
   </div>
</div>

@if(count($nletterDetails)>0)
@foreach($nletterDetails as $key =>$row) 

<div class="modal fade" id="exampleModal{{ $row->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit Newsletter Details</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
       <form action="{{route('news-letter-view-update',$row->id)}}" method="POST" enctype="multipart/form-data" id="user_register_bng">
         {{ csrf_field() }}
      <div class="modal-body"> 
        <input type="hidden" name="id">
        <div class="row">
          <!-- <div class="col-md-10">
               <div class="md-input-wrapper">
                <input type="file" name="image" style="background:#fff0f0;"  class="md-form-control">
                <label style="margin-top:-3px;">Cover Image - (jpg/png/gif) 560 X 148 *</label>
                <span class="md-line"></span>
              <span class="md-line"></span>
            </div>
          </div> 

          <div class="col-md-2 pt-3 text-right">
              @if(file_exists( public_path().'/uploads/'.@$row->image ) && @$row->image != null)
                  <img class="card-img img-thumbnail" src="{{ asset('/uploads').'/'.$row->image }}" alt="Image" style="height:52px;max-width:80px;"> 
              @endif 
          </div> -->
          <div class="col-md-12"> 
            <div class="md-input-wrapper">
              <textarea name="details" class="md-form-control textEditor" required="required">{!! $row->details !!}</textarea>
              <label>Details *</label>
              <span class="md-line"></span>
            </div>
          </div>

          <div class="col-md-12">
            <div class="md-input-wrapper">
              <input type="number" name="serial" class="md-form-control" required="required" value="{{ $row->serial }}">
              <label>Serial No *</label>
              <span class="md-line"></span>
            </div>
          </div>
        </div>
    
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary"  data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Update</button>
      </div>

        </form>
      
    </div>
  </div>
</div>
 @endforeach
 @endif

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
      margin-left:81%;
   }
          
</style>
@endpush
@push('js')  
   
<script type="text/javascript">
  // CKEDITOR.replace( 'editor1' ); 
  // CKEDITOR.replaceClass = 'ckeditor'; 

   // $(document).ready(function() {
   //   $('.textEditor').summernote();
   // });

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
                    var yesUrl="{{ url('crm/course') }}/updateStatus/"+id+"/1/"+field_name;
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
                    var noUrl="{{ url('crm/course') }}/updateStatus/"+id+"/0/"+field_name;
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


         function newsDetails(){
            var name_div = document.getElementById('showNewsDetails'); 

             if (name_div.style.display === "none") {
                name_div.style.display = "block";
              } else {
                name_div.style.display = "none";
              }
         };

         $('.btn_edit').click(function(e){

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
                }
            });
            var edit_id = $(this).data('id');

            var details = $('#details_'+edit_id).val(); 
           
            
            var serial = $('#serial_'+edit_id).val();

            var url = "{{URL('news-letter-view/update')}}";

             $.ajax({ 
                  
                  url:url,  
                  method:"POST",  
                  data:{
                      details:details, 
                      serial:serial
                  },                              
                  success: function( data ) {
               // console.log(data);
              }
             });  
       });

      
   </script> 

   
   <script src="{{ asset('/admin/assets/js/data-table.js') }}"></script>
   <script src="{{ asset('/admin/assets/js/custom_notification.js') }}"></script>
@endpush
@endsection
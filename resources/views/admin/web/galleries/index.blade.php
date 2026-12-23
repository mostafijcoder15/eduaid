@extends('admin.layout.master')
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
    .opacity_off{
      opacity: 0.7;
    }

  </style>
  @endpush
@section('content')

<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/dataTables.bootstrap4.min.css') }}">

<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/buttons.dataTables.min.css') }}">

<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/responsive.bootstrap4.min.css') }}">

<div class="tab-list">
   <!-- Row Starts -->
   <div class="row">
      <div class="col-lg-12 p-0">
         <div class="main-header" style="margin-top: 0px;">
            <h4>Revinr WEB</h4>
            {{-- <ol class="breadcrumb breadcrumb-title breadcrumb-arrow">
               <li class="breadcrumb-item">
                  <a href="{{ url('/home') }}">
                     <i class="icofont icofont-home"></i>
                  </a>
               </li>
               <li class="breadcrumb-item">
                  <a href="{{ url('crm/permission') }}">{{ $page_name }}</a>
               </li>
            </ol>  --}}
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
                     <a href="{{ route('web-galleries') }}">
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
               <h5 class="card-header-text">{{ $page_name }}</h5>
               <a href="{{route('web-galleries-create')}}" class="btn btn-primary waves-effect waves-light pull-right cus" data-toggle="tooltip" data-placement="top" title="" data-original-title="Add New">Add New
               </a>
            </div>
            
            <div class="card-block button-list notifications" style="display: none">
               <a href="#!" class="btn btn-success waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>


               <a href="#!" class="btn btn-warning waves-effect" data-type="warning">Warning</a>


               <a href="#!" class="btn btn-danger waves-effect d1" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>

            </div>
            @if ($message = Session::get('success'))
                <div class="alert alert-success" style="margin-top: 2%" role="alert">
                   <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                   </button>
                   <p style="color:#fff">{{ $message }}</p>
                </div>
            @endif
            <div class="card-block">
              <div class="row">
                @if(count($galleries)>0)
                  <form action="{{route('web-galleries-serial')}}" method="post">
                    {{ csrf_field() }}
                  <div class="tabbable">
                    <ul class="nav nav-pills nav-pills-toolbar nav-pills-bordered" id="pills-toolbar-target-right">
                     
                      @foreach($galleries as $row)
                      <li class="nav-item" style="margin-top: 10px;margin-left: 10px;">
                        <div  class="btn btn-light @if($row->status ==0) {{ 'opacity_off' }} @endif">
                          <div class="card-item">
                            <iframe width="100%" height="200" src="https://www.youtube.com/embed/{{$row->file}}" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>

                            <div class="text-left"> {{ $row->title }} 
                              <input type="hidden" name="menu[]" value="{{ $row->id }}"> 
                            </div>
                            {{-- Status --}}
                            <div class="text-right">
                              <a href="{{ route('web-galleries-status',[$row->id]) }}" style="margin-right: 5px;">
                                  <i class="@if($row->status ==1) {{ 'ti-eye' }} 
                                @else {{ 'ti-eye' }} @endif ml-3" data-id="{{ $row->id }}"></i>
                              </a>
                               <a href="{{ route('web-galleries-edit',[$row->id]) }}">
                                  <i class="ti-pencil-alt"></i>
                              </a>
                            </div>
                          </div>
                          
                          
                        </div>
                      </li>
                      @endforeach
                      
                    </ul>
                  </div>
                  <br/>
                  <div class="text-right">
                    <a href="" class="btn bg-danger  btn-md" style="margin-right: 10px;"><i class="icon-reload-alt mr-1"></i>Refresh</a>
                    <button type="submit" class="btn bg-success btn-md"><i class="icon-paperplane mr-1"></i>Submit</button>
                  </div>
                  </form>
                @endif
              </div>
            </div>
         </div>
      </div>
   </div>
</div>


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
   </script>
   <script src="{{ asset('/admin/assets/js/data-table.js') }}"></script>
   <script src="{{ asset('/admin/assets/js/custom_notification.js') }}"></script>
   <script src="{{ asset('/admin/assets/js/dragula.min.js') }}"></script>
   <script src="{{ asset('/admin/assets/js/extension_dnd.js') }}"></script>
@endpush
@endsection
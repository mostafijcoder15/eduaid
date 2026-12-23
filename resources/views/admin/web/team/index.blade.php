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
                     <a href=" ">
                        <span class="icofont icofont-double-right"> </span> 
                        Manage Team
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
               <a href="{{route('web-team-create')}}" class="btn btn-primary waves-effect waves-light pull-right cus" data-toggle="tooltip" data-placement="top" title="" data-original-title="Add New Team Member">Add New Team Member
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
               <table id="advanced-table" class="table dt-responsive table-striped table-bordered nowrap" style="margin-top:2%">
                  <thead>
                     <tr>
                        <th class="text-center">Image</th>
                        <th class="text-center">Name</th>
                        <th class="text-center">Details</th>
                        <th class="text-center">Designation</th>
                        <th class="text-center">Academic Qualification</th>
                        <th class="text-center">Work Experience</th>
                        <th class="text-center">Social Links</th>
                        <th class="text-center">Action</th>
                     </tr>
                  </thead>
                  <tbody>
                    @foreach($teams as $team)
                      <tr role="row" class="odd">
                        <td class="text-center sorting_1" tabindex="0">
                           @if(!empty($team->image))
                            <img src="{{asset('site/img/team')}}/{{$team->image}}" alt="{{$team->quoter_name}}" style="width: 100px;   border-radius: 50%;height: 100px;">
                           @else
                           <p>N/A</p>
                           @endif
                        </td>
                        <td class="text-center">
                          {{$team->name}}
                        </td>
                        <td class="text-center">
                           {{ str_limit(strip_tags($team->excerpt), 60) }}
                            @if (strlen(strip_tags($team->excerpt)) > 60)
                            @endif
                        </td>
                        <td class="text-center">
                          {{$team->designation}}
                        </td>
                        
                        <td class="text-center">
                          {!!$team->academic_qualification!!}
                        </td>
                        <td class="text-center">
                          {{$team->work_experience}}
                        </td>
                       <td class="text-center">
                            {!!$team->facebook!!}<br/>
                            {!!$team->twitter!!}<br/>
                            {!!$team->linkedin!!}
                             
                          </td>
                          <td class="text-center">
                        <a class="btn btn-primary waves-effect waves-light" href="{{url('web/team/edit')}}/{{$team->id}}">Edit</a>

                           {!! Form::model($team, ['method' => 'POST', 'route' => ['web-team-delete', $team->id], 'class' =>'form-group ', 'title' => 'Delete']) !!}
                          <input type="submit" value="Delete" class="btn btn-danger waves-effect waves-light">
                          {!! Form::hidden('id', $team->id) !!}

                          {!! Form::close() !!}
                         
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
   </script>
   <script src="{{ asset('/admin/assets/js/data-table.js') }}"></script>
   <script src="{{ asset('/admin/assets/js/custom_notification.js') }}"></script>
@endpush
@endsection
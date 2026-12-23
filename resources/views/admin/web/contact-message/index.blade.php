@extends('admin.layout.master')
@push('styles')
<style type="text/css">
  .tabs {
  margin: 0 auto;
}
#tab-button {
  display: table;
  table-layout: fixed;
  width: 100%;
  margin: 0;
  padding: 0;
  list-style: none;
}
#tab-button li {
  display: table-cell;
  width: 20%;
}
#tab-button li a {
  display: block;
  padding: .5em;
  background: #eee;
  border: 1px solid #ddd;
  text-align: center;
  color: #000;
  text-decoration: none;
}
#tab-button li:not(:first-child) a {
  border-left: none;
}
#tab-button li a:hover,
#tab-button .is-active a {
  border-bottom-color: transparent;
  background: #fff;
}
.tab-contents {
  padding: .5em 2em 1em;
  border: 1px solid #ddd;
}



.tab-button-outer {
  display: none;
}
.tab-contents {
  margin-top: 20px;
}
@media screen and (min-width: 768px) {
  .tab-button-outer {
    position: relative;
    z-index: 2;
    display: block;
  }
  .tab-select-outer {
    display: none;
  }
  .tab-contents {
    position: relative;
    top: -1px;
    margin-top: 0;
  }
}
</style>
@endpush
@section('content')

<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/dataTables.bootstrap4.min.css') }}">

<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/buttons.dataTables.min.css') }}">

<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/responsive.bootstrap4.min.css') }}">

<div class="tab-list">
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
                     <a href="{{ route('web-contact-message') }}">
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
               
              <div class="tabs">
                  <div class="tab-button-outer">
                    <ul id="tab-button">
                      <li><a href="#tab01">Pending</a></li>
                      <li><a href="#tab02">Done</a></li>
                    </ul>
                  </div>

                  <div id="tab01" class="tab-contents">
                    @if(!empty($messages))
                    <table id="advanced-table1" class="table dt-responsive table-striped table-bordered nowrap" style="margin-top:2%">
                  <thead>
                     <tr>
                        <th class="text-center">SL</th>
                        <th class="text-center">Name</th>
                        <th class="text-center">Email</th>
                        <th class="text-center">Phone</th>

                        <th class="text-center">Time</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Action</th>
                     </tr>
                  </thead>
                  <tbody>
                    @foreach($messages as $key => $message)
                      <tr role="row" class="odd">
                          <td class="text-center sorting_1" tabindex="0">
                              {{++$key}}
                          </td>

                          <td class="text-center sorting_1" tabindex="0">
                            {{$message->name}}
                          </td>

                          <td class="text-center">
                            {{$message->email}}
                          </td>
                          <td class="text-center">
                            {{$message->phone}}
                          </td>
                           <td class="text-center">
                            {{date($message->created_at->format('d-m-y h:i'))}}

                          </td>
                          <td>
                            <a href="{{ route('status-done', ['id'=>$message->id]) }}" class="btn btn-sm btn-outline-success">Done</a>
                          </td>
                          <td class="text-center">
                           <a class="btn btn-primary waves-effect waves-light" href="{{route('web-contact-message-edit',[$message->id])}}">View</a>

                              {!! Form::model($messages, ['method' => 'delete', 'route' => ['web-contact-message-delete', $message->id], 'class' =>'form-group ', 'title' => 'Delete']) !!}
                               <input type="submit" value="Delete" class="btn btn-danger waves-effect waves-light">
                               {!! Form::hidden('id', $message->id) !!}

                               {!! Form::close() !!}
                             
                          </td>
                      </tr>
                    @endforeach
                  </tbody>
               </table>
               @else
               <p class="text-warning"> <i class="fa fa-warning"></i> No Contact Message Found !</p>
               @endif
                  </div>
                  <div id="tab02" class="tab-contents">
                    @if(!empty($done_messages))
                    <table id="advanced-table2" class="table dt-responsive table-striped table-bordered nowrap" style="margin-top:2%">
                  <thead>
                     <tr>
                        <th class="text-center">SL</th>
                        <th class="text-center">Name</th>
                        <th class="text-center">Email</th>
                        <th class="text-center">Phone</th>

                        <th class="text-center">Time</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Action</th>
                     </tr>
                  </thead>
                  <tbody>
                    @foreach($done_messages as $key => $message)
                      <tr role="row" class="odd">
                          <td class="text-center sorting_1" tabindex="0">
                              {{++$key}}
                          </td>

                          <td class="text-center sorting_1" tabindex="0">
                            {{$message->name}}
                          </td>

                          <td class="text-center">
                            {{$message->email}}
                          </td>
                          <td class="text-center">
                            {{$message->phone}}
                          </td>
                           <td class="text-center">
                            {{date($message->created_at->format('d-m-y h:i'))}}

                          </td>
                          <td>
                            <a href="{{ route('status-pending', ['id'=>$message->id]) }}" class="btn btn-sm btn-outline-warning">Pending</a>
                          </td>
                          <td class="text-center">
                           <a class="btn btn-primary waves-effect waves-light" href="{{route('web-contact-message-edit',[$message->id])}}">View</a>

                              {!! Form::model($messages, ['method' => 'delete', 'route' => ['web-contact-message-delete', $message->id], 'class' =>'form-group ', 'title' => 'Delete']) !!}
                               <input type="submit" value="Delete" class="btn btn-danger waves-effect waves-light">
                               {!! Form::hidden('id', $message->id) !!}

                               {!! Form::close() !!}
                             
                          </td>
                      </tr>
                    @endforeach
                  </tbody>
               </table>
               @else
               <p class="text-warning"> <i class="fa fa-warning"></i> No Contact Message Found !</p>
               @endif
                  </div>
              </div>
               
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
          advance = $('#advanced-table1').DataTable( {
            dom: 'Bfrtip',
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
          } );
          
          $("div.dt-buttons").css("float", "");
          $('.dt-buttons').addClass("pull-right");
      });
      $(document).ready(function(){
          set_switchery();
          advance = $('#advanced-table2').DataTable( {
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
   {{-- For tab --}}
   <script type="text/javascript">
     $(function() {
  var $tabButtonItem = $('#tab-button li'),
      $tabSelect = $('#tab-select'),
      $tabContents = $('.tab-contents'),
      activeClass = 'is-active';

  $tabButtonItem.first().addClass(activeClass);
  $tabContents.not(':first').hide();

  $tabButtonItem.find('a').on('click', function(e) {
    var target = $(this).attr('href');

    $tabButtonItem.removeClass(activeClass);
    $(this).parent().addClass(activeClass);
    $tabSelect.val(target);
    $tabContents.hide();
    $(target).show();
    e.preventDefault();
  });

  $tabSelect.on('change', function() {
    var target = $(this).val(),
        targetSelectNum = $(this).prop('selectedIndex');

    $tabButtonItem.removeClass(activeClass);
    $tabButtonItem.eq(targetSelectNum).addClass(activeClass);
    $tabContents.hide();
    $(target).show();
  });
});
   </script>
@endpush
@endsection
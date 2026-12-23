@extends('admin.layout.master')
 
@section('content')

<div class="tab-list">
   <!-- Row Starts -->
   	<div class="row">
      	<div class="col-lg-12 p-0">
         	<div class="main-header" style="margin-top: 0px;">
            	<h4>Revinr CRM</h4>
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
                     		<a href="{{ url('crm/service_order') }}">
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
         		<div class="card-block button-list notifications" style="display: none">
	               <a href="#!" class="btn btn-success waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>
	               <a href="#!" class="btn btn-danger waves-effect d1" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>

	            </div>
        		<div class="card-block">
	                <div class="col-md-12">
	                    <div id="sortable">
	                        @foreach ($service_statuses as $value)
	               
	                            <li id='{{ $value->id }}' class="test ui-state-default">
	                                <span class="ui-icon ui-icon-arrowthick-2-n-s"></span>
	                                {{ $value->name }}
	                            </li>
	                        @endforeach
	                    </div>
	                </div>
	            </div>
	            <div class="card-footer">
                    <span class="btn btn-primary" style="margin-left: 83%" id="save">Save Current Order</span>
	            </div>
            </div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<style>
  #sortable { list-style-type: none; margin: 0; padding: 0; width: 60%; height: auto }
  #sortable .test { margin: 0 3px 3px 3px; padding: 0.4em; padding-left: 1.5em; font-size: 1.4em; height: auto; }
  #sortable .test span { margin-left: -1.3em; }
  .ui-state-default, .ui-widget-content .ui-state-default, .ui-widget-header .ui-state-default, .ui-button, html .ui-button.ui-state-disabled:hover, html .ui-button.ui-state-disabled:active{
  	    background: #5fc0f9 !important;
  	    color: #fff;
  }
</style>
<script>
  $( function() {
    $( "#sortable" ).sortable();
    $( "#sortable" ).disableSelection();
  } );
	$('#save').on('click',function(){
		var itemIndex = $("#sortable").sortable("toArray");
		$.ajax({
		    url:"{{url('crm/order_update')}}",
		    type:"POST",
		    dataType:'json',
		    data:{"_token": "{{ csrf_token() }}","itemIndex":itemIndex},
		    success: function(data) {
		        if(data.success){
                    title = "Success ! ";
                    msg   = data.success;
                    $('.btn-success').click();
                } else if(data.error) {
                    title = "Error !";
                    msg   = data.error;
                    $('.d1').click();
                }
		    },
            error: function(e) {
                var obj = $.parseJSON(e.responseText);
                var err_msg='';
                $.each(obj,function (i,error){
                    err_msg+= error +"<br>";
                });
                title = "Error ! <br> ";
                msg   = err_msg;
                $('.d1').click();
            }
		});
	});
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
@endsection
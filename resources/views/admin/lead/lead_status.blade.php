<div class="card">
    
    <div class="card-block button-list notifications" style="display: none">
       <a href="#!" class="btn btn1 btn-success s11 waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>1

       <a href="#!" class="btn btn1 btn-danger waves-effect d11" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>


    </div>
</div>
<ul id="breadcrumb-triangle">
    
	  @foreach($lead_statuses as $lead_status)
  	  <li>
       	<a href="#" data-status_id="{{ $lead_status->id }}" class="lead_status_change" data-lead_id="{{ $lead->id }}">
         {{--  @if($lead_status->serial <= $status_serial) --}}
         @if($lead_status->id == $lead->status_id) 
          	<span class="icofont icofont-check" style="font-size: 18px;font-weight: bolder">  </span>
          @endif 
          	{{ $lead_status->name }} 
       	</a>
    	</li>
  	@endforeach
</ul>
<script type="text/javascript">
  $('.lead_status_change2').on('click',function(){
    var lead_id = $(this).data('lead_id');
    var status_id = $(this).data('status_id');
    var r = confirm("Do You Really Want To Cahnage The Status?");
    if (r == true) {
        var url = "{{ url('crm/change_lead_status') }}/"+lead_id+'/'+status_id;
          $.get(url, function(data, status){
            console.log(data);
            if(data.success){
                    load_statuses();
                    title = "Success ! ";
                    msg   = data.success;
                    $('.s11').click();
                    
                } else if(data.error) {
                    load_statuses();
                    title = "Error !";
                    msg   = data.error;
                    $('.d11').click();
                }
        });
    } else {
        
    }
  });
  $('.notifications > .s11').on('click',function(e){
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
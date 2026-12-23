<style>
    #breadcrumb-triangle li a:active {
    background-color: #16a085;
   }
</style>


<div class="card">
    
    <div class="card-block button-list notifications" style="display: none">
       <a href="#!" class="btn btn1 btn-success s11 waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>1

       <a href="#!" class="btn btn1 btn-danger waves-effect d11" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>


    </div>
</div>

@if($available_service !='')
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header" style="padding:13px">
            <h5 class="card-header-text" style="color: #1b8bf9;">
              {{-- Current Sub Class: --}}
              Service Register:
            </h5>
            <h5 class="card-header-text" style="color: #000;margin-left: 2%">
             {{ $available_service->service->name }}
            </h5>
          </div> 
        </div>
      </div>
    </div>
@endif

@if($available_service->service_id==3)

  @foreach($skill_children as $row)
     <div class="@if(count($skill_children)==1) col-md-12 @elseif(count($skill_children)==2) col-md-6 @else col-md-4 @endif">
          <div class="card">
              <div class="card-header">
                  <h5 class="card-header-text">{{ $row->country->country_code }} -- {{ $row->name }}</h5>
              </div>
              <div class="card-block">
                  {!! $row->description !!}
              </div>
              <div class="card-footer">
                  <span class="btn btn-primary md-form-control waves-effect pull-right add_stage" data-service_id="{{ $row->id }}" data-parent_id="{{ $row->parent_id }}" style="color:#fff;">Assign Sub Class</span>
              </div>
          </div>
      </div> 
  @endforeach 

@else
<ul id="breadcrumb-triangle">
  @if(count($all_stages)>0 && $all_stages !='') 
    @foreach($all_stages as $row)
      <li>
        <a href="#" data-status_id="{{ $row->id }}" class="service_status_change" data-lead_id="{{ $lead->id }}" data-service_id="{{ $row->service_id }}"> 
          @if($row->id == $available_service->service_status_id)
            <span class="icofont icofont-check" style="font-size: 18px;font-weight: bolder">  </span> 
          @endif 
            {{ $row->name }} 
        </a>
      </li>
    @endforeach
  @endif
</ul>

@endif

 <div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-block button-list notifications" style="display: none">
                <a href="#!" class="btn btn-success s13 waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>
                <a href="#!" class="btn btn-danger waves-effect d13" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>
            </div>
        </div>
    </div>
</div>


<script type="text/javascript">
    $('.add_more').on('click',function(e){
        e.preventDefault();
        $('#mr').show();
    });
    $('.hide_btn').on('click',function(e){
        e.preventDefault();
        $('#mr').hide();
    });
    $('.add_stage').on('click',function(e){

        var lead_id     = "{{ $lead->id }}";  
        var lead_slug     = "{{ $lead->slug }}";   
        var service     = $(this).data('service_id'); 
        var parent_id   = $(this).data('parent_id');
        var CSRF_TOKEN  = "{{csrf_token()}}";
        var old_service_id  = "{{ $service->id }}"
        var r = confirm("Do You Really Want To Cahnage The Status?");
        var urll ="{{ url('crm/lead_details_by_service') }}/"+lead_slug +'/'+service; 
        if (r == true) {
          $.ajax({
              url:"{{url('crm/assign_stage')}}/"+lead_id,
              type:"POST",
              dataType:'json',
              data:{"_token": "{{ csrf_token() }}","service":service,"parent_id":parent_id,"old_service_id":old_service_id},
              success: function(data) {
                  if(data.success){
                      title = "Success ! ";
                      msg   = data.success;
                      //load_statuses();
                      load_lead_services();
                      $('#note').val('');
                      $('.s13').click();//crm/lead_details_by_service
                      
                      location.reload();
                      window.location.href =urll;
                      
                  } else if(data.error) {
                      title = "Error !";
                      msg   = data.error;
                      $('.d13').click();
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
                  $('.d13').click();
              }
          });
        }
    });
    $('.notifications > .s13').on('click',function(e){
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
<script type="text/javascript">
  $('.service_status_change').on('click',function(e){
    e.preventDefault();
    var lead_id = $(this).data('lead_id');
    var status_id = $(this).data('status_id');
    var service_id = $(this).data('service_id');
    var r = confirm("Do You Really Want To Cahnage The Status?");
    if (r == true) {
        var url = "{{ url('crm/service_status_change') }}/"+lead_id+'/'+service_id+'/'+status_id;
          $.get(url, function(data, status){
            if(data.success){
                    //load_statuses();
                    load_lead_services();
                    title = "Success ! ";
                    msg   = data.success;
                    $('.s11').click();
                    
                } else if(data.error) {
                    //load_statuses();
                    load_lead_services();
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
 
 
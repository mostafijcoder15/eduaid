<style type="text/css">
    
</style>


<li class="bell-notification" style="@if($notification->read_at == null) background: aliceblue; @else background: #fff; @endif">
        <a href="@if(Auth::user()->can('all')){{ url('crm/lead_unassigned') }}@else{{ url('crm/lead') }}@endif" class="media" onclick="markTokenAsRead('{{$notification->id}}');">
            <span class="media-left media-icon">
              <img class="img-circle" src="{{ asset('/others/user.png') }}" alt="User Image">
            </span>
            
            <div class="media-body"><span class="block">  
               
                @if($notification['data']['action_type'] =='Assigned')    
                    A new lead assigned to <b>{{ $notification['data']['addedBy']['name'] }}</b>
                @endif

                @if($notification['data']['action_type'] =='Registered')    
                    <b>{{ $notification['data']['lead_data']['first_name'] }}</b> Registered 
                @endif
                 

                @if($notification['data']['action_type'] =='AdminUserCriticalInfo')    
                    <b>{{ $notification['data']['addedBy']['name'] }}</b> has added the deadline as {{ date('d-m-Y',strtotime($notification['data']['lead_data']['critical_date']['date'])) }} for {{ $notification['data']['lead_data']['critical_info'] }}. 
                @endif 
            </span>
                <span class="text-muted block-time">{{$notification->created_at->diffForHumans()}}</span>
            </div>  
        </a>
        </li>

{{-- <div class="notif_item_card" style="@if($notification->read_at == null) background: aliceblue; @else background: #fff; @endif">
    <div class="dropdown-menu-notif-item" onclick="">
        <div style="display: flex;width: 100%;">
            <div style="width: 15%;align-self: center;">
                <div class="photo">
                    <i class="fa fa-ticket" style="background: #dbe4ea; padding: 7px; border-radius: 50%; color: #ff7f00; font-size: 13px;"></i>
                </div>
            </div>
            <div style="width: 85%;">
                @if($notification->read_at == null)
                <div class="dot"></div>
                @endif  

                <a href="" onclick="" class="file_no">  
                    @if($notification['data']['action_type'] =='Assigned')    
                        <b>{{ $notification['data']['addedBy']['name'] }}</b> assigned you a token #<b> 
                        </b>
                    @endif  
                </a>
               <br> 
            
                <div class="color-blue-grey-lighter">{{$notification->created_at->diffForHumans()}}</div>
            </div>
        </div>
    </div>
</div> --}}

<script type="text/javascript"> 

function markTokenAsRead(id) {
    
         $.post('{{url('')}}/crm/notification/mark-as-read', {'_token': '{{ csrf_token() }}','id': id}, function (data) {
            data.success ? (window.location.href = targetHref) : false;
        }, 'json');

        return false;
    }
     
</script>
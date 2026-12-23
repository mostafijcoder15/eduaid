<!-- Sidebar chat start -->
<div id="sidebar" class="p-fixed header-users showChat">
    <div class="had-container">
        <div class="card card_main header-users-main">
        <div class="card-content user-box">

            <div class="md-group-add-on p-5">
                
            </div>
          <div class="media friendlist-main">

             <h6>Today's Pending Tasks</h6>

          </div>
          <div class="main-friend-list">
            @foreach($task_notifi as $task)
              <a href="{{ url('/crm/task_details') }}/{{ $task->id }}" style="text-decoration: none">
                <div class="media friendlist-box" data-id="1" data-status="online" data-username="{{ Auth::user()->name }}" data-toggle="tooltip" data-placement="left" title="{{ $task->name }}">
                  <div class="media-body" style="padding: 10px">
                     <div class="friend-header" style="color:#f57c00">{{ $task->name }}</div>
                     <span style="color:#ff5252">@if($task->due_date !=null){{ date('g:ia',strtotime($task->due_date)) }}@else {{ date('g:ia',strtotime($task->call_date)) }} @endif</span>
                  </div>
                </div>
              </a>
            @endforeach
          </div>
       </div>
    </div>
 </div>
</div>
<style>
  .slimScrollDiv{
    height: auto !important
  }
</style>
<!-- Sidebar chat end-->
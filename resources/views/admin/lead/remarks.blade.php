<div class="new-task">
    @foreach($lead_remarks as $lead_remark)
	<div class="to-do-list">
		<div class="rkmd-checkbox checkbox-rotate">
			<label>{{ $lead_remark->remarks }}</label> <span style="font-size:12px; font-weight:400;">Added By  {{ $lead_remark->rmk_user->name }}</span>  <br> 
			     <span class="label label-danger">
                {{ date('F j,Y g:i A',strtotime($lead_remark->created_at)) }}
                </span>  
		</div>
	</div>
    @endforeach
</div>
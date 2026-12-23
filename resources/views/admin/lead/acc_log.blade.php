<div class="card-block">
	<div class="new-task">
        @foreach($acc_logs as $log)
		<div class="to-do-list">
			<div class="rkmd-checkbox checkbox-rotate">
				<label>{{ $log->description }}</label> <br>
                <span class="label label-danger">
                    {{ date('F j,Y g:i A',strtotime($log->created_at)) }}
                </span>
			</div>
		</div>
        @endforeach
	</div>
</div>
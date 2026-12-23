<div class="new-task">
    @foreach($notes as $note)
	<div class="to-do-list">
		<div class="rkmd-checkbox checkbox-rotate">
			<label>{{ $note->note }}</label> <br>
            <span class="label label-danger">
                {{ date('F j,Y',strtotime($note->created_at)) }}
            </span>
		</div>
	</div>
    @endforeach
</div>
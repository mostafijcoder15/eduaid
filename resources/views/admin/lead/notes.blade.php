<div class="new-task">
    @foreach($notes as $note)
	<div class="to-do-list">
		<div class="rkmd-checkbox checkbox-rotate">
			<label style="font-weight: 400;">{{ $note->note }}</label> <span style="font-size:12px; font-weight:400;">Added By  {{ $note->note_user->name }}</span>  <br>
            <span class="label label-danger">
                {{ date('F j,Y g:i A',strtotime($note->created_at)) }}
            </span>
		</div>
	</div>
    @endforeach
</div>
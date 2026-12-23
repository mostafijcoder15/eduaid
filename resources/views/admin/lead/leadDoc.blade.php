@foreach($lead_documents as $lead_doc)
	<div class="to-do-list">
		<div class="rkmd-checkbox checkbox-rotate">
	        <label class="input-checkbox checkbox-primary check-task ">
	            <input type="checkbox" id="checkbox2" @if($lead_doc->document) checked @endif disabled="disabled">
	            <span class="checkbox"></span>
	        </label>
			<label> <a href="{{ url('/documentslead/'.$lead_doc->document) }}" download="{{ $lead_doc->document }}">{{ $lead_doc->document }}</a></label>
		</div>
	</div>
@endforeach 
@foreach($lead_documents as $lead_doc)
	<div class="to-do-list">
	    <label class="check-task" style="float: right;">
            <div class="pretty p-default">
		        <input type="checkbox" class="is_verified" id="is_verified_{{ $lead_doc->id }}" value="" name="is_verified" data-id ="{{ $lead_doc->id }}" @if($lead_doc->is_verified ==1) checked @endif/>
		        <div class="state p-info">
		            <label></label>
		        </div>
		    </div>
        </label>
		<div class="rkmd-checkbox checkbox-rotate">
	        <label class="input-checkbox checkbox-primary check-task ">
	            <input type="checkbox" id="checkbox2" @if($lead_doc->is_verified ==1) checked @endif disabled="disabled">
	            @if($lead_doc->is_verified ==1) <span class="checkbox"></span>  @endif
	        </label>
			<label> <a href="{{ url('/documents/'.$lead_doc->name) }}" download="{{ $lead_doc->name }}" class="other_doc">{{ $lead_doc->name }}</a></label> 

			<div class="col-md-12 d-flex">
				<div class="col-md-8">
					<input type="text" name="documents_remarks" class="form-control documents_remarks" value="{{ $lead_doc->documents_remarks }}" id="doc_{{ $lead_doc->id}}">
				</div>

				<div class="col-md-4 ml-2">
					<button type="submit" data-id ="{{ $lead_doc->id }}" class="btn btn-sm btn-success doc_save">Save</button>
				</div> 
			</div> 
		</div>
	</div>
@endforeach 
<style type="text/css">
	.other_doc{
		color: #bd931d;
	}
</style>

<script type="text/javascript">
	$(function(){
	    
	$('[data-toggle="tooltip"]').tooltip();
	$('.doc_save').on('click',function(e){
	        e.preventDefault();
	        var id =$(this).data('id'); 
	        var documents_remarks    = $('#doc_'+id).val();
	         
	        var CSRF_TOKEN = "{{csrf_token()}}";
	        $.ajax({
	            url:"{{url('crm/documents_remarks_update')}}/"+id,
	            type:"POST",
	            dataType:'json',
	            data:{"_token": "{{ csrf_token() }}","documents_remarks":documents_remarks},
	            success: function(data) {
	                if(data.success){
	                    title = "Success ! ";
	                    msg   = data.success; 
	                    $('.sk').click();
	                    //lead_info();
	                } else if(data.error) {
	                    title = "Error !";
	                    msg   = data.error;
	                    $('.dk').click();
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
	                $('.dk').click();
	            }
	        });
	    });

		$('.is_verified').on('change',function(){ 

			var id =$(this).data('id');
	       
	        var checked =$('#is_verified_'+id).is(':checked');
	        
	        if(checked == true){
	         	var verified = 1;
	        }else{
	        	var verified = 0;
	        } 

	        var CSRF_TOKEN = "{{csrf_token()}}";

	        $.ajax({
	            url:"{{url('crm/document-verified')}}/"+id,
	            type:"POST",
	            dataType:'json',
	            data:{"_token": "{{ csrf_token() }}","verified":verified},
	            success: function(data) {
	                if(data.success){
	                    title = "Success ! ";
	                    msg   = data.success;  
	                    $('.sk').click(); 
	                    load_user_other_docs();

	                } else if(data.error) {
	                    title = "Error !";
	                    msg   = data.error;  
	                    $('.dk').click();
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
	                $('.dk').click();
	            }
	        });
	        

        });
	});
</script>
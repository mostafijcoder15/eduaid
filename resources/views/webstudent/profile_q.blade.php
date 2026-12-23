<style type="text/css">
	.btn{
		cursor: pointer;
	}
</style>

<div class="panel-body">
	@if (\Session::has('success'))
        <div class="alert alert-success">

            <h3>{!! \Session::get('success') !!}</h3>

        </div>
    @endif
    <form class="form-horizontal" role="form" method="POST" action="{{ url('/web-profile/profile-user/update') }}">
        {{ csrf_field() }}

        <div class="form-group">
            <label for="name" class="col-md-4 control-label">Name</label>
            <div class="col-md-12">
                <div class="cf-box">
                <input id="name" type="text" class="custom_input" name="name" value="{{$student->name}}">
                </div>
            </div>
        </div>

        <div class="form-group">
            <label for="email" class="col-md-4 control-label">E-Mail Address</label>
            <div class="col-md-12">
                <div class="cf-box">
                <input id="email" type="email" class="custom_input" name="email" readonly="" value="{{ $student->email }}">
                </div>
            </div>
        </div>

        <div id="password_div" style="display: none;">
        	
        </div>

        <div class="form-group">
            <div class="col-md-6 col-md-offset-4">
                <button type="submit" class="btn btn-danger">
                    Update
                </button>
                <span class="btn btn-info change">
                	Change Password
                </span>
            </div>
        </div>
    </form>
</div>

<script type="text/javascript">
	$('.change').on('click', function(){
		$('.change').hide('slow');
		$('#password_div').append(''
			+'<div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">'
			+'<label for="password" class="col-md-4 control-label">Password</label>'
			+'<div class="col-md-12">'
			+'<div class="cf-box">'
			+'<input id="password" type="password" class="custom_input" name="password" placeholder="Min 6 charecter">'
			+'</div>'
			+'</div>'
			+'</div>'
			+'<div class="form-group{{ $errors->has('password_confirmation') ? ' has-error' : '' }}">'
			+'<label for="password-confirm" class="col-md-4 control-label">Confirm Password</label>'
			+'<div class="col-md-12">'
			+'<div class="cf-box">'
			+'<input id="password-confirm" type="password" class="custom_input" name="password_confirmation"  placeholder="Min 6 charecter">'
			+'</div>'
			+'</div>'
			+'</div>'
		);
		$('#password_div').show('slow');
	});
</script>


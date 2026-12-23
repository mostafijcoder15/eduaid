<style type="text/css">
	.text-red{
		color: #eb2227;
	}
</style>
<h4>
	<span class="text-red">Welcome</span> 
	{{{ isset(Auth::guard('webstudent')->user()->name) ? Auth::guard('webstudent')->user()->name : Auth::guard('webstudent')->user()->email }}}!
</h4>


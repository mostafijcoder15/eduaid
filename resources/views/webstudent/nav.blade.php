
<style type="text/css">
	.nav-link i{
		width: 25px;
	}
</style>

<a class="nav-link {{ $page == 'intro' ? 'active' : '' }}" href="{{ url('/web-profile/home')}}"><i class="fa fa-home"></i> Home</a>
@if(Auth::guard('webstudent')->user()->ask_agent == 0)
<a class="nav-link {{ $page == 'documents' ? 'active' : '' }}" href="{{ url('/web-profile/documents') }}" role="tab" ><i class="fa fa-upload"></i> Documents</a>

<a class="nav-link {{ $page == 'messages' || $page == 'message' ? 'active' : '' }}" href="{{ url('/web-profile/inbox') }}" role="tab" ><i class="fa fa-envelope"></i>  Inbox </a>

<a class="nav-link {{ $page == 'price_migration' ? 'active' : '' || $page == 'price_visa' ? 'active' : '' }}" href="{{ url('/web-profile/package') }}" role="tab" ><i class="fa fa-gift"></i> Upgrade Package </a>

<a class="nav-link {{ $page == 'profile' ? 'active' : '' }}" href="{{ url('/web-profile/profile') }}" role="tab" ><i class="fa fa-user"></i>  Profile </a>
@else
<a class="nav-link {{ $page == 'answers' || $page == 'answers' ? 'active' : '' }}" href="{{ url('/web-profile/answers') }}" role="tab" ><i class="fa fa-envelope"></i>  Questions/Answers </a>

<a class="nav-link {{ $page == 'askagent' || $page == 'askagent' ? 'active' : '' }}" href="{{ url('/web-profile/askagent') }}" role="tab" ><i class="fa fa-question-circle"></i>  Ask an Agent </a>

<a class="nav-link {{ $page == 'profile_q' ? 'active' : '' }}" href="{{ url('/web-profile/profile-user') }}" role="tab" ><i class="fa fa-user"></i>  Profile </a>
@endif


<a class="nav-link" href="{{ route('studentlogout') }}" onclick="event.preventDefault();
document.getElementById('logout-form').submit();">
<i class="fa fa-lock"></i> Logout
</a>
<form id="logout-form" action="{{ route('studentlogout') }}" method="POST" style="display: none;">
{{ csrf_field() }}
</form>

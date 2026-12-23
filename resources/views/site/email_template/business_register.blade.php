<div style="position: relative; width: 100%; padding: 15px; height: auto">
	<div style="position: relative; width: 85%; height: auto; background: #fff; border-radius: 4px; margin: 15px auto; border: 1px solid #d8d8d8; box-shadow: 0px 0px 4px #cacaca;">
		<div style="background: #d0d0d0; position: relative; padding: 25px; border-radius: 4px 4px 0px 0px;">
			<center>
				<a href="{{route('site-home')}}">
                    <img src="{{asset('site/img/home1/logo.png')}}" alt="eduaid logo">
                </a>
			</center>
		</div>
		<div style="position: relative; padding: 25px;">
			<div style="width: 100%;padding: 5px 0px;background-color: #e4e3da;font-size: 14px;text-align: center;margin-bottom: 3px;">
				Registration
			</div>
			<div style="width: 100%;margin: 0px auto; background: #f7f7f7; padding: 5px 10px;">
			    <p style="margin: 5px auto;"><strong> Name:</strong> {{ @$name }}</p>
			    <p style="margin: 5px auto;"><strong> Email:</strong> {{ @$email }}</p>
			    <p style="margin: 5px auto;"><strong> Mobile no:</strong> {{ @$contact}}</p>
			    <p style="margin: 5px auto;"><strong> Preferred country:</strong> {{ @$pref_country }}</p>

			    <br>
			    <p style="margin: 5px auto;"><strong> Preferred Service:</strong> {{@$pref_service }}</p>
			   <br>
			    <p style="margin: 5px auto;"><strong> Message:</strong> {{ strip_tags(htmlspecialchars_decode(@$msg)) }}</p> 
			    <br>
			    {{-- @if(!empty($file))
			    <p style="margin: 5px auto;"><strong>Attach file:</strong> <a href="{{ url('https://eduaid.net/site/pre-register-attached') }}/{{ @$file }}">Download</a></p>
			    @endif --}}
			</div>
		</div>
		<div style="position: relative; padding: 10px; background: #d0d0d0; font-size: 11px; color: #dadada; border-radius: 0px 0px 4px 4px;">
			<center>
				<a href="{{route('site-home')}}" style="color: red;">eduaid</a> <span style="color: #333;">© {{ date('Y') }}. All right reserved.</span>
			</center>
		</div>
	</div>
</div>

<div style="position: relative; width: 100%; padding: 15px; height: auto">
	<div style="position: relative; width: 50%; height: auto; background: #fff; border-radius: 4px; margin: 15px auto; border: 1px solid #d8d8d8; box-shadow: 0px 0px 4px #cacaca;">
		<div style="background: #d0d0d0; position: relative; padding: 25px; border-radius: 4px 4px 0px 0px;">
			<center>
				<a href="{{route('site-home')}}">
                    <img src="{{asset('site/img/home1/logo.png')}}" alt="eduaid logo">
                </a>
			</center>
		</div>
		<div style="position: relative; padding: 15px;">
			<div style="width: 100%;padding: 5px 0px;background-color: #e4e3da;font-size: 14px;text-align: center;margin-bottom: 3px;">
				For Student Visa ({{$package_type.' Students'}})
			</div>
			<div style="width: 100%;margin: 0px auto; background: #f7f7f7; padding: 5px 0;">
			    <p style="margin: 5px auto;"><strong> Name:</strong> {{ @$name }}</p>
			    <p style="margin: 5px auto;"><strong> Email:</strong> {{ @$email }}</p>
			    <p style="margin: 5px auto;"><strong> Contact:</strong> {{ @$mobile }}</p>
			    <p style="margin: 5px auto;"><strong> Country of Passport:</strong> {{ @$country }}</p>
			    <p style="margin: 5px auto;"><strong> Preferred Program:</strong> {{ @$program }}</p>
			    <p style="margin: 5px auto;"><strong> Preferred Institution:</strong> {{ @$institution }}</p>
			    <p style="margin: 5px auto;"><strong> Preferred State/Territory:</strong> 
			    	@foreach($state as $value)
			    	{{$value.''}}
			    	@endforeach
			    </p>
			    @if($package_type == 'Onshore')
			    <p style="margin: 5px auto;"><strong> Want to change program:</strong> {{ @$change_program }}</p>
			    <p style="margin: 5px auto;"><strong> Want to change provider:</strong> {{ @$change_provider }}</p>
			    <p style="margin: 5px auto;"><strong> Want to enrol in the Professional Year:</strong> {{ @$enrol_year }}</p>
			    @endif
			    <p style="margin: 5px auto;"><strong> English proficiency test score:</strong> {{ @$ielts?$ielts:'No' }}</p>
			    <br>
			    <p style="margin: 5px auto;"><strong> Message:</strong> {{ @$msg }}</p>
			</div>
		</div>
		<div style="position: relative; padding: 10px; background: #d0d0d0; font-size: 11px; color: #000000; border-radius: 0px 0px 4px 4px;">
			<center>
				<a href="{{route('site-home')}}" style="color: #fff;">eduaid</a> © 2018. All right reserved.
			</center>
		</div>
	</div><!--.container-fluid-->
</div>
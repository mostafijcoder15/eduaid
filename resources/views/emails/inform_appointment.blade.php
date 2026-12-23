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
				Appointment Request From: {{ $appointment->full_name }}
			</div>
			<div style="width: 100%;margin: 0px auto; background: #f7f7f7; padding: 5px 0;">
			    <p style="margin: 5px auto;"><strong> Appointment Number:</strong> {{ $appointment->appointment_number }}</p>
			    <p style="margin: 5px auto;"><strong> Name:</strong> {{ $appointment->full_name }}</p>
			    <p style="margin: 5px auto;"><strong> Email:</strong> {{ $appointment->email }}</p>
			    <p style="margin: 5px auto;"><strong> Contact:</strong> {{ $appointment->contact_number }}</p>
			    <p style="margin: 5px auto;"><strong> Preferred Country:</strong> {{ $appointment->preferred_country }}</p>
			    <p style="margin: 5px auto;"><strong> Preferred Service:</strong> {{ $appointment->service->name }}</p>

			    @if($appointment->counsellor()->exists())
					<p style="margin: 5px auto;"><strong> Selected Counsellor:</strong> {{ $appointment->counsellor->name }}</p>
			    @else
					<p style="margin: 5px auto;"><strong> Selected Counsellor:</strong> N/A</p>
			    @endif
			    
			    <p style="margin: 5px auto;"><strong> Assigned Office:</strong> {{ $appointment->office->name }}</p>
			    <p style="margin: 5px auto;"><strong> Message:</strong> {{ $appointment->mesage ?? 'N/A' }}</p>
			</div>
		</div>
		<div style="position: relative; padding: 10px; background: #d0d0d0; font-size: 11px; color: #000000; border-radius: 0px 0px 4px 4px;">
			<center>
				<a href="{{route('site-home')}}" style="color: #fff;">eduaid</a> © 2018. All right reserved.
			</center>
		</div>
	</div><!--.container-fluid-->
</div>
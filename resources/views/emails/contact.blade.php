<h1>Contact mail</h1>
Name : {{$name}}<br>
Email : {{$email}}<br>
Mobile : {{$mob}}<br>
Country : {{$country}}<br>
<h3>Query:</h3>
<p>{{$msg}}</p>

@if($file_name != 'error')
	{{"Note: Resume attached."}}
@endif
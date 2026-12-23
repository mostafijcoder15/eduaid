<h1>Online Assesment Australia</h1>
Name: {{$name}}<br>
Email: {{$email}}<br>
Mobile: {{$mob}}<br>
Country: {{$country}}<br>
Birthday: {{$bday}}<br>
Occupation: {{$occupation}}<br>
Age Range: {{$age_range}} <br>
English Skill : {{$aus_eng_lan}} <br/>
Point : {{$point}} <br/>

Overseas Skilled Employment in Nominated Occupation: 
	@if($skill == 0)
		[point: 0] - Less Than 3 Years
	@elseif($skill == 5)
		[point: 5] - At Least 3 Years
	@elseif($skill == 10)
		[point: 10] - At Least 5 Years
	@elseif($skill == 15)
		[point: 15] - 8 Years or More
	@endif
<br>
Your Highest Academic Qualification Achieved: {{@$qualification}}
<br>
Australian Skilled Employment in Nominated Occupation:
	@if($aus_skill == 0)
		[point: 0] - No
	@elseif($aus_skill == 5)
		[point: 5] - One Year in Australia
	@elseif($aus_skill == 10)
		[point: 10] - Three Years in Australia
	@elseif($aus_skill == 15)
		[point: 15] - Five Years in Australia
	@elseif($aus_skill == 20)
		[point: 20] - Eight Years in Australia
	@endif
<br>
Australian Study Requirement: @if($study == 5)[point: 5] - Minimum two years full-time @else No @endif
<br>
Study in a Regional Area: @if($area == 5)[point: 5] - Must meet the Australian Study Requirement while studying in a regional area @else No @endif
<br>
Professional Year: @if($prof_year == 5)[point: 5] - Completion of a recognized Professional year @else No @endif

<h3>Overall result : {{$status}}</h3>

@if($file_name != 'error')
	{{"Note: Resume attached."}}
@endif
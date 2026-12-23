<h1>Online Assesment Canada</h1>
Name: {{$name}}<br>
Email: {{$email}}<br>
Mobile: {{$mob}}<br>
Country: {{$country}}<br>
Birthday: {{$bday}}<br>

Age Range: 
	@if($canada_age_range==0)
	Under 18
	@elseif($canada_age_range==12)
	18-36
	@elseif($canada_age_range==11)
	35-36
	@elseif($canada_age_range==10)
	36-37
	@elseif($canada_age_range==9)
	37-38
	@elseif($canada_age_range==8)
	38-39
	@elseif($canada_age_range==7)
	39-40
	@elseif($canada_age_range==6)
	40-41
	@elseif($canada_age_range==5)
	41-42
	@elseif($canada_age_range==4)
	42-43
	@elseif($canada_age_range==3)
	43-44
	@elseif($canada_age_range==2)
	44-45
	@elseif($canada_age_range==1)
	45-46
	@else
	N/A
	@endif
<br/>
English Skill : {{@$aus_eng_lan}} <br/>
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
@if(@$qualification == 25)
	[Point: 25] - Doctoral (PhD) level or equal
	@elseif(@$qualification == 23)
	[point: 23] - Master's level or equal
	@elseif(@$qualification == 22)
	[point: 22] - Two or more post-secondary degrees or diplomas or equal
	@elseif(@$qualification == 21)
	[point: 21] - Post-secondary degree or diploma of at least 3 years 
	@elseif(@$qualification == 19)
	[point: 19] - Post-secondary degree or diploma of at least 2 years
	@elseif(@$qualification == 15)
	[point: 15] - Post-secondary degree or diploma of at least 1 year
	@elseif(@$qualification == 5)
	[point: 5] - High school diploma or equal
	@endif
<br>
Do you have arranged employment in Canada? : @if(@$emp_canada == 10){{"p:10 - Yes"}}@else{{"p:0 - No"}}@endif
<br>
Did you or your spouse study or work or have relatives in Canada? : @if(@$emp_canada == 10){{"p:10 - Yes"}}@else{{"p:0 - No"}}@endif

<h3>Overall result : {{$status}}</h3>

@if($file_name != 'error')
	{{"Note: Resume attached."}}
@endif
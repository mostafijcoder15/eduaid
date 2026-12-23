<!-- Modal -->
  <div class="modal fade" id="AustraliaAssesment" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Australia Online Assessment</h4>
        </div>
        <div class="modal-body">
          	<div class="australia_assesment">
	<div class="cf-msg"></div>
	<form id="myform" action="{{url('/aus_online_assessment')}}" method="POST" class="form-horizontal" enctype="multipart/form-data">
		<input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
		<input type="hidden" name="service_id" value="3">
		<div class="row">
			<div class="col-lg-12 col-sm-12 col-12">
				<div class="cf-box">

				   <select name="aus_country" required>
						<option value="">------Your Country of Citizenship------</option>
						@foreach($countries as $country)
						 <option value="{{ $country->id}}">{{ $country->name}}</option>
						@endforeach
					</select>
				</div>
			</div>
			<div class="col-lg-12 col-sm-12 col-12">
				<div class="cf-box">
					<input placeholder="Your Name*" id="aus_name" name="aus_name" required type="text">
				</div>
			</div>
			<div class="col-lg-12 col-sm-12 col-12">
				<div class="cf-box">
					<input placeholder="E-mail Address*" id="aus_email" name="aus_email" required type="text">
				</div>
			</div>
			<div class="col-lg-12 col-sm-12 col-12">
				<div class="cf-box">
					<input placeholder="Contact Number*" id="aus_mob" name="aus_mob" required type="text">
				</div>
			</div>

			<div class="col-lg-12 col-sm-12 col-12">
				<div class="cf-box dob">
					<p class="text text-left">Date of Birth
					</p>
					<select class="custom-boxme col-xs-3 col-sm-3" id="aus_day" name="aus_day">
						<option value="0">
							DD
						</option>
						@for($i=1;$i<=31;$i++)
							<option value="{{$i}}">
								{{$i}}
							</option>
						@endfor
					</select>
					<select class="custom-boxme col-xs-3 col-sm-3" id="aus_month" name="aus_month">
						<option value="0">
							MM
						</option>
						<option value="1">
							JAN
						</option>
						<option value="2">
							FEB
						</option>
						<option value="3">
							MAR
						</option>
						<option value="4">
							APR
						</option>
						<option value="5">
							MAY
						</option>
						<option value="6">
							JUN
						</option>
						<option value="7">
							JUL
						</option>
						<option value="8">
							AUG
						</option>
						<option value="9">
							SEP
						</option>
						<option value="10">
							OCT
						</option>
						<option value="11">
							NOV
						</option>
						<option value="12">
							DEC
						</option>
					</select>
					<select class="custom-boxme col-xs-3 col-sm-3" id="aus_year" name="aus_year">
						<option value="0">
							YYYY
						</option>
						<?php
						$s_year = date('Y');

						for($i=0;$i<=50;$i++)
						{
						$y_val = $s_year-$i;
						?>
						<option value="{{$y_val}}">
							{{$y_val}}
						</option>
						<?php
						}
						?>
					</select>
				</div>
			</div>

			<!-- age range-->
			 <div class="col-lg-12 col-sm-12 col-12">
				<div class="cf-box">
					<select name="aus_age_range" class="" id="age_range">
						<option value="0"> --  Select Age Range --</option>
						<option value="25">18 - 24</option>
						<option value="30">25 - 32</option>
						<option value="25">33 - 39</option>
						<option value="15">40 - 44</option>
					</select>
				</div>
				<input type="hidden" name="age_range_value" id="age_range_value" value=""/>
			</div> 
			<!-- Your Current Occupation-->
			 <div class="col-lg-12 col-sm-12 col-12">
				<div class="cf-box">
					<select name="aus_occupation"  id="aus_occupation" class="" required>
						<option value="0"> --  Your Current Occupation --</option>
						@foreach($occupations as $occupation)
							<option value="{{$occupation->id}}">{{$occupation->title}}</option>
						@endforeach
					</select>
				</div>
				
				<input type="hidden" name="occupation_value" id="occupation_value" value=""/>
			</div>
			<!-- Attach file-->
			<div class="col-lg-12 col-sm-12 col-12">
			   
				<div class="row">
					<div class="col-lg-7 col-md-7 col-sm-7 col-xs-7">
					   <p style="font-size: 14px;line-height: 35px;">Attach Resume (optional but recommended)</p> 
					</div>

					<div class="col-lg-5 col-md-5 col-sm-5 col-xs-5">
						 <div class="cf-box">
							<input type="file" name="aus_file" style="width: 100%;">
						</div>

					</div>
				</div>
			</div>
			
			<!-- English Language Proficiency-->
			<div class="col-lg-12 col-sm-12 col-12">
				<div class="cf-box">
					<select name="aus_eng_lan">
						<option value="0">Competent English</option>
						<option value="10">Proficient English</option>
						<option value="20">Superior English</option>
					</select>
				</div>
			</div>
			<!-- Skilled Employment in Nominated Occupation-->
			<div class="col-lg-12 col-sm-12 col-12">
				<div class="cf-box">
					<select name="aus_skill">
						<option value="0">Skilled Employment in Nominated Occupation</option>

						<option value="0"> Less Than 3 Years</option>
						<option value="5">At Least 3 Years</option>
						<option value="10">At Least 5 Years</option>
						<option value="15">8 Years or More</option>

					</select>
				</div>
			</div>
			<!-- Your Highest Academic Qualification Achieved-->
			<div class="col-lg-12 col-sm-12 col-12">
				<div class="cf-box">
					<select name="aus_qualification">
						<option value="0">Your Highest Academic Qualification Achieved</option>
						<option value="10">Diploma or Trade </option>
						<option value="15">At least a Bachelor degree</option>
						<option value="20">Doctorate</option>
						
					</select>
				</div>
			</div>
			<!--Have you ever been to Australia?-->

			<div class="col-lg-12 col-sm-12 col-12">
				<div class="cf-box">
					<p class="text text-left">Have you ever been to Australia?</p>
					<select class="sel-aus-cls" id="isCanada">
						<option value="0">
							No
						</option>
						<option value="1">
							Yes
						</option>
					</select>
				</div>
			</div>

			<div id="isCanada_div" style="display: none;">
				<div class="col-lg-12 col-sm-12 col-12">
					<div class="cf-box aus-cls">
						<p class="text text-left">Australian Skilled Employment in Nominated Occupation
						</p>
						<select class="" id="aus_aus_skill" name="aus_aus_skill">
							<option value="0">No</option>
							<option value="5">One Year in Australia</option>
							<option value="10">Three Years in Australia</option>
							<option value="15">Five Years in Australia</option>
							<option value="20">Eight Years in Australia</option>
						</select>
					</div>
				</div>

				<div class="col-lg-12 col-sm-12 col-12">
					<div class="cf-box aus-cls">
						<p class="text text-left">Australian Study Requirement
						</p>
						<select class="" id="aus_study" name="aus_study">
							<option value="0">No</option>
							<option value="5">Minimum two years full-time</option>
						</select>
					</div>
				</div>

				<div class="col-lg-12 col-sm-12 col-12">
					<div class="cf-box aus-cls">
						<p class="text text-left">Study in a Regional Area
						</p>
						<select class="" id="aus_area" name="aus_area">
							<option value="0">No</option>
							<option value="5">Must meet the Australian Study Requirement while studying in a regional area</option>
						</select>
					</div>
				</div>

				<div class="col-lg-12 col-sm-12 col-12">
					<div class="cf-box aus-cls">
						<p class="text text-left"> Professional Year
						</p>
						<select id="aus_prof_year" name="aus_prof_year">
							<option value="0">No</option>
							<option value="5">Completion of a recognized Professional year</option>
						</select>
					</div>
				</div>
			</div>

			<div class="col-lg-12 col-sm-12 col-12">
				<div class="cf-box">
					<button type="submit" id="submit-btn" class="cont-submit btn-contact">SUBMIT</button>
				</div>
			</div>
		</div>
	</form>
</div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
      
    </div>
  </div>


<!-- Modal -->
  <div class="modal fade" id="CanadaAssesment" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Canada Online Assessment</h4>
        </div>
        <div class="modal-body">
<div class="about-tab-box">
	<div class="cf-msg"></div>
	<form id="myform2" action="{{url('/aus_online_assessment')}}" method="POST" class="form-horizontal" enctype="multipart/form-data">
		 <input type="hidden" name="service_id" value="10">
		<input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
		<div class="row">
			<div class="col-lg-12 col-sm-12 col-12">
				<div class="cf-box">
				   <select name="aus_country" required>
						<option value="">------Your Country of Citizenship------</option>
						@foreach($countries as $country)
						 <option value="{{ $country->id}}">{{ $country->name}}</option>
						@endforeach
					</select>
				</div>
			</div>
			<div class="col-lg-12 col-sm-12 col-12">
				<div class="cf-box">
					<input placeholder="Your Name*" id="can_name" name="aus_name" required type="text">
				</div>
			</div>
			<div class="col-lg-12 col-sm-12 col-12">
				<div class="cf-box">
					<input placeholder="E-mail Address*" id="can_email" name="aus_email" required type="text">
				</div>
			</div>
			<div class="col-lg-12 col-sm-12 col-12">
				<div class="cf-box">
					<input placeholder="Contact Number*" id="can_mob" name="aus_mob" required type="text">
				</div>
			</div>

			<div class="col-lg-12 col-sm-12 col-12">
				<div class="cf-box dob">
					<p class="text text-left">Date of Birth
					</p>
					<select class="custom-boxme col-xs-3 col-sm-3" id="can_day" name="aus_day">
						<option value="0">
							DD
						</option>
						@for($i=1;$i<=31;$i++)
							<option value="{{$i}}">
								{{$i}}
							</option>
						@endfor
					</select>
					<select class="custom-boxme col-xs-3 col-sm-3" id="can_month" name="aus_month">
						<option value="0">
							MM
						</option>
						<option value="1">
							JAN
						</option>
						<option value="2">
							FEB
						</option>
						<option value="3">
							MAR
						</option>
						<option value="4">
							APR
						</option>
						<option value="5">
							MAY
						</option>
						<option value="6">
							JUN
						</option>
						<option value="7">
							JUL
						</option>
						<option value="8">
							AUG
						</option>
						<option value="9">
							SEP
						</option>
						<option value="10">
							OCT
						</option>
						<option value="11">
							NOV
						</option>
						<option value="12">
							DEC
						</option>
					</select>
					<select class="custom-boxme col-xs-3 col-sm-3" id="can_year" name="aus_year">
						<option value="0">
							YYYY
						</option>
						<?php
						$s_year = date('Y');

						for($i=0;$i<=50;$i++)
						{
						$y_val = $s_year-$i;
						?>
						<option value="{{$y_val}}">
							{{$y_val}}
						</option>
						<?php
						}
						?>
					</select>
				</div>
			</div>

			<!-- age range-->
			 <div class="col-lg-12 col-sm-12 col-12">
				<div class="cf-box">
					<select name="aus_age_range" class="" id="can_age_range">
						<option value="0"> --  Select Age Range --</option>
						<option value="0">Under 18</option>
						<option value="12">18 - 35</option>
						<option value="11">35 - 36</option>
						<option value="10">36 - 37</option>
						<option value="9">37 - 38</option>
						<option value="8">38 - 39</option>
						<option value="7">39 - 40</option>
						<option value="6">40 - 41</option>
						<option value="5">41 - 42</option>
						<option value="4">42 - 43</option>
						<option value="3">43 - 44</option>
						<option value="2">44 - 45</option>
						<option value="1">45 - 46</option>
						
					</select>
				</div>
				<input type="hidden" name="age_range_value" id="can_age_range_value" value=""/>
			</div> 
			<!-- Your Current Occupation-->
			 <div class="col-lg-12 col-sm-12 col-12">
				<div class="cf-box">
					<select name="aus_occupation"  id="can_aus_occupation" class="" required>
						<option value="0"> --  Your Current Occupation --</option>
						@foreach($occupations as $occupation)
							<option value="{{$occupation->id}}">{{$occupation->title}}</option>
						@endforeach
					</select>
				</div>
				
				<input type="hidden" name="occupation_value" id="can_occupation_value" value=""/>
			</div>
			<!-- Attach file-->
			<div class="col-lg-12 col-sm-12 col-12">
			   
				<div class="row">
					<div class="col-lg-7 col-md-7 col-sm-7 col-xs-7">
					   <p style="font-size: 14px;line-height: 35px;">Attach Resume (optional but recommended)</p> 
					</div>

					<div class="col-lg-5 col-md-5 col-sm-5 col-xs-5">
						 <div class="cf-box">
							<input type="file" name="aus_file" style="width: 100%;">
						</div>

					</div>
				</div>
			</div>
			
			<!-- English Language Proficiency-->
			<div class="col-lg-12 col-sm-12 col-12">
				<div class="cf-box">
					<select name="aus_eng_lan">
						<option value="16">Competent English</option>
						<option value="20">Proficient English</option>
						<option value="24">Superior English</option>
					</select>
				</div>
			</div>
			<!-- Skilled Employment in Nominated Occupation-->
			<div class="col-lg-12 col-sm-12 col-12">
				<div class="cf-box">
					<select name="aus_skill">
						<option value="0">Arranged Occupation</option>

						<option value="10"> You currently work in Canada that is exempt from the LMIA requirement under an international agreement</option>
						<option value="10"> IRCC issued Job offer based on a positive Labor Market Impact Assessment (LMIA) from Employment and Social Development Canada (ESDC)</option>
					   

					</select>
				</div>
			</div>
			<!-- Your Highest Academic Qualification Achieved-->
			<div class="col-lg-12 col-sm-12 col-12">
				<div class="cf-box">
					<select name="aus_qualification">

						<option value="0">Education</option>
						<option value="25">Doctoral Level University Degree (PHD)</option>
						<option value="23">Master's Level</option>
						
						<option value="22">Two or more postsecondary degrees (PGD) - at least one for a program of at least 3 years</option>
						<option value="21">Bachelors</option>
						<option value="19">Post-secondary degree (honors pass course) 2 years</option>
						<option value="15">Honors Pass Course 1 year</option>


						
						
					</select>
				</div>
			</div>
			<!--Have you ever been to Canada?-->

			<div class="col-lg-12 col-sm-12 col-12">
				<div class="cf-box">
					<p class="text text-left">Have you ever been to Canada?</p>
					<select class="sel-aus-cls" id="isAustralia">
						<option value="0">
							No
						</option>
						<option value="1">
							Yes
						</option>
					</select>
				</div>
			</div>

			<div id="isAustralia_div" style="display: none;">
				<div class="col-lg-12 col-sm-12 col-12">
					<div class="cf-box aus-cls">
						<p class="text text-left">Your Past Work in Canada
						</p>
						<select class="" id="can_aus_skill" name="aus_aus_skill">
							<option value="0">No</option>
							<option value="10">YES</option>
						</select>
					</div>
				</div>

				<div class="col-lg-12 col-sm-12 col-12">
					<div class="cf-box aus-cls">
						<p class="text text-left">Your spouse or partner's full-time work in Canada
						</p>
						<select class="" id="can_study" name="aus_study">
							<option value="0">No</option>
							<option value="5">YES</option>
						</select>
					</div>
				</div>

				<div class="col-lg-12 col-sm-12 col-12">
					<div class="cf-box aus-cls">
						<p class="text text-left"> Your past study in Canada
						</p>
						<select class="" id="can_area" name="aus_area">
							<option value="0">No</option>
							<option value="5">YES</option>
						</select>
					</div>
				</div>

				<div class="col-lg-12 col-sm-12 col-12">
					<div class="cf-box aus-cls">
						<p class="text text-left"> Your spouse or partner's past study in Canada
						</p>
						<select id="can_prof_year" name="aus_prof_year">
							<option value="0">No</option>
							<option value="5">YES</option>
						</select>
					</div>
				</div> 
				 <div class="col-lg-12 col-sm-12 col-12">
					<div class="cf-box aus-cls">
						<p class="text text-left"> Your spouse or partner's language level at CLB 4 level or higher in all four language abilities (IELTS Listening 4.0, Reading 4.5, Writing 3.5, Speaking 4.0)
						</p>
						<select id="can_part_ielts" name="aus_part_ielts">
							<option value="0">No</option>
							<option value="5">YES</option>
						</select>
					</div>
				</div>

				<div class="col-lg-12 col-sm-12 col-12">
					<div class="cf-box aus-cls">
						<p class="text text-left"> Relatives in Canada: parent, grandparent, child, grandchild, child of a parent (sibling), child of a grandparent (aunt or uncle), or grandchild of a parent (niece or nephew)
						</p>
						<select id="can_relative" name="aus_relative">
							<option value="0">No</option>
							<option value="5">YES</option>
						</select>
					</div>
				</div>
			</div>

			<div class="col-lg-12 col-sm-12 col-12">
				<div class="cf-box">
					<button type="submit" id="can-submit-btn" class="cont-submit btn-contact">SUBMIT</button>
				</div>
			</div>
		</div>
	</form>
</div>
</div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
      
    </div>
  </div>
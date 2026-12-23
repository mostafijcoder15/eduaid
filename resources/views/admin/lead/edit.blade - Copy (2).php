@extends('admin.layout.master')
 
@section('content')
<link rel="stylesheet" type="text/css" href="{{ asset('/css/select2.min.css') }}">
<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/adapters/jquery.js') }}"></script>
<!-- Bootstrap Date-Picker css -->
<link rel="stylesheet" href="{{ asset('/admin/assets/css/bootstrap-datetimepicker.css') }}" />
<link rel="stylesheet" href="{{ asset('/admin/assets/css/bootstrap-tagsinput.css') }}" />
<script src="{{ asset('/admin/assets/js/moment-with-locales.min.js') }}"></script>

<!-- Bootstrap Datepicker js -->
<script type="text/javascript" src="{{ asset('/admin/assets/js/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('/admin/assets/js/bootstrap-datetimepicker.min.js') }}"></script>
<script src="{{ asset('/admin/assets/js/bootstrap-tagsinput.js') }}"></script>
<div class="tab-list">
<div class="tab-list">
   <!-- Row Starts -->
   	<div class="row">
      	<div class="col-lg-12 p-0">
         	<div class="main-header" style="margin-top: 0px;">
            	<h4>Revinr CRM</h4>
         	</div>
      	</div>
   	</div>
   	<div class="row">
      	<div class="col-md-12">
         	<div class="card">
            	<div class="card-block breadcrumb-icon-block">
               		<ul id="breadcrumb-triangle">
                  		<li>
                     		<a href="{{ url('/home') }}">
                        		<span class="icofont icofont-home"> </span>
                     		</a>
                  		</li>
                  		<li>
                     		<a href="{{ url('crm/lead') }}">
                        		<span class="icofont icofont-double-right"> </span> 
                        		Leads
                     		</a>
                  		</li>
                  		<li>
                     		<a href="{{ url('crm/lead/edit') }}/{{ $lead->id }}">
                        		<span class="icofont icofont-double-right"> </span> 
                        		{{ $page_name }}
                     		</a>
                  		</li>
               		</ul>
           	 	</div>
        	</div>
      	</div>
   	</div>
   	<div class="row">
      	<div class="col-sm-12">
        	<div class="card">
	            @if (count($errors) > 0)
	                <div class="alert alert-danger">
	                        <strong>Whoops!</strong> There were some problems with your input.<br><br>
	                        <ul>
	                            @foreach ($errors->all() as $error)
	                                    <li>{{ $error }}</li>
	                            @endforeach
	                        </ul>
	                </div>
	            @endif
	            <div class="card-block">
	            	{!! Form::model($lead, 
	                        [
	                            'method' => 'PATCH',
	                            'route' =>  [
	                                            'lead-update', $lead->id
	                                        ],
	                            'enctype'=>'multipart/form-data',
	                            'class'=>'md-form-horizontal',
	                            'id'=>'lead_update',
	                        ]
	                    ) 
	                !!}

                  {{-- START FOR NEW CODE --}}
                    <div class="container">
                        <div class="row form-group">
                            <div class="col-xs-12">
                                <ul class="nav nav-pills nav-justified thumbnail setup-panel list-inline">
                                    <li data-id="1" class="active col-md-4"><a href="#step-1">
                                        <h4 class="list-group-item-heading"> <i class="fa fa-address-book-o" aria-hidden="true"></i> Basic Info</h4>
                                    </a></li>
                                    <li data-id="2" class="disabled col-md-4"><a href="#step-2">
                                        <h4 class="list-group-item-heading"> <i class="fa fa-graduation-cap" aria-hidden="true"></i> Academic Info</h4>
                                    </a></li>
                                    <li data-id="3" class="disabled col-md-4"><a href="#step-3">
                                        <h4 class="list-group-item-heading"> <i class="fa fa-briefcase" aria-hidden="true"></i> Business Info</h4>
                                    </a></li>
                                </ul>
                            </div>
                      </div>
                        <div class="row setup-content" id="step-1">
                            <div class="col-xs-12">
                                <div class="col-md-12 well">
                                    <h1></h1>
                                      
                                      <div class="col-md-3">
                                        <div class="form-group">
                                          <label>Title *</label>
                                            <select name="title" class="form-control" required="required">
                                              <option value="none">Select A Title</option>
                                              <option value="Mr">@if($lead->title=="Mr"){{ "selected" }} @endif>Mr.</option>
                                              <option value="Mrs.">@if($lead->title=="Mrs."){{ "selected" }} @endif>Mrs</option>
                                              <option value="Miss">@if($lead->title=="Miss"){{ "selected" }} @endif>Miss</option>
                                            </select>                                    
                                        </div>
                                      </div>

                                      <div class="col-md-3">
                                        <div class="form-group">
                                          <label for="">First Name *</label>
                                           <input type="text" name="first_name" id="first_name" class="form-control" required="required" value="{{ $lead->first_name }}">
                                        </div>
                                      </div>

                                      <div class="col-md-3">
                                        <div class="form-group">
                                          <label for="">Last Name *</label>
                                           <input type="text" name="last_name" id="last_name" value="{{ $lead->last_name }}" class="form-control" required="required">
                                        </div>
                                      </div>
                                      
                                      <div class="col-md-3">
                                        <div class="form-group">
                                          <label for="">Email Address *</label>
                                           <input type="email" name="email" class="form-control" required="required" value="{{ $lead->email }}" id="email">
                                        </div>
                                      </div>
                                      <div class="clearfix"></div>
                                      <div class="col-md-2 form-group">
                                        <label for="">Contact Number *</label>
                                        <select name="mobile_country_code" id="mobile_country_code" class="form-control" required>
                                          <option data-countrycode="GB" value="44">UK (+44)</option>
                                          <option data-countrycode="US" value="1">USA (+1)</option>
                                          <option data-countrycode="FR" value="33">France (+33)</option>
                                          <optgroup label="Other countries">
                                            <option data-countrycode="DZ" value="213">Algeria (+213)</option>
                                            <option data-countrycode="AD" value="376">Andorra (+376)</option>
                                            <option data-countrycode="AO" value="244">Angola (+244)</option>
                                            <option data-countrycode="AI" value="1264">Anguilla (+1264)</option>
                                            <option data-countrycode="AG" value="1268">Antigua &amp; Barbuda (+1268)</option>
                                            <option data-countrycode="AR" value="54">Argentina (+54)</option>
                                            <option data-countrycode="AM" value="374">Armenia (+374)</option>
                                            <option data-countrycode="AW" value="297">Aruba (+297)</option>
                                            <option data-countrycode="AU" value="61">Australia (+61)</option>
                                            <option data-countrycode="AT" value="43">Austria (+43)</option>
                                            <option data-countrycode="AZ" value="994">Azerbaijan (+994)</option>
                                            <option data-countrycode="BS" value="1242">Bahamas (+1242)</option>
                                            <option data-countrycode="BH" value="973">Bahrain (+973)</option>
                                            <option data-countrycode="BD" value="880" selected>Bangladesh (+880)</option>
                                            <option data-countrycode="BB" value="1246">Barbados (+1246)</option>
                                            <option data-countrycode="BY" value="375">Belarus (+375)</option>
                                            <option data-countrycode="BE" value="32">Belgium (+32)</option>
                                            <option data-countrycode="BZ" value="501">Belize (+501)</option>
                                            <option data-countrycode="BJ" value="229">Benin (+229)</option>
                                            <option data-countrycode="BM" value="1441">Bermuda (+1441)</option>
                                            <option data-countrycode="BT" value="975">Bhutan (+975)</option>
                                            <option data-countrycode="BO" value="591">Bolivia (+591)</option>
                                            <option data-countrycode="BA" value="387">Bosnia Herzegovina (+387)</option>
                                            <option data-countrycode="BW" value="267">Botswana (+267)</option>
                                            <option data-countrycode="BR" value="55">Brazil (+55)</option>
                                            <option data-countrycode="BN" value="673">Brunei (+673)</option>
                                            <option data-countrycode="BG" value="359">Bulgaria (+359)</option>
                                            <option data-countrycode="BF" value="226">Burkina Faso (+226)</option>
                                            <option data-countrycode="BI" value="257">Burundi (+257)</option>
                                            <option data-countrycode="KH" value="855">Cambodia (+855)</option>
                                            <option data-countrycode="CM" value="237">Cameroon (+237)</option>
                                            <option data-countrycode="CA" value="1">Canada (+1)</option>
                                            <option data-countrycode="CV" value="238">Cape Verde Islands (+238)</option>
                                            <option data-countrycode="KY" value="1345">Cayman Islands (+1345)</option>
                                            <option data-countrycode="CF" value="236">Central African Republic (+236)</option>
                                            <option data-countrycode="CL" value="56">Chile (+56)</option>
                                            <option data-countrycode="CN" value="86">China (+86)</option>
                                            <option data-countrycode="CO" value="57">Colombia (+57)</option>
                                            <option data-countrycode="KM" value="269">Comoros (+269)</option>
                                            <option data-countrycode="CG" value="242">Congo (+242)</option>
                                            <option data-countrycode="CK" value="682">Cook Islands (+682)</option>
                                            <option data-countrycode="CR" value="506">Costa Rica (+506)</option>
                                            <option data-countrycode="HR" value="385">Croatia (+385)</option>
                                            <option data-countrycode="CU" value="53">Cuba (+53)</option>
                                            <option data-countrycode="CY" value="90392">Cyprus North (+90392)</option>
                                            <option data-countrycode="CY" value="357">Cyprus South (+357)</option>
                                            <option data-countrycode="CZ" value="42">Czech Republic (+42)</option>
                                            <option data-countrycode="DK" value="45">Denmark (+45)</option>
                                            <option data-countrycode="DJ" value="253">Djibouti (+253)</option>
                                            <option data-countrycode="DM" value="1809">Dominica (+1809)</option>
                                            <option data-countrycode="DO" value="1809">Dominican Republic (+1809)</option>
                                            <option data-countrycode="EC" value="593">Ecuador (+593)</option>
                                            <option data-countrycode="EG" value="20">Egypt (+20)</option>
                                            <option data-countrycode="SV" value="503">El Salvador (+503)</option>
                                            <option data-countrycode="GQ" value="240">Equatorial Guinea (+240)</option>
                                            <option data-countrycode="ER" value="291">Eritrea (+291)</option>
                                            <option data-countrycode="EE" value="372">Estonia (+372)</option>
                                            <option data-countrycode="ET" value="251">Ethiopia (+251)</option>
                                            <option data-countrycode="FK" value="500">Falkland Islands (+500)</option>
                                            <option data-countrycode="FO" value="298">Faroe Islands (+298)</option>
                                            <option data-countrycode="FJ" value="679">Fiji (+679)</option>
                                            <option data-countrycode="FI" value="358">Finland (+358)</option>
                                            <!-- <option data-countryCode="FR" value="33">France (+33)</option> -->
                                            <option data-countrycode="GF" value="594">French Guiana (+594)</option>
                                            <option data-countrycode="PF" value="689">French Polynesia (+689)</option>
                                            <option data-countrycode="GA" value="241">Gabon (+241)</option>
                                            <option data-countrycode="GM" value="220">Gambia (+220)</option>
                                            <option data-countrycode="GE" value="7880">Georgia (+7880)</option>
                                            <option data-countrycode="DE" value="49">Germany (+49)</option>
                                            <option data-countrycode="GH" value="233">Ghana (+233)</option>
                                            <option data-countrycode="GI" value="350">Gibraltar (+350)</option>
                                            <option data-countrycode="GR" value="30">Greece (+30)</option>
                                            <option data-countrycode="GL" value="299">Greenland (+299)</option>
                                            <option data-countrycode="GD" value="1473">Grenada (+1473)</option>
                                            <option data-countrycode="GP" value="590">Guadeloupe (+590)</option>
                                            <option data-countrycode="GU" value="671">Guam (+671)</option>
                                            <option data-countrycode="GT" value="502">Guatemala (+502)</option>
                                            <option data-countrycode="GN" value="224">Guinea (+224)</option>
                                            <option data-countrycode="GW" value="245">Guinea - Bissau (+245)</option>
                                            <option data-countrycode="GY" value="592">Guyana (+592)</option>
                                            <option data-countrycode="HT" value="509">Haiti (+509)</option>
                                            <option data-countrycode="HN" value="504">Honduras (+504)</option>
                                            <option data-countrycode="HK" value="852">Hong Kong (+852)</option>
                                            <option data-countrycode="HU" value="36">Hungary (+36)</option>
                                            <option data-countrycode="IS" value="354">Iceland (+354)</option>
                                            <option data-countrycode="IN" value="91">India (+91)</option>
                                            <option data-countrycode="ID" value="62">Indonesia (+62)</option>
                                            <option data-countrycode="IR" value="98">Iran (+98)</option>
                                            <option data-countrycode="IQ" value="964">Iraq (+964)</option>
                                            <option data-countrycode="IE" value="353">Ireland (+353)</option>
                                            <option data-countrycode="IL" value="972">Israel (+972)</option>
                                            <option data-countrycode="IT" value="39">Italy (+39)</option>
                                            <option data-countrycode="JM" value="1876">Jamaica (+1876)</option>
                                            <option data-countrycode="JP" value="81">Japan (+81)</option>
                                            <option data-countrycode="JO" value="962">Jordan (+962)</option>
                                            <option data-countrycode="KZ" value="7">Kazakhstan (+7)</option>
                                            <option data-countrycode="KE" value="254">Kenya (+254)</option>
                                            <option data-countrycode="KI" value="686">Kiribati (+686)</option>
                                            <option data-countrycode="KP" value="850">Korea North (+850)</option>
                                            <option data-countrycode="KR" value="82">Korea South (+82)</option>
                                            <option data-countrycode="KW" value="965">Kuwait (+965)</option>
                                            <option data-countrycode="KG" value="996">Kyrgyzstan (+996)</option>
                                            <option data-countrycode="LA" value="856">Laos (+856)</option>
                                            <option data-countrycode="LV" value="371">Latvia (+371)</option>
                                            <option data-countrycode="LB" value="961">Lebanon (+961)</option>
                                            <option data-countrycode="LS" value="266">Lesotho (+266)</option>
                                            <option data-countrycode="LR" value="231">Liberia (+231)</option>
                                            <option data-countrycode="LY" value="218">Libya (+218)</option>
                                            <option data-countrycode="LI" value="417">Liechtenstein (+417)</option>
                                            <option data-countrycode="LT" value="370">Lithuania (+370)</option>
                                            <option data-countrycode="LU" value="352">Luxembourg (+352)</option>
                                            <option data-countrycode="MO" value="853">Macao (+853)</option>
                                            <option data-countrycode="MK" value="389">Macedonia (+389)</option>
                                            <option data-countrycode="MG" value="261">Madagascar (+261)</option>
                                            <option data-countrycode="MW" value="265">Malawi (+265)</option>
                                            <option data-countrycode="MY" value="60">Malaysia (+60)</option>
                                            <option data-countrycode="MV" value="960">Maldives (+960)</option>
                                            <option data-countrycode="ML" value="223">Mali (+223)</option>
                                            <option data-countrycode="MT" value="356">Malta (+356)</option>
                                            <option data-countrycode="MH" value="692">Marshall Islands (+692)</option>
                                            <option data-countrycode="MQ" value="596">Martinique (+596)</option>
                                            <option data-countrycode="MR" value="222">Mauritania (+222)</option>
                                            <option data-countrycode="YT" value="269">Mayotte (+269)</option>
                                            <option data-countrycode="MX" value="52">Mexico (+52)</option>
                                            <option data-countrycode="FM" value="691">Micronesia (+691)</option>
                                            <option data-countrycode="MD" value="373">Moldova (+373)</option>
                                            <option data-countrycode="MC" value="377">Monaco (+377)</option>
                                            <option data-countrycode="MN" value="976">Mongolia (+976)</option>
                                            <option data-countrycode="MS" value="1664">Montserrat (+1664)</option>
                                            <option data-countrycode="MA" value="212">Morocco (+212)</option>
                                            <option data-countrycode="MZ" value="258">Mozambique (+258)</option>
                                            <option data-countrycode="MN" value="95">Myanmar (+95)</option>
                                            <option data-countrycode="NA" value="264">Namibia (+264)</option>
                                            <option data-countrycode="NR" value="674">Nauru (+674)</option>
                                            <option data-countrycode="NP" value="977">Nepal (+977)</option>
                                            <option data-countrycode="NL" value="31">Netherlands (+31)</option>
                                            <option data-countrycode="NC" value="687">New Caledonia (+687)</option>
                                            <option data-countrycode="NZ" value="64">New Zealand (+64)</option>
                                            <option data-countrycode="NI" value="505">Nicaragua (+505)</option>
                                            <option data-countrycode="NE" value="227">Niger (+227)</option>
                                            <option data-countrycode="NG" value="234">Nigeria (+234)</option>
                                            <option data-countrycode="NU" value="683">Niue (+683)</option>
                                            <option data-countrycode="NF" value="672">Norfolk Islands (+672)</option>
                                            <option data-countrycode="NP" value="670">Northern Marianas (+670)</option>
                                            <option data-countrycode="NO" value="47">Norway (+47)</option>
                                            <option data-countrycode="OM" value="968">Oman (+968)</option>
                                            <option data-countrycode="PW" value="680">Palau (+680)</option>
                                            <option data-countrycode="PA" value="507">Panama (+507)</option>
                                            <option data-countrycode="PG" value="675">Papua New Guinea (+675)</option>
                                            <option data-countrycode="PY" value="595">Paraguay (+595)</option>
                                            <option data-countrycode="PE" value="51">Peru (+51)</option>
                                            <option data-countrycode="PH" value="63">Philippines (+63)</option>
                                            <option data-countrycode="PL" value="48">Poland (+48)</option>
                                            <option data-countrycode="PT" value="351">Portugal (+351)</option>
                                            <option data-countrycode="PR" value="1787">Puerto Rico (+1787)</option>
                                            <option data-countrycode="QA" value="974">Qatar (+974)</option>
                                            <option data-countrycode="RE" value="262">Reunion (+262)</option>
                                            <option data-countrycode="RO" value="40">Romania (+40)</option>
                                            <option data-countrycode="RU" value="7">Russia (+7)</option>
                                            <option data-countrycode="RW" value="250">Rwanda (+250)</option>
                                            <option data-countrycode="SM" value="378">San Marino (+378)</option>
                                            <option data-countrycode="ST" value="239">Sao Tome &amp; Principe (+239)</option>
                                            <option data-countrycode="SA" value="966">Saudi Arabia (+966)</option>
                                            <option data-countrycode="SN" value="221">Senegal (+221)</option>
                                            <option data-countrycode="CS" value="381">Serbia (+381)</option>
                                            <option data-countrycode="SC" value="248">Seychelles (+248)</option>
                                            <option data-countrycode="SL" value="232">Sierra Leone (+232)</option>
                                            <option data-countrycode="SG" value="65">Singapore (+65)</option>
                                            <option data-countrycode="SK" value="421">Slovak Republic (+421)</option>
                                            <option data-countrycode="SI" value="386">Slovenia (+386)</option>
                                            <option data-countrycode="SB" value="677">Solomon Islands (+677)</option>
                                            <option data-countrycode="SO" value="252">Somalia (+252)</option>
                                            <option data-countrycode="ZA" value="27">South Africa (+27)</option>
                                            <option data-countrycode="ES" value="34">Spain (+34)</option>
                                            <option data-countrycode="LK" value="94">Sri Lanka (+94)</option>
                                            <option data-countrycode="SH" value="290">St. Helena (+290)</option>
                                            <option data-countrycode="KN" value="1869">St. Kitts (+1869)</option>
                                            <option data-countrycode="SC" value="1758">St. Lucia (+1758)</option>
                                            <option data-countrycode="SD" value="249">Sudan (+249)</option>
                                            <option data-countrycode="SR" value="597">Suriname (+597)</option>
                                            <option data-countrycode="SZ" value="268">Swaziland (+268)</option>
                                            <option data-countrycode="SE" value="46">Sweden (+46)</option>
                                            <option data-countrycode="CH" value="41">Switzerland (+41)</option>
                                            <option data-countrycode="SI" value="963">Syria (+963)</option>
                                            <option data-countrycode="TW" value="886">Taiwan (+886)</option>
                                            <option data-countrycode="TJ" value="7">Tajikstan (+7)</option>
                                            <option data-countrycode="TH" value="66">Thailand (+66)</option>
                                            <option data-countrycode="TG" value="228">Togo (+228)</option>
                                            <option data-countrycode="TO" value="676">Tonga (+676)</option>
                                            <option data-countrycode="TT" value="1868">Trinidad &amp; Tobago (+1868)</option>
                                            <option data-countrycode="TN" value="216">Tunisia (+216)</option>
                                            <option data-countrycode="TR" value="90">Turkey (+90)</option>
                                            <option data-countrycode="TM" value="7">Turkmenistan (+7)</option>
                                            <option data-countrycode="TM" value="993">Turkmenistan (+993)</option>
                                            <option data-countrycode="TC" value="1649">Turks &amp; Caicos Islands (+1649)</option>
                                            <option data-countrycode="TV" value="688">Tuvalu (+688)</option>
                                            <option data-countrycode="UG" value="256">Uganda (+256)</option>
                                            <!-- <option data-countryCode="GB" value="44">UK (+44)</option> -->
                                            <option data-countrycode="UA" value="380">Ukraine (+380)</option>
                                            <option data-countrycode="AE" value="971">United Arab Emirates (+971)</option>
                                            <option data-countrycode="UY" value="598">Uruguay (+598)</option>
                                            <!-- <option data-countryCode="US" value="1">USA (+1)</option> -->
                                            <option data-countrycode="UZ" value="7">Uzbekistan (+7)</option>
                                            <option data-countrycode="VU" value="678">Vanuatu (+678)</option>
                                            <option data-countrycode="VA" value="379">Vatican City (+379)</option>
                                            <option data-countrycode="VE" value="58">Venezuela (+58)</option>
                                            <option data-countrycode="VN" value="84">Vietnam (+84)</option>
                                            <option data-countrycode="VG" value="84">Virgin Islands - British (+1284)</option>
                                            <option data-countrycode="VI" value="84">Virgin Islands - US (+1340)</option>
                                            <option data-countrycode="WF" value="681">Wallis &amp; Futuna (+681)</option>
                                            <option data-countrycode="YE" value="969">Yemen (North)(+969)</option>
                                            <option data-countrycode="YE" value="967">Yemen (South)(+967)</option>
                                            <option data-countrycode="ZM" value="260">Zambia (+260)</option>
                                            <option data-countrycode="ZW" value="263">Zimbabwe (+263)</option>
                                          </optgroup>
                                        </select>

                                      </div>
                                      <div class="col-md-3">
                                        <div class="form-group">
                                          <label for="">&nbsp;</label>
                                           <input type="text" name="phone" class="form-control" required="required" id="phone" value="{{ $lead->phone }}">
                                        </div>
                                      </div>

                                      <div class="col-md-7">
                                          <label for="">Age Range</label>
                                          <div class="row">
                                              <div class="col-md-12">

                                                  <div class="input-group">
                                                      <div id="radioBtn" class="btn-group customradio">
                                                          <a class="btn btn-primary btn-sm active" data-toggle="age_range" data-title="18-24">18-24 (Years)</a>
                                                          <a class="btn btn-primary btn-sm notActive" data-toggle="age_range" data-title="25-32">25-32 (Years)</a>

                                                          <a class="btn btn-primary btn-sm notActive" data-toggle="age_range" data-title="33-36">33-36 (Years)</a>

                                                          <a class="btn btn-primary btn-sm notActive" data-toggle="age_range" data-title="40-44">40-44 (Years)</a>
                                                      </div>
                                                      <input type="hidden" name="age_range" id="age_range" value="18-24">
                                                  </div>

                                              </div>

                                          </div>
                                      </div>
                                      <div class="clearfix"></div>

                                      <div class="col-md-6">
                                        <div class="form-group">
                                          <label style="top:4px;color:#1b8bf9">Date of Birth *</label>
                                          <div class="input-group">
                                              <input type="text" name="dob" id="rkdate" class="form-control" placeholder="(DD/MM/YYYY)" value="{{ date('d/m/Y',strtotime($lead->dob)) }}">
                                          </div>
                                        </div>
                                      </div>

                                      <div class="col-md-6">
                                        <div class="form-group">
                                          <label for="">Country</label>
                                          <select name="country" class="form-control">
                                            <option value="0">Select A Country</option>
                                            @foreach($countries as $country)
                                              <option value="{{ $country->id }}" @if($lead->country==$country->id){{ "selected" }}@endif>{{ $country->country_name }}</option>
                                            @endforeach
                                          </select>
                                        </div>
                                      </div>

                                      <div class="clearfix"></div>

                                      <h4>Current Employment Details </h4>
                                      <hr>
                                      
                                      <div class="col-md-6">
                                          <div class="form-group">
                                              <label for="designation">Designation</label>
                                              <input type="text" name="designation" id="designation" class="form-control" value="{{ $lead->designation }}">
                                          </div>
                                      </div>

                                      <div class="col-md-6">
                                          <div class="form-group">
                                              <label for="job_category_department">Job Category/Department</label>
                                              <input type="text" name="job_category_department" id="job_category_department" class="form-control" {{ $lead->company }}>
                                          </div>
                                      </div>

                                      <div class="col-md-6">
                                          <div class="form-group">
                                              <label for="duration">Duration</label>
                                              <input type="number" value="{{ number_format($lead->duration,2) }}" name="duration" step=".50" min="0.00" value="0.00" class="form-control">
                                          </div>
                                      </div>

                                      <div class="col-md-6">
                                          <div class="form-group">
                                              <label for="company">Company Name</label>
                                              <input type="text" name="company" id="company" class="form-control" value="{{ $lead->company }}">
                                          </div>
                                      </div>

                                      <div class="clearfix"></div>

                                      Address Details
                                      <hr>

                                      <div class="col-md-4">
                                        <div class="form-group">
                                          <label for="city">City </label>
                                          <input type="text" name="city" id="city" value="{{ $lead->city }}" class="form-control">
                                          
                                        </div>
                                      </div>

                                      <div class="col-md-4">
                                        <div class="form-group">
                                          <label for="zip">Zip </label>
                                          <input type="text" name="zip" id="zip" class="form-control" value="{{ $lead->zip }}">
                                          
                                        </div>
                                      </div>
                                      
                                      <div class="col-md-4">
                                        <div class="form-group">
                                          <label for="highest_edu">Highest Education Level </label>
                                          <select name="highest_edu" class="form-control" id="highest_edu">
                                            <option value="">Select A Level</option>
                                            <option value="Diploma or Trade"  @if($lead->highest_edu=="Diploma or Trade"){{ "selected" }}@endif>Diploma or Trade</option>
                                            <option value="Bachelor Degree" @if($lead->highest_edu=="Bachelor Degree"){{ "selected" }}@endif>At least A Bachelor Degree</option>
                                            <option value="Doctorate" @if($lead->highest_edu=="Doctorate"){{ "selected" }}@endif>Doctorate</option>
                                          </select>
                                          
                                        </div>
                                      </div>

                                      <div class="col-md-4">
                                        <div class="form-group">
                                          <label for="occupation">Occupation </label>
                                          <select name="occupation" class="form-control" id="occupation">
                                            <option value="0">Select A Occupation</option>
                                            @foreach($occupations as $occupation)
                                              <option value="{{ $occupation->id }}" @if($lead->occupation==$occupation->id){{ "selected" }}@endif>{{ $occupation->name }}</option>
                                            @endforeach
                                          </select>
                                          
                                        </div>
                                      </div>

                                      <div class="col-md-4">
                                        <div class="form-group">
                                          <label for="job_exp">Job Experience (In Years) </label>
                                          <input type="number" name="job_exp" step=".50" min="0.00" value="0.00" class="form-control" value="{{ number_format($lead->job_exp,2) }}" id="job_exp">
                                          
                                        </div>
                                      </div>

                                      <div class="col-md-12">
                                        <div class="form-group">
                                          <label for="address">Company Address </label>
                                          <textarea name="address" id="address" class="form-control" >{{ $lead->address }}</textarea>
                                        </div>
                                      </div>
                                      

                                      <div class="clearfix"></div>

                                      <div class="col-md-4">
                                        <div class="form-group">
                                          <label for="status_id">Status</label>
                                          <select name="status_id" id="status_id" class="form-control">
                                            <option value="1">Select A Status</option>
                                            @foreach($statuses as $status)
                                              <option value="{{ $status->id }}" @if($status->id==1) {{ "selected" }} @endif>{{ $status->name }}</option>
                                            @endforeach
                                          </select>
                                        </div>
                                      </div>

                                      <div class="col-md-4">
                                        <div class="form-group">
                                          <label for="source">Source</label>
                                          <select name="source_id" class="form-control" id="source">
                                            <option>Select A Source</option>
                                            @foreach($sources as $source)
                                              <option value="{{ $source->id }}" @if($source->id==2) {{ "selected" }} @endif>{{ $source->name }}</option>
                                            @endforeach
                                          </select>
                                        </div>
                                      </div>

                                      <div class="col-md-4">
                                        <div class="form-group">
                                          <label style="top: -16px;">Service</label>
                                          <select name="service_id[]" multiple="multiple" id="my-select1" class="form-control">
                                            @foreach($services as $service)
                                              <option value="{{ $service->id }}"  @if(in_array($service->id, $lead_services)){{ "selected" }}@endif> @if($service->country_id !=0){{ $service->country->country_code }} - @endif {{ $service->name }}</option>
                                            @endforeach
                                          </select>
                                        </div>
                                      </div>
                                      
                                      <div class="clearfix"></div>
                                      <div class="col-md-4">
                                        <div class="form-group">
                                          <label for="priority">Priority *</label>
                                          <select name="priority" class="form-control" id="priority">
                                            <option value="0">Select Priority</option>
                                            <option value="0" @if($lead->priority==0){{ "selected" }}@endif>Low</option>
                                            <option value="1" @if($lead->priority==1){{ "selected" }}@endif>Midium</option>
                                            <option value="2" @if($lead->priority==2){{ "selected" }}@endif>High</option>
                                          </select>
                                        </div>
                                      </div>


                                      @if($lead->cv_name))
                                        <div class="col-md-4" id="already_cv">
                                          <div class="form-group">
                                          <span  style="margin-top: 1%">Already Uploaded a Resume for this Lead. To change Resume <a href="#" id="change_cv">Click here</a></span>
                                          </div>
                                        </div>
                                      @else
                                        <div class="col-md-4">
                                          <div class="form-group">
                                            <label>Resume (pdf/doc/docx)</label>
                                            <input type="file" name="cv"  class="form-control">
                                          </div>
                                        </div>
                                      @endif
                                      <div class="col-md-4" id="chng_cv" style="display: none">
                                        <div class="form-group">
                                          <label>Resume (pdf/doc/docx)</label>
                                            <input type="file" name="cv"  class="form-control">
                                          
                                        </div>
                                      </div>



                                      <div class="col-md-4">
                                        <div class="form-group">
                                          <label for="reference">Reference</label>
                                          <input type="text" name="reference" class="form-control" id="reference" value="{{ $lead->reference }}">
                                        </div>
                                      </div>


                                    <div class="col-md-12">
                                      <div class="form-group">
                                        <label>Assign User *</label>
                                        <select class="form-control" name="assigned_to" @if(!Auth::id() ==1) disabled="disabled" @endif>
                                          <option>Select A User</option>
                                          @foreach($users as $user)
                                            <option value="{{ $user->id }}" @if(Auth::id() == $user->id) {{ "selected" }} @endif>{{ $user->name }}</option>
                                          @endforeach
                                        </select>
                                      </div>
                                    </div>

                                      <div class="col-md-12">
                                          <div class="form-group">
                                              <label>Description </label>
                                              <textarea name="description" style="margin-top: 1%" class="form-control my-editor" >{{ $lead->description }}</textarea>
                                          </div>
                                      </div>


                                   
                                </div>
                            </div>
                        </div>
                        <div class="row setup-content academic" id="step-2">
                            <div class="col-xs-12">
                                <div class="col-md-12 well">
                                    <h4 class=""> Academic Attainments:</h4>
                                    <hr>

                                    <div class="col-md-3">
                                      <div class="form-group">
                                        <label for="gre">GRE</label>
                                        <input type="number" name="gre" step="1.00" min="0.00" value="{{ number_format($lead->gre,2) }}" class="form-control">
                                      </div>
                                    </div>

                                    <div class="col-md-3">
                                      <div class="form-group">
                                        <label for="toffel">TOFFEL</label>
                                        <input type="number" name="toffel" step="1.00" min="0.00" value="{{ number_format($lead->toffel,2) }}" class="form-control" id="toffel">
                                      </div>
                                    </div>

                                    <div class="col-md-3">
                                      <div class="form-group">
                                        <label for="gmat">GMAT</label>
                                        <input type="number" name="gmat" step="1.00" min="0.00" value="{{ number_format($lead->gmat,2) }}" class="form-control" id="gmat">
                                      </div>
                                    </div>

                                    <div class="col-md-3">
                                      <div class="form-group">
                                        <label for="prof_level">Einglish Proficency Lavel</label>
                                        <select name="prof_level" class="form-control" id="prof_level">
                                          <option value="0">Select Level</option>
                                          <option value="0" @if($lead->prof_level==0){{ "selected" }}@endif>Competent English</option>
                                          <option value="10" @if($lead->prof_level==10){{ "selected" }}@endif>Proficient English</option>
                                          <option value="20" @if($lead->prof_level==20){{ "selected" }}@endif>Superior English</option>
                                        </select>
                                      </div>
                                    </div>


                                    <div class="clearfix"></div>


                                      <div class="col-md-4">
                                          <div class="form-group">
                                              <label for="ielts">IELTS Score</label>
                                              <div class="input-group">
                                                  <div id="radioBtn" class="btn-group customradio">
                                                      <a class="btn btn-primary btn-sm notActive ielts" data-toggle="ielts_score" data-title="1">YES</a>
                                                      <a class="btn btn-primary btn-sm active ielts" data-toggle="ielts_score" data-title="0">NO</a>
                                                  </div>
                                                  <input type="hidden" onchange="ieltsControl()" name="ielts_score" id="ielts_score" value="0">
                                              </div>
                                          </div>
                                      </div>

                                      <div class="col-md-4">
                                          <div class="form-group">
                                              <label for="ielts">Module</label>
                                              <div class="input-group">
                                                  <div id="radioBtn" class="btn-group customradio">
                                                      <a class="btn btn-primary btn-sm active" data-toggle="module" data-title="1">General</a>
                                                      <a class="btn btn-primary btn-sm notActive" data-toggle="module" data-title="0">Academic</a>
                                                  </div>
                                                  <input type="hidden" name="module" id="module" value="1">
                                              </div>
                                          </div>
                                      </div>

                                      <div class="col-md-4">
                                          <div class="form-group">
                                              <label for="academic_year_ielts">Year</label>
                                              <select name="academic_year_ielts" id="academic_year_ielts" class="form-control">
                                                  @if( !empty( $yearList))
                                                      @foreach( $yearList as $year )
                                                          <option <?= (Date('Y')==$year)? 'selected':''?> value="{{ $year }}">{{ $year }}</option>
                                                      @endforeach
                                                  @endif
                                              </select>
                                          </div>
                                      </div>
                                      
                                      <div class="clearfix"></div>
                                      <div id="iltes-area" style="display: none;">
                                          <div class="col-md-3">
                                              <div class="form-group">
                                                  <label for="listening">Listening</label>
                                                  <input type="number" name="listening" id="listening" min="0" class="form-control" value="{{ old('listening') }}">
                                              </div>
                                          </div>

                                          <div class="col-md-2">
                                              <div class="form-group">
                                                  <label for="reading">Reading</label>
                                                  <input type="number" name="reading" id="reading" min="0" class="form-control" value="{{ old('reading') }}">
                                              </div>
                                          </div>

                                          <div class="col-md-2">
                                              <div class="form-group">
                                                  <label for="writing">Writing</label>
                                                  <input type="number" name="writing" id="writing" min="0" class="form-control" value="{{ old('writing') }}">
                                              </div>
                                          </div>

                                          <div class="col-md-2">
                                              <div class="form-group">
                                                  <label for="speaking">Speaking</label>
                                                  <input type="number" name="speaking" id="speaking" min="0" class="form-control" value="{{ old('speaking') }}">
                                              </div>
                                          </div>
                                          <div class="col-md-3">
                                              <div class="form-group">
                                                  <label for="score">Overall</label>
                                                  <input type="number" name="score" id="score" min="0" class="form-control" value="{{ number_format($lead->score,2) }}">
                                              </div>
                                          </div>
                                      </div>

                                      <div class="form-group clearfix">
                                          <div class="col-md-4 com-sm-4">
                                              <select name="degree[]" id="degree" class="form-control">
                                                  <option value="1">Masters In</option>
                                                  <option value="2">Bachelor In</option>
                                                  <option value="3">Any Other Degree</option>
                                              </select>
                                          </div>
                                          <div class="col-md-4 com-sm-4">
                                              <input type="text" name="university[]" value="" id="url" class="form-control" placeholder="University" value="{{ old('university[]') }}">
                                          </div>

                                          <div class="col-md-2 com-sm-2">
                                              <input type="number" name="program_duration[]" value="" min="0" step="1" id="order_by" class="form-control" placeholder="Duration" value="{{ old('program_duration[]') }}">
                                          </div>

                                          <div class="col-md-2 col-sm-2">
                                              <input type="button" class="btn btn-default waves-light pull-right" id="add-file" value="+">
                                          </div>
                                      </div>
                                      <div class="col-md-12">
                                          <div class="form-group clearfix row " id="multi-append"></div>
                                      </div>
                                      <div class="clearfix"></div>
                                      <div class="clearfix">
                                          <hr>
                                          <div class="form-group text-right">
                                              <input type="submit" value="Save" name="savesubmit" class="btn btn-primary">
                                          </div>
                                      </div>

                                </div>
                            </div>
                        </div>
                        <div class="row setup-content" id="step-3">
                            <div class="col-xs-12">
                                <div class="col-md-12 well">
                                    <h4>Main Business Details</h4>
                                      <hr>
                                      <div class="col-md-6">
                                          <div class="form-group">
                                              <label for="business_name_main">Company Name</label>
                                              <input type="text" name="business_name_main" id="business_name_main" class="form-control" value="{{ old('business_name_main') }}">
                                          </div>
                                      </div>

                                      <div class="col-md-6">
                                          <div class="form-group">
                                              <label for="trading_name_main">Trading Name</label>
                                              <input type="text" name="trading_name_main" id="trading_name_main" class="form-control" value="{{ old('trading_name_main') }}">
                                          </div>
                                      </div>


                                      <div class="col-md-12">
                                          <div class="row">
                                              <div class="col-md-6">
                                                  <div class="form-group">
                                                      <textarea name="address_main" id="" rows="7" class="form-control" placeholder="Address"></textarea>
                                                  </div>
                                              </div>
                                              <div class="col-md-6">
                                                  <div class="form-group">
                                                      <input type="text" name="tel_main" id="tel_main" class="form-control" placeholder="Tel:" value="{{ old('tel_main') }}">
                                                  </div>

                                                  <div class="form-group">
                                                      <input type="text" name="fax_main" id="fax_main" class="form-control" placeholder="Fax:" value="{{ old('fax_main') }}">
                                                  </div>

                                                  <div class="form-group">
                                                      <input type="text" name="website_main" id="website_main" class="form-control" placeholder="Website:" value="{{ old('website_main') }}">
                                                  </div>

                                              </div>

                                          </div>
                                      </div>
                                      <div class="clearfix"></div>

                                      <h4>Shareholding in main business</h4>
                                      <hr>
                                      <div class="col-md-6">
                                          <div class="form-group">
                                              <label for="share_percent_main">Sharholdeing(%)</label>
                                              <input type="number" name="share_percent_main" id="share_percent_main" class="form-control" step="1" min="0" value="{{ old('share_percent_main') }}">
                                          </div>
                                      </div>
                                      <div class="col-md-6">
                                          <div class="form-group">
                                              <label for="">The shareholding percentage vary in the last four fiscal years ?</label>
                                              <div class="row">
                                                  <div class="col-md-6">
                                                      <div class="input-group">
                                                          <div id="radioBtn" class="btn-group customradio">
                                                              <a class="btn btn-primary btn-sm notActive shar_permain" data-toggle="shar_permain" data-title="1">YES</a>
                                                              <a class="btn btn-primary btn-sm active shar_permain" data-toggle="shar_permain" data-title="0">NO</a>
                                                          </div>
                                                          <input type="hidden" name="shar_permain" id="shar_permain" value="0">
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>
                                      </div>

                                      <div class="col-md-12" id="share_details" style="display: none;">
                                          <div class="form-group">
                                              <textarea name="share_details_main" id="share_details_main" rows="3" class="form-control" placeholder="Give Details"></textarea>
                                          </div>
                                      </div>

                                      <div class="col-md-6">
                                          <div class="form-group">
                                              <label for="applicant_position_main">What position does the applicant hold in the business</label>
                                              <input type="text" name="applicant_position_main" id="applicant_position_main" class="form-control" value="{{ old('applicant_position_main') }}">
                                          </div>
                                      </div>

                                      <div class="col-md-6">
                                          <div class="form-group">
                                              <label for="applicant_time_main">How long has the applicant been with this business</label>
                                              <input type="text" name="applicant_time_main" id="applicant_time_main" class="form-control" value="{{ old('applicant_time_main') }}">
                                          </div>
                                      </div>

                                      <div class="clearfix"></div>

                                      <h4>Business description</h4>
                                      <hr>
                                      <div class="col-md-4">
                                          <div class="form-group">
                                              <label for="trading_start_year_main">Year started trading</label>
                                              <input type="text" name="trading_start_year_main" id="trading_start_year_main" class="form-control" value="{{ old('trading_start_year_main') }}">
                                          </div>
                                      </div>

                                      <div class="col-md-4">
                                          <div class="form-group">
                                              <label for="number_of_employee_main">Number of employess</label>
                                              <input type="number" step="1" min="0" name="number_of_employee_main" id="number_of_employee_main" class="form-control" value="{{ old('number_of_employee_main') }}">
                                          </div>
                                      </div>

                                      <div class="col-md-4">
                                          <div class="form-group">
                                              <label for="type_of_business_main">Type of business</label>
                                              <input type="text" name="type_of_business_main" id="type_of_business_main" class="form-control" value="{{ old('type_of_business_main') }}">
                                          </div>
                                      </div>

                                      <div class="clearfix"></div>
                                      <h4>Business Financials <span class="disply">Annual turnover (total sales) in your <b>MAIN</b> business during the following four fiscal years (please check)</span></h4>

                                      <hr>


                                      <div class="form-group clearfix business-check">
                                          <div class="col-md-3">
                                              <select name="year_date[]" id="degree" class="form-control">
                                                  <option value="2014 - 15">2014 - 15 (July to June)</option>
                                                  <option value="2015 - 16">2015 - 16 (July to June)</option>
                                                  <option value="2016 - 17">2016 - 17 (July to June)</option>
                                                  <option value="2017 - 18">2017 - 18 (July to June)</option>
                                              </select>
                                          </div>
                                          <div class="col-md-8">
                                              <div class="row">

                                                  <div class="dollar-wraper">
                                                      <label for="aud" class="btn btn-primary">AUD 500 000 <input type="radio" name="finance[]" id="aud" class="badgebox" value="AUD 500 000"><span class="badge">&check;</span></label>


                                                      <label for="aud1" class="btn btn-primary">AUD 1 Million <input type="radio" name="finance[]" id="aud1" class="badgebox" value="AUD 1 Million"><span class="badge">&check;</span></label>

                                                      <label for="aud2" class="btn btn-primary">AUD 1.5 Million <input type="radio" name="finance[]" id="aud2" class="badgebox" value="AUD 1.5 Million"><span class="badge">&check;</span></label>

                                                      <label for="aud3" class="btn btn-primary">AUD 2 Million <input type="radio" name="finance[]" id="aud3" class="badgebox" value="AUD 2 Million"><span class="badge">&check;</span></label>

                                                      <label for="aud4" class="btn btn-primary">AUD 3 Million Or Over <input type="radio" name="finance[]" id="aud4" class="badgebox" value="AUD 3 Million Or Over"><span class="badge">&check;</span></label>
                                                  </div>

                                                  {{-- 
                                                  <div class="col-md-2">
                                                      <div class="form-group">
                                                          <label for="aud"><input type="checkbox" name="ad" id="aud"> AUD 500 000</label>
                                                      </div>
                                                  </div>

                                                  <div class="col-md-2">
                                                      <div class="form-group">
                                                          <label for="aud1"><input type="checkbox" name="ad" id="aud1"> AUD 1 million</label>
                                                      </div>
                                                  </div>

                                                  <div class="col-md-2">
                                                      <div class="form-group">
                                                          <label for="aud2"><input type="checkbox" name="ad" id="aud2"> AUD 1.5 million</label>
                                                      </div>
                                                  </div>

                                                  <div class="col-md-2">
                                                      <div class="form-group">
                                                          <label for="aud3"><input type="checkbox" name="ad" id="aud3"> AUD 2 million</label>
                                                      </div>
                                                  </div>

                                                  <div class="col-md-3">
                                                      <div class="form-group">
                                                          <label for="aud4"><input type="checkbox" name="ad" id="aud4"> AUD 3 million or over</label>
                                                      </div>
                                                  </div> --}}  
                                              </div>
                                          </div>

                                          <div class="col-md-1">
                                              <input type="button" class="btn btn-default waves-light pull-right" id="add-business" value="+">
                                          </div>
                                      </div>
                                      <div class="col-md-12">
                                          <div class="form-group clearfix row " id="multi-business"></div>
                                      </div>
                                  <div class="clearfix"></div>
                                  {{-- End of Primary business form --}}
                                  {{-- Start of Secondary business form --}}

                                  <h4>Secondary Business Details (If applicable)</h4>
                                    <hr>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="business_name_sec">Company Name</label>
                                            <input type="text" name="business_name_sec" id="business_name_sec" class="form-control" value="{{ old('business_name_sec') }}">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="trading_name_sec">Trading Name</label>
                                            <input type="text" name="trading_name_sec" id="trading_name_sec" class="form-control" value="{{ old('trading_name_sec') }}">
                                        </div>
                                    </div>


                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <textarea name="address_sec" id="" rows="7" class="form-control" placeholder="Address"></textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type="text" name="business_tel_sec" id="business_tel_sec" class="form-control" placeholder="Tel:" value="{{ old('business_tel_sec') }}">
                                                </div>

                                                <div class="form-group">
                                                    <input type="text" name="fax_sec" id="fax_sec" class="form-control" placeholder="Fax:" value="{{ old('fax_sec') }}">
                                                </div>

                                                <div class="form-group">
                                                    <input type="text" name="web_address_sec" id="web_address_sec" class="form-control" placeholder="Website:" value="{{ old('web_address_sec') }}">
                                                </div>

                                            </div>

                                        </div>
                                    </div>
                                    <div class="clearfix"></div>

                                    <h4>Shareholding in maSecondary business</h4>
                                    <hr>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="sharholding_percent_sec">Sharholdeing(%)</label>
                                            <input type="number" name="sharholding_percent_sec" id="sharholding_percent_sec" class="form-control" step="1" min="0" value="{{ old('sharholding_percent_sec') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">The shareholding percentage vary in the last four fiscal years ?</label>
                                            <div class="row">
                                                <div class="col-md-6">
                                                  <div class="input-group">
                                                      <div id="radioBtn" class="btn-group customradio">
                                                          <a class="btn btn-primary btn-sm notActive shar_persub" data-toggle="shar_per" data-title="1">YES</a>
                                                          <a class="btn btn-primary btn-sm active shar_persub" data-toggle="shar_per" data-title="0">NO</a>
                                                      </div>
                                                      <input type="hidden" name="shar_per" id="shar_per" value="0">
                                                  </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12" id="share_detailssub" style="display: none;">
                                        <div class="form-group">
                                            <textarea name="share_details" id="share_details" rows="3" class="form-control" placeholder="Give Details"></textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="applicant_position_sec">What position does the applicant hold in the business</label>
                                            <input type="text" name="applicant_position_sec" id="applicant_position_sec" class="form-control" value="{{ old('applicant_position_sec') }}">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="applicant_time_sec">How long has the applicant been with this business</label>
                                            <input type="text" name="applicant_time_sec" id="applicant_time_sec" class="form-control" value="{{ old('applicant_time_sec') }}">
                                        </div>
                                    </div>

                                    <div class="clearfix"></div>

                                    <h4>Business description</h4>
                                    <hr>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="trading_start_year_sec">Year started trading</label>
                                            <input type="text" name="trading_start_year_sec" id="trading_start_year_sec" class="form-control" value="{{ old('trading_start_year_sec') }}">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="number_of_employee_sec">Number of employess</label>
                                            <input type="number" step="1" min="0" name="number_of_employee_sec" id="number_of_employee_sec" class="form-control" value="{{ old('number_of_employee_sec') }}">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="type_of_business_sec">Type of business</label>
                                            <input type="text" name="type_of_business_sec" id="type_of_business_sec" class="form-control" value="{{ old('type_of_business_sec') }}">
                                        </div>
                                    </div>

                                    <div class="clearfix"></div>
                                    <h4>Business Financials <span class="disply">Annual turnover (total sales) in your <b>MAIN</b> business during the following four fiscal years (please check)</span></h4>

                                    <hr>


                                    <div class="form-group clearfix business-check">
                                        <div class="col-md-3">
                                            <select name="degree[]" id="degree" class="form-control">
                                                <option value="2014 - 15">2014 - 15 (July to June)</option>
                                                <option value="2015 - 16">2015 - 16 (July to June)</option>
                                                <option value="2016 - 17">2016 - 17 (July to June)</option>
                                                <option value="2017 - 18">2017 - 18 (July to June)</option>
                                            </select>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="row">
                                              <div class="dollar-wraper">
                                                  <label for="audsub" class="btn btn-primary">AUD 500 000 <input type="radio" name="finance_sub[1]" id="audsub" class="badgebox" value="AUD 500 000"><span class="badge">&check;</span></label>


                                                  <label for="audsub1" class="btn btn-primary">AUD 1 Million <input type="radio" name="finance_sub[1]" id="audsub1" class="badgebox" value="AUD 1 Million"><span class="badge">&check;</span></label>

                                                  <label for="audsub2" class="btn btn-primary">AUD 1.5 Million <input type="radio" name="finance_sub[1]" id="audsub2" class="badgebox" value="AUD 1.5 Million"><span class="badge">&check;</span></label>

                                                  <label for="audsub3" class="btn btn-primary">AUD 2 Million <input type="radio" name="finance_sub[1]" id="audsub3" class="badgebox" value="AUD 2 Million"><span class="badge">&check;</span></label>

                                                  <label for="audsub4" class="btn btn-primary">AUD 3 Million Or Over <input type="radio" name="finance_sub[1]" id="audsub4" class="badgebox" value="AUD 3 Million Or Over"><span class="badge">&check;</span></label>
                                              </div>

                                                {{-- <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label for="audsub"><input type="checkbox" name="ad" id="audsub"> AUD 500 000</label>
                                                    </div>
                                                </div>

                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label for="audsub1"><input type="checkbox" name="ad" id="audsub1"> AUD 1 million</label>
                                                    </div>
                                                </div>

                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label for="audsub2"><input type="checkbox" name="ad" id="audsub2"> AUD 1.5 million</label>
                                                    </div>
                                                </div>

                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label for="audsub3"><input type="checkbox" name="ad" id="audsub3"> AUD 2 million</label>
                                                    </div>
                                                </div>

                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="audsub4"><input type="checkbox" name="ad" id="audsub4"> AUD 3 million or over</label>
                                                    </div>
                                                </div>   --}}
                                            </div>
                                        </div>

                                        <div class="col-md-1">
                                            <input type="button" class="btn btn-default waves-light pull-right" id="add-secondarybusiness" value="+">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group clearfix row " id="multi-secondarybusiness"></div>
                                    </div>

                                    <div class="clearfix"></div>
                                    <h4>Applicant's business career</h4>
                                    <hr>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                          <label for="business_career">How long is the applicant's total business career</label>
                                            <input type="text" name="business_career" id="business_career" class="form-control" value="{{ old('business_career') }}">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                          <label for="criminal_offense">Does the applicant's has any criminal offense?</label>
                                          <select name="criminal_offense" id="criminal_offense" class="form-control">
                                              <option value="0">No</option>
                                              <option value="1">Yes</option>
                                          </select>
                                        </div>
                                    </div>

                                    <div class="clearfix"></div>
                                    <h4>Financial Assets</h4>
                                    <hr>
                                    <p>Net business and personal assets of you and your partner combined in each of the preceding two years of at least <span class="display">(please check one of the following)</span>:</p>
                                    <div class="col-md-12">
                                      <div class="form-group">
                                          <div class="dollar-wraper">
                                              <label for="financial_assets" class="btn btn-primary">AUD 500 000 <input type="radio" name="financial_assets" id="financial_assets" class="badgebox" value="AUD 500 000"><span class="badge">&check;</span></label>


                                              <label for="financial_assets2" class="btn btn-primary">AUD 1 Million <input type="radio" name="financial_assets" id="financial_assets2" class="badgebox" value="AUD 1 Million"><span class="badge">&check;</span></label>

                                              <label for="financial_assets3" class="btn btn-primary">AUD 1.5 Million <input type="radio" name="financial_assets" id="financial_assets3" class="badgebox" value="AUD 1.5 Million"><span class="badge">&check;</span></label>

                                              <label for="financial_assets4" class="btn btn-primary">AUD 2 Million <input type="radio" name="financial_assets" id="financial_assets4" class="badgebox" value="AUD 2 Million"><span class="badge">&check;</span></label>

                                              <label for="financial_assets5" class="btn btn-primary">AUD 3 Million Or Over <input type="radio" name="financial_assets" id="financial_assets5" class="badgebox" value="AUD 3 Million Or Over"><span class="badge">&check;</span></label>
                                          </div>
                                      </div>
                                    </div>

                                    <div class="clearfix"></div>
                                      <h4>Additional Information</h4>
                                      <hr>
                                      <div class="col-md-12">
                                          <div class="form-group">
                                              <textarea name="additional_information" id="additional_information" rows="4" class="form-control"></textarea>
                                          </div>
                                      </div>
                                      <div class="clearfix"></div>
                                      <div class="clearfix">
                                          <hr>
                                          <div class="form-group text-right">
                                              <input type="submit" value="Skip & Save" name="saveskip" class="btn btn-primary">

                                              <input type="submit" value="Save With Business" class="btn btn-primary" name="business_information">
                                          </div>
                                      </div>


                                </div>
                            </div>
                        </div>
                        {!! Form::close() !!}  
                        <div class="from-group text-right">                           
                          <button id="back-step" class="btn btn-primary">Back</button>
                          <button id="activate-step" class="btn btn-primary">Next</button>                    
                        </div>
                           
                    </div>
                  
                  {{-- END FOR NEW CODE --}}
	            	
	            </div>
            </div>
        </div>
    </div>
</div>
@push('styles')
<style type="text/css" media="screen">
  .card-block{
    background: #fff;
  } 
  .cke_editor_description{
    margin-top: 2% !important
  }




 .setup-content .alert:not(.alert-dismissible) {
    padding-right: 30px;
    margin: 0;
    padding: 6px 0px;
    background: transparent;
}

.setup-content .close {
    float: right;
    font-size: 1.5rem;
    font-weight: 700;
    line-height: 1;
    color: #000;
    text-shadow: 0 1px 0 #fff;
    opacity: 1;
    margin-right: 16px;
}
.setup-content h4 span.disply{
    display: block;
    font-size: 12px;
    font-weight: normal;
    line-height: 20px;
}

select.form-control:not([size]):not([multiple]) {
    height: 2.3rem;
}

#radioBtn .notActive{
    color: #3276b1;
    background-color: #fff !important;
}

.customradio a.btn.btn-primary.btn-sm.active {
    padding: 9px 20px;
}
.customradio a.btn.btn-primary.btn-sm.notActive {
    padding: 9px 20px;
}

a.btn.btn-primary.btn-sm.active {
    color: #fff;
}

/*.form-group.clearfix.business-check label {
    font-size: 12px;
}*/

.dollar-wraper label.btn.btn-primary {
                            padding: 6px 5px;
                            font-size: 9px;
                            margin-right: 3px;
                        }   

.dollar-wraper .btn .badge {
                            margin-left: -6px;
                        } 
.badgebox
{
    opacity: 0;
}

.badgebox + .badge
{
    /* Move the check mark away when unchecked */
    text-indent: -999999px;
    /* Makes the badge's width stay the same checked and unchecked */
    width: 20px;
}

.badgebox:focus + .badge
{
    /* Set something to make the badge looks focused */
    /* This really depends on the application, in my case it was: */
    
    /* Adding a light border */
    box-shadow: inset 0px 0px 5px;
    /* Taking the difference out of the padding */
}

.badgebox:checked + .badge
{
    /* Move the check mark back when checked */
    text-indent: 0;
}

</style>
@endpush
@push('js')
  <script src="{{ asset('/admin/assets/js/inputmask.js') }}"></script>
  <script src="{{ asset('/admin/assets/js/jquery.inputmask.js') }}"></script>
  <script src="{{ asset('/admin/assets/js/autoNumeric.js') }}"></script>
  <script src="{{ asset('/admin/assets/js/form-mask.js') }}"></script>
  <script src="{{ asset('/js/select2.full.min.js') }}"></script>


  <script type="text/javascript">
    $('textarea.my-editor').ckeditor({
        filebrowserImageBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Images',
        filebrowserImageUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Images&_token={{csrf_token()}}',
        filebrowserBrowseUrl: '{{ url("/public") }}/laravel-filemanager?type=Files',
        filebrowserUploadUrl: '{{ url("/public") }}/laravel-filemanager/upload?type=Files&_token={{csrf_token()}}'
    });
    $(document).ready(function(){
      $('body').on('click','#change_cv',function(e){
        e.preventDefault();
        $('#already_cv').hide();
        $('#chng_cv').show();
      });
    });
    $('.my-select').select2();
    //$('#my').select2();
    $('#date1').datepicker({
        icons: {
            time: "icofont icofont-clock-time",
            date: "icofont icofont-ui-calendar",
            up: "icofont icofont-rounded-up",
            down: "icofont icofont-rounded-down",
            next: "icofont icofont-rounded-right",
            previous: "icofont icofont-rounded-left"
        }
    });
  </script>


    <script>
      
        $(document).ready(function() {

          jQuery('#phone').keyup(function () { 
                     this.value = this.value.replace(/[^0-9\.]/g,'');
                 });
           $('#phone').attr('maxlength', 15);


          
          var navListItems = $('ul.setup-panel li a'),
              allWells = $('.setup-content');

          allWells.hide();

          navListItems.click(function(e)
          {
              e.preventDefault();
              var $target = $($(this).attr('href')),
                  $item = $(this).closest('li');
              
              if (!$item.hasClass('disabled')) {
                  navListItems.closest('li').removeClass('active');
                  $item.addClass('active');
                  allWells.hide();
                  $target.show();
              }
          });
          
          $('ul.setup-panel li.active a').trigger('click');
          
          // DEMO ONLY //
            
          var  current_active = $("ul.setup-panel li.active");
            
          $('#activate-step').on('click', function(e) {

              // validation code here 
              function validateEmail($email) {
               var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
               return emailReg.test( $email );
             }

             

              var first_name  = jQuery('#first_name').val();
              var last_name   = jQuery('#last_name').val();
              var email       = jQuery('#email').val();
              var phone       = jQuery('#phone').val();

              if ( first_name == '' ) {
                 alert('First name can not be empty');
                 return false;
              } else if( last_name == '' ) {
                  alert('Last name can not be empty');
                  return false;
              } else if( email == '' ) {
                  alert('Email address can not be empty');
                  return false;
              }else if( !validateEmail(email) ) {
                  alert('Please provide a valid email address');
                  return false;
              } else if( phone == '' ) {
                  alert('Phone number can not be empty');
                  return false;
              } else {
                  current_active = $("ul.setup-panel li.active");
                  current_active_id=current_active.data("id");
                
                  $('ul.setup-panel li:eq('+current_active_id+')').removeClass('disabled');
                  $('ul.setup-panel li a[href="#step-'+(current_active_id+1)+'"]').trigger('click');
              }

             
          })
              $('#back-step').on('click', function(e) {
                  current_active = $("ul.setup-panel li.active");
                  current_active_id=current_active.data("id");
                  
              $('ul.setup-panel li a[href="#step-'+(current_active_id-1)+'"]').trigger('click');
             
          })    
      });

    </script>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script>
        (function($){
            jQuery(document).ready(function(){
                jQuery('#add-file').click(function(){
                    var html = ''
                     html = '<div class="alert alert-info clearfix custom-alert" role="alert">'+
                                '<button type="button" class="close" data-dismiss="alert" aria-label="Close">'+
                                    '<i class="btn btn-danger remove-file pull-right"><i class="fa fa-minus" aria-hidden="true"></i></i>'+
                                '</button>';
                    html += '<div class=""><div class="col-md-4">'+
                              '<select name="degree[]" id="" class="form-control">'+
                                  '<option value="1">Masters In</option>'+
                                  '<option value="2">Bachelor In</option>'+
                                  '<option value="3">Any Other Degree</option>'+
                              '</select>'+
                            '</div>';
                    html += '<div class="col-md-4"><input type="text" name="university[]" id="alt_text"'+
                            'class="form-control" placeholder="University"></div><div class="col-md-2"><input type="number" name="program_duration[]" value="" min="0" step="1" id="order_by" class="form-control" placeholder="Duration"></div></div>';
                    html += '</div>';

                jQuery('#multi-append').append(html);
                });
            });
        }(jQuery));


        (function($){
            jQuery(document).ready(function(){

              $('#radioBtn a').on('click', function(){
                  var sel = $(this).data('title');
                  var tog = $(this).data('toggle');
                  $('#'+tog).prop('value', sel);
                  
                  $('a[data-toggle="'+tog+'"]').not('[data-title="'+sel+'"]').removeClass('active').addClass('notActive');
                  $('a[data-toggle="'+tog+'"][data-title="'+sel+'"]').removeClass('notActive').addClass('active');
              });

              $('.ielts').click(function() {
                 var ieltsControl = $(this).data('title');
                 if ( ieltsControl == 0 ) {
                      $('#iltes-area').slideUp();
                 } else {
                      $('#iltes-area').slideDown();
                 }
              });

              $('.shar_permain').click(function() {
                 var sharControl = $(this).data('title');
                 if ( sharControl == 0 ) {
                      $('#share_details').slideUp();
                 } else {
                      $('#share_details').slideDown();
                 }
              });

              $('.shar_persub').click(function() {
                 var sharControl = $(this).data('title');
                 if ( sharControl == 0 ) {
                      $('#share_detailssub').slideUp();
                 } else {
                      $('#share_detailssub').slideDown();
                 }
              });           



              var i = 1;
                jQuery('#add-business').click(function(){
                  i++;
                  var html = ''
                      html = '<div class="alert alert-info clearfix custom-alert" role="alert">'+
                                '<button type="button" class="close" data-dismiss="alert" aria-label="Close" style="margin-right:16px">'+
                                    '<i class="btn btn-danger remove-file pull-right"><i class="fa fa-minus" aria-hidden="true"></i></i>'+
                                '</button>';
                      html += '<div class="col-md-3">'+
                              '<select name="degree[]" id="year'+i+'" class="form-control">'+
                                  '<option value="2014 - 15">2014 - 15 (July to June)</option>'+
                                  '<option value="2015 - 16">2015 - 16 (July to June)</option>'+
                                  '<option value="2016 - 17">2016 - 17 (July to June)</option>'+
                                  '<option value="2017 - 18">2017 - 18 (July to June)</option>'+
                              '</select>'+
                            '</div>';


                      html += '<div class="col-md-8">';
                      html += '<div class="row">';


                      html += '<div class="dollar-wraper">'+
                                '<label for="finance'+i+'" class="btn btn-primary">AUD 500 000 <input type="radio" name="finance['+i+']" id="finance'+i+'" class="badgebox" value="AUD 500 000"><span class="badge">&check;</span></label>'+


                                    '<label for="finance1'+i+'" class="btn btn-primary">AUD 1 Million <input type="radio" name="finance['+i+']" id="finance1'+i+'" class="badgebox" value="AUD 1 Million"><span class="badge">&check;</span></label>'+

                                    '<label for="finance2'+i+'" class="btn btn-primary">AUD 1.5 Million <input type="radio" name="finance['+i+']" id="finance2'+i+'" class="badgebox" value="AUD 1.5 Million"><span class="badge">&check;</span></label>'+

                                    '<label for="finance3'+i+'" class="btn btn-primary">AUD 2 Million <input type="radio" name="finance['+i+']" id="finance3'+i+'" class="badgebox" value="AUD 2 Million"><span class="badge">&check;</span></label>'+

                                    '<label for="finance4'+i+'" class="btn btn-primary">AUD 3 Million Or Over <input type="radio" name="finance['+i+']" id="finance4'+i+'" class="badgebox" value="AUD 3 Million Or Over"><span class="badge">&check;</span></label>'+
                                '</div>';
                    html += '</div>';
                    html += '</div>';


                jQuery('#multi-business').append(html);
                });


                // For Secondary Business
                var ii = 1;
                  jQuery('#add-secondarybusiness').click(function(){
                    ii++;
                    var html = ''
                        html = '<div class="alert alert-info clearfix custom-alert" role="alert">'+
                                  '<button type="button" class="close" data-dismiss="alert" aria-label="Close" style="margin-right:16px">'+
                                      '<i class="btn btn-danger remove-file pull-right"><i class="fa fa-minus" aria-hidden="true"></i></i>'+
                                  '</button>';
                        html += '<div class="col-md-3">'+
                                '<select name="degree[]" id="year'+ii+'" class="form-control">'+
                                    '<option value="2014 - 15">2014 - 15 (July to June)</option>'+
                                    '<option value="2015 - 16">2015 - 16 (July to June)</option>'+
                                    '<option value="2016 - 17">2016 - 17 (July to June)</option>'+
                                    '<option value="2017 - 18">2017 - 18 (July to June)</option>'+
                                '</select>'+
                              '</div>';


                        html += '<div class="col-md-8">';
                        html += '<div class="row">';


                        html += '<div class="dollar-wraper">'+
                                  '<label for="finance_sub'+ii+'" class="btn btn-primary">AUD 500 000 <input type="radio" name="finance_sub['+ii+']" id="finance_sub'+ii+'" class="badgebox" value="AUD 500 000"><span class="badge">&check;</span></label>'+

                                      '<label for="finance_sub1'+ii+'" class="btn btn-primary">AUD 1 Million <input type="radio" name="finance_sub['+ii+']" id="finance_sub1'+ii+'" class="badgebox" value="AUD 1 Million"><span class="badge">&check;</span></label>'+

                                      '<label for="finance_sub2'+ii+'" class="btn btn-primary">AUD 1.5 Million <input type="radio" name="finance_sub['+ii+']" id="finance_sub2'+ii+'" class="badgebox" value="AUD 1.5 Million"><span class="badge">&check;</span></label>'+

                                      '<label for="finance_sub3'+ii+'" class="btn btn-primary">AUD 2 Million <input type="radio" name="finance_sub['+ii+']" id="finance_sub3'+ii+'" class="badgebox" value="AUD 2 Million"><span class="badge">&check;</span></label>'+

                                      '<label for="finance_sub4'+ii+'" class="btn btn-primary">AUD 3 Million Or Over <input type="radio" name="finance_sub['+ii+']" id="finance_sub4'+ii+'" class="badgebox" value="AUD 3 Million Or Over"><span class="badge">&check;</span></label>'+
                                  '</div>';
                       
                      html += '</div>';
                      html += '</div>';

                  jQuery('#multi-secondarybusiness').append(html);
                  });


            });


        

          
    
        }(jQuery));

  $( "#rkdate" ).datepicker({
      dateFormat : 'dd/mm/yy',
      changeMonth : true,
      changeYear : true,
      yearRange: '-100y:c+nn',
      maxDate: '-1d'
  });
    </script><!-- Right Sidebar -->
  @endpush
@endsection
@extends('admin.layout.master')
 
@section('content')
<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="{{ asset('/css/select2.min.css') }}">
<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('/vendor/unisharp/laravel-ckeditor/adapters/jquery.js') }}"></script>
<!-- Bootstrap Date-Picker css -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<!--<link rel="stylesheet" href="{{ asset('/admin/assets/css/bootstrap-datetimepicker.css') }}" />-->
<link rel="stylesheet" href="{{ asset('/admin/assets/css/bootstrap-tagsinput.css') }}" />
<script src="{{ asset('/admin/assets/js/moment-with-locales.min.js') }}"></script>

<!-- Bootstrap Datepicker js -->
<!--<script type="text/javascript" src="{{ asset('/admin/assets/js/bootstrap-datepicker.min.js') }}"></script>-->
<script src="{{ asset('/admin/assets/js/bootstrap-datetimepicker.min.js') }}"></script>
<script src="{{ asset('/admin/assets/js/bootstrap-tagsinput.js') }}"></script>
<div class="tab-list">
<div class="tab-list">
   <!-- Row Starts -->
   	<div class="row">
      	<div class="col-lg-12 p-0">
         	<div class="main-header" style="margin-top: 0px;">
            	<h4>{{ Auth::user()->name ?? 'Revinr CRM' }}</h4>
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
                     		<a href="{{ url('crm/lead-edit') }}/{{ $lead->id }}">
                        		<span class="icofont icofont-double-right"> </span> 
                        		{{ $page_name }}
                     		</a>
                  		</li>
                      <li>
                        <a href="{{ url('crm/lead-details') }}/{{ $lead->slug }}">
                            <span class="icofont icofont-double-right"> </span> 
                            {{ $lead->first_name  ?? ''}} {{ $lead->last_name ?? ''}}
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
                                    <li data-id="1" class="active col-md-3"><a href="#step-1" class="steper_action">
                                        <h4 class="list-group-item-heading"> <i class="fa fa-address-book-o" aria-hidden="true"></i>Basic Info</h4>
                                    </a></li>
                                    <li data-id="2" class="col-md-5"><a href="#step-2" class="steper_action">
                                        <h4 class="list-group-item-heading"> <i class="fa fa-graduation-cap" aria-hidden="true"></i> Academic/Employment Info</h4>
                                    </a></li> 
                                     <li data-id="3" class="col-md-4"><a href="#step-3" class="steper_action">{{-- disabled --}}
                                        <h4 class="list-group-item-heading"> <i class="fa fa-briefcase" aria-hidden="true"></i> Business Info</h4>
                                    </a></li> 
                                </ul>
                            </div>
                      </div>
                        <div class="row setup-content" id="step-1"> 
                          <div class="col-xs-12">
                              <div class="col-md-12 well">
                                <span class="badge badge-info heading-title p-5">Pesonal Info</span>
                                <hr>
                                <div class="col-md-4">
                                  <div class="form-group">
                                    <label>Title </label> 
                                    <select name="title" id="title" class="form-control">
                                      <option value="">Choose a title</option>
                                      <option value="Mr" @if($lead->title == 'Mr') selected="selected" @endif>Mr.</option>
                                      <option value="Mrs." @if($lead->title == 'Mrs.') selected="selected" @endif>Mrs</option>
                                      <option value="Miss" @if($lead->title == 'Miss') selected="selected" @endif>Miss</option>
                                    </select> 
                                  </div> 
                                </div> 
                                <div class="col-md-4">
                                  <div class="form-group">
                                    <label for="">First Name *</label>
                                     <input type="text" name="first_name" id="first_name" class="form-control" required="required" value="{{ $lead->first_name }}">
                                  </div>
                                </div> 
                                <div class="col-md-4">
                                  <div class="form-group">
                                    <label for="">Last Name</label>
                                     <input type="text" name="last_name" id="last_name" value="{{ $lead->last_name }}" class="form-control">
                                  </div>
                                </div> 
                                <div class="clearfix"></div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                      <label for="">Email Address *</label>
                                       <input type="email" name="email" class="form-control" required="required" value="{{ $lead->email }}" id="email">
                                    </div>
                                </div>  
                                <div class="col-md-4 form-group">
                                      <label for="">Contact Number *</label>
                                      <select name="mobile_country_code" id="mobile_country_code" class="form-control" required>
                                        <option data-countrycode="GB" value="44" @if($lead->mobile_country_code=='44'){{ "selected" }}@endif>UK (+44)</option>
                                        <option data-countrycode="US" value="1"  @if($lead->mobile_country_code=='1'){{ "selected" }}@endif>USA (+1)</option>
                                        <option data-countrycode="FR" value="33"  @if($lead->mobile_country_code=='33'){{ "selected" }}@endif>France (+33)</option>
                                        <optgroup label="Other countries">
                                          <option data-countrycode="DZ" value="213"  @if($lead->mobile_country_code=='213'){{ "selected" }}@endif>Algeria (+213)</option>
                                          <option data-countrycode="AD" value="376"  @if($lead->mobile_country_code=='376'){{ "selected" }}@endif>Andorra (+376)</option>
                                          <option data-countrycode="AO" value="244"  @if($lead->mobile_country_code=='244'){{ "selected" }}@endif>Angola (+244)</option>
                                          <option data-countrycode="AI" value="1264"  @if($lead->mobile_country_code=='1264'){{ "selected" }}@endif>Anguilla (+1264)</option>
                                          <option data-countrycode="AG" value="1268"  @if($lead->mobile_country_code=='1268'){{ "selected" }}@endif>Antigua &amp; Barbuda (+1268)</option>
                                          <option data-countrycode="AR" value="54"  @if($lead->mobile_country_code=='54'){{ "selected" }}@endif>Argentina (+54)</option>
                                          <option data-countrycode="AM" value="374"  @if($lead->mobile_country_code=='374'){{ "selected" }}@endif>Armenia (+374)</option>
                                          <option data-countrycode="AW" value="297" @if($lead->mobile_country_code=='297'){{ "selected" }}@endif>Aruba (+297)</option>
                                          <option data-countrycode="AU" value="61" @if($lead->mobile_country_code=='61'){{ "selected" }}@endif>Australia (+61)</option>
                                          <option data-countrycode="AT" value="43" @if($lead->mobile_country_code=='43'){{ "selected" }}@endif>Austria (+43)</option>
                                          <option data-countrycode="AZ" value="994" @if($lead->mobile_country_code=='994'){{ "selected" }}@endif>Azerbaijan (+994)</option>
                                          <option data-countrycode="BS" value="1242" @if($lead->mobile_country_code=='1242'){{ "selected" }}@endif>Bahamas (+1242)</option>
                                          <option data-countrycode="BH" value="973" @if($lead->mobile_country_code=='973'){{ "selected" }}@endif>Bahrain (+973)</option>
                                          
                                          <option data-countrycode="BD" value="880"  @if($lead->mobile_country_code=='880' || $lead->mobile_country_code== NULL){{ "selected" }}@endif>Bangladesh (+880)</option>
                                          
                                          <option data-countrycode="BB" value="1246"  @if($lead->mobile_country_code=='1246'){{ "selected" }}@endif>Barbados (+1246)</option>
                                          <option data-countrycode="BY" value="375"  @if($lead->mobile_country_code=='375'){{ "selected" }}@endif>Belarus (+375)</option>
                                          <option data-countrycode="BE" value="32"  @if($lead->mobile_country_code=='32'){{ "selected" }}@endif>Belgium (+32)</option>
                                          <option data-countrycode="BZ" value="501"  @if($lead->mobile_country_code=='501'){{ "selected" }}@endif>Belize (+501)</option>
                                          <option data-countrycode="BJ" value="229"  @if($lead->mobile_country_code=='229'){{ "selected" }}@endif>Benin (+229)</option>
                                          <option data-countrycode="BM" value="1441"  @if($lead->mobile_country_code=='1441'){{ "selected" }}@endif>Bermuda (+1441)</option>
                                          <option data-countrycode="BT" value="975"  @if($lead->mobile_country_code=='975'){{ "selected" }}@endif>Bhutan (+975)</option>
                                          <option data-countrycode="BO" value="591"  @if($lead->mobile_country_code=='591'){{ "selected" }}@endif>Bolivia (+591)</option>
                                          <option data-countrycode="BA" value="387"  @if($lead->mobile_country_code=='387'){{ "selected" }}@endif>Bosnia Herzegovina (+387)</option>
                                          <option data-countrycode="BW" value="267"  @if($lead->mobile_country_code=='267'){{ "selected" }}@endif>Botswana (+267)</option>
                                          <option data-countrycode="BR" value="55"  @if($lead->mobile_country_code=='55'){{ "selected" }}@endif>Brazil (+55)</option>
                                          <option data-countrycode="BN" value="673"  @if($lead->mobile_country_code=='673'){{ "selected" }}@endif>Brunei (+673)</option>
                                          <option data-countrycode="BG" value="359"  @if($lead->mobile_country_code=='359'){{ "selected" }}@endif>Bulgaria (+359)</option>
                                          <option data-countrycode="BF" value="226"  @if($lead->mobile_country_code=='226'){{ "selected" }}@endif>Burkina Faso (+226)</option>
                                          <option data-countrycode="BI" value="257"  @if($lead->mobile_country_code=='257'){{ "selected" }}@endif>Burundi (+257)</option>
                                          <option data-countrycode="KH" value="855"  @if($lead->mobile_country_code=='855'){{ "selected" }}@endif>Cambodia (+855)</option>
                                          <option data-countrycode="CM" value="237"  @if($lead->mobile_country_code=='237'){{ "selected" }}@endif>Cameroon (+237)</option>
                                          <option data-countrycode="CA" value="1"  @if($lead->mobile_country_code=='1'){{ "selected" }}@endif>Canada (+1)</option>
                                          <option data-countrycode="CV" value="238"  @if($lead->mobile_country_code=='238'){{ "selected" }}@endif>Cape Verde Islands (+238)</option>
                                          <option data-countrycode="KY" value="1345"  @if($lead->mobile_country_code=='1345'){{ "selected" }}@endif>Cayman Islands (+1345)</option>
                                          <option data-countrycode="CF" value="236"  @if($lead->mobile_country_code=='236'){{ "selected" }}@endif>Central African Republic (+236)</option>
                                          <option data-countrycode="CL" value="56"  @if($lead->mobile_country_code=='56'){{ "selected" }}@endif>Chile (+56)</option>
                                          <option data-countrycode="CN" value="86"  @if($lead->mobile_country_code=='86'){{ "selected" }}@endif>China (+86)</option>
                                          <option data-countrycode="CO" value="57"  @if($lead->mobile_country_code=='57'){{ "selected" }}@endif>Colombia (+57)</option>
                                          <option data-countrycode="KM" value="269"  @if($lead->mobile_country_code=='269'){{ "selected" }}@endif>Comoros (+269)</option>
                                          <option data-countrycode="CG" value="242"  @if($lead->mobile_country_code=='242'){{ "selected" }}@endif>Congo (+242)</option>
                                          <option data-countrycode="CK" value="682"  @if($lead->mobile_country_code=='682'){{ "selected" }}@endif>Cook Islands (+682)</option>
                                          <option data-countrycode="CR" value="506"  @if($lead->mobile_country_code=='506'){{ "selected" }}@endif>Costa Rica (+506)</option>
                                          <option data-countrycode="HR" value="385"  @if($lead->mobile_country_code=='385'){{ "selected" }}@endif>Croatia (+385)</option>
                                          <option data-countrycode="CU" value="53"  @if($lead->mobile_country_code=='53'){{ "selected" }}@endif>Cuba (+53)</option>
                                          <option data-countrycode="CY" value="90392"  @if($lead->mobile_country_code=='90392'){{ "selected" }}@endif>Cyprus North (+90392)</option>
                                          <option data-countrycode="CY" value="357"  @if($lead->mobile_country_code=='357'){{ "selected" }}@endif>Cyprus South (+357)</option>
                                          <option data-countrycode="CZ" value="42"  @if($lead->mobile_country_code=='42'){{ "selected" }}@endif>Czech Republic (+42)</option>
                                          <option data-countrycode="DK" value="45"  @if($lead->mobile_country_code=='45'){{ "selected" }}@endif>Denmark (+45)</option>
                                          <option data-countrycode="DJ" value="253"  @if($lead->mobile_country_code=='253'){{ "selected" }}@endif>Djibouti (+253)</option>
                                          <option data-countrycode="DM" value="1809"  @if($lead->mobile_country_code=='1809'){{ "selected" }}@endif>Dominica (+1809)</option>
                                          <option data-countrycode="DO" value="1809"  @if($lead->mobile_country_code=='1809'){{ "selected" }}@endif>Dominican Republic (+1809)</option>
                                          <option data-countrycode="EC" value="593"  @if($lead->mobile_country_code=='593'){{ "selected" }}@endif>Ecuador (+593)</option>
                                          <option data-countrycode="EG" value="20"  @if($lead->mobile_country_code=='20'){{ "selected" }}@endif>Egypt (+20)</option>
                                          <option data-countrycode="SV" value="503"  @if($lead->mobile_country_code=='503'){{ "selected" }}@endif>El Salvador (+503)</option>
                                          <option data-countrycode="GQ" value="240"  @if($lead->mobile_country_code=='240'){{ "selected" }}@endif>Equatorial Guinea (+240)</option>
                                          <option data-countrycode="ER" value="291"  @if($lead->mobile_country_code=='291'){{ "selected" }}@endif>Eritrea (+291)</option>
                                          <option data-countrycode="EE" value="372"  @if($lead->mobile_country_code=='372'){{ "selected" }}@endif>Estonia (+372)</option>
                                          <option data-countrycode="ET" value="251"  @if($lead->mobile_country_code=='251'){{ "selected" }}@endif>Ethiopia (+251)</option>
                                          <option data-countrycode="FK" value="500"  @if($lead->mobile_country_code=='500'){{ "selected" }}@endif>Falkland Islands (+500)</option>
                                          <option data-countrycode="FO" value="298"  @if($lead->mobile_country_code=='298'){{ "selected" }}@endif>Faroe Islands (+298)</option>
                                          <option data-countrycode="FJ" value="679"  @if($lead->mobile_country_code=='679'){{ "selected" }}@endif>Fiji (+679)</option>
                                          <option data-countrycode="FI" value="358"  @if($lead->mobile_country_code=='358'){{ "selected" }}@endif>Finland (+358)</option>
                                          <!-- <option data-countryCode="FR" value="33">France (+33)</option> -->
                                          <option data-countrycode="GF" value="594"  @if($lead->mobile_country_code=='594'){{ "selected" }}@endif>French Guiana (+594)</option>
                                          <option data-countrycode="PF" value="689"  @if($lead->mobile_country_code=='689'){{ "selected" }}@endif>French Polynesia (+689)</option>
                                          <option data-countrycode="GA" value="241"  @if($lead->mobile_country_code=='241'){{ "selected" }}@endif>Gabon (+241)</option>
                                          <option data-countrycode="GM" value="220"  @if($lead->mobile_country_code=='220'){{ "selected" }}@endif>Gambia (+220)</option>
                                          <option data-countrycode="GE" value="7880"  @if($lead->mobile_country_code=='7880'){{ "selected" }}@endif>Georgia (+7880)</option>
                                          <option data-countrycode="DE" value="49"  @if($lead->mobile_country_code=='49'){{ "selected" }}@endif>Germany (+49)</option>
                                          <option data-countrycode="GH" value="233"  @if($lead->mobile_country_code=='233'){{ "selected" }}@endif>Ghana (+233)</option>
                                          <option data-countrycode="GI" value="350"  @if($lead->mobile_country_code=='350'){{ "selected" }}@endif>Gibraltar (+350)</option>
                                          <option data-countrycode="GR" value="30"  @if($lead->mobile_country_code=='30'){{ "selected" }}@endif>Greece (+30)</option>
                                          <option data-countrycode="GL" value="299"  @if($lead->mobile_country_code=='299'){{ "selected" }}@endif>Greenland (+299)</option>
                                          <option data-countrycode="GD" value="1473"  @if($lead->mobile_country_code=='1473'){{ "selected" }}@endif>Grenada (+1473)</option>
                                          <option data-countrycode="GP" value="590"  @if($lead->mobile_country_code=='590'){{ "selected" }}@endif>Guadeloupe (+590)</option>
                                          <option data-countrycode="GU" value="671"  @if($lead->mobile_country_code=='671'){{ "selected" }}@endif>Guam (+671)</option>
                                          <option data-countrycode="GT" value="502"  @if($lead->mobile_country_code=='502'){{ "selected" }}@endif>Guatemala (+502)</option>
                                          <option data-countrycode="GN" value="224"  @if($lead->mobile_country_code=='224'){{ "selected" }}@endif>Guinea (+224)</option>
                                          <option data-countrycode="GW" value="245"  @if($lead->mobile_country_code=='245'){{ "selected" }}@endif>Guinea - Bissau (+245)</option>
                                          <option data-countrycode="GY" value="592"  @if($lead->mobile_country_code=='592'){{ "selected" }}@endif>Guyana (+592)</option>
                                          <option data-countrycode="HT" value="509"  @if($lead->mobile_country_code=='509'){{ "selected" }}@endif>Haiti (+509)</option>
                                          <option data-countrycode="HN" value="504"  @if($lead->mobile_country_code=='504'){{ "selected" }}@endif>Honduras (+504)</option>
                                          <option data-countrycode="HK" value="852"  @if($lead->mobile_country_code=='852'){{ "selected" }}@endif>Hong Kong (+852)</option>
                                          <option data-countrycode="HU" value="36"  @if($lead->mobile_country_code=='36'){{ "selected" }}@endif>Hungary (+36)</option>
                                          <option data-countrycode="IS" value="354"  @if($lead->mobile_country_code=='354'){{ "selected" }}@endif>Iceland (+354)</option>
                                          <option data-countrycode="IN" value="91"  @if($lead->mobile_country_code=='91'){{ "selected" }}@endif>India (+91)</option>
                                          <option data-countrycode="ID" value="62"  @if($lead->mobile_country_code=='62'){{ "selected" }}@endif>Indonesia (+62)</option>
                                          <option data-countrycode="IR" value="98"  @if($lead->mobile_country_code=='98'){{ "selected" }}@endif>Iran (+98)</option>
                                          <option data-countrycode="IQ" value="964"  @if($lead->mobile_country_code=='964'){{ "selected" }}@endif>Iraq (+964)</option>
                                          <option data-countrycode="IE" value="353"  @if($lead->mobile_country_code=='353'){{ "selected" }}@endif>Ireland (+353)</option>
                                          <option data-countrycode="IL" value="972"  @if($lead->mobile_country_code=='972'){{ "selected" }}@endif>Israel (+972)</option>
                                          <option data-countrycode="IT" value="39"  @if($lead->mobile_country_code=='39'){{ "selected" }}@endif>Italy (+39)</option>
                                          <option data-countrycode="JM" value="1876"  @if($lead->mobile_country_code=='1876'){{ "selected" }}@endif>Jamaica (+1876)</option>
                                          <option data-countrycode="JP" value="81"  @if($lead->mobile_country_code=='81'){{ "selected" }}@endif>Japan (+81)</option>
                                          <option data-countrycode="JO" value="962" @if($lead->mobile_country_code=='962'){{ "selected" }}@endif>Jordan (+962)</option>
                                          <option data-countrycode="KZ" value="7" @if($lead->mobile_country_code=='7'){{ "selected" }}@endif>Kazakhstan (+7)</option>
                                          <option data-countrycode="KE" value="254" @if($lead->mobile_country_code=='254'){{ "selected" }}@endif>Kenya (+254)</option>
                                          <option data-countrycode="KI" value="686" @if($lead->mobile_country_code=='686'){{ "selected" }}@endif>Kiribati (+686)</option>
                                          <option data-countrycode="KP" value="850" @if($lead->mobile_country_code=='850'){{ "selected" }}@endif>Korea North (+850)</option>
                                          <option data-countrycode="KR" value="82" @if($lead->mobile_country_code=='82'){{ "selected" }}@endif>Korea South (+82)</option>
                                          <option data-countrycode="KW" value="965" @if($lead->mobile_country_code=='965'){{ "selected" }}@endif>Kuwait (+965)</option>
                                          <option data-countrycode="KG" value="996" @if($lead->mobile_country_code=='996'){{ "selected" }}@endif>Kyrgyzstan (+996)</option>
                                          <option data-countrycode="LA" value="856" @if($lead->mobile_country_code=='856'){{ "selected" }}@endif>Laos (+856)</option>
                                          <option data-countrycode="LV" value="371" @if($lead->mobile_country_code=='371'){{ "selected" }}@endif>Latvia (+371)</option>
                                          <option data-countrycode="LB" value="961" @if($lead->mobile_country_code=='961'){{ "selected" }}@endif>Lebanon (+961)</option>
                                          <option data-countrycode="LS" value="266" @if($lead->mobile_country_code=='266'){{ "selected" }}@endif>Lesotho (+266)</option>
                                          <option data-countrycode="LR" value="231" @if($lead->mobile_country_code=='231'){{ "selected" }}@endif>Liberia (+231)</option>
                                          <option data-countrycode="LY" value="218" @if($lead->mobile_country_code=='218'){{ "selected" }}@endif>Libya (+218)</option>
                                          <option data-countrycode="LI" value="417" @if($lead->mobile_country_code=='417'){{ "selected" }}@endif>Liechtenstein (+417)</option>
                                          <option data-countrycode="LT" value="370" @if($lead->mobile_country_code=='370'){{ "selected" }}@endif>Lithuania (+370)</option>
                                          <option data-countrycode="LU" value="352" @if($lead->mobile_country_code=='352'){{ "selected" }}@endif>Luxembourg (+352)</option>
                                          <option data-countrycode="MO" value="853" @if($lead->mobile_country_code=='853'){{ "selected" }}@endif>Macao (+853)</option>
                                          <option data-countrycode="MK" value="389" @if($lead->mobile_country_code=='389'){{ "selected" }}@endif>Macedonia (+389)</option>
                                          <option data-countrycode="MG" value="261" @if($lead->mobile_country_code=='261'){{ "selected" }}@endif>Madagascar (+261)</option>
                                          <option data-countrycode="MW" value="265" @if($lead->mobile_country_code=='265'){{ "selected" }}@endif>Malawi (+265)</option>
                                          <option data-countrycode="MY" value="60" @if($lead->mobile_country_code=='60'){{ "selected" }}@endif>Malaysia (+60)</option>
                                          <option data-countrycode="MV" value="960" @if($lead->mobile_country_code=='960'){{ "selected" }}@endif>Maldives (+960)</option>
                                          <option data-countrycode="ML" value="223" @if($lead->mobile_country_code=='223'){{ "selected" }}@endif>Mali (+223)</option>
                                          <option data-countrycode="MT" value="356" @if($lead->mobile_country_code=='356'){{ "selected" }}@endif>Malta (+356)</option>
                                          <option data-countrycode="MH" value="692" @if($lead->mobile_country_code=='692'){{ "selected" }}@endif>Marshall Islands (+692)</option>
                                          <option data-countrycode="MQ" value="596" @if($lead->mobile_country_code=='596'){{ "selected" }}@endif>Martinique (+596)</option>
                                          <option data-countrycode="MR" value="222" @if($lead->mobile_country_code=='222'){{ "selected" }}@endif>Mauritania (+222)</option>
                                          <option data-countrycode="YT" value="269" @if($lead->mobile_country_code=='269'){{ "selected" }}@endif>Mayotte (+269)</option>
                                          <option data-countrycode="MX" value="52" @if($lead->mobile_country_code=='52'){{ "selected" }}@endif>Mexico (+52)</option>
                                          <option data-countrycode="FM" value="691" @if($lead->mobile_country_code=='691'){{ "selected" }}@endif>Micronesia (+691)</option>
                                          <option data-countrycode="MD" value="373" @if($lead->mobile_country_code=='373'){{ "selected" }}@endif>Moldova (+373)</option>
                                          <option data-countrycode="MC" value="377" @if($lead->mobile_country_code=='377'){{ "selected" }}@endif>Monaco (+377)</option>
                                          <option data-countrycode="MN" value="976" @if($lead->mobile_country_code=='976'){{ "selected" }}@endif>Mongolia (+976)</option>
                                          <option data-countrycode="MS" value="1664" @if($lead->mobile_country_code=='1664'){{ "selected" }}@endif>Montserrat (+1664)</option>
                                          <option data-countrycode="MA" value="212" @if($lead->mobile_country_code=='212'){{ "selected" }}@endif>Morocco (+212)</option>
                                          <option data-countrycode="MZ" value="258" @if($lead->mobile_country_code=='258'){{ "selected" }}@endif>Mozambique (+258)</option>
                                          <option data-countrycode="MN" value="95" @if($lead->mobile_country_code=='95'){{ "selected" }}@endif>Myanmar (+95)</option>
                                          <option data-countrycode="NA" value="264" @if($lead->mobile_country_code=='264'){{ "selected" }}@endif>Namibia (+264)</option>
                                          <option data-countrycode="NR" value="674" @if($lead->mobile_country_code=='674'){{ "selected" }}@endif>Nauru (+674)</option>
                                          <option data-countrycode="NP" value="977" @if($lead->mobile_country_code=='977'){{ "selected" }}@endif>Nepal (+977)</option>
                                          <option data-countrycode="NL" value="31" @if($lead->mobile_country_code=='31'){{ "selected" }}@endif>Netherlands (+31)</option>
                                          <option data-countrycode="NC" value="687" @if($lead->mobile_country_code=='687'){{ "selected" }}@endif>New Caledonia (+687)</option>
                                          <option data-countrycode="NZ" value="64" @if($lead->mobile_country_code=='64'){{ "selected" }}@endif>New Zealand (+64)</option>
                                          <option data-countrycode="NI" value="505" @if($lead->mobile_country_code=='505'){{ "selected" }}@endif>Nicaragua (+505)</option>
                                          <option data-countrycode="NE" value="227" @if($lead->mobile_country_code=='227'){{ "selected" }}@endif>Niger (+227)</option>
                                          <option data-countrycode="NG" value="234" @if($lead->mobile_country_code=='234'){{ "selected" }}@endif>Nigeria (+234)</option>
                                          <option data-countrycode="NU" value="683" @if($lead->mobile_country_code=='683'){{ "selected" }}@endif>Niue (+683)</option>
                                          <option data-countrycode="NF" value="672" @if($lead->mobile_country_code=='672'){{ "selected" }}@endif>Norfolk Islands (+672)</option>
                                          <option data-countrycode="NP" value="670" @if($lead->mobile_country_code=='670'){{ "selected" }}@endif>Northern Marianas (+670)</option>
                                          <option data-countrycode="NO" value="47" @if($lead->mobile_country_code=='47'){{ "selected" }}@endif>Norway (+47)</option>
                                          <option data-countrycode="OM" value="968" @if($lead->mobile_country_code=='968'){{ "selected" }}@endif>Oman (+968)</option>
                                          <option data-countrycode="PW" value="680" @if($lead->mobile_country_code=='680'){{ "selected" }}@endif>Palau (+680)</option>
                                          <option data-countrycode="PA" value="507" @if($lead->mobile_country_code=='507'){{ "selected" }}@endif>Panama (+507)</option>
                                          <option data-countrycode="PG" value="675" @if($lead->mobile_country_code=='675'){{ "selected" }}@endif>Papua New Guinea (+675)</option>
                                          <option data-countrycode="PY" value="595" @if($lead->mobile_country_code=='595'){{ "selected" }}@endif>Paraguay (+595)</option>
                                          <option data-countrycode="PE" value="51" @if($lead->mobile_country_code=='51'){{ "selected" }}@endif>Peru (+51)</option>
                                          <option data-countrycode="PH" value="63" @if($lead->mobile_country_code=='63'){{ "selected" }}@endif>Philippines (+63)</option>
                                          <option data-countrycode="PL" value="48" @if($lead->mobile_country_code=='48'){{ "selected" }}@endif>Poland (+48)</option>
                                          <option data-countrycode="PT" value="351" @if($lead->mobile_country_code=='351'){{ "selected" }}@endif>Portugal (+351)</option>
                                          <option data-countrycode="PR" value="1787" @if($lead->mobile_country_code=='1787'){{ "selected" }}@endif>Puerto Rico (+1787)</option>
                                          <option data-countrycode="QA" value="974" @if($lead->mobile_country_code=='974'){{ "selected" }}@endif>Qatar (+974)</option>
                                          <option data-countrycode="RE" value="262" @if($lead->mobile_country_code=='262'){{ "selected" }}@endif>Reunion (+262)</option>
                                          <option data-countrycode="RO" value="40" @if($lead->mobile_country_code=='40'){{ "selected" }}@endif>Romania (+40)</option>
                                          <option data-countrycode="RU" value="7" @if($lead->mobile_country_code=='7'){{ "selected" }}@endif>Russia (+7)</option>
                                          <option data-countrycode="RW" value="250" @if($lead->mobile_country_code=='250'){{ "selected" }}@endif>Rwanda (+250)</option>
                                          <option data-countrycode="SM" value="378" @if($lead->mobile_country_code=='378'){{ "selected" }}@endif>San Marino (+378)</option>
                                          <option data-countrycode="ST" value="239" @if($lead->mobile_country_code=='239'){{ "selected" }}@endif>Sao Tome &amp; Principe (+239)</option>
                                          <option data-countrycode="SA" value="966" @if($lead->mobile_country_code=='966'){{ "selected" }}@endif>Saudi Arabia (+966)</option>
                                          <option data-countrycode="SN" value="221" @if($lead->mobile_country_code=='221'){{ "selected" }}@endif>Senegal (+221)</option>
                                          <option data-countrycode="CS" value="381" @if($lead->mobile_country_code=='381'){{ "selected" }}@endif>Serbia (+381)</option>
                                          <option data-countrycode="SC" value="248" @if($lead->mobile_country_code=='248'){{ "selected" }}@endif>Seychelles (+248)</option>
                                          <option data-countrycode="SL" value="232" @if($lead->mobile_country_code=='232'){{ "selected" }}@endif>Sierra Leone (+232)</option>
                                          <option data-countrycode="SG" value="65" @if($lead->mobile_country_code=='65'){{ "selected" }}@endif>Singapore (+65)</option>
                                          <option data-countrycode="SK" value="421" @if($lead->mobile_country_code=='421'){{ "selected" }}@endif>Slovak Republic (+421)</option>
                                          <option data-countrycode="SI" value="386" @if($lead->mobile_country_code=='386'){{ "selected" }}@endif>Slovenia (+386)</option>
                                          <option data-countrycode="SB" value="677" @if($lead->mobile_country_code=='677'){{ "selected" }}@endif>Solomon Islands (+677)</option>
                                          <option data-countrycode="SO" value="252" @if($lead->mobile_country_code=='252'){{ "selected" }}@endif>Somalia (+252)</option>
                                          <option data-countrycode="ZA" value="27" @if($lead->mobile_country_code=='27'){{ "selected" }}@endif>South Africa (+27)</option>
                                          <option data-countrycode="ES" value="34" @if($lead->mobile_country_code=='34'){{ "selected" }}@endif>Spain (+34)</option>
                                          <option data-countrycode="LK" value="94" @if($lead->mobile_country_code=='94'){{ "selected" }}@endif>Sri Lanka (+94)</option>
                                          <option data-countrycode="SH" value="290" @if($lead->mobile_country_code=='290'){{ "selected" }}@endif>St. Helena (+290)</option>
                                          <option data-countrycode="KN" value="1869" @if($lead->mobile_country_code=='1869'){{ "selected" }}@endif>St. Kitts (+1869)</option>
                                          <option data-countrycode="SC" value="1758" @if($lead->mobile_country_code=='1758'){{ "selected" }}@endif>St. Lucia (+1758)</option>
                                          <option data-countrycode="SD" value="249" @if($lead->mobile_country_code=='249'){{ "selected" }}@endif>Sudan (+249)</option>
                                          <option data-countrycode="SR" value="597" @if($lead->mobile_country_code=='597'){{ "selected" }}@endif>Suriname (+597)</option>
                                          <option data-countrycode="SZ" value="268" @if($lead->mobile_country_code=='268'){{ "selected" }}@endif>Swaziland (+268)</option>
                                          <option data-countrycode="SE" value="46" @if($lead->mobile_country_code=='46'){{ "selected" }}@endif>Sweden (+46)</option>
                                          <option data-countrycode="CH" value="41" @if($lead->mobile_country_code=='41'){{ "selected" }}@endif>Switzerland (+41)</option>
                                          <option data-countrycode="SI" value="963" @if($lead->mobile_country_code=='963'){{ "selected" }}@endif>Syria (+963)</option>
                                          <option data-countrycode="TW" value="886" @if($lead->mobile_country_code=='886'){{ "selected" }}@endif>Taiwan (+886)</option>
                                          <option data-countrycode="TJ" value="7" @if($lead->mobile_country_code=='7'){{ "selected" }}@endif>Tajikstan (+7)</option>
                                          <option data-countrycode="TH" value="66" @if($lead->mobile_country_code=='66'){{ "selected" }}@endif>Thailand (+66)</option>
                                          <option data-countrycode="TG" value="228" @if($lead->mobile_country_code=='228'){{ "selected" }}@endif>Togo (+228)</option>
                                          <option data-countrycode="TO" value="676" @if($lead->mobile_country_code=='676'){{ "selected" }}@endif>Tonga (+676)</option>
                                          <option data-countrycode="TT" value="1868" @if($lead->mobile_country_code=='1868'){{ "selected" }}@endif>Trinidad &amp; Tobago (+1868)</option>
                                          <option data-countrycode="TN" value="216" @if($lead->mobile_country_code=='216'){{ "selected" }}@endif>Tunisia (+216)</option>
                                          <option data-countrycode="TR" value="90" @if($lead->mobile_country_code=='90'){{ "selected" }}@endif>Turkey (+90)</option>
                                          <option data-countrycode="TM" value="7" @if($lead->mobile_country_code=='7'){{ "selected" }}@endif>Turkmenistan (+7)</option>
                                          <option data-countrycode="TM" value="993" @if($lead->mobile_country_code=='993'){{ "selected" }}@endif>Turkmenistan (+993)</option>
                                          <option data-countrycode="TC" value="1649" @if($lead->mobile_country_code=='1649'){{ "selected" }}@endif>Turks &amp; Caicos Islands (+1649)</option>
                                          <option data-countrycode="TV" value="688" @if($lead->mobile_country_code=='688'){{ "selected" }}@endif>Tuvalu (+688)</option>
                                          <option data-countrycode="UG" value="256" @if($lead->mobile_country_code=='256'){{ "selected" }}@endif>Uganda (+256)</option>
                                          <!-- <option data-countryCode="GB" value="44">UK (+44)</option> -->
                                          <option data-countrycode="UA" value="380" @if($lead->mobile_country_code=='380'){{ "selected" }}@endif>Ukraine (+380)</option>
                                          <option data-countrycode="AE" value="971" @if($lead->mobile_country_code=='971'){{ "selected" }}@endif>United Arab Emirates (+971)</option>
                                          <option data-countrycode="UY" value="598" @if($lead->mobile_country_code=='598'){{ "selected" }}@endif>Uruguay (+598)</option>
                                          <!-- <option data-countryCode="US" value="1">USA (+1)</option> -->
                                          <option data-countrycode="UZ" value="7" @if($lead->mobile_country_code=='7'){{ "selected" }}@endif>Uzbekistan (+7)</option>
                                          <option data-countrycode="VU" value="678" @if($lead->mobile_country_code=='678'){{ "selected" }}@endif>Vanuatu (+678)</option>
                                          <option data-countrycode="VA" value="379" @if($lead->mobile_country_code=='379'){{ "selected" }}@endif>Vatican City (+379)</option>
                                          <option data-countrycode="VE" value="58" @if($lead->mobile_country_code=='58'){{ "selected" }}@endif>Venezuela (+58)</option>
                                          <option data-countrycode="VN" value="84" @if($lead->mobile_country_code=='84'){{ "selected" }}@endif>Vietnam (+84)</option>
                                          <option data-countrycode="VG" value="1284" @if($lead->mobile_country_code=='1284'){{ "selected" }}@endif>Virgin Islands - British (+1284)</option>
                                          <option data-countrycode="VI" value="1340" @if($lead->mobile_country_code=='1340'){{ "selected" }}@endif>Virgin Islands - US (+1340)</option>
                                          <option data-countrycode="WF" value="681" @if($lead->mobile_country_code=='681'){{ "selected" }}@endif>Wallis &amp; Futuna (+681)</option>
                                          <option data-countrycode="YE" value="969" @if($lead->mobile_country_code=='969'){{ "selected" }}@endif>Yemen (North)(+969)</option>
                                          <option data-countrycode="YE" value="967" @if($lead->mobile_country_code=='967'){{ "selected" }}@endif>Yemen (South)(+967)</option>
                                          <option data-countrycode="ZM" value="260" @if($lead->mobile_country_code=='260'){{ "selected" }}@endif>Zambia (+260)</option>
                                          <option data-countrycode="ZW" value="263" @if($lead->mobile_country_code=='263'){{ "selected" }}@endif>Zimbabwe (+263)</option>
                                        </optgroup>
                                      </select> 
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                      <label for="">&nbsp;</label>
                                       <input type="text" name="phone" class="form-control" required="required" id="phone" value="{{ $lead->phone }}">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                  <label for="">Age Range{{ $lead->age_range }}</label>
                                  <div class="row">
                                    <div class="col-md-12">
                                      <div class="input-group">
                                            <div id="radioBtn" class="btn-group customradio">
                                                 <a class="btn btn-primary btn-sm @if($lead->age_range=='0-17'){{ "active" }} @else notActive @endif" data-toggle="age_range" data-title="0-17">0-17 (Years)</a>

                                                <a class="btn btn-primary btn-sm @if($lead->age_range=='18-24'){{ "active" }} @else notActive @endif" data-toggle="age_range" data-title="18-24">18-24 (Years)</a>
                                                <a class="btn btn-primary btn-sm @if($lead->age_range=='25-32'){{ "active" }} @else notActive @endif" data-toggle="age_range" data-title="25-32">25-32 (Years)</a>

                                                <a class="btn btn-primary btn-sm @if($lead->age_range=='33-36'){{ "active" }} @else notActive @endif" data-toggle="age_range" data-title="33-36">33-36 (Years)</a>
                                                 <a class="btn btn-primary btn-sm @if($lead->age_range=='37-39'){{ "active" }} @else notActive @endif" data-toggle="age_range" data-title="37-39">37-39 (Years)</a> 

                                                <a class="btn btn-primary btn-sm  @if($lead->age_range=='40-44'){{ "active" }} @else notActive @endif" data-toggle="age_range" data-title="40-44">40-44 (Years)</a>
                                                <a class="btn btn-primary btn-sm @if($lead->age_range=='45-55'){{ "active" }} @else notActive @endif" data-toggle="age_range" data-title="45-55">45-55 (Years)</a>
                                                <a class="btn btn-primary btn-sm @if($lead->age_range=='55+'){{ "active" }} @else notActive @endif" data-toggle="age_range" data-title="55+">55+ (Years)</a>
                                            </div>
                                            <input type="hidden" name="age_range" id="age_range" value="@if( !empty( $lead->age_range )){{ $lead->age_range }} @else {{ 0 }} @endif">
                                      </div> 
                                    </div> 
                                  </div>
                                </div>
                                <div class="clearfix"></div>
                                <br>
                                <div class="col-md-4">
                                  <div class="form-group">
                                    <label style="top:4px;color:#1b8bf9">Date of Birth</label>
                                    <div class="input-group">
                                        <input type="text" name="dob" id="rkdate" class="form-control" placeholder="(DD/MM/YYYY)" value="@if(!empty($lead->dob)){{ date('d/m/Y',strtotime($lead->dob)) }} @else @endif">
                                    </div>
                                  </div>
                                </div>
                                <div class="col-md-4">
                                  <div class="form-group">
                                    <label for="">Nationality *</label>
                                    <select name="country" class="form-control">
                                      <option value="0">Select A Country</option>
                                      @foreach($countries as $country)
                                        <option value="{{ $country->id }}" @if($lead->country==$country->id){{ "selected" }}@endif>{{ $country->country_name }}</option>
                                      @endforeach
                                    </select>
                                  </div>
                                </div> 

                                <div class="col-md-4">
                                  <div class="form-group">
                                    <label for="preferred_state">Preferred States </label>
                                    <select class="form-control" name="preferred_state" id="preferred_state"> 
                                      <option value="">Select A Preferred States</option>
                                      @foreach($preferred_states as $row)
                                      <option value="{{ $row->id }}" @if(@$lead->preferred_state == $row->id) {{'selected'}} @endif>{{ $row->name }}</option> 
                                      @endforeach
                                    </select> 
                                  </div>
                                </div>
                              </div><!--End::Pesonal Info [col-md-12 well]-->  
                          </div><!--End::col-xs-12-->  
                          <div class="clearfix"></div> 
                            <div class="col-xs-12">
                              <div class="col-md-12 well">
                              <span class="badge badge-info heading-title p-5"> Address Details </span>
                              <hr>  
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label for="city">City </label>
                                  <input type="text" name="city" id="city" value="{{ $lead->city }}" class="form-control">
                                  
                                </div>
                              </div>

                              <div class="col-md-6">
                                <div class="form-group">
                                  <label for="zip">Post code</label>
                                  <input type="text" name="zip" id="zip" class="form-control" value="{{ $lead->zip }}">
                                  
                                </div>
                              </div>
                              
                              {{-- <div class="col-md-4">
                                <div class="form-group">
                                  <label for="highest_edu">Highest Education Level </label>
                                  <select name="highest_edu" class="form-control" id="highest_edu">
                                    <option value="">Select A Level</option>
                                    <option value="Diploma or Trade"  @if($lead->highest_edu=="Diploma or Trade"){{ "selected" }}@endif>Diploma or Trade</option>
                                    <option value="Bachelor Degree" @if($lead->highest_edu=="Bachelor Degree"){{ "selected" }}@endif>At least A Bachelor Degree</option>
                                    <option value="Doctorate" @if($lead->highest_edu=="Doctorate"){{ "selected" }}@endif>Doctorate</option>

                                    <option value="Masters" @if($lead->highest_edu=="Masters"){{ "selected" }}@endif>Masters</option>
                                  </select>
                                  
                                </div>
                              </div> --}} 

                              <div class="col-md-12">
                                <div class="form-group">
                                  <label for="address">Company Address </label>
                                  <textarea name="address" id="address" class="form-control" >{{ $lead->address }}</textarea>
                                </div>
                              </div>
                            </div><!--End::Address Details[col-md-12 well] --> 
                          </div><!--End::col-xs-12--> 
                            <div class="clearfix"></div>
                            <div class="col-xs-12">
                              <div class="col-md-12 well">
                                <div class="d-flex">
                                  <div class="col-md-3">
                                    <span class="badge badge-info heading-title p-5">Spouse Marital Status</span>
                                  </div>
                                  <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="is_married" class="text-danger text-lowercase">are you married ?</label>
                                       <div id="radioBtn" class="btn-group customradio">
                                              <a class="btn btn-primary btn-sm is_spouse @if($lead->is_married==1){{ "active" }} @else {{ "notActive" }} @endif " data-toggle="is_married" data-title="1">Yes</a>
                                              <a class="btn btn-primary btn-sm is_spouse @if($lead->is_married==0){{ "active" }} @else {{ "notActive" }} @endif" data-toggle="is_married" data-title="0">No</a> 
                                              
                                          </div>
                                          <input type="hidden" onchange="spouseControl()" name="is_married" id="is_married" value="{{$lead->is_married}}">
                                      </div>
                                  </div>
                                </div> 
                                <hr>
                                <div class="clearfix"></div>
                                <div class="col-md-12 spouse-area" style="@if($lead->is_married==0){{ "display: none;" }} @else {{ "display: block;" }} @endif"> 

                                  <div class="col-md-3">
                                    <div class="form-group">
                                      <label for="spouse_marrige_date">Date of Marriage</label>
                                       <input type="text" name="spouse_marrige_date" class="form-control spouse_marrige_date" placeholder="(DD/MM/YYYY)" value="@if(!empty($lead->spouse_marrige_date)){{ date('d/m/Y',strtotime($lead->spouse_marrige_date)) }} @else  @endif"id="spouse_marrige_date" autocomplete="off">
                                    </div>
                                  </div> 
                                   
                                  <div class="col-md-3">
                                    <div class="form-group">
                                      <label for="spouse_name">Spouse Name</label>
                                       <input type="text" name="spouse_name" class="form-control" value="{{ $lead->spouse_name }}" id="spouse_name" autocomplete="off">
                                    </div>
                                  </div>

                                  <div class="col-md-2">
                                    <div class="form-group">
                                      <label for="">Age</label>
                                       <input type="number" name="spouse_age" class="form-control" value="{{ $lead->spouse_age}}" id="spouse_age" autocomplete="off">
                                    </div>
                                  </div>
                                  <div class="col-md-4">
                                    <div class="form-group">
                                      <label for="spouse_prof_level">English Proficiency </label>
                                      <select name="spouse_prof_level" class="form-control" id="spouse_prof_level">
                                        <option value="">Select A English Proficiency</option>
                                        <option value="N/A">N/A</option>
                                        <option value="4.5" @if(@$lead->spouse_prof_level==4.5){{'selected'}} @endif>4.5</option>
                                        <option value="5" @if(@$lead->spouse_prof_level==5){{'selected'}} @endif>5</option>
                                        <option value="5.5" @if(@$lead->spouse_prof_level==5.5){{'selected'}} @endif>5.5</option>
                                        <option value="6" @if(@$lead->spouse_prof_level==6){{'selected'}} @endif>6</option>
                                        <option value="6.5" @if(@$lead->spouse_prof_level==6.5){{'selected'}} @endif>6.5</option>
                                        <option value="7" @if(@$lead->spouse_prof_level==7){{'selected'}} @endif>7</option>
                                        <option value="7.5" @if(@$lead->spouse_prof_level==7.5){{'selected'}} @endif>7.5</option>
                                        <option value="8" @if(@$lead->spouse_prof_level==8){{'selected'}} @endif>8</option>
                                        <option value="8.5" @if(@$lead->spouse_prof_level==8.5){{'selected'}} @endif>8.5</option>
                                        <option value="9" @if(@$lead->spouse_prof_level==9){{'selected'}} @endif>9</option>
                                       {{-- <option value="1" @if(@$lead->spouse_prof_level==1){{'selected'}} @endif>Average</option>
                                        <option value="2" @if(@$lead->spouse_prof_level==2){{'selected'}} @endif>Good</option>
                                        <option value="3" @if(@$lead->spouse_prof_level==3){{'selected'}} @endif>Excellent</option> --}} 
                                      </select> 
                                     </div>
                                  </div>

                                <div class="clearfix"></div>
                                  <span class="badge badge-info heading-title p-5 mt-2">Spouse Academic Details</span>
                                   <hr>
                                  <div class="col-md-6">
                                    <div class="form-group">
                                      <label for="sp_level_id">Education Level </label>
                                      <select name="sp_level_id" class="form-control" id="lsp_evel_id">
                                        <option value="">Select A Level</option>
                                        <option value="1" @if(@$spouse_academic->level_id==1){{'selected'}} @endif>Diploma or Trade</option>
                                        <option value="2" @if(@$spouse_academic->level_id==2){{'selected'}}@endif>At least A Bachelor Degree</option>
                                        <option value="3" @if(@$spouse_academic->level_id==3){{'selected'}}@endif>Doctorate</option>
                                        <option value="4" @if(@$spouse_academic->level_id==4){{'selected'}}@endif>Masters</option>
                                      </select> 
                                    </div>
                                  </div>

                                  <div class="col-md-6">
                                    <div class="form-group">
                                    <label for="">University</label>
                                      <select name="sp_university_id" class="form-control">
                                      <option value="0">Select</option>
                                      @foreach($localUniversity as $university)
                                        <option value="{{ $university->id }}" @if(@$university->id==@$spouse_academic->university->id){{'selected'}}@endif>{{ $university->name }}</option>
                                      @endforeach
                                      </select>
                                     </div>
                                  </div>
                                  <div class="col-md-6">
                                    <div class="form-group">
                                      <label for="">Subject</label>
                                       <input type="text" name="sp_subject" class="form-control" value="{{ $spouse_academic ? $spouse_academic->subject :''}}" id="sp_subject" autocomplete="off">
                                    </div>
                                  </div>
                                {{-- <div class="col-md-4">
                                  <div class="form-group">
                                    <label for="sp_edu_name">Education Name</label>
                                     <input type="text" name="sp_edu_name" class="form-control" value="{{ $spouse_academic ? $spouse_academic->edu_name :''}}" id="sp_edu_name" autocomplete="off">
                                  </div>
                                </div> --}} 

                                <div class="col-md-3">
                                  <div class="form-group">
                                    <label for="">Result</label>
                                     <input type="text" name="sp_result" class="form-control" value="{{ $spouse_academic ? $spouse_academic->result :''}}" id="sp_result" autocomplete="off">
                                  </div>
                                </div>

                                <div class="col-md-3">
                                  <div class="form-group">
                                    <label for="sp_paasing_year">Passsing Years </label>
                                    <input type="text" name="sp_paasing_year"  class="form-control" value="{{ $spouse_academic ? $spouse_academic->paasing_year :'' }}" id="sp_paasing_year" autocomplete="off">
                                    
                                  </div>
                                </div>
                                <div class="clearfix"></div>
                                <span class="badge badge-info heading-title p-5">Spouse Employment Details</span> 
                                <hr>

                                  <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="sp_designation">Designation</label>
                                        <input type="text" name="sp_designation"  class="form-control" value="{{ $spouse_employment ? $spouse_employment->designation :'' }}">
                                    </div>
                                  </div>
                                  <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="sp_job_category_department">Job Category/Department</label>
                                        <input type="text" name="sp_job_category_department" class="form-control job_category_department" value="{{$spouse_employment ? $spouse_employment->job_category_department :'' }}">
                                    </div>
                                  </div>
                                  {{-- <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="duration">Duration</label>
                                        <input type="text" name="employeement[0][duration]" id="duration" class="form-control duration" value="{{ old('duration') }}">
                                    </div>
                                  </div> --}}
                                  <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="sp_start_date">Start Date</label>
                                        <input type="text" name="sp_start_date"   class="form-control sp_start_date" id="dates"  value="@if(!empty($spouse_employment->start_date)) {{  date('d/m/Y', strtotime($spouse_employment->start_date)) }} @else @endif" autocomplete="off">
                                    </div>
                                  </div>
                                  <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="sp_end_date">End Date</label>
                                        <input type="text" name="sp_end_date"  class="form-control sp_end_date" value="@if(!empty($spouse_employment->end_date)){{ date('d/m/Y', strtotime($spouse_employment->end_date)) }} @else @endif "autocomplete="off">
                                    </div>
                                  </div>
                                  <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="sp_company">Company Name</label>
                                        <input type="text" name="sp_company"  class="form-control company" value="{{$spouse_employment ? $spouse_employment->company :''}}">
                                    </div>
                                  </div>
                                  <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="sp_company_address">Company Address</label> 
                                        <textarea name="sp_company_address" class="form-control" >{{$spouse_employment ? $spouse_employment->company_address :''}}</textarea>
                                    </div>
                                  </div>


                                </div><!--End:spouse--> 
                              </div><!--End::Marital Status [col-md-12 well]-->
                            </div><!--End::col-xs-12-->

                            
                          <div class="clearfix"></div> 
                               <div class="col-xs-12">
                                     <div class="col-md-12 well">
                                    <span class="badge badge-info heading-title p-5"> Others info </span>
                                     <hr>

                                      <div class="col-md-4">
                                        <div class="form-group">
                                          <label for="status_id">Status</label>
                                          <!--{{--<select name="status_id" id="status_id" class="form-control">--}}-->
                                          <!--  {{--<option value="1">Select A Status</option>--}}-->
                                          <!--  {{--@foreach($statuses as $status)--}}-->
                                          <!--    {{--<option value="{{ $status->id }}" @if($status->id==1) {{ "selected" }} @endif>{{ $status->name }}</option>--}}-->
                                          <!--  {{--@endforeach--}}-->
                                          <!--{{--</select>--}}-->
                                          
                                          
                                           



                                          <select name="status_id" id="status_id" class="form-control"  disabled="disabled">
                                            <option disabled="">Select An Account Type</option>
                                            @foreach($statuses as $status)
                                              <option value="{{ $status->id }}" @if($lead->status_id ==$status->id) {{ "selected" }} @endif> {{ $status->name }}</option>
                                            @endforeach
                                          </select>
                                        </div>



                                      </div>

                                      <div class="col-md-4">
                                        <div class="form-group">
                                          <label for="source">Source </label>
                                          <select name="source_id" class="form-control" id="source">
                                            <option>Select A Source</option>
                                            @foreach($sources as $source)
                                              <option value="{{ $source->id }}" @if($source->id==$lead->source_id) {{ "selected" }} @endif >{{ $source->name }}</option>
                                            @endforeach




                                          </select>




                                        </div>
                                      </div>

                                      <div class="col-md-4">
                                        <div class="form-group">
                                          <label style="top: -16px;">Service</label>
                                          <select name="service_id[]" multiple="multiple" id="my-select" class="form-control" style="max-height: 250px;overflow-y: auto;" @if(Auth::user()->is_relation_office ==1) disabled="disabled" @endif>
                                            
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
                                            <option value="0" @if($lead->priority==0){{ "selected" }}@endif>*</option>
                                            <option value="1" @if($lead->priority==1){{ "selected" }}@endif>**</option>
                                            <option value="2" @if($lead->priority==2){{ "selected" }}@endif>***</option>
                                          </select>
                                        </div>
                                      </div>


                                  <!--    @if($lead->cv_name))-->
                                  <!--      <div class="col-md-4" id="already_cv">-->
                                  <!--        <div class="form-group">-->
                                  <!--        <span  style="margin-top: 1%">Already Uploaded a Resume for this Lead. To change Resume <a href="#" id="change_cv">Click here</a></span>-->
                                  <!--        </div>-->
                                  <!--      </div>-->
                                  <!--    @else-->
                                  <!--      <div class="col-md-4">-->
                                          
                                  <!--      </div>-->
                                  <!--    @endif -->
                                  <!--<div class="col-md-4" id="chng_cv">-->
                                 
                                  <!--</div> -->
                                  <div class="col-md-4">
                                    <div class="form-group">
                                      <label for="reference">Reference</label>
                                      <input type="text" name="reference" class="form-control" id="reference" value="{{ $lead->reference }}">
                                    </div>
                                  </div> 
                                 <div class="row col-md-12">
                                  <div class="col-md-6">
                                    <div class="form-group">
                                      <label>Assign User *</label>
                                      <select class="form-control" name="assigned_to" @if(Auth::id() !=1) disabled="disabled" @endif>
                                        <option>Select A User</option>
                                        @foreach($users as $user)
                                          {{-- <option value="{{ $user->id }}" @if(Auth::id() == $user->id) {{ "selected" }} @endif>{{ $user->name }}</option> --}}

                                          <option value="{{ $user->id }}" @if($lead->assigned_to == $user->id) {{ "selected" }} @endif>{{ $user->name }}</option>
                                        @endforeach
                                      </select>
                                    </div>
                                  </div> 
                                  
                                   <div class="col-md-6">
                                    <div class="form-group">
                                      <label>Relation Officer</label>
                                     
                                      <select class="form-control" name="relation_officer[]"  multiple="multiple" id="my-select2" class="form-control" style="max-height: 250px;overflow-y: auto;">
                                       <option disabled hidden>--Select--</option>
                                        @foreach($relation_officer as $user) 
                                          <option value="{{ $user->id }}"  @if(in_array($user->id, $relation_off)){{ "selected" }} @endif>{{ $user->name }}</option>
                                        @endforeach
                                      </select>
                                    </div>
                                  </div>
                                  </div>
                                  <div class="col-md-12">
                                      <div class="form-group">
                                          <label>Description </label>
                                          <textarea name="description" style="margin-top: 1%" class="form-control my-editor" >{{ $lead->description }}</textarea>
                                      </div>
                                  </div> 
                                  <div class="col-md-12">
                                    <div class="form-group">
                                      <label for="tags">Tags</label>
                                      <input type="text" name="tags" id="tags" class="form-control"  value="{{ $lead->tags }}" data-role="tagsinput" > 
                                    </div>
                                  </div> 
                                  <div class="col-md-12 text-right">
                                    <input type="submit" value="Update Information" class="btn btn-primary" name="business_information">
                                  </div> 
                                </div>
                            </div> 
                        </div> <!--End::step-1-->
                        <div class="row setup-content academic" id="step-2">
                           
                          <div class="col-xs-12">
                              <div class="col-md-12 well">
                                <span class="badge badge-info heading-title p-5">English Proficiency</span>
                                 <hr>
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label for="prof_level"> </label>
                                    <select class="form-control" name="prof_level" id="prof_level"> 
                                      <option value="">Select A English Proficiency</option>
                                      <option value="N/A">N/A</option>
                                      <option value="4.5" @if(@$lead->prof_level==4.5){{'selected'}} @endif>4.5</option>
                                      <option value="5" @if(@$lead->prof_level==5){{'selected'}} @endif>5</option>
                                      <option value="5.5" @if(@$lead->prof_level==5.5){{'selected'}} @endif>5.5</option>
                                      <option value="6" @if(@$lead->prof_level==6){{'selected'}} @endif>6</option>
                                      <option value="6.5" @if(@$lead->prof_level==6.5){{'selected'}} @endif>6.5</option>
                                      <option value="7" @if(@$lead->prof_level==7){{'selected'}} @endif>7</option>
                                      <option value="7.5" @if(@$lead->prof_level==7.5){{'selected'}} @endif>7.5</option>
                                      <option value="8" @if(@$lead->prof_level==8){{'selected'}} @endif>8</option>
                                      <option value="8.5" @if(@$lead->prof_level==8.5){{'selected'}} @endif>8.5</option>
                                      <option value="9" @if(@$lead->prof_level==9){{'selected'}} @endif>9</option> 
                                    </select>
                                    {{-- <select name="prof_level" class="form-control" id="prof_level">
                                      <option value="">Select A English Proficiency</option>
                                      <option value="1" @if(@$lead->prof_level==1){{'selected'}} @endif>Average</option>
                                      <option value="2" @if(@$lead->prof_level==2){{'selected'}} @endif>Good</option>
                                      <option value="3" @if(@$lead->prof_level==3){{'selected'}} @endif>Excellent</option> 
                                    </select> --}} 
                                  </div>
                                </div> 

                              </div><!--End::English Proficiency [col-md-12 well]--> 
                          </div><!--End::col-xs-12--> 
                          <div class="clearfix"></div> 
                          <div class="col-xs-12">
                            <div class="col-md-12 well">
                            <span class="badge badge-info heading-title p-5">Academic Details </span>
                              <div id="academic_more">
                                @if(isset($lead) && count($academic) > 0)
                                @foreach($academic as $key=>$value)
                                <div class="row academicAppendDiv" style="border-top: 1px dotted #d3d3d3; margin-top: 50px;">
                                  <input type="hidden" class="aindex" name="academic[{{$key}}][index]" value="{{$key}}"/>
                                  <div class="col-md-6">
                                    <div class="form-group">
                                      <label for="level_id">Education Level </label>
                                      <select name="academic[{{$key}}][level_id]" class="form-control level_id">
                                        <option value="">Select A Level</option>
                                        <option value="3" @if($value->level_id==3){{'selected'}} @endif>Doctorate</option>
                                        <option value="4" @if($value->level_id==4){{'selected'}}@endif>Masters</option>
                                        <option value="2" @if($value->level_id==2){{'selected'}}@endif>At least A Bachelor Degree</option>
                                        <option value="1" @if($value->level_id==1){{'selected'}}@endif>Diploma or Trade</option> 
                                      </select> 
                                    </div>
                                  </div>
                                  <div class="col-md-6">
                                    <div class="form-group">
                                      <label for="">University</label>
                                       <select name="academic[{{$key}}][university_id]" class="form-control university_id">
                                        <option value="0">Select</option>
                                        @foreach($localUniversity as $university)
                                          <option value="{{ $university->id }}" @if($university->id== $value->university_id ){{'selected'}} @endif>{{ $university->name }}</option>
                                        @endforeach
                                      </select>
                                    </div>
                                  </div> 
                                  <div class="col-md-6">
                                    <div class="form-group">
                                      <label for="">Subject</label>
                                       <input type="text" name="academic[{{$key}}][subject]" class="form-control subject" value="{{ $value->subject }}" autocomplete="off">
                                    </div>
                                  </div>
                                  <div class="col-md-3">
                                    <div class="form-group">
                                      <label for="">Result</label>
                                       <input type="text" name="academic[{{$key}}][result]" class="form-control result" value="{{ $value->result }}"  autocomplete="off">
                                    </div>
                                  </div>
                                  <div class="col-md-3">
                                    <div class="form-group">
                                      <label for="paasing_year">Passsing Years </label>
                                      <input type="text" name="academic[{{$key}}][paasing_year]"  class="form-control paasing_year" value="{{ $value->paasing_year }}" autocomplete="off"> 
                                    </div>
                                  </div>
                                  <div class="col-md-6"> 
                                    <button type="button" class="btn btn-danger btn-sm remove_from_list_academic_div hidden" style="position: absolute;">
                                      <i class="fa fa-times"></i>
                                    </button> 
                                  </div>  
                                  <div class="clearfix"></div> 
                                </div><!--End::academicAppendDiv-->
                                @endforeach 
                                @else
                                <div class="row academicAppendDiv" style="border-top: 1px dotted #d3d3d3; margin-top: 50px;">
                                  <input type="hidden" class="aindex" name="academic[0][index]" value="0"/>
                                  <div class="col-md-6">
                                    <div class="form-group">
                                      <label for="level_id">Education Level </label>
                                      <select name="academic[0][level_id]" class="form-control level_id">
                                        <option value="">Select A Level</option>
                                        <option value="3">Doctorate</option>
                                        <option value="4">Masters</option>
                                        <option value="2">At least A Bachelor Degree</option>
                                        <option value="1">Diploma or Trade</option> 
                                      </select> 
                                    </div>
                                  </div>
                                  <div class="col-md-6">
                                    <div class="form-group">
                                      <label for="">University</label>
                                       <select name="academic[0][university_id]" class="form-control university_id">
                                        <option value="0">Select</option>
                                        @foreach($localUniversity as $university)
                                          <option value="{{ $university->id }}">{{ $university->name }}</option>
                                        @endforeach
                                      </select>
                                    </div>
                                  </div>
                                  <div class="col-md-6">
                                    <div class="form-group">
                                      <label for="">Subject</label>
                                       <input type="text" name="academic[0][subject]" class="form-control subject" value="{{ old('subject') }}" autocomplete="off">
                                    </div>
                                  </div>
                                  <div class="col-md-3">
                                    <div class="form-group">
                                      <label for="">Result</label>
                                       <input type="text" name="academic[0][result]" class="form-control result" value="{{ old('result') }}"  autocomplete="off">
                                    </div>
                                  </div>
                                  <div class="col-md-3">
                                    <div class="form-group">
                                      <label for="paasing_year">Passsing Years </label>
                                      <input type="text" name="academic[0][paasing_year]"  class="form-control paasing_year" value="{{ old('paasing_year') }}" autocomplete="off"> 
                                    </div>
                                  </div>
                                  <div class="col-md-6"> 
                                    <button type="button" class="btn btn-danger btn-sm remove_from_list_academic_div hidden" style="position: absolute;">
                                      <i class="fa fa-times"></i>
                                    </button> 
                                  </div>
                                  <div class="clearfix"></div> 
                                </div><!--End::academicAppendDiv--> 
                                @endif
                               
                              </div><!--End::academic_more--> 
                               <div class="pull-right">
                                   <button type="button" class="btn btn-success btn-sm pull-right addMoreAcademic"><span class="fa fa-plus"></span> Add More</button>
                               </div>
                            </div><!--End::Academic Details [col-md-12 well] -->
                          </div><!--End::col-xs-12-->
                          <div class="clearfix"></div>
                            <div class="col-xs-12"> 
                                <div class="col-md-12 well">
                                 <span class="badge badge-info heading-title p-5">Employee Summery</span>
                                 <hr>
                                  <div class="col-md-6">
                                    <div class="form-group">
                                    <label for="occupation">Occupation </label>
                                    <select name="occupation" class="form-control" id="occupation">
                                      <option value="0">Select A Occupation</option>
                                      @foreach($occupations as $occupation)
                                        <option value="{{ $occupation->id }}" @if($lead->occupation==$occupation->id){{ "selected" }}@endif>{{ $occupation->title }}</option>
                                      @endforeach
                                    </select> 
                                    </div>
                                  </div>
                                  <div class="col-md-6">
                                    <div class="form-group">
                                      <label for="job_exp">Job Experience (In Years) </label>
                                      {{-- <input type="number" name="job_exp" step=".50" min="0.00" class="form-control" value="{{ number_format($lead->job_exp,2) }}" id="job_exp"> --}}
                                      <select class="form-control" name="job_exp" id="job_exp">
                                        <option selected="" disabled="">Job Experience</option>
                                        <option value="1" @if($lead->job_exp ==1) {{'selected'}} @endif>1</option>
                                        <option value="2" @if($lead->job_exp ==2) {{'selected'}} @endif>2</option>
                                        <option value="3" @if($lead->job_exp ==3) {{'selected'}} @endif>3</option>
                                        <option value="4" @if($lead->job_exp ==4) {{'selected'}} @endif>4</option>
                                        <option value="5" @if($lead->job_exp ==5) {{'selected'}} @endif>5</option>
                                        <option value="6" @if($lead->job_exp ==6) {{'selected'}} @endif>6</option>
                                        <option value="7" @if($lead->job_exp ==7) {{'selected'}} @endif>7</option>
                                        <option value="8" @if($lead->job_exp ==8) {{'selected'}} @endif>8</option>
                                        <option value="9" @if($lead->job_exp ==9) {{'selected'}} @endif>9</option>
                                        <option value="10" @if($lead->job_exp ==10) {{'selected'}} @endif>10</option>
                                        <option value="11" @if($lead->job_exp ==11) {{'selected'}} @endif>11</option>
                                        <option value="12" @if($lead->job_exp ==12) {{'selected'}} @endif>12</option>
                                        <option value="13" @if($lead->job_exp ==13) {{'selected'}} @endif>13</option>
                                        <option value="14" @if($lead->job_exp ==14) {{'selected'}} @endif>14</option>
                                        <option value="15" @if($lead->job_exp ==15) {{'selected'}} @endif>15</option>
                                        <option value="16" @if($lead->job_exp ==16) {{'selected'}} @endif>16</option>
                                        <option value="17" @if($lead->job_exp ==17) {{'selected'}} @endif>17</option>
                                        <option value="18" @if($lead->job_exp ==18) {{'selected'}} @endif>18</option>
                                        <option value="19" @if($lead->job_exp ==19) {{'selected'}} @endif>19</option>
                                        <option value="20" @if($lead->job_exp ==20) {{'selected'}} @endif>20</option>  
                                      </select> 
                                    </div>
                                  </div>
                                </div><!--End::Employee Summery [col-md-12 well]-->
                            </div><!--End::col-xs-12-->
                           <div class="clearfix"></div>
                            <div class="col-xs-12">
                              <div class="col-md-12 well">
                              <span class="badge badge-info heading-title p-5">Current Employment Details </span>
                               <hr> 

                                <div id="employeement_more">
                                  @if(isset($lead) && count($employeement) > 0)
                                    @foreach($employeement as $key=>$value)
                                  <div class="row employeementAppendDiv" style="border-top: 1px dotted #d3d3d3; margin-top: 50px;">
                                 
                                  <input type="hidden" class="index" name="employeement[{{$key}}][index]" value="{{$key}}"/>
                                  <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="designation">Designation</label>
                                        <input type="text" name="employeement[{{$key}}][designation]"  class="form-control designation" value="{{ $value->designation }}">
                                    </div>
                                  </div>
                                  <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="job_category_department">Job Category/Department</label>
                                        <input type="text" name="employeement[{{$key}}][job_category_department]" class="form-control job_category_department" value="{{ $value->job_category_department }}">
                                    </div>
                                  </div>
                                  {{--  <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="duration">Duration</label>
                                        <input type="text" name="employeement[{{$key}}][duration]" id="duration" class="form-control duration" value="{{ $value->duration }}">
                                    </div>
                                  </div> --}} 
                                  <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="start_date">Start Date</label>
                                        <input type="text" name="employeement[{{$key}}][start_date]" class="form-control start_date" value="@if(!empty($value->start_date)){{ date('d/m/Y',strtotime($value->start_date)) }} @else @endif" autocomplete="off">
                                    </div>
                                  </div>
                                  <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="end_date">End Date</label>
                                        <input type="text" name="employeement[{{$key}}][end_date]" class="form-control end_date" value="@if(!empty($value->end_date)){{ date('d/m/Y',strtotime($value->end_date)) }} @else  @endif" autocomplete="off">
                                    </div>
                                  </div>
                                  <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="company">Company Name</label>
                                        <input type="text" name="employeement[{{$key}}][company]" class="form-control company" value="{{ $value->company }}">
                                    </div>
                                  </div> 
                                  <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="company_address">Company Address</label>
                                        {{-- <input type="text" name="employeement[{{$key}}][company_address]"  class="form-control company_address" > --}}
                                        <textarea name="employeement[{{$key}}][company_address]" class="form-control company_address" >{{ $value->company_address }}</textarea>
                                    </div>
                                  </div> 
                                    <div class="col-md-6"> 
                                      <button type="button" class="btn btn-danger btn-sm remove_from_list_div hidden" style="position: absolute;">
                                        <i class="fa fa-times"></i>
                                      </button> 
                                    </div>  
                                    <div class="clearfix"></div> 
                                  </div><!--End::employeementAppendDiv-->
                                   @endforeach
                                   @else
                                   <div class="row employeementAppendDiv" style="border-top: 1px dotted #d3d3d3; margin-top: 50px;">
                                    <input type="hidden" class="index" name="employeement[0][index]" value="0"/>
                                    <div class="col-md-6">
                                      <div class="form-group">
                                          <label for="designation">Designation</label>
                                          <input type="text" name="employeement[0][designation]"  class="form-control designation" value="{{ old('designation') }}">
                                      </div>
                                    </div>
                                    <div class="col-md-6">
                                      <div class="form-group">
                                          <label for="job_category_department">Job Category/Department</label>
                                          <input type="text" name="employeement[0][job_category_department]" class="form-control job_category_department">
                                      </div>
                                    </div>
                                    {{-- <div class="col-md-6">
                                      <div class="form-group">
                                          <label for="duration">Duration</label>
                                          <input type="text" name="employeement[0][duration]" class="form-control duration" value="{{ old('duration') }}">
                                      </div>
                                    </div> --}}
                                    <div class="col-md-6">
                                      <div class="form-group">
                                          <label for="start_date">Start Date</label>
                                          <input type="text" name="employeement[0][start_date]" class="form-control start_date" autocomplete="off">
                                      </div>
                                    </div>
                                    <div class="col-md-6">
                                      <div class="form-group">
                                          <label for="end_date">End Date</label>
                                          <input type="text" name="employeement[0][end_date]" class="form-control end_date" autocomplete="off">
                                      </div>
                                    </div>
                                    <div class="col-md-6">
                                      <div class="form-group">
                                          <label for="company">Company Name</label>
                                          <input type="text" name="employeement[0][company]"  class="form-control company" value="{{ old('company') }}">
                                      </div>
                                    </div> 
                                    <div class="col-md-6">
                                      <div class="form-group">
                                          <label for="company_address">Company Address</label>
                                          {{-- <input type="text" name="employeement[0][company_address]"  class="form-control company_address" > --}}
                                          <textarea name="employeement[0][company_address]" class="form-control company_address" ></textarea>
                                      </div>
                                    </div>
                                    <div class="col-md-6"> 
                                      <button type="button" class="btn btn-danger btn-sm remove_from_list_div hidden" style="position: absolute;">
                                        <i class="fa fa-times"></i>
                                      </button> 
                                    </div>
                                    <div class="clearfix"></div>


                                  </div><!--End::employeementAppendDiv--> 
                                   @endif

                                </div><!--End::employeement_more-->  
                                  <div class="pull-right">
                                   <button type="button" class="btn btn-success btn-sm pull-right addMoreEmployeement"><span class="fa fa-plus"></span> Add More</button>
                                  </div>  
                              </div><!--End::Current Employment Details [col-md-12 well]-->
                            </div><!--End::col-xs-12-->

                             <div class="clearfix"></div>
                            <div class="col-xs-12">
                                <div class="col-md-12 well">
                                    <h4 class=""> Academic Attainments:</h4>
                                    <hr>

                                    <div class="col-md-4">
                                      <div class="form-group">
                                        <label for="gre">PTE</label>
                                        <input type="number" name="gre" step="1.00" min="0.00" value="{{ number_format($lead->gre,2) }}" class="form-control">
                                      </div>
                                    </div>

                                    <div class="col-md-4">
                                      <div class="form-group">
                                        <label for="toffel">TOFFEL</label>
                                        <input type="number" name="toffel" step="1.00" min="0.00" value="{{ number_format($lead->toffel,2) }}" class="form-control" id="toffel">
                                      </div>
                                    </div>

                                    <div class="col-md-4">
                                      <div class="form-group">
                                        <label for="gmat">GMAT</label>
                                        <input type="number" name="gmat" step="1.00" min="0.00" value="{{ number_format($lead->gmat,2) }}" class="form-control" id="gmat">
                                      </div>
                                    </div>

                                   {{--  <div class="col-md-3">
                                      <div class="form-group">
                                        <label for="prof_level">English Proficency Lavel</label>
                                        <select name="prof_level" class="form-control" id="prof_level">
                                          <option value="0">Select Level</option>
                                          <option value="0" @if($lead->prof_level==0){{ "selected" }}@endif>Competent English</option>
                                          <option value="10" @if($lead->prof_level==10){{ "selected" }}@endif>Proficient English</option>
                                          <option value="20" @if($lead->prof_level==20){{ "selected" }}@endif>Superior English</option>
                                        </select>
                                      </div>
                                    </div> --}}


                                    <div class="clearfix"></div>


                                      <div class="col-md-4">
                                          <div class="form-group">
                                              <label for="ielts">IELTS Score</label>
                                              <div class="input-group">
                                                  <div id="radioBtn" class="btn-group customradio">
                                                      <a class="btn btn-primary btn-sm @if($lead->is_ielts==1){{ "active" }} 
                                                        @else {{ "notActive" }} @endif  ielts" data-toggle="is_ielts" data-title="1">YES</a>
                                                      <a class="btn btn-primary btn-sm @if($lead->is_ielts==0){{ "active" }} 
                                                        @else {{ "notActive" }} @endif ielts" data-toggle="is_ielts" data-title="0">NO</a>
                                                  </div>
                                                  <input type="hidden" onchange="ieltsControl()" name="is_ielts" id="is_ielts" value="{{$lead->is_ielts}}">
                                              </div>
                                          </div>
                                      </div>

                                      <div class="col-md-4">
                                          <div class="form-group">
                                              <label for="ielts">Module</label>
                                              <div class="input-group">
                                                  <div id="radioBtn" class="btn-group customradio">
                                                      <a class="btn btn-primary btn-sm @if($lead->is_module ==1){{ "active" }} 
                                                        @else {{ "notActive" }} @endif" data-toggle="module" data-title="1">General</a>
                                                      <a class="btn btn-primary btn-sm  @if($lead->is_module ==0){{ "active" }} 
                                                        @else {{ "notActive" }} @endif" data-toggle="module" data-title="0">Academic</a>
                                                  </div>
                                                  <input type="hidden" name="is_module" id="module" value="1">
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
                                      <div id="iltes-area" style="@if($lead->is_ielts==0){{ "display: none;" }} 
                                                        @else {{ "display: block;" }} @endif">
                                          <div class="col-md-3">
                                              <div class="form-group">
                                                  <label for="listening">Listening</label>
                                                  <input type="number" name="listening" id="listening" min="0" class="form-control" value="{{ number_format($lead->listening,2) }}">
                                              </div>
                                          </div>

                                          <div class="col-md-2">
                                              <div class="form-group">
                                                  <label for="reading">Reading</label>
                                                  <input type="number" name="reading" id="reading" min="0" class="form-control" value="{{ number_format($lead->reading,2) }}">
                                              </div>
                                          </div>

                                          <div class="col-md-2">
                                              <div class="form-group">
                                                  <label for="writing">Writing</label>
                                                  <input type="number" name="writing" id="writing" min="0" class="form-control" value="{{ number_format($lead->writing,2) }}">
                                              </div>
                                          </div>

                                          <div class="col-md-2">
                                              <div class="form-group">
                                                  <label for="speaking">Speaking</label>
                                                  <input type="number" name="speaking" id="speaking" min="0" class="form-control" value="{{ number_format($lead->speaking,2) }}">
                                              </div>
                                          </div>
                                          <div class="col-md-3">
                                              <div class="form-group">
                                                  <label for="score">Overall</label>
                                                  <input type="number" name="score" id="score" min="0" class="form-control" value="{{ number_format($lead->score,2) }}">
                                              </div>
                                          </div>
                                      </div>

                                      @if( !empty( $EducationData ))
                                        <?php $ii=1; ?>
                                        @foreach( $EducationData as $education )
            
                                             {{-- @if( $education->degree == 1 ) 
                                             {{ "selected" }} 

                                             @else

                                             @endif --}}
                                            <div class="form-group clearfix">
                                                <div class="col-md-4 com-sm-4">
                                                    <select name="degree[{{ $ii }}]" id="degree" class="form-control">
                                                        <option value="1" @if( $education->degree == 1 ) {{ "selected" }} @endif>Masters In</option>
                                                        <option value="2" @if( $education->degree == 2 ) {{ "selected" }} @endif>Bachelor In</option>
                                                        <option value="3" @if( $education->degree == 3 ) {{ "selected" }} @endif>Any Other Degree</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4 com-sm-4">
                                                    <input type="text" name="university[{{ $ii }}]" id="url" class="form-control" placeholder="University" value="{{ $education->university }}">
                                                </div>

                                                <div class="col-md-2 com-sm-2">
                                                    <input type="number" name="program_duration[{{ $ii }}]"  min="0" step="1" id="order_by" class="form-control" placeholder="Duration" value="{{ $education->program_duration }}">
                                                </div>

                                                <div class="col-md-2 col-sm-2">
                                                    <input type="button" class="btn btn-default waves-light pull-right" id="add-file" value="+">
                                                </div>
                                            </div>
                                        <?php $ii++;?>
                                        @endforeach

                                      @else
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
                                      @endif

                                      
                                      <div class="col-md-12">
                                          <div class="form-group clearfix row " id="multi-append"></div>
                                      </div>
                                      <div class="clearfix"></div>
                                      <div class="clearfix">
                                          <hr>
                                          <div class="form-group text-right">
                                              <input type="submit" value="Update With Education" name="savesubmit" class="btn btn-primary">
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
                                              <input type="text" name="business_name_main" id="business_name_main" class="form-control" value="{{ @$business_name_main }}">
                                          </div>
                                      </div>

                                      <div class="col-md-6">
                                          <div class="form-group">
                                              <label for="trading_name_main">Trading Name</label>
                                              <input type="text" name="trading_name_main" id="trading_name_main" class="form-control" value="{{ @$trading_name_main }}">
                                          </div>
                                      </div>


                                      <div class="col-md-12">
                                          <div class="row">
                                              <div class="col-md-6">
                                                  <div class="form-group">
                                                      <textarea name="address_main" id="" rows="7" class="form-control" placeholder="Address">{{ @$address_main }}</textarea>
                                                  </div>
                                              </div>
                                              <div class="col-md-6">
                                                  <div class="form-group">
                                                      <input type="text" name="tel_main" id="tel_main" class="form-control" placeholder="Tel:" value="{{ @$tel_main }}">
                                                  </div>

                                                  <div class="form-group">
                                                      <input type="text" name="fax_main" id="fax_main" class="form-control" placeholder="Fax:" value="{{ @$fax_main }}">
                                                  </div>

                                                  <div class="form-group">
                                                      <input type="text" name="website_main" id="website_main" class="form-control" placeholder="Website:" value="{{ @$website_main }}">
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
                                              <input type="number" name="share_percent_main" id="share_percent_main" class="form-control" step="1" min="0" value="{{ @$share_percent_main }}">
                                          </div>
                                      </div>
                                      <div class="col-md-6">
                                          <div class="form-group">
                                              <label for="">The shareholding percentage vary in the last four fiscal years ?</label>
                                              <div class="row">
                                                  <div class="col-md-6">
                                                      <div class="input-group">
                                                          <div id="radioBtn" class="btn-group customradio">
                                                              <a class="btn btn-primary btn-sm  @if(@$is_share_main ==1){{ "active" }} 
                                                        @else {{ "notActive" }} @endif shar_permain" data-toggle="shar_permain" data-title="1">YES</a>
                                                              <a class="btn btn-primary btn-sm  @if(@$is_share_main ==0){{ "active" }} 
                                                        @else {{ "notActive" }} @endif shar_permain" data-toggle="shar_permain" data-title="0">NO</a>
                                                          </div>
                                                          <input type="hidden" name="is_share_main" id="shar_permain" value="@if(!empty($is_share_main)){{ $is_share_main }} @else {{ 0 }} @endif">
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>
                                      </div>

                                      <div class="col-md-12" id="share_details" style=" @if(@$is_share_main ==0){{ "display: none;" }} 
                                                        @else {{ "display: block;" }} @endif">
                                          <div class="form-group">
                                              <textarea name="share_details_main" id="share_details_main" rows="3" class="form-control" placeholder="Give Details">{{ @$share_details_main }}</textarea>
                                          </div>
                                      </div>

                                      <div class="col-md-6">
                                          <div class="form-group">
                                              <label for="applicant_position_main">What position does the applicant hold in the business</label>
                                              <input type="text" name="applicant_position_main" id="applicant_position_main" class="form-control" value="{{ @$applicant_position_main }}">
                                          </div>
                                      </div>

                                      <div class="col-md-6">
                                          <div class="form-group">
                                              <label for="applicant_time_main">How long has the applicant been with this business (In Years)</label>
                                              <input type="text" name="applicant_time_main" id="applicant_time_main" class="form-control" value="{{ @$applicant_time_main }}">
                                          </div>
                                      </div>

                                      <div class="clearfix"></div>

                                      <h4>Business description</h4>
                                      <hr>
                                      <div class="col-md-4">
                                          <div class="form-group">
                                              <label for="trading_start_year_main">Year started trading</label>
                                              <input type="text" name="trading_start_year_main" id="trading_start_year_main" class="form-control" value="{{ @$trading_start_year_main }}">
                                          </div>
                                      </div>

                                      <div class="col-md-4">
                                          <div class="form-group">
                                              <label for="number_of_employee_main">Number of employess</label>
                                              <input type="number" step="1" min="0" name="number_of_employee_main" id="number_of_employee_main" class="form-control" value="{{ @$number_of_employee_main }}">
                                          </div>
                                      </div>

                                      <div class="col-md-4">
                                          <div class="form-group">
                                              <label for="type_of_business_main">Type of business</label>
                                              <input type="text" name="type_of_business_main" id="type_of_business_main" class="form-control" value="{{ @$type_of_business_main }}">
                                          </div>
                                      </div>

                                      <div class="clearfix"></div>
                                      <h4>Business Turnover (AUD MILLION) <span class="disply">Annual turnover (total sales) in your <b>MAIN</b> business during the following four fiscal years (please check)</span></h4>

                                      <hr>

                                    <div class="col-md-12">
                                      <div class="form-group">
                                          <div class="dollar-wraper">
                                              <label for="business_turnover1" class="btn btn-primary">Less than 0.75M <input @if( @$business_turnover == '0.75') {{ "checked" }} @endif type="radio" name="business_turnover" id="business_turnover1" class="badgebox" value="0.75"><span class="badge">&check;</span></label>


                                              <label for="business_turnover2" class="btn btn-primary">At least 0.75M <input @if( @$business_turnover == '0.751') {{ "checked" }} @endif type="radio" name="business_turnover" id="business_turnover2" class="badgebox" value="0.751"><span class="badge">&check;</span></label>

                                              <label for="business_turnover3" class="btn btn-primary">At least 1.25M <input @if( @$business_turnover == '1.25') {{ "checked" }} @endif type="radio" name="business_turnover" id="business_turnover3" class="badgebox" value="1.25"><span class="badge">&check;</span></label>

                                              <label for="business_turnover4" class="btn btn-primary">At Least 1.75M <input @if( @$business_turnover == '1.75') {{ "checked" }} @endif type="radio" name="business_turnover" id="business_turnover4" class="badgebox" value="1.75"><span class="badge">&check;</span></label>

                                              <label for="business_turnover5" class="btn btn-primary">At Least 2.25M  <input @if( @$business_turnover == '2.25') {{ "checked" }} @endif type="radio" name="business_turnover" id="business_turnover5" class="badgebox" value="2.25"><span class="badge">&check;</span></label> 
                                          </div>
                                      </div>
                                    </div>

                                    @if( !empty( $business_finance ))
                                        <?php $k=1; ?>
                                        @foreach( $business_finance as $businessmain )
                                        <div class="form-group clearfix business-check">
                                            <div class="col-md-3">
                                                <select name="finance_time_main[{{ $k }}]" id="year_date" class="form-control">
                                                    <option value="2014 - 15" @if( $businessmain->finance_time_main == '2014 - 15') {{ "selected" }} @endif>2014 - 15 (July to June)</option>
                                                    <option value="2015 - 16" @if( $businessmain->finance_time_main == '2015 - 16') {{ "selected" }} @endif>2015 - 16 (July to June)</option>
                                                    <option value="2016 - 17" @if( $businessmain->finance_time_main == '2016 - 17') {{ "selected" }} @endif>2016 - 17 (July to June)</option>
                                                    <option value="2017 - 18" @if( $businessmain->finance_time_main == '2017 - 18') {{ "selected" }} @endif>2017 - 18 (July to June)</option>
                                                </select>
                                            </div>
                                            <div class="col-md-8">
                                                <div class="row">

                                                    <div class="dollar-wraper">
                                                        <label for="aud" class="btn btn-primary">AUD 500 000 <input @if( $businessmain->amount == '500000') {{ "checked" }} @endif type="radio" name="amount[{{ $k }}]" id="aud" class="badgebox" value="500000"><span class="badge">&check;</span></label>


                                                        <label for="aud1" class="btn btn-primary">AUD 1 Million <input @if( $businessmain->amount == '1000000') {{ "checked" }} @endif type="radio" name="amount[{{ $k }}]" id="aud1" class="badgebox" value="1000000"><span class="badge">&check;</span></label>

                                                        <label for="aud2" class="btn btn-primary">AUD 1.5 Million <input @if( $businessmain->amount == '1500000') {{ "checked" }} @endif type="radio" name="amount[{{ $k }}]" id="aud2" class="badgebox" value="1500000"><span class="badge">&check;</span></label>

                                                        <label for="aud3" class="btn btn-primary">AUD 2 Million <input @if( $businessmain->amount == '2000000') {{ "checked" }} @endif type="radio" name="amount[{{ $k }}]" id="aud3" class="badgebox" value="2000000"><span class="badge">&check;</span></label>

                                                        <label for="aud4" class="btn btn-primary">AUD 3 Million Or Over <input @if( $businessmain->amount == '3000000') {{ "checked" }} @endif type="radio" name="amount[{{ $k }}]" id="aud4" class="badgebox" value="3000000"><span class="badge">&check;</span></label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-1">
                                                <input type="button" class="btn btn-default waves-light pull-right" id="add-business" value="+">
                                            </div>
                                        </div>
                                        <?php $k++ ;?>
                                        @endforeach
                                    @else
                                        <div class="form-group clearfix business-check">
                                            <div class="col-md-3">
                                                <select name="finance_time_main[1]" id="year_date" class="form-control">
                                                    <option value="2014 - 15">2014 - 15 (July to June)</option>
                                                    <option value="2015 - 16">2015 - 16 (July to June)</option>
                                                    <option value="2016 - 17">2016 - 17 (July to June)</option>
                                                    <option value="2017 - 18">2017 - 18 (July to June)</option>
                                                </select>
                                            </div>
                                            <div class="col-md-8">
                                                <div class="row">

                                                    <div class="dollar-wraper">
                                                        <label for="aud" class="btn btn-primary">AUD 500 000 <input type="radio" name="amount[1]" id="aud" class="badgebox" value="500000"><span class="badge">&check;</span></label>


                                                        <label for="aud1" class="btn btn-primary">AUD 1 Million <input type="radio" name="amount[1]" id="aud1" class="badgebox" value="1000000"><span class="badge">&check;</span></label>

                                                        <label for="aud2" class="btn btn-primary">AUD 1.5 Million <input type="radio" name="amount[1]" id="aud2" class="badgebox" value="1500000"><span class="badge">&check;</span></label>

                                                        <label for="aud3" class="btn btn-primary">AUD 2 Million <input type="radio" name="amount[1]" id="aud3" class="badgebox" value="2000000"><span class="badge">&check;</span></label>

                                                        <label for="aud4" class="btn btn-primary">AUD 3 Million Or Over <input type="radio" name="amount[1]" id="aud4" class="badgebox" value="3000000"><span class="badge">&check;</span></label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-1">
                                                <input type="button" class="btn btn-default waves-light pull-right" id="add-business" value="+">
                                            </div>
                                        </div>
                                    @endif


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
                                            <input type="text" name="business_name_sec" id="business_name_sec" class="form-control" value="{{ @$business_name_sec }}">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="trading_name_sec">Trading Name</label>
                                            <input type="text" name="trading_name_sec" id="trading_name_sec" class="form-control" value="{{ @$trading_name_sec }}">
                                        </div>
                                    </div>


                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <textarea name="address_sec" id="" rows="7" class="form-control" placeholder="Address"> {{ @$address_sec }} </textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type="text" name="tel_sec" id="tel_sec" class="form-control" placeholder="Tel:" value="{{ @$tel_sec }}">
                                                </div>

                                                <div class="form-group">
                                                    <input type="text" name="fax_sec" id="fax_sec" class="form-control" placeholder="Fax:" value="{{ @$fax_sec }}">
                                                </div>

                                                <div class="form-group">
                                                    <input type="text" name="website_sec" id="website_sec" class="form-control" placeholder="Website:" value="{{ @$website_sec }}">
                                                </div>

                                            </div>

                                        </div>
                                    </div>
                                    <div class="clearfix"></div>

                                    <h4>Shareholding in maSecondary business</h4>
                                    <hr>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="share_percent_sec">Sharholdeing(%)</label>
                                            <input type="number" name="share_percent_sec" id="share_percent_sec" class="form-control" step="1" min="0" value="{{ @$share_percent_sec }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">The shareholding percentage vary in the last four fiscal years ?</label>
                                            <div class="row">
                                                <div class="col-md-6">
                                                  <div class="input-group">
                                                      <div id="radioBtn" class="btn-group customradio">
                                                          <a class="btn btn-primary btn-sm @if(@$is_share_sec ==1){{ "active" }} 
                                                        @else {{ "notActive" }} @endif shar_persub" data-toggle="shar_per" data-title="1">YES</a>
                                                          <a class="btn btn-primary btn-sm @if(@$is_share_sec ==0){{ "active" }} 
                                                        @else {{ "notActive" }} @endif shar_persub" data-toggle="shar_per" data-title="0">NO</a>
                                                      </div>
                                                      <input type="hidden" name="is_share_sec" id="shar_per" value="@if(!empty($is_share_sec)){{ $is_share_sec }} @else {{ 0 }} @endif">
                                                  </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12" id="share_detailssub" style="@if(@$is_share_sec ==0){{ "display: none;" }} 
                                                        @else {{ "display: block;" }} @endif">
                                        <div class="form-group">
                                            <textarea name="share_details_sec" id="share_details_sec" rows="3" class="form-control" placeholder="Give Details">{{ @$share_details_sec }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="applicant_position_sec">What position does the applicant hold in the business</label>
                                            <input type="text" name="applicant_position_sec" id="applicant_position_sec" class="form-control" value="{{ @$applicant_position_sec }}">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="applicant_time_sec">How long has the applicant been with this business</label>
                                            <input type="text" name="applicant_time_sec" id="applicant_time_sec" class="form-control" value="{{ @$applicant_time_sec }}">
                                        </div>
                                    </div>

                                    <div class="clearfix"></div>

                                    <h4>Business description</h4>
                                    <hr>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="trading_start_year_sec">Year started trading</label>
                                            <input type="text" name="trading_start_year_sec" id="trading_start_year_sec" class="form-control" value="{{ @$trading_start_year_sec }}">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="number_of_employee_sec">Number of employess</label>
                                            <input type="number" step="1" min="0" name="number_of_employee_sec" id="number_of_employee_sec" class="form-control" value="{{ @$number_of_employee_sec }}">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="type_of_business_sec">Type of business</label>
                                            <input type="text" name="type_of_business_sec" id="type_of_business_sec" class="form-control" value="{{ @$type_of_business_sec }}">
                                        </div>
                                    </div>

                                    <div class="clearfix"></div>
                                    <h4>Business Financials <span class="disply">Annual turnover (total sales) in your <b>MAIN</b> business during the following four fiscal years (please check)</span></h4>

                                    <hr>

                                    @if( !empty( $business_finance_sec ))
                                        <?php $z=21; ?>
                                        @foreach( $business_finance_sec as $businesssec )
                                            <div class="form-group clearfix business-check">
                                                <div class="col-md-3">
                                                    <select name="finance_time_sec[{{ $z }}]" id="year_date_sub" class="form-control">
                                                        <option value="2014 - 15" @if( $businesssec->finance_time_sec == '2014 - 15') {{ "selected" }} @endif>2014 - 15 (July to June)</option>
                                                        <option value="2015 - 16" @if( $businesssec->finance_time_sec == '2015 - 16') {{ "selected" }} @endif>2015 - 16 (July to June)</option>
                                                        <option value="2016 - 17" @if( $businesssec->finance_time_sec == '2016 - 17') {{ "selected" }} @endif>2016 - 17 (July to June)</option>
                                                        <option value="2017 - 18" @if( $businesssec->finance_time_sec == '2017 - 18') {{ "selected" }} @endif>2017 - 18 (July to June)</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-8">
                                                    <div class="row">
                                                      <div class="dollar-wraper">
                                                          <label for="audsub" class="btn btn-primary">AUD 500 000 <input @if( $businesssec->amount_sec == '500000') {{ "checked" }} @endif type="radio" name="amount_sec[{{ $z }}]" id="audsub" class="badgebox" value="500000"><span class="badge">&check;</span></label>


                                                          <label for="audsub1" class="btn btn-primary">AUD 1 Million <input @if( $businesssec->amount_sec == '1000000') {{ "checked" }} @endif type="radio" name="amount_sec[{{ $z }}]" id="audsub1" class="badgebox" value="1000000"><span class="badge">&check;</span></label>

                                                          <label for="audsub2" class="btn btn-primary">AUD 1.5 Million <input @if( $businesssec->amount_sec == '1500000') {{ "checked" }} @endif type="radio" name="amount_sec[{{ $z }}]" id="audsub2" class="badgebox" value="1500000"><span class="badge">&check;</span></label>

                                                          <label for="audsub3" class="btn btn-primary">AUD 2 Million <input @if( $businesssec->amount_sec == '2000000') {{ "checked" }} @endif type="radio" name="amount_sec[{{ $z }}]" id="audsub3" class="badgebox" value="2000000"><span class="badge">&check;</span></label>

                                                          <label for="audsub4" class="btn btn-primary">AUD 3 Million Or Over <input @if( $businesssec->amount_sec == '3000000') {{ "checked" }} @endif type="radio" name="amount_sec[{{ $z }}]" id="audsub4" class="badgebox" value="3000000"><span class="badge">&check;</span></label>
                                                      </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-1">
                                                    <input type="button" class="btn btn-default waves-light pull-right" id="add-secondarybusiness" value="+">
                                                </div>
                                            </div>
                                        <?php $z++;?>
                                        @endforeach
                                    @else
                                    <div class="form-group clearfix business-check">
                                        <div class="col-md-3">
                                            <select name="finance_time_sec[1]" id="year_date_sub" class="form-control">
                                                <option value="2014 - 15">2014 - 15 (July to June)</option>
                                                <option value="2015 - 16">2015 - 16 (July to June)</option>
                                                <option value="2016 - 17">2016 - 17 (July to June)</option>
                                                <option value="2017 - 18">2017 - 18 (July to June)</option>
                                            </select>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="row">
                                              <div class="dollar-wraper">
                                                  <label for="audsub" class="btn btn-primary">AUD 500 000 <input type="radio" name="amount_sec[1]" id="audsub" class="badgebox" value="500000"><span class="badge">&check;</span></label>


                                                  <label for="audsub1" class="btn btn-primary">AUD 1 Million <input type="radio" name="amount_sec[1]" id="audsub1" class="badgebox" value="1000000"><span class="badge">&check;</span></label>

                                                  <label for="audsub2" class="btn btn-primary">AUD 1.5 Million <input type="radio" name="amount_sec[1]" id="audsub2" class="badgebox" value="1500000"><span class="badge">&check;</span></label>

                                                  <label for="audsub3" class="btn btn-primary">AUD 2 Million <input type="radio" name="amount_sec[1]" id="audsub3" class="badgebox" value="2000000"><span class="badge">&check;</span></label>

                                                  <label for="audsub4" class="btn btn-primary">AUD 3 Million Or Over <input type="radio" name="amount_sec[1]" id="audsub4" class="badgebox" value="3000000"><span class="badge">&check;</span></label>
                                              </div>
                                            </div>
                                        </div>

                                        <div class="col-md-1">
                                            <input type="button" class="btn btn-default waves-light pull-right" id="add-secondarybusiness" value="+">
                                        </div>
                                    </div>
                                    @endif


                                    
                                    <div class="col-md-12">
                                        <div class="form-group clearfix row " id="multi-secondarybusiness"></div>
                                    </div>

                                    <div class="clearfix"></div>
                                    <h4>Applicant's business career</h4>
                                    <hr>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                          <label for="business_career_sec">How long is the applicant's total business career</label>
                                            <input type="text" name="business_career_sec" id="business_career_sec" class="form-control" value="{{ @$business_career_sec }}">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                          <label for="criminal_offense_sec">Does the applicant's has any criminal offense?</label>
                                          <select name="criminal_offense_sec" id="criminal_offense_sec" class="form-control">
                                              <option value="0" @if( @$criminal_offense_sec == 0) {{ "selected" }} @endif>No</option>
                                              <option value="1" @if( @$criminal_offense_sec == 1) {{ "selected" }} @endif>Yes</option>
                                          </select>
                                        </div>
                                    </div>

                                    <div class="clearfix"></div>
                                    <h4>Total Assets</h4>
                                    <hr>
                                    <p>Net business and personal assets of you and your partner combined in each of the preceding two years of at least <span class="display">(please check one of the following)</span>:</p>
                                    <div class="col-md-12">
                                      <div class="form-group"> 
                                          <div class="dollar-wraper">
                                              <label for="financial_assets" class="btn btn-primary">Less than 1.25M <input @if( @$financial_assets_sec == '1.25') {{ "checked" }} @endif type="radio" name="financial_assets_sec" id="financial_assets" class="badgebox" value="1.25"><span class="badge">&check;</span></label>


                                              <label for="financial_assets_sec" class="btn btn-primary">At least 1.25M <input @if( @$financial_assets_sec == '1.251') {{ "checked" }} @endif type="radio" name="financial_assets_sec" id="financial_assets_sec" class="badgebox" value="1.251"><span class="badge">&check;</span></label>

                                              <label for="financial_assets3" class="btn btn-primary">At least 1.75M <input @if( @$financial_assets_sec == '1.75') {{ "checked" }} @endif type="radio" name="financial_assets_sec" id="financial_assets3" class="badgebox" value="1.75"><span class="badge">&check;</span></label>

                                              <label for="financial_assets4" class="btn btn-primary">At least 2.25M <input @if( @$financial_assets_sec == '2.25') {{ "checked" }} @endif type="radio" name="financial_assets_sec" id="financial_assets4" class="badgebox" value="2.25"><span class="badge">&check;</span></label>

                                              <label for="financial_assets5" class="btn btn-primary">At least 2.75M <input @if( @$financial_assets_sec == '2.75') {{ "checked" }} @endif type="radio" name="financial_assets_sec" id="financial_assets5" class="badgebox" value="2.75"><span class="badge">&check;</span></label>
                                          </div>
                                      </div>
                                    </div>

                                    <div class="clearfix"></div>
                                      <h4>Additional Information</h4>
                                      <hr>
                                      <div class="col-md-12">
                                          <div class="form-group">
                                              <textarea name="additional_information_sec" id="additional_information_sec" rows="4" class="form-control">{{ @$additional_information_sec }}</textarea>
                                          </div>
                                      </div>
                                      <div class="clearfix"></div>
                                      <div class="clearfix">
                                          <hr>
                                          <div class="form-group text-right">
                                              {{-- <input type="submit" value="Skip & Save" name="saveskip" class="btn btn-primary"> --}}

                                              <input type="submit" value="Update With Business Information" class="btn btn-primary" name="business_information">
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

.heading-title{
  font-size:18px;
  font-weight:500;
  margin-top:-10px;
  color: #0c0c0c;
}

.badge-info, .label-info {
    background-color: #afc0d0;
}

.well {
    min-height: 20px;
    padding: 19px;
    margin-bottom: 20px;
    background-color: #f5f5f5;
    border: 1px solid #bbd1e2;
    border-radius: 4px;
    -webkit-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.05);
    box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.05);
}

</style>
@endpush
@push('js')
  <script src="{{ asset('/admin/assets/js/inputmask.js') }}"></script>
  <script src="{{ asset('/admin/assets/js/jquery.inputmask.js') }}"></script>
  <script src="{{ asset('/admin/assets/js/autoNumeric.js') }}"></script>
  <script src="{{ asset('/admin/assets/js/form-mask.js') }}"></script>
  <script src="{{ asset('/js/select2.full.min.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>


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
    $('#my-select2').select2();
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

  <script type="text/javascript">
    $(function(){

       $('.addMoreAcademic').on('click', function(){

            var last_index=$('.academicAppendDiv').last().index(); 
            //alert(last_index);

            var cloned=$('.academicAppendDiv').last().clone(true);

            cloned.find(".remove_from_list_academic_div" ).removeClass('d-none');

            cloned.find(".aindex" ).attr('name', "academic["+(last_index+1)+"][index]").val(last_index+1);

            cloned.find(".level_id" ).attr('name', "academic["+(last_index+1)+"][level_id]").val('');

            cloned.find(".university_id" ).attr('name', "academic["+(last_index+1)+"][university_id]").val('');

            //cloned.find(".duration" ).attr('name', "academic["+(last_index+1)+"][duration]");

            cloned.find(".subject" ).attr('name', "academic["+(last_index+1)+"][subject]").val('');

            cloned.find(".result" ).attr('name', "academic["+(last_index+1)+"][result]").val(''); 
            cloned.find(".paasing_year" ).attr('name', "academic["+(last_index+1)+"][paasing_year]").val('');
             

            cloned.appendTo("#academic_more"); 

        });



    $('.remove_from_list_academic_div').on('click', function(){

     $(this).closest('.academicAppendDiv').remove();

    });



      ////////////////////////////////////////////////////////// 
 
        $('.addMoreEmployeement').on('click', function(){

            var last_index=$('.employeementAppendDiv').last().index();   

            var cloned=$('.employeementAppendDiv').last().clone(true);

            cloned.find(".remove_from_list_div" ).removeClass('hidden');

            cloned.find(".index" ).attr('name', "employeement["+(last_index+1)+"][index]").val(last_index+1);

            cloned.find(".designation" ).attr('name', "employeement["+(last_index+1)+"][designation]").val('');

            cloned.find(".job_category_department" ).attr('name', "employeement["+(last_index+1)+"][job_category_department]").val('');

            //cloned.find(".duration" ).attr('name', "employeement["+(last_index+1)+"][duration]"); 
            cloned.find(".start_date" ).attr('name', "employeement["+(last_index+1)+"][start_date]").val(''); 
            cloned.find(".end_date" ).attr('name', "employeement["+(last_index+1)+"][end_date]").val(''); 
            cloned.find(".company" ).attr('name', "employeement["+(last_index+1)+"][company]").val('');
            cloned.find(".company_address" ).attr('name', "employeement["+(last_index+1)+"][company_address]").val('');

            cloned.appendTo("#employeement_more");

        });


///////////////////// Remove div ///////////////////////////////

        $('.remove_from_list_div').on('click', function(){

           $(this).closest('.employeementAppendDiv').remove();

        });


////////////////////// Dynamic Datepicker Added /////////////////////////////

        $('body').on('focus',".start_date", function(){  
             $(this).flatpickr({
                allowInput: true,
                dateFormat:"d/m/Y", 
              });  
           });
        
        $('body').on('focus',".end_date", function(){  
             $(this).flatpickr({
                allowInput: true,
                dateFormat:"d/m/Y", 
              });  
        });


//   $('body').on('focus',".start_date", function(){  
//      $(this).removeClass('hasDatepicker').removeAttr('id').datepicker({
//          dateFormat : 'dd/mm/yy',
//          changeMonth : true,
//          changeYear : true,
//          yearRange: '-100y:c+nn',
          
//       });  
//   }); 

//   $('body').on('focus',".end_date", function(){  
//      $(this).removeClass('hasDatepicker').removeAttr('id').datepicker({
//          dateFormat : 'dd/mm/yy',
//          changeMonth : true,
//          changeYear : true,
//          yearRange: '-100y:c+nn',
          
//       });  
//   });

//////////////////////// is_spouse show/hide ////////////////////////

 $('.is_spouse').click(function() {
     var spouseControl = $(this).data('title'); 
     if ( spouseControl == 0 ) {
          $('.spouse-area').slideUp();
     } else {
          $('.spouse-area').removeClass('disabled:none');
          $('.spouse-area').slideDown();
     }
  });    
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

       
            // var current_active = $("ul.setup-panel li.active a");
            // var current_active_id=current_active.data("id");
            // $('ul.setup-panel li:eq('+current_active_id+')').removeClass('disabled');
            // $('ul.setup-panel li a[href="#step-'+(current_active_id-1)+'"]').trigger('click');
        
          
          $('ul.setup-panel li.active a').trigger('click');
          
          // DEMO ONLY //
            
          // var  current_active = $("ul.setup-panel li.active");
            
          $('#activate-step').on('click', function(e) {

              // validation code here 
              function validateEmail($email) {
               var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
               return emailReg.test( $email );
             }



              var first_name  = jQuery('#first_name').val();
              // var last_name   = jQuery('#last_name').val();
              var email       = jQuery('#email').val();
              var phone       = jQuery('#phone').val();
              
              if ( first_name == '' ) {
                 alert('First name can not be empty');
                 return false;
              // } else if( last_name == '' ) {
              //     alert('Last name can not be empty');
              //     return false;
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
                  //alert(current_active_id); 
                
                  $('ul.setup-panel li:eq('+current_active_id+')').removeClass('disabled');
                  $('ul.setup-panel li a[href="#step-'+(current_active_id+1)+'"]').trigger('click');
                   
                  return false;
              }

             
          });
              $('#back-step').on('click', function(e) {
                  current_active = $("ul.setup-panel li.active");
                  current_active_id=current_active.data("id");
                  
              $('ul.setup-panel li a[href="#step-'+(current_active_id-1)+'"]').trigger('click');
              return false;
             
          });    
      });

    </script>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script>
        (function($){
            jQuery(document).ready(function(){
                var d = 1;
                jQuery('#add-file').click(function(){
                  d++;
                    var html = ''
                     html = '<div class="alert alert-info clearfix custom-alert" role="alert">'+
                                '<button type="button" class="close" data-dismiss="alert" aria-label="Close">'+
                                    '<i class="btn btn-danger remove-file pull-right"><i class="fa fa-minus" aria-hidden="true"></i></i>'+
                                '</button>';
                    html += '<div class=""><div class="col-md-4">'+
                              '<select name="degree['+d+']" id="degree'+d+'" class="form-control">'+
                                  '<option value="1">Masters In</option>'+
                                  '<option value="2">Bachelor In</option>'+
                                  '<option value="3">Any Other Degree</option>'+
                              '</select>'+
                            '</div>';
                    html += '<div class="col-md-4"><input type="text" name="university['+d+']" id="university'+d+'"'+
                            'class="form-control" placeholder="University"></div><div class="col-md-2"><input type="number" name="program_duration['+d+']" value="" min="0" step="1" id="program'+d+'" class="form-control" placeholder="Duration"></div></div>';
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
                              '<select name="finance_time_main['+i+']" id="year_date'+i+'" class="form-control">'+
                                  '<option value="2014 - 15">2014 - 15 (July to June)</option>'+
                                  '<option value="2015 - 16">2015 - 16 (July to June)</option>'+
                                  '<option value="2016 - 17">2016 - 17 (July to June)</option>'+
                                  '<option value="2017 - 18">2017 - 18 (July to June)</option>'+
                              '</select>'+
                            '</div>';


                      html += '<div class="col-md-8">';
                      html += '<div class="row">';


                      html += '<div class="dollar-wraper">'+
                                '<label for="finance'+i+'" class="btn btn-primary">AUD 500 000 <input type="radio" name="amount['+i+']" id="finance'+i+'" class="badgebox" value="500000"><span class="badge">&check;</span></label>'+


                                    '<label for="finance1'+i+'" class="btn btn-primary">AUD 1 Million <input type="radio" name="amount['+i+']" id="finance1'+i+'" class="badgebox" value="1"><span class="badge">&check;</span></label>'+

                                    '<label for="finance2'+i+'" class="btn btn-primary">AUD 1.5 Million <input type="radio" name="amount['+i+']" id="finance2'+i+'" class="badgebox" value="1500000"><span class="badge">&check;</span></label>'+

                                    '<label for="finance3'+i+'" class="btn btn-primary">AUD 2 Million <input type="radio" name="amount['+i+']" id="finance3'+i+'" class="badgebox" value="2000000"><span class="badge">&check;</span></label>'+

                                    '<label for="finance4'+i+'" class="btn btn-primary">AUD 3 Million Or Over <input type="radio" name="amount['+i+']" id="finance4'+i+'" class="badgebox" value="3000000"><span class="badge">&check;</span></label>'+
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
                                '<select name="finance_time_sec['+ii+']" id="year'+ii+'" class="form-control">'+
                                    '<option value="2014 - 15">2014 - 15 (July to June)</option>'+
                                    '<option value="2015 - 16">2015 - 16 (July to June)</option>'+
                                    '<option value="2016 - 17">2016 - 17 (July to June)</option>'+
                                    '<option value="2017 - 18">2017 - 18 (July to June)</option>'+
                                '</select>'+
                              '</div>';


                        html += '<div class="col-md-8">';
                        html += '<div class="row">';


                        html += '<div class="dollar-wraper">'+
                                  '<label for="finance_sub'+ii+'" class="btn btn-primary">AUD 500 000 <input type="radio" name="amount_sec['+ii+']" id="finance_sub'+ii+'" class="badgebox" value="500000"><span class="badge">&check;</span></label>'+

                                      '<label for="finance_sub1'+ii+'" class="btn btn-primary">AUD 1 Million <input type="radio" name="amount_sec['+ii+']" id="finance_sub1'+ii+'" class="badgebox" value="1000000"><span class="badge">&check;</span></label>'+

                                      '<label for="finance_sub2'+ii+'" class="btn btn-primary">AUD 1.5 Million <input type="radio" name="amount_sec['+ii+']" id="finance_sub2'+ii+'" class="badgebox" value="1500000"><span class="badge">&check;</span></label>'+

                                      '<label for="finance_sub3'+ii+'" class="btn btn-primary">AUD 2 Million <input type="radio" name="amount_sec['+ii+']" id="finance_sub3'+ii+'" class="badgebox" value="2000000"><span class="badge">&check;</span></label>'+

                                      '<label for="finance_sub4'+ii+'" class="btn btn-primary">AUD 3 Million Or Over <input type="radio" name="amount_sec['+ii+']" id="finance_sub4'+ii+'" class="badgebox" value="3000000"><span class="badge">&check;</span></label>'+
                                  '</div>';
                       
                      html += '</div>';
                      html += '</div>';

                  jQuery('#multi-secondarybusiness').append(html);
                  });


            });


        

          
    
        }(jQuery));
        
    $(function(){
        $("#rkdate, .sp_start_date, .sp_end_date, .spouse_marrige_date").flatpickr({
            allowInput: true,
            dateFormat:"d/m/Y",
        }); 
     
    });

//   $( "#rkdate" ).datepicker({
//       dateFormat : 'dd/mm/yy',
//       changeMonth : true,
//       changeYear : true,
//       yearRange: '-100y:c+nn',
//       maxDate: '-1d'
//   });


// $( ".sp_start_date, .sp_end_date, .spouse_marrige_date" ).datepicker({
//     dateFormat : 'dd/mm/yy',
//     changeMonth : true,
//     changeYear : true,
//     yearRange: '-100y:c+nn',
//     maxDate: '-1d'
// });
    </script><!-- Right Sidebar -->
  @endpush
@endsection
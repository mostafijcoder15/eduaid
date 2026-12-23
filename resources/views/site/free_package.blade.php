@extends('site.layout')
@section('head')
    <title>{{$page_title}}</title>
    <link rel="stylesheet" href="{{asset('site/css/select2.min.css')}}">
    <style type="text/css">
        .select2-container--default .select2-selection--multiple {
            background-color: #f2f2f2 !important;
            border: 1px solid #d5d5d5 !important;
        }
    </style>
@endsection
@section('content')
<div class="breadcumb-area bg-with-black">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcumb">
                    <h2 class="name">{{$page_name}}</h2>
                    <ul class="links">
                        <li><a href="{{route('site-home')}}">Home</a></li>
                        <li><a href="#">{{$page_name}}</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="about-tab-area">
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <h3>Package: {{$package->name}} (for {{$package->package_for}} @if($package->package_for=='Student-Visa'){{':: '.$package->type.' Students'}}@endif)</h3>
                <div class="about_content">
                    <p>{!! $package->description !!}</p>
                </div>
                <br>
                @if($package->package_for == 'Skilled-Migration')
                <div class="sc-contact-form">
                    <div class="row">
                        <div class="col-md-8 offset-md-2">
                            <div class="cf-msg"></div>
                            <form id="myform" action="{{url('/aus_online_assessment')}}" method="POST" class="form-horizontal" role="form" enctype="multipart/form-data">
                                <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
                                <div class="row">
                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="cf-box">

                                           <select name="aus_country" required="required">
                                                <option>------Your Country of Citizenship------</option>
                                                @foreach($countries as $country)
                                                 <option value="{{ $country->id}}">{{ $country->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="cf-box">
                                            <input placeholder="Your Name*" id="aus_name" name="aus_name" required="" type="text">
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="cf-box">
                                            <input placeholder="E-mail Address*" id="aus_email" name="aus_email" required="" type="text">
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="cf-box">
                                            <input placeholder="Contact Number*" id="aus_mob" name="aus_mob" required="" type="text">
                                        </div>
                                    </div>

                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="cf-box dob">
                                            <p class="text text-left" for="name">Date of Birth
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
                                            <select name="aus_occupation"  id="aus_occupation" class="" required="required">
                                                <option name="" value="0"> --  Your Current Occupation --</option>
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
                                    <!--Have you ever been to Australia?--->

                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="cf-box">
                                            <p class="text text-left">Have you ever been to Australia?</p>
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

                                    <div id="isAustralia_div" style="display: none; width: 100%;">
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
                                                <p class="text text-left" for="name"> Professional Year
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
                                            <span id="submit-btn" class="cont-submit btn-contact">SUBMIT</span>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @else
                <div class="sc-contact-form">
                    <div class="row">
                        <div class="col-md-8 offset-md-2">
                            <div class="cf-msg"></div>
                            <form id="myform" action="{{url('/online_visa')}}" method="POST" class="form-horizontal" role="form" enctype="multipart/form-data">
                                <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
                                <div class="row">
                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="cf-box">
                                            <input placeholder="Your Name*" id="aus_name" name="aus_name" required="" type="text">
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="cf-box">
                                            <input placeholder="E-mail Address*" id="aus_email" name="aus_email" required="" type="text">
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="cf-box">
                                            <input placeholder="Contact Number*" id="aus_mob" name="aus_mob" required="" type="text">
                                        </div>
                                    </div>

                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="cf-box">

                                           <select name="aus_country" required="required">
                                                <option>------Country of Passport------</option>
                                                @foreach($countries as $country)
                                                 <option value="{{ $country->name}}">{{ $country->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="cf-box">
                                            <select name="program">
                                                <option>------Preferred Program------</option>
                                                <option value="Diploma/Advanced Diploma">Diploma/Advanced Diploma</option>
                                                <option value="Bachelor’s">Bachelor’s</option>
                                                <option value="Master’s">Master’s</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="cf-box">
                                            <input placeholder="Preferred Institution (Optional)" id="institution" name="institution" type="text">
                                        </div>
                                    </div>

                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="cf-box">
                                            <p class="text text-left">Preferred State/Territory:</p>
                                            <select name="state[]" multiple="" id="state">
                                                <option value="NSW">NSW</option>
                                                <option value="VIC">VIC</option>
                                                <option value="SA">SA</option>
                                                <option value="WA">WA</option>
                                                <option value="QLD">QLD</option>
                                                <option value="TAS">TAS</option>
                                                <option value="NT">NT</option>
                                                <option value="ACT">ACT</option>
                                            </select>
                                        </div>
                                    </div>

                                    <input type="hidden" name="package_type" value="{{$package->type}}">

                                    @if($package->type == 'Onshore')
                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="cf-box">
                                            <p class="text text-left">Do you want to change program?</p>
                                            <select class="sel-aus-cls" name="change_program">
                                                <option value="No">
                                                    No
                                                </option>
                                                <option value="Yes">
                                                    Yes
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="cf-box">
                                            <p class="text text-left">Do you want to change provider?</p>
                                            <select class="sel-aus-cls" name="change_provider">
                                                <option value="No">
                                                    No
                                                </option>
                                                <option value="Yes">
                                                    Yes
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="cf-box">
                                            <p class="text text-left">Do you want to enrol in the Professional Year?</p>
                                            <select class="sel-aus-cls" name="enrol_year">
                                                <option value="No">
                                                    No
                                                </option>
                                                <option value="Yes">
                                                    Yes
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    @endif

                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="cf-box">
                                            <p class="text text-left">Do you have any English proficiency test score? (e.g. IELTS, PTE etc.)</p>
                                            <select class="sel-aus-cls" id="isIelts">
                                                <option value="0">
                                                    No
                                                </option>
                                                <option value="1">
                                                    Yes
                                                </option>
                                            </select>
                                        </div>
                                    </div>

                                    <div id="isIelts_div" style="display: none; width: 100%;">
                                        <div class="col-lg-12 col-sm-12 col-12">
                                            <div class="cf-box">
                                                <input placeholder="English Proficiency Test Score (Optional)" id="ielts" name="ielts" type="text">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="row">
                                            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-7">
                                               <p style="font-size: 14px;line-height: 35px;">Attach Resume (Optional)</p> 
                                            </div>
                                            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-5">
                                                 <div class="cf-box">
                                                    <input type="file" name="aus_file" style="width: 100%;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="cf-box">
                                            <textarea style="height: auto;" placeholder="Message Box (Optional)" rows="4" id="msg" name="msg"></textarea>
                                        </div>
                                    </div>


                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="cf-box">
                                            <input type="submit" class="cont-submit btn-contact" value="SUBMIT" />
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@if($package->package_for == 'Skilled-Migration')
@push('js')
<script>
    $('#age_range').on('change', function(){
        var selected = $('#age_range option:selected').html();
        $('#age_range_value').val(selected);
    });
    $('#aus_occupation').on('change', function(){
        var selected = $('#aus_occupation option:selected').html();
        $('#occupation_value').val(selected);
    });

    $('#submit-btn').on('click', function(e){
        e.preventDefault();

        var name = $('#aus_name').val();
        var email = $('#aus_email').val();
        var mob = $('#aus_mob').val();

        if(name != '' && email != '' && mob != ''){
            $.ajax({
                url:'http://website.eduaid.net/api/test123',
                data:new FormData($("#myform")[0]),
                dataType:'json',
                async:false,
                type:'post',
                processData: false,
                contentType: false,
                success:function(response){
                    console.log(response);
                },
            });
            $("#myform").submit();
        }else{
            alert('Warning : Required Field Empty!');
        }
    });

    $('#isAustralia').on('change',function(){
        var check = $('#isAustralia option:selected').val();
        if(check == 0){
            $('#isAustralia_div').hide('slow');
        }else{
            $('#isAustralia_div').show('slow');
        }
    });
</script>
@endpush
@else
@push('js')
<script src="{{asset('site/js/select2.min.js')}}"></script>
<script>
    $(document).ready(function() {
        $('#state').select2();
    });
    $('#isIelts').on('change',function(){
        var check = $('#isIelts option:selected').val();
        if(check == 0){
            $('#isIelts_div').hide('slow');
        }else{
            $('#isIelts_div').show('slow');
        }
    });
</script>
@endpush
@endif
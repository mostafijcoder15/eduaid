@extends('site.layout')
@section('head')

	<title>Privacy Policy</title>
	<meta property="og:title" content="Privacy Policy">
	<meta property="og:image" content="https://www.eduaid.net/site/img/seo/default.jpg">
	<meta name="description" content="We excel your Immigration opportunities like business migration & skilled migration to Australia, Canada and New Zealand.">
	<meta name="keywords" content="immigration to australia, australia visa, australian tourist visa, australia visitor visa, working holiday visa australia, working visa australia, australia permanent residency, visa for canada, migrate to australia, australia pr points, immigration to canada, visa us australia, migration agent, australia pr, australian embassy, lawyer immigration, australian visa application, sponsorship visa australia">
	<link rel="canonical" href="https://www.eduaid.net/privacy-policy"/>
	<meta property="og:url" content="https://www.eduaid.net/privacy-policy">
    <meta property="og:description" content="Business Migration | Skilled Migration | Family Migration">
    <meta name="twitter:title" content="business migration to australia" />
    <meta name="twitter:description" content="Business Migration to Australia | Business Migration to Canada | Skilled Migration to Australia | Skilled Migration to Canada">
    <meta name="twitter:image:src" content="https://www.eduaid.net/site/img/seo/default.jpg">
    <meta name="twitter:image:alt" content="business migration">
    
    


@endsection
@section('content')
	<!-- breadcumb-area-start -->
	<div class="breadcumb-area bg-with-black">
		<div class="container">
			<div class="row">
				<div class="col-12">
					<div class="breadcumb">
						<h1 class="name">Privacy Policy</h1>
						<ul class="links">
							<li><a href="{{route('site-home')}}">Home</a></li>
							<li><a href="#">Privacy Policy</a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	   

	<!-- breadcumb-area-end -->
	<!-- about-tab-area-start -->
	
	<div class="about-tab-area">
		<div class="container">
			 <div class="row">
				<div class="col-lg-12">
					<div class="about_content text-center">
						<p> eduaid Immigration Services is committed to providing you with the best possible customer service experience. At eduaid Immigration Services, we are serious about privacy and the security of your information. As a regulated Australian service provider, we are bound by the Privacy Act 1998 (Cth) and the National Privacy Principles (“NPPs”). We are committed to protecting the personal information that we hold about you. </p>
						<p>
At eduaid, accessible from www.eduaid.net, one of our main priorities is the privacy of our visitors. This Privacy Policy document contains types of information that is collected and recorded by eduaid and how we use it.
If you have additional questions or require more information about our Privacy Policy, do not hesitate to contact us. </p>
 
<h6>Collection of your Personal information </h6>
<p>
 
eduaid Immigraion Services only collects personal information that is reasonably necessary for us to provide you with our services. The kind of personal information we collect and hold will depend upon the type of services that you request from us and may include: your name, date of birth, address, contact details and relevant identification documents including immigration information.  </p>
<p>

eduaid follows a standard procedure of using log files. These files log visitors when they visit websites. All hosting companies do this and a part of hosting services' analytics. The information collected by log files include internet protocol (IP) addresses, browser type, Internet Service Provider (ISP), date and time stamp, referring/exit pages, and possibly the number of clicks. These are not linked to any information that is personally identifiable. The purpose of the information is for analyzing trends, administering the site, tracking users' movement on the website, and gathering demographic information.
 
</p>
<h6>
Use of your Personal information </h6>
<p>
 
eduaid Immigration Services collects your personal information in a number of ways including:
<ul>
<li>	directly from you (including via your advisers), such as when you provide the information by phone, email or in a form; </li>
<li>	from other migration agencies where permitted by law; and </li>
<li>	from third parties as required in order to fulfill our duties to you as your service provider. </li>
</ul>
We will not, however, use your personal information other than for:
<ul>
<li>	a purpose you would reasonably expect;</li>
<li>	a purpose required or permitted by law; or </li>
<li>	a purpose otherwise authorized by you. </li>
</ul>
<h6>
Third Party Privacy Policies </h6>
<p>
eduaid's Privacy Policy does not apply to other advertisers or websites. Thus, we are advising you to consult the respective Privacy Policies of these third-party ad servers for more detailed information. It may include their practices and instructions about how to opt-out of certain options. You may find a complete list of these Privacy Policies and their links here: Privacy Policy Links. <br>
You can choose to disable cookies through your individual browser options. To know more detailed information about cookie management with specific web browsers, it can be found at the browsers' respective websites. What Are Cookies? </p>
<h6>
Online Privacy Policy Only </h6>
<p>
This Privacy Policy applies only to our online activities and is valid for visitors to our website with regards to the information that they shared and/or collect in eduaid. This policy is not applicable to any information collected offline or via channels other than this website.
Changes to this Privacy Policy <br>
 
eduaid Immigration Services reserves the right to make amendments to this Privacy Policy at any time. If you have objections to the Privacy Policy, you should not access or use the Site. </p>
 
<h6>Accessing Your Personal Information </h6>
 <p>
You have a right to access your personal information, subject to exceptions allowed by law. If you would like to do so, please let us know. You may be required to put your request in writing for security reasons.  </p>
 
<h6>Contacting us </h6>
<p>
 
eduaid Immigration Services welcomes your comments regarding this Privacy Policy. If you have any questions about this Privacy Policy and would like further information, please contact us by any of the following means during business hours Monday to Friday.
 <br>
Consent <br>
By using our website, you hereby consent to our Privacy Policy and agree to its Terms and Conditions. <br> <br>
 
Call +61 3 9982 4458 <br>
E-mail: info@eduaid.net <br>
Post: Attn: Privacy Policy,<br>
eduaid Immigration Services<br> <br>

Level 6, 313 La Trobe Street<br>
Melbourne, Victoria, Australia

</p>

					</div>
				</div>
			</div>
			
		</div>
	</div>
	<!-- about-tab-area-end -->
	<!-- about-video-area-start -->

@endsection

@push('js')
<script>
	$(document).ready(function () {
		if($(window).width() > 767){
			setTimeout(function () {
				set_box();
			},1000);
		}
	});

	function set_box() {
		var max = 0;
		$('.box-mar').each(function(){
			var curr = parseInt($(this).css('height'));
			if(curr > max){
				max = curr;
			}
		});
		$('.box-mar').css('height',max);
	}
</script>

@endpush
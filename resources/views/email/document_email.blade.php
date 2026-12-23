@extends('email.master')
@section('content')
	<center>
    	<table border="0" cellpadding="0" cellspacing="0" height="100%" width="100%" id="backgroundTable">
        	<tr>
            	<td align="center" valign="top">
                    
                	<table border="0" style="margin-top:2%" cellpadding="0" cellspacing="0" width="600" id="templateContainer">
                    	<tr>
                        	<td align="center" valign="top">
                                <!-- // Begin Template Header \\ -->
                            	<table border="0" cellpadding="0" cellspacing="0" width="600" id="templateHeader">
                                    <tr>
                                        <td class="headerContent">
                                        
                                        	<!-- // Begin Module: Standard Header Image \\ -->
                                        	{{-- <img src="{{ $message->embed($logo_path) }}" style="max-width:600px;margin-top: 2%" id="headerImage campaign-icon" mc:label="header_image" mc:edit="header_image" mc:allowdesigner mc:allowtext /> --}}
                                        	<!-- // End Module: Standard Header Image \\ -->
                                        
                                        </td>
                                    </tr>
                                </table>
                                <!-- // End Template Header \\ -->
                            </td>
                        </tr>
                    	<tr>
                        	<td align="center" valign="top">
                                <!-- // Begin Template Body \\ -->
                            	<table border="0" cellpadding="0" cellspacing="0" width="600" id="templateBody">
                                	<tr>
                                        <td valign="top" class="bodyContent">
                            
                                            <!-- // Begin Module: Standard Content \\ -->
                                            <table border="0" cellpadding="20" cellspacing="0" width="100%">
                                                <tr>
                                                    <td valign="top">
                                                        <div mc:edit="std_content00">
                                                            {!! $msg !!}
                                                        </div>
                                                        <P>Please <a href="http://www.revinr.com/crm_new/{{ $documentName }}"  download="{{ $documentName }}" target="_blank">click herer</a> for download your file</P>
													</td>
                                                </tr>
                                            </table>
                                            <!-- // End Module: Standard Content \\ -->
                                            
                                        </td>
                                    </tr>
                                </table>
                                <!-- // End Template Body \\ -->
                            </td>
                        </tr>
                    	<tr>
                        	<td align="center" valign="top">
                                <!-- // Begin Template Footer \\ -->
                            	<table border="0" cellpadding="10" cellspacing="0" width="600" id="templateFooter">
                                	<tr>
                                    	<td valign="top" class="footerContent">
                                        
                                            <!-- // Begin Module: Standard Footer \\ -->
                                            <table border="0" cellpadding="10" cellspacing="0" width="100%">
                                                <tr>
                                                    <td colspan="2" valign="middle" id="social">
                                                        <div mc:edit="std_social">
                                                            &nbsp;@if($twitter !='')<a href="{{ $twitter }}">Follow Us on witter</a>@endif | @if($facebook !='')<a href="{{ $facebook }}">Follow Us on Facebook</a>@endif | @if($g_plus !='')<a href="{{ $g_plus }}">Follow Us on Google +</a>@endif | @if($linkedin !='')<a href="{{ $linkedin }}">Follow Us on Linkedin +</a>@endif&nbsp;
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td valign="top" width="350">
                                                        <div mc:edit="std_footer">
															<em>Copyright &copy; {{ date('Y',time()) }} {{ $system_name }}, All rights reserved.</em>
															<br />
															<strong>Phone: </strong> {{ $system_phone }}
															<br />
                                                            <strong>Address: </strong> {{ $system_address }}
                                                            <br />
															<strong>Our mailing address is:</strong>
															<br />
															{{ $system_email }} 
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" valign="middle" id="utility">
                                                        <div mc:edit="std_utility">
                                                            &nbsp;<a href="*|UNSUB|*">unsubscribe from this list</a> | <a href="*|UPDATE_PROFILE|*">update subscription preferences</a>&nbsp;
                                                        </div>
                                                    </td>
                                                </tr>
                                            </table>
                                            <!-- // End Module: Standard Footer \\ -->
                                        
                                        </td>
                                    </tr>
                                </table>
                                <!-- // End Template Footer \\ -->
                            </td>
                        </tr>
                    </table>
                    <br />
                </td>
            </tr>
        </table>
    </center>
@endsection
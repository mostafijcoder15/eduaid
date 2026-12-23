<!doctype html>
<html>
<head>

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Revinr</title>
    <style>
        /* -------------------------------------
            GLOBAL RESETS
        ------------------------------------- */
        img {
            border: none;
            -ms-interpolation-mode: bicubic;
            max-width: 100%; }

        body {
            background-color: #f6f6f6;
            font-family: sans-serif;
            -webkit-font-smoothing: antialiased;
            font-size: 14px;
            line-height: 1.4;
            margin: 0;
            padding: 0;
            -ms-text-size-adjust: 100%;
            -webkit-text-size-adjust: 100%; }

        table {
            border-collapse: separate;
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
            width: 100%; }
        table td {
            font-family: sans-serif;
            font-size: 14px;
            vertical-align: top; }

        /* -------------------------------------
            BODY & CONTAINER
        ------------------------------------- */

        .body {
            background-color: #f6f6f6;
            width: 100%; }

        /* Set a max-width, and make it display as block so it will automatically stretch to that width, but will also shrink down on a phone or something */
        .container {
            display: block;
            Margin: 0 auto !important;
            /* makes it centered */
            max-width: 580px;
            padding: 10px;
            width: 580px; }

        /* This should also be a block element, so that it will fill 100% of the .container */
        .content {
            box-sizing: border-box;
            display: block;
            Margin: 0 auto;
            max-width: 580px;
            padding: 10px; }

        /* -------------------------------------
            HEADER, FOOTER, MAIN
        ------------------------------------- */
        .main {
            background: #fff;
            border-radius: 3px;
            width: 100%; }

        .wrapper {
            box-sizing: border-box;
            padding: 20px; }

        .footer {
            clear: both;
            padding-top: 10px;
            text-align: center;
            width: 100%; }
        .footer td,
        .footer p,
        .footer span,
        .footer a {
            color: #999999;
            font-size: 12px;
            text-align: center; }

        /* -------------------------------------
            TYPOGRAPHY
        ------------------------------------- */
        h1,
        h2,
        h3,
        h4 {
            color: #000000;
            font-family: sans-serif;
            font-weight: 400;
            line-height: 1.4;
            margin: 0;
            Margin-bottom: 30px; }

        h1 {
            font-size: 35px;
            font-weight: 300;
            text-align: center;
            text-transform: capitalize; }

        p,
        ul,
        ol {
            font-family: sans-serif;
            font-size: 14px;
            font-weight: normal;
            margin: 0;
            Margin-bottom: 15px; }
        p li,
        ul li,
        ol li {
            list-style-position: inside;
            margin-left: 5px; }

        a {
            color: #3498db;
            text-decoration: underline; }

        /* -------------------------------------
            BUTTONS
        ------------------------------------- */
        .btn {
            box-sizing: border-box;
            width: 100%; }
        .btn > tbody > tr > td {
            padding-bottom: 15px; }
        .btn table {
            width: auto; }
        .btn table td {
            background-color: #ffffff;
            border-radius: 5px;
            text-align: center; }
        .btn a {
            background-color: #ffffff;
            border: solid 1px #3498db;
            border-radius: 5px;
            box-sizing: border-box;
            color: #3498db;
            cursor: pointer;
            display: inline-block;
            font-size: 14px;
            font-weight: bold;
            margin: 0;
            padding: 12px 25px;
            text-decoration: none;
            text-transform: capitalize; }

        .btn-primary table td {
            background-color: #3498db; }

        .btn-primary a {
            background-color: #3498db;
            border-color: #3498db;
            color: #ffffff; }

        /* -------------------------------------
            OTHER STYLES THAT MIGHT BE USEFUL
        ------------------------------------- */
        .last {
            margin-bottom: 0; }

        .first {
            margin-top: 0; }

        .align-center {
            text-align: center; }

        .align-right {
            text-align: right; }

        .align-left {
            text-align: left; }

        .clear {
            clear: both; }

        .mt0 {
            margin-top: 0; }

        .mb0 {
            margin-bottom: 0; }

        .preheader {
            color: transparent;
            display: none;
            height: 0;
            max-height: 0;
            max-width: 0;
            opacity: 0;
            overflow: hidden;
            mso-hide: all;
            visibility: hidden;
            width: 0; }

        .powered-by a {
            text-decoration: none; }

        hr {
            border: 0;
            border-bottom: 1px solid #f6f6f6;
            Margin: 20px 0; }

        /* -------------------------------------
            RESPONSIVE AND MOBILE FRIENDLY STYLES
        ------------------------------------- */
        @media only screen and (min-width: 335px) and (max-width: 430px) {
            .white_box{
                background-color: #fff !important;
                width:80% !important;
                margin-left:-10% !important;
                border:1px solid #eee;
                padding-top: 20px !important;
            }
            .invoice-box{
                background: none !important;
                width:auto !important;
                border:none !important;
            }
        }
        @media only screen and (min-width: 0px) and (max-width: 283px) {
            .white_box{

                width:100% !important;
                margin-left:-30% !important;
                border:1px solid #eee;
                padding-top: 20px !important;

            }
            .invoice-box{
                background: none !important;
                width:auto !important;
                border:none !important;
            }
        }
        @media only screen and (min-width: 283px) and (max-width: 340px) {
            .white_box{
                background-color: #fff !important;
                width:80% !important;
                margin-left:-20% !important;
                border:1px solid #eee;
                padding-top: 20px !important;

            }
            .invoice-box{
                background: none !important;
                width:auto !important;
                border:none !important;
            }
        }
        @media only screen and (max-width: 620px) {
            table[class=body] h1 {
                font-size: 28px !important;
                margin-bottom: 10px !important; }
            table[class=body] p,
            table[class=body] ul,
            table[class=body] ol,
            table[class=body] td,
            table[class=body] span,
            table[class=body] a {
                font-size: 16px !important; }
            table[class=body] .wrapper,
            table[class=body] .article {
                padding: 10px !important; }
            table[class=body] .content {
                padding: 0 !important; }
            table[class=body] .container {
                padding: 0 !important;
                width: 100% !important; }
            table[class=body] .main {
                border-left-width: 0 !important;
                border-radius: 0 !important;
                border-right-width: 0 !important; }
            table[class=body] .btn table {
                width: 100% !important; }
            table[class=body] .btn a {
                width: 100% !important; }
            table[class=body] .img-responsive {
                height: auto !important;
                max-width: 100% !important;
                width: auto !important; }}

        /* -------------------------------------
            PRESERVE THESE STYLES IN THE HEAD
        ------------------------------------- */
        @media all {
            .ExternalClass {
                width: 100%;
            }
            .ExternalClass,
            .ExternalClass p,
            .ExternalClass span,
            .ExternalClass font,
            .ExternalClass td,
            .ExternalClass div {
                line-height: 100%;
            }
            .apple-link a {
                color: inherit !important;
                font-family: inherit !important;
                font-size: inherit !important;
                font-weight: inherit !important;
                line-height: inherit !important;
                text-decoration: none !important;
            }
            .btn-primary table td:hover {
                background-color: #34495e !important;
            }
            .btn-primary a:hover {
                background-color: #34495e !important;
                border-color: #34495e !important;
            }
        }



        .invoice-box{
            max-width:60%;
            margin:auto;
            /*padding:30px;*/
            padding-top: 30px;
            border:1px solid #eee;
            font-size:16px;
            line-height:24px;
            font-family:'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
            color:#555;
            background: #fff;
        }

        #tbl-content{
            border:1px solid #f6f6f6;
        }

        .invoice-box table{
            width:100%;
            line-height:inherit;
            text-align:left;
        }

        .invoice-box table td{
            padding:5px;
            vertical-align:top;
        }

        .invoice-box table tr td:nth-child(2){
            text-align:left;
        }

        .invoice-box table tr.top table td{
            padding-bottom:20px;
        }

        .invoice-box table tr.top table td.title{
            font-size:18px;
            line-height:18px;
            color:#333;
        }

        .invoice-box table tr.information table td{
            padding-bottom:40px;
        }

        .invoice-box table tr.heading td{
            background:#eee;
            border-bottom:1px solid #ddd;
            font-weight:bold;
        }

        .invoice-box table tr.details td{
            padding-bottom:20px;
        }

        .invoice-box table tr.item td{
            border-bottom:1px solid #eee;
        }

        .invoice-box table tr.item.last td{
            border-bottom:none;
        }

        .invoice-box table tr.total td:nth-child(2){
            border-top:2px solid #eee;
            font-weight:bold;
        }

        @media only screen and (max-width: 600px) {
            .invoice-box table tr.top table td{
                width:100%;
                display:block;
                text-align:center;
            }

            .invoice-box table tr.information table td{
                width:100%;
                display:block;
                text-align:center;
            }
        }
        .btn{
            font-weight: 500;
            -webkit-border-radius: 3px;
            -moz-border-radius: 3px;
            border-radius: 3px;
            border: 1px solid transparent;
            padding: 7px;
            text-decoration: none;
            display: block;
        }
        .btn-info{
            width: 250px;
            margin: 0 auto;
            background-color: #1ab394;
            color: #fff;
            border: none;
            -webkit-transition: all .3s ease;
            -moz-transition: all .3s ease;
            -ms-transition: all .3s ease;
            -o-transition: all .3s ease;
            transition: all .3s ease;
        }
        h2{
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 0;
            line-height: 25px;
        }
        h4{
            font-size: 17px;
            line-height: 21px;
            color: #a0a0a5;
            margin-bottom: 0;
        }


    </style>
</head>
<body class="">
<div class="invoice-box">
    <table width="50%" style="text-align: center;" class="white_box">
        <tr>
            <td>
                <center>
                    <a href="{{route('site-home')}}">
                        <img src="{{asset('site/img/home1/logo.png')}}" alt="eduaid logo">
                    </a>
                </center>
                <h2>Invoice # {{ $invoice->invoice_code }}</h2>
                <h4>for  <strong>{{ $invoice->client?$invoice->client->first_name:'' }} {{ $invoice->client?$invoice->client->last_name:'' }}</strong></h4>
                <h4>issued on <strong></strong>{{ date('d F, Y',strtotime($invoice->invoice_date)) }}</h4>
                <h4>from  Eduaid Pty Ltd. </h4>
            </td>
        </tr>
        <tr>
            <td style="padding-top: 20px;padding-bottom: 5px;">
                <h3>Total Amount : <strong>{{ $invoice->total_amount }} {{ $invoice->conv_rate->short_code }}</strong> </h3>
            </td>
        </tr>
        <tr>
            <td style='padding-bottom: 20px;'>
                <a href="{{ url('/web-profile/invoice-preview') }}" target="_blank" class="btn btn-info">View In Browser</a>

                Due by : <strong>{{ date('d F, Y',strtotime($invoice->due_date)) }}</strong>
            </td>
        </tr>
        <tr>
            <td style='margin:0;padding-top: 15px;padding-bottom: 15px;line-height:20px;background: #f9f9f9;color: #959599;'>
                N.B. Please ignore if already paid.
            </td>
        </tr>
        <tr>
            <td style='margin:0;padding-top: 7px;padding-bottom: 7px;line-height:20px;background: #ccc;''>
            <a style='color:#1ab394;text-decoration: none;' href="{{ asset('') }}{{ $pdf_file_name }}">Download as PDF</a>
            </td>
        </tr>
    </table>
</div>
<div class="footer">
    <table width="50%" border="0" cellpadding="0" cellspacing="0">
        <tr>
            <td class="content-block" style='text-align: left;padding-left: 21%;'>
            <span class="apple-link">
            <strong>Australia Office : </strong> <br>
            Melbourne <br>
            Level 2 Riverside Quay <br>
            1 Southbank Boulevard, Southbank <br>
            VIC 3006 <br>
            T: +61 3 9982 4458
            </span>
            </td>

            <td style='text-align: left;padding-right: 6%;'>
                <strong>Bangladesh Office</strong><br>

                House 66-A (1st Floor), Road 8/A, Dhanmondi <br>
                T: +88 (02) 9110246 <br>
                M: +88017 3333 2267 - 72
            </td>
        </tr>

        <tr>
            <td colspan="2" class="content-block powered-by">
                Powered by <a href="http://revinr.com" target="_blank">revinr</a>.
            </td>
        </tr>
    </table>
</div>
</body>
</html>

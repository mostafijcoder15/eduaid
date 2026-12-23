<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<title>Invoice</title>
		<!-- Favicon icon -->
	   <link rel="shortcut icon" href="{{ asset('/others/favicon.ico') }}" type="image/x-icon">
	   <link rel="icon" href="{{ asset('/others/favicon.ico') }}" type="image/x-icon">
	   <style type="text/css">
	   	.boxed_body{
	   		background: #e6e6e6;
	   	}
	   	.layout{
	   		position: relative;
	   		margin: 0px auto;
	   		background: #fff;
	   	}
	   	.invoice_head{
	   		text-align: center;
		    font-size: 32px;
		    background: #333333;
		    color: #fff;
		    padding: 10px;
		    text-shadow: 1px 1px 1px #fff;
	   	}
	   	.invoice_body{

	   	}
	   	.info_box{
	   		display: table;
    		width: 100%;
    		font-size: 13px;
    		margin-bottom: 15px;
	   	}
	   	.info_box .info_left{
    		display: table-cell;
		    vertical-align: middle;
		    text-align: left;
		    padding: 15px;
	   	}
	   	.info_box .info_right{
	   		display: table-cell;
		    vertical-align: middle;
		    text-align: right;
		    padding: 15px;
	   	}
	   	.invoice_body .items{
	   		padding: 10px;
	   	}
	   	.table{
	   		width: 100%;
	   		box-shadow: 0px 1px 3px #dadada;
	   		margin-bottom: 15px;
	   	}
	   	.table .heading{
	   		background: #333333;
		    color: #fff;
		    height: 25px;
	   	}
	   	.table_row:nth-child(even){
	   		background: #d0d0d0
	   	}
		.table_row:nth-child(odd){
			background: #ebebeb
		}
	   	.table .table_row{
	   		height: 35px;
    		font-size: 14px;
	   	}
	   	.table_row td{
	   		text-align: center;
	   	}
	   	.invoice_footer{
	   		display: table;
    		width: 100%;
    		font-size: 14px;
    		margin-top: 30px;
	   		border-bottom: 10px solid #A91605;
	   	}
	   	.invoice_footer div{
	   		display: table-cell;
		    vertical-align: middle;
		    padding: 15px;
	   	}
	   	.result{
	   		display: table;
	   	}
	   	.result span{
	   		display: table-cell;
	   		text-align: center;
	   	}
	   	.notes{
	   		width: 100%;
	   		font-size: 12px;
	   		margin-bottom: 15px;
	   		padding: 0px 5px;
	   	}
	   	.notes span{
	   		color: #ec2b30;
	   		margin-right: 3px;
	   	}
	   </style>
	</head>
	<body class="boxed_body">
		<div class="layout" style="width: {{$layout}};">
			<div class="invoice_head">
				I N V O I C E
			</div>
			<div class="invoice_body">
				<div class="info_box">
					<div class="info_left">
						<strong>To</strong><br/>
		                <strong>{{ $invoice->client?$invoice->client->first_name:'' }} {{ $invoice->client?$invoice->client->last_name:'' }}</strong><br>
		                {{ $invoice->client?$invoice->client->address:'' }}
		                 <br><br>
					</div>
					<div class="info_right">
						<strong>Invoice #:</strong> {{ $invoice->invoice_code }}<br>
		                <strong>Created:</strong> {{ date('d F, Y',strtotime($invoice->invoice_date)) }}<br>
		                <strong>Due: </strong> {{ date('d F, Y',strtotime($invoice->due_date)) }} <br>

		               	<?php $counsellor=$invoice->user?$invoice->user->name:''; ?>
		               	    
		               	@if($counsellor)
		               	<strong>Prepared By: </strong> {{ $counsellor }}
		               	@endif
					</div>
				</div>
				<div class="items">
					<table class="table">
						<tr class="heading">
							<th>Sl.</th>
							<th>Service</th>
							<th>Particulars</th>
							<th>Price</th>
						</tr>
						@if($invoice->items)
							@foreach($invoice->items as $key=>$row)
							<tr class="table_row">
								<td>{{$key+1}}</td>
								<td>{{ $row->service?$row->service->name:'' }}</td>
								<td>{{ $row->particular }}</td>
								<td>{{ !empty($row->cur->short_code)?$row->cur->short_code:$invoice->conv_rate->short_code }} {{ number_format($row->payable_amount,2,'.', '') }}</td>
							</tr>
							@endforeach
						@endif
						@if(1===0)
						<tr class="table_row">
							<td></td>
							<td></td>
							<td></td>
							<td class="result">
								<span>
									<strong>
										Vat ({{ $invoice->vat }}%)
									</strong>
								</span>
								<span>{{ number_format($total_vat,2,'.', '') }}</span>
							</td>
						</tr>
						<tr class="table_row">
							<td></td>
							<td></td>
							<td></td>
							<td class="result">
								<span>
									<strong>
										Total @if($invoice->has_tax ==1) (Including vat/tax) @endif
									</strong>
									({{ $invoice->conv_rate->short_code }})
								</span>
								<span>{{ number_format($total_vat,2,'.', '') }}</span>
							</td>
						</tr>
						@endif
					</table>
					<div class="notes">
						@if(!empty($invoice->currency_conv_rate) && $invoice->currency_conv_rate!=0)
						    <span>**</span>Conversion Rate : BDT {{ $invoice->currency_conv_rate }}
						    <br>
						@endif
						@if(!empty($invoice->notes))
				               <span>**</span>Notes: {{ $invoice->notes }}
				        @endif
					</div>
				</div>
			</div>
			<div class="invoice_footer">
				<div class="left">
					<img width="150" src="{{asset('site/img/home1/logo.png')}}" alt="Eduaid">
				</div>
				<div class="middle">
					<strong>Australia Office : </strong> <br>
	                <p>Melbourne Office<br/>
                        T : +61 3 9982 4458
                    </p>
                    <p>Sydney Office<br/>
                        T : +61 2 9238 6352<br/>
                        M : +61 (0) 401 224 465,<br/>
                            +61 (0) 412 586 958
                    </p>
				</div>
				<div class="right">
					<strong>Bangladesh Office:</strong><br>
	                House 66-A (1st Floor), Road 8/A, Dhanmondi <br>
	                T: +88 (02) 9110246 <br>
	                M: +88017 3333 2267 - 72 <br>
				</div>
			</div>
		</div>
	</body>
</html>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Invoice</title>
	
</head>
<body>
	<?php 
		$cell_style="padding:10px;";
	?>
	<div class="invoice-box" style="margin:auto;font-size:13px;font-family:'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;color:#555;">
	    <table width="100%" cellpadding="0" cellspacing="0" border="both" style="border:1px solid #eee;">
	        <tr>
	            <td style='padding-left:10px;padding-right:10px;background:#3c5261;color:#fff' colspan="2">
	            	<h4>INVOICE</h4>
	            </td>
	            <td style='{{ $cell_style }}background:#3c5261;color:#fff' colspan="2" align="right">
	                    <h4>Total Payable ({{ $invoice->conv_rate->short_code }}) {{ $invoice->total_amount }}</h4>
	            </td>
	        </tr>
	        <tr class="top" style="margin-bottom: 10px">
	            <td colspan="2" width="50%" style="{{ $cell_style }}">
	                <strong>To</strong><br/>
	                <strong>{{ $invoice->client?$invoice->client->first_name:'' }} {{ $invoice->client?$invoice->client->last_name:'' }}</strong><br>
	                {{ $invoice->client?$invoice->client->address:'' }}
	                 <br><br>
	            </td>
	            <td colspan="2" width="50%" style="{{ $cell_style }}">
	                <div style='float: right;'>
	                <strong>Invoice No :</strong> {{ $invoice->invoice_code }}<br>
	                <strong>Created :</strong> {{ date('d F, Y',strtotime($invoice->invoice_date)) }}<br>
	                <strong>Due: </strong> {{ date('d F, Y',strtotime($invoice->due_date)) }} <br>

	               	<?php $counsellor=$invoice->user?$invoice->user->name:''; ?>
	               	    
	               	@if($counsellor)
	               	<strong>Prepared By : </strong> {{ $counsellor }}
	               	@endif

	                </div>
	            </td>
	        </tr>
	        
	       	        <tr class="heading" style="margin-top:8%">

	            <th style='{{ $cell_style }} width:20px;border:1px solid #eee;'>Sl.</th>
	            <th style='{{ $cell_style }} text-align: left;border:1px solid #eee;'>Service</th>
	            <th style="{{ $cell_style }}width:40%;border:1px solid #eee;">Particulars</th>
	            <th style="{{ $cell_style }}text-align: right;width: 15%;border:1px solid #eee;">Price </th>
	        </tr>
	        
	        @if($invoice->items)
	        <?php $indx=1; ?>
	        @foreach($invoice->items as $row)
	        <tr class="item">
	            <td style='{{ $cell_style }}width: 20px;border:1px solid #eee;'>{{ $indx }}</td>
	            <td style="{{ $cell_style }}text-align: left;border:1px solid #eee;">
	                {{ $row->service?$row->service->name:'' }}
	            </td>

	            <td style='{{ $cell_style }}border:1px solid #eee;'>{{ $row->particular }}</td>
	            
	            <td style="{{ $cell_style }}text-align: right;border:1px solid #eee;">

	                 {{ !empty($row->cur->short_code)?$row->cur->short_code:$invoice->conv_rate->short_code }} {{ number_format($row->payable_amount,2,'.', '') }} 

	            </td>
	        </tr>

	        <?php $indx++; ?>
	        @endforeach
	        @endif
	        
	        @if(1===0)
	        <tr class="total">
	          
	            <td colspan="2" style="{{ $cell_style }}border-bottom:1px solid #eee;">Vat ({{ $invoice->vat }}%)</td>
	            
	            <td colspan="2" style='{{ $cell_style }}text-align: right;border-bottom:1px solid #eee;'>
	                {{ number_format($total_vat,2,'.', '') }}
	            </td>
	        </tr>
	        <tr class="total">
	            <td colspan="2" style="{{ $cell_style }}border-bottom:1px solid #eee;">Tax ({{ $invoice->tax }}%)</td>
	            
	            <td colspan="2" style='{{ $cell_style }}text-align: right;border-bottom:1px solid #eee;'>
	               {{ number_format($total_tax,2,'.', '') }}
	            </td>
	        </tr>
	        @endif

	        <tr class="total">
	            <td colspan="2" style='{{ $cell_style }}border-bottom:1px solid #eee;'>
	            <b>Total @if($invoice->has_tax ==1) (Including vat/tax) @endif </b> <span style="float:right;font-weight: bolder"> ({{ $invoice->conv_rate->short_code }})</span> 
	            </td>
	            
	            <td colspan="2" id='total' style='{{ $cell_style }}text-align: right;'>

	              <b>{{ number_format($invoice->total_amount,2,'.', '') }}</b> 
	            </td>
	        </tr>

			@if(!empty($invoice->currency_conv_rate) && $invoice->currency_conv_rate!=0)
			<tr>
			    <td colspan="4" style='font-size: 12px;'>Conversion Rate : BDT {{ $invoice->currency_conv_rate }}</td>
			</tr>
			@endif

	        @if(!empty($invoice->notes))
	        <tr>
	            <td colspan="4" style="{{ $cell_style }}font-size:12px;">
	                <br><br>
	               Notes: {{ $invoice->notes }}
	            </td>
	        </tr>
	        @endif

	        <tr>
	            <td colspan="4">
	                <img width="100px" src="http://eduaid.net/img/logo.png" alt="Eduaid">
	            </td>
	        </tr>
	        <tr>
	            <td colspan="2" class='ft_address ft_address_left' width="60%">
	                <strong>Australia Office : </strong> <br>
	                Melbourne <br>
	                Level 2 Riverside Quay <br>
	                1 Southbank Boulevard, Southbank  <br>
	                VIC 3006 , T: +61 3 9982 4458
	            </td>
	            <td colspan="2" class='ft_address ft_address_right' width="40%">
	                <strong>Bangladesh Office</strong><br>
	                House 66-A (1st Floor), Road 8/A, Dhanmondi <br>
	                T: +88 (02) 9110246 <br>
	                M: +88017 3333 2267 - 72 <br>
	            </td>
	        </tr>
	    </table>
	</div>
</body>
</html>
@extends('admin.layout.master')
 
@section('content')
<!-- Bootstrap Date-Picker css -->
<link rel="stylesheet" href="{{ asset('/admin/assets/css/bootstrap-datetimepicker.css') }}" />
<script src="{{ asset('/admin/assets/js/moment-with-locales.min.js') }}"></script>

<!-- Bootstrap Datepicker js -->
<script type="text/javascript" src="{{ asset('/admin/assets/js/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('/admin/assets/js/bootstrap-datetimepicker.min.js') }}"></script>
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
                     		<a href="{{ url('crm/invoice/create') }}">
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
            @if ($message = Session::get('success'))
                <div class="alert alert-success" style="margin-top: 2%" role="alert">
                   <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                   </button>
                   <p style="color:#fff">{{ $message }}</p>
                </div>
             @endif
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
              {!! Form::model($invoice, 
                      [
                          'method' => 'PATCH',
                          'route' =>  [
                                          'invoice-update', $invoice->id
                                      ],
                          'enctype'=>'multipart/form-data',
                          'class'=>'md-form-horizontal',
                          'id'=>'invoice_update',
                      ]
                  ) 
              !!}
            	<div class="row">
                <div class="col-md-5">
                    <div class="col-md-12">
                      <div class="md-input-wrapper">
                        <input type="text" class="md-form-control" id="code" name="code" disabled value="{{ $invoice->invoice_code }}">
                        <input type="hidden" name="invoice_code" value="{{ $invoice->invoice_code }}">
                        <label style="top: -6px;">Invoice Code </label>
                        <span class="md-line"></span>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="md-input-wrapper">
                        <select name="client" id="client" class="md-form-control" required="required">
                          @foreach($clients as $client)
                            <option value="{{ $client->id }}" @if($invoice->client_id==$client->id) {{ "selected" }} @endif>{{ $client->first_name }}</option>
                          @endforeach
                        </select>
                        <label>Client *</label>
                        <span class="md-line"></span>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="md-input-wrapper">
                          <input type="text" name="invoice_date" value="{{ date('d/m/Y',strtotime($invoice->invoice_date)) }}" id="invoice_date" class="md-form-control datetimepicker111" required="required">
                          <label>Invoice Date *</label>
                          <span class="md-line"></span>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="md-input-wrapper">
                          <input type="text" name="due_date"  value="{{ date('d/m/Y',strtotime($invoice->due_date)) }}" id="due_date" class="md-form-control datetimepicker111" required="required">
                          <label>Due Date *</label>
                          <span class="md-line"></span>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="md-input-wrapper">
                        <textarea name="note" id="note" class="md-form-control" placeholder="Notes">{{ $invoice->notes }}</textarea>
                        <label>Note *</label>
                        <span class="md-line"></span>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="md-input-wrapper">
                        <select name="currency" id="currency" class="md-form-control" required="required">
                          @foreach($currencies as $currency)
                            <option value="{{ $currency->id }}" @if($invoice->currency==$currency->id) {{ "selected" }} @endif>{{ $currency->short_code }}</option>
                          @endforeach
                        </select>
                        <label>Currency *</label>
                        <span class="md-line"></span>
                      </div>
                    </div>
                    
                </div>
                <div class="col-md-7">
                    <table class="table table-bordered tbl-items">
                      <thead>
                        <tr>
                          <th>Service/Product</th>
                          <th>Particular</th>
                          <th width="17%">Currency</th>
                          <th width="17%">Payable Amount</th>
                          <th class="17%">Paid Amount</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($invoice->items as $item)
                          <tr>
                            <td>
                              <select name="service[]" id="service" class='form-control'>
                                <option value="">Select Service</option>
                                @if($services)
                                  @foreach($services as $row)
                                    <option value="{{ $row->id }}" @if($item->service_id==$row->id) {{ "selected" }} @endif>{{ $row->name }}</option>
                                  @endforeach
                                @endif
                              </select>
                            </td>
                            <td>
                              <input type="text" name="particular[]" value="{{ $item->particular }}" class="particular form-control" placeholder="Particulars">
                            </td>
                            <td>
                            <select name="ddl_currency[]" class="form-control ddl_currency">
                              @foreach($currencies as $currency)
                                <option value="{{ $currency->id }}" @if($item->currency==$currency->id) {{ "selected" }} @endif>{{ $currency->short_code }}</option>
                              @endforeach
                            </select>
                            </td>
                            <td>
                              <input type='number' name="payable_amount[]" step='.1' min="0" value="{{ $item->payable_amount }}" max='1000000000000' class='form-control payable_amount'>
                            </td>
                            <td>
                              <input type='number' name="paid_amount[]" min="0" step='.1' value="{{ $item->paid_amount }}" max='1000000000000' class='form-control paid_amount'>
                            </td>
                            <input type="hidden" id="inv_id" name="inv_id" class="inv_id" value="{{ $item->id }}">
                          </tr>
                        @endforeach
                      </tbody>
                      <tfoot>
                        <tr>
                          <th colspan="2">Total</th>
                          <th>
                            <select name="ddl_ttl_currency" class="form-control ddl_ttl_currency">
                              @foreach($currencies as $currency)
                                <option value="{{ $currency->id }}" @if($invoice->currency==$currency->id) {{ "selected" }} @endif>{{ $currency->short_code }}</option>
                              @endforeach
                            </select>
                          </th>
                          <th class='text-right ttl-payable'>{{ $invoice->total_amount }}</th>
                          <th class='text-right ttl-paid'>0</th>
                        </tr>
                      </tfoot>
                    </table>

                  
                    <button type='button' id='btn_new_item' style="padding: 2px 10px;" class='btn btn-sm btn-success' title='Add New Invoice Item'><b>+</b></button>

                    <button type='button' id='btn_remove_item'  style="padding: 2px 10px;" class='btn btn-sm btn-danger' title='Rremove Last Invoice Item'><b>-</b></button>
                    <div class="form-group">
                      <label class="checkbox" style="margin-top: 2%">
                        <input type="checkbox" @if($invoice->has_tax==1) {{ "checked" }} @endif name="has_tax" id="has_tax" value="1"><b> Has VAT/Tax </b>
                      </label>
                    </div>
                </div>
                <input type="hidden" name="temp_currency" id="temp_currency" value="1">
                <input type="hidden" name="temp_conv_rate" id="temp_conv_rate" value="1">
                <input type="hidden" name="total_amount" id="total_amount" value="{{ $invoice->total_amount }}">
                <input type="hidden" name="total_pay" id="total_pay" value="{{ $invoice->total_paid }}">
                <input type="hidden" name="temp_payable" id="temp_payable" value="0">
                <input type="hidden" name="temp_paid" id="temp_paid" value="0">
      					<div class="col-md-12">
      						<div class="md-input-wrapper">
      							<input type="submit" class="btn btn-success f-right md-form-control" value="Save" >
      						</div>
      					</div>

				      </div>
				    {!! Form::close() !!}
            </div>
          </div>
        </div>
    </div>
</div>

<script type="text/javascript">
  $(document).ready(function(){
    $('#btn_new_item').click(function(){
      var newFrm=$('.tbl-items tbody tr:last').clone();
      newFrm.find('input[type="text"]').val('');
      newFrm.find('input[type="number"]').val(0);
      newFrm.find('textarea').val('');
      newFrm.find('select').val('1');

      $('.tbl-items tbody tr:last').after(newFrm);
    });
    $('#btn_remove_item').click(function(){
      var trCount=$('.tbl-items tbody tr').length;
      if(trCount>1){
        var conf=confirm('Are you sure to remove ??');
        if(conf){
          var now =$('.tbl-items tbody tr:last');
          var currency_id=Number(now.find('td').find('.ddl_currency').val());
          var payable_amount = Number(now.find('td').find('.payable_amount').val());
          var paid_amount = Number(now.find('td').find('.paid_amount').val());
          var inv_id = Number(now.find('.inv_id').val());
          if(inv_id !=null && inv_id>0){
            var delete_url ="{{ url('crm/delete_item') }}/"+inv_id;
            $.get(delete_url, function(data) {

            });
          }
          var url ="{{ url('crm/get_conv_rate') }}/"+currency_id;
          var toCurrency=$('.ddl_ttl_currency').val();
          var total_amount=0;
          var final_amount=1;
          var total =Number($('#total_amount').val());
          var total_amount1=0;
          var final_amount1=1;
          var total1 =Number($('#total_pay').val());
          $.get(url, function(data) {
            $('#temp_conv_rate').val(data);
            conv_rate = Number(data);
            total_amount = conv_rate*payable_amount;
            total -=total_amount;
            $('#total_amount').val(total);
            if(toCurrency !=null){
              var url1 ="{{ url('crm/get_conv_rate') }}/"+toCurrency;
              $.get(url1, function(data) {
                final_amount=total/Number(data);
                $('.ttl-payable').text(final_amount.toFixed(2));
              });
            }

            total_amount1 = conv_rate*paid_amount;
            total1 -=total_amount1;
            $('#total_pay').val(total1);
            if(toCurrency !=null){
              var url2 ="{{ url('crm/get_conv_rate') }}/"+toCurrency;
              $.get(url2, function(data) {
                final_amount1=total1/Number(data);
                $('.ttl-paid').text(final_amount1.toFixed(2));
              });
            }
          });
          now.remove();
        }
      }
    });
    $('.table').on('change','.payable_amount',function(){
      $('#temp_payable').val($(this).val());
      var ttlPayable=getTotalPayable();
      $('.ttl-payable').text(ttlPayable.toFixed(2));

    });
    $('.table').on('change','.ddl_currency', function() {
      $('#temp_currency').val($(this).val());
      var currency_id=$(this).val();
      var payable_amount = Number($(this).parent('td').parent('tr').find('.payable_amount').val());
      var paid_amount = Number($(this).parent('td').parent('tr').find('.paid_amount').val());
      var url ="{{ url('crm/get_conv_rate') }}/"+currency_id;
      var toCurrency=$('.ddl_ttl_currency').val();
      var total_amount=0;
      var final_amount=1;
      var total =Number($('#total_amount').val());
      var total_amount1=0;
      var final_amount1=1;
      var total1 =Number($('#total_pay').val());
      $.get(url, function(data) {
        $('#temp_conv_rate').val(data);
        conv_rate = Number(data);
        total_amount = conv_rate*payable_amount;
        total +=total_amount;
        console.log('Total '+total+'--');
        $('#total_amount').val(total);
        if(toCurrency !=null){
          var url1 ="{{ url('crm/get_conv_rate') }}/"+toCurrency;
          $.get(url1, function(data) {
            final_amount=total/Number(data);
            $('.ttl-payable').text(final_amount.toFixed(2));
          });
        }

        total_amount1 = conv_rate*paid_amount;
        total1 +=total_amount1;
        $('#total_pay').val(total1);
        if(toCurrency !=null && paid_amount !=0){
          var url2 ="{{ url('crm/get_conv_rate') }}/"+toCurrency;
          $.get(url2, function(data) {
            final_amount1=total1/conv_rate;
            $('.ttl-paid').text(final_amount1.toFixed(2));
          });
        }
        
      });
    });
    $('.table').on('change','.paid_amount',function(){
      $('#temp_paid').val($(this).val());
      var ttlPaid=getTotalPaid();
      $('.ttl-paid').text(ttlPaid.toFixed(2));

    });
    $('.table').on('change','.ddl_ttl_currency',function(){
      var value=$(this).val();
      var total_val = Number($('.ttl-payable').text());
      var final_amount = 1;
      var total =0;
      var final_amount1 = 1;
      var total1 =0;
      if(value !=null){
        var url ="{{ url('crm/get_conv_rate') }}/"+value;
        $.get(url, function(data) {
          conv_rate = Number(data);
          total =Number($('#total_amount').val());
          final_amount=total/Number(data);
          $('.ttl-payable').text(final_amount.toFixed(2));

          total1 =Number($('#total_pay').val());
          final_amount1=total1/Number(data);
          $('.ttl-paid').text(final_amount1.toFixed(2));
        });
      }
    });
    
  });
  $('.datetimepicker111').datepicker({
    defaultDate: new Date(),
    icons: {
        time: "icofont icofont-clock-time",
        date: "icofont icofont-ui-calendar",
        up: "icofont icofont-rounded-up",
        down: "icofont icofont-rounded-down",
        next: "icofont icofont-rounded-right",
        previous: "icofont icofont-rounded-left"
    }
  });
  function getTotalPayable()
  {
    var toCurrency=$('.ddl_ttl_currency').val();
    var conversionRate=Number($('#currency_conv_rate').val());
    var total_amount=0;
    var ttl=0;
    var final_amount=1;
    var total =0;
    $('.payable_amount').each(function(index, el) {
      var conv_rate=0;
      var amnt=$(this).val();
      var currency=$(this).parent('td').parent('tr').find('.ddl_currency').val();
      if(currency !=null){
        var url ="{{ url('crm/get_conv_rate') }}/"+currency;
        $.get(url, function(data) {
          conv_rate = Number(data);
          amont=Number(amnt);
          total_amount = conv_rate*amont;
          total +=total_amount;
          $('#total_amount').val(total);
          if(toCurrency !=null){
            var url1 ="{{ url('crm/get_conv_rate') }}/"+toCurrency;
            $.get(url1, function(data) {
              final_amount=total/Number(data);
              $('.ttl-payable').text(final_amount.toFixed(2));
            });
          }
        });
      }
      return final_amount;
    });
  }

  function getTotalPaid()
  {
    var toCurrency=$('.ddl_ttl_currency').val();
    var conversionRate=Number($('#currency_conv_rate').val());
    var ttl=0;
    var final_amount=1;
    var total =0;
    $('.paid_amount').each(function(index, el) {
      var amnt=$(this).val();
      var currency=$(this).parent('td').parent('tr').find('.ddl_currency').val();
      if(currency !=null){
        var url ="{{ url('crm/get_conv_rate') }}/"+currency;
        $.get(url, function(data) {
          conv_rate = Number(data);
          amont=Number(amnt);
          total_amount = conv_rate*amont;
          total +=total_amount;
          console.log('--'+total);
          $('#total_pay').val(total);
          if(toCurrency !=null){
            var url1 ="{{ url('crm/get_conv_rate') }}/"+toCurrency;
            $.get(url1, function(data) {
              final_amount=total/Number(data);
              $('.ttl-paid').text(final_amount.toFixed(2));
            });
          }
        });
      }
      return final_amount; 
    });

    return ttl;
  }
</script>
@push('styles')
<style type="text/css" media="screen">
	.card-block{
		background: #fff;
	}	
</style>
@endpush
@endsection
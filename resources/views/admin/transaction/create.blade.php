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
                     		<a href="{{ url('crm/transaction/create') }}">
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
            	{!! Form::open(array('route' => 'transaction-create','method'=>'POST')) !!}
            	<div class="row">
                <div class="col-md-12 transaction">
                    <div class="md-input-wrapper">
                        <select name="type_id" id="type_id" class="md-form-control" required="required">
                          @foreach($transaction_types as $transaction_type)
                            <option value="{{ $transaction_type->id }}">{{ $transaction_type->name }}</option>
                          @endforeach
                        </select>
                        <label>Slect Type *</label>
                        <span class="md-line"></span>
                    </div>
                </div>
                <div id="main" style="display: none">
                  <div class="col-md-6 transaction">
                    <div class="md-input-wrapper">
                        <select name="debit_head" id="debit_head" class="md-form-control" required="required">
                        </select>
                        <label>Debit Head *</label>
                        <span class="md-line"></span>
                    </div>
                  </div>
                  <div class="col-md-6 transaction">
                      <div class="md-input-wrapper">
                          <select name="credit_head" id="credit_head" class="md-form-control" required="required">
                            @foreach($credit_heads as $credit_head)
                              <option value="{{ $credit_head->id }}">{{ $credit_head->name }}</option>
                            @endforeach
                          </select>
                          <label>Credit Head *</label>
                          <span class="md-line"></span>
                      </div>
                  </div>
                  <div class="col-md-6">
                    <div class="md-input-wrapper">
                      <input type="text" name="vouchar_code" class="md-form-control" >
                      <label>Voucher Code </label>
                      <span class="md-line"></span>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="md-input-wrapper">
                        <input type="text" name="date" id="from" class="md-form-control datetimepicker111" required="required">
                        <label>Date *</label>
                        <span class="md-line"></span>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="md-input-wrapper">
                      <input type="number" min="0.00" step=".5" name="amount" class="md-form-control" required="required">
                      <label>Amount *</label>
                      <span class="md-line"></span>
                    </div>
                  </div>
                  <div class="col-md-12" style="margin-top: 1%">
                    <div class="md-input-wrapper">
                      <textarea name="description" class="md-form-control"></textarea>
                      <label>Description </label>
                      <span class="md-line"></span>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="md-input-wrapper">
                      <input type="submit" class="btn btn-success f-right md-form-control" value="Save" >
                    </div>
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
    $('#type_id').on('change',function(){
      $('#main').hide();
      var type_id = $(this).val();
      $('#debit_head').html('');
      var url ="{{ url('crm/get_debit_head') }}/"+type_id;
      $.get(url, function(data) {
        $('#debit_head').html(data);
      });
      $('#main').show();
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
</script>
@push('styles')
<style type="text/css" media="screen">
	.card-block{
		background: #fff;
	}	
</style>
@endpush
@endsection
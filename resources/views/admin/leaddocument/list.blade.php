@extends('admin.layout.master')

@section('content')
<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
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
  <!-- Row Starts -->
  <div class="row">
    <div class="col-lg-12">
      <div class="main-header" style="margin-top: 0px;">
        <h4>Revinr CRM</h4>
        @if (Session::has('FlsMsg'))
          <div class="alert alert-info">{{ Session::get('FlsMsg') }}</div>
        @endif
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
            <a href="{{ url('crm/lead-document') }}">
              <span class="icofont icofont-double-right"> </span> 
              Add Service form
            </a>
          </li>
          <li>
            <a href="{{ url('crm/document-list') }}">
              <span class="icofont icofont-double-right"> </span> 
              Service form List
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
        <div class="col-md-12 text-right">
          <a href="{{ url('crm/lead-document') }}" class="btn btn-primary waves-effect waves-light">
            <span class="icofont icofont-double-right"> </span> 
            Add Service form
          </a>
        </div>
          <div class="table-responsive">
            <table id="advanced-table" class="table dt-responsive table-striped table-bordered nowrap" style="margin-top:2%">
               <thead>
                  <tr>
                     <th class="text-center">SL.</th>
                     <th class="text-center">Title</th>
                     <th class="text-center">Service</th>
                     <th class="text-center">Document</th>
                     {{-- <th class="text-center">Status</th> --}}
                     <th class="text-center">Action</th>
                  </tr>
               </thead>
               <tbody>
                  <?php $i =1;?>
                  @foreach($documentList as $row)
                    
                     <tr>
                        <td>{{ $i }}</td>
                        <td>{{ $row->title }}</td>
                        <td>{{ $row->service->name }}</td>
                        <td class="text-center">
                            <a href="/crm_new//lead_document_file/{{ $row->document }}">{{ $row->document }}</a>
                        </td>
                        {{-- <td>{{ $row->status }}</td> --}}

                       <td>
                         <a class="btn btn-primary waves-effect waves-light" style="font-size:12px" href="{{ url('crm/leaddocument-update').'/'.$row->id }}">Edit</a>
                         <a class="btn btn-danger waves-effect waves-light" style="font-size:12px" href="{{ url('crm/leaddocument-delete').'/'.$row->id }}">Delete</a>
                       </td>
                     </tr>
                      <?php $i++;?>
                  @endforeach
               </tbody>
            </table>
          </div>
      </div>
    </div>
  </div>
</div>
</div>
@push('styles')
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<style type="text/css" media="screen">
  .card-block{
    background: #fff;
  } 
</style>

@endpush

@push('js')
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
  $( "#rkdate" ).datepicker({
      dateFormat : 'yy-mm-dd',
      changeMonth : true,
      changeYear : true,
      yearRange: '-100y:c+nn',
      // maxDate: '1d'
  });
</script>
@endpush
@endsection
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
                        <a href="{{ url('crm/document-list') }}">
                            <span class="icofont icofont-double-right"> </span> 
                            Service form List
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('crm/lead-document') }}">
                            <span class="icofont icofont-double-right"> </span> 
                            Add Service form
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
                  <a href="{{ url('crm/document-list') }}" class="btn btn-primary waves-effect waves-light">
                    <span class="icofont icofont-double-right"> </span> 
                    Document List
                  </a>
                </div>
                {!! Form::open(array('route' => 'leaddocument-create','method'=>'POST','files'=>'true')) !!}
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Document Title *</label>
                            <input type="text" name="title" value="{{ @$title}}" class="form-control" required="required">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Select Service *</label>
                            <select name="service_id" id="service_id" class="form-control">
                                @if ( !empty( $service_list ) )
                                    @foreach( $service_list as $service )
                                        <option <?php echo (@$service_id == $service->id)? 'selected':'' ;?> value="{{ $service->id }}">{{ $service->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Upload a document *</label>
                            <input type="file" name="document" value="{{ old('document') }}" class="form-control" @if(Request::segment(2) == 'lead-document'){{ "required" }}@endif>
                        </div>
                    </div>

                    @if( !empty( $id ))
                        <input type="hidden" name="document_id" value="{{ $id }}">
                    @endif

                    <div class="col-md-12">
                        <div class="md-input-wrapper">
                            <input type="submit" class="btn btn-success pull-right md-form-control" value="Save" >
                        </div>
                    </div>
                    {!! Form::close() !!}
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
</style>
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
    $( "#rkdate" ).datepicker({
        dateFormat : 'mm/dd/yy',
        changeMonth : true,
        changeYear : true,
        yearRange: '-100y:c+nn',
        maxDate: '-1d'
    });
</script>
@endpush
@endsection
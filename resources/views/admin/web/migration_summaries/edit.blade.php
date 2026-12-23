@extends('admin.layout.master')

@section('content')

    <link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/dataTables.bootstrap4.min.css') }}">

    <link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/buttons.dataTables.min.css') }}">

    <link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/responsive.bootstrap4.min.css') }}">

    <div class="tab-list">
        <!-- Row Starts -->
        <div class="row">
            <div class="col-lg-12 p-0">
                <div class="main-header" style="margin-top: 0px;">
                    <h4>Revinr WEB</h4>
                <!-- <ol class="breadcrumb breadcrumb-title breadcrumb-arrow">
               <li class="breadcrumb-item">
                  <a href="{{ url('/home') }}">
                     <i class="icofont icofont-home"></i>
                  </a>
               </li>
               <li class="breadcrumb-item">
                  <a href="{{ url('crm/permission') }}">{{ $page_name }}</a>
               </li>
            </ol> -->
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
                                <a href="{{ route('migration-summaries-index') }}">
                                    <span class="icofont icofont-double-right"> </span>
                                    Migration Summaries
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('migration-summaries-create') }}">
                                    <span class="icofont icofont-double-right"> </span>
                                    {{ $page_name }}
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-block">
            <h5>Add New Migration Summary</h5>  <br/>


            {!!Form::model($migration_summaries,['method'=>'PETCH', 'enctype'=>'multipart/form-data', 'route'=>['migration-summaries-updates',$migration_summaries->id]])!!}
            <div class="row">
                <div class="col-md-12">
                    {{--Select Country --}}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="md-input-wrapper">
                                <input type="text" name="page_title" class="md-form-control" required="required" value="{{ $migration_summaries->page_title }}">
                                <label>Page Title</label>
                                <span class="md-line"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="md-input-wrapper">
                                <select name="country_id" id="country_id" class="md-form-control" >


                                    @foreach ($countries as $row)


                                        <option value="{{$row->id}}" @if($migration_summaries->country_id == $row->id){{ 'selected' }}@endif>{{$row->name}}

                                        </option>
                                    @endforeach


                                </select>

                                <label>Country *</label>
                                <span class="md-line"></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            {{--Meta Kewword--}}
                            <div class="md-input-wrapper">
                                <input type="text" name="meta_key" class="md-form-control" required="required" value="{{ $migration_summaries->meta_keyword }}">
                                <label>Meta Keywords(Separate with Comma)</label>
                                <span class="md-line"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            {{--Meta description--}}
                            <div class="md-input-wrapper">
                                <input type="text" name="meta_des" class="md-form-control" required="required" value="{{ $migration_summaries->meta_description }}">
                                <label>Meta Description</label>
                                <span class="md-line"></span>
                            </div>
                        </div>
                    </div>


                    {{-- Summary --}}
                    <div class="md-input-wrapper">
                        <textarea name="migration_summary" class="md-form-control my-editor" required="required">{{ $migration_summaries->summary }}</textarea>
                        <label>Migration Summary *</label>
                        <span class="md-line"></span>
                    </div>

                    {{-- image --}}
                </div>

                <div class="col-md-12">
                    <div class="md-input-wrapper">
                        <input type="submit" class="btn btn-success pull-right md-form-control f-right" value="Update" >
                    </div>
                </div>

            </div>
            {!! Form::close() !!}
        </div>
    </div>

    @push('styles')
        <style type="text/css" media="screen">
            #advanced-table_wrapper{
                margin-top: 2%;
            }
            .alert alert-success p{
                color:#fff;
            }
            .switchery-small small{
                background-color: rgb(255, 255, 255) !important;
            }
            .cus {
                margin-left:76%;
            }
            .dt-buttons {
                margin-left:71%;
            }
        </style>
    @endpush
    @push('js')
        <script type="text/javascript">
            var advance1;
            var falseMsg;
            var trueMsg;
            var title;
            var msg;
            $(document).ready(function(){
                set_switchery();
                advance = $('#advanced-table').DataTable( {
                    dom: 'Bfrtip',
                    buttons: [
                        'copy', 'csv', 'excel', 'pdf', 'print'
                    ]
                } );

                $("div.dt-buttons").css("float", "");
                $('.dt-buttons').addClass("pull-right");
            });
            function set_switchery(){
                $(".switchery").each(function(){
                    new Switchery($(this).get(0), {
                        color:'rgb(91, 93, 89)',
                        secondaryColor: '#cc2424',
                        jackSecondaryColor: '#c8ff77',
                        size: 'small'
                    });
                    var changeCheckbox = $(this).get(0);
                    changeCheckbox.onchange = function() {
                        falseMsg = $(this).data('falsemsg');
                        trueMsg = $(this).data('truemsg');
                        var field_name = $(this).data('field_name');
                        var id=$(this).data('id');
                        if(changeCheckbox.checked == true){
                            var yesUrl="{{ url('crm/university') }}/updateStatus/"+id+"/1/"+field_name;
                            $.ajax({
                                url:yesUrl,
                                success: function(data) {
                                    //advance.draw();
                                    //alert(trueMsg);
                                    msg=trueMsg;
                                    title="Success ! ";
                                    $('.btn-success').click();

                                }
                            });
                        } else if(changeCheckbox.checked == false) {
                            var noUrl="{{ url('crm/university') }}/updateStatus/"+id+"/0/"+field_name;
                            $.ajax({
                                url:noUrl,
                                success: function(data) {
                                    //advance.draw();
                                    title=" ";
                                    //alert(falseMsg);
                                    msg=falseMsg;
                                    $('.d1').click();
                                }
                            });
                        }
                    };
                });
            }

            $('.notifications > .btn').on('click',function(e){
                e.preventDefault();
                var nFrom = $(this).attr('data-from');
                var nAlign = $(this).attr('data-align');
                var nIcons = $(this).attr('data-icon');
                var nType = $(this).attr('data-type');
                var nAnimIn = $(this).attr('data-animation-in');
                var nAnimOut = $(this).attr('data-animation-out');
                notify(nFrom, nAlign, nIcons, nType, nAnimIn, nAnimOut,title,msg);
            });
        </script>
        <script src="{{ asset('/admin/assets/js/data-table.js') }}"></script>
        <script src="{{ asset('/admin/assets/js/custom_notification.js') }}"></script>
    @endpush
@endsection
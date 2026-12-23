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
                                <a href="{{ route('web-country-create') }}">
                                    <span class="icofont icofont-double-right"> </span>
                                    Country
                                </a>
                            </li>
                            <li>

                                    <a href="{{ route('web-country-create') }}">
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
                    <div class="card-header">
                        <h5 class="card-header-text">{{ $page_name }}</h5>
                        {{--<a href="{{route('country-create')}}" class="btn btn-primary waves-effect waves-light pull-right cus" data-toggle="tooltip" data-placement="top" title="" data-original-title="Add New FAQ">Add New Country--}}
                        {{--</a>--}}
                    </div>

                    <div class="card-block button-list notifications" style="display: none">
                        <a href="#!" class="btn btn-success waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>


                        <a href="#!" class="btn btn-warning waves-effect" data-type="warning">Warning</a>


                        <a href="#!" class="btn btn-danger waves-effect d1" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>

                    </div>
                    <div class="card-block">
                        @if ($message = Session::get('success'))
                            <div class="alert alert-success" style="margin-top: 2%" role="alert">
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                <p style="color:#fff">{{ $message }}</p>
                            </div>
                        @endif
                    <!---->


        {!!Form::model($country,['method'=>'PETCH', 'enctype'=>'multipart/form-data', 'route'=>['web-country-update',$country->id]])!!}
                        <div class="row">
                            <div class="col-md-6">
                                {{--FAQ Title--}}
                                <div class="md-input-wrapper">
                                    <input type="text" name="name" class="md-form-control" required="required" value="{{$country->name}}">
                                    <label>Country Name *</label>
                                    <span class="md-line"></span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label>Select Status</label>
                                <select name="status" class="form-control" >
                                    <option value="1" @if($country->status == '1') selected="selected" @endif>All</option>
                                    <option value="2" @if($country->status == '2') selected="selected" @endif>Study</option>
                                    <option value="3" @if($country->status == '3') selected="selected" @endif>Service</option>

                                    <option value="4" @if($country->status == '4') selected="selected" @endif>Study & Service</option>
                                </select>
                            </div>





                            <br/>
                            <div class="col-md-12">
                                <div class="md-input-wrapper">
                                    <input type="submit" class="btn btn-success pull-right md-form-control f-right" value="Update">
                                    <span class="md-line"></span></div>
                            </div>
                        </div>
                    {{ Form::close() }}
                    <!---->
                    </div>
                </div>
            </div>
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
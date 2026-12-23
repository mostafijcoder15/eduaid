@extends('admin.layout.master')

@section('content')

@if(!Auth::user()->hasRole('WebAdmin'))
    <!-- Morris chart js -->
    <script src="{{ asset('/admin/assets/js/raphael.min.js') }}"></script>


    <script src="{{ asset('/admin/assets/js/crm-dashboard.js') }}"></script>
    <!-- Header Starts -->
    <div class="row">
        <div class="col-sm-12 p-0">
            <div class="main-header">
                <h4>CRM-Dashboard</h4>
                <ol class="breadcrumb breadcrumb-title breadcrumb-arrow">
                    <li class="breadcrumb-item">
                        <a href="/home">
                            <i class="icofont icofont-home"></i>
                        </a>
                    </li>
                    <li class="breadcrumb-item"><a href="#">CRM</a></li>
                    <li class="breadcrumb-item"><a href="#">CRM-Dashboard</a></li>
                </ol>
            </div>
        </div>
    </div>
    <div class="card-block button-list notifications" style="display: none">
       <a href="#!" class="btn btn-success waves-effect sa1" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a>


       <a href="#!" class="btn btn-warning waves-effect d5" data-from="bottom" data-align="right" data-type="warning" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Warning</a>


       <a href="#!" class="btn btn-danger waves-effect d1" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a>

    </div>


    <div class="row">
        <div class="col-md-4 col-lg-4 col-sm-6 col-xs-12">
            <div class="info-box">
                <span class="info-box-icon bg-aqua"><i class="zmdi zmdi-accounts"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">Total Lead</span>
                    <span class="info-box-number">
                        <a href="/crm/lead" target="_blank">{{ $totalClient }}</a>
                    </span>
                </div>
                <!-- /.info-box-content -->
            </div>
        </div>
        <div class="col-md-4 col-lg-4 col-sm-6 col-xs-12">
            <div class="info-box">
                <span class="info-box-icon bg-warning"><i class="zmdi zmdi-money"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">Total Client</span>
                    <span class="info-box-number">
                        <a href="/crm/lead/client" target="_blank">{{ $clientLead }}</a>
                    </span>
                </div>
                <!-- /.info-box-content -->
            </div>
            {{-- <div class="info-box">
                  <span class="info-box-icon bg-warning"><i class="zmdi zmdi-money"></i></span>

                  <div class="info-box-content">
                    <span class="info-box-text">Monthly Invoice</span>
                    <span class="info-box-number">{{ $ttl_invoice }}</span>
                  </div>
            </div> --}}
        </div>
        <div class="col-md-4 col-lg-4 col-sm-6 col-xs-12">
            <div class="info-box">
                <span class="info-box-icon bg-danger"><i class="zmdi zmdi-alert-circle"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">Monthly Overview Due</span>
                    <span class="info-box-number"><a
                                href="{{ url('crm/invoice?code=&status=0&counsellor=&client=&overdue=true') }}">{{ $ttl_due_invoice }}</a></span>
                </div>
                <!-- /.info-box-content -->
            </div>
        </div>
        @permission(['All','Account Reports'])
        <div class="col-md-4 col-lg-4 col-sm-6 col-xs-12">
            <div class="info-box">
                <span class="info-box-icon bg-danger"><i class="zmdi zmdi-money-box"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">All Time Due</span>
                    <span class="info-box-number">{{ number_format($due) }}</span>
                </div>
                <!-- /.info-box-content -->
            </div>
        </div>
        <div class="col-md-4 col-lg-4 col-sm-6 col-xs-12">
            <div class="info-box">
                <span class="info-box-icon bg-success"><i class="zmdi zmdi-money"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">Received This Month</span>
                    <span class="info-box-number">{{ number_format($monthly_collected) }}</span>
                </div>
                <!-- /.info-box-content -->
            </div>
        </div>
        <div class="col-md-4 col-lg-4 col-sm-6 col-xs-12">
            <div class="info-box">
                <span class="info-box-icon bg-warning"><i class="zmdi zmdi-money"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">Invoiced This Month</span>
                    <span class="info-box-number">{{ number_format($monthly_due) }}</span>
                </div>
                <!-- /.info-box-content -->
            </div>
        </div>
        @endpermission
    </div>

    {{-- <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <h5 class="card-header-text notice-head">Unassigned Questions</h5>
                <hr>
                <table id="advanced-table" class="table dt-responsive table-striped table-bordered nowrap">
                  <thead>
                     <tr>
                        <th class="text-center">SL.</th>
                        <th class="text-center">Question</th>
                        <th class="text-center">Category</th>
                        <th class="text-center">Call Back</th>
                        <th class="text-center">File</th>
                        <th class="text-center">Customer name</th>
                        <th class="text-center">Assign Expert</th>
                     </tr>
                  </thead>
                  <tbody>
                     @foreach($questions as $i=>$row)
                        <tr>
                          <td class="text-center">
                            {{ ++$i }}
                          </td>
                          <td class="text-center">
                            {{ $row->question }}
                          </td>
                          <td class="text-center">
                            {{ $row->category_data->name }}
                          </td>
                          <td class="text-center">
                            @if($row->callback == 0)
                              <span class="label label-danger">No</span>
                            @else
                              <span class="label label-success">Yes</span>
                            @endif
                          </td>
                          <td class="text-center">
                            @if($row->file == null)
                              <span class="label label-danger">None</span>
                            @else
                              <a href="{{ asset('/user_question_files') }}/{{$row->file}}" target="_blank">Attach file</a>
                            @endif
                          </td>

                          <td class="text-center">
                              {{@$row->user->name}}
                          </td>

                          <td class="text-center">
                            <select name="expert_id" class="assign_expert" data-id="{{ $row->id }}">
                              <option>Select An Expert</option>
                              @foreach($experts as $userdddd)
                                <option value="{{ $userdddd->id }}" @if($userdddd->id == $row->assigned_expert){{'selected'}}@endif>{{ $userdddd->name }}</option>
                              @endforeach
                            </select>
                          </td>

                        </tr>
                     @endforeach
                  </tbody>
               </table>
            </div>
        </div>
    </div> --}}

    <script type="text/javascript">
        $('.assign_expert').on('change',function(){
              var expert =  $(this).val();
              var question = $(this).data('id');
              var r = confirm("Do You Really Want To Assign This Expert For This Question?");
              if (r == true) {
                  var url = "{{ url('web/assign_expert') }}";
                  $.ajax({
                      url:url,
                      type:"POST",
                      data:{"_token": "{{ csrf_token() }}","question":question,"expert":expert},
                      success: function(data) {
                        if(data.success){
                          title = "Success ! ";
                          msg   = data.success;
                          location.reload();
                        }
                      },
                      error: function(e) {
                          var obj = $.parseJSON(e.responseText);
                          var err_msg='';
                          $.each(obj,function (i,error){
                              err_msg+= error +"<br>";
                          });
                          title = "Error ! <br> ";
                          msg   = err_msg;
                          $('.d1').click();
                      }
                  });
              } 
          });
    </script>

    @if ( !empty( $notceboard ))

        <div class="row">
            <div class="col-lg-6">
                <div class="card">

                    <h5 class="card-header-text notice-head">Notice Board</h5>
                    <hr>
                    @foreach( $notceboard as $notice )
                        <div class="notice-board">
                            <h2>{{ $notice->title }}</h2>
                            <span class="date">Date: <?php echo date('Y-m-d', strtotime($notice->notice_date));?></span>
                            <p>
                                {{ $notice->description }}
                            </p>
                        </div>
                        <hr>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-6">
                @if (!empty($birthdaylist))
                    <div class="card box-size">
                        <h5 class="card-header-text notice-head">Today's Birthday</h5>
                        <hr>
                        @foreach($birthdaylist as $budday )
                            <div class="notice-board">
                                <h2>
                                    <a href="{{ url('crm/lead-details') }}/{{ $budday->slug }}">
                                        {{ $budday->title }} {{ $budday->first_name }} {{ $budday->last_name }}
                                    </a>
                                </h2>
                                <span class="date">Email: {{$budday->email}}</span>
                                <p>
                                    Phone: {{ $budday->phone }}
                                </p>
                            </div>
                            <hr>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>

    @endif

    {{--admin can view only report--}}


    @if(Auth::user()->hasRole('Admin'))

        {{-- START BUSINESS MIGRATION REPORT --}}
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-header-text">Business Migration Report</h5>
                    </div>
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs md-tabs" role="tablist">
                        <li class="nav-item">
                            <a aria-expanded="false" class="nav-link" data-toggle="tab" href="#one-month" role="tab">Last
                                Month</a>
                            <div class="slide"></div>
                        </li>
                        <li class="nav-item">
                            <a aria-expanded="false" class="nav-link" data-toggle="tab" href="#profile3" role="tab">Last
                                3 Months</a>
                            <div class="slide"></div>
                        </li>
                        <li class="nav-item">
                            <a aria-expanded="true" class="nav-link" data-toggle="tab" href="#messages3" role="tab">Last
                                6 Month</a>
                            <div class="slide"></div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#settings3" role="tab">Last 1 Year</a>
                            <div class="slide"></div>
                        </li>
                    </ul><!-- Tab panes -->
                    <div class="tab-content">
                        <div aria-expanded="false" class="tab-pane" id="one-month" role="tabpanel">
                            {{-- Start Content --}}
                            <div class="card-block">
                                <h4>Last One Month</h4>
                                @if( !empty( $dataArray ))
                                    <div class="table-responsive">
                                        <table id="advanced-table"
                                               class="table dt-responsive table-striped table-bordered nowrap"
                                               style="margin-top:2%">
                                            <thead>
                                            <tr>
                                                {{-- <th class="text-center">SL.</th> --}}
                                                <th class="text-center">User Name</th>

                                                @foreach ($dataArray as $sName => $sVal)
                                                    <th class="text-center">{{ $sName }}</th>
                                                @endforeach
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($userArray as $user)
                                                @if ( !empty( $user ))
                                                    <tr>
                                                        {{-- <td class="text-center"></td> --}}
                                                        <td class="text-center">
                                                            @if( $user == '')
                                                                No Users
                                                            @else
                                                                {{ $user }}
                                                            @endif
                                                        </td>

                                                        @foreach ($dataArray as $sName => $sVal)
                                                            <td class="text-center">
                                                                <?php
                                                                if (isset($dataArray[$sName][$user])) {
                                                                    echo $dataArray[$sName][$user];
                                                                } else {
                                                                    echo 0;
                                                                }
                                                                ?>
                                                            </td>
                                                        @endforeach
                                                    </tr>
                                                @endif
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    Have no report for Last month
                                @endif
                            </div>
                        </div>
                        <div aria-expanded="false" class="tab-pane" id="profile3" role="tabpanel">
                            {{-- Start Content --}}
                            <div class="card-block">
                                <h4>Last Three Month</h4>
                                @if ( !empty( $dataArray3 ))
                                    <div class="table-responsive">
                                        <table id="advanced-table"
                                               class="table dt-responsive table-striped table-bordered nowrap"
                                               style="margin-top:2%">
                                            <thead>
                                            <tr>
                                                {{-- <th class="text-center">SL.</th> --}}
                                                <th class="text-center">User Name</th>

                                                @foreach ($dataArray3 as $sName => $sVal)
                                                    <th class="text-center">{{ $sName }}</th>
                                                @endforeach
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($userArray3 as $user)
                                                @if ( !empty( $user ))
                                                    <tr>
                                                        {{-- <td class="text-center"></td> --}}
                                                        <td class="text-center">
                                                            @if( $user == '')
                                                                No Users
                                                            @else
                                                                {{ $user }}
                                                            @endif
                                                        </td>

                                                        @foreach ($dataArray3 as $sName => $sVal)
                                                            <td class="text-center">
                                                                <?php
                                                                if (isset($dataArray3[$sName][$user])) {
                                                                    echo $dataArray3[$sName][$user];
                                                                } else {
                                                                    echo 0;
                                                                }
                                                                ?>
                                                            </td>
                                                        @endforeach
                                                    </tr>
                                                @endif
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    Have no report for Last month
                                @endif
                            </div>
                            {{-- End Content --}}
                        </div>
                        <div aria-expanded="true" class="tab-pane" id="messages3" role="tabpanel">
                            {{-- Start Content --}}
                            <div class="card-block">
                                <h4>Last Six Month</h4>
                                @if ( !empty( $dataArray6 ))
                                    <div class="table-responsive">
                                        <table id="advanced-table"
                                               class="table dt-responsive table-striped table-bordered nowrap"
                                               style="margin-top:2%">
                                            <thead>
                                            <tr>
                                                {{-- <th class="text-center">SL.</th> --}}
                                                <th class="text-center">User Name</th>

                                                @foreach ($dataArray6 as $sName => $sVal)
                                                    <th class="text-center">{{ $sName }}</th>
                                                @endforeach
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($userArray6 as $user)
                                                @if ( !empty( $user ))
                                                    <tr>
                                                        {{-- <td class="text-center"></td> --}}
                                                        <td class="text-center">
                                                            @if( $user == '')
                                                                No Users
                                                            @else
                                                                {{ $user }}
                                                            @endif
                                                        </td>

                                                        @foreach ($dataArray6 as $sName => $sVal)
                                                            <td class="text-center">
                                                                <?php
                                                                if (isset($dataArray6[$sName][$user])) {
                                                                    echo $dataArray6[$sName][$user];
                                                                } else {
                                                                    echo 0;
                                                                }
                                                                ?>
                                                            </td>
                                                        @endforeach
                                                    </tr>
                                                @endif
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    Have no report for Last month
                                @endif
                            </div>
                            {{-- End Content --}}
                        </div>
                        <div class="tab-pane active" id="settings3" role="tabpanel">
                            {{-- Start content --}}
                            <div class="card-block">
                                <h4>Last One Year</h4>
                                @if ( !empty( $dataArray12 ))
                                    <div class="table-responsive">
                                        <table id="advanced-table"
                                               class="table dt-responsive table-striped table-bordered nowrap"
                                               style="margin-top:2%">
                                            <thead>
                                            <tr>
                                                {{-- <th class="text-center">SL.</th> --}}
                                                <th class="text-center">User Name</th>

                                                @foreach ($dataArray12 as $sName => $sVal)
                                                    <th class="text-center">{{ $sName }}</th>
                                                @endforeach
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($userArray12 as $user)
                                                @if ( !empty( $user ))
                                                    <tr>
                                                        {{-- <td class="text-center"></td> --}}
                                                        <td class="text-center">
                                                            @if( $user == '')
                                                                No Users
                                                            @else
                                                                {{ $user }}
                                                            @endif
                                                        </td>

                                                        @foreach ($dataArray12 as $sName => $sVal)
                                                            <td class="text-center">

                                                                @if(isset($dataArray12[$sName][$user]))
                                                                    <a href="{{ url('crm/lead-all/registered') }}/{{$user}}">{{ $dataArray12[$sName][$user] }}</a>


                                                                @else
                                                                    {{ 0 }}
                                                                @endif
                                                            </td>
                                                        @endforeach
                                                    </tr>
                                                @endif
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    Have no report for Last month
                                @endif
                            </div>
                            {{-- End content --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- END BUSINESS MIGRATION REPORT --}}

        {{-- START SKILLED MIGRATION REPORT --}}
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-header-text">Skilled Migration Report</h5>
                    </div>
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs md-tabs" role="tablist">
                        <li class="nav-item">
                            <a aria-expanded="false" class="nav-link" data-toggle="tab" href="#one-monthSkilled"
                               role="tab">Last Month</a>
                            <div class="slide"></div>
                        </li>
                        <li class="nav-item">
                            <a aria-expanded="false" class="nav-link" data-toggle="tab" href="#threemonthSkilled"
                               role="tab">Last 3 Months</a>
                            <div class="slide"></div>
                        </li>
                        <li class="nav-item">
                            <a aria-expanded="true" class="nav-link active" data-toggle="tab" href="#sixMonthSkilled"
                               role="tab">Last 6 Month</a>
                            <div class="slide"></div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#oneYearSkilled" role="tab">Last 1 Year</a>
                            <div class="slide"></div>
                        </li>
                    </ul><!-- Tab panes -->
                    <div class="tab-content">
                        <div aria-expanded="false" class="tab-pane" id="one-monthSkilled" role="tabpanel">
                            {{-- Start Content --}}
                            <div class="card-block">
                                <h4>Last One Month</h4>
                                @if ( !empty( $dataArraySkilled ))
                                    <div class="table-responsive">
                                        <table id="advanced-table"
                                               class="table dt-responsive table-striped table-bordered nowrap"
                                               style="margin-top:2%">
                                            <thead>
                                            <tr>
                                                {{-- <th class="text-center">SL.</th> --}}
                                                <th class="text-center">User Name</th>

                                                @foreach ($dataArraySkilled as $sName => $sVal)
                                                    <th class="text-center">{{ $sName }}</th>
                                                @endforeach
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($userArraySkilled as $user)
                                                @if ( !empty( $user ))
                                                    <tr>
                                                        {{-- <td class="text-center"></td> --}}
                                                        <td class="text-center">
                                                            @if( $user == '')
                                                                No Users
                                                            @else
                                                                {{ $user }}
                                                            @endif
                                                        </td>

                                                        @foreach ($dataArraySkilled as $sName => $sVal)
                                                            <td class="text-center">
                                                                <?php
                                                                if (isset($dataArraySkilled[$sName][$user])) {
                                                                    echo $dataArraySkilled[$sName][$user];
                                                                } else {
                                                                    echo 0;
                                                                }
                                                                ?>
                                                            </td>
                                                        @endforeach
                                                    </tr>
                                                @endif
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    Have no report for Last month
                                @endif
                            </div>
                        </div>
                        <div aria-expanded="false" class="tab-pane" id="threemonthSkilled" role="tabpanel">
                            {{-- Start Content --}}
                            <div class="card-block">
                                <h4>Last Three Month</h4>
                                @if ( !empty( $dataArraySkilled3 ))
                                    <div class="table-responsive">
                                        <table id="advanced-table"
                                               class="table dt-responsive table-striped table-bordered nowrap"
                                               style="margin-top:2%">
                                            <thead>
                                            <tr>
                                                {{-- <th class="text-center">SL.</th> --}}
                                                <th class="text-center">User Name</th>

                                                @foreach ($dataArraySkilled3 as $sName => $sVal)
                                                    <th class="text-center">{{ $sName }}</th>
                                                @endforeach
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($userArraySkilled3 as $user)
                                                @if ( !empty( $user ))
                                                    <tr>
                                                        {{-- <td class="text-center"></td> --}}
                                                        <td class="text-center">
                                                            @if( $user == '')
                                                                No Users
                                                            @else
                                                                {{ $user }}
                                                            @endif
                                                        </td>

                                                        @foreach ($dataArraySkilled3 as $sName => $sVal)
                                                            <td class="text-center">
                                                                <?php
                                                                if (isset($dataArraySkilled3[$sName][$user])) {
                                                                    echo $dataArraySkilled3[$sName][$user];
                                                                } else {
                                                                    echo 0;
                                                                }
                                                                ?>
                                                            </td>
                                                        @endforeach
                                                    </tr>
                                                @endif
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    Have no report for Last month
                                @endif
                            </div>
                            {{-- End Content --}}
                        </div>
                        <div aria-expanded="true" class="tab-pane active" id="sixMonthSkilled" role="tabpanel">
                            {{-- Start Content --}}
                            <div class="card-block">
                                <h4>Last Six Month</h4>
                                @if ( !empty( $dataArraySkilled6 ))
                                    <div class="table-responsive">
                                        <table id="advanced-table"
                                               class="table dt-responsive table-striped table-bordered nowrap"
                                               style="margin-top:2%">
                                            <thead>
                                            <tr>
                                                {{-- <th class="text-center">SL.</th> --}}
                                                <th class="text-center">User Name</th>

                                                @foreach ($dataArraySkilled6 as $sName => $sVal)
                                                    <th class="text-center">{{ $sName }}</th>
                                                @endforeach
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($userArraySkilled6 as $user)
                                                @if ( !empty( $user ))
                                                    <tr>
                                                        {{-- <td class="text-center"></td> --}}
                                                        <td class="text-center">
                                                            @if( $user == '')
                                                                No Users
                                                            @else
                                                                {{ $user }}
                                                            @endif
                                                        </td>

                                                        @foreach ($dataArraySkilled6 as $sName => $sVal)
                                                            <td class="text-center">
                                                                <?php
                                                                if (isset($dataArraySkilled6[$sName][$user])) {
                                                                    echo $dataArraySkilled6[$sName][$user];
                                                                } else {
                                                                    echo 0;
                                                                }
                                                                ?>
                                                            </td>
                                                        @endforeach
                                                    </tr>
                                                @endif
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    Have no report for Last month
                                @endif
                            </div>
                            {{-- End Content --}}
                        </div>
                        <div class="tab-pane" id="oneYearSkilled" role="tabpanel">
                            {{-- Start content --}}
                            <div class="card-block">
                                <h4>Last One Year</h4>
                                @if ( !empty( $dataArraySkilled12 ))
                                    <div class="table-responsive">
                                        <table id="advanced-table"
                                               class="table dt-responsive table-striped table-bordered nowrap"
                                               style="margin-top:2%">
                                            <thead>
                                            <tr>
                                                {{-- <th class="text-center">SL.</th> --}}
                                                <th class="text-center">User Name</th>

                                                @foreach ($dataArraySkilled12 as $sName => $sVal)
                                                    <th class="text-center">{{ $sName }}</th>
                                                @endforeach
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($userArraySkilled12 as $user)
                                                @if ( !empty( $user ))
                                                    <tr>
                                                        {{-- <td class="text-center"></td> --}}
                                                        <td class="text-center">
                                                            @if( $user == '')
                                                                No Users
                                                            @else
                                                                {{ $user }}
                                                            @endif
                                                        </td>

                                                        @foreach ($dataArraySkilled12 as $sName => $sVal)

                                                            <td class="text-center">

                                          @if (isset($dataArraySkilled12[$sName][$user]))
                                                                    <a href="{{ url('crm/lead-all/skill') }}/{{$user}}">{{ $dataArraySkilled12[$sName][$user] }}</a>


                                                                    {{--$dataArraySkilled12[$sName][$user];--}}
                                                                  @else
                                                                    {{ 0 }}
                                                                @endif

                                                            </td>


                                                        @endforeach
                                                    </tr>
                                                @endif
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    Have no report for Last month
                                @endif
                            </div>
                            {{-- End content --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- END SKILLED MIGRATION REPORT --}}

        {{-- START STUDENT VISA REPORT --}}
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-header-text">Student Visa Report</h5>
                    </div>
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs md-tabs" role="tablist">
                        <li class="nav-item">
                            <a aria-expanded="false" class="nav-link" data-toggle="tab" href="#one-monthStudent"
                               role="tab">Last Month</a>
                            <div class="slide"></div>
                        </li>
                        <li class="nav-item">
                            <a aria-expanded="false" class="nav-link" data-toggle="tab" href="#treemonthStudent"
                               role="tab">Last 3 Months</a>
                            <div class="slide"></div>
                        </li>
                        <li class="nav-item">
                            <a aria-expanded="true" class="nav-link active" data-toggle="tab" href="#sixmonthStudent"
                               role="tab">Last 6 Month</a>
                            <div class="slide"></div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#OneYearStudent" role="tab">Last 1 Year</a>
                            <div class="slide"></div>
                        </li>
                    </ul><!-- Tab panes -->
                    <div class="tab-content">
                        <div aria-expanded="false" class="tab-pane" id="one-monthStudent" role="tabpanel">
                            {{-- Start Content --}}
                            <div class="card-block">
                                <h4>Last One Month</h4>
                                @if( !empty($dataArrayVisa))
                                    <div class="table-responsive">
                                        <table id="advanced-table"
                                               class="table dt-responsive table-striped table-bordered nowrap"
                                               style="margin-top:2%">
                                            <thead>
                                            <tr>
                                                {{-- <th class="text-center">SL.</th> --}}
                                                <th class="text-center">User Name</th>

                                                @foreach ($dataArrayVisa as $sName => $sVal)
                                                    <th class="text-center">{{ $sName }}</th>
                                                @endforeach
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($userArrayVisa as $user)
                                                @if ( !empty( $user ))
                                                    <tr>
                                                        {{-- <td class="text-center"></td> --}}
                                                        <td class="text-center">
                                                            @if( $user == '')
                                                                No Users
                                                            @else
                                                                {{ $user }}
                                                            @endif
                                                        </td>

                                                        @foreach ($dataArrayVisa as $sName => $sVal)
                                                            <td class="text-center">
                                                                <?php
                                                                if (isset($dataArrayVisa[$sName][$user])) {
                                                                    echo $dataArrayVisa[$sName][$user];
                                                                } else {
                                                                    echo 0;
                                                                }
                                                                ?>
                                                            </td>
                                                        @endforeach
                                                    </tr>
                                                @endif
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    Have no report for Last month
                                @endif
                            </div>
                        </div>
                        <div aria-expanded="false" class="tab-pane" id="treemonthStudent" role="tabpanel">
                            {{-- Start Content --}}
                            <div class="card-block">
                                <h4>Last Three Month</h4>
                                @if( !empty($dataArrayVisa3))
                                    <div class="table-responsive">
                                        <table id="advanced-table"
                                               class="table dt-responsive table-striped table-bordered nowrap"
                                               style="margin-top:2%">
                                            <thead>
                                            <tr>
                                                {{-- <th class="text-center">SL.</th> --}}
                                                <th class="text-center">User Name</th>

                                                @foreach ($dataArrayVisa3 as $sName => $sVal)
                                                    <th class="text-center">{{ $sName }}</th>
                                                @endforeach
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($userArrayVisa3 as $user)
                                                @if ( !empty( $user ))
                                                    <tr>
                                                        {{-- <td class="text-center"></td> --}}
                                                        <td class="text-center">
                                                            @if( $user == '')
                                                                No Users
                                                            @else
                                                                {{ $user }}
                                                            @endif
                                                        </td>

                                                        @foreach ($dataArrayVisa3 as $sName => $sVal)
                                                            <td class="text-center">
                                                                <?php
                                                                if (isset($dataArrayVisa3[$sName][$user])) {
                                                                    echo $dataArrayVisa3[$sName][$user];
                                                                } else {
                                                                    echo 0;
                                                                }
                                                                ?>
                                                            </td>
                                                        @endforeach
                                                    </tr>
                                                @endif
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    Have no report for Last month
                                @endif
                            </div>
                            {{-- End Content --}}
                        </div>
                        <div aria-expanded="true" class="tab-pane active" id="sixmonthStudent" role="tabpanel">
                            {{-- Start Content --}}
                            <div class="card-block">
                                <h4>Last Six Month</h4>
                                @if( !empty($dataArrayVisa6))
                                    <div class="table-responsive">
                                        <table id="advanced-table"
                                               class="table dt-responsive table-striped table-bordered nowrap"
                                               style="margin-top:2%">
                                            <thead>
                                            <tr>
                                                {{-- <th class="text-center">SL.</th> --}}
                                                <th class="text-center">User Name</th>

                                                @foreach ($dataArrayVisa6 as $sName => $sVal)
                                                    <th class="text-center">{{ $sName }}</th>
                                                @endforeach
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($userArrayVisa6 as $user)
                                                @if ( !empty( $user ))
                                                    <tr>
                                                        {{-- <td class="text-center"></td> --}}
                                                        <td class="text-center">
                                                            @if( $user == '')
                                                                No Users
                                                            @else
                                                                {{ $user }}
                                                            @endif
                                                        </td>

                                                        @foreach ($dataArrayVisa6 as $sName => $sVal)
                                                            <td class="text-center">
                                                                <?php
                                                                if (isset($dataArrayVisa6[$sName][$user])) {
                                                                    echo $dataArrayVisa6[$sName][$user];
                                                                } else {
                                                                    echo 0;
                                                                }
                                                                ?>
                                                            </td>
                                                        @endforeach
                                                    </tr>
                                                @endif
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    Have no report for Last month
                                @endif
                            </div>
                            {{-- End Content --}}
                        </div>
                        <div class="tab-pane" id="OneYearStudent" role="tabpanel">
                            {{-- Start content --}}
                            <div class="card-block">
                                <h4>Last One Year</h4>
                                @if( !empty($dataArrayVisa12))
                                    <div class="table-responsive">
                                        <table id="advanced-table"
                                               class="table dt-responsive table-striped table-bordered nowrap"
                                               style="margin-top:2%">
                                            <thead>
                                            <tr>
                                                {{-- <th class="text-center">SL.</th> --}}
                                                <th class="text-center">User Name</th>

                                                @foreach ($dataArrayVisa12 as $sName => $sVal)
                                                    <th class="text-center">{{ $sName }}</th>
                                                @endforeach
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($userArrayVisa12 as $user)
                                                @if ( !empty( $user ))
                                                    <tr>
                                                        {{-- <td class="text-center"></td> --}}
                                                        <td class="text-center">
                                                            @if( $user == '')
                                                                No Users
                                                            @else
                                                                {{ $user }}
                                                            @endif
                                                        </td>

                                                        @foreach ($dataArrayVisa12 as $sName => $sVal)
                                                        <td class="text-center">

    @if (isset($dataArrayVisa12[$sName][$user]))
                          <a href="{{ url('crm/lead-all/student') }}/{{$user}}">{{ $dataArrayVisa12[$sName][$user] }}</a>


                          {{--$dataArrayVisa12[$sName][$user];--}}
                        @else
                          {{ 0 }}
                      @endif

                  </td>



                                                        @endforeach
                                                    </tr>
                                                @endif
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    Have no report for Last month
                                @endif
                            </div>
                            {{-- End content --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- END STUDENT VISA REPORT --}}


    @endif
    {{--admin--}}

    <div class="row">
        <div class="col-sm-8 {{-- offset-sm-2  --}}default-grid-item">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-header-text">Lead Report</h5>
                </div>
                <div class="card-block">
                    <div class="chart">
                        <canvas id="lineChart" style="height:250px"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <!-- INVOICE STATISTICS start -->
        <div class="col-sm-4 default-grid-item ">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-header-text">In Active Leads</h5>
                </div>
                <div class="card-block">
                    <div class="table-responsive">
                        <table class="table m-b-0">
                            <tbody>
                            <tr>
                                <th>1 Week</th>
                                <td>
                                    {{ $one_week_count }}
                                </td>
                            </tr>
                            <tr>
                                <th>2 Week</th>
                                <td>
                                    {{ $two_week_count }}
                                </td>
                            </tr>
                            <tr>
                                <th>3 Week</th>
                                <td>
                                    {{ $three_week_count }}
                                </td>
                            </tr>
                            <tr>
                                <th>1 Month</th>
                                <td>
                                    {{ $one_month_count }}
                                </td>
                            </tr>
                            <tr>
                                <th> > 1 Month</th>
                                <td>
                                    {{ $one_month_greater_count }}
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!--  INVOICE STATISTICS end -->
    </div>
    @permission(['All','Account Reports'])
    <div class="row">
        <div class="col-sm-8 {{-- offset-sm-2  --}}default-grid-item">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-header-text">Income Expanse Report</h5>
                </div>
                <div class="card-block">
                    <div class="chart">
                        <canvas id="lineChart1" style="height:250px"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-lg-6 col-md-12 default-grid-item ">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-header-text">Balance</h5>
                </div>
                <div class="card-block">
                    <div class="table-responsive">
                        <table class="table m-b-0">
                            <thead>
                            <th>Bank Name</th>
                            <th class="text-right">Amount</th>
                            </thead>
                            <tbody>
                            @php
                                $total=0;
                            @endphp
                            @foreach($banks as $bank)
                                @php
                                    $total += $bank['balance'];
                                @endphp
                                <tr>
                                    <th>{{ $bank['bank_name'] }}</th>
                                    <td class="text-right">{{ number_format($bank['balance'],2) }}</td>

                                </tr>
                            @endforeach
                            <tr>
                                <th>Total Amount</th>
                                <th class="text-right">{{ number_format($total,2) }}</th>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endpermission
    @permission('All')
    <div class="row">
        <!-- INVOICE STATISTICS start -->

        <!--  INVOICE STATISTICS end -->
        <div class="col-xl-8 col-lg-8 col-md-8 default-grid-item ">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-header-text">User wise Report</h5>
                </div>
                <div class="card-block">
                    <div class="table-responsive">
                        <table class="table m-b-0">
                            <thead>
                            <th>Name</th>
                            <th>Total</th>
                            <th>Collected</th>
                            <th>Due</th>
                            <th>Invoiced Amount</th>
                            <th>Collected Amount</th>
                            <th>Due Amount</th>
                            </thead>
                            <tbody>
                            @foreach($counselor_wise_report as $counseler_report)
                                <tr>
                                    <td>{{ $counseler_report['name'] }}</td>
                                    <td class="text-center">{{ $counseler_report['total_count'] }}</td>
                                    <td class="text-center">{{ $counseler_report['collected_count'] }}</td>
                                    <td class="text-center">{{ $counseler_report['due_count'] }}</td>
                                    <td class="text-center">{{ number_format($counseler_report['total'],2) }}</td>
                                    <td class="text-center">{{ number_format($counseler_report['collected'],2) }}</td>
                                    <td class="text-center">{{ number_format($counseler_report['due'],2) }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- Sales Statistics start -->
        <div class="col-xl-4 col-lg-4 col-md-4 default-grid-item ">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-header-text">Task Statistics</h5>
                </div>
                <div class="card-block">
                    <div class="table-responsive">
                        <table class="table m-b-0">
                            <tbody>
                            <thead>
                            <th></th>
                            <th>Yesterday</th>
                            <th>Week</th>
                            </thead>
                            <tr>
                                <th>Total</th>
                                <td>
                                    {{ $yesterday_total_task }}
                                </td>
                                <td>
                                    {{ $week_total_task }}
                                </td>

                            </tr>
                            <tr>
                                <th>Done</th>
                                <td>
                                    {{ $yesterday_total_done }}
                                </td>
                                <td>
                                    {{ $week_total_task }}
                                </td>
                            </tr>
                            <tr>
                                <th>Appointment</th>
                                <td>
                                    {{ $yesterday_total_appointment }}
                                </td>
                                <td>
                                    {{ $week_total_appointment }}
                                </td>
                            </tr>
                            <tr>
                                <th>Phone</th>
                                <td>
                                    {{ $yesterday_total_phone }}
                                </td>
                                <td>
                                    {{ $week_total_phone }}
                                </td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>
                                    {{ $yesterday_total_email }}
                                </td>
                                <td>
                                    {{ $week_total_email }}
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!--  Sales Statistics end -->

    </div>
    @endpermission
    @permission('All')
    <div class="row">
        <!-- Morris Bar start -->
        <div class="col-xl-6 col-lg-12 default-grid-item ">
            <div class="card" style="max-height: 400px;overflow-x: hidden;overflow-y: scroll;">
                <div class="card-header">
                    <h5 class="card-header-text">Users</h5>
                </div>
                <div class="card-block">
                    <div class="table-content">
                        <div class="project-table">
                            <table id="contact-list" class="table  table-striped dt-responsive nowrap">
                                <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Last Login</th>
                                    <th>Last Login Ip</th>
                                    <th>Status</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                date_default_timezone_set("Asia/Dhaka");
                                ?>
                                @foreach($users as $user)
                                    <tr>
                                        <td>
                                            @if($user->active_status==0)
                                                <span class="badge badge-danger"
                                                      style="color:#ff5252;display: inline;min-width: 0px;padding: 0px 3px;font-size:9px">s</span>
                                            @else
                                                @if($user->last_activity)
                                                    @if(date('Y-m-d H:i:s',strtotime($user->last_activity)) >= date('Y-m-d H:i:s',strtotime("-30 minutes")))
                                                        <span class="badge badge-success"
                                                              style="color:#4CAF50;display: inline;min-width: 0px;padding: 0px 3px;font-size:9px">s</span>
                                                    @else
                                                        <span class="badge badge-warning"
                                                              style="color:#f57c00;display: inline;min-width: 0px;padding: 0px 3px;font-size:9px">s</span>

                                                    @endif
                                                @else
                                                    <span class="badge badge-warning"
                                                          style="color:#f57c00;display: inline;min-width: 0px;padding: 0px 3px;font-size:9px">s</span>

                                                @endif
                                            @endif
                                            {{ $user->name }}
                                        </td>
                                        <td>
                                            @if($user->last_login)
                                                {{ date('F j,g:ia',strtotime($user->last_login)) }}
                                            @else
                                                {{ "N/A" }}
                                            @endif
                                        </td>
                                        <td>
                                            {{ $user->last_login_ip }}
                                        </td>
                                        <td>
                                            @if($user->active_status==0)

                                                {{ "Offline" }}
                                            @else
                                                @if($user->last_activity)
                                                    @if(date('Y-m-d H:i:s',strtotime($user->last_activity)) >= date('Y-m-d H:i:s',strtotime("-30 minutes")))
                                                        {{ "Active" }}
                                                    @else
                                                        {{ "Inactive" }}
                                                    @endif
                                                @else
                                                    {{ "Inactive" }}
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="col-xl-6 col-lg-12 default-grid-item ">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-header-text">Deadline Missed</h5>
                </div>
                <div class="card-block p-t-0">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="table-responsive">
                                <table class="table m-b-0">
                                    <thead>
                                    <th>Name</th>
                                    <th>User</th>
                                    <th>Due Date</th>
                                    <th>Priority</th>
                                    </thead>
                                    <tbody>
                                    @if(count($deadline_missed)>0)
                                        @foreach($deadline_missed as $dm)
                                            <tr>
                                                <td>
                                                    {{ $dm->name }}
                                                </td>
                                                <td>
                                                    {{ $dm->user->name }}
                                                </td>
                                                <td>
                                                    @if($dm->due_date)
                                                        {{ date('F j g:ia',strtotime($dm->due_date)) }}
                                                    @else
                                                        {{ date('F j g:ia',strtotime($dm->call_date)) }}
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if($dm->priority_level ==0)
                                                        <label class="label label-info">Low</label>
                                                    @elseif($dm->priority_level ==1)
                                                        <label class="label label-warning">Medium</label>
                                                    @else
                                                        <label class="label label-danger">High</label>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        {{ "No Records Available" }}
                                    @endif
                                    </tbody>
                                    <tfoot>
                                    <td colspan="4">
                                        <a href="{{ url('crm/deadline_missed_admin') }}"
                                           class="btn btn-block btn-primary waves-effect waves-light">View All</a>
                                    </td>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        @endpermission
        @permission('Task')
        <div class="row">
            <div class="col-md-12">
                <div class="col-sm-6 default-grid-item ">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-header-text">Task Statistics</h5>
                        </div>
                        <div class="card-block">
                            <div class="table-responsive">
                                <table class="table m-b-0">
                                    <tbody>
                                    <thead>
                                    <th></th>
                                    <th>Yesterday</th>
                                    <th>Week</th>
                                    </thead>
                                    <tr>
                                        <th>Total</th>
                                        <td>
                                            {{ $yesterday_total_task }}
                                        </td>
                                        <td>
                                            {{ $week_total_task }}
                                        </td>

                                    </tr>
                                    <tr>
                                        <th>Done</th>
                                        <td>
                                            {{ $yesterday_total_done }}
                                        </td>
                                        <td>
                                            {{ $week_total_task }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Appointment</th>
                                        <td>
                                            {{ $yesterday_total_appointment }}
                                        </td>
                                        <td>
                                            {{ $week_total_appointment }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Phone</th>
                                        <td>
                                            {{ $yesterday_total_phone }}
                                        </td>
                                        <td>
                                            {{ $week_total_phone }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Email</th>
                                        <td>
                                            {{ $yesterday_total_email }}
                                        </td>
                                        <td>
                                            {{ $week_total_email }}
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-12 default-grid-item ">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-header-text">Deadline Missed</h5>
                        </div>
                        <div class="card-block p-t-0">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="table-responsive">
                                        <table class="table m-b-0">
                                            <thead>
                                            <th>Name</th>
                                            <th>User</th>
                                            <th>Due Date</th>
                                            <th>Priority</th>
                                            </thead>
                                            <tbody>
                                            @if(count($deadline_missed)>0)
                                                @foreach($deadline_missed as $dm)
                                                    <tr>
                                                        <td>
                                                            {{ $dm->name }}
                                                        </td>
                                                        <td>
                                                            {{ $dm->user->name }}
                                                        </td>
                                                        <td>
                                                            @if($dm->due_date)
                                                                {{ date('F j g:ia',strtotime($dm->due_date)) }}
                                                            @else
                                                                {{ date('F j g:ia',strtotime($dm->call_date)) }}
                                                            @endif
                                                        </td>
                                                        <td class="text-center">
                                                            @if($dm->priority_level ==0)
                                                                <label class="label label-info">Low</label>
                                                            @elseif($dm->priority_level ==1)
                                                                <label class="label label-warning">Medium</label>
                                                            @else
                                                                <label class="label label-danger">High</label>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="4">{{ "No Records Available" }}</td>
                                                </tr>
                                            @endif
                                            </tbody>
                                            @if(count($deadline_missed)>0)
                                                <tfoot>
                                                <td colspan="4">
                                                    <a href="{{ url('crm/deadline_missed_admin') }}"
                                                       class="btn btn-block btn-primary waves-effect waves-light">View
                                                        All</a>
                                                </td>
                                                </tfoot>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endpermission
            <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.6.0/Chart.bundle.min.js"
                    type="text/javascript"></script>
            <script type="text/javascript">

                $(document).ready(function () {
                    /*"January", "February", "March", "April", "May", "June", "July","August","September","October","November","December"*/

                    new Chart(document.getElementById("lineChart"), {
                        type: 'bar',
                        data: {
                            labels: [
                                @foreach($rep_month as $month)
                                    "{{ $month }}" @if(!$loop->last),@endif
                                @endforeach
                            ],
                            datasets: [
                                {
                                    label: "Lead",
                                    backgroundColor: "#3e95cd",
                                    data: {{ $lead_count }}
                                }
                            ]
                        },
                        options: {
                            title: {
                                display: true,
                                text: 'Monthly Lead Report'
                            }
                        }
                    });

                    new Chart(document.getElementById("lineChart1"), {
                        type: 'bar',
                        data: {
                            labels: [
                                @foreach($rep_month as $month)
                                    "{{ $month }}" @if(!$loop->last),@endif
                                @endforeach
                            ],
                            datasets: [
                                {
                                    label: "Income",
                                    backgroundColor: "#3e95cd",
                                    data: {{ $rev_amount }}
                                }, {
                                    label: "Expense",
                                    backgroundColor: "#8e5ea2",
                                    data: {{ $exp_amount }}
                                }
                            ]
                        },
                        options: {
                            title: {
                                display: true,
                                text: 'Income Expense Report'
                            }
                        }
                    });

                });
            </script>
            <style type="text/css">
                .info-box {
                    display: block;
                    min-height: 90px;
                    background: #fff;
                    width: 100%;
                    box-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
                    border-radius: 2px;
                    margin-bottom: 15px;
                }

                .info-box-icon {
                    border-top-left-radius: 2px;
                    border-top-right-radius: 0;
                    border-bottom-right-radius: 0;
                    border-bottom-left-radius: 2px;
                    display: block;
                    float: left;
                    height: 90px;
                    width: 90px;
                    text-align: center;
                    font-size: 45px;
                    line-height: 90px;
                    background: rgba(0, 0, 0, 0.2);
                }

                .bg-aqua {
                    background-color: #4FC1E9 !important;
                }

                .info-box-content {
                    padding: 5px 10px;
                    margin-left: 90px;
                }

                .info-box-text {
                    display: block;
                    font-size: 14px;
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                }

                .info-box-text {
                    text-transform: uppercase;
                }

                .info-box-number {
                    display: block;
                    font-weight: bold;
                    font-size: 18px;
                }

                .info-box-icon i {
                    color: #fff !important;
                }

                .notice-board h2 {
                    font-size: 17px;
                    line-height: 29px;
                    margin: 0;
                    padding: 0;
                }

                .notice-board {
                    padding: 0 15px;
                }

                h5.card-header-text.notice-head {
                    padding: 15px 15px 0;
                }
            </style>
@endif
@endsection
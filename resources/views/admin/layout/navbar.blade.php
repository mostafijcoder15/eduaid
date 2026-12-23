<!-- Navbar-->
<div class="card-block button-list notifications" style="display: none">
    {{-- <a href="#!" class="btn btn-success waves-effect" data-from="bottom" data-align="right" data-type="success" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Success</a> --}}


    <a href="#!" class="btn btn-warning waves-effect notifi_btn" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Warning</a>


    {{-- <a href="#!" class="btn btn-danger waves-effect d1" data-from="bottom" data-align="right" data-type="danger" data-animation-in="animated fadeInRight" data-animation-out="animated fadeOutRight">Danger</a> --}}

</div>
<header class="main-header-top hidden-print">
    <a href="{{ url('/dashboard') }}" class="logo"><img class="img-fluid able-logo" src="{{ asset('/others/logo_revinr.png') }}" alt="Theme-logo" style="width:60px;"></a>
    <nav class="navbar navbar-static-top">
        <!-- Sidebar toggle button-->
        <a href="#!" data-toggle="offcanvas" class="sidebar-toggle"></a>
        <ul class="top-nav lft-nav">
            
            <li class="dropdown pc-rheader-submenu message-notification search-toggle" style="display: none">
                <a href="#!" id="morphsearch-search" class="drop icon-circle txt-white">
                    <i class="ti-search"></i>
                </a>
            </li>
        </ul>
        <!-- Navbar Right Menu-->
        <div class="navbar-custom-menu">
            <ul class="top-nav">
                <!--Notification Menu-->
                <li class="dropdown notification-menu">

                    <a href="#!" id="noti_hide" data-toggle="dropdown"  aria-expanded="false" class="dropdown-toggle">
                        <i class="icon-bell"></i>
                        <!--@if($web_lead_notifi_count > 0)-->
                        <!--    <span class="badge badge-danger header-badge noti_bln">{{ $web_lead_notifi_count }}</span>-->
                        <!--@endif-->
                        @if(count($unreadnotifications) > 0)
                            <span class="badge badge-danger header-badge noti_bln">{{count($unreadnotifications)}}</span>
                        @endif
                    </a>
                    <ul class="dropdown-menu">
                            <!--<li class="not-head">You have <b class="text-primary">@if($web_lead_notifi_count > 0){{ $web_lead_notifi_count }}@else 0 @endif</b> new notifications.</li>-->
                            <!--@if($web_lead_notifi_count > 0)-->
                            <!--    @foreach($web_lead_notifi as $i=>$notifi)-->
                            <!--        @if($i <= 3)-->
                            <!--            <li class="bell-notification">-->
                            <!--                <a href="@if(Auth::user()->can('all')){{ url('crm/lead_unassigned') }}@else{{ url('crm/lead') }}@endif" class="media">-->
                            <!--                    <span class="media-left media-icon">-->
                            <!--                      <img class="img-circle" src="{{ asset('/others/user.png') }}" alt="User Image">-->
                            <!--                    </span>-->
                            <!--                    @if(Auth::id() ==1)-->
                            <!--                    <div class="media-body"><span class="block">{{ $notifi->first_name }} Registered </span>-->
                            <!--                        <span class="text-muted block-time">{{ $notifi->created_at->diffForHumans() }}</span>-->
                            <!--                    </div>-->
                            <!--                    @else-->
                            <!--                    <div class="media-body"><span class="block">A new lead assigned to {{ Auth::user()->name }}.</span>-->
                            <!--                        <span class="text-muted block-time">{{ $notifi->updated_at->diffForHumans() }}</span>-->
                            <!--                    </div>-->
                                                
                            <!--                    @endif-->
                            <!--                </a>-->
                            <!--            </li>-->
                            <!--        @endif-->
                            <!--    @endforeach-->
                            <!--        <li class="not-footer">-->
                            <!--            @if(Auth::user()->can('All'))-->
                            <!--                <a href="{{ url('crm/lead_unassigned') }}">See all unassigned leads.</a>-->
                            <!--            @else-->
                            <!--                <a href="{{ url('crm/lead') }}">See all leads.</a>-->
                            <!--            @endif-->
                            <!--        </li>-->
                            <!--@endif-->
                            
                            @forelse($notifications as $notification)
                                @includeIf('notifications.'.snake_case(class_basename($notification->type)))
                                @empty
                                <br>
                                <p class="text-center no_notifications">0 Notifications</p>
                            @endforelse
                            
                            <li class="not-footer">
                                @if(Auth::user()->can('All'))
                                    <a href="{{ url('crm/lead_unassigned') }}">See all unassigned leads.</a>
                                @else
                                    <a href="{{ url('crm/lead') }}">See all leads.</a>
                                @endif
                            </li>
                    </ul>
                </li>
                <!-- chat dropdown -->
                <li class="pc-rheader-submenu ">
                    <a href="#!" class="drop icon-circle displayChatbox">
                        <i class="icon-bubbles"></i>
                        @if($task_notifi_count > 0)
                            <span class="badge badge-danger header-badge">{{ $task_notifi_count }}</span>
                        @endif
                    </a>

                </li>
                <!-- window screen -->
                <li class="pc-rheader-submenu">
                    <a href="#!" class="drop icon-circle" onclick="javascript:toggleFullScreen()">
                        <i class="icon-size-fullscreen"></i>
                    </a>

                </li>
                <!-- User Menu-->
                <li class="dropdown">
                    <a href="#!" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false" class="dropdown-toggle drop icon-circle drop-image">
                        <span>
                           
                                    <img class="img-circle" src="@if(Auth::user()->photo !=''){!! url('uploads/'.Auth::user()->photo) !!} @else {{ asset('/others/user_image.png') }} @endif" style="width:40px;" alt="User Image">
                           
                                    <!--<img class="img-circle " src="{{ asset('/others/user_image.png') }}" style="width:40px;" alt="User Image">-->
                            
                           
                        </span>
                        <span>{{ Auth::user()->name }} <i class=" icofont icofont-simple-down"></i></span>

                    </a>
                    <ul class="dropdown-menu settings-menu">
                        <li><a href="{{ url('crm/user/profile') }}"><i class="icon-user"></i> Profile</a></li>
                        <li>
                            <a href="{{ route('logout') }}" onclick="event.preventDefault();
                              document.getElementById('logout-form').submit();">
                                <i class="icon-logout"></i> Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                {{ csrf_field() }}
                            </form>
                        </li>

                    </ul>
                </li>
            </ul>

            <!-- search -->
            <div id="morphsearch" class="morphsearch">
                <form class="morphsearch-form">

                    <input class="morphsearch-input" type="search" placeholder="Search..." />

                    <button class="morphsearch-submit" type="submit">Search</button>

                </form>
                <div class="morphsearch-content">
                    <div class="dummy-column">
                        <h2>People</h2>
                        <a class="dummy-media-object" href="#!">
                            <img class="round" src="http://0.gravatar.com/avatar/81b58502541f9445253f30497e53c280?s=50&d=identicon&r=G" alt="Sara Soueidan" />
                            <h3>Sara Soueidan</h3>
                        </a>

                        <a class="dummy-media-object" href="#!">
                            <img class="round" src="http://1.gravatar.com/avatar/9bc7250110c667cd35c0826059b81b75?s=50&d=identicon&r=G" alt="Shaun Dona" />
                            <h3>Shaun Dona</h3>
                        </a>
                    </div>
                    <div class="dummy-column">
                        <h2>Popular</h2>
                        <a class="dummy-media-object" href="#!">
                            <img src="{{ asset('/admin/assets/images/avatar-1.png') }}" alt="PagePreloadingEffect" />
                            <h3>Page Preloading Effect</h3>
                        </a>

                        <a class="dummy-media-object" href="#!">
                            <img src="{{ asset('/admin/assets/images/avatar-1.png') }}" alt="DraggableDualViewSlideshow" />
                            <h3>Draggable Dual-View Slideshow</h3>
                        </a>
                    </div>
                    <div class="dummy-column">
                        <h2>Recent</h2>
                        <a class="dummy-media-object" href="#!">
                            <img src="{{ asset('/admin/assets/images/avatar-1.png') }}" alt="TooltipStylesInspiration" />
                            <h3>Tooltip Styles Inspiration</h3>
                        </a>
                        <a class="dummy-media-object" href="#!">
                            <img src="{{ asset('/admin/assets/images/avatar-1.png') }}" alt="NotificationStyles" />
                            <h3>Notification Styles Inspiration</h3>
                        </a>
                    </div>
                </div>
                <!-- /morphsearch-content -->
                <span class="morphsearch-close"><i class="icofont icofont-search-alt-1"></i></span>
            </div>
            <!-- search end -->
        </div>
    </nav>
</header>
<!-- Side-Nav-->
<aside class="main-sidebar hidden-print">
    <section class="sidebar" id="sidebar-scroll">
        <!-- Sidebar Menu-->
        <ul class="sidebar-menu">
            <li class="nav-level"></li>
            <li class="treeview @if($page_name=='dashboard'){{ 'active' }}@endif">
                <a class="waves-effect waves-dark" href="{{ url('/dashboard') }}">
                    <i class="ti-dashboard text-purple"></i>
                    <span> Dashboard</span>
                </a>
            </li>
            <li class="nav-level"> <span></span></li>
            {{-- @permission(['All'])
            <li class="nav-level"> <span></span></li>
            <li class="treeview @if($page_name=='Clients' || $page_name=='Client Create' || $page_name=='Client Edit'){{ 'active' }}@endif">
                <a class="waves-effect waves-dark" href="{{ url('crm/client') }}">
                    <i class="ion-person-stalker"></i>
                    <span> Clients</span>
                </a>
            </li>
            @endpermission
            <li class="nav-level"> <span></span></li> --}}
            @permission(['All','Leads'])
                <li class="treeview @if($page_name=='Leads' || $page_name=='Lead Create' || $page_name=='Lead Edit'){{ 'active' }}@endif">
                    <a class="waves-effect waves-dark" href="{{ url('crm/lead') }}">
                        <i class="zmdi zmdi-accounts-list"></i>
                        <span> Leads</span>
                    </a>
                </li>
                <li class="nav-level"> <span></span></li>
            @endpermission
            <li class="treeview @if($page_name=='Currencies' || $page_name=='Notice Board' || $page_name=='Currency Edit'){{ 'active' }}@endif">
                    <a class="waves-effect waves-dark" href="{{ url('crm/notice-list') }}">
                        <i class="zmdi zmdi-accounts-list"></i>
                        <span> Notice Board</span>
                    </a>
                </li>
                <li class="nav-level"> <span></span></li>
            
            <li class="treeview @if($page_name=='All Tasks'){{ 'active' }}@endif">
                <a class="waves-effect waves-dark" href="{{ url('crm/all_tasks') }}">
                    <i class="ion-clipboard"></i>
                    <span>All Tasks</span>
                </a>
            </li>
            
            <li class="nav-level"> <span></span></li>
             
            <li class="treeview @if($page_name=='Tasks'){{ 'active' }}@endif">
                <a class="waves-effect waves-dark" href="{{ url('crm/user_tasks') }}">
                    <i class="ion-clipboard"></i>
                    <span>Personal Tasks</span>
                </a>
            </li>
            <li class="nav-level"> <span></span></li>
           
            @permission(['All','Calendar'])
            <li class="treeview @if($page_name=='Calendar'){{ 'active' }}@endif">
                <a class="waves-effect waves-dark" href="{{ url('crm/task_calendar') }}">
                    <i class="zmdi zmdi-calendar"></i>
                    <span>Calendar</span>
                </a>
            </li>
            <li class="nav-level"> <span></span></li>
            @endpermission
            @permission(['All','Invoice'])
                <li class="treeview @if($page_name=='Invoices' || $page_name =='Invoice Create' || $page_name=='Invoice Edit'){{ 'active' }}@endif">
                    <a class="waves-effect waves-dark" href="{{ url('crm/invoice') }}">
                        <i class="zmdi zmdi-money-box"></i>
                        <span>Invoice</span>
                    </a>
                </li>
                <li class="nav-level"> <span></span></li>
            @endpermission
            @permission('All')
                <li class="treeview @if($page_name=='Activity Log'){{ 'active' }}@endif">
                    <a class="waves-effect waves-dark" href="{{ url('crm/activity') }}">
                        <i class="icofont icofont-edit"></i>
                        <span>Activity Log</span>
                    </a>
                </li>



            <li class="nav-level"> <span></span></li>
            @endpermission
            @permission('All')
            <li class="treeview @if($page_name=='Lead Log'){{ 'active' }}@endif">
                <a class="waves-effect waves-dark" href="{{ url('crm/lead-all/leadlog') }}">
                    <i class="icofont icofont-open-eye"></i>
                    <span>Lead Log</span>
                </a>
            </li>

                <li class="nav-level"> <span></span></li>
            @endpermission
            @permission(['All','Service Report'])
                <li class="treeview @if($page_name=='Business Migration Report' || $page_name == 'Skilled Migration Report' || $page_name=='Student Visa Report'){{ 'active' }}@endif">
                    <a class="waves-effect waves-dark" href="#">
                        <i class="zmdi zmdi-chart"></i>
                        <span> Service Reports</span>
                        <i class="icon-arrow-down"></i>
                    </a>
                    <ul class="treeview-menu">
                        <li class="@if($page_name=='Business Migration Report'){{ 'active' }} @endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/report/business') }}">
                                <i class="icon-arrow-right"></i> Business Migration
                            </a>
                        </li>
                        <li class="@if($page_name=='Skilled Migration Report'){{ 'active' }} @endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/report/skilled_migration') }}">
                                <i class="icon-arrow-right"></i> Skilled Migration
                            </a>
                        </li>
                        <li class="@if($page_name=='Student Visa Report'){{ 'active' }} @endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/report/student_visa') }}">
                                <i class="icon-arrow-right"></i> Student Visa
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-level"> <span></span></li>
            @endpermission
            @permission(['All','Finance'])
                <li class="treeview @if($page_name=='Revenue Add' || $page_name == 'Expanse Add' || $page_name=='Transaction Add' || $page_name=='Account Heads' || $page_name=='Account Head Create' || $page_name=='Account Head Edit' ){{ 'active' }}@endif">
                    <a class="waves-effect waves-dark" href="#">
                        <i class="zmdi zmdi-money-box"></i>
                        <span> Finance</span>
                        <i class="icon-arrow-down"></i>
                    </a>
                    <ul class="treeview-menu">
                        <li class="@if($page_name=='Revenue Add'){{ 'active' }} @endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/revenue/create') }}">
                                <i class="icon-arrow-right"></i> Add Revenue
                            </a>
                        </li>
                        <li class="@if($page_name=='Expanse Add'){{ 'active' }} @endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/expanse/create') }}">
                                <i class="icon-arrow-right"></i> Add Expanse
                            </a>
                        </li>
                        <li class="@if($page_name=='Transaction Add'){{ 'active' }} @endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/transaction/create') }}">
                                <i class="icon-arrow-right"></i> Add Transaction
                            </a>
                        </li>
                        <li class="@if($page_name=='Account Heads' || $page_name=='Account Head Create' || $page_name=='Account Head Edit'){{ 'active' }}@endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/account_head') }}">
                                <i class="icon-arrow-right"></i> Account Heads
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-level"> <span></span></li>
            @endpermission
            @permission(['All','Account Reports'])
                <li class="treeview @if($page_name=='Journal' || $page_name == 'Expanse Report' || $page_name=='Revenue Report'){{ 'active' }}@endif">
                    <a class="waves-effect waves-dark" href="#">
                        <i class="zmdi zmdi-money"></i>
                        <span> Account Reports</span>
                        <i class="icon-arrow-down"></i>
                    </a>
                    <ul class="treeview-menu">
                        <li class="@if($page_name=='Journal'){{ 'active' }} @endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/journal') }}">
                                <i class="icon-arrow-right"></i> Journal
                            </a>
                        </li>
                        <li class="@if($page_name=='Expanse Report'){{ 'active' }} @endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/expanse/report') }}">
                                <i class="icon-arrow-right"></i> Expanse Report
                            </a>
                        </li>
                        <li class="@if($page_name=='Revenue Report'){{ 'active' }} @endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/revenue/report') }}">
                                <i class="icon-arrow-right"></i> Revenue Report
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-level"> <span></span></li>
            @endpermission
            @permission('All')
                <li class="treeview @if($page_name=='Permissions' || $page_name=='Permission Create' || $page_name=='Permission Edit'){{ 'active' }}@endif">
                    <a class="waves-effect waves-dark" href="{{ url('crm/permission') }}">
                        <i class="icon-key"></i>
                        <span> Permissions</span>
                    </a>
                </li>
                <li class="nav-level"> <span></span></li>
            @endpermission
            @permission('All')
                <li class="treeview @if($page_name=='Roles' || $page_name=='Role Create' || $page_name=='Role Edit'){{ 'active' }}@endif">
                    <a class="waves-effect waves-dark" href="{{ url('crm/role') }}">
                        <i class="zmdi zmdi-account-box-o"></i>
                        <span> Roles</span>
                    </a>
                </li>
                <li class="nav-level"> <span></span></li>
            @endpermission

           @permission(['All','mappointments'])
            <li class="{{ request()->is('web/appointments*') ? 'active' : '' }}">
                <a class="waves-effect waves-dark" href="{{route('web-appointment-list')}}">
                    <i class="zmdi zmdi-mail-send zmd-fw"></i> Appointment
                </a>
            </li>
            <li class="nav-level"> <span></span></li>
         @endpermission

            <li class="treeview @if($page_name=='Profile'){{ 'active' }}@endif">
                <a class="waves-effect waves-dark" href="{{ url('crm/user/profile') }}">
                    <i class="ion-person"></i>
                    <span> Profile</span>
                </a>
            </li>
            <li class="nav-level"> <span></span></li>
            @permission('All')
                <li class="treeview @if($page_name=='Users' || $page_name=='User Create' || $page_name=='User Edit'){{ 'active' }}@endif">
                    <a class="waves-effect waves-dark" href="{{ url('crm/user') }}">
                        <i class="ion-person"></i>
                        <span> Users</span>
                    </a>
                </li>
                <li class="nav-level"> <span></span></li>
            @endpermission

            @permission(['All','Configuration'])
                <li class="treeview @if($page_name=='Tags' || $page_name=='Tag Create' || $page_name=='Tag Edit' || $page_name=='Services' || $page_name=='Service Create' || $page_name=='Service Edit' || $page_name=='Document List' || $page_name=='Document List Create' || $page_name=='Document List Edit' || $page_name=='Documents' || $page_name=='Document Create' || $page_name=='Document Edit' || $page_name=='Lead Document' || $page_name =='Lead Required Documents' || $page_name =='Lead Required Documents Update' || $page_name=='Lead Status' || $page_name=='Lead Status Create' || $page_name=='Lead Status Edit' || $page_name=='Lead Sources' || $page_name=='Lead Source Create' || $page_name=='Lead Source Edit' || $page_name=='Service Statuses' || $page_name=='Service Status Create' || $page_name=='Service Status Edit' || $page_name=='States' || $page_name=='State Create' || $page_name=='State Edit' || $page_name=='Universities' || $page_name=='University Create' || $page_name=='University Edit' || $page_name=='Course Groups' || $page_name=='Course Group Create' || $page_name=='Course Group Edit' || $page_name=='Course' || $page_name=='Course Create' || $page_name=='Course Edit' || $page_name=='Currencies' || $page_name=='Notice Board' || $page_name=='Lead Docuument' || $page_name=='Local University' || $page_name=='Surveyer List') || $page_name=='FCA Management'){{ 'active' }}@endif">
                    <a class="waves-effect waves-dark" href="#">
                        <i class="zmdi zmdi-settings"></i>
                        <span> Configuration</span>
                        <i class="icon-arrow-down"></i>
                    </a>
                    <ul class="treeview-menu">
                        <!--<li class="@if($page_name=='Currencies' || $page_name=='Notice Board' || $page_name=='Currency Edit'){{ 'active' }} @endif">-->
                        <!--    <a class="waves-effect waves-dark" href="{{ url('crm/notice-list') }}">-->
                        <!--        <i class="icon-arrow-right"></i> Notice Board-->
                        <!--    </a>-->
                        <!--</li>-->

                        <li class="@if($page_name=='Document List' || $page_name=='Document List Create' || $page_name=='Document List Edit'){{ 'active' }}@endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/documents_list') }}">
                                <i class="icon-arrow-right"></i> Documents List
                            </a>
                        </li>

                        <li class="@if($page_name=='Lead Required Documents' || $page_name=='Lead Required Documents Update'){{ 'active' }}@endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/document_for_lead') }}">
                                <i class="icon-arrow-right"></i> Required Documents (Lead)
                            </a>
                        </li>

                        <li class="@if($page_name=='Documents' || $page_name=='Document Create' || $page_name=='Document Edit'){{ 'active' }}@endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/document') }}">
                                <i class="icon-arrow-right"></i> Required Documents (Service)
                            </a>
                        </li>

                        <li class="@if($page_name=='Lead Document'){{ 'active' }} @endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/document-list') }}">
                                <i class="icon-arrow-right"></i> Service Forms by counselor
                            </a>
                        </li>

                        <li class="@if($page_name=='Currencies' || $page_name=='Currency Create' || $page_name=='Currency Edit'){{ 'active' }} @endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/currency') }}">
                                <i class="icon-arrow-right"></i> Currency Management
                            </a>
                        </li>

                        <li class="@if($page_name=='Tags' || $page_name=='Tag Create' || $page_name=='Tag Edit'){{ 'active' }} @endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/tag') }}">
                                <i class="icon-arrow-right"></i> Tags
                            </a>
                        </li>

                        <li class="@if($page_name=='Services' || $page_name=='Service Create' || $page_name=='Service Edit'){{ 'active' }}@endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/service') }}">
                                <i class="icon-arrow-right"></i> Services
                            </a>
                        </li>
                        <li class="@if($page_name=='Service Statuses' || $page_name=='Service Status Create' || $page_name=='Service Status Edit'){{ 'active' }}@endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/service_status') }}">
                                <i class="icon-arrow-right"></i> Service Status
                            </a>
                        </li>

                        <li class="@if($page_name=='Countries'){{ 'active' }}@endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/country') }}">
                                <i class="icon-arrow-right"></i> Countries
                            </a>
                        </li>

                        

                        <li class="@if($page_name=='States' || $page_name=='State Create' || $page_name=='State Edit'){{ 'active' }}@endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/state') }}">
                                <i class="icon-arrow-right"></i> States
                            </a>
                        </li>

                        <li class="@if($page_name=='Universities' || $page_name=='University Create' || $page_name=='University Edit'){{ 'active' }}@endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/university') }}">
                                <i class="icon-arrow-right"></i> Universities
                            </a>
                        </li>

                        <li class="@if($page_name=='Course Groups' || $page_name=='Course Group Create' || $page_name=='Course Group Edit'){{ 'active' }}@endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/course_group') }}">
                                <i class="icon-arrow-right"></i> Course Groups
                            </a>
                        </li>

                        <li class="@if($page_name=='Course' || $page_name=='Course Create' || $page_name=='Course Edit'){{ 'active' }}@endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/course') }}">
                                <i class="icon-arrow-right"></i> Courses
                            </a>
                        </li>

                        <li class="@if($page_name=='Lead Status' || $page_name=='Lead Status Create' || $page_name=='Lead Status Edit'){{ 'active' }}@endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/lead_status') }}">
                                <i class="icon-arrow-right"></i> Lead Status
                            </a>
                        </li>

                        <li class="@if($page_name=='Lead Sources' || $page_name=='Lead Source Create' || $page_name=='Lead Source Edit'){{ 'active' }}@endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/lead_source') }}">
                                <i class="icon-arrow-right"></i> Lead Sources
                            </a>
                        </li>

                        <li class="@if($page_name=='Company Setup'){{ 'active' }}@endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/company_setup') }}">
                                <i class="icon-arrow-right"></i> Company Setup
                            </a>
                        </li>

                        <li class="@if($page_name=='Local University'){{ 'active' }}@endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/local-university') }}">
                                <i class="icon-arrow-right"></i> Local University
                            </a>
                        </li>
                        
                        <li class="@if($page_name=='Surveyer List'){{ 'active' }}@endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/surveyer-list') }}">
                                <i class="icon-arrow-right"></i> Surveyer List
                            </a>
                        </li>
                        
                        <li class="@if($page_name=='FCA Management'){{ 'active' }}@endif">
                            <a class="waves-effect waves-dark" href="{{ url('crm/fca-list') }}">
                                <i class="icon-arrow-right"></i> FCA Management
                            </a>
                        </li>

                    </ul>
                </li>
                <li class="nav-level"> <span></span></li>
                @endpermission

                <!-- News Letter -->

                @permission(['All','Configuration']) 

                <li class="treeview @if($page_name=='Newsletter' || $page_name=='Newsletter Create' || $page_name=='Newsletter Edit'){{ 'active' }}@endif">
                <a class="waves-effect waves-dark" href="{{ url('crm/newsletter') }}">
                    <i class="ion-person"></i>
                    <span> Newsletter</span>
                </a>
                </li>
                <li class="nav-level"> <span></span></li>
                

                 <li class="treeview @if($page_name=='Subscribe List'){{ 'active' }}@endif">
                <a class="waves-effect waves-dark" href="{{ url('crm/user-subscriber-list') }}">
                    <i class="ion-person"></i>
                    <span>User Subscribe List</span>
                </a>
               </li>
              <li class="nav-level"> <span></span></li>
@endpermission

                {{--eduaid web navbar start--}}
                @permission(['All','Web-settings'])
                <li>
                    <div style="border-top: 5px solid #ebeff2;
                         padding: 15px 5px;
                         text-align: center;
                         box-shadow: 0px 3px 5px #ccd3d8;
                         margin: 7px 0px;
                         background: #39444e;
                         color: #c1c1c1; ">
                        ---- Eduaid Web Settings ----
                    </div>
                </li>
                
                {{--University Setting navbar--}}
                <li class="treeview">
                    <a class="waves-effect waves-dark" href="#">
                        <i class="zmdi zmdi-balance-wallet zmd-fw"></i>
                        <span>University Setting </span>
                        <i class="icon-arrow-down"></i>
                    </a>
                    <ul class="treeview-menu" style="{{ request()->is('web/universitylist*','web/university/semister*','web/university/program-type*','web/university/course-groups*','web/course*') ? 'display:block' : '' }}">
                      
                        <li class="{{ request()->is('web/universitylist*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{ route('web-university-lists')}}">
                                <i class="icon-arrow-right"></i> University List
                            </a>
                        </li>
                      

                        <li class="{{ request()->is('web/university/semister*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{route('web-university-semister')}}">
                                <i class="icon-arrow-right"></i> Semister List
                            </a>
                        </li>
                        
                        <li class="{{ request()->is('web/university/program-type*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{ route('web-university-program-type')}}">
                                <i class="icon-arrow-right"></i> Program Type List
                            </a>
                        </li>
                        
                        <li class="{{ request()->is('web/university/course-groups*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{route('web-university-course_groups')}}">
                                <i class="icon-arrow-right"></i> Course Groups
                            </a>
                        </li>

                        <li class="{{ request()->is('web/course*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{route('web-course-list')}}">
                                <i class="icon-arrow-right"></i> Courses
                            </a>
                        </li>
                        
                    </ul>
                </li>
                
                {{-- common setting list --}}
                <li class="nav-level"> <span></span></li>
                <li class="treeview">
                    <a class="waves-effect waves-dark" href="#">
                        <i class="zmdi zmdi-incandescent zmd-fw"></i>
                        <span>Common Setting List</span>
                        <i class="icon-arrow-down"></i>
                    </a>
                    <ul class="treeview-menu" style="{{ request()->is('web/testimonial*','web/faq*','web/country*','web/state*','web/news*','web/blogs*','web/about*','crm/offices*') ? 'display:block' : '' }}">
                        <li class="{{ request()->is('web/testimonial*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{route('web-testimonial')}}">
                                <i class="icon-arrow-right"></i> Testimonial List
                            </a>
                        </li>

                        <li class="{{ request()->is('web/faq*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{route('web-faq-lists')}}">
                                <i class="icon-arrow-right"></i> Faq List
                            </a>
                        </li>

                        <li class="{{ request()->is('web/country*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{route('web-country-index')}}">
                                <i class="icon-arrow-right"></i> Country List
                            </a>
                        </li>
                        <li class="{{ request()->is('web/state*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{route('web-states-index')}}">
                                <i class="icon-arrow-right"></i> States List
                            </a>
                        </li>
                        <li class="{{ request()->is('web/news*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{route('web-news-lists')}}">
                                <i class="icon-arrow-right"></i> News List
                            </a>
                        </li>
                        <li class="{{ request()->is('web/blogs*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{route('web-blogs-lists')}}">
                                <i class="icon-arrow-right"></i> Blog List
                            </a>
                        </li>
                        <li class="{{ request()->is('web/about*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{route('web-about-list')}}">
                                <i class="icon-arrow-right"></i> About Settings
                            </a>
                        </li>
                        <li class="{{ request()->is('crm/offices*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{route('office-list')}}">
                                <i class="icon-arrow-right"></i> Office List
                            </a>
                        </li>
                    </ul>
                 </li>

                 {{-- visa types pages--}}
                 <li class="nav-level"> <span></span></li>
                <li class="treeview">
                    <a class="waves-effect waves-dark" href="#">
                        <i class="zmdi zmdi-mail-send zmd-fw"></i>
                        <span>Visa Type Pages</span>
                        <i class="icon-arrow-down"></i>
                    </a>
                    <ul class="treeview-menu" style="{{ request()->is('web/migration-summaries*','web/visa-type-list','web/speciallist') ? 'display:block' : '' }}">
                        <li class="{{ request()->is('web/migration-summaries*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{route('migration-summaries-index')}}">
                                <i class="icon-arrow-right"></i> Migration Summary
                            </a>
                        </li>
                        <li class="{{ request()->is('web/visa-type-list*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{route('visa-Type-list')}}">
                                <i class="icon-arrow-right"></i> Visa Type List
                            </a>
                        </li>

                        <li class="{{ request()->is('web/speciallist*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{route('webspeciallist')}}">
                                <i class="icon-arrow-right"></i> Special Visa
                            </a>
                        </li>
                    </ul>
                </li> 
                
                {{-- visa types pages--}}
                 <li class="nav-level"> <span></span></li>
                <li class="treeview">
                    <a class="waves-effect waves-dark" href="#">
                        <i class="zmdi zmdi-mail-send zmd-fw"></i>
                        <span>other's </span>
                        <i class="icon-arrow-down"></i>
                    </a>
                    <ul class="treeview-menu" style="{{ request()->is('web/occupations-list*','web/case-study-list*','web/knowledge-list*','web/experts*','expert-questions*','web/team-list*','web/page-seo-list*','web/appointments*','web/sliders*','web/general-settings*','web/galleries*','web/contact-messages*','web/partners*') ? 'display:block' : '' }}">
                        <li class="{{ request()->is('web/occupations-list*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{route('web-occupations-list')}}">
                                <i class="icon-arrow-right"></i> Occupations
                            </a>
                        </li>
                        <li class="{{ request()->is('web/case-study-list*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{route('web-case-study-list')}}">
                                <i class="icon-arrow-right"></i> Case Studies
                            </a>
                        </li>
                        <li class="{{ request()->is('web/knowledge-list*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{route('web-knowledge-list')}}">
                                <i class="icon-arrow-right"></i> Knowledge
                            </a>
                        </li>
                        <li class="{{ request()->is('web/experts*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{route('expert_list')}}">
                                <i class="icon-arrow-right"></i> Experts/Lawyers
                            </a>
                        </li>
                        <li class="{{ request()->is('web/expert-questions*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{route('expert-questions')}}">
                                <i class="icon-arrow-right"></i> Expert's Questions
                            </a>
                        </li>
                        <li class="{{ request()->is('web/team-list*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{route('web-team-list')}}">
                                <i class="icon-arrow-right"></i> Manage Team
                            </a>
                        </li>
                        <li class="{{ request()->is('web/page-seo-list*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{route('web-page-seo-list')}}">
                                <i class="icon-arrow-right"></i>Manage Page SEO
                            </a>
                        </li>
                        {{-- <li class="{{ request()->is('web/appointments*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{route('web-appointment-list')}}">
                                <i class="zmdi zmdi-mail-send zmd-fw"></i> Appointment
                            </a>
                        </li> --}}
                        <li class="{{ request()->is('web/sliders*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{route('web-slider-list')}}">
                                <i class="zmdi zmdi-mail-send zmd-fw"></i> Header Slider
                            </a>
                        </li>
                        <li class="{{ request()->is('web/partners*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{route('web-partner-list')}}">
                                <i class="zmdi zmdi-mail-send zmd-fw"></i> Become a Partner
                            </a>
                        </li>
                        <li class="{{ request()->is('web/general-settings*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{route('web-general-settings-list')}}">
                                <i class="icon-arrow-right"></i>Manage General Settings
                            </a>
                        </li>
                        <li class="{{ request()->is('web/galleries*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{route('web-galleries')}}">
                                <i class="icon-arrow-right"></i>Manage Gallery
                            </a>
                        </li> 
                        <li class="{{ Request::is('/web/pre-registration*') ? ' class="active"' : null }}">
                            <a class="waves-effect waves-dark" href="{{url('web/pre-registration')}}">
                                <i class="icon-arrow-right"></i>Pre Registration
                            </a>
                        </li> 
                         <li class="{{ request()->is('web/contact-messages*') ? 'active' : '' }}">
                            <a class="waves-effect waves-dark" href="{{url('web/contact-messages')}}">
                                <i class="icon-arrow-right"></i>Contact Message
                            </a>
                        </li>              
                    </ul>
                </li>


                {{--eduaid web navbar list end--}}
                    </ul>
                </li>
                @endpermission
        </ul>
    </section>
</aside>

<script type="text/javascript">
    @if(Auth::id() !=1)
        $('#noti_hide').on('click',function(){
            $('.noti_bln').hide();
            var url = "{{ url('crm/notification_seen') }}"
            $.ajax({
                url:url,
                type:"GET",
                success: function(data) {
                },
                error: function(e) {
                }
            });
        });
    @endif
    
    $('.friendlist-box').on('click',function(e){
        e.preventDefault();
    });
    var msg;
    $(document).ready(function(){
        /*setTimeout(function(){
            @foreach($task_notifi as $task)
                msg="{{ $task->name  }} Deadline is Today @if($task->call_date==null){{ date('g:ia',strtotime($task->due_date)) }}@else {{ date('g:ia',strtotime($task->call_date)) }} @endif ";
                dispaly_noti(msg);
            @endforeach
        }, 1000);*/
        // setInterval(function(){
        //     @foreach($task_notifi as $task)
        //         msg="{{ $task->name  }} Deadline is Today @if($task->call_date==null){{ date('g:ia',strtotime($task->due_date)) }}@else {{ date('g:ia',strtotime($task->call_date)) }} @endif ";
        //         dispaly_noti(msg);
        //     @endforeach
        // }, 30000);
    });
    function dispaly_noti(mssg){
        msg = mssg;
        title="Warning ! ";
        $('.notifi_btn').click();
    }
</script>

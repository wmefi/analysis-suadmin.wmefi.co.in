<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <div class="row">
            <div class="col-10 left">
                <img style="height: 100%;width: 100%;object-fit: cover" src="{{ asset('frontend/assets/img/login-logo.png') }}" />
            </div>
            <div class="col-2 right">
                <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
                    <i class="ti menu-toggle-icon d-none d-xl-block align-middle"></i>
                    <i class="ti ti-x d-block d-xl-none ti-md align-middle"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">

        <li class="menu-header small">
            <span class="menu-header-text" data-i18n="Navigation">Navigation</span>
        </li>

        <li class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <a href="{{ url(auth('admin')->user()->user_prefix . '/dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-home"></i>
                <div>Dashboard</div>
            </a>
        </li>




        @if (auth('admin')->user()->user_prefix == 'admin')

            @if (Request::routeIs('admin.adminList'))
                <li class="menu-item {{ request()->routeIs('admin.adminList') ? 'active' : '' }}">
                @else
                <li class="menu-item">
            @endif

            @if (Request::routeIs('admin.addAdmin'))
                <li class="menu-item {{ request()->routeIs('admin.addAdmin') ? 'active' : '' }}">
            @endif

            <a href="{{ url('/admin/adminList') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-user"></i>
                <div>Manage Admin Users</div>
            </a>
            </li>


            @if (Request::routeIs('surveyDetailsList'))
                <li class="menu-item {{ request()->routeIs('surveyDetailsList') ? 'active' : '' }}">
                @else
                <li class="menu-item">
            @endif

            @if (Request::routeIs('addSurveyDetails'))
                <li class="menu-item {{ request()->routeIs('addSurveyDetails') ? 'active' : '' }}">
            @endif

            <a href="{{ url('/admin/surveyDetailsList') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-files"></i>
                <div>Manage Survey Details</div>
            </a>

            </li>


            @if (Request::routeIs('doctorList'))
                <li class="menu-item {{ request()->routeIs('doctorList') ? 'active' : '' }}">
                @else
                <li class="menu-item">
            @endif

            @if (Request::routeIs('addDoctor'))
                <li class="menu-item {{ request()->routeIs('addDoctor') ? 'active' : '' }}">
            @endif

            <a href="{{ url('/admin/doctorList') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-user"></i>
                <div>Manage Doctors</div>
            </a>

            </li>


            <li class="menu-item {{ request()->routeIs('survey-doctors-list') ? 'active' : '' }}">
                <a href="{{ url('/admin/survey-doctors-list') }}" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-download"></i>
                    <div>Export Doctor Survey</div>
                </a>
            </li>


            @if (Request::routeIs('paymentUtr'))
                <li class="menu-item {{ request()->routeIs('paymentUtr') ? 'active' : '' }}">
                @else
                <li class="menu-item">
            @endif

            @if (Request::routeIs('addUTR'))
                <li class="menu-item {{ request()->routeIs('addUTR') ? 'active' : '' }}">
            @endif

            <a href="{{ url('/admin/paymentUtr') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-credit-card-pay"></i>
                <div>Manage Payment UTR</div>
            </a>



            <li class="menu-item {{ request()->routeIs('import*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons ti ti-upload"></i>
                    <div>Import</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ request()->routeIs('import.importAndMap') ? 'active' : '' }}">
                        <a href="{{ url('/admin/importAndMap') }}" class="menu-link">
                            <i class="menu-icon tf-icons ti ti-upload"></i>
                            <div>Import Users</div>
                        </a>
                    </li>
                    <!--<li class="menu-item {{ request()->routeIs('import.bulkImport') ? 'active' : '' }}">-->
                    <!--    <a href="{{ url('/admin/bulkImport') }}" class="menu-link">-->
                    <!--        <div>Bulk Import</div>-->
                    <!--    </a>-->
                    <!--</li>-->
                </ul>
            </li>

            <li class="menu-item {{ request()->routeIs('survey-completed') ? 'active' : '' }}">
                <a href="{{ url('/admin/survey-completed') }}" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-download"></i>
                    <div>Export Surveys Completed By Date</div>
                </a>
            </li>

            <li class="menu-item {{ request()->routeIs('loglist.activity_list') ? 'active' : '' }}">
                <a href="{{ url('/admin/activity_list') }}" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-world"></i>
                    <div>Dr Survey IPs</div>
                </a>
            </li>

            <li class="menu-item {{ request()->routeIs('loginhistorylist') ? 'active' : '' }}">
                <a href="{{ url('/admin/loginHistory') }}" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-world"></i>
                    <div>Log In/Out History</div>
                </a>
            </li>


        @endif

    </ul>
</aside>

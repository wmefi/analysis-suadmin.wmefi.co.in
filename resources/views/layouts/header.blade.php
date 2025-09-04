<header class="header_in">
    <div class="container">
        <div class="row">
            <div class="col-3">
                <a href="{{ route('landingPage')}}">
                    <img src="{{ asset('frontend/assets/logo.png') }}" alt="" height="45" class="d-none d-md-block">
                    <img src="{{ asset('frontend/assets/logo.png') }}" alt="" height="45" class="d-block d-md-none">
                </a>
            </div>
            <div class="col-9">
                <!-- /menu button -->
                <nav class="navbar navbar-expand-lg navbar-light" id="navbar" style="padding: 0px; float: right;">
                    <div class="navbar-right ">
                      <ul class="nav navbar-nav">
                        <!-- User Account -->
                        <li class="dropdown user-menu show">
                            <span class="dropdown-toggle nav-link" data-toggle="dropdown" aria-expanded="true" style="color: #fff;cursor: pointer;">
                                {{ auth()->user()->title }} {{ auth()->user()->name}}
                            </span>
                          <ul class="dropdown-menu dropdown-menu-right" style="min-width:12rem!important">
                            <li class="dropdown-footer">
                              <a class="dropdown-link-item" href="{{ url('/updateProfile/'. auth()->user()->token ) }}">
                                  Profile
                              </a>
                            </li>
                            <li class="dropdown-footer">
                              <a class="dropdown-link-item" href="{{ route('landingPage')}}">
                                  My Surveys
                              </a>
                            </li>
                            <li class="dropdown-footer">
                              <a class="dropdown-link-item" href="{{ route('logout') }}" onclick="event.preventDefault();
                                  document.getElementById('logout-form').submit();"
                              >
                                  {{ __('Logout') }}
                              </a>
                              <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                  @csrf
                              </form>
                            </li>
                          </ul>
                        </li>
                      </ul>
                    </div>
                </nav>
                <!-- /menu -->
            </div>
        </div>
    </div>
    <!-- /container -->
</header>
<!-- /Header -->

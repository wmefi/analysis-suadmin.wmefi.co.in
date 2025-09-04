<nav class="layout-navbar shadow-none py-0">
    <div class="container">
        <div class="navbar navbar-expand-lg landing-navbar px-3 px-md-8">
            <!-- Menu logo wrapper: Start -->
            <div class="navbar-brand app-brand demo d-flex py-0 py-lg-2 me-4 me-xl-8">
                <!-- Mobile menu toggle: Start-->
                <button class="navbar-toggler border-0 px-0 me-4" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <i class="ti ti-menu-2 ti-lg align-middle text-heading fw-medium"></i>
                </button>
                <!-- Mobile menu toggle: End-->
                    <span class="app-brand-logo demo" style="height: 40px;width: 40px;">
                        <img src="{{ asset('frontend/assets/img/logo.png') }}" alt="paper airplane icon" class="w-75" />
                    </span>
                    <span class="app-brand-text demo menu-text fw-bold ms-2 ps-1">WMEFI</span>
            </div>
            <!-- Menu logo wrapper: End -->
            <!-- Menu wrapper: Start -->
            <div class="collapse navbar-collapse landing-nav-menu" id="navbarSupportedContent">
                <button class="navbar-toggler border-0 text-heading position-absolute end-0 top-0 scaleX-n1-rtl"
                    type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="ti ti-x ti-lg"></i>
                </button>
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link fw-medium" href="{{ url('/landingPage/incomplete') }}">My Surveys</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link fw-medium"
                            href="{{ url('updateProfile/' . auth()->user()->token) }}">Profile</a>
                    </li>

                    <li class="nav-item mt-2">

                        <span class="text-muted" style="color:#4978bc">{{ strtoupper(auth()->user()->name) }}&nbsp;&nbsp;|&nbsp;&nbsp;</span>

                    </li>
                    <li class="nav-item mt-2">

                        <span class="text-muted" style="color:#4978bc">{{ auth()->user()->email }}&nbsp;&nbsp;|&nbsp;&nbsp;</span>

                    </li>
                    <li class="nav-item mt-2">

                        <span class="text-muted" style="color:#4978bc">{{ auth()->user()->mobile }}&nbsp;&nbsp;|&nbsp;&nbsp;</span>

                    </li>
                    <li class="nav-item mt-2">
                        <span class="text-muted"
                            style="color:#4978bc">{{ App\Models\City::where('city_id', auth()->user()->city)->value('city_name') }}</span>
                    </li>

                </ul>
            </div>
            <div class="landing-menu-overlay d-lg-none"></div>
            <!-- Menu wrapper: End -->
            <!-- Toolbar: Start -->
            <ul class="navbar-nav flex-row align-items-center ms-auto">
                <!-- navbar button: Start -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <li>
                        <x-responsive-nav-link :href="route('logout')" class="btn btn-primary"
                            onclick="event.preventDefault();
                    this.closest('form').submit();">
                            <span class="tf-icons ti ti-login scaleX-n1-rtl me-md-1"></span><span
                                class="d-none d-md-block"> {{ __('Log Out') }}</span>
                        </x-responsive-nav-link>
                    </li>
                </form>

                <!-- navbar button: End -->
            </ul>
            <!-- Toolbar: End -->
        </div>
    </div>
</nav>

<html lang="en" class="light-style layout-wide customizer-hide" dir="ltr" data-theme="theme-default"
    data-assets-path="/backend/assets/" data-template="vertical-menu-template') }}" data-style="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">

    <title>Login | WMEFI</title>
    <meta name="description" content="">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('backend/assets/img/favicon/favicon.ico') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&amp;ampdisplay=swap"
        rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/fonts/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/fonts/tabler-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/fonts/flag-icons.css') }}">

    <!-- Core CSS -->

    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/css/rtl/core.css') }}" class="template-customizer-core-css" />

    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/css/rtl/theme-default.css') }}" class="template-customizer-theme-css" />

    <link rel="stylesheet" href="{{ asset('backend/assets/css/demo.css') }}">

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/node-waves/node-waves.css') }}">

    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/typeahead-js/typeahead.css') }}">
    <!-- Vendor -->
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/@form-validation/form-validation.css') }}">

    <!-- Page CSS -->
    <!-- Page -->
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/css/pages/page-auth.css') }}">

    <!-- Helpers -->
    <script src="{{ asset('backend/assets/vendor/js/helpers.js') }}"></script>
    <style type="text/css">
        .layout-menu-fixed .layout-navbar-full .layout-menu,
        .layout-menu-fixed-offcanvas .layout-navbar-full .layout-menu {
            top: 0px !important;
        }

        .layout-page {
            padding-top: 0px !important;
        }

        .content-wrapper {
            padding-bottom: 0px !important;
        }
    </style>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->

    <!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
    <script src="{{ asset('backend/assets/vendor/js/template-customizer.js') }}"></script>
    <style>
        /*
* Template Customizer Style
**/
        #template-customizer {
            font-family: "Public Sans", BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol" !important;
            font-size: inherit !important;
            position: fixed;
            top: 0;
            right: 0;
            height: 100%;
            z-index: 99999999;
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-orient: vertical;
            -webkit-box-direction: normal;
            -ms-flex-direction: column;
            flex-direction: column;
            width: 400px;
            -webkit-box-shadow: 0px 5px 30px 0px rgba(47, 43, 61, 0.18);
            box-shadow: 0px 5px 30px 0px rgba(47, 43, 61, 0.18);
            -webkit-transition: all 0.2s ease-in;
            -o-transition: all 0.2s ease-in;
            transition: all 0.2s ease-in;
            -webkit-transform: translateX(420px);
            -ms-transform: translateX(420px);
            transform: translateX(420px);
        }

        .dark-style #template-customizer {
            -webkit-box-shadow: 0px 5px 30px 0px rgba(19, 17, 32, 0.24);
            box-shadow: 0px 5px 30px 0px rgba(19, 17, 32, 0.24);
        }

        #template-customizer h5 {
            position: relative;
            font-size: 11px;
        }

        #template-customizer>h5 {
            flex: 0 0 auto;
        }

        #template-customizer .disabled {
            color: #d1d2d3 !important;
        }

        #template-customizer .form-label {
            font-size: 0.9375rem;
        }

        #template-customizer .form-check-label {
            font-size: 0.8125rem;
        }

        #template-customizer.template-customizer-open {
            -webkit-transition-delay: 0.1s;
            -o-transition-delay: 0.1s;
            transition-delay: 0.1s;
            -webkit-transform: none !important;
            -ms-transform: none !important;
            transform: none !important;
        }

        #template-customizer.template-customizer-open .custom-option.checked {
            color: var(--bs-primary);
            border-width: 2px;
            margin: 0;
        }

        #template-customizer .template-customizer-header a:hover {
            color: inherit !important;
        }

        #template-customizer .template-customizer-open-btn {
            position: absolute;
            top: 180px;
            left: 0;
            z-index: -1;
            display: block;
            width: 38px;
            height: 38px;
            border-top-left-radius: 0.375rem;
            border-bottom-left-radius: 0.375rem;
            background: var(--bs-primary);
            box-shadow: 0px 2px 6px 0px rgba(115, 103, 240, 0.3);
            color: #fff !important;
            text-align: center;
            font-size: 18px !important;
            line-height: 38px;
            opacity: 1;
            -webkit-transition: all 0.1s linear 0.2s;
            -o-transition: all 0.1s linear 0.2s;
            transition: all 0.1s linear 0.2s;
            -webkit-transform: translateX(-58px);
            -ms-transform: translateX(-58px);
            transform: translateX(-58px);
        }

        @media (max-width: 991.98px) {
            #template-customizer .template-customizer-open-btn {
                top: 145px;
            }
        }

        .dark-style #template-customizer .template-customizer-open-btn {
            background: var(--bs-primary);
        }

        #template-customizer .template-customizer-open-btn::before {
            content: "";
            width: 22px;
            height: 22px;
            display: block;
            background-size: 100% 100%;
            position: absolute;
            background-image: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADAAAAAwCAYAAABXAvmHAAAAAXNSR0IArs4c6QAABClJREFUaEPtmY1RFEEQhbsjUCIQIhAiUCNQIxAiECIQIxAiECIAIpAMhAiECIQI2vquZqnZvp6fhb3SK5mqq6Ju92b69bzXf6is+dI1t1+eAfztG5z1BsxsU0S+ici2iPB3vm5E5EpEDlSVv2dZswFIxv8UkZcNy+5EZGcuEHMCOBeR951uvVDVD53vVl+bE8DvDu8Pxtyo6ta/BsByg1R15Bwzqz5/LJgn34CZwfnPInI4BUB6/1hV0cSjVxcAM4PbcBZjL0XklIPN7Is3fLCkdQPpPYw/VNXj5IhPIvJWRIhSl6p60ULWBGBm30Vk123EwRxCuIzWkkjNrCZywith10ewE1Xdq4GoAjCz/RTXW44Ynt+LyBEfT43kYfbj86J3w5Q32DNcRQDpwF+dkQXDMey8xem0L3TEqB4g3PZWad8agBMRgZPeu96D1/C2Zbh3X0p80Op1xxloztN48bMQQNoc7+eLEuAoPSPiIDY4Ooo+E6ixeNXM+D3GERz2U3CIqMstLJUgJQDe+7eq6mub0NYEkLAKwEHkiBQDCZtddZCZ8d6r7JDwFkoARklHRPZUFVDVZWbwGuNrC4EfdOzFrRABh3Wnqhv+d70AEBLGFROPmeHlnM81G69UdSd6IUuM0GgUVn1uqWmg5EmMfBeEyB7Pe3txBkY+rGT8j0J+WXq/BgDkUCaqLgEAnwcRog0veMIqFAAwCy2wnw+bI2GaGboBgF9k5N0o0rUSGUb4eO0BeO9j/GYhkSHMHMTIqwGARX6p6a+nlPBl8kZuXMD9j6pKfF9aZuaFOdJCEL5D4eYb9wCYVCanrBmGyii/tIq+SLj/HQBCaM5bLzwfPqdQ6FpVHyra4IbuVbXaY7dETC2ESPNNWiIOi69CcdgSMXsh4tNSUiklMgwmC0aNd08Y5WAES6HHehM4gu97wyhBgWpgqXsrASglprDy7CwhehMZOSbK6JMSma+Fio1KltCmlBIj7gfZOGx8ppQSXrhzFnOhJ/31BDkjFHRvOd09x0mRBA9SFgxUgHpQg0q0t5ymPMlL+EnldFTfDA0NAmf+OTQ0X0sRouf7NNkYGhrOYNrxtIaGg83MNzVDSe3LXLhP7O/yrCsCz1zlWTpjWkuZAOBpX3yVnLqI1yLCOKU6qMrmP7SSrUEw54XF4WBIK5FxCMOr3lVsfGqNSmPzBXUnJTIX1jyVBq9wO6UObOpgC5GjO98vFKnTdQMZXxEsWZlDiCZMIxAbNxQOqlpVZtobejBaZNoBnRDzMFpkxvTQOD36BlrcySZuI6p1ACB6LU3wWuf5581+oHfD1vi89bz3nFUC8Nm7ZlP3nKkFbM4bWPt/MSFwklprYItwt6cmvpWJ2IVcQBCz6bLysSCv3SaANCiTsnaNRrNRqMXVVT1/BrAqz/buu/Y38Ad3KC5PARej0QAAAABJRU5ErkJggg==);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .customizer-hide #template-customizer .template-customizer-open-btn {
            display: none;
        }

        [dir=rtl] #template-customizer .template-customizer-open-btn {
            border-radius: 0;
            border-top-right-radius: 0.375rem;
            border-bottom-right-radius: 0.375rem;
        }

        [dir=rtl] #template-customizer .template-customizer-open-btn::before {
            margin-left: -2px;
        }

        #template-customizer.template-customizer-open .template-customizer-open-btn {
            opacity: 0;
            -webkit-transition-delay: 0s;
            -o-transition-delay: 0s;
            transition-delay: 0s;
            -webkit-transform: none !important;
            -ms-transform: none !important;
            transform: none !important;
        }

        #template-customizer .template-customizer-inner {
            position: relative;
            overflow: auto;
            -webkit-box-flex: 0;
            -ms-flex: 0 1 auto;
            flex: 0 1 auto;
            opacity: 1;
            -webkit-transition: opacity 0.2s;
            -o-transition: opacity 0.2s;
            transition: opacity 0.2s;
        }

        #template-customizer .template-customizer-inner>div:first-child>hr:first-of-type {
            display: none !important;
        }

        #template-customizer .template-customizer-inner>div:first-child>h5:first-of-type {
            padding-top: 0 !important;
        }

        #template-customizer .template-customizer-themes-inner {
            position: relative;
            opacity: 1;
            -webkit-transition: opacity 0.2s;
            -o-transition: opacity 0.2s;
            transition: opacity 0.2s;
        }

        #template-customizer .template-customizer-theme-item {
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-align: center;
            align-items: center;
            -ms-flex-align: center;
            -webkit-box-flex: 1;
            -ms-flex: 1 1 100%;
            flex: 1 1 100%;
            -webkit-box-pack: justify;
            -ms-flex-pack: justify;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 0 24px;
            width: 100%;
            cursor: pointer;
        }

        #template-customizer .template-customizer-theme-item input {
            position: absolute;
            z-index: -1;
            opacity: 0;
        }

        #template-customizer .template-customizer-theme-item input~span {
            opacity: 0.25;
            -webkit-transition: all 0.2s;
            -o-transition: all 0.2s;
            transition: all 0.2s;
        }

        #template-customizer .template-customizer-theme-item .template-customizer-theme-checkmark {
            display: inline-block;
            width: 6px;
            height: 12px;
            border-right: 1px solid;
            border-bottom: 1px solid;
            opacity: 0;
            -webkit-transition: all 0.2s;
            -o-transition: all 0.2s;
            transition: all 0.2s;
            -webkit-transform: rotate(45deg);
            -ms-transform: rotate(45deg);
            transform: rotate(45deg);
        }

        [dir=rtl] #template-customizer .template-customizer-theme-item .template-customizer-theme-checkmark {
            border-right: none;
            border-left: 1px solid;
            -webkit-transform: rotate(-45deg);
            -ms-transform: rotate(-45deg);
            transform: rotate(-45deg);
        }

        #template-customizer .template-customizer-theme-item input:checked:not([disabled])~span,
        #template-customizer .template-customizer-theme-item:hover input:not([disabled])~span {
            opacity: 1;
        }

        #template-customizer .template-customizer-theme-item input:checked:not([disabled])~span .template-customizer-theme-checkmark {
            opacity: 1;
        }

        #template-customizer .template-customizer-theme-colors span {
            display: block;
            margin: 0 1px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            -webkit-box-shadow: 0 0 0 1px rgba(0, 0, 0, 0.1) inset;
            box-shadow: 0 0 0 1px rgba(0, 0, 0, 0.1) inset;
        }

        #template-customizer.template-customizer-loading .template-customizer-inner,
        #template-customizer.template-customizer-loading-theme .template-customizer-themes-inner {
            opacity: 0.2;
        }

        #template-customizer.template-customizer-loading .template-customizer-inner::after,
        #template-customizer.template-customizer-loading-theme .template-customizer-themes-inner::after {
            content: "";
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            z-index: 999;
            display: block;
        }

        @media (max-width: 1200px) {
            #template-customizer {
                display: none;
                visibility: hidden !important;
            }
        }

        @media (max-width: 575.98px) {
            #template-customizer {
                width: 300px;
                -webkit-transform: translateX(320px);
                -ms-transform: translateX(320px);
                transform: translateX(320px);
            }
        }

        .layout-menu-100vh #template-customizer {
            height: 100vh;
        }

        [dir=rtl] #template-customizer {
            right: auto;
            left: 0;
            -webkit-transform: translateX(-420px);
            -ms-transform: translateX(-420px);
            transform: translateX(-420px);
        }

        [dir=rtl] #template-customizer .template-customizer-open-btn {
            right: 0;
            left: auto;
            -webkit-transform: translateX(58px);
            -ms-transform: translateX(58px);
            transform: translateX(58px);
        }

        [dir=rtl] #template-customizer .template-customizer-close-btn {
            right: auto;
            left: 0;
        }

        #template-customizer .template-customizer-layouts-options[disabled] {
            opacity: 0.5;
            pointer-events: none;
        }

        [dir=rtl] .template-customizer-t-style_switch_light {
            padding-right: 0 !important;
        }
    </style>

    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="{{ asset('backend/assets/js/config.js') }}"></script>
    <link rel="stylesheet" type="text/css" href="{{ asset('backend/assets/vendor/css/rtl/core.css') }}"
        class="template-customizer-core-css">
    <link rel="stylesheet" type="text/css" href="{{ asset('backend/assets/vendor/css/rtl/theme-default.css') }}"
        class="template-customizer-theme-css">
</head>

<body>
    <!-- Content -->

    <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner py-6">
                <!-- Login -->
                <div class="card">
                    <div class="card-body">                        
                        <div class="app-brand justify-content-center mb-6">
                            <img src="{{ asset('frontend/assets/img/login-logo.png') }}" alt="paper airplane icon"
                            class="w-100" />
                        </div>
                        <!-- /Logo -->
                        <h4 class="mb-1">Welcome to Surveys-Admin 👋</h4>
                        <p class="mb-6">Please sign-in to your account</p>

                        <form class="mb-4" action="{{ route('adminlogin') }}" id="loginForm" name="loginForm"
                            method="POST">
                        @csrf
                            <div class="mb-6">
                                <label for="email" class="form-label">Email <font color="red">*</font></label>
                                <input type="email" value="{{ old('email') }}" class="form-control" id="email"
                                    name="email" placeholder="Enter your email" autofocus="" >
                                @if($errors->has('email'))
                                    <span class="errormsg" style="color:red">
                                        {{ $errors->first('email') }}
                                    </span>
                                @endif
                            </div>
                            <div class="mb-6 form-password-toggle">
                                <label class="form-label" for="password">Password <font color="red">*</font></label>
                                <div class="input-group input-group-merge">
                                    <input type="password" id="password" class="form-control" name="password"
                                        placeholder="············" aria-describedby="password" >
                                    
                                    <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>

                                    
                                </div>

                                @if($errors->has('password'))
                                        <span class="errormsg" style="color:red">
                                            {{ $errors->first('password') }}
                                        </span>
                                    @endif
                            </div>
                            <div class="mb-6">
                                <button class="btn btn-primary d-grid w-100 waves-effect waves-light"
                                    type="submit">Login</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- /Register -->
            </div>
        </div>
    </div>

    <!-- / Content -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->

    <script src="{{ asset('backend/assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/libs/node-waves/node-waves.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/libs/hammer/hammer.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/libs/i18n/i18n.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/libs/typeahead-js/typeahead.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/js/menu.js') }}"></script>

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="{{ asset('backend/assets/vendor/libs/@form-validation/popular.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/libs/@form-validation/bootstrap5.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/libs/@form-validation/auto-focus.js') }}"></script>

    <!-- Main JS -->
    <script src="{{ asset('backend/assets/js/main.js') }}"></script>

    <!-- Page JS -->
    <script src="{{ asset('backend/assets/js/pages-auth.js') }}"></script>


   
</body>

</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name') }}</title>

    <!-- Favicons-->
    <link rel="shortcut icon" href="{{ asset('frontend/assets/favicon.ico') }}" type="image/x-icon">

    <!-- GOOGLE WEB FONT -->
    <link href="{{ asset('frontend/assets/css2.css') }}" rel="stylesheet">

    <!-- BASE CSS -->
    <link href="{{ asset('frontend/assets/bootstrap.min.css') }}" rel="stylesheet">
    {{-- <link href="{{ asset('frontend/assets/menu.css') }}" rel="stylesheet"> --}}
    <link href="{{ asset('frontend/assets/style.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/assets/vendors.css') }}" rel="stylesheet">

    <!-- YOUR CUSTOM CSS -->
    <link href="{{ asset('frontend/assets/custom.css') }}" rel="stylesheet">

    <!-- MODERNIZR MENU -->
    <script src="{{ asset('frontend/assets/modernizr.js') }}"></script>

    @yield('custom_css')
</head>

<body>

    @include('layouts.header')

    <main id="general_page" style="min-height:80vh;">
        @yield('content')
    </main>

    @include('layouts.footer')

    <!-- COMMON SCRIPTS -->
    <script src="{{ asset('frontend/assets/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/common_scripts.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/velocity.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/common_functions.js') }}"></script>

    @yield('custom_js')
</body>

</html>
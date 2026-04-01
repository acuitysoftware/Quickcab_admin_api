<!doctype html>
<html lang="">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="{{ url('public/frontend/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ url('public/frontend/css/animate.css') }}">
    <link rel="stylesheet" href="{{ url('public/frontend/css/meanmenu.css') }}">
    <link rel="stylesheet" href="{{ url('public/frontend/css/line-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ url('public/frontend/css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ url('public/frontend/css/nice-select.css') }}">
    <link rel="stylesheet" href="{{ url('public/frontend/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ url('public/frontend/css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ url('public/frontend/css/odometer.css') }}">
    <link rel="stylesheet" href="{{ url('public/frontend/css/magnific-popup.min.css') }}">
    <link rel="stylesheet" href="{{ url('public/frontend/css/style.css') }}">
    <link rel="stylesheet" href="{{ url('public/frontend/css/responsive.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"
        integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @yield('head_tag')
    <link rel="icon" type="image/png" href="{{ url('public/frontend/images/favicon.png') }}">
    <style type="text/css">
        .error {
            color: red !important;
        }

        .is-invalid {
            color: red;
            font-size: 14px;
            position: absolute;
            /* top: 0; */
            bottom: -23px;
            right: 0;
            font-weight: 200;
        }

        .toast-error {
            background-color: #bd362f;
        }

        .toast-success {
            background-color: #51a351;
        }
    </style>

    <title>{{ config('app.name', 'Laravel') }} | @if (isset($seo->title))
            {{ @$seo->title }}
        @else
            {{ @$title }}
        @endif
    </title>
    <meta name="description"
        content="@if (isset($seo->description)) {{ @$seo->description }} @else {{ @$description }} @endif" />
    <meta name="keywords"
        content="@if (isset($seo->keywords)) {{ @$seo->keywords }} @else {{ @$keywords }} @endif" />
    @yield('css')
</head>

<body>
    @livewireStyles

    @include('frontend.layouts.header')

    @yield('content')

    @include('frontend.layouts.footer')
    @livewireScripts



    <div class="go-top">
        <i class="las la-long-arrow-alt-up"></i>
    </div>
    <script src="{{ url('public/frontend/js/jquery.min.js') }}"></script>
    <script src="{{ url('public/frontend/js/popper.min.js') }}"></script>
    <script src="{{ url('public/frontend/js/bootstrap.min.js') }}"></script>
    <script src="{{ url('public/frontend/js/jquery.meanmenu.js') }}"></script>
    <script src="{{ url('public/frontend/js/owl.carousel.min.js') }}"></script>
    <script src="{{ url('public/frontend/js/odometer.min.js') }}"></script>
    <script src="{{ url('public/frontend/js/jquery.appear.js') }}"></script>
    <script src="{{ url('public/frontend/js/datepicker.min.js') }}"></script>
    <script src="{{ url('public/frontend/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ url('public/frontend/js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ url('public/frontend/js/jquery.ajaxchimp.min.js') }}"></script>
    <script src="{{ url('public/frontend/js/form-validator.min.js') }}"></script>
    <script src="{{ url('public/frontend/js/contact-form-script.js') }}"></script>
    <script src="{{ url('public/frontend/js/wow.min.js') }}"></script>
    <script src="{{ url('public/frontend/js/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
    {{-- set  --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
        integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    @stack('scripts')
    @yield('script')
    <script>
        @if (Session::has('success'))
            toastr.success("{{ Session::get('success') }}");
        @endif
        @if (Session::has('info'))
            toastr.info("{{ Session::get('info') }}");
        @endif
        @if (Session::has('warning'))
            toastr.warning("{{ Session::get('warning') }}");
        @endif
        @if (Session::has('error'))
            toastr.error("{{ Session::get('error') }}");
        @endif
        function number_check(evt) {
            var charCode = (evt.which) ? evt.which : event.keyCode
            if (charCode > 31 && (charCode < 48 || charCode > 57))
                return false;
            return true;
        }
    </script>
    @include('frontend.layouts.script')
</body>

</html>

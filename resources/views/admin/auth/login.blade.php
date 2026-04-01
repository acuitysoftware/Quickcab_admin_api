<!DOCTYPE html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-image="img-1" data-sidebar-size="lg" data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light" data-theme-color="0">

<head>
    <meta charset="utf-8" />
    <title>{{ config('app.name', 'Battle 24') }} | Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{url('public/assets/images/logo.png')}}">
    <!-- Fonts css load -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link id="fontsLink" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet">

    <!-- Sweet Alert css-->
    <link href="{{url('public/admin_assets/libs/sweetalert2/sweetalert2.min.css')}}" rel="stylesheet" type="text/css">


    <!-- Layout config Js -->
    <script src="{{url('public/admin_assets/js/layout.js')}}"></script>
    <!-- Bootstrap Css -->
    <link href="{{url('public/admin_assets/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css">
    <!-- Icons Css -->
    <link href="{{url('public/admin_assets/css/icons.min.css')}}" rel="stylesheet" type="text/css">
    <!-- App Css-->
    <link href="{{url('public/admin_assets/css/app.min.css')}}" rel="stylesheet" type="text/css">
    <!-- custom Css-->
    <link href="{{url('public/admin_assets/css/custom.min.css')}}" rel="stylesheet" type="text/css">
     {{-- set  --}}
     <meta name="csrf-token" content="{{ csrf_token() }}">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"
         integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA=="
         crossorigin="anonymous" referrerpolicy="no-referrer" />
 
     {{-- summernote cdn links | Without Bootstrap (lite) --}}
     <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
     {{-- some extra style for summernote --}}
</head>

<body>

    <section class="auth-page-wrapper p-2 p-lg-4 position-relative d-flex align-items-center justify-content-center min-vh-100">
        <div class="card mb-0 w-100 p-3 p-lg-2" style="background-image: url('{{url('public/admin_assets/images/auth/auth.jpg')}}');background-size: cover;background-position: center;">
            <div class="effect-one"></div>
            <div class="row g-0 align-items-center">
                <div class="col-xxl-8 order-last order-xl-first">
                    <div class="card auth-card border-0 shadow-none mb-0 bg-transparent">
                        <div class="card-body p-4 p-xl-5 d-flex justify-content-between flex-column h-100">
                            
                            <div class="text-center mt-auto">
                                <p class="mb-0 mt-3 text-white">
                                    &copy;
                                    <script>document.write(new Date().getFullYear())</script> {{ config('app.name', 'Admin') }} {{-- <i class="mdi mdi-heart text-danger"></i> by Themesbrand --}}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end col-->
                <div class="col-lg-8 col-xxl-4 mx-auto order-first order-xl-last">
                    <div class="card shadow-lg border-none m-lg-5">
                        <div class="card-body">
                            <div class="text-center mt-4">
                                <div class="mb-4 pb-2">
                                    <a href="index-2.html" class="auth-logo">
                                        <img src="{{url('storage/app/public/'.$siteSetting->logo) }}" alt="" height="30" class="auth-logo-dark mx-auto">
                                        <img src="{{url('storage/app/public/'.$siteSetting->logo) }}" alt="" height="30" class="auth-logo-light mx-auto">
                                    </a>
                                </div>
                                <h5 class="fs-3xl">Welcome Back</h5>
                                <p class="text-muted">Sign in to continue to {{ config('app.name', 'Admin') }}.</p>
                            </div>
                            <div class="p-2 mt-4">
                                <form action="{{route('admin.login.submit')}}" method="post">
                                    @csrf
        
                                    <div class="mb-3">
                                        <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                                        <div class="position-relative ">
                                            <input type="text" class="form-control  password-input" id="username" placeholder="Enter username"  name="email" required>
                                            @error('email') <div class="error">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
        
                                    <div class="mb-3">
                                        <div class="float-end">
                                            <a href="{{route('admin.forgot.password')}}" class="text-muted">Forgot password?</a>
                                        </div>
                                        <label class="form-label" for="password-input">Password <span class="text-danger">*</span></label>
                                        <div class="position-relative auth-pass-inputgroup mb-3">
                                            <input type="password" class="form-control pe-5 password-input " placeholder="Enter password" id="password-input" required  name="password">
                                            <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon" type="button" id="password-addon"><i class="ri-eye-fill align-middle"></i></button>
                                            @error('password') <div class="error">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
        
                                   {{--  <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="" id="auth-remember-check">
                                        <label class="form-check-label" for="auth-remember-check">Remember me</label>
                                    </div> --}}
        
                                    <div class="mt-4">
                                        <button class="btn btn-primary w-100" type="submit">Sign In</button>
                                    </div>
        
                                   
                                </form>
        
                               {{--  <div class="text-center mt-5">
                                    <p class="mb-0">Don't have an account ? <a href="auth-signup.html" class="fw-semibold text-secondary text-decoration-underline"> SignUp</a> </p>
                                </div> --}}
                            </div>
                        </div><!-- end card body -->
                    </div><!-- end card -->
                </div>
                <!--end col-->
            </div>
            <!--end row-->
        </div>
    </section>

    <!-- Js-->
    <!-- JAVASCRIPT -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="{{url('public/admin_assets/libs/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{url('public/admin_assets/libs/simplebar/simplebar.min.js')}}"></script>
    <script src="{{url('public/admin_assets/js/plugins.js')}}"></script>

    
    <script src="{{url('public/admin_assets/js/pages/password-addon.init.js')}}"></script>
    <!-- Js-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
        integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        

        @if(Session::has('success'))
            toastr.success("{{ Session::get('success') }}");
        @endif


        @if(Session::has('info'))
            toastr.info("{{ Session::get('info') }}");
        @endif


        @if(Session::has('warning'))
            toastr.warning("{{ Session::get('warning') }}");
        @endif


        @if(Session::has('error'))

            toastr.error("{{ Session::get('error') }}");
        @endif

        function number_check(evt) {
            var charCode = (evt.which) ? evt.which : event.keyCode
            if (charCode > 31 && (charCode < 48 || charCode > 57))
                return false;

            return true;
        }

       
    </script>

    {{-- summernote cdn links | Without Bootstrap (lite) --}}
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>

    {{-- start delete code  --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @yield('script')
</body>

</html>

<!DOCTYPE html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-image="img-1" data-sidebar-size="lg" data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light" data-theme-color="0">

<head>
    <meta charset="utf-8" />
    <title>{{ config('app.name', 'Battle 24') }} | {{$title}}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{url('public/admin_assets/images/favicon.ico')}}">
    <!-- Fonts css load -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link id="fontsLink" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet">

    <!-- Sweet Alert css-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.css" />

    <!-- dropzone css -->
    <link href="{{url('public/admin_assets/libs/dropzone/dropzone.css')}}" rel="stylesheet" type="text/css">
    <!-- jsvectormap css -->
    <link href="{{url('public/admin_assets/libs/jsvectormap/css/jsvectormap.min.css')}}" rel="stylesheet" type="text/css">

    <!--Swiper slider css-->
    <link href="{{url('public/admin_assets/libs/swiper/swiper-bundle.min.css')}}" rel="stylesheet" type="text/css">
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
     
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"
         integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA=="
         crossorigin="anonymous" referrerpolicy="no-referrer" />
 
     {{-- summernote cdn links | Without Bootstrap (lite) --}}
     <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
     {{-- some extra style for summernote --}}
     <link href="https://unpkg.com/filepond/dist/filepond.css" rel="stylesheet">
    <link href="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .error{
            color: rgb(232, 61, 31)
        }
    </style>
     @livewireStyles
</head>

<body>
    <!-- Begin page -->
    <div id="layout-wrapper">
        <x-admin-side-menu />
        <x-admin-header />
        <div class="main-content">
            {{ $slot }}
            <x-admin-footer/>
        </div>
    </div>

    @stack('modals')

    @livewireScripts

    <!-- Js-->
    <!-- JAVASCRIPT -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <script src="{{url('public/admin_assets/libs/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{url('public/admin_assets/libs/simplebar/simplebar.min.js')}}"></script>
    <script src="{{url('public/admin_assets/js/plugins.js')}}"></script>

    <!-- list.js min js -->
    <script src="{{url('public/admin_assets/libs/list.js/list.min.js')}}"></script>
    <script src="{{url('public/admin_assets/libs/list.pagination.js/list.pagination.min.js')}}"></script>
    <!-- sweetalert2 js -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- dropzone js -->
    <script src="{{url('public/admin_assets/libs/dropzone/dropzone-min.js')}}"></script>
    <!-- App js -->
    <script src="{{url('public/admin_assets/js/app.js')}}"></script>
    <!-- Js-->
    <!-- apexcharts -->
    <script src="{{url('public/admin_assets/libs/apexcharts/apexcharts.min.js')}}"></script>

    <script src="{{url('public/admin_assets/libs/echarts/echarts.min.js')}}"></script>

    <!--Swiper slider js-->
    <script src="{{url('public/admin_assets/libs/swiper/swiper-bundle.min.js')}}"></script>

    <!-- Dashboard init -->
    <script src="{{url('public/admin_assets/js/pages/dashboard-ecommerce.init.js')}}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
        integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

        
        <div class="modal fade" id="delete_confirm_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

            <div class="modal-dialog modal-sm" role="document">
    
                <div class="modal-content">
    
                    <div class="modal-header">
    
                        <h5 class="modal-title" id="exampleModalLabel">Are you sure?</h5>
    
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
    
                        </button>
    
                    </div>
    
                    <div class="modal-body">
    
                        You will not be able to recover this record!
    
                    </div>
    
                    <div class="modal-footer">
    
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
    
                        <button type="submit" class="btn btn-primary" onclick="deleteConfirm()" data-dismiss="modal">Confirm</button>
    
                    </div>
    
                </div>
    
            </div>
    
        </div>
    <script>
        @if (Session::has('message'))
            var type = "{{ Session::get('alert-type', 'info') }}"
            var message = "{{ Session::get('message') }}"

            toastr.options = {
                "progressBar": true,
                "closeButton": true,
                "pauseOnHover": true,
                "timeOut": "5000"
            };

            switch (type) {
                case 'success':
                    toastr.success(message);
                    break;

                case 'error':
                    toastr.error(message);
                    break;

                case 'info':
                    toastr.info(message);
                    break;

                case 'warning':
                    toastr.warning(message);
                    break;
            }
        @endif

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

        $('.from-amount').keypress(function(event) {
            if (((event.which != 46 || (event.which == 46 && $(this).val() == '')) ||
                    $(this).val().indexOf('.') != -1) && (event.which < 48 || event.which > 57)) {
                event.preventDefault();
            }
        }).on('paste', function(event) {
            event.preventDefault();
        });

        $(document).ready(function() {
            $('#image').change(function(event) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#uploadPreviewTemplate').show();
                    $('#imagePreview').attr('src', e.target.result).show();
                };
                reader.readAsDataURL(this.files[0]);
            });
        });
    </script>

    {{-- summernote cdn links | Without Bootstrap (lite) --}}
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>

    {{-- start delete code  --}}
    <script src="https://cdn.ckeditor.com/4.16.1/standard/ckeditor.js"></script>

    <script src="https://unpkg.com/filepond-plugin-file-validate-type/dist/filepond-plugin-file-validate-type.js"></script>
    <script src="https://unpkg.com/filepond-plugin-file-validate-size/dist/filepond-plugin-file-validate-size.js"></script>
    <script src="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.js"></script>
    <script src="https://unpkg.com/filepond/dist/filepond.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://unpkg.com/filepond-plugin-image-resize/dist/filepond-plugin-image-resize.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        FilePond.registerPlugin(FilePondPluginFileValidateType);
        FilePond.registerPlugin(FilePondPluginFileValidateSize);
        FilePond.registerPlugin(FilePondPluginImagePreview);
        FilePond.registerPlugin(FilePondPluginImageResize);

      
    </script>
     @include('admin.includes.script')
    @yield('script')
    @stack('scripts')
</body>

</html>

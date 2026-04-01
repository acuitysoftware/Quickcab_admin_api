<div class="header">

    <!-- Logo -->
    <div class="header-left active">
        <a href="{{route('admin.dashboard')}}" class="logo logo-normal">
            <img src="{{ $siteSetting->logo_path }}" alt="" style="height: 60px; width:60px;">
        </a>

        <a href="{{route('admin.dashboard')}}" class="logo-small">
            <img src="{{ $siteSetting->logo_path }}" alt="" style="height: 60px; width:60px;">
        </a>
        <a id="toggle_btn" href="javascript:void(0);">
            <i data-feather="chevrons-left" class="feather-16"></i>
        </a>
    </div>
    <!-- /Logo -->

    <a id="mobile_btn" class="mobile_btn" href="#sidebar">
        <span class="bar-icon">
            <span></span>
            <span></span>
            <span></span>
        </span>
    </a>

    <!-- Header Menu -->
    <ul class="nav user-menu">

        <!-- Search -->
        <li class="nav-item nav-searchinputs"></li>
        <!-- /Search -->



        <li class="nav-item dropdown has-arrow main-drop">
            <a href="javascript:void(0);" class="dropdown-toggle nav-link userset" data-bs-toggle="dropdown">
                <span class="user-info">
                    <span class="user-letter">
                        <img src="{{Auth::user()->image_path}}" alt=""
                            class="img-fluid">
                    </span>
                    <span class="user-detail">
                        <span class="user-name">{{Auth::user()->name}}</span>
                        <span class="user-role">Super Admin</span>
                    </span>
                </span>
            </a>
            {{-- <div class="dropdown-menu menu-drop-user">
                <div class="profilename">
                    <div class="profileset">
                        <span class="user-img"><img
                                src="{{Auth::user()->image_path}}" alt="">
                            <span class="status online"></span></span>
                        <div class="profilesets">
                            <h6>{{Auth::user()->name}}</h6>
                            <h5>Super Admin</h5>
                        </div>
                    </div>
                    <hr class="m-0">
                    <hr class="m-0">
                    <a class="dropdown-item logout pb-0" href="javascript:void(0);" onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();"><img
                            src="{{ url('public/assets/images/icons/log-out.svg') }}" class="me-2"
                            alt="img">Logout</a>
                </div>
            </div> --}}
        </li>
    </ul>
    <!-- /Header Menu -->

    <!-- Mobile Menu -->
    <div class="dropdown mobile-user-menu">
        <a href="javascript:void(0);" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"
            aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
        <div class="dropdown-menu dropdown-menu-right">
           {{--  <a class="dropdown-item" href="profile.html">My Profile</a>
            <a class="dropdown-item" href="general-settings.html">Settings</a> --}}
            <a class="dropdown-item" href="javascript:void(0);" onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">Logout</a>
        </div>
    </div>
    <form id="admin-logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
    <!-- /Mobile Menu -->
</div>
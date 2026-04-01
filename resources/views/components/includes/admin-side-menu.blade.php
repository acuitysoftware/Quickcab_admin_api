<!-- ========== App Menu ========== -->
<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <a href="{{route('admin.dashboard')}}" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{url('storage/app/public/'.$siteSetting->logo) }}" alt="" style="height: 60px; width:60px;">
            </span>
            <span class="logo-lg">
                <img src="{{url('storage/app/public/'.$siteSetting->logo) }}" alt="" style="height: 60px; width:60px;">
            </span>
        </a>
        <a href="{{route('admin.dashboard')}}" class="logo logo-light">
            <span class="logo-sm">
                <img src="{{url('storage/app/public/'.$siteSetting->logo) }}" alt="" style="height: 60px; width:60px;">
            </span>
            <span class="logo-lg">
                <img src="{{url('storage/app/public/'.$siteSetting->logo) }}" alt="" style="height: 60px; width:60px;">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-3xl header-item float-end btn-vertical-sm-hover"
            id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
        <div class="vertical-menu-btn-wrapper header-item vertical-icon">
            <button type="button"
                class="btn btn-sm px-0 fs-xl vertical-menu-btn topnav-hamburger shadow hamburger-icon"
                id="topnav-hamburger-icon">
                <i class='bx bx-chevrons-right'></i>
                <i class='bx bx-chevrons-left'></i>
            </button>
        </div>
    </div>


    <div id="scrollbar">
        <div class="container-fluid">

            <div id="two-column-menu">
            </div>
            <ul class="navbar-nav" id="navbar-nav">
                <li class="nav-item">
                    <a href="{{route('admin.dashboard')}}" class="nav-link menu-link {{ Request::is('admin/dashboard*') ? 'active' : '' }}"> <i class="bx bx-home"></i>
                        <span data-key="t-calendar">Dashboard</span> </a>
                </li>
                <li class="nav-item">
                    <a href="#settings" class="nav-link menu-link  collapsed {{ Request::is('admin/settings*') ? 'active' : '' }}{{ Request::is('admin/change-password*') ? 'active' : '' }}" data-bs-toggle="collapse"
                        role="button" aria-expanded="true" aria-controls="settings">
                        <i class=" bx bx-buildings"></i> <span data-key="t-hospital">Settings Management</span>
                    </a>
                    <div class="collapse menu-dropdown {{ Request::is('admin/settings*') ? 'show' : '' }}{{ Request::is('admin/change-password*') ? 'show' : '' }}" id="settings">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{route('settings.edit')}}" class="nav-link {{ Request::is('admin/settings*') ? 'active' : '' }}" data-key="t-dashboard">Site Settings</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{route('change.password')}}" class="nav-link {{ Request::is('admin/change-password*') ? 'active' : '' }}"
                                    data-key="t-appointments">Change Password</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a href="#services" class="nav-link menu-link  collapsed {{ Request::is('admin/services*') ? 'active' : '' }}" data-bs-toggle="collapse"
                        role="button" aria-expanded="true" aria-controls="services">
                        <i class=" bx bx-notepad"></i> <span data-key="t-hospital">Service Management</span>
                    </a>
                    <div class="collapse menu-dropdown {{ Request::is('admin/services*') ? 'show' : '' }}" id="services">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{route('services.index')}}" class="nav-link {{ Request::is('admin/services*') ? 'active' : '' }}" data-key="t-dashboard">Services</a>
                            </li>
                           
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="#cars" class="nav-link menu-link  collapsed {{ Request::is('admin/cars*') ? 'active' : '' }}" data-bs-toggle="collapse"
                        role="button" aria-expanded="true" aria-controls="cars">
                        <i class=" bx bx-car"></i> <span data-key="t-hospital">Car Management</span>
                    </a>
                    <div class="collapse menu-dropdown {{ Request::is('admin/cars*') ? 'show' : '' }}" id="cars">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{route('cars.index')}}" class="nav-link {{ Request::is('admin/cars*') ? 'active' : '' }}" data-key="t-dashboard">Cars</a>
                            </li>
                           
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="#cms" class="nav-link menu-link  collapsed {{ Request::is('admin/cms*') ? 'active' : '' }}{{ Request::is('admin/banners*') ? 'active' : '' }} {{ Request::is('admin/sliders*') ? 'active' : '' }}" data-bs-toggle="collapse"
                        role="button" aria-expanded="true" aria-controls="cms">
                        <i class=" bx bx-notepad"></i> <span data-key="t-hospital">Cms Management</span>
                    </a>
                    <div class="collapse menu-dropdown {{ Request::is('admin/cms*') ? 'show' : '' }}{{ Request::is('admin/banners*') ? 'show' : '' }} {{ Request::is('admin/sliders*') ? 'show' : '' }}" id="cms">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{route('cms.index')}}" class="nav-link {{ Request::is('admin/cms*') ? 'active' : '' }}" data-key="t-dashboard">Cms</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{route('banners.index')}}" class="nav-link {{ Request::is('admin/banners*') ? 'active' : '' }}" data-key="t-dashboard">Banners</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{route('sliders.index')}}" class="nav-link {{ Request::is('admin/sliders*') ? 'active' : '' }}" data-key="t-dashboard">Sliders</a>
                            </li>
                           
                        </ul>
                    </div>
                </li>

                </li>
                <li class="nav-item">
                    <a href="#seo" class="nav-link menu-link  collapsed {{ Request::is('admin/seos*') ? 'active' : '' }}" data-bs-toggle="collapse"
                        role="button" aria-expanded="true" aria-controls="seo">
                        <i class=" bx bx-code-alt"></i> <span data-key="t-hospital">Seo Management</span>
                    </a>
                    <div class="collapse menu-dropdown {{ Request::is('admin/seos*') ? 'show' : '' }}" id="seo">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{route('seos.index')}}" class="nav-link {{ Request::is('admin/seos*') ? 'active' : '' }}" data-key="t-dashboard">Seo</a>
                            </li>
                           
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="#galleries" class="nav-link menu-link  collapsed {{ Request::is('admin/galleries*') ? 'active' : '' }}" data-bs-toggle="collapse"
                        role="button" aria-expanded="true" aria-controls="galleries">
                        <i class=" bx bx-shape-circle"></i> <span data-key="t-hospital">Gallery Management</span>
                    </a>
                    <div class="collapse menu-dropdown {{ Request::is('admin/galleries*') ? 'show' : '' }}" id="galleries">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{route('galleries.index')}}" class="nav-link {{ Request::is('admin/galleries*') ? 'active' : '' }}" data-key="t-dashboard">Galleries</a>
                            </li>
                           
                        </ul>
                    </div>
                </li>

              

            </ul>
        </div>
        <!-- Sidebar -->
    </div>

    <div class="dropdown sidebar-user mt-4">
        <button type="button" class="btn sidebar-user-button shadow-none w-100" id="page-header-user-dropdown"
            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <span class="d-flex align-items-center overflow-hidden">
                <img class="rounded-circle header-profile-user" src="{{url('public/admin_assets/images/users/32/avatar-1.jpg')}}"
                    alt="Header Avatar">
                <span class="text-start ms-xl-2 overflow-hidden flex-grow-1 sideba-user-content">
                    <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text text-truncate mb-0"
                        data-key="t-dixie-allen">{{ config('app.name', 'Admin') }}</span>
                    <span class="d-none d-xl-block ms-1 fs-sm user-name-sub-text"
                        data-key="t-founder">Founder</span>
                </span>
            </span>
        </button>
        <div class="dropdown-menu dropdown-menu-end">
            <!-- item-->
            <h6 class="dropdown-header">Welcome {{ config('app.name', 'Admin') }}</h6>
            
            <a class="dropdown-item" href="{{route('admin.logout')}}"><i
                    class="mdi mdi-logout text-muted fs-lg align-middle me-1"></i> <span class="align-middle"
                    data-key="t-logout">Logout</span></a>
        </div>
    </div>

    <div class="sidebar-background"></div>
</div>
<!-- Left Sidebar End -->


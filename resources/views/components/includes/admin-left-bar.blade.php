<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <li class="submenu-open">
                    <h6 class="submenu-hdr">Main</h6>
                    <ul>

                        <li class="{{ Request::is('admin/dashboard*') ? 'active' : '' }}">
                            <a href="{{ route('admin.dashboard') }}" class="subdrop active">
                                <i data-feather="grid"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        <li class="submenu">
                            <a class="{{ Request::is('admin/report*') ? 'active subdrop' : '' }}"
                                href="javascript:void(0);"><i class="fa-solid fa-chart-simple"></i><span>Account
                                    Details</span><span class="menu-arrow"></span></a>
                            <ul style="{{ Request::is('admin/report*') ? 'display: block;' : '' }}">
                                <li><a class="{{ Request::is('admin/reports/sales') ? 'active' : '' }}"
                                        href="{{ route('reports.index') }}">Sales Report</a></li>
                                <li><a class="{{ Request::is('admin/reports/commission-collections*') ? 'active' : '' }}"
                                        href="{{ route('reports.commission.collections.index') }}">Collection Report</a>
                                </li>
                                <li><a class="{{ Request::is('admin/reports/pending-commissions*') ? 'active' : '' }}"
                                        href="{{ route('reports.pending.commission.index') }}">Total Due Amounts</a>
                                </li>

                            </ul>
                        </li>

                        <li class="submenu">
                            <a class="{{ Request::is('admin/users*') ? 'active subdrop' : '' }} "
                                href="javascript:void(0);"><i class="fa-solid fa-home-user"></i><span>User
                                    Management</span><span class="menu-arrow"></span></a>
                            <ul style="{{ Request::is('admin/users*') ? 'display: block;' : '' }}">
                                <li><a class="{{ Request::is('admin/users*') ? 'active' : '' }}"
                                        href="{{ route('users.index') }}">List</a></li>

                            </ul>
                        </li>

                        <li class="submenu">
                            <a class="{{ Request::is('admin/car-categories*') ? 'active subdrop' : '' }} {{ Request::is('admin/colors*') ? 'active subdrop' : '' }}{{ Request::is('admin/car-models*') ? 'active subdrop' : '' }}{{ Request::is('admin/dub-categories*') ? 'active subdrop' : '' }}"
                                href="javascript:void(0);"><i class="fa-solid fa-car"></i><span>Car
                                    Management</span><span class="menu-arrow"></span></a>
                            <ul
                                style="{{ Request::is('admin/car-categories*') ? 'display: block;' : '' }}{{ Request::is('admin/sub-categories*') ? 'display: block;' : '' }} {{ Request::is('admin/colors*') ? 'display: block;' : '' }}{{ Request::is('admin/car-models*') ? 'display: block;' : '' }}">
                                <li><a class="{{ Request::is('admin/car-categories*') ? 'active' : '' }}"
                                        href="{{ route('car-categories.index') }}">Car Type List</a></li>
                                <li><a class="{{ Request::is('admin/sub-categories*') ? 'active' : '' }}"
                                        href="{{ route('sub-categories.index') }}">Car Sub Category</a></li>
                                <li><a class="{{ Request::is('admin/colors*') ? 'active' : '' }}"
                                        href="{{ route('colors.index') }}">Car Color</a></li>
                                <li><a class="{{ Request::is('admin/car-models*') ? 'active' : '' }}"
                                        href="{{ route('car-models.index') }}">Car Models</a></li>

                            </ul>
                        </li>

                        <li class="submenu">
                            <a class="{{ Request::is('admin/drivers*') ? 'active subdrop' : '' }}"
                                href="javascript:void(0);"><i class="fa-solid fa-address-card"></i><span>Driver
                                    Management</span><span class="menu-arrow"></span></a>
                            <ul style="{{ Request::is('admin/drivers*') ? 'display: block;' : '' }}">
                                <li><a class="{{ Request::is('admin/drivers') ? 'active' : '' }}"
                                        href="{{ route('drivers.index') }}">List</a></li>
                                <li><a class="{{ Request::is('admin/drivers/login-status*') ? 'active' : '' }}"
                                        href="{{ route('drivers.login.index') }}">Driver N/F Status</a></li>
                                <li><a class="{{ Request::is('admin/drivers/tracking*') ? 'active' : '' }}"
                                        href="{{ route('drivers.tracking.index') }}">Driver Tracking</a></li>
                                <li><a class="{{ Request::is('admin/drivers/reviews*') ? 'active' : '' }}"
                                        href="{{ route('drivers.reviews.index') }}">Driver Reviews</a></li>

                            </ul>
                        </li>

                        <li class="submenu">
                            <a class="{{ Request::is('admin/bookings*') ? 'active subdrop' : '' }} "
                                href="javascript:void(0);"><i class="fa-solid fa-file-lines"></i><span>Booking
                                    History</span><span class="menu-arrow"></span></a>
                            <ul style="{{ Request::is('admin/bookings*') ? 'display: block;' : '' }}">
                                <li><a class="{{ Request::is('admin/bookings*') ? 'active' : '' }}"
                                        href="{{ route('bookings.index') }}">Bookings</a></li>

                            </ul>
                        </li>

                        <li class="submenu">
                            <a class="{{ Request::is('admin/settings*') ? 'active subdrop' : '' }} {{ Request::is('admin/change-password*') ? 'active subdrop' : '' }}"
                                href="javascript:void(0);"><i class="fa-solid fa-gears"></i><span>Site
                                    Settings</span><span class="menu-arrow"></span></a>
                            <ul
                                style="{{ Request::is('admin/settings*') ? 'display: block;' : '' }} {{ Request::is('admin/change-password*') ? 'display: block;' : '' }}">
                                <li><a class="{{ Request::is('admin/settings*') ? 'active' : '' }}"
                                        href="{{ route('settings.edit') }}">Settings</a></li>
                                <li><a class="{{ Request::is('admin/change-password*') ? 'active' : '' }}"
                                        href="{{ route('change.password') }}">Change Password</a></li>

                            </ul>
                        </li>

                        <li class="submenu">
                            <a class="{{ Request::is('admin/banners*') ? 'active subdrop' : '' }} "
                                href="javascript:void(0);"><i class="fa-solid fa-flag"></i><span>Banner</span><span
                                    class="menu-arrow"></span></a>
                            <ul style="{{ Request::is('admin/banners*') ? 'display: block;' : '' }}">
                                <li><a class="{{ Request::is('admin/banners*') ? 'active' : '' }}"
                                        href="{{ route('banners.index') }}">Banner</a></li>

                            </ul>
                        </li>

                        <li class="submenu">
                            <a class="{{ Request::is('admin/services*') ? 'active subdrop' : '' }} "
                                href="javascript:void(0);"><i class="fa-solid fa-file-invoice"></i><span>Service
                                </span><span class="menu-arrow"></span></a>
                            <ul style="{{ Request::is('admin/services*') ? 'display: block;' : '' }}">
                                <li><a class="{{ Request::is('admin/services*') ? 'active' : '' }}"
                                        href="{{ route('services.index') }}">Service</a></li>

                            </ul>
                        </li>

                        <li class="submenu">
                            <a class="{{ Request::is('admin/seos*') ? 'active subdrop' : '' }} "
                                href="javascript:void(0);"><i class="fa-solid fa-square-rss"></i><span>Seo</span><span
                                    class="menu-arrow"></span></a>
                            <ul style="{{ Request::is('admin/seos*') ? 'display: block;' : '' }}">
                                <li><a class="{{ Request::is('admin/seos*') ? 'active' : '' }}"
                                        href="{{ route('seos.index') }}">Seo</a></li>

                            </ul>
                        </li>

                        <li class="submenu">
                            <a class="{{ Request::is('admin/contacts*') ? 'active subdrop' : '' }} "
                                href="javascript:void(0);"><i class="fa-solid fa-phone"></i><span>Contacts</span><span
                                    class="menu-arrow"></span></a>
                            <ul style="{{ Request::is('admin/contacts*') ? 'display: block;' : '' }}">
                                <li><a class="{{ Request::is('admin/contacts*') ? 'active' : '' }}"
                                        href="{{ route('contacts.index') }}">Contact</a></li>

                            </ul>
                        </li>

                        <li class="submenu">
                            <a class="{{ Request::is('admin/testimonials*') ? 'active subdrop' : '' }} "
                                href="javascript:void(0);"><i
                                    class="fa-solid fa-pen-clip"></i><span>Testimonials</span><span
                                    class="menu-arrow"></span></a>
                            <ul style="{{ Request::is('admin/testimonials*') ? 'display: block;' : '' }}">
                                <li><a class="{{ Request::is('admin/testimonials*') ? 'active' : '' }}"
                                        href="{{ route('testimonials.index') }}">Testimonial</a></li>

                            </ul>
                        </li>
                        <li class="submenu">
                            <a class="{{ Request::is('admin/cms*') ? 'active subdrop' : '' }} {{ Request::is('admin/banners*') ? 'active subdrop' : '' }} {{ Request::is('admin/sliders*') ? 'active subdrop' : '' }}{{ Request::is('admin/social-links*') ? 'active subdrop' : '' }}"
                                href="javascript:void(0);"><i class="fa-solid fa-layer-group"></i><span>Cms
                                    Management</span><span class="menu-arrow"></span></a>
                            <ul
                                style="{{ Request::is('admin/cms*') ? 'display: block;' : '' }} {{ Request::is('admin/banners*') ? 'display: block;' : '' }} {{ Request::is('admin/social-links*') ? 'display: block;' : '' }}{{ Request::is('admin/sliders*') ? 'display: block;' : '' }}">
                                <li><a class="{{ Request::is('admin/cms*') ? 'active' : '' }}"
                                        href="{{ route('cms.index') }}">Cms</a></li>

                            </ul>
                        </li>
                        <li class="submenu">
                            <a class=""
                                onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();"
                                href="javascript:void(0);"><i
                                    class="fa-solid fa-arrow-right-from-bracket"></i><span>Logout</span></a>

                        </li>



                    </ul>
                </li>


            </ul>
        </div>
    </div>
</div>
<!-- /Sidebar -->

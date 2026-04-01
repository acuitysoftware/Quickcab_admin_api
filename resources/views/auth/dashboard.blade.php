<x-layout.admin-layout :title="$title">
    <div class="content">
        <div class="row">
            <div class="col-xl-3 col-sm-6 col-12 d-flex">
                <div class="dash-widget w-100">
                    <div class="dash-widgetimg">
                        <span><img src="{{ url('public/assets/images/icons/dash1.svg') }}"
                                alt="img"></span>
                    </div>
                    <div class="dash-widgetcontent">
                        <h5><span class="counters" data-count="{{$total_users}}">{{$total_users}}</span></h5>
                        <h6>Total Users</h6>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 col-12 d-flex">
                <div class="dash-widget dash1 w-100">
                    <div class="dash-widgetimg">
                        <span><img src="{{ url('public/assets/images/icons/dash2.svg') }}"
                                alt="img"></span>
                    </div>
                    <div class="dash-widgetcontent">
                        <h5><span class="counters" data-count="{{$total_drivers}}">{{$total_drivers}}</span></h5>
                        <h6>Total Drivers</h6>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 col-12 d-flex">
                <div class="dash-widget dash2 w-100">
                    <div class="dash-widgetimg">
                        <span><img src="{{ url('public/assets/images/icons/dash3.svg') }}"
                                alt="img"></span>
                    </div>
                    <div class="dash-widgetcontent">
                        <h5><span class="counters" data-count="{{$total_rides}}">{{$total_rides}}</span></h5>
                        <h6>Total no of Ride</h6>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 col-12 d-flex">
                <div class="dash-widget dash3 w-100">
                    <div class="dash-widgetimg">
                        <span><img src="{{ url('public/assets/images/icons/dash4.svg') }}"
                                alt="img"></span>
                    </div>
                    <div class="dash-widgetcontent">
                        <h5><span class="counters" data-count="{{$total_cancelled_rides}}">{{$total_cancelled_rides}}</span></h5>
                        <h6>Cancelled 
                            Ride</h6>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 col-12 d-flex">
                <div class="dash-count">
                    <div class="dash-counts">
                        <h4>{{$total_categories}}</h4>
                        <h5>Vehicle type</h5>
                    </div>
                    <div class="dash-imgs">
                        <i data-feather="user"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 col-12 d-flex">
                <div class="dash-count das1">
                    <div class="dash-counts">
                        <h4>₹{{$total_revenue}}</h4>
                        <h5>Revenue</h5>
                    </div>
                    <div class="dash-imgs">
                        <i data-feather="user-check"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 col-12 d-flex">
                <div class="dash-count das2">
                    <div class="dash-counts">
                        <h4>{{$total_ongoing_rides}}</h4>
                        <h5>Running Ride</h5>
                    </div>
                    <div class="dash-imgs">
                        <img src="{{ url('public/assets/images/icons/file-text-icon-01.svg') }}"
                            class="img-fluid" alt="icon">
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 col-12 d-flex">
                <div class="dash-count das3">
                    <div class="dash-counts">
                        <h4>{{$total_completed_rides}}</h4>
                        <h5>Completed Ride</h5>
                    </div>
                    <div class="dash-imgs">
                        <i data-feather="file"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- Button trigger modal -->
        <livewire:admin.booking.current-booking-list/>  
    </div>
</x-layout.admin-layout>
<!-- /product list -->
<div class="card table-list-card">
    <div class="card-body">
        <div class="card" id="filter_inputs" style="display: block;">
            <div class="card-body pb-0">
                
                <div class="row">
                    <div class="col-lg-12 dashboard-booking-title">

                        <h5>Current Ride</h5>
                    </div>

                </div>

            </div>
        </div>

        <div class="table-responsive ">
            
            <table class="table datanew">
                <thead>
                    <tr>

                        {{--  <th>Sl No</th> --}}
                        <th>Ride Id</th>
                        <th>Ride Name</th>
                        <th>Driver Name</th>
                        <th>Pickup/Drop Location</th>
                        <th>Date</th>
                        <th>Ride Fare</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $key=>$booking)
                        <tr>
                            @php
                                $item = $bookings->perPage() * ($bookings->currentPage() - 1) + ($key + 1);
                            @endphp
                            {{--  <td>{{ $item }} </td> --}}
                            <td> {{ $booking->ride_id }}</td>
                            <td> {{ $booking->customer_name }}</td>
                            <td> {{ $booking->driver_name }}</td>
                            <td>
                                <i class="fa-regular fa-location-dot me-2"></i>{{ $booking->pickup_location }}<br>
                                <i class="fa-regular fa-map-pin me-2"></i>{{ $booking->drop_location }}
                            </td>
                            <td>{{ date('d F, Y', strtotime($booking->created_at)) }}<br>{{ date('h:i A', strtotime($booking->created_at)) }}</td>
                            <td> ₹{{ $booking->total }}</td>
                            @php
                                $backColor= "#dc3545";
                                if($booking->status == "2"){
                                    $backColor= "#0dcaf0";
                                }
                                elseif($booking->status == "3"){
                                    $backColor= "#ffc107";
                                }
                                elseif($booking->status == "4"){
                                    $backColor= "#198754";
                                }
                                elseif($booking->status == "1"){
                                    $backColor= "#0d6efd";
                                }
                            @endphp
                            <td> <button type="button" class="btn" style="background-color: {{$backColor}}; color: #fff;">{{ $booking->current_status }}</button></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No records available</td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
            {{ $bookings->links() }}
        </div>
    </div>

</div>
<!-- /product list -->


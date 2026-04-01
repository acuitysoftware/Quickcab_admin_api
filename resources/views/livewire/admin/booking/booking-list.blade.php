<!-- /product list -->
<div class="card table-list-card">
    <div class="card-body">
        <div class="card" id="filter_inputs" style="display: block;">
            <div class="card-body pb-0">
                <div class="row justify-content-end total-fare-title">
                    <div class="col-lg-4 col-sm-6 col-12 mt-3">
                        <h5>Total Calculated Fare: ₹{{ number_format($total_fare, 2) }}</h5>
                        <h5>Total Calculated Comimission: ₹{{ number_format($total_commission, 2) }}</h5>
                    </div>
                </div>
                <div class="row">
                    {{--                     <x-admin.search-input /> --}}
                    <x-admin.search-from-date wire:model.live="searchFromDate" placeholder="From Date" />
                    <x-admin.search-from-date wire:model.live="searchToDate" placeholder="To Date" />
                    <div class="col-lg-3 col-sm-6 col-12 mt-3">
                        <div class="input-blocks">
                            <div class="input-groupicon">
                                <select class="form-select" wire:model.live="searchDriverId">
                                    <option value="">Select Driver</option>
                                    @foreach ($driverList as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-12 mt-3">
                        <div class="input-blocks">
                            <div class="input-groupicon">
                                <select class="form-select" wire:model.live="searchStatus">
                                    @foreach ($statusList as $item)
                                        <option value="{{ $item['value'] }}">{{ $item['text'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>

        <div class="table-responsive ">
            <table class="table datanew">
                <thead>
                    <tr>

                        {{--  <th>Sl No</th> --}}
                        <th>Date</th>
                        <th>Drop of Time</th>
                        <th>Driver Name</th>
                        <th>Driver Phone</th>
                        <th>Customer Name</th>
                        <th>Phone</th>
                        <th>Location</th>
                        <th>Total Fare</th>
                        <th>Rating</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $key=>$booking)
                        <tr>
                            @php
                                $item = $bookings->perPage() * ($bookings->currentPage() - 1) + ($key + 1);
                            @endphp
                            {{--  <td>{{ $item }} </td> --}}
                            <td>{{ date('d.m.Y', strtotime($booking->date)) }}</td>
                            <td>@if($booking->end_time){{ date('H:i A', strtotime($booking->end_time)) }}@endif</td>
                            <td> {{ $booking->driver_name }}</td>
                            <td> {{ $booking->driver_phone }}</td>
                            <td> {{ $booking->customer_name }}</td>
                            <td> {{ $booking->customer_phone }}</td>
                            <td>
                                <i class="fa-regular fa-location-dot me-2"></i>{{ $booking->pickup_location }}<br>
                                <i class="fa-regular fa-map-pin me-2"></i>{{ $booking->drop_location }}
                            </td>
                            <td> ₹{{ $booking->total }}</td>
                            {{--  <td wire:click="viewReview('{{$booking->id}}')"> <i class="fa-solid fa-star"></i>{{$booking->review->rating??0}}</td> --}}
                            <td wire:click="viewReview('{{ $booking->id }}')"> <i
                                    class="fa-solid fa-star"></i>{{ $booking->review->rating ?? 0 }}</td>
                            <td> {{ $booking->current_status }}</td>
                            <td> <a href="javascript:void(0)" wire:click="viewBooking('{{ $booking->id }}')"><i
                                        class="fa-regular fa-eye"></i></a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center">No records available</td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
            {{ $bookings->links() }}
        </div>
    </div>

    <div wire:ignore.self class="modal" id="viewReviewModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Review Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>User Name : {{ $user_name }}<br>
                        Rating : <i class="fa-solid fa-star"></i>{{ $rating }}<br>
                        Comment : {{ $comment }}</p>
                </div>

            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal" id="viewBookingModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Booking Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="xyz">
                        <p><span>Customer Name : </span><span>{{ @$bookingData->customer_name }}</span></p>
                        <p><span>Customer Phone : </span><span>{{ @$bookingData->customer_phone }}</span></p>
                        <p><span> Driver Name : </span><span>{{ @$bookingData->driver_name }}</span></p>
                        <p><span>Driver Phone : </span><span>{{ @$bookingData->driver_phone }}</span></p>
                        <p><span>Pickup Location : </span><span>{{ @$bookingData->pickup_location }}</span></p>
                        <p><span>Drop Location : </span><span>{{ @$bookingData->drop_location }}</span></p>
                        <p><span>Trip Type : </span><span>{{ @$bookingData->trip_type==1?"Single Trip":"Round Trip" }}</span></p>
                        <p><span>Date : </span><span>{{ date('d.m.Y', strtotime(@$bookingData->date)) }}</span></p>
                        <p><span>Time : </span>@if(@$bookingData->end_time)<span>{{ date('H:i A', strtotime(@$bookingData->end_time)) }}</span>@endif</p>
                        <p><span>Total Fare : </span><span>₹{{ @$bookingData->total }}</span></p>
                        <p><span>Current Status : </span><span>{{ @$bookingData->current_status }}</span></p>
                        @if(isset($bookingData->review))
                        <p><span>Rating : </span><span>{{ @$bookingData->review->rating }}</span></p>
                        <p><span>Comment : </span><span>{{ @$bookingData->review->comment }}</span></p>
                        @endif
                    </div>
                    
                </div>

            </div>
        </div>
    </div>
</div>
<!-- /product list -->

@push('scripts')
    <script>
        window.addEventListener('view-review', event => {
            $('#viewReviewModal').modal('show');
        })
        window.addEventListener('view-booking', event => {
            $('#viewBookingModal').modal('show');
        })
    </script>
@endpush

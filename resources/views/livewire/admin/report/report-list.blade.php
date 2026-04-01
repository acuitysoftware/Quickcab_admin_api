<!-- /product list -->
<div class="card table-list-card">
    <div class="card-body">
        <div class="card" id="filter_inputs" style="display: block;">
            <div class="card-body pb-0">
                
                <div class="row">
{{--                     <x-admin.search-input />--}}
                    <x-admin.search-from-date wire:model.live="searchFromDate" placeholder="From Date" />
                    <x-admin.search-from-date wire:model.live="searchToDate" placeholder="To Date" />
                    <div class="col-lg-4 col-sm-6 col-12 mt-3">
                            <h5>Total Calculated Fare: ₹{{number_format($total_fare,2)}}</h5>
                            <h5>Total Calculated Comimission: ₹{{number_format($total_commission,2)}}</h5>
                    </div>
                    <div class="col-lg-2 col-sm-6 col-12 mt-3">
                        <ul class="table-top-head" style="float: right;">
                            <div wire:loading class="text-center" wire:target="exportData">
                                <div class="spinner-border text-success spinner-border" role="status">
                                    <span class="visually-hidden">wait...</span>
                                </div>
                            </div>
                            <li>
                                <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel"  wire:click="exportData()" wire:loading.remove="exportData"><img src="{{url('public/assets/images/icons/excel.svg')}}" alt="img"></a>
                            </li>
                        </ul>
                    </div>
                   {{--  <div class="col-lg-3 col-sm-6 col-12 mt-3">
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
                    </div> --}}

                </div>
               
            </div>
        </div>

        <div class="table-responsive ">
            <table class="table datanew">
                <thead>
                    <tr>

                        <th>Sl No</th>
                        <th>Date</th>
                        <th>Drop of Time</th>
                        <th>Driver Name</th>
                        <th>Driver Phone</th>
                        <th>Customer Name</th>
                        <th>Phone</th>
                        <th>Location</th>
                        <th>Total Fare</th>
                        <th>Rating</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $key=>$booking)
                        <tr>
                            @php
                                $item = $bookings->perPage() * ($bookings->currentPage() - 1) + ($key + 1);
                            @endphp
                            <td>{{ $item }} </td>
                            <td>{{ date('d.m.Y', strtotime($booking->date)) }}</td>
                            <td>{{ date('H:i A', strtotime($booking->time)) }}</td>
                            <td> {{ $booking->driver_name }}</td>
                            <td> {{ $booking->driver_phone }}</td>
                            <td> {{ $booking->customer_name }}</td>
                            <td> {{ $booking->customer_phone }}</td>
                            <td> 
                                <i class="fa-regular fa-location-dot me-2"></i>{{ $booking->pickup_location }} <br>
                                <i class="fa-regular fa-map-pin me-2"></i>{{ $booking->drop_location }}
                            </td>
                            <td> ₹{{ $booking->total }}</td>
                            <td> <i class="fa-solid fa-star"></i>{{$booking->review->rating??0}}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center">No records available</td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
            {{ $bookings->links() }}
        </div>
    </div>
</div>
<!-- /product list -->

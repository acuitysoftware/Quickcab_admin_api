<div>
    <!-- /add -->
    <div>
        <form wire:submit.prevent="saveOrUpdate">
            <div class="card">
                <div class="card-body add-product pb-0">
                    <div class="accordion-card-one accordion" id="accordionExample">
                        <div class="accordion-item">
                            <div class="accordion-header" id="headingOne">
                                <div class="accordion-button" data-bs-toggle="collapse" data-bs-target="#collapseOne"
                                    aria-controls="collapseOne">
                                    <div class="addproduct-icon">
                                        <h5><i data-feather="info" class="add-info"></i><span>{{ $page_title }}</span>
                                        </h5>
                                        {{-- <a href="javascript:void(0);"><i data-feather="chevron-down" class="chevron-down-add"></i></a> --}}
                                    </div>
                                </div>
                            </div>
                            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">

                                    <div class="row">
                                        <div class="col-lg-4 col-sm-6 col-12">
                                            <div class="mb-3 add-product">
                                                <x-admin.label value="From Date" required />
                                                <x-admin.date wire:model="fromDate" placeholder="" maxDate=""
                                                    minDate="" />
                                                <x-admin.input-error for="fromDate" />
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-sm-6 col-12">
                                            <div class="mb-3 add-product">
                                                <x-admin.label value="To Date" required />
                                                <x-admin.date wire:model="toDate" placeholder="" maxDate=""
                                                    minDate="" />
                                                <x-admin.input-error for="toDate" />
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-sm-6 col-12">
                                            <div class="mb-3 add-product">
                                                <x-admin.label value="Car Type" required />
                                                <select class="form-select" wire:model.live="driver_id">
                                                    <option value="">Select Driver</option>
                                                    @foreach ($driverList as $item)
                                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                                    @endforeach
                                                </select>
                                                <x-admin.input-error for="driver_id" />
                                            </div>
                                        </div>
                                        @if ($driver_id && $total_fare_amount > 0)
                                            <div class="col-lg-4 col-sm-6 col-12">
                                                <div class="mb-3 add-product">
                                                    <x-admin.label value="Total Calculated Fare" required />
                                                    <x-admin.input placeholder="" wire:model="total_fare_amount"
                                                        disabled />
                                                    <x-admin.input-error for="total_fare_amount" />
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-sm-6 col-12">
                                                <div class="mb-3 add-product">
                                                    <x-admin.label value="Total Commisiom" required />
                                                    <x-admin.input placeholder="" wire:model="total_commission"
                                                        disabled />
                                                    <x-admin.input-error for="total_commission" />
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-sm-6 col-12">
                                                <div class="mb-3 add-product">
                                                    <x-admin.label value="Total Commisiom" required />
                                                    <x-admin.input class="from-amount" placeholder=""
                                                        wire:model="paid_amount" />
                                                    <x-admin.input-error for="paid_amount" />
                                                </div>
                                            </div>


                                            <div class="col-lg-12">
                                                <div class="btn-addproduct mb-4">
                                                    <x-admin.button name="Save"
                                                        target="saveOrUpdate"></x-admin.button>
                                                </div>
                                            </div>
                                        @endif


                                    </div>


                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>

        </form>
        <!-- /add -->
    </div>

    <!-- /product list -->
    <div class="card table-list-card">
        <div class="card-body">
            <div class="card" id="filter_inputs" style="display: block;">
                <div class="card-body pb-0">
                    {{-- <div class="row justify-content-end">
                        <div class="col-lg-4 col-sm-6 col-12 mt-3">
                            <h4>Total Calculated Fare: ₹{{number_format($total_fare,2)}}</h4>
                            <h4>Total Calculated Comimission: ₹{{number_format($commission,2)}}</h4>
                        </div>
                    </div> --}}
                    <div class="row ">
                        <div class="col-lg-6 mt-4 total-left-title">
                            <h5><span>Commission Entry List:</span></h5>
                            <h5><span>Filter Trips</span>
                            </h5>
                        </div>
                        <div class="col-lg-6 mt-4 justify-content-end total-fare-title">
                            <h5>Total Calculated Fare: ₹{{number_format($total_fare,2)}}</h5>
                            <h5>Total Calculated Comimission: ₹{{number_format($commission,2)}}</h5>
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
                                        <option value="">All Driver</option>
                                        @foreach ($driverList as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-12 col-12 mt-3">
                            <ul class="table-top-head" style="float: right;">
                                <div wire:loading class="text-center" wire:target="exportData">
                                    <div class="spinner-border text-success spinner-border" role="status">
                                        <span class="visually-hidden">wait...</span>
                                    </div>
                                </div>
                                <li>
                                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel"
                                        wire:click="exportData()" wire:loading.remove="exportData"><img
                                            src="{{ url('public/assets/images/icons/excel.svg') }}" alt="img"></a>
                                </li>
                            </ul>
                        </div>

                    </div>

                </div>
            </div>

            <div class="table-responsive ">
                <table class="table datanew">
                    <thead>
                        <tr>

                            <th>Sl No</th>
                            <th>Payment Date</th>
                            <th>From Date</th>
                            <th>To Date</th>
                            <th>Driver Name</th>
                            <th>Total Calculated Fare</th>
                            <th>Total Commission</th>
                            <th>Paid Amount</th>
                            <th>Pending Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($collections as $key=>$collection)
                            <tr>
                                @php
                                    $item = $collections->perPage() * ($collections->currentPage() - 1) + ($key + 1);
                                @endphp
                                <td>{{ $item }} </td>
                                <td>{{ date('d.m.Y', strtotime($collection->date)) }}</td>
                                <td>{{ date('d.m.Y', strtotime($collection->from_date)) }}</td>
                                <td>{{ date('d.m.Y', strtotime($collection->to_date)) }}</td>
                                <td> {{ $collection->driver->name }}</td>
                                <td> ₹{{ $collection->total_fare_amount }}</td>
                                <td> ₹{{ $collection->commission_amount }}</td>
                                <td> ₹{{ $collection->paid_amount }}</td>
                                <td> ₹{{ $collection->pending_amount }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">No records available</td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
                {{ $collections->links() }}
            </div>
        </div>
    </div>
    <!-- /product list -->
</div>

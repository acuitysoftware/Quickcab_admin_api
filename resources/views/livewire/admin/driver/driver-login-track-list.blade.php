<!-- /product list -->
<div class="card table-list-card">
    <div class="card-body">
        <div class="card" id="filter_inputs" style="display: block;">
            <div class="card-body pb-0">
                <div class="row">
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

                        <th>Sl No</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Driver Name</th>
                        <th>Contact</th>
                        <th>Car Registration No</th>
                        <th>Trip Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($drivers as $key=>$driver)
                        <tr>
                            @php
                                $item = $drivers->perPage() * ($drivers->currentPage() - 1) + ($key + 1);
                            @endphp
                            <td>{{ $item }} </td>
                            <td>{{ date('d.m.Y', strtotime($driver->date_time)) }}</td>
                            <td>{{ date('h:i A', strtotime($driver->date_time)) }}</td>
                            <td>{{ $driver->driver->name }}</td>
                            <td>{{ $driver->driver->phone }}</td>
                            <td>{{ $driver->driver->car->registration_no??"" }}</td>
                            
                            <td><span
                                    class="badge badge-{{ $driver->status == 1 ? 'linesuccess' : 'linedanger ' }} "
                                    >{{ $driver->status == 1 ? 'Online' : 'Offline' }}</span>
                            </td>
                           
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No records available</td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
            {{ $drivers->links() }}
        </div>
    </div>
</div>
<!-- /product list -->

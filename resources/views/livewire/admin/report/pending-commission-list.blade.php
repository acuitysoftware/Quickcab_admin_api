<!-- /product list -->
<div class="card table-list-card">
    <div class="card-body">
        <div class="card" id="filter_inputs" style="display: block;">
            <div class="card-body pb-0">

                <div class="row">
                    {{--                     <x-admin.search-input /> --}}
                    <div class="col-lg-6 col-sm-6 col-12 mt-3">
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
                        <th>Driver Name</th>
                        <th>Due Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($collections as $key=>$collection)
                        <tr>
                            @php
                                $item = $collections->perPage() * ($collections->currentPage() - 1) + ($key + 1);
                            @endphp
                            <td>{{ $item }} </td>
                            <td> {{ $collection->driver->name }}</td>
                            <td> ₹{{ $collection->total_pending_amount }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">No records available</td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
            {{ $collections->links() }}
        </div>
    </div>
</div>
<!-- /product list -->

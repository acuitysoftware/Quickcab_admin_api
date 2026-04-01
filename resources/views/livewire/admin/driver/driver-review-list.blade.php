<!-- /product list -->
<div class="card table-list-card">
    <div class="card-body">
        <div class="card" id="filter_inputs" style="display: block;">
            <div class="card-body pb-0">
                <div class="row">
                    <x-admin.search-input />
                    {{-- <x-admin.search-from-date wire:model.live="searchFromDate" placeholder="From Date" />
                    <x-admin.search-from-date wire:model.live="searchToDate" placeholder="To Date" /> --}}
                    {{-- <x-admin.search-from-date /> --}}

                </div>
            </div>
        </div>

        <div class="table-responsive ">
            <table class="table datanew">
                <thead>
                    <tr>

                        <th>Sl No</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Rating</th>
                        <th>Total Review</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($drivers as $key=>$driver)
                        <tr>
                            @php
                            $rating =0;
                                $item = $drivers->perPage() * ($drivers->currentPage() - 1) + ($key + 1);
                                $rating = \App\Models\BookingReview::where('driver_id', $driver->id)->avg('rating');
                            @endphp
                            <td>{{ $item }} </td>

                            <td>
                                <span class="d-flex profile-img"><img src="{{ $driver->image_path }}" alt=""></span>

                            </td>
                            <td> {{ $driver->name }}</td>
                            <td> {{ $driver->phone }}</td>
                            <td> <i class="fa-solid fa-star"></i>{{round($rating,2)}}</td>
                            <td> {{ $driver->reviews_count }}</td>
                            
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">No records available</td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
            {{ $drivers->links() }}
        </div>
    </div>
</div>
<!-- /product list -->

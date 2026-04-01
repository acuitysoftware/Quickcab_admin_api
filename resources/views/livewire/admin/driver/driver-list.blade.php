<!-- /product list -->
<div class="card table-list-card">
    <div class="card-body">
        <div class="card" id="filter_inputs" style="display: block;">
            <div class="card-body pb-0">
                <div class="row">
                    <x-admin.search-input />
                    <x-admin.search-from-date wire:model.live="searchFromDate" placeholder="From Date" />
                    <x-admin.search-from-date wire:model.live="searchToDate" placeholder="To Date" />
                    {{-- <x-admin.search-from-date /> --}}

                </div>
            </div>
        </div>

        <div class="table-responsive ">
            <table class="table datanew">
                <thead>
                    <tr>

                        <th>Sl No</th>
                        <th>Registration Date</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>Rating</th>
                        <th>Login Status</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($drivers as $key=>$driver)
                        <tr>
                            @php
                            $rating =0;
                                $item = $drivers->perPage() * ($drivers->currentPage() - 1) + ($key + 1);
                               // $rating = \App\Models\BookingReview::where('driver_id', $driver->id)->avg('rating');
                            @endphp
                            <td>{{ $item }} </td>
                            <td>{{ date('d.m.Y', strtotime($driver->joining_date)) }}</td>

                            <td>
                                <span class="d-flex profile-img"><img src="{{ $driver->image_path }}" alt=""></span>

                            </td>
                            <td> {{ $driver->name }}</td>
                            <td> {{ $driver->email }}</td>
                            <td> {{ $driver->phone }}</td>
                            <td> <i class="fa-solid fa-star"></i>{{round($driver->reviews_avg_rating,2)}}</td>
                            <td><span
                                    class="badge badge-{{ $driver->login_status == 1 ? 'success' : 'dark ' }}"
                                    >{{ $driver->login_status == 1 ? 'Online' : 'OffLine' }}</span>
                            </td>
                            <td><span
                                    class="badge badge-{{ $driver->active == 1 ? 'linesuccess' : 'linedanger ' }} cursor-pointer"
                                    wire:click="changeStatusConfirm({{ $driver->id }})">{{ $driver->active == 1 ? 'Active' : 'Inactive' }}</span>
                            </td>
                            <td class="action-table-data">
                                <div class="edit-delete-action">

                                    <a class="me-2 p-2" href="{{ route('drivers.edit', ['driver' => $driver->id]) }}">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    @if($driver->driving_licence_count >0)
                                    <a class="me-2 p-2" href="{{ route('drivers.licence.index', ['driver' => $driver->id]) }}">
                                        <i class="fa-regular fa-address-card"></i>
                                    </a>
                                    @endif
                                    @if($driver->car_count >0)
                                    <a class="me-2 p-2" href="{{ route('drivers.cars.index', ['driver' => $driver->id]) }}">
                                        <i class="fa-regular fa-car-side"></i>
                                    </a>
                                    @endif
                                    <a class="p-2" href="javascript:void(0);"
                                        wire:click="deleteAttempt({{ $driver->id }})">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center">No records available</td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
            {{ $drivers->links() }}
        </div>
    </div>
</div>
<!-- /product list -->

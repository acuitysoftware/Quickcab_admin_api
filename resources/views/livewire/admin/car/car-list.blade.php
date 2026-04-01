<div id="productList">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-xxl">
                            <div class="search-box">
                                <input type="text" class="form-control search" placeholder="Search..." wire:model.defer="searchName">
                                <i class="ri-search-line search-icon" ></i>
                            </div>
                        </div><!--end col-->
                        
                        <div class="col-xxl-auto col-sm-6">
                            <button type="button" class="btn btn-secondary w-md" wire:click="search"><i class="bi bi-funnel align-baseline me-1"></i> Filters</button>
                        </div><!--end col-->
                    </div><!--end row-->
                </div>
            </div>
        </div><!--end col-->
    </div><!--end row-->

    <div class="row">
        <div class="col-lg-12">
            <div>
                <div class="mb-2 d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h5 class="card-title mb-0">Car</h5>
                    </div>
                    <div class="flex-shrink-0">
                        <div class="d-flex flex-wrap align-items-start gap-2">
                            {{-- <button class="btn btn-danger d-none" id="remove-actions" onClick="deleteMultiple()"><i class="ri-delete-bin-2-line"></i></button> --}}
                            <a href="{{route('cars.create')}}"  class="btn btn-primary add-btn" ><i class="bi bi-plus-circle align-baseline me-1"></i> Add Car</a>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="table-responsive">
                        <table class="table table-custom align-middle table-borderless table-nowrap">
                            <thead>
                                <tr>
                                    <th>Car</th>
                                    <th>Model No</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="list form-check-all">
                                @forelse($cars as $car)
                                <tr>
                                    <td class="products">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-xs bg-light rounded p-1 me-2">
                                                <img src="{{url('storage/app/public/'.$car->image) }}" alt="" class="img-fluid d-block">
                                            </div>
                                            <div>
                                                <h6 class="mb-0"><a href="javascript:void(0)" class="text-reset products">{{ $car->name }}</a></h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="products">
                                        {{ $car->model_no }}
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary-subtle {{ $car->active == 1 ? 'text-success' : 'text-danger' }} status cursor-pointer" wire:click="changeStatusConfirm({{ $car->id }})">{{ $car->active == 1 ? 'Active' : 'Inactive' }}</span>
                                    </td>
                                    <td>
                                        <div class="dropdown position-static">
                                            <button class="btn btn-subtle-secondary btn-sm btn-icon" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>

                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li><a href="{{ route('cars.edit', ['car' => $car->id]) }}" class="dropdown-item edit-item-btn" ><i class="ph-pencil align-middle me-1"></i> Edit</a></li>
                                                <li><a  href="javascript:void(0)" class="dropdown-item remove-item-btn"  wire:click="deleteAttempt({{ $car->id }})"><i class="ph-trash align-middle me-1"></i> Remove</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">No records available</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div><!--end table-responsive-->

                   

                    <div class="row mb-4 align-items-center" id="pagination-element">
                        <div class="col-sm">
                           
                        </div>

                        <div class="col-sm-auto mt-3 mt-sm-0">
                            {{ $cars->links() }}
                        </div>
                    </div>
                    <!-- end pagination-element -->
                </div>
            </div><!--end card-->
        </div><!--end col-->
    </div><!--end row-->

</div>

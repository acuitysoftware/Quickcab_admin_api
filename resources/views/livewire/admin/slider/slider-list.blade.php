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
                        <h5 class="card-title mb-0">sliders</h5>
                    </div>
                    <div class="flex-shrink-0">
                        <div class="d-flex flex-wrap align-items-start gap-2">
                            {{-- <button class="btn btn-danger d-none" id="remove-actions" onClick="deleteMultiple()"><i class="ri-delete-bin-2-line"></i></button> --}}
                            <a href="{{route('sliders.create')}}"  class="btn btn-primary add-btn" ><i class="bi bi-plus-circle align-baseline me-1"></i> Add Slider</a>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="table-responsive">
                        <table class="table table-custom align-middle table-borderless table-nowrap">
                            <thead>
                                <tr>
                                    <th>Slider</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="list form-check-all">
                                @forelse($sliders as $slider)
                                <tr>
                                    
                                    <td class="products">
                                        <img src="{{$slider->image_path}}" alt="" class="img-fluid d-block" style="aspect-ratio: 3 / 2; height:100px;">
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary-subtle {{ $slider->active == 1 ? 'text-success' : 'text-danger' }} status cursor-pointer" wire:click="changeStatusConfirm({{ $slider->id }})">{{ $slider->active == 1 ? 'Active' : 'Inactive' }}</span>
                                    </td>
                                    <td>
                                        <div class="dropdown position-static">
                                            <button class="btn btn-subtle-secondary btn-sm btn-icon" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>

                                            <ul class="dropdown-menu dropdown-menu-end">
                                                
                                                
                                                <li><a href="{{ route('sliders.edit', ['slider' => $slider->id]) }}" class="dropdown-item edit-item-btn" ><i class="ph-pencil align-middle me-1"></i> Edit</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center">No records available</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div><!--end table-responsive-->

                    {{-- <div class="noresult" style="display: none">
                        <div class="text-center py-4">
                            <div class="avatar-md mx-auto mb-4">
                                <div class="avatar-title bg-light text-primary rounded-circle fs-4xl">
                                    <i class="bi bi-search"></i>
                                </div>
                            </div>
                            <h5 class="mt-2">Sorry! No Result Found</h5>
                            <p class="text-muted mb-0">We've searched more than 150+ products We did not find any products for you search.</p>
                        </div>
                    </div> --}}
                    <!-- end noresult -->

                    <div class="row mb-4 align-items-center" id="pagination-element">
                        <div class="col-sm">
                            {{-- <div class="text-muted text-center text-sm-start">
                                Showing <span class="fw-semibold">{{ $sliders->lastitem() }}</span> of <span class="fw-semibold">{{ $sliders->total() }}</span> Results
                            </div> --}}
                        </div>

                        <div class="col-sm-auto mt-3 mt-sm-0">
                            {{ $sliders->links() }}
                        </div>
                    </div>
                    <!-- end pagination-element -->
                </div>
            </div><!--end card-->
        </div><!--end col-->
    </div><!--end row-->

</div>

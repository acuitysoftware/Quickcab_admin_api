<x-admin-layout :title="$title">
<div class="page-content wrapper">
    <div class="container-fluid">

        <div class="card">
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6 col-xl-3">
                        <p
                            class="text-uppercase fw-medium text-muted text-truncate fs-sm d-flex align-items-center gap-2">
                            <i class="ph-wallet fs-xl"></i> Total Revenue</p>
                        <div class="p-3 border border-dashed rounded-2">
                            <h4 class="fw-semibold mb-3">$<span class="counter-value"
                                    data-target="0">0</span>M </h4>
                            {{-- <div class="d-flex flex-wrap align-items-center gap-2">
                                <h5 class="text-success fs-xs mb-0">
                                    <i class="ri-arrow-right-up-line fs-sm align-middle"></i> +19.07 %
                                </h5>
                                <p class="text-muted mb-0">than last week</p>
                            </div> --}}
                        </div>
                    </div><!--end col-->
                    <div class="col-md-6 col-xl-3">
                        <p
                            class="text-uppercase fw-medium text-muted text-truncate fs-sm d-flex align-items-center gap-2">
                            <i class="ph-coins fs-xl"></i> Total Sales</p>
                        <div class="p-3 border border-dashed rounded-2">
                            <h4 class="fw-semibold mb-3">$<span class="counter-value"
                                    data-target="0">0</span>M </h4>
                            {{-- <div class="d-flex flex-wrap align-items-center gap-2">
                                <h5 class="text-success fs-xs mb-0">
                                    <i class="ri-arrow-right-up-line fs-sm align-middle"></i> +24.53 %
                                </h5>
                                <p class="text-muted mb-0">than last week</p>
                            </div> --}}
                        </div>
                    </div><!--end col-->
                    <div class="col-md-6 col-xl-3">
                        <p
                            class="text-uppercase fw-medium text-muted text-truncate fs-sm d-flex align-items-center gap-2">
                            <i class="ph-bag fs-xl"></i> Total Orders</p>
                        <div class="p-3 border border-dashed rounded-2">
                            <h4 class="fw-semibold mb-3"><span class="counter-value"
                                    data-target="0">0</span></h4>
                            {{-- <div class="d-flex flex-wrap align-items-center gap-2">
                                <h5 class="text-success fs-xs mb-0">
                                    <i class="ri-arrow-right-up-line fs-sm align-middle"></i> +8.13 %
                                </h5>
                                <p class="text-muted mb-0">than last week</p>
                            </div> --}}
                        </div>
                    </div><!--end col-->
                    <div class="col-md-6 col-xl-3">
                        <p
                            class="text-uppercase fw-medium text-muted text-truncate fs-sm d-flex align-items-center gap-2">
                            <i class="ph-users-three fs-xl"></i> Customers</p>
                        <div class="p-3 border border-dashed rounded-2">
                            <h4 class="fw-semibold mb-3"><span class="counter-value"
                                    data-target="0">0</span>k </h4>
                            {{-- <div class="d-flex flex-wrap align-items-center gap-2">
                                <h5 class="text-success fs-xs mb-0">
                                    <i class="ri-arrow-right-up-line fs-sm align-middle"></i> +10.42 %
                                </h5>
                                <p class="text-muted mb-0">than last week</p>
                            </div> --}}
                        </div>
                    </div><!--end col-->
                </div><!--end row-->
            </div>
        </div>

        <div class="row">
            <div class="col-xxl-12">
                <div class="card">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card-header border-0 align-items-center d-flex">
                                <h4 class="card-title mb-0 flex-grow-1">Order Overview</h4>
                                <div>
                                    <button type="button" class="btn btn-subtle-secondary btn-sm">
                                        ALL
                                    </button>
                                    <button type="button" class="btn btn-subtle-secondary btn-sm">
                                        1M
                                    </button>
                                    <button type="button" class="btn btn-subtle-secondary btn-sm">
                                        6M
                                    </button>
                                    <button type="button" class="btn btn-subtle-primary btn-sm">
                                        1Y
                                    </button>
                                </div>
                            </div><!-- end card header -->
                            <div class="card-body">
                                <div class="w-100">
                                    <div id="chart-container"
                                        data-colors='["--tb-primary", "--tb-danger", "--tb-border-color"]'
                                        class="e-charts"></div>
                                </div>
                            </div><!-- end card body -->
                        </div>
                    </div>
                </div><!-- end card -->
                
            </div><!-- end col -->
          
        </div><!--end row-->

    

    </div>
    <!-- container-fluid -->
</div>
</x-admin-layout>

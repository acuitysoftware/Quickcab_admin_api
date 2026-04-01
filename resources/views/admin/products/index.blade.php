<x-admin-layout :title="$title">
<div class="page-content wrapper">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                            <li class="breadcrumb-item active">Products</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->


        <div id="productList">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-xxl">
                                    <div class="search-box">
                                        <input type="text" class="form-control search" placeholder="Search products, price etc...">
                                        <i class="ri-search-line search-icon"></i>
                                    </div>
                                </div><!--end col-->
                                
                                <div class="col-xxl-auto col-sm-6">
                                    <button type="button" class="btn btn-secondary w-md" onclick="filterData();"><i class="bi bi-funnel align-baseline me-1"></i> Filters</button>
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
                                <h5 class="card-title mb-0">Categories</h5>
                            </div>
                            <div class="flex-shrink-0">
                                <div class="d-flex flex-wrap align-items-start gap-2">
                                    <button class="btn btn-danger d-none" id="remove-actions" onClick="deleteMultiple()"><i class="ri-delete-bin-2-line"></i></button>
                                    <button type="button" class="btn btn-primary add-btn" data-bs-toggle="modal" data-bs-target="#showModal"><i class="bi bi-plus-circle align-baseline me-1"></i> Add Category</button>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="table-responsive">
                                <table class="table table-custom align-middle table-borderless table-nowrap">
                                    <thead>
                                        <tr>
                                            <th>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="option" id="checkAll">
                                                    <label class="form-check-label" for="checkAll"></label>
                                                </div>
                                            </th>
                                            <th class="sort cursor-pointer" data-sort="products">Products</th>
                                            <th class="sort cursor-pointer" data-sort="category">Category</th>
                                            <th class="sort cursor-pointer" data-sort="stock">Stock</th>
                                            <th class="sort cursor-pointer" data-sort="price">Price</th>
                                            <th class="sort cursor-pointer" data-sort="orders">Orders</th>
                                            <th class="sort cursor-pointer" data-sort="rating">Rating</th>
                                            <th class="sort cursor-pointer" data-sort="published">Published</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="list form-check-all">
                                        <tr>
                                            <td>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="chk_child">
                                                    <label class="form-check-label"></label>
                                                </div>
                                            </td>
                                            <td class="id" style="display:none;"><a href="javascript:void(0);" class="fw-medium link-primary">#TB01</a></td>
                                            <td class="products">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-xs bg-light rounded p-1 me-2">
                                                        <img src="assets/images/products/32/img-1.png" alt="" class="img-fluid d-block">
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0"><a href="apps-ecommerce-product-details.html" class="text-reset products">Branded T-Shirts</a></h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="discount d-none">Fashion</td>
                                            <td class="category">Fashion</td>
                                            <td class="stock">12</td>
                                            <td class="price">$215.00</td>
                                            <td class="orders">48</td>
                                            <td class="rating">
                                                <span class="badge bg-warning-subtle text-warning"><i class="bi bi-star-fill align-baseline me-1"></i> 4.9</span>
                                            </td>
                                            <td class="published">12 Oct, 2022</td>
                                            <td>
                                                <div class="dropdown position-static">
                                                    <button class="btn btn-subtle-secondary btn-sm btn-icon" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bi bi-three-dots-vertical"></i>
                                                    </button>

                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li><a class="dropdown-item" href="apps-ecommerce-product-details.html"><i class="ph-eye align-middle me-1"></i> View</a></li>
                                                        <li><a class="dropdown-item edit-item-btn" data-bs-toggle="modal" href="#showModal"><i class="ph-pencil align-middle me-1"></i> Edit</a></li>
                                                        <li><a class="dropdown-item remove-item-btn" data-bs-toggle="modal" href="#deleteRecordModal"><i class="ph-trash align-middle me-1"></i> Remove</a></li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div><!--end table-responsive-->

                            <div class="noresult" style="display: none">
                                <div class="text-center py-4">
                                    <div class="avatar-md mx-auto mb-4">
                                        <div class="avatar-title bg-light text-primary rounded-circle fs-4xl">
                                            <i class="bi bi-search"></i>
                                        </div>
                                    </div>
                                    <h5 class="mt-2">Sorry! No Result Found</h5>
                                    <p class="text-muted mb-0">We've searched more than 150+ products We did not find any products for you search.</p>
                                </div>
                            </div>
                            <!-- end noresult -->

                            <div class="row mb-4 align-items-center" id="pagination-element">
                                <div class="col-sm">
                                    <div class="text-muted text-center text-sm-start">
                                        Showing <span class="fw-semibold">10</span> of <span class="fw-semibold">35</span> Results
                                    </div>
                                </div>

                                <div class="col-sm-auto mt-3 mt-sm-0">
                                    <div class="pagination-wrap hstack gap-2 justify-content-center">
                                        <a class="page-item pagination-prev disabled" href="#">
                                            <i class="mdi mdi-chevron-left align-middle"></i>
                                        </a>
                                        <ul class="pagination listjs-pagination mb-0"></ul>
                                        <a class="page-item pagination-next" href="#">
                                            <i class="mdi mdi-chevron-right align-middle"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <!-- end pagination-element -->
                        </div>
                    </div><!--end card-->
                </div><!--end col-->
            </div><!--end row-->
        </div>
    </div>
    <!-- container-fluid -->
</div>
</x-admin-layou

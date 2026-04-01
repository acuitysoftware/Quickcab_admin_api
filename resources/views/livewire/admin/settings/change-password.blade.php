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
                                    <div class="col-lg-6 col-sm-6 col-12">
                                        <div class="mb-3 add-product">
                                            <x-admin.label value="Old Password" required />
                                            <x-admin.input type="password" wire:model="old_password" />
                                            <x-admin.input-error for="old_password" />
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-6 col-12">
                                        <div class="mb-3 add-product">
                                            <x-admin.label value="New Password" required />
                                            <x-admin.input type="password" wire:model="password" />
                                            <x-admin.input-error for="password" />
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-6 col-12">
                                        <div class="mb-3 add-product">
                                            <x-admin.label value="Confirm Password" required />
                                            <x-admin.input type="password" wire:model="password_confirmation" />
                                            <x-admin.input-error for="password_confirmation" />
                                        </div>
                                    </div>
                                    



                                </div>


                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>
        <div class="col-lg-12">
            <div class="btn-addproduct mb-4">
                <x-admin.cancel-button name="Cancel" href="{{ @$cancel_url }}"></x-admin.cancel-button>
                <x-admin.button name="Save" target="saveOrUpdate"></x-admin.button>
            </div>
        </div>
    </form>
    <!-- /add -->
</div>



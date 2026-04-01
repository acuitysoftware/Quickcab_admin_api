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
                                    <div class="col-lg-12 col-sm-6 col-12">
                                        <div class="mb-3 add-product">
                                            <x-admin.label value="Page Name" required />
                                            <x-admin.input wire:model="name" disabled/>
                                            <x-admin.input-error for="name" />
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-6 col-sm-6 col-12">
                                        <div class="mb-3 add-product">
                                            <x-admin.label value="Title" required />
                                            <x-admin.textarea rows="3" wire:model="title" />
                                            <x-admin.input-error for="title" />
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-6 col-12">
                                        <div class="mb-3 add-product">
                                            <x-admin.label value="Description" required />
                                            <x-admin.textarea rows="3" wire:model="description" />
                                            <x-admin.input-error for="description" />
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-6 col-12">
                                        <div class="mb-3 add-product">
                                            <x-admin.label value="Keywords" required />
                                            <x-admin.textarea rows="3" wire:model="keywords" />
                                            <x-admin.input-error for="keywords" />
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
                <x-admin.cancel-button name="Cancel" href="{{ $cancel_url }}"></x-admin.cancel-button>
                <x-admin.button name="Save" target="saveOrUpdate"></x-admin.button>
            </div>
        </div>
    </form>
    <!-- /add -->
</div>


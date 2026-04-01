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
                                            <x-admin.label value="Licence No" required />
                                            <x-admin.input wire:model="licence_no" />
                                            <x-admin.input-error for="licence_no" />
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-6 col-12">
                                        <div class="mb-3 add-product">
                                            <x-admin.label value="Status" required />
                                            <select class="form-select" wire:model="active">
                                                @foreach ($statusList as $item)
                                                    <option value="{{ $item['value'] }}">{{ $item['text'] }}</option>
                                                @endforeach
                                            </select>
                                            <x-admin.input-error for="active" />
                                        </div>
                                    </div>
                                    
                                    

                                    <div class="col-lg-4 col-sm-6 col-12">
                                        <div class="mb-3 add-product">
                                            <x-admin.label value="License Front Image" required />
                                            <x-admin.filepond wire:model="licence_front_image" allowImagePreview
                                                imagePreviewMaxHeight="50" allowFileTypeValidation
                                                acceptedFileTypes="['image/*']" allowFileSizeValidation
                                                maxFileSize="10mb" />
                                            <x-admin.input-error for="licence_front_image" />
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-sm-6 col-12">
                                        <div class="mb-3 add-product ">
                                            @if ($driving_licence->licence_front_image)
                                                <div class="add-choosen">
                                                    <div class="phone-img">
                                                        <img
                                                            src="{{ url('storage/app/public/' . $driving_licence->licence_front_image) }}" style="height: 130px; width=100px;"/>

                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-lg-4 col-sm-6 col-12">
                                        <div class="mb-3 add-product">
                                            <x-admin.label value="License Back Image" required />
                                            <x-admin.filepond wire:model="licence_back_image" allowImagePreview
                                                imagePreviewMaxHeight="50" allowFileTypeValidation
                                                acceptedFileTypes="['image/*']" allowFileSizeValidation
                                                maxFileSize="10mb" />
                                            <x-admin.input-error for="licence_back_image" />
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-sm-6 col-12">
                                        <div class="mb-3 add-product ">
                                            @if ($driving_licence->licence_back_image)
                                                <div class="add-choosen">
                                                    <div class="phone-img">
                                                        <img
                                                            src="{{ url('storage/app/public/' . $driving_licence->licence_back_image) }}"  style="height: 130px; width=100px;"/>

                                                    </div>
                                                </div>
                                            @endif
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

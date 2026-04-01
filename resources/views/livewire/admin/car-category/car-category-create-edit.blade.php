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
                                            <x-admin.label value="Name" required />
                                            <x-admin.input wire:model="name" />
                                            <x-admin.input-error for="name" />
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
                                    <div class="col-lg-12 col-sm-6 col-12">
                                        <div class="mb-3 add-product">
                                            <x-admin.label value="Description" required />
                                            <x-admin.textarea rows="5" wire:model="description" />
                                            <x-admin.input-error for="description" />
                                        </div>
                                    </div>
                                    <div class="row">


                                        <div class="col-lg-4 col-sm-6 col-12">
                                            <div class="mb-3 add-product">
                                                <x-admin.label value="Image" required />
                                                <x-admin.filepond wire:model="image" allowImagePreview
                                                    imagePreviewMaxHeight="50" allowFileTypeValidation
                                                    acceptedFileTypes="['image/*']" allowFileSizeValidation
                                                    maxFileSize="10mb" />
                                                <x-admin.input-error for="image" />
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-sm-6 col-12">
                                            <div class="mb-3 add-product ">
                                                @if ($car_category->image)
                                                    <div class="add-choosen">
                                                        <div class="phone-img" id="imagePreview">
                                                            <img
                                                                src="{{ url('storage/app/public/' . $car_category->image) }}" />

                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-sm-6 col-12">
                                            <div class="mb-3 add-product">
                                                <x-admin.label value="Slide Image" required />
                                                <x-admin.filepond wire:model="slider_image" allowImagePreview
                                                    imagePreviewMaxHeight="50" allowFileTypeValidation
                                                    acceptedFileTypes="['image/*']" allowFileSizeValidation
                                                    maxFileSize="10mb" />
                                                <x-admin.input-error for="slider_image" />
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-sm-6 col-12">
                                            <div class="mb-3 add-product ">
                                                @if ($car_category->slider_image)
                                                    <div class="add-choosen">
                                                        <div class="phone-img">
                                                            <img
                                                                src="{{ url('storage/app/public/' . $car_category->slider_image) }}" />

                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12 mb-3">
                                        <a href="javascript:void(0);" class="btn btn-secondary"
                                            wire:click.prevent="addMore()"><svg xmlns="http://www.w3.org/2000/svg"
                                                width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" class="feather feather-plus-circle me-2">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <line x1="12" y1="8" x2="12" y2="16">
                                                </line>
                                                <line x1="8" y1="12" x2="16" y2="12">
                                                </line>
                                            </svg>Add Price</a>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="modal-body-table search-modal-header">
                                            <div class="table-responsive">
                                                <table class="table  datanew">
                                                    <thead>
                                                        <tr>
                                                            <th>Base Price</th>
                                                            <th>Price/KM</th>
                                                            <th>Start time</th>
                                                            <th>End time</th>
                                                            <th class="text-center no-sort">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                            $countItem = 0;
                                                        @endphp
                                                        @foreach ($timeList as $key => $itemList)
                                                            @php
                                                                $countItem += 1;
                                                            @endphp
                                                            @if ($itemList['deleted'] == false)
                                                                <tr>
                                                                    <td>
                                                                        <x-admin.input-number maxlength="4"
                                                                            wire:model="timeList.{{ $key }}.base_price" />
                                                                        <x-admin.input-error
                                                                            for="timeList.{{ $key }}.base_price" />
                                                                    </td>
                                                                    <td>
                                                                        <x-admin.input-number maxlength="4"
                                                                            wire:model="timeList.{{ $key }}.price_per_km" />
                                                                        <x-admin.input-error
                                                                            for="timeList.{{ $key }}.price_per_km" />
                                                                    </td>
                                                                    <td>
                                                                        <x-admin.input type="time"
                                                                            wire:model="timeList.{{ $key }}.start_time" />
                                                                        <x-admin.input-error
                                                                            for="timeList.{{ $key }}.start_time" />
                                                                    </td>
                                                                    <td>
                                                                        <x-admin.input type="time"
                                                                            wire:model="timeList.{{ $key }}.end_time" />
                                                                        <x-admin.input-error
                                                                            for="timeList.{{ $key }}.end_time" />
                                                                    </td>
                                                                    <td
                                                                        class="child-div action-table-data justify-content-center">
                                                                        <div class="edit-delete-action">
                                                                            <a class="barcode-delete-icon"
                                                                                href="javascript:void(0);"
                                                                                @if ($key != '0') wire:click.prevent="deleteData({{ $key }})" @endif>
                                                                                <i class="fa-regular fa-trash-can"></i>
                                                                            </a>

                                                                        </div>

                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        @endforeach

                                                    </tbody>
                                                </table>
                                            </div>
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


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
                                            <x-admin.label value="Car Type" required />
                                            <select class="form-select" wire:model="car_category_id" {{$isEdit?'disabled':''}} >
                                                <option value="">Select Car Type</option>
                                                @foreach ($categories as $item)
                                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                                @endforeach
                                            </select>
                                            <x-admin.input-error for="car_category_id" />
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
                                            </svg>Add Model</a>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="modal-body-table search-modal-header">
                                            <div class="table-responsive">
                                                <table class="table  datanew">
                                                    <thead>
                                                        <tr>
                                                            <th width="30%">Model Name</th>
                                                            <th width="20%">Sub Category</th>
                                                            <th  width="30%">Image</th>
                                                            {{-- <th  width="10%"></th>
                                                            <th  width="20%">Status</th> --}}
                                                            <th  width="20%" class="text-center no-sort">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                            $countItem = 0;
                                                        @endphp
                                                        @foreach ($models as $key => $itemList)
                                                            @php
                                                                $countItem += 1;
                                                            @endphp
                                                            @if ($itemList['deleted'] == false)
                                                                <tr>
                                                                    <td>
                                                                        <x-admin.input
                                                                            wire:model="models.{{ $key }}.model_name" placeholder="Model"/>
                                                                        <x-admin.input-error
                                                                            for="models.{{ $key }}.model_name" />
                                                                    </td>
                                                                     <td>
                                                                        <select class="form-select" wire:model="models.{{ $key }}.sub_category_id">
                                                                             <option value="">Select Sub Category</option>
                                                                            @foreach ($sub_categories as $item)
                                                                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                        <x-admin.input-error
                                                                            for="models.{{ $key }}.sub_category_id" />
                                                                    </td>
                                                                    <td>
                                                                        <x-admin.filepond wire:model="models.{{ $key }}.file_name" allowImagePreview
                                                                            imagePreviewMaxHeight="50" allowFileTypeValidation
                                                                            acceptedFileTypes="['image/*']" allowFileSizeValidation
                                                                            maxFileSize="10mb" />
                                                                            
                                                                            <x-admin.input-error for="models.{{ $key }}.file_name" />
                                                                      
                                                                    </td>
                                                                   
                                                                    <td>
                                                                        @if (isset($itemList['file_name']))
                                                                                <div class="add-choosen">
                                                                                    <div class="phone-img" id="imagePreview">
                                                                                        <img
                                                                                            src="{{ $itemList['image_path'] }}" />

                                                                                    </div>
                                                                                </div>
                                                                            @endif
                                                                    </td>
                                                                    
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <x-admin.input
                                                                            wire:model="models.{{ $key }}.description" placeholder="Description"/>
                                                                        <x-admin.input-error
                                                                            for="models.{{ $key }}.description" />
                                                                    </td>
                                                                     <td>
                                                                        
                                                                    </td>
                                                                    <td>
                                                                        <select class="form-select" wire:model="models.{{ $key }}.active">
                                                                           
                                                                            @foreach ($statusList as $statusData)
                                                                                <option value="{{ $statusData['value'] }}">{{ $statusData['text'] }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                        <x-admin.input-error
                                                                            for="models.{{ $key }}.active" />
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

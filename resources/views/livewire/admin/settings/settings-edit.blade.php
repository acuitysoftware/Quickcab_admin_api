<!-- /add -->
<div>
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


                            <ul class="nav nav-tabs nav-bordered mb-3 event-main-tab">
                                <li class="nav-item" wire:key="tab-1">
                                    <a class="nav-link {{ $current_active_tab == 1 ? 'active' : '' }}"
                                        wire:click="changeTab(1);">
                                        <i class="mdi mdi-home-variant d-md-none d-block"></i>
                                        <span class="d-none d-md-block">Home</span>
                                    </a>
                                </li>
                                <li class="nav-item" wire:key="tab-2">
                                    <a class="nav-link {{ $current_active_tab == 2 ? 'active' : '' }}"
                                        @if ($isEdit == true) wire:click="changeTab(2);" @endif>
                                        <i class="mdi mdi-account-circle d-md-none d-block"></i>
                                        <span class="d-none d-md-block">Contact</span>
                                    </a>
                                </li>
                                <li class="nav-item" wire:key="tab-3">
                                    <a class="nav-link {{ $current_active_tab == 3 ? 'active' : '' }}"
                                        @if ($isEdit == true) wire:click="changeTab(3);" @endif>
                                        <i class="mdi mdi-calculator d-md-none d-block"></i>
                                        <span class="d-none d-md-block">Social Link</span>
                                    </a>
                                </li>
                                <li class="nav-item" wire:key="tab-4">
                                    <a class="nav-link {{ $current_active_tab == 4 ? 'active' : '' }}"
                                        @if ($isEdit == true) wire:click="changeTab(4);" @endif>
                                        <i class="mdi mdi-image-outline d-md-none d-block"></i>
                                        <span class="d-none d-md-block">Social Cover Image</span>
                                    </a>
                                </li>

                            </ul>

                            <div class="tab-content">

                                <div class="tab-pane {{ $current_active_tab == 1 ? 'active' : '' }}" wire:key="tab-1">
                                    <form wire:submit.prevent="saveTab1">
                                        <div class="row">
                                            <div class="col-lg-6 col-sm-6 col-12">
                                                <div class="mb-3 add-product">
                                                    <x-admin.label value="Site Title" required />
                                                    <x-admin.input wire:model="site_title" />
                                                    <x-admin.input-error for="site_title" />
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-sm-6 col-12">
                                                <div class="mb-3 add-product">
                                                    <x-admin.label value="Site Link" required />
                                                    <x-admin.input wire:model="site_link" />
                                                    <x-admin.input-error for="site_link" />
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-sm-6 col-12">
                                                <div class="mb-3 add-product">
                                                    <x-admin.label value="Email" required />
                                                    <x-admin.input wire:model="email" />
                                                    <x-admin.input-error for="email" />
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-sm-6 col-12">
                                                <div class="mb-3 add-product">
                                                    <x-admin.label value="Contact for SMS" required />
                                                    <x-admin.input-number maxlength="10" wire:model="phone" />
                                                    <x-admin.input-error for="phone" />
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-sm-6 col-12">
                                                <div class="mb-3 add-product">
                                                    <x-admin.label value="First Trip Discount (in Percentage)" required />
                                                    <x-admin.input-number maxlength="10" wire:model="first_trip_discount" />
                                                    <x-admin.input-error for="first_trip_discount" />
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-sm-6 col-12">
                                                <div class="mb-3 add-product">
                                                    <x-admin.label value="Waiting Time Cost (Per Minute)" required />
                                                    <x-admin.input-number maxlength="10" wire:model="waiting_time_cost" />
                                                    <x-admin.input-error for="waiting_time_cost" />
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-sm-6 col-12">
                                                <div class="mb-3 add-product">
                                                    <x-admin.label value="Buffer Time (in Minutes)" required />
                                                    <x-admin.input-number maxlength="10" wire:model="buffer_time" />
                                                    <x-admin.input-error for="buffer_time" />
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-sm-6 col-12">
                                                <div class="mb-3 add-product">
                                                    <x-admin.label value="Ride Commission(in Percentage)" required />
                                                    <x-admin.input-number maxlength="10" wire:model="commission_percentage" />
                                                    <x-admin.input-error for="commission_percentage" />
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-sm-6 col-12">
                                                <div class="mb-3 add-product">
                                                    <x-admin.label value="User App Version" required />
                                                    <x-admin.input wire:model="user_app_version" />
                                                    <x-admin.input-error for="user_app_version" />
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-sm-6 col-12">
                                                <div class="mb-3 add-product">
                                                    <x-admin.label value="Driver App Version" required />
                                                    <x-admin.input wire:model="driver_app_version" />
                                                    <x-admin.input-error for="driver_app_version" />
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-sm-6 col-12">
                                                <div class="mb-3 add-product">
                                                    <x-admin.label value="Site Slogan" required />
                                                    <x-admin.input wire:model="about_text" />
                                                    <x-admin.input-error for="about_text" />
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-sm-6 col-12">
                                                <div class="mb-3 add-product">
                                                    <x-admin.label value="Copy Right Link" required />
                                                    <x-admin.input wire:model="copy_right_text" />
                                                    <x-admin.input-error for="copy_right_text" />
                                                </div>
                                            </div>

                                            <div class="col-lg-4 col-sm-6 col-12">
                                                <div class="mb-3 add-product">
                                                    <x-admin.label value="Logo" required />
                                                    <x-admin.filepond wire:model="logo" allowImagePreview
                                                        imagePreviewMaxHeight="50" allowFileTypeValidation
                                                        acceptedFileTypes="['image/*']" allowFileSizeValidation
                                                        maxFileSize="10mb" />
                                                    <x-admin.input-error for="logo" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-sm-6 col-12">
                                                <div class="mb-3 add-product ">
                                                    <div class="add-choosen">
                                                        <div class="phone-img">
                                                            <img src="{{ $setting->logo_path }}"
                                                                style="height: 130px; width=100px;" />

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-sm-6 col-12">
                                            </div>
                                            <div class="col-lg-6 col-sm-6 col-12">
                                                <div class="btn-addproduct mb-4">
                                                    <x-admin.button name="Next" target="saveTab1"></x-admin.button>
                                                </div>
                                            </div>


                                        </div>
                                    </form>

                                </div>


                                <div class="tab-pane {{ $current_active_tab == 2 ? 'active' : '' }}">
                                    <form wire:submit.prevent="saveTab2">
                                        <div class="row">
                                            <div class="col-lg-6 col-sm-6 col-12">
                                                <div class="mb-3 add-product">
                                                    <x-admin.label value="Contact No" required />
                                                    <x-admin.input-number maxlength="10" wire:model="phone" />
                                                    <x-admin.input-error for="phone" />
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-sm-6 col-12">
                                                <div class="mb-3 add-product">
                                                    <x-admin.label value="Second Contact No" required />
                                                    <x-admin.input-number maxlength="10" wire:model="phone_2" />
                                                    <x-admin.input-error for="phone_2" />
                                                </div>
                                            </div>

                                            <div class="col-lg-12">
                                                <div class="btn-addproduct mb-4">
                                                    <x-admin.button name="Next" target="saveTab2"></x-admin.button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="tab-pane {{ $current_active_tab == 3 ? 'active' : '' }}">
                                    <form wire:submit.prevent="saveTab3">
                                        <div class="row">
                                            <div class="col-lg-6 col-sm-6 col-12">
                                                <div class="mb-3 add-product">
                                                    <x-admin.label value="Facebook" required />
                                                    <x-admin.input type="url" wire:model="facebook_link" />
                                                    <x-admin.input-error for="facebook_link" />
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-sm-6 col-12">
                                                <div class="mb-3 add-product">
                                                    <x-admin.label value="Twitter" required />
                                                    <x-admin.input type="url" wire:model="twitter_link" />
                                                    <x-admin.input-error for="twitter_link" />
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-sm-6 col-12">
                                                <div class="mb-3 add-product">
                                                    <x-admin.label value="Instagram" required />
                                                    <x-admin.input type="url" wire:model="instagram_link" />
                                                    <x-admin.input-error for="instagram_link" />
                                                </div>
                                            </div>


                                            <div class="col-lg-12">
                                                <div class="btn-addproduct mb-4">
                                                    <x-admin.button name="Next" target="saveTab3"></x-admin.button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="tab-pane {{ $current_active_tab == 4 ? 'active' : '' }}">
                                    <form wire:submit.prevent="saveTab4">
                                        <div class="row">
                                            <div class="col-lg-4 col-sm-6 col-12">
                                                <div class="mb-3 add-product">
                                                    <x-admin.label value="Cover Image" required />
                                                    <x-admin.filepond wire:model="cover_image" allowImagePreview
                                                        imagePreviewMaxHeight="50" allowFileTypeValidation
                                                        acceptedFileTypes="['image/*']" allowFileSizeValidation
                                                        maxFileSize="10mb" />
                                                    <x-admin.input-error for="cover_image" />
                                                </div>
                                            </div>
                                            @if ($setting->cover_image)
                                                <div class="col-lg-2 col-sm-6 col-12">
                                                    <div class="mb-3 add-product ">
                                                        <div class="add-choosen">
                                                            <div class="phone-img">
                                                                <img src="{{ $setting->cover_image_path }}"
                                                                    style="height: 130px; width=100px;" />

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                            <div class="col-lg-12">
                                                <div class="btn-addproduct mb-4">
                                                    <x-admin.button name="Next" target="saveTab4"></x-admin.button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>





                            </div>


                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div>

    <!-- /add -->
</div>





<form wire:submit.prevent="saveOrUpdate">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">

                        <x-admin.form-group>
                            <x-admin.label value="Name" required />
                            <x-admin.input placeholder="Enter Name" wire:model.defer="name" />
                            <x-admin.input-error for="name" />
                        </x-admin.form-group>

                        <x-admin.form-group>
                            <x-admin.label value="Model No" required />
                            <x-admin.input placeholder="Enter Model No" wire:model.defer="model_no" />
                            <x-admin.input-error for="model_no" />
                        </x-admin.form-group>
                        <x-admin.form-group>
                            <x-admin.label value="Seat Capacity" required />
                            <x-admin.input placeholder="Enter Seat Capacity" wire:model.defer="seat_capacity" />
                            <x-admin.input-error for="seat_capacity" />
                        </x-admin.form-group>
                        <x-admin.form-group>
                            <x-admin.label value="Luggage Capacity" required />
                            <x-admin.input placeholder="Enter Luggage Capacity" wire:model.defer="luggage_capacity" />
                            <x-admin.input-error for="luggage_capacity" />
                        </x-admin.form-group>

                        <x-admin.form-group>
                            <x-admin.label value="charge/Per KM (in AUD)" required />
                            <x-admin.input placeholder="Enter charge/Per KM (in AUD)"
                                wire:model.defer="charge_per_km" />
                            <x-admin.input-error for="charge_per_km" />
                        </x-admin.form-group>

                        <x-admin.form-group>
                            <x-admin.label value="Luggage Charge (in AUD)" required />
                            <x-admin.input placeholder="Enter Luggage Charge (in AUD)"
                                wire:model.defer="luggage_charge" />
                            <x-admin.input-error for="luggage_charge" />
                        </x-admin.form-group>

                        <x-admin.form-group>
                            <x-admin.label value="Additional Charge (in AUD)" />
                            <x-admin.input placeholder="Enter Additional Charge (in AUD)"
                                wire:model.defer="additional_charge" />
                            <x-admin.input-error for="additional_charge" />
                        </x-admin.form-group>

                        <x-admin.form-group>
                            <x-admin.label value="Status" required />
                            <x-admin.dropdown wire:model.defer="active" placeHolderText="Please select one"
                                autocomplete="off">
                                @foreach ($statusList as $status)
                                    <x-admin.dropdown-item :value="$status['value']" :text="$status['text']" />
                                @endforeach
                            </x-admin.dropdown>
                            <x-admin.input-error for="active" />
                        </x-admin.form-group>


                        <x-admin.form-group>
                            <x-admin.label value="Image" required />
                            <x-admin.filepond wire:model="image" allowImagePreview imagePreviewMaxHeight="50"
                                allowFileTypeValidation acceptedFileTypes="['image/*']" allowFileSizeValidation
                                maxFileSize="10mb" />
                            <x-admin.input-error for="image" />

                            @if ($isEdit)
                                @if ($car->image)
                                    <img src="{{ url('storage/app/public/' . $car->image) }}"
                                        style="width: 100px; height:100px;" alt="" />
                                @endif
                            @endif
                        </x-admin.form-group>



                    </div>

                </div><!--end col-->
            </div><!--end row-->
        </div>
    </div>

    <div class="hstack gap-2 justify-content-end mb-3">
        <a href="{{ route('cars.index') }}" class="btn btn-danger"><i class="ph-x align-middle"></i> Cancel</a>
        <x-admin.button name="Submit"  target="saveOrUpdate"></x-admin.button>
    </div>
</form>




@push('scripts')
    <script></script>
@endpush

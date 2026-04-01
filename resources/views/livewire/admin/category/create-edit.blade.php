<div >


    <form wire:submit.prevent="saveOrUpdate">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">

                            <x-admin.form-group>
                                    <x-admin.label value="Name" required/>
                                    <x-admin.input placeholder="Enter Name" wire:model.defer="name"/>
                                    <x-admin.input-error for="name" />
                            </x-admin.form-group>

                            <x-admin.form-group>
                                <x-admin.label value="Status" required/>
                                <x-admin.dropdown  wire:model.defer="active" placeHolderText="Please select one" autocomplete="off" >
                                        @foreach ($statusList as $status)
                                            <x-admin.dropdown-item  :value="$status['value']" :text="$status['text']"/>                          
                                        @endforeach
                                </x-admin.dropdown>
                                <x-admin.input-error for="active" />
                            </x-admin.form-group>


                            <x-admin.form-group>
                                <x-admin.label value="Image" required/>
                                <x-admin.filepond wire:model="image"
                                allowImagePreview
                                imagePreviewMaxHeight="50"
                                allowFileTypeValidation
                                acceptedFileTypes="['image/*']"
                                allowFileSizeValidation
                                maxFileSize="10mb"/>
                                <x-admin.input-error for="image" />

                                @if($isEdit)
                                    @if($category->image)
                                    <img src="{{url('storage/app/public/'.$category->image) }}" style="width: 100px; height:100px;" alt=""  />
                                    
                                    @endif
                                @endif
                            </x-admin.form-group>

                        </div>

                    </div><!--end col-->
                </div><!--end row-->
            </div>
        </div>

        <div class="hstack gap-2 justify-content-end mb-3">
            <a href="{{route('categories.index')}}" class="btn btn-danger"><i class="ph-x align-middle"></i> Cancel</a>
            <x-admin.button name="Submit"  target="saveOrUpdate"></x-admin.button>
        </div>
    </form>

</div>
<!-- container-fluid -->

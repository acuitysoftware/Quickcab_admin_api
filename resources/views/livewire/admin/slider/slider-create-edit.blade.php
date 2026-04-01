<div >


    <form wire:submit.prevent="saveOrUpdate">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">

                            <x-admin.form-group>
                                <x-admin.label value="Banner text" required/>
                                <x-admin.textarea rows="5" placeholder="Enter Banner text" wire:model.defer="title"/>
                                <x-admin.input-error for="title" />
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
                                    <img src="{{$slider->image_path}}" style="width: 100px; height:100px;" alt=""  />
                                    
                                @endif
                            </x-admin.form-group>

                          

                        </div>

                    </div><!--end col-->
                </div><!--end row-->
            </div>
        </div>

        <div class="hstack gap-2 justify-content-end mb-3">
            <a href="{{route('sliders.index')}}" class="btn btn-danger"><i class="ph-x align-middle"></i> Cancel</a>
            <x-admin.button name="Submit"  target="saveOrUpdate"></x-admin.button>
        </div>
    </form>

</div>
<!-- container-fluid -->

@push('scripts')
  <script>
        
  </script>

@endpush

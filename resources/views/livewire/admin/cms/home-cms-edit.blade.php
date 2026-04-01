<form wire:submit.prevent="saveOrUpdate">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">

                        <x-admin.form-group class="col-lg-12">
                            <x-admin.label value="Page Name" required />
                            <x-admin.input placeholder="Enter Name" wire:model.defer="page_name" readonly />
                            <x-admin.input-error for="page_name" />
                        </x-admin.form-group>

                        <x-admin.form-group>
                            <x-admin.label value="Image" required />
                            <x-admin.filepond wire:model="image_1" allowImagePreview imagePreviewMaxHeight="50"
                                allowFileTypeValidation acceptedFileTypes="['image/*']" allowFileSizeValidation
                                maxFileSize="10mb" />
                            <x-admin.input-error for="image_1" />

                            @if ($isEdit)
                                @if ($cms->image_1)
                                    <img src="{{ url('storage/app/public/' . $cms->image_1) }}"
                                        style="width: 100px; height:100px;" alt="" />
                                @endif
                            @endif
                        </x-admin.form-group>

                        <x-admin.form-group class="col-lg-12" wire:ignore>
                            <x-admin.label value="Description" required />
                            <textarea id="description" placeholder="Content" rows="12">{{ $cms->description }}</textarea>
                            <input type="hidden" wire.model="description">
                        </x-admin.form-group>
                        <x-admin.input-error for="description" />

                        
                        <x-admin.form-group>
                            <x-admin.label value="Content Title 1" required/>
                            <x-admin.textarea rows="5" placeholder="Content Title 1" wire:model.defer="title_2"/>
                            <x-admin.input-error for="title_2" />
                        </x-admin.form-group>

                        <x-admin.form-group>
                            <x-admin.label value="Content Details 1" required/>
                            <x-admin.textarea rows="5" placeholder="Content Details 1" wire:model.defer="description_2"/>
                            <x-admin.input-error for="description_2" />
                        </x-admin.form-group>
                        
                        <x-admin.form-group>
                            <x-admin.label value="Content Title 2" required/>
                            <x-admin.textarea rows="5" placeholder="Content Title 2" wire:model.defer="title_3"/>
                            <x-admin.input-error for="title_3" />
                        </x-admin.form-group>

                        <x-admin.form-group>
                            <x-admin.label value="Content Details 2" required/>
                            <x-admin.textarea rows="5" placeholder="Content Details 2" wire:model.defer="description_3"/>
                            <x-admin.input-error for="description_3" />
                        </x-admin.form-group>
                        
                        <x-admin.form-group>
                            <x-admin.label value="Content Title 3" required/>
                            <x-admin.textarea rows="5" placeholder="Content Title 3" wire:model.defer="title_4"/>
                            <x-admin.input-error for="title_4" />
                        </x-admin.form-group>

                        <x-admin.form-group>
                            <x-admin.label value="Content Details 3" required/>
                            <x-admin.textarea rows="5" placeholder="Content Details 3" wire:model.defer="description_4"/>
                            <x-admin.input-error for="description_4" />
                        </x-admin.form-group>

                    </div>

                </div><!--end col-->
            </div><!--end row-->
        </div>
    </div>

    <div class="hstack gap-2 justify-content-end mb-3">
        <a href="{{ route('cms.index') }}" class="btn btn-danger"><i class="ph-x align-middle"></i> Cancel</a>
        <x-admin.button name="Submit"  target="saveOrUpdate"></x-admin.button>
    </div>
</form>



@push('scripts')
    <script>
        var editor1 = CKEDITOR.replace('description', {
            versionCheck: false,
            filebrowserUploadUrl: "{{ route('upload', ['_token' => csrf_token()]) }}",
            filebrowserUploadMethod: 'form'
        });
        editor1.config.allowedContent = true;



        $('#submitBtn').click(function() {
            @this.set('description', editor1.getData());
        })
    </script>
@endpush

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
                                    <x-admin.form-group class="col-lg-12">
                                        <x-admin.label value="Page Name" required />
                                        <x-admin.input placeholder="Title" wire:model="page_name" disabled/>
                                        <x-admin.input-error for="page_name" />
                                </x-admin.form-group>
                                  
                                <div class="col-lg-12 col-sm-6 col-12" >
                                    <div class="mb-3 add-product"  wire:ignore>
                                        <x-admin.label value="Driver Terms & Policy" required />
                                        <textarea  id="description"  placeholder="Driver Terms & Policy" rows="12" >{{$cms->description}}</textarea>
                                    </div>
                                    <x-admin.input-error for="description" />
                                </div>

                                <div class="col-lg-12 col-sm-6 col-12" >
                                    <div class="mb-3 add-product"  wire:ignore>
                                        <x-admin.label value="User Terms & Policy" required />
                                        <textarea  id="description_2"  placeholder="User Terms & Policy" rows="12" >{{$cms->description_2}}</textarea>
                                    </div>
                                    <x-admin.input-error for="description_2" />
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

@push('scripts')
    <script>
         var editor1 = CKEDITOR.replace('description', {
            versionCheck: false,
            filebrowserUploadUrl: "{{ route('upload', ['_token' => csrf_token()]) }}",
            filebrowserUploadMethod: 'form'
        });
        editor1.config.allowedContent = true;
         var editor2 = CKEDITOR.replace('description_2', {
            versionCheck: false,
            filebrowserUploadUrl: "{{ route('upload', ['_token' => csrf_token()]) }}",
            filebrowserUploadMethod: 'form'
        });
        editor2.config.allowedContent = true;
        $('#submitBtn').click(function() {
            @this.set('description', editor1.getData());
            @this.set('description_2', editor2.getData());
        })
    </script>
@endpush
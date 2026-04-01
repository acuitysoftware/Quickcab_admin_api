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
                                            <x-admin.label value="Service Name" required />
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
                                    <div class="col-lg-12 col-sm-6 col-12"  wire:ignore>
                                        <div class="mb-3 add-product">
                                            <x-admin.label value="Service Description" required />
                                            <textarea  id="description"  placeholder="Content" rows="12" >{{$service->description}}</textarea>
                                        </div>
                                    </div>
                                    <x-admin.input-error for="description" />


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
                                            @if ($service->image)
                                                <div class="add-choosen">
                                                    <div class="phone-img" id="imagePreview">
                                                        <img
                                                            src="{{ url('storage/app/public/' . $service->image) }}" />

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
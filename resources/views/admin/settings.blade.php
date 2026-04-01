@extends('admin.layout.app')


@section('main')
<div class="content">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">  
                
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Basic Settings</li>
                    </ol>
                </div>


                <h4 class="page-title">Basic Settings</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    
    
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    

                    <form id="settingsForm" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Email ID</label>
                                <input type="email" class="form-control" placeholder="" name="email" value="{{old('email', $setting->email)}}">
                                <div class="error email"></div>
                            </div>        
                        </div> 

                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Phone No</label>
                                <input type="text" class="form-control" placeholder="" name="phone" onkeypress="return number_check(this,event);" value="{{old('phone', $setting->phone)}}"> 
                                <div class="error phone"></div>
                            </div>        
                        </div> 

                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <input type="text" class="form-control" placeholder="" name="address" value="{{old('address', $setting->address)}}">
                                <div class="error address"></div>
                            </div>        
                        </div> 
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">1 coin in Rs (₹) </label>
                                <input type="text" class="form-control" placeholder="" name="coin_to_inr" value="{{old('coin_to_inr', $setting->coin_to_inr)}}">
                                <div class="error coin_to_inr"></div>
                            </div>        
                        </div> 
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">About Text</label>
                                <textarea class="form-control" id="example-textarea" rows="5" name="about_text">{{old('about_text', $setting->about_text)}}</textarea>
                                <div class="error about_text"></div>
                            </div>        
                        </div> 
                        
                        

                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Logo</label>
                                <!-- File Upload -->
                                <div action="/" method="post" class="dropzone" id="myAwesomeDropzone" data-plugin="dropzone" data-previews-container="#file-previews"
                                data-upload-preview-template="#uploadPreviewTemplate">
                                    <div class="fallback">
                                        <input name="logo" type="file" accept="image/*"  />
                                    </div>

                                    <div class="dz-message needsclick">
                                        <i class="h1 text-muted dripicons-cloud-upload"></i>
                                        <h3>Drop files here or click to upload.</h3>                                                        
                                    </div>
                                </div>
                                <div class="error logo"></div>

                                <!-- Preview -->
                                <div class="dropzone-previews mt-3" id="file-previews"></div>

                                <!-- file preview template -->
                                <div id="uploadPreviewTemplate" @if(isset($setting->logo) == false) style="display: none;" @endif>
                                <div class="card mt-1 mb-0 shadow-none border">
                                    <div class="p-2">
                                        <div class="row align-items-center">
                                            <div class="col-auto">
                                                <img data-dz-thumbnail src="{{asset('storage/app/public/' . $setting->logo) }}" class="avatar-sm rounded bg-light" alt="">
                                            </div>
                                            {{-- <div class="col ps-0">
                                                <a href="javascript:void(0);" class="text-muted fw-bold" data-dz-name></a>
                                                <p class="mb-0" data-dz-size></p>
                                            </div>
                                            <div class="col-auto">
                                                <a href="" class="btn btn-link btn-lg text-muted" data-dz-remove>
                                                    <i class="dripicons-cross"></i>
                                                </a>
                                            </div> --}}
                                        </div>
                                    </div>
                                </div>
                                </div>
                            </div>        
                        </div> 


                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary"> Submit </button>
                        </div>        

                        
                    </div>
                </form>

                </div> <!-- end card-body -->
            </div> <!-- end card -->
        </div><!-- end col -->
    </div>















</div>
@endsection

@section('script')
<script type="text/javascript">
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).on('submit','#settingsForm', function(e) {
        e.preventDefault();
        var formData = new FormData(this);
            console.log(formData );
            $('div.error').html('');
            $.ajax({
                url: "{{route('admin.settings.update')}}",
                method: "post",
                data: formData ,
                dataType: "json",
                contentType: false,
                cache: false,
                processData: false,
                success: function (response) {
                    console.log('response');
                    console.log(response);
                    if(response.status == 0)
                    {
                        $.each(response.errors, function( key, value ) {
                            $('div.'+key).html(value);
                        });
                        
                    }
                    else if(response.status == 1){
                        toastr["success"](response.message);
                        location.reload();
                    }
                    else{
                        toastr["error"](response.message);
                    }
                }
            });
        });

    });


    
   </script>
@endsection

@extends('admin.layouts.app')
@section('title', 'Dashboard')


@section('content')
<div class="content-wrapper">
    <div class="content-inner">
        <div class="page-header page-header-light shadow">
            <div class="page-header-content d-lg-flex">
                <div class="d-flex">
                    <h4 class="page-title mb-0">
                        Dashboard - <span class="fw-normal">@if (isset($site_settings)) Update @else Add @endif Site Settings</span>
                    </h4>                    
                </div>
            </div>            
        </div>
        @if(session()->has('message'))
        <div class="alert alert-success fade in alert-dismissible show">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true" style="font-size:20px; color:#fff;">×</span>
            </button>
            {{ session()->get('message') }}
        </div>
        @elseif(session()->has('error'))
        <div class="alert alert-danger fade in alert-dismissible show">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true" style="font-size:20px; color:#fff;">×</span>
            </button>
            {{ session()->get('error') }}
        </div>
        @endif

        <div class="content">
            <div class="card">
                <div class="card-body">
                    <form method="post" action="{{route('admin.site-settings.store')}}" enctype="multipart/form-data">
                        @csrf

                        @if (isset($site_settings))
                            <input type="hidden" name="id" value="{{$site_settings->id}}">
                        @endif
                        <div class="card-body">                            
                            <div class="row">                                                                
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Select Website Image <span class="astrick">*</span> <small>(max 2MB)</small></label>
                                        <input type="file" class="form-control" name="image" accept="image/*">
                                        @error('image')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>

                                    @if (isset($site_settings))
                                        <img src="{{asset($site_settings->site_logo)}}" alt="SIMT" width="150" class="img-thumbnail">
                                    @endif
                                </div>  

                               
                                
                                <div class="col-lg-10">
                                    <div class="form-group">
                                        <label>Marquee Text <span class="astrick">*</span></label>                                 
                                        <textarea class="ckeditor form-control" rows="2" cols="30" name="marquee_text" placeholder="Page Scripts">{!! isset($site_settings) ? $site_settings->marquee_text : '' !!}</textarea>   
                                        @error('marquee_text')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                </div>  

                                 <div class="col-lg-2">
                                    <div class="form-group">
                                        <label for="show_marqueee">Show Marqee</label>
                                        <div class="form-check mt-2">                                            
                                            <input type="checkbox" name="show_marqueee" value="1" class="form-check-input"
                                                {{ isset($site_settings) && $site_settings->show_marqueee == 1 ? 'checked' : '' }}
                                            >                                                
                                            <label class="form-check-label">Active</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="id" value="@if(isset($blog)){{$blog->id}}@endif">
                            <div class="btn-wrap mt-3">
                                <button type="submit" class="btn btn-primary btn-block">{{isset($site_settings) ? 'Update' : 'Add'}}</button>
                            </div>
                        </div>
                    </form> 
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    $(document).ready(function(){
        var uploadUrl = "{{ route('admin.upload.image') }}";
        var csrfToken = "{{ csrf_token() }}";
        tinymce.init({
                // imagetools
                selector: '.ckeditor',
                relative_urls: false, // ✅ Prevents relative URLs
                remove_script_host: false, // ✅ Ensures full URLs are used
                convert_urls: true, // ✅ Converts all URLs to absolute
                plugins: 'lists link image imagetools code', // Add plugins you want (optional)
                toolbar: 'undo redo | styleselect | bold italic | alignleft aligncenter alignright | bullist numlist outdent indent | link image', // Customize toolbar (optional)
                images_upload_url: uploadUrl ,
                images_file_types: 'jpeg,jpg,png,gif,webp', // ✅ ADD THIS
                automatic_uploads: true,
                file_picker_types: 'image',
                images_upload_handler: function (blobInfo, success, failure) {
                    let formData = new FormData();
                    formData.append('file', blobInfo.blob(), blobInfo.filename());

                    fetch(uploadUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken, 
                            'Accept': 'application/json'
                        },
                        body: formData
                    })
                    .then(response => response.json())
                    .then(result => {
                        if (result.location) {
                            success(result.location); // ✅ Image URL returned from Laravel
                        } else {
                            failure('Image upload failed.');
                        }
                    }).catch(error => failure('Image upload failed: ' + error.message));
                },
                menubar: true, // Hide the menubar (optional)
                height: 200,
                setup: function (editor) {
                   
                    editor.on('focus', function (){
                        if (editor.getContent({format: 'text'}) === placeholder) {
                            editor.setContent('');
                        }
                    });
                    editor.on('blur', function(){
                        if (editor.getContent() === '') {
                            insertPlaceholder();
                        }
                    });
                    editor.on('change', function () {
                        editor.save();
                    });
                },
            });        
    })    
</script>

@endsection

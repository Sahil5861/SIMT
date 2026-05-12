@extends('admin.layouts.app')
@section('title', 'Social Links')


@section('content')
    <div class="content-wrapper">
        <div class="content-inner">
            <div class="page-header page-header-light shadow">
                <div class="page-header-content d-lg-flex">
                    <div class="d-flex">
                        <h4 class="page-title mb-0">
                            Dashboard - <span class="fw-normal">
                                @if (isset($social_links))
                                    Update
                                @else
                                    Add
                                @endif Social Links
                            </span>
                        </h4>
                    </div>
                </div>
            </div>


            <div class="content">
                @if (session()->has('message'))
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
                <div class="card">

                    <div class="card-body">
                        <form method="post" action="{{ route('admin.social.store') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
                                <div class="row">

                                    <!-- WhatsApp -->
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label for="whatsapp">WhatsApp Number*</label>
                                            <input type="tel" name="whatsapp" id="whatsapp"
                                                placeholder="Enter WhatsApp Number" class="form-control" maxlength="10"
                                                minlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                                required value="{{ isset($social_links) ? $social_links->whatsapp : '' }}">
                                        </div>
                                    </div>
                                    
                                    {{-- <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label for="facebook">Facebook</label>
                                            <input type="text" name="facebook" id="facebook"
                                                placeholder="Enter Facebook Link" class="form-control"
                                                value="{{ isset($social_links) ? $social_links->facebook : '' }}">
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label for="linkedin">LinkedIn</label>
                                            <input type="text" name="linkedin" id="linkedin"
                                                placeholder="Enter LinkedIn Link" class="form-control"
                                                value="{{ isset($social_links) ? $social_links->linkedin : '' }}">
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label for="twitter">Twitter</label>
                                            <input type="text" name="twitter" id="twitter"
                                                placeholder="Enter Twitter Link" class="form-control"
                                                value="{{ isset($social_links) ? $social_links->twitter : '' }}">
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label for="instagram">Instagram</label>
                                            <input type="text" name="instagram" id="instagram"
                                                placeholder="Enter Instagram Link" class="form-control"
                                                value="{{ isset($social_links) ? $social_links->instagram : '' }}">
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label for="youtube">YouTube</label>
                                            <input type="text" name="youtube" id="youtube"
                                                placeholder="Enter YouTube Link" class="form-control"
                                                value="{{ isset($social_links) ? $social_links->youtube : '' }}">
                                        </div>
                                    </div> --}}

                                </div>


                                <input type="hidden" name="id"
                                    value="@if (isset($social_links)) {{ $social_links->id }} @endif">
                                <div class="btn-wrap mt-3">
                                    <button type="submit"
                                        class="btn btn-primary btn-block">{{ isset($social_links) ? 'Update' : 'Add' }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>



    {{-- Lorem ipsum dolor sit amet consectetur adipisicing elit. Nulla magni quia blanditiis nostrum beatae porro pariatur, repudiandae expedita iste neque quas corrupti iure natus, quo perferendis? Reprehenderit ex maxime adipisci nihil fugit molestiae magni voluptatum sit at veniam explicabo architecto ipsa, corrupti quidem nisi sequi. --}}





    <script>
        $(document).ready(function() {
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
                images_upload_url: uploadUrl,
                images_file_types: 'jpeg,jpg,png,gif,webp', // ✅ ADD THIS
                automatic_uploads: true,
                file_picker_types: 'image',
                images_upload_handler: function(blobInfo, success, failure) {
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
                height: 800,
                setup: function(editor) {
                    var placeholder = 'Enter Your Text';

                    function insertPlaceholder() {
                        if (editor.getContent() === '') {
                            editor.setContent('<p style="color: #888;">' + placeholder + '</p>');
                        }
                    }
                    editor.on('init', function() {
                        insertPlaceholder();
                    });
                    editor.on('focus', function() {
                        if (editor.getContent({
                                format: 'text'
                            }) === placeholder) {
                            editor.setContent('');
                        }
                    });
                    editor.on('blur', function() {
                        if (editor.getContent() === '') {
                            insertPlaceholder();
                        }
                    });
                    editor.on('change', function() {
                        editor.save();
                    });
                },
            });
        })
    </script>

    <script>
        function generateSEO() {
            let title = $('#blog_title').val().trim(); // Get title and remove extra spaces
            console.log(title);

            let seo_url = $('#seo_url');

            if (title !== '') {
                let formattedTitle = title.replace(/\s+/g, '-').toLowerCase(); // Replace spaces with "_"
                seo_url.val(formattedTitle); // Set the value in the SEO URL field
            }
        }

        function addCategory(event) {
            event.preventDefault();
            let category_title = $('#category_title_add').val();

            let formData = new FormData(); // Use FormData object
            formData.append('category_title', category_title); // Append category title
            formData.append('_token', '{{ csrf_token() }}'); // Append CSRF token

            console.log(formData);

            console.log($.fn.modal.Constructor.VERSION);

            var modalElement = document.getElementById('addCategoryModal');
            var modalInstance = bootstrap.Modal.getInstance(modalElement);

            if (modalInstance) {
                modalInstance.hide();
            } else {
                console.log("Bootstrap modal instance not found! Trying alternative...");
                var modal = new bootstrap.Modal(modalElement);
                modal.hide();
            }



            return false;

            $.ajax({
                url: "{{ route('admin.blogs.category.store') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        alert("Category Added Successfully: " + response.category.title);
                        $('#addCategoryModal').modal('hide'); // Hide modal
                        $('.modal-backdrop').remove(); // Removes backdrop overlay
                        // $('#category_form').reset(); // Reset form

                        $('#category_title_add').val('');

                        // Optionally, append the new category to a dropdown or table
                        $('#blog_category').append(
                            `<option value="${response.category.id}">${response.category.title}</option>`);
                        $('#blog_category').selectpicker('refresh'); // Refresh select picker
                    } else {
                        alert("Something went wrong!");
                    }
                },
                error: function(xhr) {
                    alert("Error: " + xhr.responseJSON.message);
                }
            });
        }
    </script>

    <script>
        $('#author_id').on('change', function() {
            let selectedOption = $(this).find(':selected'); // Get the selected option
            let image = selectedOption.data('image'); // Get data-name from selected option
            let designation = selectedOption.data('designation'); // Get data-designation from selected option


            $('#author_designation').val(designation);

            $('#author_image').attr('src', `{{ asset('') }}${image}`);
            console.log(image, designation); // Check if values are correct
        });


        $(document).ready(function() {
            let selectedOption = $('#author_id').find(':selected'); // Get the selected option
            let image = selectedOption.data('image'); // Get data-name from selected option
            let designation = selectedOption.data('designation'); // Get data-designation from selected option


            $('#author_designation').val(designation);

            $('#author_image').attr('src', `{{ asset('') }}${image}`);
            console.log(image, designation); // Check if values are correct
        })
    </script>


@endsection

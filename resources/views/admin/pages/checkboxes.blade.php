@extends('admin.layouts.app')
@section('title', 'Check boxes')

@section('content')
<div class="content-wrapper">
    <div class="content-inner">
        <div class="page-header page-header-light shadow">
            <div class="page-header-content d-lg-flex">
                <div class="d-flex">
                    <h4 class="page-title mb-0">
                        Dashboard - <span class="fw-normal">Pages / Check Boxes</span>
                    </h4>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title" style="display: inline;">Manage Checkbox Content</h3>
                </div>

                <div class="card-body">
                    @if(session()->has('success'))
                        <div class="alert alert-success fade in alert-dismissible show">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true" style="font-size:20px; color:#fff;">×</span>
                            </button>
                            {{ session()->get('success') }}
                        </div>
                    @elseif(session()->has('error'))
                        <div class="alert alert-danger fade in alert-dismissible show">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true" style="font-size:20px; color:#fff;">×</span>
                            </button>
                            {{ session()->get('error') }}
                        </div>
                    @elseif(session()->has('message'))
                        <div class="alert alert-success fade in alert-dismissible show">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true" style="font-size:20px; color:#fff;">×</span>
                            </button>
                            {{ session()->get('message') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <strong>Please fix the following errors:</strong>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- <div class="alert alert-info">
                        You can use <code>{{ '{{CHECKBOX_NAME}}' }}</code> for the institute name
                        and <code>{{ '{{PRIVACY_POLICY_URL}}' }}</code> for the privacy policy link.
                    </div> --}}

                    {{-- <div class="alert alert-info">
                        You can use <code>@{{ CHECKBOX_NAME }}</code> for the institute name.
                    </div> --}}

                    <form action="{{ route('admin.pages.checkboxes-save') }}" method="POST">
                        @csrf

                        @foreach($checkboxDefaults as $key => $default)
                            @php
                                $item = $checkboxContents->get($key);
                                $title = old("checkboxes.$key.title", $item->title ?? $default['title']);
                                $content = old("checkboxes.$key.content", $item->content ?? $default['content']);
                                $isActive = old("checkboxes.$key.is_active", $item->is_active ?? 1);
                            @endphp

                            <div class="card mb-3">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <strong>{{ $default['title'] }}</strong>
                                    <div class="form-check">
                                        <input type="hidden" name="checkboxes[{{ $key }}][is_active]" value="0">
                                        <input type="checkbox" class="form-check-input" id="{{ $key }}_active"
                                            name="checkboxes[{{ $key }}][is_active]" value="1" {{ $isActive ? 'checked' : '' }}>
                                        <label class="form-check-label" for="{{ $key }}_active">Active</label>
                                    </div>
                                </div>

                                <div class="card-body">
                                    <div class="form-group">
                                        <label>Title*</label>
                                        <input type="text" name="checkboxes[{{ $key }}][title]" class="form-control" required value="{{ $title }}">
                                    </div>

                                    <div class="form-group">
                                        <label>Checkbox Content*</label>
                                        <textarea name="checkboxes[{{ $key }}][content]" class="form-control ckeditor" rows="5" required>{{ $content }}</textarea>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <button type="submit" class="btn btn-lg btn-primary">Save Checkbox Content</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(){
        tinymce.init({
            selector: '.ckeditor',
            menubar: false,
            height: 180,
            plugins: 'link code',
            toolbar: 'undo redo | bold italic | link | code',
            forced_root_block: false,
            setup: function (editor) {
                editor.on('change', function () {
                    editor.save();
                });
            }
        });
    });
</script>
@endsection

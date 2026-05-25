@php
    $slideId = $slide->id ?? '';
    $mediaType = old("slides.$index.media_type", $slide->media_type ?? 'image');
@endphp

<div class="card mb-3 home-banner-slide-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>Slide {{ is_numeric($index) ? ((int) $index + 1) : '' }}</strong>
        <button type="button" class="btn btn-sm btn-outline-danger remove-slide-btn">Remove</button>
    </div>

    <div class="card-body">
        <input type="hidden" name="slides[{{ $index }}][id]" value="{{ $slideId }}" class="slide-id-input">
        <input type="hidden" name="slides[{{ $index }}][delete]" value="0" class="slide-delete-input">

        <div class="row">
            <div class="col-lg-3">
                <div class="form-group">
                    <label>Media Type*</label>
                    <select name="slides[{{ $index }}][media_type]" class="form-control" required>
                        <option value="image" {{ $mediaType === 'image' ? 'selected' : '' }}>Image</option>
                        <option value="video" {{ $mediaType === 'video' ? 'selected' : '' }}>Video</option>
                    </select>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="form-group">
                    <label>Upload Media {{ $slide ? '(leave empty to keep existing)' : '*' }}</label>
                    <input type="file" name="slides[{{ $index }}][media]" class="form-control" accept="image/*,video/mp4,video/webm,video/ogg">
                </div>
            </div>

            <div class="col-lg-2">
                <div class="form-group">
                    <label>Order</label>
                    <input type="number" name="slides[{{ $index }}][order_number]" class="form-control" min="0"
                        value="{{ old("slides.$index.order_number", $slide->order_number ?? $index) }}">
                </div>
            </div>

            <div class="col-lg-2">
                <div class="form-group">
                    <label>Status</label>
                    <div class="form-check mt-2">
                        <input type="hidden" name="slides[{{ $index }}][is_active]" value="0">
                        <input type="checkbox" name="slides[{{ $index }}][is_active]" value="1" class="form-check-input"
                            {{ old("slides.$index.is_active", $slide->is_active ?? 1) ? 'checked' : '' }}>
                        <label class="form-check-label">Active</label>
                    </div>
                </div>
            </div>

            @if(!empty($slide->media_path))
                <div class="col-lg-12 mb-3">
                    <label class="d-block">Current Media</label>
                    @if($slide->media_type === 'video')
                        <video src="{{ asset($slide->media_path) }}" style="max-width:260px; max-height:120px;" controls muted></video>
                    @else
                        <img src="{{ asset($slide->media_path) }}" alt="Slide media" style="max-width:260px; max-height:120px; object-fit:contain;">
                    @endif
                </div>
            @endif

            <div class="col-lg-6">
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="slides[{{ $index }}][title]" class="form-control" placeholder="Banner title"
                        value="{{ old("slides.$index.title", $slide->title ?? '') }}">
                </div>
            </div>

            <div class="col-lg-6">
                <div class="form-group">
                    <label>Subtitle</label>
                    <input type="text" name="slides[{{ $index }}][subtitle]" class="form-control" placeholder="Small heading / subtitle"
                        value="{{ old("slides.$index.subtitle", $slide->subtitle ?? '') }}">
                </div>
            </div>

            <div class="col-lg-12">
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="slides[{{ $index }}][description]" class="form-control" rows="3" placeholder="Banner description">{{ old("slides.$index.description", $slide->description ?? '') }}</textarea>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="form-group">
                    <label>Button Text</label>
                    <input type="text" name="slides[{{ $index }}][button_text]" class="form-control" placeholder="Example: Apply Now"
                        value="{{ old("slides.$index.button_text", $slide->button_text ?? '') }}">
                </div>
            </div>

            <div class="col-lg-6">
                <div class="form-group">
                    <label>Button URL</label>
                    <input type="text" name="slides[{{ $index }}][button_url]" class="form-control" placeholder="https://... or /apply-now"
                        value="{{ old("slides.$index.button_url", $slide->button_url ?? '') }}">
                </div>
            </div>
        </div>
    </div>
</div>

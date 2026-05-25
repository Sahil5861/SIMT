@extends('admin.layouts.app')
@section('title', 'Pages Home')

@section('content')
<div class="content-wrapper">
    <div class="content-inner">
        <div class="page-header page-header-light shadow">
            <div class="page-header-content d-lg-flex">
                <div class="d-flex">
                    <h4 class="page-title mb-0">
                        Dashboard - <span class="fw-normal">Pages / Home Banner</span>
                    </h4>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Manage Home Banner Slides</h3>
                    <button type="button" class="btn btn-sm btn-success" id="add-slide-btn">Add Slide</button>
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

                    <div class="alert alert-info">
                        Use image slides for static banners and video slides for MP4/WebM/OGG. If no database slides are active, the frontend keeps its existing fallback banner.
                    </div>

                    <form action="{{ route('admin.pages.home-save') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div id="slides-wrapper">
                            @forelse($homeBannerSlides as $index => $slide)
                                @include('admin.pages.partials.home-banner-slide-form', [
                                    'slide' => $slide,
                                    'index' => $index,
                                ])
                            @empty
                                @include('admin.pages.partials.home-banner-slide-form', [
                                    'slide' => null,
                                    'index' => 0,
                                ])
                            @endforelse
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-lg btn-primary">Save Home Banner</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<template id="slide-template">
    @include('admin.pages.partials.home-banner-slide-form', [
        'slide' => null,
        'index' => '__INDEX__',
    ])
</template>

<script>
    (function () {
        var wrapper = document.getElementById('slides-wrapper');
        var addButton = document.getElementById('add-slide-btn');
        var template = document.getElementById('slide-template');
        var slideIndex = wrapper ? wrapper.querySelectorAll('.home-banner-slide-card').length : 0;

        if (!wrapper || !addButton || !template) {
            return;
        }

        addButton.addEventListener('click', function () {
            var html = template.innerHTML.replace(/__INDEX__/g, slideIndex);
            var holder = document.createElement('div');
            holder.innerHTML = html.trim();
            wrapper.appendChild(holder.firstElementChild);
            slideIndex++;
        });

        wrapper.addEventListener('click', function (event) {
            if (!event.target.classList.contains('remove-slide-btn')) {
                return;
            }

            var card = event.target.closest('.home-banner-slide-card');
            var deleteInput = card.querySelector('.slide-delete-input');
            var persistedInput = card.querySelector('.slide-id-input');

            if (persistedInput && persistedInput.value) {
                deleteInput.value = '1';
                card.style.display = 'none';
            } else {
                card.remove();
            }
        });
    })();
</script>
@endsection

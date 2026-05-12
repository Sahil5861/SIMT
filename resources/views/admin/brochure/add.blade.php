@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')
    <div class="content-wrapper">
        <div class="content-inner">
            <div class="page-header page-header-light shadow">
                <div class="page-header-content d-lg-flex  align-items-center justify-content-between">
                    <div class="d-flex">
                        <h4 class="page-title mb-0">
                            Dashboard - <span class="fw-normal">
                                @if (isset($blog))
                                    Update
                                @else
                                    Add
                                @endif Brochure
                            </span>
                        </h4>
                    </div>
                    <a href="{{ route('admin.brochures.index') }}" class="btn btn-md btn-primary">
                        <i class="fa fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            

            <div class="content">
                @if (session()->has('message'))
                    <div class="alert alert-success fade in alert-dismissible show">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true" style="font-size:20px; color:#333;">×</span>
                        </button>
                        {{ session()->get('message') }}
                    </div>
                @elseif(session()->has('error'))
                    <div class="alert alert-danger fade in alert-dismissible show">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true" style="font-size:20px; color:#333;">×</span>
                        </button>
                        {{ session()->get('error') }}
                    </div>
                @endif
                <div class="card">
                    
                    <div class="card-body">
                        <form method="post" action="{{ route('admin.brochures.store') }}" enctype="multipart/form-data">
                            @csrf

                            @if (isset($brochure))
                                <input type="hidden" name="id" value="{{ $brochure->id }}">
                            @endif
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label>Brochure Name <span class="astrick">*</span></label>
                                            <input type="text" class="form-control" name="name" id="name"
                                                value="@if (isset($brochure)) {{ $brochure->name }} @endif"
                                                placeholder="Enter Title" required>
                                            @error('title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>


                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="publish-date">Publish Date*</label>
                                            <input type="date" class="form-control" id="publish_date" name="publish_date"
                                                placeholder="Enter Publish Date" required
                                                value="{{ isset($brochure) ? $brochure->publish_date : '' }}">
                                            @error('seo_url')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label>Select Brochure File <span class="astrick">*</span></label>
                                            <input type="file" class="form-control" name="pdf_path">
                                            @error('image')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        @if (isset($brochure) && !empty($brochure->pdf_path))
                                            <div class="mt-2">

                                                <a href="{{ asset($brochure->pdf_path) }}" target="_blank"
                                                    class="btn btn-sm btn-info">

                                                    <i class="fa fa-file-pdf"></i> Preview PDF

                                                </a>

                                            </div>
                                        @endif
                                    </div>


                                </div>
                                <input type="hidden" name="id"
                                    value="@if (isset($brochure)) {{ $brochure->id }} @endif">
                                <div class="btn-wrap mt-3">
                                    <button type="submit"
                                        class="btn btn-primary btn-block">{{ isset($brochure) ? 'Update' : 'Add' }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection

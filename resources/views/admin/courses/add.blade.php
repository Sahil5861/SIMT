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
                                @endif Courses
                            </span>
                        </h4>
                    </div>
                    <a href="{{ route('admin.courses.index') }}" class="btn btn-md btn-primary">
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
                        <form method="post" action="{{ route('admin.courses.store') }}" enctype="multipart/form-data">
                            @csrf

                            @if (isset($course))
                                <input type="hidden" name="id" value="{{ $course->id }}">
                            @endif
                            <div class="card-body">
                                <div class="row">

                                    <!-- Course Name -->
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label>Course Name <span class="astrick">*</span></label>
                                            <input type="text" class="form-control" name="name" id="name"
                                                value="{{ isset($course) ? $course->name : old('name') }}"
                                                placeholder="Enter Course Name" required>

                                            @error('name')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Short Name -->
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label>Course Short Name <span class="astrick">*</span></label>
                                            <input type="text" class="form-control" name="short_name" id="short_name"
                                                value="{{ isset($course) ? $course->short_name : old('short_name') }}"
                                                placeholder="Enter Course Short Name" required>

                                            @error('short_name')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Short Description -->
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label>Short Description</label>
                                            <textarea class="form-control" name="short_description" rows="3" placeholder="Enter short description">{{ isset($course) ? $course->short_description : old('short_description') }}</textarea>

                                            @error('short_description')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Fees -->
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label>Fees Amount <span class="astrick">*</span></label>
                                            <input type="number" step="0.01" class="form-control" name="fees_amount"
                                                value="{{ isset($course) ? $course->fees_amount : old('fees_amount') }}"
                                                placeholder="Enter Fees Amount" required>

                                            @error('fees_amount')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Fees in words -->
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label>Amount in words <span class="astrick">*</span></label>
                                            <input type="text" step="0.01" class="form-control" name="amount_in_words"
                                                value="{{ isset($course) ? $course->amount_in_words : old('amount_in_words') }}"
                                                placeholder="Enter Fees in words" required>

                                            @error('amount_in_words')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Status -->
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label>Status</label>
                                            <select class="form-control" name="status">
                                                <option value="1"
                                                    {{ isset($course) && $course->status == 1 ? 'selected' : '' }}>Active
                                                </option>
                                                <option value="0"
                                                    {{ isset($course) && $course->status == 0 ? 'selected' : '' }}>
                                                    Inactive</option>
                                            </select>
                                        </div>
                                    </div>

                                </div>

                                <!-- Hidden ID -->
                                <input type="hidden" name="id" value="{{ isset($course) ? $course->id : '' }}">

                                <!-- Submit -->
                                <div class="btn-wrap mt-3">
                                    <button type="submit" class="btn btn-primary btn-block">
                                        {{ isset($course) ? 'Update' : 'Add' }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection

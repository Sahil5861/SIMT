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
                                @endif Contact
                            </span>
                        </h4>
                    </div>
                    <a href="{{ route('admin.college-contacts.index') }}" class="btn btn-md btn-primary">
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
                        <form method="post" action="{{ route('admin.college-contacts.store') }}" enctype="multipart/form-data">
                            @csrf

                            @if (isset($college_contact))
                                <input type="hidden" name="id" value="{{ $college_contact->id }}">
                            @endif
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label>Contact Number <span class="astrick">*</span></label>
                                            <input type="text" class="form-control" name="contact_number" id="contact_number"
                                                value="@if (isset($college_contact)) {{ $college_contact->contact_number}} @endif"
                                                maxlength="10"
                                                oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                                placeholder="Contact Number" required>
                                            @error('title')
                                                <span class="text-danger">{{ $message }}</span>
                                         contact   @enderror
                                        </div>
                                    </div>
                                </div>                                
                                <div class="btn-wrap mt-3">
                                    <button type="submit"
                                        class="btn btn-primary btn-block">{{ isset($college_contact) ? 'Update' : 'Add' }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

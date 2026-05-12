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

@endsection

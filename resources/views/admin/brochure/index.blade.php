@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="content-wrapper">
    <div class="content-inner">
        <div class="page-header page-header-light shadow">
            <div class="page-header-content d-lg-flex">
                <div class="d-flex">
                    <h4 class="page-title mb-0">
                        Dashboard - <span class="fw-normal">Brochures List</span>
                    </h4>                    
                </div>
            </div>            
        </div>

        <div class="content">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title" style="display: inline;">Brochures List</h3>

                    @if (count($brochures) == 0)                        
                        <a href="{{route('admin.brochures.create')}}" class="btn btn-sm btn-primary" style="float: right;">+ Add Brochure</a>
                    @endif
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
                    <div class="table-responsive">
                        <table id="admissionEnquiryTable" class="table datatale table-bordered table-striped">
                            <thead>
                                <tr>     
                                    <th>#</th>                                                                   
                                    <th>Name</th>                                                                                                                                                                                             
                                    <th>Publish Date</th>
                                    <th>View</th>                                      
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>  
                                @foreach($brochures as $key => $brochure)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $brochure->name }}</td>                                    
                                    <td>{{ $brochure->publish_date}}</td>
                                    <td>
                                        <a target="_blank" href="{{asset($brochure->pdf_path)}}" class="btn btn-sm btn-info">View</a>
                                    </td>
                                                                                                                                            

                                    <td>   
                                        <a href="{{route('admin.brochures.edit', base64_encode($brochure->id))}}" class="btn btn-sm btn-info">Upload</a>                                      
                                        <form action="{{ route('admin.brochures.destroy', $brochure->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>

                                        {{-- <a href="{{route('admin.brochures.destroy', $brochure->id)}}" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>                                       --}}

                                    </td>
                                </tr>
                                @endforeach         
                            </tbody>
                        </table>                                                    
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



@endsection

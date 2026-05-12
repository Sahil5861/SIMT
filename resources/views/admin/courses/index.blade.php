@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="content-wrapper">
    <div class="content-inner">
        <div class="page-header page-header-light shadow">
            <div class="page-header-content d-lg-flex">
                <div class="d-flex">
                    <h4 class="page-title mb-0">
                        Dashboard - <span class="fw-normal">Courses List</span>
                    </h4>                    
                </div>
            </div>            
        </div>

        <div class="content">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title" style="display: inline;">Courses List</h3>

                    <a href="{{route('admin.courses.create')}}" class="btn btn-sm btn-primary" style="float: right;">+ Add Courses</a>                    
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
                                    <th>Short Name</th>                                                                                                                                                                                             
                                    <th>Fees Amount</th>                                                                                                                                                                                             
                                    <th>Short Description</th>                                                                                                                                                                                             
                                    <th>Publish Date</th>                                                                         
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>  
                                @foreach($courses as $key => $course)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $course->name }}</td>                                    
                                    <td>{{ $course->short_name }}</td>                                    
                                    <td style="width: 15%;">₹ {{ number_format($course->fees_amount, 2) }}</td>
                                    <td>{{ $course->short_description }}</td>                                    
                                    <td  style="width: 15%;">{{ $course->created_at->format('d M Y')}}</td>                                                                                                                     

                                    <td style="width: 10%">   
                                        <a href="{{route('admin.courses.edit', base64_encode($course->id))}}" class="btn btn-sm btn-info"><i class="fa fa-pen"></i></a>                                      
                                        <form action="{{ route('admin.courses.destroy', $course->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this?');">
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

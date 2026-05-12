@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="content-wrapper">
    <div class="content-inner">
        <div class="page-header page-header-light shadow">
            <div class="page-header-content d-lg-flex">
                <div class="d-flex">
                    <h4 class="page-title mb-0">
                        Dashboard - <span class="fw-normal">Admission Apply List</span>
                    </h4>                    
                </div>
            </div>            
        </div>

        <div class="content">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title" style="display: inline;">Admission Apply List</h3>
                    {{-- <a href="{{route('admin.blogs.create')}}" class="btn btn-sm btn-primary" style="float: right;">+ Add Blogs</a> --}}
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

                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label><strong>Filter By Type</strong></label>
                            <select id="typeFilter" class="form-control">
                                <option value="">All</option>
                                <option value="admission apply">Admission Apply</option>
                                <option value="enquiry">Enquiry</option>
                                <option value="contact">Contact</option>
                                <option value="brochures">Brochures</option>
                                <option value="Landing Page">Landing Page</option>
                            </select>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="admissionEnquiryTable" class="table enquiry_table table-bordered table-striped">
                            <thead>
                                <tr>     
                                    <th>#</th>                                                                   
                                    <th>Name</th>                                   
                                    <th>Email</th>                                      
                                    <th>Phone Number</th>  
                                    <th>Type</th>                                       
                                    <th>Viewed</th>                                       
                                    <th>Program</th>                                      
                                    <th>State</th>                                      
                                    <th>City</th>                                      
                                    <th>Created At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>  
                                @foreach($apply_enquries as $key => $enquiry)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $enquiry->username }}</td>                                    
                                    <td>                                        
                                        {{ $enquiry->email}}
                                    </td>
                                  
                                    <td>
                                        {{ $enquiry->mobile_number}}
                                    </td>
                                    <td>{{$enquiry->type}}</td>
                                    <td>
                                        @if($enquiry->is_opened == 1)
                                            <span class="badge badge-success">Opened</span>
                                        @else
                                            <span class="badge badge-warning">Pending</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ strtoupper($enquiry->discipline)}}
                                    </td>   
                                    <td>
                                        {{isset($enquiry->state) ? $enquiry->state : '---'}}
                                    </td>   
                                    <td>
                                        {{ isset($enquiry->city) ? ucfirst($enquiry->city) : '---' }}
                                    </td>                                                                                                              
                                    <td>{{ $enquiry->created_at->format('d M Y h:i A') }}</td>

                                    <td>  
                                        <div class="d-flex justify-content-center gap-2">                                        
                                            <form action="{{ route('admin.apply-inquiries.destroy', $enquiry->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
    
                                            <a href="{{route('admin.apply-inquiries.view', base64_encode($enquiry->id))}}" class="btn btn-sm btn-info" title="View"><i class="fa fa-eye"></i></a>
                                        </div>                                          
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


<script>
$(document).ready(function () {

    var table = $('.enquiry_table').DataTable({
        pageLength: 10,
        responsive: true,
        autoWidth: false
    });

    // Type Filter
    $('#typeFilter').on('change', function () {
        var value = $(this).val();

        table.column(4) // Type column index
            .search(value)
            .draw();
    });

});
</script>


@endsection

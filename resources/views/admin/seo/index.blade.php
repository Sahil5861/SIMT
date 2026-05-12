@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="content-wrapper">
    <div class="content-inner">
        <div class="page-header page-header-light shadow">
            <div class="page-header-content d-lg-flex">
                <div class="d-flex">
                    <h4 class="page-title mb-0">
                        Dashboard - <span class="fw-normal">SEO Pages List</span>
                    </h4>                    
                </div>
            </div>            
        </div>

        <div class="content">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title" style="display: inline;">SEO Pages List</h3>
                    <a href="{{route('admin.seo.pages.create')}}" class="btn btn-sm btn-primary" style="float: right;">+ Add SEO Pages</a>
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
                        <table id="blogTable" class="table datatale table-bordered table-striped">
                            <thead>
                                <tr>     
                                    <th>#</th>                               
                                    <th>Page Name</th> 
                                    {{-- <th>Meta Title</th>                                  --}}
                                    <th>Header Tags</th>                                 
                                    {{-- <th>Key Words</th> --}}
                                    <th>Created At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>  
                                @foreach($pages as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $item->page_name }}</td>                                                                       
                                    {{-- <td>{{ $item->page_script }}</td>--}}


                                    <td>
                                        @php
                                            $fullText = $item->page_script;

                                            // limit by characters (safe for HTML display)
                                            $shortText = \Illuminate\Support\Str::limit($fullText, 100);
                                        @endphp

                                        <span class="short-text">
                                            {{ $shortText }}
                                        </span>

                                        @if(strlen($fullText) > 100)
                                            <pre class="full-text d-none" style="white-space: pre-wrap;">
                                    {{ $fullText }}
                                            </pre>

                                            <a href="javascript:void(0);" onclick="toggleText(this)">
                                                Read More
                                            </a>
                                        @endif
                                    </td>
                                    <td>{{ $item->created_at->format('d M Y h:i A') }}</td>

                                    <td>

                                        <div class="d-flex justify-content-start gap-1">
                                            <a href="{{ route('admin.seo.pages.edit', $item->id) }}" class="btn btn-sm btn-primary" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.seo.pages.destroy', $item->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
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
function toggleText(el) {
    let parent = el.closest('td');
    let shortText = parent.querySelector('.short-text');
    let fullText = parent.querySelector('.full-text');

    if (fullText.classList.contains('d-none')) {
        fullText.classList.remove('d-none');
        shortText.style.display = 'none';
        el.innerText = 'Read Less';
    } else {
        fullText.classList.add('d-none');
        shortText.style.display = 'inline';
        el.innerText = 'Read More';
    }
}
</script>
@endsection

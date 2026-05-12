@extends('admin.layouts.app')
@section('title', 'Dashboard')

<style>
    .card {
        transition: all .3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 .4rem 1rem rgba(0, 0, 0, 0.2);
    }

    .dashboard-card {
        border: none;
    }

    .dashboard-card h2 {
        font-size: 28px;
        font-weight: 600;
    }

    .dashboard-card span {
        font-size: 22px;
    }
</style>

@section('content')

    <div class="container">

        <h1 class="display-5 mb-4">Welcome to SIMT Admin 🎓</h1>

        <div class="row g-4">

            {{-- Blogs --}}
            <div class="col-md-3">
                <a href="{{ route('admin.blogs.index') }}" class="text-decoration-none">
                    <div class="card dashboard-card bg-primary text-white p-3">
                        <h5>Blogs</h5>
                        <h2>{{ $blogs_count }}</h2>
                    </div>
                </a>
            </div>

            {{-- Enquiries --}}
            <div class="col-md-3">
                <a href="{{ route('admin.admission-enquiry.index') }}" class="text-decoration-none">
                    <div class="card dashboard-card bg-success text-white p-3">
                        <h5>Admission Enquiries</h5>
                        <h2>{{ $enquiries_count }}</h2>
                    </div>
                </a>
            </div>

            {{-- Applications --}}
            <div class="col-md-3">
                <a href="{{ route('admin.apply-inquiries.index') }}" class="text-decoration-none">
                    <div class="card dashboard-card bg-warning text-white p-3">
                        <h5>Applications</h5>
                        <h2>{{ $applications_count }}</h2>
                    </div>
                </a>
            </div>

            {{-- Contacts --}}
            <div class="col-md-3">
                <a href="{{ route('admin.contacts.index') }}" class="text-decoration-none">
                    <div class="card dashboard-card bg-danger text-white p-3">
                        <h5>Contacts</h5>
                        <h2>{{ $contacts_count }}</h2>
                    </div>
                </a>
            </div>

            {{-- Brochures --}}
            <div class="col-md-3">
                <a href="{{ route('admin.brochures.index') }}" class="text-decoration-none">
                    <div class="card dashboard-card bg-dark text-white p-3">
                        <h5>Brochures</h5>
                        <h2>{{ $brochures_count }}</h2>
                    </div>
                </a>
            </div>

        </div>

    </div>

@endsection

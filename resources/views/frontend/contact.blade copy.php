@extends('frontend.layout')
@section('title', 'Home')

<style>
    .error{
        color: var(--e-global-color-accent);
    }

    .banner {
        height: 100vh ;            
        position: relative !important;
        overflow: hidden;
    }

    .banner::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        height: 100%;
        width: 100%;
        background-color: rgba(2, 4, 95, 0.452); /* Dark overlay */
        z-index: 1;
    }

    .banner-content {
        position: absolute;
        top: 50% !important;
        left: 50% !important;
        transform: translate(-50%, -50%) !important;
        z-index: 2;
        width: 100%;
        max-width: 1200px !important;            
        padding: 40px 10px;
        border-radius: 20px;
        color: white;
    }

    .info-box {
        background-color: rgba(255, 255, 255, 0.08);
        padding: 20px;
        border-radius: 10px;
        border-left: 4px solid var(--e-global-color-accent);
        margin-bottom: 20px;
        width: 100%;
    }

    .info-box h4 {
        color: #fff !important;
        margin-bottom: 15px;
    }

    .info-box p {
        margin: 5px 0;
        font-size: 16px;
        line-height: 3;
    }

    a.text-white:hover {
        color: var(--e-global-color-accent) !important;
    }  
    
    
    @media (max-width:768px){
        .banner {
            height: 100svh !important;
        }
    }

    @media screen and (max-width: 640px) {
        .banner, .banner-2 {
            height: 100vh !important;
        }
    }
</style>
@section('main_content') 
<div data-elementor-type="wp-post" data-elementor-id="436" class="elementor elementor-436">    
    <div class="banner" style="background: url('../images/contact_banner.png') no-repeat center right / cover;">
        <div class="banner-content row">
            <!-- Left: Title -->
            <div class="col-lg-4 d-flex align-items-end">
                <div>
                    <h1 class="display-5 fw-bold text-white">Contact Us</h1>
                    <p class="lead">Admissions are open for this session. Reach out to us now!</p>
                </div>
            </div>
    
            <!-- Right: Admission and Support Info -->
            <div class="col-lg-8">
                <div class="row">
                    <!-- Admission Info -->                    
                    <div class="col-md-12 mb-3">
                        <div class="info-box h-100">
                            <h4><i class="fas fa-user-graduate me-2"></i>Admission Support:</h4>
                            <p style="font-size: 20px;">SITASRM INSTITUTE OF MANAGEMENT AND TECHNOLOGY</p>
                            <p><i class="fas fa-map-marker-alt me-2"></i>Address : Plot No. 25/1, Knowledge Park III, Greater Noida, Uttar Pradesh 201310</p>
                            <p><i class="fas fa-phone me-2"></i>Call: <a class="text-white" href="tel:9085686868">9085-68-68-68</a> | <a class="text-white" href="tel:9217676022">921-76-76-022</a> | <a class="text-white" href="tel:9217676035">921-76-76-035</a></p>
                            <p><i class="fas fa-envelope me-2"></i>Email: <a href="mailto:admissions@simt.net.in" class="text-white">admissions@simt.net.in</a></p>
                            <p><i class="fas fa-globe me-2"></i>Web: <a href="www.simt.net.in" class="text-white">www.simt.net.in</a></p>
                            {{-- <p><i class="fas fa-phone me-2"></i>Call: <a href="tel:91-7206553645" class="text-white">91-7206553645</a></p> --}}
                        </div>
                    </div>
            
                </div>
            </div>        
        </div>
    </div>  
    
    {{-- <marquee behavior="loop" direction="left" style="padding: 10px; color:#324A7D; font-weight:bold;">Admission Helpline :- 9217676022, 9217676023</marquee> --}}
    @php
        $helpline_contact = \App\Models\AdmissioneContact::all()->pluck('contact_number')->toArray();
        $contacts_string = implode(' | ', $helpline_contact);
    @endphp
    @if (count($helpline_contact) > 0)     
    <marquee behavior="loop" direction="left" style="padding: 10px; color:#324A7D; font-weight:bold;">Admission Helpline :- {{$contacts_string}}</marquee>
    @endif
</div>


@endsection



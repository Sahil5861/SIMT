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
    {{-- <div class="elementor-element elementor-element-3701d24 e-flex e-con-boxed e-con e-parent e-lazyloaded"
        data-id="3701d24" data-element_type="container"
        data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
        <div class="e-con-inner">
            <div class="elementor-element elementor-element-0873433 e-con-full e-flex e-con e-child"
                data-id="0873433" data-element_type="container">
                <div class="elementor-element elementor-element-f7bba5a elementor-widget elementor-widget-heading animated fadeInLeft"
                    data-id="f7bba5a" data-element_type="widget"
                    data-settings="{&quot;_animation&quot;:&quot;fadeInLeft&quot;}"
                    data-widget_type="heading.default">
                    <div class="elementor-widget-container">
                        <h1 class="elementor-heading-title elementor-size-default">Connect With Us</h1>
                    </div>
                </div>
                <div class="elementor-element elementor-element-9dac90b e-flex e-con-boxed e-con e-child"
                    data-id="9dac90b" data-element_type="container">
                    <div class="e-con-inner">
                        <div class="elementor-element elementor-element-866d9b9 elementor-widget__width-initial elementor-widget-divider--view-line elementor-widget elementor-widget-divider animated fadeInUp"
                            data-id="866d9b9" data-element_type="widget"
                            data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}"
                            data-widget_type="divider.default">
                            <div class="elementor-widget-container">
                                <div class="elementor-divider">
                                    <span class="elementor-divider-separator">
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-d9061a3 elementor-widget-mobile__width-initial elementor-widget elementor-widget-text-editor animated fadeInRight"
                            data-id="d9061a3" data-element_type="widget"
                            data-settings="{&quot;_animation&quot;:&quot;fadeInRight&quot;}"
                            data-widget_type="text-editor.default">
                            <div class="elementor-widget-container">
                                <p>College is where you are shaped according to the person you want to be in the
                                    future.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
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
                            <n style="font-size: 20px;">SITASRM INSTITUTE OF MANAGEMENT AND TECHNOLOGY</p>
                            <p><i class="fas fa-map-marker-alt me-2"></i>Address : Plot No. 25/1, Knowledge Park III, Greater Noida, Uttar Pradesh 201310</p>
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



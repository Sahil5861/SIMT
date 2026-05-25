@php
    $route = request()->path();

    $page = \App\Models\WebPages::where('route', $route)->first();

    if ($page) {
        $page_key = $page->page_key;
        $page_data = \App\Models\SEOPages::where('page_name', $page_key)->first();
    }

    $site_settings = \App\Models\SiteSeting::first();
    $social_links = \App\Models\SocialLinks::first();

    $whatsapp_number = isset($social_links) ? '+91'. $social_links->whatsapp : '+919085686868';
    $whatsapp = 'https://wa.me/'.$whatsapp_number;
@endphp

<!-- Contact Form Section -->
<div class="popup-overlay" id="small-popup">
    <div class="popup-box">
        <span class="close" onclick="closesmallPopup()">×</span>
        <h2 id="popupTitle">Helpline</h2>
        <div class="popup-content" id="popupContent"></div>
    </div>

</div>
<div class="floating-widget">
    <a href="javascript:void(0)" onclick="opensmallPopup('helpline')" class="btn call-btn" aria-label="Helpline"
        data-lzl-clk-nodef="*"> <span>Admission Helpline</span> <svg xmlns="http://www.w3.org/2000/svg" width="24"
            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round" class="feather feather-phone">
            <path
                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
            </path>
        </svg> </a>
    <a href="javascript:void(0)" class="btn call-btn" onclick="openBrochurePopup()" aria-label="Download Brochure">
        <span>Download Brochure</span>

        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">

            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
            <polyline points="7 10 12 15 17 10"></polyline>
            <line x1="12" y1="15" x2="12" y2="3"></line>
        </svg>
    </a>    
    <a class="floating-btn-2" href="{{ $whatsapp }}" target="_blank">
        <span>Chat with Expert</span>
        <img src="{{ asset('images/whatsapp.webp') }}" alt="whatsapp logo"  width="24" height="24">
    </a>
</div>
@if (!request()->is('apply-now'))
@include('frontend.includes.common-form')
@endif

@if (isset($page_data->seo_content))
    @include('frontend.components.scrollable_content', ['seo_content'=> $page_data->seo_content, 'title'=> $page_data->seo_title])
@endif

<!-- Red Strip Section -->
<div class="red-strip py-4 px-2">
    <div class="container d-flex justify-content-start align-items-center">
        <span> Reach Out for More Insights - </span>
        <span style="font-weight:bold;">&nbsp;&nbsp;<a class="text-light" href="tel:+919085686868">9085-68-68-68</a></span>
    </div>
</div>

<!-- Footer Section -->
<footer class="text-light pt-5 pb-3 footer" style="padding-left:8px; ">
    <div class="container">
        <div class="row footer-section">
            <!-- SITASRM Info -->
            <div class="col-md-4 mb-4">

                <div class="college-name mb-2" style="margin-left: -12px;">    
                    <img src="{{ asset($site_settings->site_logo) }}" alt="Site Logo" width="100" height="100" style="border-radius: 50%; object-fit: cover;"> 
                    
                    <div style="margin-top:20px;">
                        <p style="font-size: 17px;">SITASRM <br> Institute of Management And Technology</p>
                    </div>
                </div>
                <p class="text-white d-flex justify-content-start" style="width: 90%;">
                    <span>{{ env('COLLEGE_ADDRESS') }}</span> 
                </p>
                <p class="text-light">Email – <a href="mailto:info@simt.net.in" class="text-light">info@simt.net.in</a></p>
                {{-- <p>Phone – +91-7206553645</p>           --}}
                <div class="social-icons">
                    <!-- You can add your icons here -->
                    <a target="__blank"
                        href="{{ env('FACEBOOK_LINK') }}"><i
                            class="bi bi-facebook"></i></a>                
                    <a target="__blank" href="{{ env('INSTAGRAM_LINK') }}"><i
                            class="bi bi-instagram"></i></a>
                    <a target="__blank" href="{{ env('LINKEDIN_LINK') }}"><i
                            class="bi bi-linkedin"></i></a>
                    <a target="__blank" href="{{ env('TWITTER_LINK') }}"><i
                            class="bi bi-twitter-x"></i></a>

                    {{-- <a target="__blank" href="javascript:void(0)"><i
                            class="bi bi-youtube"></i></a> --}}
                </div>
                <br>
                <iframe
                    title="Our map"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3507.0405942689667!2d77.4828914!3d28.4783241!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6df3479bf159da6d%3A0xb1082c86eb48a641!2sSITASRM%20INSTITUTE%20OF%20MANAGEMENT%20AND%20TECHNOLOGY!5e0!3m2!1sen!2sin!4v1744182360100!5m2!1sen!2sin"
                    width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>

            <!-- Quick Links -->
            <div class="col-md-4 mb-4">
                <h5 class="text-light">QUICK LINKS</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('home') }}">HOME</a></li>
                    <li><a href="{{ route('about') }}">ABOUT US</a></li>
                    <li><a href="{{ route('loa') }}">AICTE LOA - 2025 - 26</a></li>
                    <li><a href="{{ route('mandatory-disclosure') }}">MANDATORY DISCLOSURE</a></li>
                    <li><a href="javascript:void(0)">ACADEMICS</a></li>
                    <li><a href="javascript:void(0)">CONTROLLER OF EXAMINATIONS</a></li>
                    <li><a href="{{ route('academics') }}">INFRASTRUCTURE</a></li>
                    <li><a href="javascript:void(0)">RESEARCH</a></li>
                    <li><a href="javascript:void(0)">STUDENT SUPPORT</a></li>
                    <li><a href="javascript:void(0)">DOWNLOADS</a></li>
                    <li><a href="javascript:void(0)">POSH COMMITTEE</a></li>
                </ul>
            </div>
            <!-- Important Links -->
            <div class="col-md-4 mb-4">
                <h5 class="text-light">IMPORTANT LINKS</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('anti-ragging') }}">ANTI RAGGING COMMITTEE</a></li>
                    <li><a href="javascript:void(0)">ANTI DRUGS COMMITTEE</a></li>
                    <li><a href="{{ route('home') }}">CAREERS</a></li>
                    <li><a href="{{ route('privacy-policy') }}">PRIVACY POLICY</a></li>
                    <li><a href="{{ route('terms-conditions') }}">TERMS & CONDITIONS</a></li>
                    <li><a href="{{ route('fees') }}">FEE STRUCTURE</a></li>
                    <li><a href="{{ route('refund') }}">REFUND POLICY</a></li>
                    <li><a href="javascript:void(0)">SITE MAP</a></li>
                    <li><a href="{{ route('contact') }}">CONTACT US</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>
<hr style="padding: 0; margin:0;">

<!-- Copyright Section -->
<div class="bg-dark text-white py-2 px-3 d-flex justify-content-center">
    <small class="text-center">
        Copyright © SITASRM Institute of Management And Technology. All rights reserved.
    </small>
</div>
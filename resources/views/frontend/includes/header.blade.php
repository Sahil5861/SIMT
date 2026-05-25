@php
    $settings = \App\Models\SiteSeting::first();    
@endphp

<header class="header e-con e-flex" style="padding: 10px 0 0 0;">
    <div style="padding-bottom:0; width:100%;">
        <div style="display:flex; width:100%;">
            <div style="width:100%; padding:0;">
                <div style="display:flex; justify-content:space-between; padding:0 60px; align-items:flex-end;">
                    <div class="header-title logo">
                        <a href="{{ route('home') }}"><img src="{{ asset($site_settings->site_logo) }}" width="100" height="100"></a>
                        <a href="{{ route('home') }}" style="color:#2d1c66; text-decoration:none;" class="sub">SITASRM <br> Institute of Management And Technology</a>
                    </div>

                    <div style="margin-bottom: 10px;" class="d-flex justify-ceontent-start align-items-center gap-3">
                        <div class="aicte-logo"
                            style="display:flex; justify-content:flex-end; width:160px; align-items:flex-end; height:max-content; margin-right:15px; ">
                            <img src="{{ asset('images/aicte4.webp') }}" width="180" alt="AICTE LOGO" height="60">
                        </div>

                        <div>                           
                            <a href="{{ route('apply_now') }}" class="get-in-touch"
                                style="height:44px;margin-top:10px;padding-left:25px;padding-right:25px;border-radius:0;">
                                Admissions {{ date('Y') }}-Apply Now
                            </a>
                        </div>
                    </div>
                </div>


                <nav class="navbar">
                    <ul style="display:flex; align-items:center;">
                        <li><a href="{{ route('home') }}"
                                class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                        <li><a
                                href="{{ route('about') }}"class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
                        </li>

                        <li class="dropdown-a">
                            <a href="javascript:void(0)"
                                style="color:#fff; text-decoration:none; font-size:16px; font-weight:500; display:flex; align-items:center; gap:4px;">
                                Programs <span style="font-size:10px; opacity:0.7;">▾</span>
                            </a>
                            <ul class="desk-dropdown">
                                <li style="margin: 0;"><a href="{{ route('view-courses', 'pgdm') }}">PGDM</a></li>
                                {{-- <li style="margin: 0;"><a href="{{ route('view-courses', 'btech') }}">B.TECH</a></li>
                                <li style="margin: 0;"><a href="{{ route('view-courses', 'mca') }}">MCA</a></li>
                                <li style="margin: 0;"><a href="{{ route('view-courses', 'bca') }}">BCA</a></li>
                                <li style="margin: 0;"><a href="{{ route('view-courses', 'mba') }}">MBA</a></li>
                                <li style="margin: 0;"><a href="{{ route('view-courses', 'bba') }}">BBA</a></li> --}}
                            </ul>
                        </li>

                        <li class="dropdown-a">
                            <a href="javascript:void(0)"
                                style="color:#fff; text-decoration:none; font-size:16px; font-weight:500; display:flex; align-items:center; gap:4px;">
                                Admission <span style="font-size:10px; opacity:0.7;">▾</span>
                            </a>
                            <ul class="desk-dropdown">
                                <li style="margin:0;"><a href="{{ route('admissions') }}">Admissions</a></li>
                                <li style="margin:0;"><a href="{{ route('apply_now') }}">Apply Now</a></li>
                                <li style="margin:0;"><a href="{{ route('download-broucher') }}">Download Brochure</a>
                                </li>
                                <li style="margin:0;"><a href="{{ route('eligibility') }}">Eligibility Criteria</a>
                                </li>
                                <li style="margin:0;"><a href="{{ route('doc-checklist') }}">Document Checklist</a>
                                </li>
                                <li style="margin:0;"><a href="{{ route('anti-ragging') }}">Anti-Ragging Policy</a>
                                </li>
                                <li style="margin:0;"><a href="{{ route('view-rules') }}">College Rules and
                                        Regulations</a></li>
                                <li style="margin:0;"><a href="{{ route('fees') }}">Fee Structure</a></li>
                                <li style="margin:0;"><a href="{{ route('admission-policy') }}">Admission Policy</a>
                                </li>
                                <li style="margin:0;"><a href="{{ route('scholarships') }}">Scholarships</a></li>
                            </ul>
                        </li>

                        <li><a href="{{ route('academics') }}"
                                style="color:#fff; text-decoration:none; font-size:16px; font-weight:500;">Academics</a>
                        </li>
                        <li><a href="{{ route('view-rd') }}"
                                style="color:#fff; text-decoration:none; font-size:16px; font-weight:500;">R&D Cell</a>
                        </li>
                        <li><a href="{{ route('view-tp') }}"
                                style="color:#fff; text-decoration:none; font-size:16px; font-weight:500;">Corporate
                                Resource Cell</a></li>
                        <li><a href="{{ route('simt_blogs') }}"
                                style="color:#fff; text-decoration:none; font-size:16px; font-weight:500;">Blog</a></li>
                        <li><a href="{{ route('contact') }}"
                                style="color:#fff; text-decoration:none; font-size:16px; font-weight:500;">Contact
                                Us</a></li>
                        <li><a href="javascript:void(0)"
                                style="color:#fff; text-decoration:none; font-size:16px; font-weight:500;">Careers</a>
                        </li>
                    </ul>
                </nav>
                @if (isset($settings->show_marqueee) && $settings->show_marqueee == 1)                        
                <div class="announcement-bar">

                    <marquee behavior="scroll" direction="left" scrollamount="5">                     
                            {!! $settings->marquee_text !!}
                    </marquee>
                </div>
                @endif
            </div>
        </div>
    </div>
</header>


<div class="header-2">
    <div class="header-title logo-2">
        <a href="{{ route('home') }}"><img src="{{ asset($site_settings->site_logo) }}" width="60" height="100"
                style="max-width:unset"></a>
        <a href="{{ route('home') }}" style="color:#2d1c66;text-decoration:none" class="sub">SITASRM <br> Institute
            of Management And Technology</a>
    </div>

    <nav class="nav-2">
        <ul style="display:flex; align-items:center;">
            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
            <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
            </li>

            <li class="dropdown-a">
                <a href="javascript:void(0)"
                    style="color:#2e1a69; text-decoration:none; font-size:16px; font-weight:500; display:flex; align-items:center; gap:4px; white-space:nowrap;">
                    Programs <span style="font-size:10px; opacity:0.6;">▾</span>
                </a>
                <ul class="desk-dropdown">
                    <li><a href="{{ route('view-courses', 'pgdm') }}">PGDM</a></li>
                    {{-- <li ><a href="{{ route('view-courses', 'btech') }}">B.TECH</a></li>
                    <li><a href="{{ route('view-courses', 'mca') }}">MCA</a></li>
                    <li ><a href="{{ route('view-courses', 'bca') }}">BCA</a></li>
                    <li ><a href="{{ route('view-courses', 'mba') }}">MBA</a></li>
                    <li ><a href="{{ route('view-courses', 'bba') }}">BBA</a></li> --}}
                </ul>
            </li>

            <li class="dropdown-a">
                <a href="javascript:void(0)"
                    style="color:#2e1a69; text-decoration:none; font-size:16px; font-weight:500; display:flex; align-items:center; gap:4px; white-space:nowrap;">
                    Admission <span style="font-size:10px; opacity:0.6;">▾</span>
                </a>
                <ul class="desk-dropdown ">
                    <li><a href="{{ route('admissions') }}">Admissions</a></li>
                    <li><a href="{{ route('apply_now') }}">Apply Now</a></li>
                    <li><a href="{{ route('download-broucher') }}">Download Brochure</a></li>
                    <li><a href="{{ route('eligibility') }}">Eligibility Criteria</a></li>
                    <li><a href="{{ route('doc-checklist') }}">Document Checklist</a></li>
                    <li><a href="{{ route('anti-ragging') }}">Anti-Ragging Policy</a></li>
                    <li><a href="{{ route('view-rules') }}">College Rules and Regulations</a></li>
                    <li><a href="{{ route('fees') }}">Fee Structure</a></li>
                    <li><a href="{{ route('admission-policy') }}">Admission Policy</a></li>
                    <li><a href="{{ route('scholarships') }}">Scholarships</a></li>
                </ul>
            </li>

            <li class="dropdown-a">
                <a href="javascript:void(0)"
                    style="color:#2e1a69; text-decoration:none; font-size:16px; font-weight:500; display:flex; align-items:center; gap:4px; white-space:nowrap;">
                    More <span style="font-size:10px; opacity:0.6;">▾</span>
                </a>
                <ul class="desk-dropdown">
                    <li><a href="{{ route('academics') }}">Academics Infrastructure</a></li>
                    <li><a href="{{ route('view-rd') }}">R&D Cell</a></li>
                    <li><a href="{{ route('simt_blogs') }}">Blog</a></li>
                    <li><a href="{{ route('contact') }}">Contact Us</a></li>
                    <li><a href="javascript:void(0)">Careers</a></li>
                </ul>
            </li>
        </ul>
    </nav>

    {{-- <div class="login-tab">
        <a href="https://p3plmcpnl504303.prod.phx3.secureserver.net:2096/webmaillogout.cgi" target="_blank"
            class="btn btn-outline-primary px-4 py-2">Login</a>
    </div> --}}
</div>

<!-- ========================= -->
<!-- MOBILE HEADER -->
<!-- ========================= -->

<div class="mobile-header">

    <!-- TOP BAR -->
    <div class="mobile-topbar">

        <!-- PHONE -->
        <a href="tel:+919085686868"
            class="topbar-contact">

            <i class="bi bi-telephone"></i>

            +91-9085-68-68-68

        </a>

        <!-- EMAIL -->
        <a href="mailto:admissions@simt.net.in"
            class="topbar-contact">

            <i class="bi bi-envelope-fill"></i>
            admissions@simt.net.in
        </a>
    </div>


    <!-- MAIN HEADER -->
    <div class="mobile-header-main">

        <!-- TOGGLE -->
        <div id="menu-toggle"
            class="mobile-menu-toggle">

            <svg xmlns="http://www.w3.org/2000/svg"
                width="34"
                height="34"
                viewBox="0 0 24 24">

                <path fill="#23345d"
                    d="M3 4h18v2H3zm0 7h18v2H3zm0 7h18v2H3z" />
            </svg>

        </div>


        <!-- LOGO -->
        <div class="mobile-branding">

            <a href="{{ route('home') }}" style="height: 70px"
                class="mobile-logo-link">

                <img src="{{ asset($site_settings->site_logo) }}"
                    alt="Institute Logo"
                    class="mobile-logo">
            </a>

            <!-- TITLE -->
            <a href="{{ route('home') }}"
                class="mobile-brand-text">
                <h2>
                    SITASRM
                </h2>
                <p>
                    Institute of Management And Technology
                </p>

            </a>

        </div>

    </div>


    <!-- BOTTOM BAR -->
    <div class="mobile-bottom-bar">

        <!-- SOCIAL -->
        <div class="mobile-socials">

            <a href="{{ env('FACEBOOK_LINK') }}">
                <i class="bi bi-facebook"></i>
            </a>
            
            {{-- <a href="#">
                <i class="bi bi-youtube"></i>
            </a> --}}

            <a href="{{ env('INSTAGRAM_LINK') }}">
                <i class="bi bi-instagram"></i>
            </a>

            <a href="{{ env('LINKEDIN_LINK') }}">
                <i class="bi bi-linkedin"></i>
            </a>

            <a href="{{ env('TWITTER_LINK') }}">
                <i class="bi bi-twitter-x"></i>
            </a>


        </div>


        <!-- APPLY BUTTON -->
        <a href="{{ route('apply_now') }}"
            class="mobile-apply-btn">
            Admissions Open
        </a>

    </div>

</div>

<div id="menu-overlay"></div>

<div id="mobile-menus">

    {{-- Menu Header with Close Button --}}
    <div class="mobile-menu-header">

        <img src="{{ asset($site_settings->site_logo) }}" alt="Site Image" width="50" height="50">
        <span style="font-size: 10px; font-family: 'Times New Roman', serif !important; line-height:1.7"><span style="font-size: 12px; font-family: 'Times New Roman', serif !important; line-height:1.2">SITASRM</span> <br>
            <span style="font-size: 7px; font-family: 'Times New Roman', serif !important; line-height:1.7">Institute of Management And Technology</span> </span>
        <button id="menu-close" aria-label="Close menu">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24">
                <path fill="#fff"
                    d="M6.4 19L5 17.6l5.6-5.6L5 6.4L6.4 5l5.6 5.6L17.6 5L19 6.4L13.4 12l5.6 5.6l-1.4 1.4l-5.6-5.6z" />
            </svg>
        </button>
    </div>

    {{-- Bottom CTA --}}
    <div class="mobile-menu-footer">
        <a href="{{ route('apply_now') }}">Admissions {{ date('Y') }} Apply Now!</a>
    </div>

    {{-- Nav Links --}}
    <div class="menu-body">
        <ul>
        
            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
            <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About
                    Us</a></li>

            {{-- Programs --}}
            <li>
                <a href="#" class="mob-dropdown-toggle">
                    Programs <i class="arrow">▾</i>
                </a>
                <ul class="mob-submenu">
                    <li><a href="{{ route('view-courses', 'pgdm') }}">PGDM</a></li>
                </ul>
            </li>

            {{-- Admission --}}
            <li>
                <a href="#" class="mob-dropdown-toggle">
                    Admission <i class="arrow">▾</i>
                </a>
                <ul class="mob-submenu">
                    <li><a href="{{ route('admissions') }}">Admissions</a></li>
                    <li><a href="{{ route('apply_now') }}">Apply Now</a></li>
                    <li><a href="{{ route('download-broucher') }}">Download Brochure</a></li>
                    <li><a href="{{ route('eligibility') }}">Eligibility Criteria</a></li>
                    <li><a href="{{ route('doc-checklist') }}">Document Checklist</a></li>
                    <li><a href="{{ route('anti-ragging') }}">Anti-Ragging Policy</a></li>
                    <li><a href="{{ route('view-rules') }}">College Rules & Regulations</a></li>
                    <li><a href="{{ route('fees') }}">Fee Structure</a></li>
                    <li><a href="{{ route('admission-policy') }}">Admission Policy</a></li>
                    <li><a href="{{ route('scholarships') }}">Scholarships</a></li>
                </ul>
            </li>

            

            <li><a href="{{ route('academics') }}">Academics</a></li>
            <li><a href="{{ route('view-rd') }}">R&D Cell</a></li>
            <li><a href="{{ route('view-tp') }}">T&P</a></li>
            <li><a href="{{ route('simt_blogs') }}">Blog</a></li>
            <li><a href="{{ route('contact') }}">Contact Us</a></li>
            <li><a href="javascript:void(0)">Careers</a></li>
            {{-- <li>
                <a href="https://p3plmcpnl504303.prod.phx3.secureserver.net:2096/webmaillogout.cgi"
                    target="_blank">Login</a>
            </li> --}}
        </ul>
    </div>
</div>
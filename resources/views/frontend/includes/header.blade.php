<style>
    /* ========================= */
/* MOBILE HEADER */
/* ========================= */

.mobile-header{

    position:sticky;
    top:0;
    padding: 0;

    z-index:9999;

    background:#ffffff;

    box-shadow:
    0 4px 20px rgba(0,0,0,0.08);
}

/* ========================= */
/* TOP BAR */
/* ========================= */

.mobile-topbar{

    background:#FFF;

    display:flex;
    align-items:center;
    justify-content:space-between;

    padding:0px 14px;
}

/* CONTACT */
.topbar-contact{

    color: var(--e-global-color-primary);

    text-decoration:none;

    font-size:13px;
    font-weight:500;

    display:flex;
    align-items:center;
    gap:6px;
}

.topbar-contact i{
    font-size:12px;
}

/* ========================= */
/* MAIN HEADER */
/* ========================= */

.mobile-header-main{

    position:relative;

    /* padding:22px 16px 18px; */
    padding:0px;

    background:#ffffff;
}

/* ========================= */
/* TOGGLE */
/* ========================= */

.mobile-menu-toggle{

    position:absolute;

    top:28px;
    right:18px;

    width:42px;
    height:42px;

    display:flex;
    align-items:center;
    justify-content:center;

    cursor:pointer;

    z-index:50;
}

/* ========================= */
/* BRANDING */
/* ========================= */

.mobile-branding{

    display:flex;
    flex-direction:column;

    align-items:center;
    justify-content:center;

    text-align:center;
}

/* ========================= */
/* LOGO */
/* ========================= */

.mobile-logo{

    width:105px;
    height:auto;

    object-fit:contain;

    margin:-4px 0;
    margin-top: 10px;
}

/* ========================= */
/* TITLE */
/* ========================= */

.mobile-brand-text{

    text-decoration:none;
}

/* MAIN */
.mobile-brand-text h2{

    margin:0;

    font-size:58px;
    line-height:1;

    font-weight:500;

    color:#232c57;

    font-family:
    "Times New Roman",
    serif;

    letter-spacing:1px;
}

/* SUB */
.mobile-brand-text p{

    margin-top:-8px;

    font-size:26px;
    line-height:1.5;

    font-weight:600;

    color:#1a2742;

    font-family:
    "Times New Roman",
    serif;
}

/* ========================= */
/* BOTTOM BAR */
/* ========================= */

.mobile-bottom-bar{

    background:#1a2742;

    padding:4px;

    display:flex;
    align-items:center;
    justify-content:space-between;
}

/* SOCIALS */
.mobile-socials{

    display:flex;
    align-items:center;
    gap:12px;
}

/* ICONS */
.mobile-socials a{

    width:32px;
    height:32px;

    border-radius:50%;

    display:flex;
    align-items:center;
    justify-content:center;

    text-decoration:none;

    font-size:15px;

    color:#ffffff;
}

/* INDIVIDUAL COLORS */
/* .mobile-socials a:nth-child(1){
    color:#000;
    background:#fff;
}

.mobile-socials a:nth-child(2){
    background:#ff0000;
}

.mobile-socials a:nth-child(3){
    background:#1877f2;
}

.mobile-socials a:nth-child(4){
    background:#e1306c;
}

.mobile-socials a:nth-child(5){
    background:#0a66c2;
} */

/* ========================= */
/* APPLY BUTTON */
/* ========================= */

.mobile-apply-btn{

    background:#ffd400;

    color:#111827;

    text-decoration:none;

    padding:10px 18px;

    border-radius:10px;

    font-size:14px;
    font-weight:700;

    box-shadow:
    0 4px 12px rgba(0,0,0,0.18);
}

/* ========================= */
/* RESPONSIVE */
/* ========================= */

@media(max-width:480px){

    .mobile-header-main{
        /* padding:20px 12px 16px; */
        padding:0px;
    }

    .mobile-logo{
        width:70px;
    }

    .mobile-brand-text h2{

        font-size:28px;
        font-family: 'Times New Roman', serif !important;
    }

    .mobile-brand-text p{

        font-size:20px;
        margin-bottom: 0;        
        font-family: 'Times New Roman', serif !important;
    }

    .mobile-menu-toggle{

        top:22px;
        right:10px;
    }

    .mobile-socials{
        gap:4px;
    }

    .mobile-socials a{

        width:28px;
        height:28px;

        font-size:16px;
    }

    .mobile-apply-btn{

        padding:2px 14px;

        font-size:13px;
    }

    .topbar-contact{

        font-size:13px;
    }

}
</style>

<header class="header e-con e-flex" style="padding: 10px 0 0 0;">
    <div style="padding-bottom:0; width:100%;">
        <div style="display:flex; width:100%;">
            <div style="width:100%; padding:0;">
                <div style="display:flex; justify-content:space-between; padding:0 60px; align-items:flex-end;">
                    <div class="header-title logo">
                        <a href="{{ route('home') }}"><img src="{{ asset($site_settings->site_logo) }}" width="100"
                                height="100"></a>
                        <a href="{{ route('home') }}" style="color:#2d1c66; text-decoration:none;"
                            class="sub">SITASRM <br> Institute of Management And Technology</a>
                    </div>


                    <div style="margin-bottom: 10px;" class="d-flex justify-ceontent-start align-items-end gap-3">
                        <div class="aicte-logo"
                            style="display:flex; justify-content:flex-end; width:160px; align-items:flex-end; height:max-content; margin-right:15px; ">
                            <img src="{{ asset('images/aicte3.png') }}" width="180" alt="AICTE LOGO">
                        </div>

                        <div>
                            <ul
                                style="list-style:none; display:flex; margin-left:0; padding-left:0; margin-bottom:0; justify-content:flex-end;">
                                {{-- <li><a style="text-decoration:none;color:#2d1c66"
                                        href="https://p3plmcpnl504303.prod.phx3.secureserver.net:2096/webmaillogout.cgi"
                                        target="_blank">Login</a>
                                </li>
                                &nbsp;|&nbsp; --}}
                                {{-- <li><a style="text-decoration:none;color:#2d1c66" href="javascript:void(0)">Online Payment</a></li> --}}
                                {{-- &nbsp;|&nbsp; --}}
                                <li><a style="text-decoration:none;color:#2d1c66" href="{{ route('contact') }}">Help
                                        Desk</a></li>
                                &nbsp;&nbsp;&nbsp;&nbsp;
                            </ul>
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
                <div class="announcement-bar">
                    <marquee behavior="scroll" direction="left" scrollamount="5">
                        <p>🎓PGDM admissions 2026-28 batch are now open at Top Greater Noida Institute, SITASRM
                            Institute of Management And Technology. <a href="{{ route('apply_now') }}"
                                style="font-weight: bolder;"><span class="twinkle-animate twinke_btn">Apply
                                    Now</span></a></p>
                    </marquee>
                </div>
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


{{-- ══════════════════════════════════════════
     MOBILE HEADER (sticky top bar)
══════════════════════════════════════════ --}}
{{-- <div class="mobile-header">
    <div style="display:flex; align-items:center; justify-content:space-between;">
        <div class="header-logo">
            <a style="text-decoration: none" href="{{route('home')}}"><img src="{{ asset($site_settings->site_logo) }}" alt="Institute Logo"></a>
            <a style="text-decoration: none" href="{{route('home')}}">
                <div class="header-title logo">
                    <p class="sub" style="margin:0;">SITASRM <br> Institute of Management And Technology</p>
                </div>
            </a>
        </div>
        <div id="menu-toggle">
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24">
                <path fill="#dc1515" d="M3 4h18v2H3zm0 7h12v2H3zm0 7h18v2H3z" stroke-width="0.5" stroke="#dc1515" />
            </svg>
        </div>
    </div>
</div> --}}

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



{{-- ══════════════════════════════════════════
     MOBILE OVERLAY (background dim)
══════════════════════════════════════════ --}}
<div id="menu-overlay"></div>


{{-- ══════════════════════════════════════════
     MOBILE SIDE MENU
══════════════════════════════════════════ --}}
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

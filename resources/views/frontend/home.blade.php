@extends('frontend.layout')
@section('title', "India's Best PGDM College in Delhi-NCR |")
@section('css')
    <link rel="stylesheet" href="{{ asset('css/blog-cards.css') }}?v=4.1">
    <link rel="stylesheet" href="{{ asset('css/home-styles.css') }}?v=4.1">
    <link rel="stylesheet" href="{{ asset('css/home-styles2.css') }}?v=4.1">
    <link rel="stylesheet" href="{{ asset('css/video-player.css') }}?v=2">
    <link rel="stylesheet" href="{{ asset('css/home-responsive.css') }}?v=3">
    <link rel="stylesheet" href="{{ asset('css/new-home-styles.css') }}?v=5">
    <style>
        .banner-img {
            width: 100%;
            height: 75vh;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        .home-about-section {
            display: flex;
            align-items: flex-start;

            flex-direction: row;
        }

        .custom-info-card {
            display: flex;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            height: 220px;
            /* SMALL CARD HEIGHT */
        }

        /* IMAGE */
        .custom-info-image {
            width: 50%;
            flex-shrink: 0;
        }

        .custom-info-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* CONTENT */
        .custom-info-content {
            width: 50%;
            padding: 18px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .custom-info-content h5 {
            font-size: 20px;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 10px;
        }

        .custom-info-content p {
            font-size: 15px;
            line-height: 1.6;
            color: #555;
            margin: 0;
        }

        .content-side {
            padding-left: 40px;
        }

        /* Mobile */

        @media(max-width:768px) {

            .banner-img {
                height: auto;
                object-fit: contain;
            }

            .home-about-section {
                flex-direction: column-reverse;
            }

            .custom-info-card {
                flex-direction: column;
                height: auto;
            }

            .custom-info-image {
                width: 100%;
                height: 200px;
            }

            .custom-info-content {
                width: 100%;
            }

            .content-side {
                padding-left: 12px;
            }

        }
    </style>
@endsection

@section('main_content')
    <div data-elementor-type="wp-post" data-elementor-id="304" class="elementor elementor-304"
        style="background-color: #fff;">
        {{-- <div id="fullscreenCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">

            <!-- Slides -->
            <div class="carousel-inner">

                <div class="carousel-item active">
                    <div class="video-wrapper">
                        <video autoplay loop muted>
                            <source src="images/simt_video.mp4" type="video/mp4">
                        </video>
                        <div class="video-overlay"></div> <!-- Overlay div -->
                    </div>
                    <div class="crausel-content">
                        <h2>Preparing Leaders & Technocrats <br> for Tomorrow!</h2>
                        <i>"Leading through constantly shifting landscape. Our Institute equips leaders to create a
                            sustainable and
                            informed future."</i>
                    </div>
                </div>

            </div>
        </div> --}}

        <div id="fullscreenCarousel" class="carousel slide carousel-fade home-hero-carousel" data-bs-ride="carousel"
            data-bs-interval="5000">

            <!-- Slides -->
            <div class="carousel-inner">
                @forelse(($homeBannerSlides ?? collect()) as $index => $slide)
                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }} home-hero-slide is-{{ $slide->media_type }}"
                        style="height: max-content; max-height:75vh;">
                        @if ($slide->media_type === 'video')
                            @php
                                $videoExtension = strtolower(pathinfo($slide->media_path, PATHINFO_EXTENSION));
                                $videoMimeType = in_array($videoExtension, ['webm', 'ogg'])
                                    ? 'video/' . $videoExtension
                                    : 'video/mp4';
                            @endphp
                            <video autoplay loop muted playsinline>
                                <source src="{{ asset($slide->media_path) }}" type="{{ $videoMimeType }}">
                            </video>
                        @else
                            {{-- <img src="{{ asset($slide->media_path) }}" alt="{{ $slide->title ?: 'Home Banner' }}"> --}}

                            <div style="height: 100%; width:100%; background:red;"></div>
                        @endif

                        @if ($slide->title || $slide->subtitle || $slide->description || ($slide->button_text && $slide->button_url))
                            <div class="crausel-content">
                                @if ($slide->subtitle)
                                    <span class="home-hero-subtitle">{{ $slide->subtitle }}</span>
                                @endif
                                @if ($slide->title)
                                    <h2>{{ $slide->title }}</h2>
                                @endif
                                @if ($slide->description)
                                    <i>{{ $slide->description }}</i>
                                @endif
                                @if ($slide->button_text && $slide->button_url)
                                    <div class="mt-3">
                                        <a href="{{ $slide->button_url }}"
                                            class="btn btn-primary_2">{{ $slide->button_text }}</a>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                    {{-- @empty
                    <div class="carousel-item active home-hero-slide is-image simt-banner">

                        <div class="banner-bg" style="background-image: url('{{ asset('images/simt_banner2.webp') }}');">
                        </div>

                    </div>
                @endforelse --}}
                @empty
                    <div class="carousel-item active home-hero-slide is-image">

                        <img src="{{ asset('images/simt_banner2.webp') }}" alt="SIMT Banner" class="banner-img"
                            fetchpriority="high" width="100%" height="100%">

                    </div>
                @endforelse
            </div>

            @php
                $slidesCount = ($homeBannerSlides ?? collect())->count();
                $showControls = $slidesCount > 1 || $slidesCount == 0;

            @endphp

            @if ($showControls)
                <!-- Controls -->
                <button class="crausel-btn carousel-control-prev" type="button" data-bs-target="#fullscreenCarousel"
                    data-bs-slide="prev" style="background: none;">
                    <span class="carousel-control-prev-icon"
                        style="color: #000 !important; background-color:transparent !important;"></span>
                </button>
                <button class="crausel-btn carousel-control-next" type="button" data-bs-target="#fullscreenCarousel"
                    data-bs-slide="next" style="background: none;">
                    <span class="carousel-control-next-icon" style="color: #000 !important;"></span>
                </button>
            @endif
        </div>

        @php
            $helpline_contact = \App\Models\AdmissioneContact::all()->pluck('contact_number')->toArray();
            $contacts_string = implode(' | ', $helpline_contact);
        @endphp
        @if (count($helpline_contact) > 0)
            <marquee behavior="loop" direction="left" style="padding: 10px; color:#324A7D; font-weight:bold;">Admission
                Helpline :- {{ $contacts_string }}</marquee>
        @endif


        <section class="feature-section py-0">
            <div class="container">
                <div class="row g-0 d-flex home-features-box">

                    <!-- Card 1 -->
                    <div class="col-lg-3 col-sm-12">
                        <div class="home-feature-card light">
                            <h4>Lead with Purpose</h4>
                            <p>
                                Sharpen your critical thinking and values with our leading PGDM programme to navigate
                                complex business landscapes with integrity.
                            </p>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="col-lg-3 col-sm-12">
                        <div class="home-feature-card">
                            <h4>Learn by Doing</h4>
                            <p>
                                From internships to collaborative case studies, our experiential approach ensures you gain
                                the practical grit required for real-world corporate success.
                            </p>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="col-lg-6 col-sm-12">
                        <div class="home-feature-card dark">
                            <h4 class="text-light">Innovate at Scale</h4>
                            <p>
                                Integrating AI and advanced analytics into your education equips you to create a
                                significant, technology-focused impact from the very first day of your journey.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>


        <section class="about-hero">
            <div class="container">
                <div class="row align-items-star home-about-section">

                    <!-- LEFT IMAGE -->
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <div class="about-img-wrapper">

                            <!-- Background box -->
                            <div class="img-bg-box animate fade-up"></div>

                            <!-- Image -->
                            <img src="{{ asset('images/simt_about-home.webp') }}"
                                srcset=" {{ asset('images/simt_about-home.webp') }} 600w, {{ asset('images/simt_about-home.webp') }} 1200w"
                                alt="Students welcoming" width="1200" height="675" fetchpriority="high" loading="eager"
                                class="img-fluid rounded shadow main-img">
                        </div>
                    </div>

                    {{-- <div class="col-1"></div> --}}

                    <!-- RIGHT CONTENT -->
                    <div class="col-lg-6">

                        <h5 class="fw-bold mb-2 animate fade-up">About Us</h5>

                        <h2 class="fw-bold mb-3">
                            Shaping Future Business Leaders with Industry-Driven PGDM Education
                        </h2>

                        <p class="text-muted animate" style="line-height:1.6">
                            {{ env('COLLEGE_NAME') }} (SHRI KRISHNA EDUCATIONAL SOCIETY) connects academic theory with
                            corporate
                            practice. The industry-relevant PGDM programme combines hands-on experience, use of
                            technology and analytics to develop leaders who embody both ethics and innovation.

                            <br><br>

                            Through in-depth case analysis and direct engagement with industry professionals,
                            {{ env('COLLEGE_NAME') }} (SHRI KRISHNA EDUCATIONAL SOCIETY) prepares students to become
                            strategic thinkers.
                            By joining a dynamic group of students where creativity and innovation are the norm,
                            you will be equipped to confidently lead the future of international business.
                        </p>


                        <!-- Buttons -->
                        <div class="custom-btn-wrapper">
                            <a class="elementor-button elementor-button-link elementor-size-sm mb-2 custom-yellow"
                                href="{{ route('apply_now') }}">
                                <span class="elementor-button-content-wrapper">
                                    <span class="elementor-button-text fw-bold text-black">Admissions Open</span>
                                </span>
                            </a>

                            <a class="elementor-button elementor-button-link elementor-size-sm mb-2"
                                onclick="openBrochurePopup()" href="javascript:void(0)">
                                <span class="elementor-button-content-wrapper">
                                    <span class="elementor-button-text">Download Brochure</span>
                                </span>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </section>



        <section class=" py-5" id="stats_section">
            <div class="container">
                <div class="row text-center align-items-center">

                    <!-- Item 1 -->
                    <div class="col-lg-3 col-md-6 stat-item">
                        <h2 class="stat-number counter" data-target="24" data-suffix="/7">0</h2>
                        <p class="stat-text">Learning Hubs</p>
                    </div>

                    <!-- Item 2 -->
                    <div class="col-lg-3 col-md-6 stat-item">
                        <h2 class="stat-number counter" data-target="100" data-suffix="%">0</h2>
                        <p class="stat-text">Placement Assistance</p>
                    </div>

                    <!-- Item 3 -->
                    <div class="col-lg-3 col-md-6 stat-item">
                        <h2 class="stat-number counter" data-target="25">0+</h2>
                        <p class="stat-text">Industry Collaborations*</p>
                    </div>

                    <!-- Item 4 -->
                    <div class="col-lg-3 col-md-6 stat-item">
                        <h2 class="stat-number counter" data-target="14">0</h2>
                        <p class="stat-text">Students Engagement Clubs*</p>
                    </div>

                </div>
            </div>
        </section>

        <div class="elementor-element elementor-element-6aec9e8 e-flex e-con-boxed e-con e-parent e-lazyloaded"
            style="background-image: url('images/simt_elon-home.webp');" data-id="6aec9e8" data-element_type="container"
            data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
            <div class="e-con-inner">
                <div class="elementor-element elementor-element-2003ee3 e-flex e-con-boxed e-con e-child"
                    data-id="2003ee3" data-element_type="container">
                    <div class="e-con-inner">
                        <div class="elementor-element elementor-element-26e82ad elementor-widget elementor-widget-heading animated fadeInUp"
                            data-id="26e82ad" data-element_type="widget"
                            data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}"
                            data-widget_type="heading.default">
                            <div class="elementor-widget-container">
                                <h2 class="elementor-heading-title elementor-size-default">“The first step is to establish
                                    that something is possible; then probability will occur”.</h2>
                                <br><i class="elementor-heading-title elementor-size-default">-Elon Musk</i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <section class="container px-4">
            <!-- Title -->
            <div class="my-4">
                <p class="text-muted mb-1 fw-semibold text-center">Our Flagship Programme</p>
                <h3 class="fw-bold text-center mb-4">Post Graduate Diploma in Management (PGDM)</h3>
            </div>

            <!-- Programme Focus -->

            <div class="row pgdm-section align-items-start">

                <!-- Left Image -->
                <div class="col-lg-6 image-side">
                    <img src="{{ asset('images/simt_pgdm_home2.webp') }}" alt="SIMT PGDM" width="1000" height="700"
                        loading="eager" fetchpriority="high">
                </div>
                {{-- <div class="col-lg-1"></div> --}}

                <!-- Right Content -->
                <div class="col-lg-6 content-side mb-3">

                    <p class="text-muted">
                        The two-year full-time PGDM programme at {{ env('COLLEGE_NAME') }} is designed to develop
                        managerial
                        competence across multiple functional domains while providing flexibility for
                        specialisation based on career goals.
                    </p>

                    <p class="fw-semibold">The programme focuses on:</p>

                    <ul class="pgdm-list">
                        <li>Strong conceptual and analytical foundations</li>
                        <li>Strategic decision-making abilities</li>
                        <li>Leadership and innovation mindset</li>
                        <li>Industry-oriented learning approach</li>
                        <li>Ethical and socially responsible management practices</li>
                    </ul>

                    <p class="text-muted">
                        Students gain hands-on exposure through internships, projects, collaborative learning,
                        and multidisciplinary business problem-solving.
                    </p>

                </div>

            </div>



            <section class="eligibility-section py-4">
                <div class="container">

                    <!-- Heading -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h3 class="section-title">Programme Highlights</h3>
                        </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row align-items-start g-4">

                        <!-- Eligibility -->
                        <div class="col-lg-6">
                            <div class="info-box d-flex animate fade-up">
                                <div class="icon-circle">
                                    <i class="bi bi-mortarboard-fill"></i>
                                </div>
                                <div>
                                    <ul style="text-align: left;">
                                        <li>Industry-relevant curriculum with modern business tools</li>
                                        <li>Specialisations aligned with emerging career opportunities</li>
                                        <li>Case studies, simulations, and experiential learning</li>
                                        <li>Summer Internship for practical exposure</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Duration -->
                        <div class="col-lg-6">
                            <div class="info-box d-flex animate fade-up">
                                <div class="icon-circle">
                                    <i class="bi bi-mortarboard-fill"></i>
                                </div>
                                <div>
                                    <ul style="text-align: left;">
                                        <li>Multidisciplinary Action Project (MAP)</li>
                                        <li>Focus on analytics, AI, and the digital business environment</li>
                                        <li>Leadership and personality development training</li>
                                        <li>Career readiness and professional skill enhancement</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        </section>

        <section class="learning-section">
            <div class="container-fluid p-0 py-3">
                <div class="row g-0 align-items-center">

                    <!-- Left Image -->
                    <div class="col-lg-6">
                        <div class="learning-image">
                            <img src="{{ asset('images/simt_learning-home.webp') }}" alt="SIMt Learning Approach"
                                class="img-fluid w-100">
                        </div>
                    </div>

                    <!-- Right Content -->
                    <div class="col-lg-6">
                        <div class="learning-content">

                            <h2>Learning Approach</h2>

                            <p class="subtitle">
                                Our teaching methodology goes beyond traditional classroom learning.
                            </p>

                            <ul>
                                <li>Case-based learning</li>
                                <li>Group discussions and presentations</li>
                                <li>Industry projects</li>
                                <li>Practical simulations</li>
                                <li>Experiential learning</li>
                                <li>Collaborative teamwork</li>
                                <li>Continuous evaluation</li>
                            </ul>

                            <p class="desc">
                                This approach helps students develop problem-solving skills, decision-making abilities, and
                                leadership qualities.
                            </p>

                            <div class="btn-group-custom">
                                <a class="elementor-button elementor-button-link elementor-size-sm mb-2"
                                    href="javascript:void(0)">
                                    <span class="elementor-button-content-wrapper">
                                        <span class="elementor-button-text">Know More</span>
                                    </span>
                                </a>
                                <a class="elementor-button elementor-button-link elementor-size-sm mb-2"
                                    onclick="openBrochurePopup()" href="javascript:void(0)">
                                    <span class="elementor-button-content-wrapper">
                                        <span class="elementor-button-text">Download Brochure</span>
                                    </span>
                                </a>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>


        <div class="container mb-5">
            <div class="row align-items-center">

                <!-- LEFT SIDE TEXT -->
                <div class="col-lg-6 col-md-6 col-12 mb-4 mb-md-0">
                    <h2 class="fw-bold">
                        Step Inside Our World <br>
                        To Get World-class Campus Experience. <br> Existing and Future Blocks.
                    </h2>

                    <p class="mt-3">
                        {{ env('COLLEGE_NAME') }} is a place where innovation meets ambition—
                        cutting-edge labs, industry-driven learning, and a campus built for future pioneers.
                    </p>
                </div>


                <div class="col-lg-6 col-md-6 col-12">
                    <div class="video-wrapper position-relative"
                        style="border:1px solid #ccc; border-radius:12px; box-shadow:0.1rem .1rem 10px rgba(0,0,0,0.5); overflow:hidden; background:#000; min-height:20rem;">

                        <!-- ── Main Video ── -->
                        <video id="mainVideo" autoplay muted loop playsinline class="w-100 rounded"
                            style="min-height:17rem; display:block;">
                            <source src="{{ asset('images/simt-video.mp4') }}" type="video/mp4">
                        </video>


                        <!-- ── Custom Controls Overlay ── -->
                        <div class="custom-video-controls" id="mainControls">

                            <!-- Top Right: Zoom IN button -->
                            <button class="ctrl-btn zoom-in-btn" id="zoomInBtn" title="Zoom In">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <circle cx="11" cy="11" r="7" />
                                    <line x1="11" y1="8" x2="11" y2="14" />
                                    <line x1="8" y1="11" x2="14" y2="11" />
                                    <line x1="16.5" y1="16.5" x2="21" y2="21" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <p class="text-right" style="text-align: right; font-size:8px;">Disclaimer: Artistic Impressions</p>
                </div>

                <div class="zoom-modal-overlay" id="zoomOverlay">
                    <div class="zoom-modal-box" id="zoomBox">

                        <!-- Modal Header -->
                        <div class="zoom-modal-header">
                            <button class="zoom-close-btn" id="zoomCloseBtn" title="Close">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <line x1="18" y1="6" x2="6" y2="18" />
                                    <line x1="6" y1="6" x2="18" y2="18" />
                                </svg>
                            </button>
                        </div>

                        <!-- Zoomed Video -->



                        <div style="position:relative; background:#000; border-radius:0 0 12px 12px; overflow:hidden;">
                            <video id="zoomVideo" playsinline style="width:100%; display:block; max-height:90vh;">
                                <source id="zoomSource" src="" type="video/mp4">
                            </video>

                            <!-- Zoom Modal Controls -->
                            <div class="custom-video-controls" id="zoomControls">

                                <!-- Zoom OUT button -->
                                <button class="ctrl-btn zoom-out-btn" id="zoomOutBtn" title="Close Zoom"
                                    style="display: none;">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="11" cy="11" r="7" />
                                        <line x1="8" y1="11" x2="14" y2="11" />
                                        <line x1="16.5" y1="16.5" x2="21" y2="21" />
                                    </svg>
                                </button>

                                <div class="ctrl-bar" style="display: none">
                                    <button class="ctrl-btn" id="zoomPlayBtn" title="Play/Pause">
                                        <svg class="icon-play" viewBox="0 0 24 24" fill="currentColor">
                                            <polygon points="5,3 19,12 5,21" />
                                        </svg>
                                        <svg class="icon-pause" viewBox="0 0 24 24" fill="currentColor"
                                            style="display:none">
                                            <rect x="6" y="4" width="4" height="16" />
                                            <rect x="14" y="4" width="4" height="16" />
                                        </svg>
                                    </button>

                                    <div class="ctrl-progress-wrap">
                                        <input type="range" class="ctrl-progress" id="zoomProgress" value="0"
                                            min="0" step="0.1">
                                        <div class="ctrl-progress-fill" id="zoomFill"></div>
                                    </div>

                                    <span class="ctrl-time" id="zoomTime">0:00</span>

                                    <button class="ctrl-btn" id="zoomMuteBtn" title="Mute/Unmute">
                                        <svg class="icon-mute-off" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2">
                                            <polygon points="11,5 6,9 2,9 2,15 6,15 11,19" />
                                            <path d="M15.54 8.46a5 5 0 0 1 0 7.07" />
                                        </svg>
                                        <svg class="icon-mute-on" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" style="display:none">
                                            <polygon points="11,5 6,9 2,9 2,15 6,15 11,19" />
                                            <line x1="23" y1="9" x2="17" y2="15" />
                                            <line x1="17" y1="9" x2="23" y2="15" />
                                        </svg>
                                    </button>

                                    <button class="ctrl-btn" id="zoomFullBtn" title="Fullscreen">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="15,3 21,3 21,9" />
                                            <polyline points="9,21 3,21 3,15" />
                                            <line x1="21" y1="3" x2="14" y2="10" />
                                            <line x1="3" y1="21" x2="10" y2="14" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        @include('frontend.mobileoverlay')



        <section class="academic-features py-5">
            <div class="container">

                <h4 class="animate fade-up text-center">Why Study Here</h4>
                <h2 class="animate fade-up section-title text-center">Blueprint for Professional Success</h2>

                <div class="row g-4">

                    <!-- Card 1 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="feature-card animate fade-up">
                            <div class="feature-icon">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <h5 class="text-light">Framework of Academic Excellence</h5>
                            <p>
                                The PGDM program aims to provide a rigorous course of study that helps students develop a
                                strong conceptual foundation, analytical thinking skills, leadership ability, and the
                                ability to make ethical decisions within the context of an evolving business world.
                            </p>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="feature-card animate fade-up">
                            <div class="feature-icon">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <h5 class="text-light">Industry-Integrated Curriculum</h5>
                            <p>
                                Core management knowledge will be combined with flexibility in the area of specialisation
                                and hands-on opportunities through internships, projects, and experiential learning
                                activities to prepare students for new developments in corporate environments.
                            </p>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="feature-card animate fade-up">
                            <div class="feature-icon">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <h5 class="text-light">Experiential Learning Approach</h5>
                            <p>
                                Utilising case studies, simulations, group projects and real-world business projects as
                                tools for developing practical problem-solving skills and managerial effectiveness beyond
                                the classroom setting.
                            </p>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="feature-card animate fade-up">
                            <div class="feature-icon">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <h5 class="text-light">Future-Ready Skill Development</h5>
                            <p>
                                Application of analytical business practices, AI-integrated technologies, and digitalised
                                tools to develop the necessary workforce skills to help students make data-driven decisions
                                and prepare for new global business environments.
                            </p>
                        </div>
                    </div>

                    <!-- Card 5 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="feature-card animate fade-up">
                            <div class="feature-icon">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <h5 class="text-light">Collaborative Learning Environment</h5>
                            <p>
                                {{ env('COLLEGE_NAME') }} fosters a collaborative Learning Environment where students are
                                encouraged to work
                                together to learn from one another, innovate, develop their leadership capabilities and
                                support holistic professional development goals.
                            </p>
                        </div>
                    </div>

                    <!-- Card 6 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="feature-card animate fade-up">
                            <div class="feature-icon">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <h5 class="text-light">Industry Mentorship & Corporate Connect</h5>
                            <p>
                                Gain access to industry leaders and experts via guest speakers, mentees, corporate
                                workshops, and networking. Experience real-world business problems, develop confidence as a
                                professional, and prepare for successful careers that are in line with the latest industry
                                standards.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </section>


        <section class="mv-section">
            <div class="mv-container container">

                <!-- LEFT CONTENT -->
                <div class="mv-left">

                    <h2>Designing A Smarter Tomorrow</h2>

                    <div class="mv-box animate fade-up">
                        <div class="mv-icon">
                            <i class="bi bi-mortarboard"></i>
                        </div>
                        <div class="mv-content">
                            <h3>Our Mission</h3>
                            <p>
                                To empower aspiring and next-generation leaders with transformative learning
                                experiences that integrate sustainability, analytical thinking, and innovation,
                                enabling them to thrive in a rapidly progressing corporate world.
                            </p>
                        </div>
                    </div>

                    {{-- <hr> --}}

                    <div class="mv-box animate fade-up">
                        <div class="mv-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <div class="mv-content">
                            <h3>Our Vision</h3>
                            <p>
                                To be a globally recognized hub for leadership incubation is our vision. We aim
                                to foster agile, ethical, and forward-thinking professionals, empowering them to
                                drive sustainable business transformations.
                            </p>
                        </div>
                    </div>

                </div>

                <!-- RIGHT IMAGE -->
                <div class="mv-right">
                    <picture>

                        <!-- MOBILE -->
                        <source media="(max-width: 768px)"
                            srcset="{{ asset('images/simt_designing-home_resized.webp') }}">

                        <!-- TABLET -->
                        <source media="(max-width: 1200px)"
                            srcset="{{ asset('images/simt_designing-home_resized.webp') }}">

                        <!-- DESKTOP -->
                        <img src="{{ asset('images/simt_designing-home.webp') }}" alt="Students" width="560"
                            height="560" class="img-fluid">

                    </picture>

                    <div class="mv-quote animate fade-up">
                        “College is the meeting point where the river of your dreams meets the river of your realities.”
                    </div>
                </div>

            </div>
        </section>


        {{-- <section class="campus-section">
            <div class="container px-3">
                <div class="row align-items-center">

                    <!-- Left Content -->
                    <div class="col-lg-5">
                        <p class="campus-subtitle animate fade-up">CAMPUS LIFE</p>

                        <h2 class="campus-title animate fade-up">
                            Your <br>
                            <span class="campus-highlight">Second Home</span>
                        </h2>
                    </div>

                    <!-- Right Content -->
                    <div class="col-lg-6 offset-lg-1">
                        <div class="campus-list">
                            <li>Tech-powered campus with smart labs.</li>
                            <li>Vibrant community with clubs and events.</li>
                            <li>Comfortable living: safe accommodation, premium dining.</li>
                            <li>Wi-Fi across the 6.81-acre campus.</li>
                            <li>Counseling and health services for your well-being.</li>
                            <li>Build connections in a thriving student community.</li>
                            <li>Convenient transport facilities.</li>
                        </div>
                    </div>

                </div>
            </div>
        </section> --}}


        <section class="campus-life-section">

            <!-- OVERLAY -->
            <div class="campus-overlay"></div>

            <div class="container position-relative">

                <div class="row align-items-center">

                    <!-- LEFT SIDE -->
                    <div class="col-lg-3">

                        <div class="campus-side-heading">

                            <span class="mini-title">
                                Life Beyond Classrooms
                            </span>

                            <h2 classs="text-white">
                                <span class="text-white fw-bold">Campus</span> <br>
                                <strong>Life</strong>
                            </h2>

                            <div class="heading-line"></div>

                        </div>

                    </div>

                    <!-- RIGHT CONTENT -->
                    <div class="col-lg-9">

                        <div class="campus-content">

                            <p class="campus-text">
                                The campus life at SITASRM Institute of Management And Technology is vibrant and useful in
                                molding the day-to-day experience of students. Some of these are:
                            </p>

                            <ul class="campus-list">
                                <li class="animate fade-up">Tech-powered campus with smart labs.</li>
                                <li class="animate fade-up">Vibrant community with clubs and events.</li>
                                <li class="animate fade-up">Comfortable living: safe accommodation, premium dining.</li>
                                <li class="animate fade-up">Wi-Fi across the 6.81-acre campus.</li>
                                <li class="animate fade-up">Counseling and health services for your well-being.</li>
                                <li class="animate fade-up">Build connections in a thriving student community.</li>
                                <li class="animate fade-up">Convenient transport facilities.</li>

                            </ul>

                        </div>

                    </div>

                </div>

            </div>

        </section>



        {{-- <div class="container py-4 mt-4">
            <h3 class="choice-text text-center">Why SITASRM Institute of Management And Technology is the Best Choice?</h3>

            <div class="container my-1 mb-5">
                <div class="row g-4 p-2 align-items-center">
                    <div class="col-md-6" data-aos="fade-right">
                        <div class="card flex-md-row mb-4 shadow-sm h-md-250" style="overflow: hidden;">
                            <img src="{{ asset('images/img_1.webp') }}" alt="Student Writing"
                                style="width:100%; min-width:320px; max-width:320px; height:250px;" width="300" height="400"
                                alt="Industry-Integrated Learning">
                            <div class="card-body d-flex flex-column align-items-start">
                                <strong class="mb-0 fw-bold">
                                    Industry-Integrated Learning
                                </strong>
                                <p class="card-text mb-auto">Master the modern market with analytics, AI tools, and
                                    real-world
                                    projects for immediate global impact.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6" data-aos="fade-left">
                        <div class="card flex-md-row mb-4 shadow-sm h-md-250" style="overflow: hidden;">
                            <img src="{{ asset('images/img_2.webp') }}" alt="Student Writing"
                                style="width:100%; min-width:320px; max-width:320px; height:250px;" width="300" height="400" alt="Expert Faculty">
                            <div class="card-body d-flex flex-column align-items-start">
                                <strong class="mb-0 fw-bold">
                                    Expert Faculty
                                </strong>
                                <p class="card-text mb-auto">Benefit from the Industry Professionals and best educators
                                    around a
                                    country away.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4 p-2 align-items-center">
                    <div class="col-md-6" data-aos="fade-right">                       
                        <div class="card flex-md-row mb-4 shadow-sm h-md-250" style="overflow: hidden;">
                            <img src="{{ asset('images/img_3.webp') }}" alt="Student Writing"
                                style="width:100%; min-width:320px; max-width:320px; height:250px;" width="300" height="400"
                                alt="Multidisciplinary Action Projects (MAP)">
                            <div class="card-body d-flex flex-column align-items-start">
                                <strong class="mb-0 fw-bold">
                                    Multidisciplinary Action Projects (MAP)
                                </strong>
                                <p class="card-text mb-auto">Engage in high-impact projects designed to integrate knowledge
                                    across
                                    diverse domains to solve real-world business challenges.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6" data-aos="fade-left">                        
                        <div class="card flex-md-row mb-4 shadow-sm h-md-250" style="overflow: hidden;">
                            <img src="{{ asset('images/global_perspective.webp') }}" alt="Student Writing"
                                style="width:100%; min-width:320px; max-width:320px; height:250px;" width="300" height="400"
                                alt="Global Perspective">
                            <div class="card-body d-flex flex-column align-items-start">
                                <strong class="mb-0 fw-bold">
                                    Global Perspective
                                </strong>
                                <p class="card-text mb-auto">Participate in collaborative international activities to
                                    develop the
                                    cross-cultural sensitivity required for a globalised economy.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div> --}}

        <div class="container my-4 mb-5">

            <div class="row g-4">

                <!-- CARD -->
                <div class="col-lg-6">
                    <div class="custom-info-card">

                        <div class="custom-info-image">
                            <img src="{{ asset('images/img_1.webp') }}" alt="Industry-Integrated Learning">
                        </div>

                        <div class="custom-info-content">
                            <h5>Industry-Integrated Learning</h5>

                            <p>
                                Master the modern market with analytics,
                                AI tools, and real-world projects for
                                immediate global impact.
                            </p>
                        </div>

                    </div>
                </div>

                <!-- CARD -->
                <div class="col-lg-6">
                    <div class="custom-info-card">

                        <div class="custom-info-image">
                            <img src="{{ asset('images/img_2.webp') }}" alt="Expert Faculty">
                        </div>

                        <div class="custom-info-content">
                            <h5>Expert Faculty</h5>

                            <p>
                                Benefit from the Industry Professionals
                                and best educators around a country away.
                            </p>
                        </div>

                    </div>
                </div>

                <!-- CARD -->
                <div class="col-lg-6">
                    <div class="custom-info-card">

                        <div class="custom-info-image">
                            <img src="{{ asset('images/img_3.webp') }}" alt="MAP">
                        </div>

                        <div class="custom-info-content">
                            <h5>
                                Multidisciplinary Action Projects (MAP)
                            </h5>

                            <p>
                                Engage in high-impact projects designed
                                to integrate knowledge across diverse
                                domains to solve real-world business
                                challenges.
                            </p>
                        </div>

                    </div>
                </div>

                <!-- CARD -->
                <div class="col-lg-6">
                    <div class="custom-info-card">

                        <div class="custom-info-image">
                            <img src="{{ asset('images/global_perspective.webp') }}" alt="Global Perspective">
                        </div>

                        <div class="custom-info-content">
                            <h5>Global Perspective</h5>

                            <p>
                                Participate in collaborative international
                                activities to develop the cross-cultural
                                sensitivity required for a globalised economy.
                            </p>
                        </div>

                    </div>
                </div>

            </div>

        </div>
        <!--Blogs-->

        @if (isset($latest_blogs) && count($latest_blogs) > 0)
            <section class="container mb-2">
                <div>
                    <h2>Latest Articles</h2>
                </div>

                <div class="row">
                    @foreach ($latest_blogs as $blog)
                        <div class="col-lg-4 p-2">
                            <a href="{{ route('blogs.details', $blog->seo_url) }}" class="text-decoration-none">

                                <div class="card blog-card border-0"
                                    style="border-radius: 0; box-shadow:.1rem .1rem 8px rgba(0, 0, 0, 0.5)">

                                    <div class="card-body">

                                        <!-- Date Badge (Optional - Top Right) -->
                                        <div class="blog-date-badge">
                                            {{ $blog->created_at->format('d') }}
                                            <span>{{ $blog->created_at->format('M Y') }}</span>
                                        </div>

                                        <div style="padding-right: 100px">
                                            <h4 class="blog-title">
                                                {{ $blog->blog_title }}
                                            </h4>
                                        </div>

                                        <a href="{{ route('blogs.details', $blog->seo_url) }}" class="color-primary">Read
                                            More <i class="bi bi-arrow-right"></i></a href="">

                                    </div>

                                    <!-- Image Section -->
                                    <div class="blog-image-wrapper">
                                        <img src="{{ $blog->image }}" alt="blog image" width="600px" height="338px">
                                    </div>

                                </div>

                            </a>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
        <section class="hero-section d-flex align-items-center">

            <div class="parallax-bg"></div>

            <div class="container">
                <div class="row justify-content-end">
                    <div class="col-lg-8 col-md-9">

                        <h2 class="hero-title text-light animate fade-up">
                            Cultivate Creativity Via Academic Flexibility
                        </h2>

                        <p class="hero-subtitle animate fade-up">
                            Innovation requires the freedom to explore diverse domains. Our structure allows you to tailor
                            your expertise to your unique career goals:
                        </p>

                        <ul class="hero-list animate fade-up">
                            <li><strong>Dual Specialisation:</strong> Choose from Majors and Minors...</li>
                            <li><strong>Creative Problem Solving:</strong> Enrol in specialised electives...</li>
                            <li><strong>Entrepreneurial Mindset:</strong> Develop the skills...</li>
                        </ul>

                        {{-- <a href="{{ route('contact') }}" class="btn hero-btn">
                            DON’T MISS OUT – CONNECT WITH US TODAY →
                        </a> --}}

                        <a class="elementor-button elementor-button-link elementor-size-sm mb-2 animate fade-up"
                            href="{{ route('contact') }}">
                            <span class="elementor-button-content-wrapper">
                                <span class="elementor-button-text">DON’T MISS OUT – CONNECT WITH US TODAY →</span>
                            </span>
                        </a>

                    </div>
                </div>
            </div>
        </section>


    </div>


    @section('target-x')
        {{-- <script id="targetx-enquiry-script" data-context="SIMT" data-heading="Admissions Open 2025" data-bgcolor="black" src="https://enquirywidget.targetx.in/assets/7/targetx_widget.js" defer></script> --}}
    @endsection

    {{-- <script>
    window.addEventListener("scroll", function () {
        const bg = document.querySelector(".parallax-bg");

        if (!bg) return;

        let offset = window.scrollY;

        // 🔥 Controlled movement (no overflow bug)
        bg.style.transform = `translateY(${offset * 0.2}px)`;
    });
</script> --}}


    <script src="{{ asset('js/homs-js.js') }}?v=4.1"></script>
    <script src="{{ asset('js/video-popup.js') }}?v=4.1"></script>

@endsection

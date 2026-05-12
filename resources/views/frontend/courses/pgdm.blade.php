@extends('frontend.layout')
@section('title', 'PGDM Colleges in Greater Noida | 2-Year Full-Time MBA Alternative - SIMT')
@section('description',
    "Enroll in SIMT's 2-year full-time PGDM Colleges at Greater Noida, dual
    specialization in Finance, Marketing, Business Analytics & more. Admissions open 2026-28. Apply now.")
@section('twdescription',
    '2-year full-time PGDM with dual specialization options in Finance, Marketing, Business
    Analytics, HRM & more. Industry-focused curriculum across 6 trimesters. Apply to SIMT, Greater Noida.')
@section('fbdescription',
    '2-year full-time PGDM with dual specialization. Finance, Marketing, Business
    Analytics & more. Apply now at SIMT, Greater Noida.')

@section('css') 
    <link rel="stylesheet" href="{{ asset('css/test-form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/accordion.css') }}">
    <style>
        a{
            text-decoration: none !important;
        }
        .content {
            margin: 20px;
            scroll-margin-top: 200px;
        }

        .eligibility li {
            list-style: none;
            /* Remove default bullet */
            padding-left: 30px;
            /* Space for the icon */
            position: relative;
            margin: 20px 0;
        }

        .content ul li {
            margin: 20px 0;
        }

        .eligibility li::before {
            content: "";
            position: absolute;
            left: 0;
            top: 44%;
            transform: translateY(-50%);
            width: 24px;
            /* Larger size */
            height: 24px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='black'%3E%3Cpath d='M10 7l5 5-5 5V7z'/%3E%3C/svg%3E");
            background-size: contain;
            background-repeat: no-repeat;
        }

        .boxes {
            display: flex;
            gap: 10px;
        }

        .box1 {
            border-right: 1px solid #888;
        }

        .box {
            min-width: 130px;
            display: flex;
            flex-direction: column;
        }

        .container {
            position: relative;
            scroll-margin-top: 200px;
        }

        .contact {
            padding: 10px;
            background-color: var(--e-global-color-primary) !important;
            color: #fff;
            display: flex;
            justify-content: flex-start;
            align-items: center;
            gap: 20px;
            border-radius: 10px;
        }

        .contact h4 {
            color: #fff;
        }

        .btn-contact {
            background-color: #fff !important;
            color: #000 !important;
            color: var(--e-global-color-primary) !important;
            border-radius: 10px !important;
            float: right !important;
        }

        .accreditation-section {
            padding: 40px 0px;
            background-color: transparent;
        }

        .accreditation-section h3 {
            font-size: 22px;
            font-weight: 700;
            color: #0c1e41;
            /* dark navy */
            margin-bottom: 30px;
        }

        .accreditation-logos {
            display: flex;
            justify-content: flex-start;
            flex-wrap: wrap;
            gap: 30px;
        }

        .accreditation-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            max-width: 150px;
        }

        .accreditation-item img {
            height: 60px;
            object-fit: contain;
            margin-bottom: 10px;
        }

        .accreditation-item p {
            margin: 0;
            font-size: 14px;
            font-weight: 500;
            color: #333;
            text-align: center;
        }

        .banner {
            height: 73vh;
            position: relative;
            display: flex;
            align-items: flex-end;
            padding: 2rem;
            color: white;

            background-position-x: center;
            background-position-y: center;
            background-repeat: no-repeat;
            background-size: cover;
        }


        .banner-2 {
            height: 73vh;
            position: relative;
            display: flex;
            justify-content: flex-start;
            align-items: center;
            padding: 2rem;
            color: white;
            background-position-x: center;
            background-position-y: center;
            background-repeat: no-repeat;
            background-size: cover;
        }

        .banner-dark {
            position: relative;
        }

        .baner-dark::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.4);
            /* Dark overlay */
            z-index: 1;
        }

        .banner-content2 {
            position: absolute;
            z-index: 2;
            max-width: 700px;
            color: white;
            padding: 20px;
            border-radius: 10px;
            left: 100px;
        }

        .banner-content2 h1, .banner-content2 h2 {
            color: #fff !important;
            font-size: 50px !important;
        }

        .banner-content2 h4 {
            color: #fff !important;
            font-size: 24px !important;
        }

        .navbar-box {
            position: sticky;
            top: 85px;
            margin-bottom: 100px;
            z-index: 994;
            background-color: #fff;
            padding: 5px;
        }

        @media screen and (max-width:768px) {
            .banner-2 {
                background-position-x: 35% !important;
            }

            .banner-content2 {
                position: absolute;
                z-index: 2;
                max-width: 350px;
                color: white;
                padding: 20px;
                border-radius: 10px;
                bottom: 0px;
                left: 0px;
                /* transform: translateY(-50%); */
            }

            .banner-content2 h1 {
                font-size: 24px !important;
            }

            .banner-content2 h4 {
                font-size: 16px !important;
            }

            .banner-content2 p {
                font-size: 12px !important;
            }

            .accreditation-item {
                max-width: 110px;
            }

            .elementor img {
                max-width: 138% !important;
            }

            .navbar ul li a {
                font-size: 12px !important;
            }

            .navbar-box {
                top: 130px !important;
                margin-bottom: 0;
            }

            .accreditation-section {
                padding: 30px 0 10px 0;
            }

            .contact {
                flex-direction: row;
            }

            .contact h4 {
                font-size: 14px !important;
            }

            .contact a {
                font-size: 12px !important;
                padding: 10px !important;
            }
        }

        


        .pgdm-section {
            background-color: #ffffff;
            /* golden background */
        }

        .section-title {
            font-weight: 600;
            color: #fff;
            letter-spacing: 1px;
        }

        .info-box {
            text-align: center;
        }

        .icon-circle {
            width: 60px;
            height: 60px;
            background: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px auto;
            font-size: 22px;
            color: #003366;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
        }

        .label {
            background-color: var(--e-global-color-accent);
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            padding: 6px 10px;
            border-radius: 5px;
            display: inline-block;
            margin-bottom: 5px;
        }

        .small-text {
            font-size: 12px;
            color: #333;
            margin-top: 5px;
        }

        .stat-box {
            position: relative;
            padding-top: 20px;
        }

        .top-line {
            width: 40px;
            height: 3px;
            background: #1e73be;
            /* Blue top line */
            margin: 0 auto 15px;
        }

        /* Card Base */
        .feature-card {
            position: relative;
            padding: 25px 15px;
            transition: all 0.35s ease;
            border-radius: 8px;
        }

        /* Smooth hover lift */
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
            background: #fff;
        }

        /* Top line animation */
        .top-line {
            width: 40px;
            height: 3px;
            background: #1e73be;
            margin: 0 auto 15px;
            transition: width 0.35s ease;
        }

        .feature-card:hover .top-line {
            width: 70px;
        }

        /* Icon styling */
        .feature-card .icon i {
            font-size: 24px;
            color: #e74c3c;
            transition: all 0.35s ease;
        }

        /* Icon animation */
        .feature-card:hover .icon i {
            transform: scale(1.2) rotate(5deg);
            color: #1e73be;
        }

        /* Title hover effect */
        .feature-card h6 {
            transition: color 0.3s ease;
        }

        .feature-card:hover h6 {
            color: #1e73be;
        }

        .stat-box .icon i {
            font-size: 22px;
            color: #e74c3c;
            /* Orange icon color */
        }

        .stat-box h6 {
            font-size: 16px;
        }

        .stat-box p {
            font-size: 13px;
            line-height: 1.4;
        }


        /* eligibility section */
        /* Section Background */
        .eligibility-section {
            background: #f4f4f4;
        }

        /* Heading */
        .section-title {
            font-size: 38px;
            font-weight: 700;
            color: #1f2d3d;
        }

        /* Info Box */
        .eligibility-section .info-box {
            align-items: flex-start;
        }

        /* Red Circle Icon */
        .eligibility-section .icon-circle {
            width: 75px;
            height: 75px;
            background: #b11f2a;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .eligibility-section .icon-circle i {
            font-size: 30px;
            color: #fff;
        }

        /* Paragraph Styling */
        .eligibility-section .info-box p {
            font-size: 17px;
            color: #5a5a5a;
            line-height: 1.7;
        }


        /* ================================
                Section Styling
                =================================*/

        .section-block {
            padding: 40px 0;
        }

        .section-title {
            font-weight: 600;
            margin-bottom: 10px;
        }

        .section-subtitle {
            font-size: 14px;
            color: #555;
            margin-bottom: 30px;
            max-width: 700px;
        }

        /* ================================
                Objective Box
                =================================*/

        .objective-box {
            padding: 15px 0;
        }

        .objective-box h6 {
            font-weight: 600;
            color: #1f3c88;
            margin-bottom: 10px;
        }

        .objective-box p {
            font-size: 14px;
            color: #444;
            line-height: 1.6;
        }

        /* underline like screenshot */
        .objective-box::after {
            content: "";
            display: block;
            width: 40px;
            height: 2px;
            background-color: #1f3c88;
            margin-top: 15px;
        }

        /* light background box for second section */
        .bg-light-box {
            background-color: #f5ebe7;
            padding: 40px;
            border-radius: 4px;
        }
    </style>
@endsection
@section('main_content')
    <div data-elementor-type="wp-post" data-elementor-id="436" class="elementor elementor-436 elementor-304">
        <section class="banner banner-dark" style="background-image: url('../courses2/pgdm_image.jpeg');">
            <div class="banner-content2">
                <h2 class="text-light">Shape Your Future as a Business Leader</h2>
                <p><i>Build industry-ready skills, leadership confidence, and career success with the future-focused PGDM
                        program at {{ env('COLLEGE_NAME') }}.</i></p>
            </div>
        </section>

        <section class="container-lg"style="padding: 40px;">
            {{-- <div class="elementor-element elementor-element-66a6537 elementor-invisible elementor-widget elementor-widget-heading"
                data-id="66a6537" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}"
                data-widget_type="heading.default">
                <div class="elementor-widget-container">
                    <h2 class="elementor-heading-title elementor-size-default">Post Graduate Diploma in Management (PGDM)
                    </h2>
                </div>
            </div> --}}
            
            <h1 class="text-center">Best PGDM college in Greater Noida</h1>
            <br>
            <h4>Fostering Futuristic Leadership</h4>
            <br>

            <p>
                This is a two-year full-time PGDM Programme that has been designed to help students develop into competent
                management professionals who will be able to succeed in changing business environments.
                The PGDM Programme gives students the foundation required to be able to succeed as managers in a variety of
                different industries. This is accomplished by providing students with a solid analytical skill set,
                strategic thinking skills, the ability to think and lead as a manager, and exposure to real-world business
                situations through an industry-based experiential learning approach.
                By providing a flexible curriculum, an experiential learning approach, and multiple specialisation options,
                this flagship PGDM Programme allows students to tailor their educational experience based on their
                individual career goals.
            </p>

            <div class="elementor-element elementor-element-5582dfc elementor-widget elementor-widget-button"
                data-id="5582dfc" data-element_type="widget" data-widget_type="button.default">
                <div class="elementor-widget-container">
                    <div class="elementor-button-wrapper">
                        <a class="elementor-button elementor-button-link elementor-size-sm mb-2" href="{{ route('apply_now') }}">
                            <span class="elementor-button-content-wrapper">
                                <span class="elementor-button-text">Apply Now</span>
                            </span>
                        </a>

                        <a class="elementor-button elementor-button-link elementor-size-sm mb-2" onclick="openBrochurePopup()"
                            href="javascript:void(0)">
                            <span class="elementor-button-content-wrapper">
                                <span class="elementor-button-text">Download Brochure</span>
                            </span>
                        </a>
                    </div>
                </div>
            </div>

            <section class="container">

                <div class="text-center">

                    <h4 class="section-title my-4 animate fade-up">PGDM AT A GLANCE</h4>

                    <div class="row justify-content-center stagger-group">

                        <!-- Item 1 -->
                        <div class="col-md-2 col-6 mb-4">
                            <div class="info-box animate fade-up hover-zoom">
                                <div class="icon-circle">
                                    <i class="bi bi-book"></i>
                                </div>
                                <div class="label">Program Type</div>
                                <p class="small-text">PGDM (Full-Time)</p>
                            </div>
                        </div>

                        <!-- Item 2 -->
                        <div class="col-md-2 col-6 mb-4">
                            <div class="info-box animate fade-up hover-zoom">
                                <div class="icon-circle">
                                    <i class="bi bi-clock"></i>
                                </div>
                                <div class="label">Duration</div>
                                <p class="small-text">2 Years (6 Trimesters)</p>
                            </div>
                        </div>

                        <!-- Item 3 -->
                        <div class="col-md-2 col-6 mb-4">
                            <div class="info-box animate fade-up hover-zoom">
                                <div class="icon-circle">
                                    <i class="bi bi-patch-check"></i>
                                </div>
                                <div class="label">Ideal For</div>
                                <p class="small-text">Aspiring Managers & Future Business Leaders</p>
                            </div>
                        </div>


                        <!-- Item 5 -->
                        <div class="col-md-2 col-6 mb-4">
                            <div class="info-box animate fade-up hover-zoom">
                                <div class="icon-circle">
                                    <i class="bi bi-graph-up"></i>
                                </div>
                                <div class="label">Pedagogy</div>
                                <p class="small-text">Experiential, Case-Based & Collaborative Learning</p>
                            </div>
                        </div>

                        <!-- Item 5 -->
                        <div class="col-md-2 col-6 mb-4">
                            <div class="info-box animate fade-up hover-zoom">
                                <div class="icon-circle">
                                    <i class="bi bi-mortarboard-fill"></i>
                                </div>
                                <div class="label">Specializations</div>
                                <p class="small-text">Dual Specialisation <br> (Major & Minor)</p>
                            </div>
                        </div>

                    </div>
                </div>

                <h4>Programme Structure</h4>


                <p>The PGDM programme follows a <strong>trimester system</strong> divided into two parts:</p>


                <div class="row">
                    <div class="col-lg-6">
                        <div class="accordion-item">
                            <div class="accordion-header btn-primary_2 text-light">
                                <strong>Part I – First Year</strong>
                                <i class="bi bi-chevron-double-right"></i>
                            </div>
                            <div class="accordion-content">
                                <ul>
                                    <li class="my-3">Trimester I</li>
                                    <li class="my-3">Trimester II</li>
                                    <li class="my-3">Trimester III</li>
                                </ul>
                            </div>
                        </div>

                    </div>

                    <div class="col-lg-6">
                        <div class="accordion-item">
                            <div class="accordion-header btn-primary_2 text-light">
                                <strong>Part II – Second Year</strong>
                                <i class="bi bi-chevron-double-right"></i>
                            </div>
                            <div class="accordion-content">
                                <ul>
                                    <li class="my-3">Trimester IV</li>
                                    <li class="my-3">Trimester V</li>
                                    <li class="my-3">Trimester VI</li>
                                </ul>
                            </div>
                        </div>


                    </div>
                </div>


                <br>
                <p>The programme consists of <strong>108 total credits</strong>, including core courses, electives, an
                    internship, and a multidisciplinary action project.</p>
            </section>
        </section>



        <section class="eligibility-section py-5">
            <div class="container">

                <!-- Heading -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h3 class="section-title">Eligibility & Duration</h3>
                    </div>
                </div>

                <!-- Content Row -->
                <div class="row align-items-start g-4">

                    <!-- Eligibility -->
                    <div class="col-lg-6">
                        <div class="info-box d-flex animate fade-up">
                            <div class="icon-circle me-4">
                                <i class="bi bi-mortarboard-fill"></i>
                            </div>
                            <div>
                                <p class="mb-0">
                                    Applicants need a recognized bachelor’s degree with 50% marks (45% reserved). Final-year students can also apply if they meet the eligibility requirements at admission.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Duration -->
                    <div class="col-lg-6">
                        <div class="info-box d-flex animate fade-up">
                            <div class="icon-circle me-4">
                                <i class="bi bi-clock"></i>
                            </div>
                            <div>
                                <p class="mb-0">
                                    2-year full-time PGDM program structured across 6 trimesters,
                                    including core courses, specializations, internship,
                                    and final project.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </div>

    <div class="container my-2">

        <!-- ========================= -->
        <!-- Program Educational Objectives -->
        <!-- ========================= -->
        <div class="section-block">

            <h3 class="section-title animate fade-up">Program Educational Objectives (PEOs)</h3>
            <p class="section-subtitle">
                These represent the career and professional accomplishments that the programme prepares graduates to
                achieve.
            </p>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="objective-box aniamte fade-up">
                        <h6>Managerial Competence & Leadership</h6>
                        <p>
                            Graduates will demonstrate professional excellence by applying sound business principles and
                            analytical capabilities to lead teams and drive organizational growth across diverse global
                            industries.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="objective-box aniamte fade-up">
                        <h6>Strategic Innovation & Problem Solving </h6>
                        <p>
                            Our alumni will be equipped to translate creative ideas into innovative, practical business
                            solutions while navigating complex environments through strategic decision-making and
                            adaptability.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="objective-box aniamte fade-up">
                        <h6>Ethical & Social Responsibility</h6>
                        <p>
                            Graduates will practice ethical leadership, exhibiting sensitivity toward societal contexts and
                            diversity while balancing the interests of organizational stakeholders and the community.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="objective-box aniamte fade-up">
                        <h6>Specialized Functional Expertise</h6>
                        <p>
                            The programme empowers graduates to master specific domains like Finance, Marketing, or
                            Analytics, allowing them to provide high-level expertise and technical proficiency in their
                            chosen careers.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="objective-box aniamte fade-up">
                        <h6>Lifelong Learning & Global Perspective</h6>
                        <p>
                            Graduates will embrace continuous professional growth and maintain a global mindset, effectively
                            participating in international activities and cross-cultural business environments.
                        </p>
                    </div>
                </div>

            </div>
        </div>



        <!-- ========================= -->
        <!-- Programme Objectives -->
        <!-- ========================= -->
        <div class="section-block bg-light-box mt-5">

            <h3 class="section-title animate fade-up">Programme Objectives (POs)</h3>
            <p class="section-subtitle">
                These describe what students are expected to know and be able to do by the time of graduation.
            </p>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="objective-box animate fade-up">
                        <h6>Conceptual & Analytical Foundation</h6>
                        <p>To provide students with a solid foundation in principal management disciplines, fostering the
                            analytical skills necessary to evaluate and execute effective business strategies.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="objective-box animate fade-up">
                        <h6>Experiential & Collaborative Learning</h6>
                        <p>To facilitate hands-on learning through internships, case studies, and projects, enabling
                            students to reflect on real-world experiences to enhance their professional readiness.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="objective-box animate fade-up">
                        <h6>Academic Flexibility & Specialization</h6>
                        <p>To offer a flexible curriculum that allows students to tailor their academic journey through
                            major and minor electives aligned with their specific career goals.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="objective-box animate fade-up">
                        <h6>Technological & Data Proficiency</h6>
                        <p>To develop proficiency in modern business tools, including AI, Business Analytics, and IT,
                            ensuring students can utilize technology to solve contemporary organizational challenges.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="objective-box animate fade-up">
                        <h6>Interdisciplinary Integration</h6>
                        <p>To train students to integrate knowledge from diverse domains—such as economics, law, and
                            ethics—to respond effectively to the multifaceted nature of the global business landscape.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="objective-box animate fade-up">
                        <h6>Business Idea Generation</h6>
                        <p>To empower students to identify environmental market gaps and transform them into innovative, viable business models.</p>
                    </div>
                </div>

            </div>
        </div>

    </div>


    <section class="program-architecture py-5">
        <div class="container">

            <div class="text-center mb-4">
                <h4 class="section-heading animate fade-up">
                    PROGRAM ARCHITECTURE | PGDM 2026-28
                </h4>
                <p class="animate fade-up">SIMT's PGDM is a two-year full-time programme divided into six trimesters. It
                    develops foundational knowledge in analytical thinking and strategic leadership skills.</p>
            </div>

            <div class="accordion-item my-2">
                <div class="accordion-header btn-primary_2 text-light">
                    Foundation & Core Course Schedule
                    <i class="bi bi-chevron-double-right"></i>
                </div>
                <div class="accordion-content">
                    <p>The first year is dedicated to established core courses that provide the conceptual groundwork for
                        all management professionals.</p>

                    <div class="table-responsive">
                        <table class="table custom-table table-bordered align-middle">

                            <thead>
                                <tr>
                                    <th>Trimester</th>
                                    <th>Course Title</th>
                                    <th>Credits</th>
                                </tr>
                            </thead>

                            <tbody>

                                <!-- Trimester I -->
                                <tr>
                                    <td rowspan="7">
                                        Trimester I <br>
                                        <small>(Foundation)</small>
                                    </td>
                                    <td>Business Statistics</td>
                                    <td>1.5</td>
                                </tr>
                                <tr>
                                    <td>Managerial Economics</td>
                                    <td>3</td>
                                </tr>
                                <tr>
                                    <td>Financial Reporting and Analysis</td>
                                    <td>3</td>
                                </tr>
                                <tr>
                                    <td>Business Information System</td>
                                    <td>3</td>
                                </tr>

                                <tr>
                                    <td>Business Communications</td>
                                    <td>1.5</td>
                                </tr>
                                <tr>
                                    <td>Business and Corporate Laws</td>
                                    <td>3</td>
                                </tr>
                                <tr>
                                    <td>AI for Managers</td>
                                    <td>3</td>
                                </tr>

                                <tr class="table-total">
                                    <td colspan="2"><strong>TRI I Total</strong></td>
                                    <td><strong>18 Credits</strong></td>
                                </tr>

                                <!-- Trimester II -->
                                <tr>
                                    <td rowspan="7">
                                        Trimester II <br>
                                        <small>(Core Foundations)</small>
                                    </td>
                                    <td>Quantitative Techniques for Management</td>
                                    <td>3</td>
                                </tr>
                                <tr>
                                    <td>Macroeconomic Theory and Policy</td>
                                    <td>3</td>
                                </tr>
                                <tr>
                                    <td>Cost and Management Accounting</td>
                                    <td>3</td>
                                </tr>
                                <tr>
                                    <td>IT Tools for Managers</td>
                                    <td>1.5</td>
                                </tr>
                                <tr>
                                    <td>Principles of Management</td>
                                    <td>1.5</td>
                                </tr>
                                <tr>
                                    <td>Financial System and Services</td>
                                    <td>3</td>
                                </tr>

                                <tr>
                                    <td>Marketing Management – 1</td>
                                    <td>3</td>
                                </tr>

                                <tr class="table-total">
                                    <td colspan="2"><strong>TRI II Total</strong></td>
                                    <td><strong>18 Credits</strong></td>
                                </tr>

                                <!-- Trimester III -->
                                <tr>
                                    <td rowspan="6">
                                        Trimester III <br>
                                        <small>(Functional Core)</small>
                                    </td>
                                    <td>Financial Management</td>
                                    <td>3</td>
                                </tr>
                                <tr>
                                    <td>Marketing Management – 2</td>
                                    <td>3</td>
                                </tr>
                                <tr>
                                    <td>OB and HRM</td>
                                    <td>3</td>
                                </tr>
                                <tr>
                                    <td>Operations Management</td>
                                    <td>3</td>
                                </tr>
                                <tr>
                                    <td>Business Analytics</td>
                                    <td>3</td>
                                </tr>
                                <tr>
                                    <td>Business Ethics and Sustainability</td>
                                    <td>3</td>
                                </tr>

                                <tr class="table-total">
                                    <td colspan="2"><strong>TRI III Total</strong></td>
                                    <td><strong>18 Credits</strong></td>
                                </tr>

                            </tbody>

                        </table>
                    </div>
                </div>
            </div>

            <div class="accordion-item my-2">
                <div class="accordion-header btn-primary_2 text-light">
                    Transition to Specialisation (Year 2)
                    <i class="bi bi-chevron-double-right"></i>
                </div>
                <div class="accordion-content">
                    <p>Following the completion of the core curriculum and a mandatory <strong>Summer Internship (6
                            Credits)</strong>, students progress to advanced electives in their second year.</p>
                    <div class="table-responsive mb-5">
                        <table class="table custom-table table-bordered align-middle">

                            <thead>
                                <tr>
                                    <th>Trimester</th>
                                    <th>Course Component</th>
                                    <th>Credits</th>
                                </tr>
                            </thead>

                            <tbody>

                                <!-- Trimester IV -->
                                <tr>
                                    <td>Trimester IV</td>
                                    <td>Major Electives (I, II, III), Minor Electives (I, II), General Elective I</td>
                                    <td>18</td>
                                </tr>

                                <!-- Trimester V -->
                                <tr>
                                    <td>Trimester V</td>
                                    <td>Major Electives (IV, V, VI), Minor Elective III, General Elective II</td>
                                    <td>15</td>
                                </tr>

                                <!-- Trimester VI -->
                                <tr>
                                    <td>Trimester VI</td>
                                    <td>Major Electives (VII, VIII), Minor Elective IV</td>
                                    <td>9</td>
                                </tr>

                                <!-- MAP -->
                                <tr>
                                    <td></td>
                                    <td>Multidisciplinary Action Project (MAP)</td>
                                    <td>6</td>
                                </tr>

                                <!-- Year Total -->
                                <tr class="table-total">
                                    <td colspan="2"><strong>Year 2 Total</strong></td>
                                    <td><strong>48 Credits</strong></td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="accordion-item my-2">
                <div class="accordion-header btn-primary_2 text-light">
                    Specialisation Pathways: Major & Minor Options
                    <i class="bi bi-chevron-double-right"></i>
                </div>
                <div class="accordion-content">
                    <div class="table-responsive">

                        <table class="table custom-table table-bordered align-middle">

                            <thead>
                                <tr>
                                    <th>Specialization Type</th>
                                    <th>Requirement</th>
                                    <th>Available Functional Areas</th>
                                </tr>
                            </thead>

                            <tbody>

                                <tr>
                                    <td><strong>Major</strong></td>
                                    <td>24 Credits <br><small>(Choose any 8 courses)</small></td>
                                    <td>Finance , Marketing</td>
                                </tr>

                                <tr>
                                    <td><strong>Minor</strong></td>
                                    <td>12 Credits <br><small>(Choose any 4 courses)</small></td>
                                    <td>Finance, Marketing, Business Analytics, HRM and Strategy and Consulting</td>
                                </tr>

                            </tbody>

                        </table>
                    </div>
                </div>
            </div>

            <div class="accordion-item my-2">
                <div class="accordion-header btn-primary_2 text-light">
                    SIMT Elective Course Catalog
                    <i class="bi bi-chevron-double-right"></i>
                </div>
                <div class="accordion-content">
                    <div class="table-responsive mb-5">

                        <table class="table custom-table table-bordered align-middle">

                            <thead>
                                <tr>
                                    <th style="width:20%">Specialization Stream</th>
                                    <th>Available Elective Courses (3 Credits Each)</th>
                                </tr>
                            </thead>

                            <tbody>

                                <tr>
                                    <td><strong>Finance</strong></td>
                                    <td>
                                        Security Analysis & Portfolio Management, Derivatives Markets & Risk Management,
                                        Real Estate Investment Management, Financial Modelling, Strategic Financial
                                        Management,
                                        International Finance, Project Appraisal & Finance, Tax Planning, Financial Planning
                                        &
                                        Wealth Management, Managing Banks & Financial Institutions, Financial Services
                                        Marketing,
                                        Fintech & Digital Finance.
                                    </td>
                                </tr>

                                <tr>
                                    <td><strong>Marketing</strong></td>
                                    <td>
                                        Digital Marketing, Research for Marketing Decisions, Advertising & IMC,
                                        Brand Management, Logistics & Supply Chain Management, Global Marketing,
                                        Product Strategy & Management, Sales & Distribution Management,
                                        Consumer Behaviour, Services Marketing, Marketing for Retail,
                                        Social Media Marketing.
                                    </td>
                                </tr>

                                <tr>
                                    <td><strong>Business Analytics</strong></td>
                                    <td>
                                        Generative AI: Tools & Technologies, Complex Networks & Cloud Computing,
                                        Applied Econometrics, Prediction Algorithm Design & Machine Learning,
                                        Database Systems & Data Mining, Data Visualization, Marketing & Social Media
                                        Analytics,
                                        Finance & Risk Analytics, HR Analytics, Supply Chain Analytics,
                                        Advanced Data Analysis, Big Data Analysis.
                                    </td>
                                </tr>

                                <tr>
                                    <td><strong>HRM</strong> <br><small>(Minor Only)</small></td>
                                    <td>
                                        Leadership & Team Building, Negotiation Skills, Organization Development & Change
                                        Management,
                                        Employee Relations, Compensation & Performance Management,
                                        Strategic HRM, Acquiring & Managing Talent, Global HRM & Diversity Management.
                                    </td>
                                </tr>

                                <tr>
                                    <td><strong>Entrepreneurship</strong> <br><small>(Minor Only)</small></td>
                                    <td>
                                        New Age Business Models, Family Business Management,
                                        Social Entrepreneurship, Structuring & Scaling-up Organizations,
                                        Enterprise Development Project.
                                    </td>
                                </tr>

                            </tbody>

                        </table>
                    </div>
                </div>
            </div>

            <div class="accordion-item my-2">
                <div class="accordion-header btn-primary_2 text-light">
                    Course Credit Scheme Summary
                    <i class="bi bi-chevron-double-right"></i>
                </div>
                <div class="accordion-content">
                    <div class="table-responsive">
                        <table class="table custom-table table-bordered align-middle credit-summary-table">

                            <thead>
                                <tr>
                                    <th>Category</th>
                                    <th>Total Credits</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td>General & Subject Core</td>
                                    <td>54</td>
                                </tr>
                                <tr>
                                    <td>Major Electives</td>
                                    <td>24</td>
                                </tr>
                                <tr>
                                    <td>Minor Electives</td>
                                    <td>12</td>
                                </tr>
                                <tr>
                                    <td>General Electives</td>
                                    <td>6</td>
                                </tr>
                                <tr>
                                    <td>Summer Internship</td>
                                    <td>6</td>
                                </tr>
                                <tr>
                                    <td>Multidisciplinary Action Project (MAP)</td>
                                    <td>6</td>
                                </tr>

                                <tr class="grand-total-row">
                                    <td><strong>Grand Total</strong></td>
                                    <td><strong>108 Credits</strong></td>
                                </tr>
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>

            <script>
                document.querySelectorAll('.accordion-header').forEach(header => {
                    header.addEventListener('click', function() {
                        const item = this.parentElement;
                        const isActive = item.classList.contains('active');

                        document.querySelectorAll('.accordion-item').forEach(el => el.classList.remove('active'));

                        if (!isActive) {
                            item.classList.add('active');
                        }
                    });
                });
            </script>
            <div class="elementor-element elementor-element-5582dfc elementor-widget elementor-widget-button" data-id="5582dfc"
                data-element_type="widget" data-widget_type="button.default">
                <div class="elementor-widget-container">
                    <div class="elementor-button-wrapper">
                        <a class="elementor-button elementor-button-link elementor-size-sm" href="{{ route('apply_now') }}">
                            <span class="elementor-button-content-wrapper">
                                <span class="elementor-button-text">Apply Now</span>
                            </span>
                        </a>
        
                        <a class="elementor-button elementor-button-link elementor-size-sm" onclick="openBrochurePopup()"
                            href="javascript:void(0)">
                            <span class="elementor-button-content-wrapper">
                                <span class="elementor-button-text">Download Brochure</span>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- <section class="py-5 bg-white">
        <div class="container">
            <h4 class="text-center">Why PGDM at SIMT?</h4>
            <div class="row text-center justify-content-center g-4">

                <!-- 1 -->
                <div class="col-lg-2 col-md-4 col-6">
                    <div class="stat-box feature-card animate fade-up">
                        <div class="top-line"></div>
                        <div class="icon mb-2">
                            <i class="bi bi-diagram-3"></i>
                        </div>
                        <h6 class="fw-bold mb-1">Specializations</h6>
                        <p class="small text-muted mb-0">
                            Major–Minor Flexibility
                        </p>
                    </div>
                </div>

                <!-- 2 -->
                <div class="col-lg-2 col-md-4 col-6">
                    <div class="stat-box feature-card animate fade-up">
                        <div class="top-line"></div>
                        <div class="icon mb-2">
                            <i class="bi bi-cpu"></i>
                        </div>
                        <h6 class="fw-bold mb-1">Learning Approach</h6>
                        <p class="small text-muted mb-0">
                            AI & Industry Integrated
                        </p>
                    </div>
                </div>

                <!-- 3 -->
                <div class="col-lg-2 col-md-4 col-6">
                    <div class="stat-box feature-card animate fade-up">
                        <div class="top-line"></div>
                        <div class="icon mb-2">
                            <i class="bi bi-briefcase"></i>
                        </div>
                        <h6 class="fw-bold mb-1">Industry Exposure</h6>
                        <p class="small text-muted mb-0">
                            Internships & Corporate Projects
                        </p>
                    </div>
                </div>

                <!-- 4 -->
                <div class="col-lg-2 col-md-4 col-6">
                    <div class="stat-box feature-card animate fade-up">
                        <div class="top-line"></div>
                        <div class="icon mb-2">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                        <h6 class="fw-bold mb-1">Career Development</h6>
                        <p class="small text-muted mb-0">
                            Leadership & Employability Training
                        </p>
                    </div>
                </div>

                <!-- 5 -->
                <div class="col-lg-2 col-md-4 col-6">
                    <div class="stat-box feature-card animate fade-up">
                        <div class="top-line"></div>
                        <div class="icon mb-2">
                            <i class="bi bi-mortarboard"></i>
                        </div>
                        <h6 class="fw-bold mb-1">Capstone Experience</h6>
                        <p class="small text-muted mb-0">
                            Multidisciplinary Action Project (MAP)
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section> --}}



    {{-- <div class="container p-4" style="padding: 40px;">
        <div class="navbar-box">
            <nav class="navbar" style="box-shadow: 0px 4px 10px rgba(0, 0, 0, 1);overflow-x: auto; white-space: nowrap;">
                <ul style="display: flex; justify-content:flex-start;">
                    <li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-24 nav-item elementskit-mobile-builder-content" data-vertical-menu="750px"><a href="#About_the_programme">About the Programme</a></li>
                    <li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-24 nav-item elementskit-mobile-builder-content" data-vertical-menu="750px"><a href="#eligibility">Eligibility</a></li>                
                    <li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-24 nav-item elementskit-mobile-builder-content" data-vertical-menu="750px"><a href="#program_objectives">POs</a></li>
                    <li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-24 nav-item elementskit-mobile-builder-content" data-vertical-menu="750px"><a href="#pos">PSOs</a></li>
                </ul>
            </nav>
        </div>
        <section>
            <div class="content" id="About_the_programme">
                <h2>About the Programme</h2>
                <p>SIMT's core BBA program provides a strong foundation in business administration, preparing students for management roles. The curriculum balances core management principles with specialized knowledge in areas like finance, marketing, and operations. </p>
                <p>This program emphasizes developing key skills, including communication, analytical thinking, problem-solving, and leadership. Through experiential learning, industry interaction, and technology integration, students gain practical experience and digital literacy. It also fosters entrepreneurial skills and ethical awareness, shaping agile, responsible business professionals ready for the evolving corporate world.</p>                
            </div>

            <div class="content" id="eligibility">
                <h2>Eligibility</h2>                
                <strong>Minimum Academic Eligibility</strong>
                <p>Candidates applying for the BBA program must have successfully completed their 10+2 or equivalent examination from a recognized board or institution. A minimum aggregate of 45% marks is mandatory to ensure that students possess the foundational knowledge and skills necessary for pursuing business studies.</p>
                <br>

                <strong>Enrollment</strong>
                <p>Admissions are based solely on merit, providing an equal opportunity for all eligible students to begin their transformative educational journey. Seize this opportunity to join a vibrant academic community and pave the way for a successful career. Apply now and take the first step toward your bright future!</p>
                <br>

                <strong>Selection Procedure</strong>
                <ul>
                    <li>Visit the SIMT website and complete the application form.</li>
                    <li>Upload essential documents, including academic records and certificates.</li>                    
                    <li>Engage in a one-on-one discussion with the SIMT team to showcase your potential and aspirations.</li>
                    <li>Once selected, secure your spot by completing the admission process.</li>
                </ul>
            </div>
            
            <div class="content" id="program_objectives">
                <h2>Program Objectives</h2>            
                <p>The BBA program at SIMT aims to:</p>                
                <ul>
                    <li>Impart high-quality management education to a wide cross-section of students.</li>
                    <li>Instill behavioral competencies such as analytical and reflective thinking skills, critical thinking, and creativity, that provide students a solid foundation to initiate and maintain their own entrepreneurial pursuits.</li>
                    <li>Develop the intellectual capacity of students along with their executive personality equipped with managerial skills to enable them for managerial positions in the Industry.</li>
                    <li>Inculcate behavioral competencies like analytical and reflective thinking techniques that provide a strong foundation for students to start and sustain their own entrepreneurial ventures. </li>
                    <li>Provide a curriculum that creates opportunities for students to upgrade themselves and gain hands-on experience with corporations under internship programs.</li>
                    <li>Embrace academic proficiency among students and generate a comprehensive ability in them to enroll in post-graduate programs</li>
                    <li>Provide an appropriate blend of general management, accounting, capital management, marketing and communications, strategy and operations, law and entrepreneurship, bringing both functional and integrative skills in the field of business. </li>
                    <li>Offer quality courseware, personalized instruction and industry interface to provide the right proportion of theoretical and pragmatic skills required for students’ professional orientation.</li>
                    <li>Develop a deep-rooted value system that brings about the ability, stability and sustainability in the progress of students.</li>
                </ul>
            </div>

            <div class="content" id="pos">
                <h2>Program Specific Outcomes (PSOs)</h2>
                <p>Upon completion of the BBA program, students will be able to:</p>
                
                <ul>
                    <li>Demonstrate strong foundational knowledge in various functional areas of business administration.</li>
                    <li>Apply analytical and reflective thinking techniques in real-world business scenarios.</li>
                    <li>Apply analytical and reflective thinking techniques in real-world business scenarios.</li>
                    <li>Communicate effectively and work collaboratively in diverse teams.  
                    </li>
                    <li>Utilize technology and software applications relevant to business operations. </li>
                    <li>Pursue entrepreneurial ventures with a sound understanding of business principles.</li>
                    <li>Make ethical business decisions and understand the social responsibility of organizations.</li>
                    <li>Demonstrate readiness for further studies in management and related fields.</li>
                </ul>
            </div>

            <hr>
            <div class="contact mt-2">
                <h4 style="color: #fff;">Speak with our counselors to explore your options and know more about programs</h4>
                <a href="#" class="btn-contact btn btn-lg">Schedule a Call</a>
            </div>
        </section>
    </div> --}}


    </div>
@endsection

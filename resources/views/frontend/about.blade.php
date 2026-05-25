@extends('frontend.layout')
@section('title', 'About')

@section('css')
<style>
    .vmv-section {
        background: #ffffff;
        position: relative;
    }

    /* Top Decorative Line */
    .section-line {
        height: 3px;
        background: linear-gradient(to right, #5a2d82 20%, #3f6b3f 20%, #3f6b3f 100%);
        width: 100%;
    }

    /* Card */
    .vmv-card {
        background: #f9f9f9;
        padding: 35px 25px;
        border-radius: 0 0 0 40px;
        position: relative;
        height: 100%;
        transition: all 0.3s ease;
        border-top: 6px solid;
    }

    .vmv-card h5 {
        font-weight: 600;
        margin-bottom: 15px;
    }

    .vmv-card p {
        font-size: 14px;
        line-height: 1.7;
        color: #555;
    }

    .vmv-card b {
        font-weight: bold;
    }

    /* Borders */
    .purple-border {
        border-color: #5a2d82;
    }

    .green-border {
        border-color: #3f6b3f;
    }


    .green-border:hover {
        border-color: #5a2d82;
    }

    /* Icon Circle */
    .vmv-icon {
        width: 55px;
        height: 55px;
        background: #2f6f8f;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 22px;
        margin-bottom: 15px;
    }

    /* Hover */
    .vmv-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }



    .campus-section {
        min-height: 450px;
    }

    /* Content Side */
    .content-box {
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 60px 40px;
    }


    .content-box p {
        font-size: 14px !important;
    }

    .content-inner {
        max-width: 500px;
    }

    .section-icon {
        width: 50px;
        margin-bottom: 20px;
    }

    .content-box h2 {
        font-size: 32px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .content-box p {
        font-size: 16px;
        line-height: 1.8;
        color: #666;
    }

    /* Image Side */
    .image-box {
        height: 600px;
        background-size: cover;
        background-position: center center;
        background-repeat: no-repeat;
    }

    .image-box img {
        width: 100%;
        /* height: 100%; */
        /* object-fit: cover; */
    }

    .about-grid-section {
        padding: 0 !important;
    }

    /* Responsive */
    @media (max-width: 991px) {

        .image-box {
            height: 300px;
        }

        .content-box {
            padding: 40px 25px;
            text-align: center;
        }

        .content-box h2 {
            font-size: 24px;
        }
    }

    @media (max-width: 450px) {
        .about-grid-section {
            padding: 0 10px !important;
        }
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

    /* Card Style */
    .message-card {
        background: #f4f4f4;
        padding: 30px 30px 30px 90px;
        position: relative;
        border-radius: 8px;
        margin-bottom: 20px
    }

    /* Big Quote Icon */
    .quote-icon {
        position: absolute;
        left: 20px;
        top: 20px;
        font-size: 60px;
        color: #2d1c66;
        font-weight: bold;
        line-height: 1;
    }

    .message-content p {
        color: #555;
        font-size: 16px;
        line-height: 22px;
        margin-bottom: 15px;
        font-weight: 400;
    }


    @media screen and(max-width:476px) {
        .quote-icon {
            font-size: 30px;
        }

        ..message-card {
            padding: 30px 30px 30px 50px;
        }
    }
</style>

<style>
    .about-section {
        background: transparent;
    }

    .about-image-wrapper {
        position: relative;
        display: inline-block;
        box-shadow: .1rem .1rem 1rem rgba(0, 0, 0, 0.5)
    }

    /* Image */
    .about-img {
        position: relative;
        z-index: 2;
        border-radius: 10px;
    }

    /* Purple Background Box */
    .bg-box {
        position: absolute;
        bottom: -32px;
        left: -30px;
        width: 30%;
        height: 40%;
        background: var(--e-global-color-primary);
        /* border-radius: 10px; */
        z-index: 1;
    }

    .about-image img {
        transition: 0.4s;
    }

    .about-image img:hover {
        transform: scale(1.03);
    }

    .about-content h2 {
        font-size: 32px;
    }

    .about-content p {
        color: #555;
        line-height: 1.7;
    }

    .btn-primary {
        background-color: #0d6efd;
        border: none;
    }

    .btn-primary:hover {
        background-color: #0b5ed7;
    }

    .btn-outline-primary:hover {
        color: #fff;
    }


    @media (max-width: 768px) {

        .bg-box {
            display: none;
        }

        .about-img {
            width: 100%;
        }
    }
</style>

<style>
    .philosophy-section {
        background: #f9fafc;
    }

    /* List Styling */
    .philosophy-list {
        list-style: none;
        padding: 0;
    }

    .philosophy-list li {
        position: relative;
        padding-left: 25px;
        margin-bottom: 10px;
        color: #444;
    }

    .philosophy-list li::before {
        content: "✔";
        position: absolute;
        left: 0;
        color: #6f42c1;
        font-weight: bold;
    }

    /* Image Wrapper */
    .image-wrapper {
        position: relative;
    }

    /* Main Image */
    .main-img {
        border-radius: 12px;
        width: 550px;
    }

    /* Quote Box */
    .quote-box {
        position: absolute;
        bottom: -20px;
        left: 20px;
        background: #ffffff;
        color: #333;
        padding: 15px 20px;
        border-radius: 8px;
        max-width: 80%;
        font-size: 14px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
</style>

@endsection

@section('main_content')
    <div data-elementor-type="wp-post" data-elementor-id="1184" class="elementor elementor-1184"
        style="background-color: #fff;">
        <div class="elementor-element elementor-element-9c0d281 e-flex e-con-boxed e-con e-parent e-lazyloaded"
            style="background-image: url('../images/about_us_banner.jpg');" data-id="9c0d281" data-element_type="container"
            data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
            <div class="container p-4">
                <div class="e-con-inner">
                    <div class="elementor-element elementor-element-3871437 e-con-full e-flex e-con e-child"
                        data-id="3871437" data-element_type="container">
                        {{-- <div class="elementor-element elementor-element-72ef988 elementor-widget elementor-widget-heading animated fadeInDown"
                            data-id="72ef988" data-element_type="widget"
                            data-settings="{&quot;_animation&quot;:&quot;fadeInDown&quot;}"
                            data-widget_type="heading.default">
                            <div class="elementor-widget-container">
                                <h1 class="elementor-heading-title elementor-size-default">About Campus</h1>
                            </div>
                        </div> --}}
                        <div class="elementor-element elementor-element-8765ec4 elementor-widget elementor-widget-heading animated fadeInLeft"
                            data-id="8765ec4" data-element_type="widget"
                            data-settings="{&quot;_animation&quot;:&quot;fadeInLeft&quot;}"
                            data-widget_type="heading.default">
                            <div class="elementor-widget-container">
                                <h3 class="elementor-heading-title text-white" style="font-size: 30px;">Welcome to</h3>
                                <br>
                                <h2 class="elementor-heading-title elementor-size-default text-white">{{ ENV('COLLEGE_NAME') }}</h2>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-18bcc94 e-flex e-con-boxed e-con e-child"
                            data-id="18bcc94" data-element_type="container">
                            <div class="e-con-inner">
                                <div class="elementor-element elementor-element-61ad27f elementor-widget__width-initial elementor-widget-divider--view-line elementor-widget elementor-widget-divider animated fadeInUp"
                                    data-id="61ad27f" data-element_type="widget"
                                    data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}"
                                    data-widget_type="divider.default">
                                    <div class="elementor-widget-container">
                                        <div class="elementor-divider">
                                            <span class="elementor-divider-separator">
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="elementor-element elementor-element-162d4ad elementor-widget-mobile__width-initial elementor-widget elementor-widget-text-editor animated fadeInRight"
                                    data-id="162d4ad" data-element_type="widget"
                                    data-settings="{&quot;_animation&quot;:&quot;fadeInRight&quot;}"
                                    data-widget_type="text-editor.default">
                                    <div class="elementor-widget-container">
                                        <p>Join a premier management destination where rigorous analytical foundations meet
                                            the academic flexibility to shape your unique professional destiny.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        {{-- <div class="container p-4">
            <div class="elementor-element elementor-element-023796d e-flex e-con-boxed e-con e-parent e-lazyloaded"
                data-id="023796d" data-element_type="container">
                <div class="e-con-inner">
                    <div class="elementor-element elementor-element-e33acf4 e-con-full e-flex e-con e-child"
                        data-id="e33acf4" data-element_type="container">
                        <div class="elementor-element elementor-element-c059924 elementor-invisible elementor-widget elementor-widget-image"
                            data-id="c059924" data-element_type="widget"
                            data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="image.default">
                            <div class="elementor-widget-container">
                                <img decoding="async" width="1080" height="721"
                                    src="{{ asset('images/about_image.jpeg') }}"
                                    class="attachment-full size-full wp-image-1253" alt="Studensts Learning"
                                    sizes="(max-width: 1080px) 100vw, 1080px">
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-4c8f429 elementor-widget__width-initial elementor-absolute elementor-invisible elementor-widget elementor-widget-spacer"
                            data-id="4c8f429" data-element_type="widget"
                            data-settings="{&quot;_position&quot;:&quot;absolute&quot;,&quot;_animation&quot;:&quot;fadeInLeft&quot;}"
                            data-widget_type="spacer.default">
                            <div class="elementor-widget-container">
                                <div class="elementor-spacer">
                                    <div class="elementor-spacer-inner"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="elementor-element elementor-element-61a7bf0 e-con-full e-flex e-con e-child"
                        data-id="61a7bf0" data-element_type="container">
                        <div class="elementor-element elementor-element-2051bf3 elementor-invisible elementor-widget elementor-widget-elementskit-heading"
                            data-id="2051bf3" data-element_type="widget"
                            data-settings="{&quot;_animation&quot;:&quot;fadeInRight&quot;}"
                            data-widget_type="elementskit-heading.default">
                            <div class="elementor-widget-container">
                                <div class="ekit-wid-con">
                                    <div
                                        class="ekit-heading elementskit-section-title-wraper text_left   ekit_heading_tablet-   ekit_heading_mobile-">
                                        <h2 class="ekit-heading--title elementskit-section-title ">About Us</h2>                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-4dfb54b elementor-widget elementor-widget-text-editor"
                            data-id="4dfb54b" data-element_type="widget" data-widget_type="text-editor.default">
                            <div class="elementor-widget-container">
                                <p><strong>{{ env('COLLEGE_NAME') }}</strong> is a progressive management institute
                                    dedicated to developing competent, ethical, and industry-ready professionals for the
                                    dynamic global business environment. The institute focuses on delivering high-quality
                                    management education through an innovative curriculum, experiential learning
                                    methodologies, and strong academic foundations.</p>
                                <p>Here, education goes beyond theoretical knowledge. We emphasise practical exposure,
                                    critical thinking, leadership development, and professional growth to prepare students
                                    for real-world managerial challenges across industries.</p>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-5582dfc elementor-widget elementor-widget-button"
                            data-id="5582dfc" data-element_type="widget" data-widget_type="button.default">
                            <div class="elementor-widget-container">
                                <div class="elementor-button-wrapper">
                                    <a class="elementor-button elementor-button-link elementor-size-sm mb-2" href="{{ route('apply_now') }}">
                                        <span class="elementor-button-content-wrapper">
                                            <span class="elementor-button-text">Apply Now</span>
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
            </div>
        </div> --}}

        <section class="about-section py-5">
            <div class="container">
                <div class="row align-items-center">

                    <!-- Left Image -->
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <div class="about-image-wrapper">
                            
                            <!-- Purple Box -->
                            <div class="bg-box animate fade-up"></div>

                            <!-- Image -->
                            <img src="{{ asset('images/simt_pgdm-about.webp') }}" 
                                alt="Students Learning" 
                                class="img-fluid about-img">
                        </div>
                    </div>

                    <!-- Right Content -->
                    <div class="col-lg-6">
                        <div class="about-content">

                            <h2 class="fw-bold mb-3 animate fade-up">About Us</h2>

                            <p class=" animate fade-up"><strong>{{ env('COLLEGE_NAME') }}</strong> is a progressive management institute
                                    dedicated to developing competent, ethical, and industry-ready professionals for the
                                    dynamic global business environment. The institute focuses on delivering high-quality
                                    management education through an innovative curriculum, experiential learning
                                    methodologies, and strong academic foundations.</p>
                            <p class=" animate fade-up">Here, education goes beyond theoretical knowledge. We emphasise practical exposure,
                                critical thinking, leadership development, and professional growth to prepare students
                                for real-world managerial challenges across industries.</p>

                            <!-- Buttons -->
                            <div class="elementor-button-wrapper">
                                <a class="elementor-button elementor-button-link elementor-size-sm mb-2" href="{{ route('apply_now') }}">
                                    <span class="elementor-button-content-wrapper">
                                        <span class="elementor-button-text">Apply Now</span>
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



        <section class="container mt-0">
            <h2 class="text-center animate fade-up">Director's Message</h2>

            <div class="message-card">
                <div class="quote-icon">
                    <i class="bi bi-quote"></i>
                </div>

                <div class="message-content">
                    <p>
                        It is a distinct honor to welcome you to <strong>SITASRM Institute of Management and
                            Technology</strong>. We stand at a historic juncture where the global economy is being
                        fundamentally reshaped by digital transformation and the urgent need for sustainable growth. In this
                        era of rapid change, the role of management education must evolve from merely imparting knowledge to
                        fostering the agility and foresight required to lead through uncertainty.
                    </p>

                    <p>
                        As a dynamic <strong>upcoming institution</strong>,We are born from a desire to bridge the gap
                        between traditional academic theory and the high-velocity demands of the modern corporate world. We
                        do not view our "new" status as a limitation; rather, it is our greatest strength. Unburdened by the
                        weight of legacy systems, we have the unique opportunity to build a curriculum that is
                        "future-ready" from day one—one that integrates the timeless principles of leadership with the
                        cutting-edge tools of the digital age.
                    </p>

                    <p>
                        Our <strong>vision</strong> is to cultivate a community of lifelong learners, innovators, and
                        ethical leaders who are capable of navigating the complexities of a borderless world. We are firmly
                        committed to <strong>aspiring to be a school of eminence in management, strategy, and business
                            analytics</strong>. This specific triad forms the cornerstone of our academic philosophy. We
                        believe that in the current landscape, management cannot exist in a vacuum; it must be informed by
                        robust <strong>strategy</strong> and validated by the precision of <strong>business
                            analytics</strong>.
                    </p>

                    <p>
                        In recent years, we have witnessed a massive shift toward data-driven decision-making. We do not
                        treat analytics as a standalone technical skill, but as a fundamental language of leadership. By
                        embedding data science and strategic thinking into every facet of our management programs, we ensure
                        our graduates can translate complex datasets into actionable insights that drive organizational
                        value. <strong>Whether it is optimizing supply chains, predicting consumer behavior, managing
                            financial risk, or fostering organizational excellence through strategic human resource
                            management and people analytics</strong>, our students will be equipped with the quantitative
                        rigor and qualitative intuition necessary to excel.
                    </p>
                    <p>
                        Central to our mission is the cultivation of a <strong>global perspective</strong>. The challenges
                        of the 21st century—from climate change to the ethics of artificial intelligence—do not respect
                        national borders. Consequently, our curriculum is designed to meet international benchmarks, drawing
                        on global best practices while remaining deeply rooted in the local economic context. We aim to
                        foster an environment where diversity of thought is celebrated, and where students are encouraged to
                        look beyond their immediate horizons to understand the interconnected nature of global markets. Our
                        goal is to produce leaders who are as comfortable in a boardroom in New York or London as they are
                        in the emerging economic hubs of the Global South.
                    </p>
                    <p>
                        To achieve this, we are investing heavily in a faculty body that blends academic excellence with
                        industry experience, ensuring that our research is both rigorous and relevant. We are also building
                        strategic partnerships with leading global corporations and academic institutions to provide our
                        students with the experiential learning opportunities they need to thrive. We want
                        {{ env('COLLEGE_NAME') }} to be more than just a place of study; we want it to be an incubator for
                        ideas that have a tangible impact on society.
                    </p>
                    <p>
                        As we embark on this ambitious journey, I invite you—our prospective students, corporate partners,
                        and well-wishers—to be a part of this growing legacy. Choosing a newly opened institute is an act of
                        entrepreneurial spirit; it is an invitation to help shape the culture and the future of an
                        institution from the ground up. Together, we will build a school that stands for excellence,
                        integrity, and innovation.
                    </p>
                    <p>
                        I look forward to welcoming you to our campus and working together to redefine the future of global
                        management.
                    </p>
                    {{-- <strong>Krishna Chaurasia</strong> --}}
                    <p style="color: #2d1c66; line-height:1; margin:5px 0; font-weight:600;">Director</p>
                    <p style="line-height: 1;">{{env('COLLEGE_NAME')}}</p>
                </div>
            </div>
        </section>


        <section class="vmv-section py-5">
            <div class="container">

                <!-- Top Decorative Line -->
                {{-- <div class="section-line mb-5"></div> --}}

                <div class="row g-4 justify-content-center">

                    <!-- Vision -->
                    <div class="col-lg-4 col-md-6">
                        <div class="vmv-card green-border animate fade-up">
                            <div class="vmv-icon">
                                <i class="bi bi-eye"></i>
                            </div>
                            <h5>Our Vision</h5>
                            <p>
                                To emerge as a centre of excellence in management education by nurturing future leaders with
                                strong analytical abilities, ethical values, and global perspectives.
                            </p>
                        </div>
                    </div>

                    <!-- Mission -->
                    <div class="col-lg-4 col-md-6">
                        <div class="vmv-card green-border animate fade-up">
                            <div class="vmv-icon">
                                <i class="bi bi-bullseye"></i>
                            </div>
                            <h5>Our Mission</h5>
                            <p>
                                To provide contemporary, industry-relevant education that develops innovative leaders. We
                                foster ethical responsibility and continuous learning to prepare professionals for global
                                organisational growth.
                            </p>
                        </div>
                    </div>

                    <!-- Core Values -->
                    <div class="col-lg-4 col-md-6">
                        <div class="vmv-card green-border animate fade-up">
                            <div class="vmv-icon">
                                <i class="bi bi-people"></i>
                            </div>
                            <h5>Core Values</h5>
                            <p>
                                <b>Academic Excellence, Innovation,</b> and <b>Ethical Behaviour</b>. We foster <b>Ethical
                                    Responsibility</b> and a deep Respect for Diversity.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <div class="container-fluid about-grid-section">

            <!-- SECTION 1 -->
            <div class="row align-items-center g-0 campus-section">

                <!-- Left Content -->
                <div class="col-lg-6 col-12 content-box">
                    <div class="content-inner">
                        {{-- <img src="icon.png" class="section-icon" alt=""> --}}
                        {{-- <i class="bi bi-people"></i> --}}
                        <h2>Academic Versatility Through Comprehensive Curriculum</h2>
                        <p><strong>Program Structure:</strong> The curriculum structure is two-dimensional, giving you solid
                            conceptual knowledge of principal management disciplines while allowing you flexibility in your
                            degree path by allowing you to choose an elective from multiple disciplines.</p>
                        <p><strong>Customizable Majors and Minors:</strong> Students can customise their degree paths by
                            selecting a major (24 credits) and a minor (12 credits) from one of the following focused areas
                            – Finance, Marketing, Business Analytics, HRM or Entrepreneurship.</p>
                        <p><strong>Electives:</strong> There are many courses to choose from in the program that can include
                            AI for Managers, Fintech, Generative AI, and Social Entrepreneurship as part of your elective
                            course offerings. </p>
                    </div>
                </div>

                <!-- Right Image -->
                <div class="col-lg-6 col-12 image-box"
                    style="background-image:url('{{ asset('images/simt_academics-about.webp') }}')">
                    {{-- <img src="{{asset('images/campus_image1.jpeg')}}" alt=""> --}}
                </div>
            </div>


            <!-- SECTION 2 (Reverse) -->
            <div class="row align-items-center g-0 campus-section flex-lg-row-reverse">

                <!-- Left Content (but reversed in desktop) -->
                <div class="col-lg-6 col-12 content-box">
                    <div class="content-inner">
                        <h2>Hands-On & Cooperative Learning</h2>
                        <p><strong>Experiential Learning:</strong> The program incorporates a high level of experiential
                            learning through development of collaborative skills in Group Discussions, Case Studies and
                            Projects simulating real business scenarios.</p>
                        <p><strong>Multidisciplinary Action Project (MAP):</strong> Each student will complete a 6 Cred
                            capstone MAP project, during which they integrate knowledge from various disciplines to develop
                            solutions to real business problems.</p>
                        <p><strong>Control over Industry Readiness:</strong> Students are mandated to complete an internship
                            related to their educational background as part of their experiential learning; the students are
                            expected to complete a work-experience reflection to support the enhancement of their
                            professional development.</p>
                    </div>
                </div>

                <!-- Right Image -->
                <div class="col-lg-6 col-12 image-box"
                    style="background-image:url('{{ asset('images/campus_image2.jpeg') }}')">
                    {{-- <img src="image2.jpg" alt=""> --}}
                </div>

            </div>


            <!-- SECTION 3 -->
            <div class="row align-items-center g-0 campus-section">

                <!-- Left Content -->
                <div class="col-lg-6 col-12 content-box">
                    <div class="content-inner">
                        {{-- <img src="icon.png" class="section-icon" alt=""> --}}
                        {{-- <i class="bi bi-people"></i> --}}
                        <h2>Managerial Competence Through a Global & Ethical Perspective</h2>
                        <p><strong>Managerial Competence:</strong> The program offers an analytical approach to developing
                            and enhancing your analytical abilities and your ability to make strategic decisions for a
                            two-year duration.</p>
                        <p><strong>Global Perspective:</strong> The program offers international opportunities for students
                            to develop their global competency; students will also develop their ethical sense of
                            responsibility and develop a feeling of respect for diversity as a part of their managerial
                            practice.</p>
                        <p><strong>Analytical Focus:</strong> The program is focused on using the latest technologies
                            available to develop and enhance analytical capabilities such as Business Analytics, Machine
                            Learning and Cloud Computing.</p>
                    </div>
                </div>

                <!-- Right Image -->
                <div class="col-lg-6 col-12 image-box"
                    style="background-image:url('{{ asset('images/simt_global-about.webp') }}')">
                    {{-- <img src="image1.jpg" alt=""> --}}
                </div>
            </div>

        </div>



        <section class="py-5 bg-white mt-4">
            <div class="container">
                <h4 class="text-center">Why This PGDM Stands Apart?</h4>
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
        </section>


        {{-- <div class="container p-4">
            <div class="elementor-element elementor-element-3c66e7c e-flex e-con-boxed e-con e-parent"
                style="padding: 50px;" data-id="3c66e7c" data-element_type="container">
                <div class="e-con-inner" style="padding-top: 0;">
                    <div class="elementor-element elementor-element-fd4493a e-con-full e-flex e-con e-child"
                        data-id="fd4493a" data-element_type="container">
                        <div class="elementor-element elementor-element-5b3fe58 elementor-invisible elementor-widget elementor-widget-heading"
                            data-id="5b3fe58" data-element_type="widget"
                            data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}"
                            data-widget_type="heading.default">
                            <div class="elementor-widget-container">
                                <h2 class="elementor-heading-title elementor-size-default">Our Academic Philosophy</h2>
                            </div>
                        </div>


                        <p class="animate fade-up">We believes in a holistic and learner-centric approach to education
                            that integrates conceptual knowledge with real-world application. The academic framework
                            encourages:</p>

                        <ul>
                            <li class="my-3 animate fade-left">Case-based learning</li>
                            <li class="my-3 animate fade-left">Collaborative projects and group discussions</li>
                            <li class="my-3 animate fade-left">Industry exposure and internships</li>
                            <li class="my-3 animate fade-left">Practical problem-solving</li>
                            <li class="my-3 animate fade-left">Continuous skill enhancement</li>
                            <li class="my-3 animate fade-left">Experiential learning methodologies</li>
                        </ul>

                        <p class="animate fade-up">This approach enables students to develop confidence, decision-making
                            abilities, and leadership competence.</p>


                    </div>
                    <div class="elementor-element elementor-element-b3bc3ce e-con-full e-flex e-con e-child"
                        data-id="b3bc3ce" data-element_type="container">
                        <div class="elementor-element elementor-element-810853d elementor-invisible elementor-widget elementor-widget-image"
                            data-id="810853d" data-element_type="widget"
                            data-settings="{&quot;_animation&quot;:&quot;fadeInRight&quot;}"
                            data-widget_type="image.default">
                            <div class="elementor-widget-container">
                                <img decoding="async" width="853" height="1280"
                                    src="{{ asset('images/home_student.jpg') }}"
                                    class="attachment-full size-full wp-image-1240"
                                    alt="Happy students graduating from university"
                                    sizes="(max-width: 853px) 100vw, 853px">
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-c3ea21a elementor-widget__width-initial elementor-absolute elementor-invisible elementor-widget elementor-widget-text-editor"
                            data-id="c3ea21a" data-element_type="widget"
                            data-settings="{&quot;_position&quot;:&quot;absolute&quot;,&quot;_animation&quot;:&quot;fadeInUp&quot;}"
                            data-widget_type="text-editor.default">
                            <div class="elementor-widget-container">
                                <p><em>“College is the meeting point where the river of your dreams meets the river of your
                                        realities.”</em></p>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div> --}}

        <section class="philosophy-section py-5">
            <div class="container">
                <div class="row align-items-center">

                    <!-- LEFT CONTENT -->
                    <div class="col-lg-7 mb-4 mb-lg-0">
                        <h2 class="fw-bold mb-3">Our Academic Philosophy</h2>

                        <p class="text-muted">
                            We believe in a holistic and learner-centric approach to education
                            that integrates conceptual knowledge with real-world application.
                        </p>

                        <ul class="philosophy-list">
                            <li>Case-based learning</li>
                            <li>Collaborative projects and group discussions</li>
                            <li>Industry exposure and internships</li>
                            <li>Practical problem-solving</li>
                            <li>Continuous skill enhancement</li>
                            <li>Experiential learning methodologies</li>
                        </ul>

                        <p class="text-muted mt-3">
                            This approach enables students to develop confidence,
                            decision-making abilities, and leadership competence.
                        </p>
                    </div>

                    <!-- RIGHT IMAGE -->
                    <div class="col-lg-5">
                        <div class="image-wrapper">
                            
                            <!-- Image -->
                            <img src="{{ asset('images/simt_philosophy-about.webp') }}"
                                class="rounded shadow main-img"
                                alt="Students">

                            <!-- Quote Overlay -->
                            <div class="quote-box">
                                <p class="mb-0">
                                    <em>“College is the meeting point where the river of your dreams meets the river of your
                                        realities.”</em>
                                </p>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>





        <div class="elementor-element elementor-element-7466030 e-flex e-con-boxed e-con e-parent" data-id="7466030"
            data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
            <div class="e-con-inner">
                <div class="elementor-element elementor-element-ce51f2d e-flex e-con-boxed e-con e-child"
                    data-id="ce51f2d" data-element_type="container">
                    {{-- <div class="e-con-inner">
                        <div class="elementor-element elementor-element-d4b28b4 elementor-invisible elementor-widget elementor-widget-heading"
                            data-id="d4b28b4" data-element_type="widget"
                            data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}"
                            data-widget_type="heading.default">
                            <div class="elementor-widget-container">
                                <h2 class="elementor-heading-title elementor-size-default">Your Launchpad to Global
                                    Opportunities, Start with {{ env('COLLEGE_NAME_SHORT') }}!</h2>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-bb18dba elementor-invisible elementor-widget elementor-widget-text-editor"
                            data-id="bb18dba" data-element_type="widget"
                            data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}"
                            data-widget_type="text-editor.default">
                            <div class="elementor-widget-container">
                                <p>
                                    Get the advantage of a <strong>two-year full-time Post Graduate Diploma in Management
                                        (PGDM)</strong> programme designed to build strong foundations in management
                                    disciplines while providing flexibility for specialisation based on career aspirations.
                                </p>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-792b5c2 elementor-align-center elementor-invisible elementor-widget elementor-widget-button"
                            data-id="792b5c2" data-element_type="widget"
                            data-settings="{&quot;_animation&quot;:&quot;fadeIn&quot;,&quot;_animation_delay&quot;:480}"
                            data-widget_type="button.default">
                            <div class="elementor-widget-container">
                                <div class="elementor-button-wrapper">
                                    <a class="elementor-button elementor-button-link elementor-size-sm"
                                        href="{{ route('coursesoffered') }}">
                                        <span class="elementor-button-content-wrapper">
                                            <span class="elementor-button-text">Discover More</span>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                    <div class="container">

                        <h2 class="fw-bold mb-3 text-light text-center">
                            Your Launchpad to Global Opportunities, Start with SITASRM.
                        </h2>

                        <p class="mx-auto text-center text-light" style="max-width: 700px;">
                            Get the advantage of a <strong>two-year full-time Post Graduate Diploma in Management
                                (PGDM)</strong> programme designed to build strong foundations in management
                            disciplines while providing flexibility for specialisation based on career aspirations.
                        </p>

                        {{-- <div class="mt-4">
                            <a href="{{ route('coursesoffered') }}" class="btn btn-primary px-4">
                                Discover More
                            </a>
                        </div> --}}

                        <div class="elementor-button-wrapper text-center">
                            <a class="elementor-button elementor-button-link elementor-size-sm mb-2" href="{{ route('coursesoffered') }}">
                                <span class="elementor-button-content-wrapper">
                                    <span class="elementor-button-text">Apply Now</span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

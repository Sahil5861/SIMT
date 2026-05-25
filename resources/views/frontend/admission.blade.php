@extends('frontend.layout')
@section('title', "Admission at India's Best PGDM College in Delhi-NCR |")



@section('css')
<link rel="stylesheet" href="{{ asset('css/tabs_container.css') }}">
<link rel="stylesheet" href="{{ asset('css/test-form.css') }}">
<link rel="stylesheet" href="{{ asset('css/accordion.css') }}">

<style>   
    .tabs-container{
        margin-bottom: 20px
    }

    


    .btn-primary-custom {
        background: #b11226 !important;
        color: white;
        border: none;
        padding: 15px 26px !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        border-radius: 4px !important;
        cursor: pointer;
        transition: 0.25s;
    }

    .btn-primary-custom:hover {
        background: #930f20 !important;
        transform: translateY(-1px);
    }

    .btn-secondary-custom {
        background: #213153 !important;
        color: white;
        border: none;
        padding: 15px 26px !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        border-radius: 4px !important;
        cursor: pointer;
        transition: 0.25s;
    }

    .btn-secondary-custom:hover {
        background: #930f20;
        transform: translateY(-1px) !important;
    }

    .btn-secondary-custom:active {
        transform: translateY(0);
    }
</style>
@endsection

@section('main_content')
    <div data-elementor-type="wp-post" data-elementor-id="436" class="elementor elementor-436 elementor-304"
        style="background-color: #fff;">
        {{-- here it is --}}

        <div class="banner" style="background: url('../images/admission_banner3.png') no-repeat center center / cover;">
            <div class="banner-content">
                <h1>
                    Admissions {{ date('Y') }} – PGDM Programs
                </h1>

                <h4>
                    Shape Future Business Leaders with Industry-Driven Learning.
                </h4>

                <p>
                    Gain expertise in management, analytics, leadership, and real-world business strategy with our career-focused PGDM programs.
                </p>
            </div>
        </div>
        <section class="container-lg p-4">
            {{-- <p style="font-family: Arial, Helvetica, sans-serif; margin: 30px 0 50px 0;">HOME > <span class="text-primary">ADMISSIONS</span></p> --}}
            <div class="row d-flex flex-column-reverse flex-lg-row">
                <div class="col-lg-12 main" style="font-family:Arial, Helvetica, sans-serif;">
                    <h1 style="margin:20px 0; font-weight:100; line-height:1.6;">Admission at India's Best PGDM College</h1>
                    <h4 style="margin:20px 0; line-height:1.5;">Welcome to {{env('COLLEGE_NAME')}}, where we're shaping the leaders of tomorrow.</h4>
                    <p>Secure Your Spot Today, Limited Seats Available!</p>
                    <br>

                    <div class="content">
                        <div class="tabs-container">
                            <div class="tab-buttons">
                                <div class="tab-button active" data-index="0">Our Course</div>
                                <div class="tab-button" data-index="1">Multidisciplinary Action Project (MAP)</div>
                                <div class="tab-button" data-index="2">Eligibility & Duration</div>
                                <div class="tab-button" data-index="3">Admission Process</div>
                                <div class="tab-button" data-index="4">Fee Structure</div>
                            </div>


                            <div class="tab-content active  " style="background-image: url('../admission_tab/image1.png');">
                                <div>
                                    <div class="tab-content-card">
                                        <h2><span>PGDM Program</span></h2>
                                        <p>PGDM <strong>two-year program</strong> offers foundational core courses followed
                                            by specialised Majors in Finance or Marketing and Minors including Business
                                            Analytics, HRM, and Strategy.</p>
                                    </div>
                                </div>
                            </div>


                            <div class="tab-content" style="background-image: url('../admission_tab/map_admissions.jpeg');">
                                <div>
                                    <div class="tab-content-card">
                                        <h2><span>MAP</span></h2>
                                        <p>MAP integrates diverse management knowledge to solve real-world business
                                            challenges. This capstone experience emphasizes collaborative learning and the
                                            development of practical, implementable industry solutions.</p>
                                    </div>
                                </div>
                            </div>



                            <div class="tab-content"
                                style="background-image: url(https://res.cloudinary.com/dqqfisfji/image/upload/v1741332791/Research_r2bbya.png);">
                                <div>
                                    <div class="tab-content-card">
                                        <h2>Eligibility Standards & <span>Course Duration</span></h2>
                                        <p>Applicants must hold a recognised Bachelor's degree; final-year students are also
                                            eligible. The two-year, full-time program spans six trimesters, for a total of
                                            108 credits.</p>
                                        <ul>
                                            <li><strong>Eligibility:</strong> Bachelor’s degree from a recognised
                                                university.</li>
                                            <li><strong>Final Year:</strong> Students awaiting results may apply.</li>
                                            <li><strong>Duration:</strong> Two-year full-time PGDM.</li>
                                            <li><strong>Structure:</strong> Six trimesters with a 108-credit curriculum.
                                            </li>
                                            <li><strong>Selection:</strong> Merit-based competitive admission process.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>



                            <div class="tab-content" style="background-image: url('../admission_tab/image2.jpg');">
                                <div>
                                    <div class="tab-content-card">
                                        <h2>Your Path to <span>Excellence</span></h2>
                                        <p>
                                            Your goals, our guidance. Our admission process is a mutual selection, finding those ready to thrive in an innovative learning environment.
                                        </p>
                                    </div>
                                </div>
                            </div>



                            <div class="tab-content"
                                style="background-image: url(https://res.cloudinary.com/dqqfisfji/image/upload/v1741332811/Center_of_Excellence_syesox.png);">
                                <div>
                                    <div class="tab-content-card">
                                        <h2>Investment in <span>Your Education</span></h2>
                                        <p>
                                            Our institute's fee structure is designed for high-value
                                            education, a key investment in your success.
                                            For detailed fee information and scholarship opportunities, please contact our
                                            admissions office.
                                        </p>
                                        <p>
                                            <strong>Contact:</strong> For fee details, scholarships, and payment options,
                                            reach out to
                                            <a href="mailto:admissions@simt.edu.in">admissions@simt.edu.in</a> or call <a
                                                href="tel:+919560201536">+91-9560201536</a>.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-center">
                            <a href="javascript:void(0)" onclick="openBrochurePopup()" class="btn btn-primary-custom text-white">Download Brochure</a>
                            <a href="{{route('apply_now')}}" class="btn btn-secondary-custom text-white">Apply Now</a>
                        </div>
                        <script>
                            document.addEventListener("DOMContentLoaded", function() {
                                const tabButtons = document.querySelectorAll(".tab-button");
                                const tabContents = document.querySelectorAll(".tab-content");

                                tabButtons.forEach((button, index) => {
                                    button.addEventListener("click", function() {
                                        // Remove active class from all buttons & contents
                                        tabButtons.forEach(btn => btn.classList.remove("active"));
                                        tabContents.forEach(content => content.classList.remove("active"));

                                        // Add active class to clicked tab & corresponding content
                                        this.classList.add("active");
                                        tabContents[index].classList.add("active");
                                    });
                                });
                            });
                        </script>
                    </div>

                    <section class="content">
                        <div class="container mt-4">
                            <h2 class="text-center mb-4">Why Choose Us ?</h2>
                            <div class="row p-0">
                                <div class="col-md-6 mb-3">
                                    <div class="accordion-item">
                                        <div class="accordion-header btn-primary_2 text-light"><i
                                                class="bi bi-chevron-double-right"></i> Future-Ready Learning</div>
                                        <div class="accordion-content">
                                            <p>Our industry-aligned curriculum is designed for your career success in an
                                                agile corporate landscape.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="accordion-item">
                                        <div class="accordion-header btn-primary_2 text-light"><i
                                                class="bi bi-chevron-double-right"></i> Industry Edge</div>
                                        <div class="accordion-content">
                                            <p>Gain practical experience through live projects, internships, and
                                                certifications.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="accordion-item">
                                        <div class="accordion-header btn-primary_2 text-light"><i
                                                class="bi bi-chevron-double-right"></i> Tech-Empowered Campus</div>
                                        <div class="accordion-content">
                                            <p>Learn in smart labs and modern learning spaces, equipped with the latest
                                                technology.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="accordion-item">
                                        <div class="accordion-header btn-primary_2 text-light"><i
                                                class="bi bi-chevron-double-right"></i> Comprehensive Programs</div>
                                        <div class="accordion-content">
                                            <p>We offer a specialised PGDM program with core focus areas in Finance
                                                and Marketing. Our curriculum integrates future-ready skills like Artificial
                                                Intelligence and Business Analytics to prepare students for the modern
                                                digital economy.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="accordion-item">
                                        <div class="accordion-header btn-primary_2 text-light"><i
                                                class="bi bi-chevron-double-right"></i> Holistic Development</div>
                                        <div class="accordion-content">
                                            <p>Beyond academics, we focus on nurturing your potential through career
                                                services, skill enhancement workshops, and mentorship programs.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="accordion-item">
                                        <div class="accordion-header btn-primary_2 text-light"><i
                                                class="bi bi-chevron-double-right"></i> Strategic Career Path</div>
                                        <div class="accordion-content">
                                            <p>Benefit from our strategic placement pathways, powerful industry network, and
                                                dedicated placement assistance.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="accordion-item">
                                        <div class="accordion-header btn-primary_2 text-light"><i
                                                class="bi bi-chevron-double-right"></i> Innovation Meets Learning</div>
                                        <div class="accordion-content">
                                            <p>We're committed to fostering a culture of
                                                innovation and research.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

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
                    
                    {{-- <div class="content">
                        <h2>Admissions Details</h2>
                        <li style="margin:20px 0;"><strong>Visit Our Website</strong>: <a href="http://www.simt.net.in/"
                                target="_blank">www.simt.net.in</a></li>
                        <li style="margin:20px 0;"><strong>Call Us</strong>: +91-9560201536, 9560990539, 9560339929</li>
                    </div> --}}

                    <div class="content">
                        <h2>Admissions Details</h2>
                        <li style="margin:20px 0;"><strong>Now Open</strong>: Admissions for the {{ date('Y') }}-{{ date('y', strtotime('+1 year')) }} batch are currently open.</li>
                        <li style="margin:20px 0;"><strong>Contact Us</strong>: For inquiries, reach out at <a
                                href="mailto:admissions@simt.net.in">admissions@simt.net.in</a>.</li>
                        <li style="margin:20px 0;"><strong>Visit Our Website</strong>: <a href="http://www.simt.net.in/"
                                target="_blank">www.simt.net.in</a></li>
                        <li style="margin:20px 0;"><strong>Call Us</strong>: <a href="tel:9085686868">9085-68-68-68</a> | <a href="tel:9217676022">921-76-76-022</a> | <a href="tel:9217676035">921-76-76-035</a></li>
                    </div>


                </div>
            </div>
        </section>
    </div>
@endsection


@extends('frontend.layout')
@section('title', 'Corporate resource cell')

@section('css')
<link rel="stylesheet" href="{{asset('css/tabs_container.css')}}">
<link rel="stylesheet" href="{{asset('css/test-form.css')}}">
<link rel="stylesheet" href="{{asset('css/accordion.css')}}">
@endsection

@section('main_content') 
<div data-elementor-type="wp-post" data-elementor-id="436" class="elementor elementor-436 elementor-304" style="background: #fff;">
    {{-- here it is --}}      
    <div class="banner" style="background: url('../images/tp_banner_new.jpg') no-repeat top center / cover;">
        <div class="banner-content">
            <h2 class="text-light" style="">Training & Placement Cell | SITASRM | Career Excellence</h2>
            {{-- <h4 class="text-white">SITASRM Institute of Management & Technology (SIMT), Greater Noida</h4>         --}}
        {{-- <p>Apply now for SIMT’s two-year full-time PGDM program—where academic excellence meets professional growth.</p> --}}
        </div>
    </div>   
    <section class="container-lg p-4">
        {{-- <p style="font-family: Arial, Helvetica, sans-serif; margin: 30px 0 50px 0;">HOME > <span class="text-primary">ADMISSIONS</span></p> --}}
        <div class="row d-flex flex-column-reverse flex-lg-row">
            <div class="col-lg-12 main" style="font-family:Arial, Helvetica, sans-serif;">
                <h2 class="text-light" style="margin:20px 0; font-weight:100; line-height:1.6;">Training and Placement Cell</h2>                                
                <br>
                <h5>Bridging Academia and Industry for Career Success</h5>
                <br>

                <p>At SITASRM Institute of Management and Technology, we are deeply committed to nurturing future leaders and innovators by bridging the gap between academic learning and industry demands.</p>
                <p>Our dedicated Training and Placement efforts focus on equipping students with the necessary skills, knowledge, and practical experience to excel in their chosen careers across diverse industry verticals. This approach prepares them to secure positions in leading national and international Multinational Corporations (MNCs). </p>
                <br>
                <div class="content"> 
                    <h4>Comprehensive Training & Skill Development</h4>     
                    <p>We believes in learning beyond theory. Our training methodology emphasizes practical application and holistic development:</p>                                  
                    <ul>
                        <li style="list-style: disc;" ><strong>Experiential Learning:</strong> We prioritize hands-on experience through live projects, challenging industry partnerships, and internships, ensuring students graduate with a portfolio of real-world skills.  </li>
                        <li style="list-style: disc;" ><strong>Industry-Aligned Curriculum:</strong> Our courses are designed in collaboration with industry experts to ensure relevance and alignment with current market needs and emerging technologies. </li>
                        <li style="list-style: disc;" ><strong>Skill Enhancement:</strong> We conduct regular workshops and certification programs focused on enhancing both technical and soft skills, including communication, leadership, critical thinking, and specific management/technology tools. </li>
                        <li style="list-style: disc;" ><strong>Value-Added Certifications:</strong> To give our students a competitive edge, we offer training for prestigious certifications such as CFA, CISI, Six Sigma, Python, R, and SPSS. </li>
                        <li style="list-style: disc;" ><strong>Industry Interaction:</strong> Students benefit from regular guest lectures, seminars, workshops, and panel discussions featuring experts and leaders from various industries, providing invaluable insights into corporate realities. </li>
                    </ul>
                </div>

                <section class="content">                                    
                    <div class="container mt-4">
                        <h2 class="text-center mb-4">Dedicated Placement Support & Industry Connect</h2>
                        <div class="row p-0">
                            <div class="col-md-6 mb-3">
                                <div class="accordion-item">
                                    <div class="accordion-header btn-primary_2 text-light"><i class="bi bi-chevron-double-right"></i> Placement Cell</div>
                                    <div class="accordion-content">
                                        <p>We have dedicated placement support providing career advice, mentorship, and assistance throughout the placement process.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="accordion-item">
                                    <div class="accordion-header btn-primary_2 text-light"><i class="bi bi-chevron-double-right"></i> Strong Industry Linkages</div>
                                    <div class="accordion-content">
                                        <p>We maintain strong ties and collaborations with over leading companies and organizations, facilitating internships and final placements. </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="accordion-item">
                                    <div class="accordion-header btn-primary_2 text-light"><i class="bi bi-chevron-double-right"></i> Placement Preparation</div>
                                    <div class="accordion-content">
                                        <p>We integrate placement training from the beginning, offering tailored workshops, resume-building sessions, and mock interviews to prepare students for success. </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="accordion-item">
                                    <div class="accordion-header btn-primary_2 text-light"><i class="bi bi-chevron-double-right"></i> Mentorship</div>
                                    <div class="accordion-content">
                                        <p>Students receive guidance through joint mentoring programs involving both experienced faculty and industry professionals.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="accordion-item">
                                    <div class="accordion-header btn-primary_2 text-light"><i class="bi bi-chevron-double-right"></i> Placement Success</div>
                                    <div class="accordion-content">
                                        <p>We strive for excellent placement outcomes, connecting students with opportunities in leading national and international MNCs across diverse sectors. We are proud of our strong placement success rate.  </p>
                                    </div>
                                </div>
                            </div> 
                            
                            <div class="col-md-6 mb-3">
                                <div class="accordion-item">
                                    <div class="accordion-header btn-primary_2 text-light"><i class="bi bi-chevron-double-right"></i> Global Career Opportunities</div>
                                    <div class="accordion-content">
                                        <p>We prepares students to excel in a competitive global market by equipping them with cross-cultural competencies and language skills, alongside exposure to international business practices</p>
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
                <div class="content">                                    
                    <div class="row">
                        <div class=" col-lg-7 col-md-6 col-sm-12 d-flex align-items-center justify-content-center" style="flex-direction: column;">                       
                            <div class="elementor-element elementor-element-2772079 elementor-invisible elementor-widget elementor-widget-heading"
                                data-id="2772079" data-element_type="widget"
                                data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}"
                                data-widget_type="heading.default">
                                <div class="elementor-widget-container">                                    
                                    <h3 class="elementor-heading-title elementor-size-default">Our Recruiters<sup style="color: #000;">*</sup></h3>
                                </div>
                            </div>    
                            <p>We partners with a wide network of leading companies and organizations, including prominent national and international MNCs, to provide diverse career opportunities for our graduates. </p>                    
                        </div>
                        <div class="col-lg-5 col-md-6 col-sm-12">
                            <img src="{{asset('images/recruiters_logo.jpg')}}" alt="images" width="100%" height="100%">
                        </div>
                    </div>                                   
                </div>                
                <div class="content">
                    <h4>Contact Training & Placement</h4>
                    <p>For inquiries regarding internships, placements, or industry collaborations, please contact: +91-9560-990-539, +91-9560-550-691</p>                    
                </div>                
            </div>            
        </div>
    </section>
</div>
@endsection
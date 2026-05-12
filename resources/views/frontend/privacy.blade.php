@extends('frontend.layout')
@section('title', 'Privacy Policy ')


<link rel="stylesheet" href="{{ asset('css/tabs_container.css') }}">
<link rel="stylesheet" href="{{ asset('css/test-form.css') }}">

<style>
    .content {
        scroll-margin-top: 150px;
    }
    

    .content li {
        font-size: 18px;
        line-height: 1.5;
        margin: 20px 0;
    }
</style>

@section('main_content')
    <div data-elementor-type="wp-post" data-elementor-id="436" class="elementor elementor-436 elementor-304"
        style="background-color: #fff;">
        {{-- here it is --}}
        <section class="banner" style="background: url('../images/privacy-policy.jpg') no-repeat center center / cover;">
            <div class="banner-content">
                
            <h1 style="">Privacy Policy for SITASRM Institute of Management And Technology</h1>            
            {{-- <h4>Commitment to Privacy at SITASRM Engineering And Research Institute (seri)</h4> --}}
            <p style="color:#fff;"><i>We appreciate your cooperation in adhering to these guidelines.</i></p>
            </div>
        </section>
        
        
        <section class="container-lg p-4">
            {{-- <p style="font-family: Arial, Helvetica, sans-serif; margin: 30px 0 50px 0;">HOME > <span class="text-primary">ADMISSIONS</span></p> --}}
            <div class="row d-flex flex-column-reverse flex-lg-row">
                <div class="col-lg-12 main" style="font-family:Arial, Helvetica, sans-serif;">
                    <div class="content">
                        <h2>Privacy Policy for {{ env('COLLEGE_NAME') }}</h2>
                        <h4>Commitment to Privacy at {{ env('COLLEGE_NAME') }}</h4>
                        <p>At {{ env('COLLEGE_NAME') }}, operating under the distinguished patronage of <strong>SHRI KRISHNA
                                EDUCATIONAL SOCIETY</strong>, we are dedicated to safeguarding your privacy and ensuring the
                            security of your personal information. This Privacy Policy details the practices through which
                            we gather, utilize, disclose, and protect your data during your engagement with our website,
                            services, and academic programs.</p>
                        <p>We encourage all users to thoroughly review this policy to comprehend our institutional approach
                            to managing personal data.</p>
                    </div>

                    <div class="content">
                        <h4>Our Guiding Principle: SHRI KRISHNA EDUCATIONAL SOCIETY</h4>
                        <p>{{ env('COLLEGE_NAME') }} is an educational endeavor nurtured by the <strong>SHRI KRISHNA
                                EDUCATIONAL SOCIETY</strong>. This society is committed to advancing educational
                            opportunities and fostering environments of learning and growth. Our privacy practices are
                            firmly rooted in the ethos of this society, emphasizing transparency, integrity, and the
                            responsible stewardship of information entrusted to us by our students, faculty, and
                            stakeholders.</p>
                    </div>

                    <div class="content">
                        <h4>Key Provisions:</h4>
                        <ul>
                            <li><strong>Data Collection:</strong> Understanding the categories of personal data we acquire.
                            </li>
                            <li><strong>Information Utilization:</strong> Clarification of the purposes for which your data
                                is employed.</li>
                            <li><strong>Data Sharing:</strong> Explanation of when and with whom your data may be shared
                            </li>
                            <li><strong>Your Privacy Rights:</strong> Elucidation of your prerogatives concerning your
                                personal data.</li>
                            <li><strong>Contact Details:</strong> Guidance on reaching our designated Privacy Officer for
                                inquiries.</li>
                        </ul>
                    </div>

                    <div class="content">
                        <h4>Table of Contents</h4>
                        <li><a href="#introduction  ">Introduction</a></li>
                        <li><a href="#information_collection  ">Information Collection</a></li>
                        <li><a href="#utilization_of_information  ">Utilization of Information</a></li>
                        <li><a href="#disclosure_of_information  ">Disclosure of Information</a></li>
                        <li><a href="#cookies_and_tracking_technologies  ">Cookies and Tracking Technologies</a></li>
                        <li><a href="#your_data_protection_rights_and_choices  ">Your Data Protection Rights and Choices</a></li>
                        <li><a href="#data_security_measures  ">Data Security Measures</a></li>
                        <li><a href="#data_retention_principles  ">Data Retention Principles</a></li>
                        <li><a href="#external_website_links  ">External Website Links</a></li>
                        <li><a href="#privacy_concerning_minors  ">Privacy Concerning Minors</a></li>
                        <li><a href="#international_data_transfer_policy  ">International Data Transfer Policy</a></li>
                        <li><a href="#amendments_to_this_privacy_policy  ">Amendments to this Privacy Policy</a></li>
                        <li><a href="#grievance_redressal_officer  ">Grievance Redressal Officer</a></li>
                        <li><a href="#contact_information">Contact Information</a></li>                        
                    </div>

                    <div class="content" id="introduction">
                        <h4>1. Introduction</h4>
                        <p>Welcome to the official Privacy Policy of {{ env('COLLEGE_NAME') }}. We are committed to
                            upholding your privacy and ensuring that all personal information is handled with the utmost
                            care and responsibility. This policy outlines how we collect, use, and protect your data as you
                            interact with our digital platforms and academic services.</p>
                        <p><strong>About Us and Our Trust</strong>: {{ env('COLLEGE_NAME') }} is a premier educational
                            institution situated at Knowledge Park 3, Greater Noida, Uttar Pradesh. Our institute proudly
                            offers the PGDM program. We operate under the benevolent guidance and support of the SHRI
                            KRISHNA EDUCATIONAL SOCIETY, a trust dedicated to fostering a high standard of education and
                            contributing positively to society.</p>
                    </div>

                    <div class="content" id="information_collection">
                        <h4>2. Information Collection</h4>
                        <p>We collect various forms of information to deliver and enhance our educational services. This
                            typically includes:</p>
                        <ul>
                            <li style="list-style:disc;">
                                <p><strong>Personally Identifiable Information:</strong>Such as your full name, email
                                    address, contact telephone numbers, date of birth, residential address, academic
                                    qualifications (e.g., prior degrees, marks), and financial details required for fee
                                    payments or scholarships. This information is provided by you during applications,
                                    admissions, course registrations, or direct communications.</p>
                            </li>
                            <li>
                                <p><strong>Technical Information:</strong>This encompasses your Internet Protocol (IP)
                                    address, browser specifics, device identifiers, and aggregated data regarding your
                                    navigation patterns on our website. This data is gathered through the use of cookies and
                                    similar digital tools.</p>
                            </li>
                            <li>
                                <p><strong>Academic Engagement Data: </strong>Information related to your participation in
                                    our programs, which may include attendance records, submission of assignments,
                                    examination performance, and feedback provided.</p>
                            </li>
                        </ul>
                    </div>

                    <div class="content" id="utilization_of_information">
                        <h4>3. Utilization of Information</h4>
                        <p>The data we collect serves several crucial purposes, primarily aimed at providing you with
                            quality educational services and improving your overall experience:</p>

                        <ul>
                            <li>To facilitate the provision and continuous enhancement of our academic programs and
                                services.</li>
                            <li>To efficiently process your applications, manage course enrollments, and administer fee
                                payments</li>
                            <li>To maintain effective communication with you regarding academic updates, new program
                                announcements, admission-related information, and other pertinent notices.</li>
                            <li>To personalize your educational journey, adapting to your preferences and academic progress.
                            </li>
                            <li>To conduct in-depth analysis of website usage, optimize functionality, and refine our
                                service offerings.</li>
                            <li>To ensure compliance with all applicable legal and regulatory requirements, and to uphold
                                the rights and safety of us and our community members.</li>
                            <li>For internal administrative functions and maintaining accurate institutional records.</li>
                        </ul>
                    </div>

                    <div class="content" id="disclosure_of_information">
                        <h4>4. Disclosure of Information</h4>
                        <p>We values your privacy and does not engage in the sale or rental of your personal information to
                            third parties for commercial gain. However, there are specific circumstances under which your
                            information may be shared:</p>

                        <ul>
                            <li><strong>External Service Providers:</strong> We may share data with trusted third-party
                                vendors who assist us in critical operational areas such as payment processing, website
                                hosting, data analytics, and other essential support functions. Such sharing is always
                                governed by strict confidentiality agreements.</li>
                            <li><strong>Legal and Regulatory Compliance:</strong> Your information may be disclosed if
                                mandated by law, compelled by a court order, or deemed necessary to protect the legitimate
                                rights, property, or safety, our students, or the wider public. This includes cooperation
                                with lawful requests from governmental or regulatory bodies.</li>
                            <li><strong>Associated Entities:</strong> Information may be shared with other institutions or
                                initiatives operating under the umbrella of the SHRI KRISHNA EDUCATIONAL SOCIETY for
                                administrative or operational coherence, always upholding consistent privacy standards.</li>
                            {{-- <li><strong>Academic Affiliates:</strong> In specific instances, data may be shared with affiliated universities (e.g., AKTU) or accreditation authorities (e.g., AICTE) for the verification of academic credentials or compliance with program guidelines.</li> --}}
                        </ul>
                    </div>

                    <div class="content" id="cookies_and_tracking_technologies">
                        <h4>5. Cookies and Tracking Technologies</h4>
                        <p>Our website utilizes cookies and similar tracking technologies to enhance your Browse experience,
                            analyze site traffic, and support the delivery of our educational content. These technologies
                            enable us to understand user behavior and tailor our services accordingly. You retain the right
                            to manage your cookie preferences through your web browser settings. Please note that disabling
                            certain cookies may impact the full functionality and user experience of our platform.</p>
                    </div>

                    <div class="content" id="your_data_protection_rights_and_choices">
                        <h4>6. Your Data Protection Rights and Choices</h4>
                        <p>{{ env('COLLEGE_NAME') }} respects your rights regarding your personal data:</p>
                        <ul>
                            <li><strong>Access and Correction:</strong> You have the right to request access to your
                                personal information and to have any inaccuracies corrected or updated</li>
                            <li><strong>Erasure (Right to Be Forgotten):</strong> You may request the deletion of your
                                personal information, subject to any overriding legal obligations or legitimate operational
                                requirements.</li>
                            <li><strong>Opt-out of Communications:</strong> You have the option to unsubscribe from
                                marketing and promotional communications.</li>
                            <li><strong>Withdrawal of Consent:</strong> Should our processing of your data be based on your
                                consent, you are entitled to withdraw that consent at any time, impacting future processing.
                            </li>
                            <li><strong>Data Portability:</strong> You may request a copy of the personal data you have
                                provided to us in a structured, commonly used, and machine-readable format.</li>
                        </ul>
                        <p>To exercise any of these rights, please contact our designated Grievance Redressal Officer using
                            the contact details provided in this policy.</p>
                    </div>

                    <div class="content" id="data_security_measures">
                        <h4>7. Data Security Measures</h4>
                        <p>We implement robust technical and organizational security protocols designed to protect your
                            information from unauthorized access, disclosure, alteration, or destruction. While we strive
                            for comprehensive data protection, it is important to acknowledge that no method of internet
                            transmission or electronic storage is entirely e is entirely infallible. Consequently, absolute
                            security cannot be guaranteed. Users are advised to take personal precautions, such as
                            safeguarding their login credentials.</p>
                    </div>

                    <div class="content" id="data_retention_principles">
                        <h4>8. Data Retention Principles</h4>
                        <p>We retain your personal information only for the duration necessary to fulfill the purposes for
                            which it was originally collected, including adherence to legal, accounting, or reporting
                            obligations. The specific retention period is determined by factors such as the type of data,
                            the purpose of its collection, and any relevant statutory requirements. Academic records, for
                            instance, may be retained for longer periods as required by educational regulations.</p>
                    </div>

                    <div class="content" id="external_website_links">
                        <h4>9. External Website Links</h4>
                        <p>Our website may feature links to external third-party websites that are not under the operational
                            control of. This Privacy Policy exclusively applies to {{ env('COLLEGE_NAME') }}'s website and
                            services. We bear no responsibility for the privacy practices or the content of any external
                            websites. We strongly advise you to review the privacy policies of any third-party sites you
                            choose to visit.</p>
                    </div>
                    <div class="content" id="privacy_concerning_minors">
                        <h4>10. Privacy Concerning Minors</h4>
                        <p>Our academic and digital services are not intended for individuals under the age of 18. We do not
                            knowingly collect personal data from minors. If you are a parent or legal guardian and believe
                            that your child has provided us with personal information, please contact us immediately. We
                            will take prompt action to remove such information and, if applicable, terminate the minor's
                            account.</p>
                    </div>


                    <div class="content" id="international_data_transfer_policy">
                        <h4>11. International Data Transfer Policy</h4>
                        <p>{{ env('COLLEGE_NAME') }} primarily conducts its operations within the geographical boundaries
                            of India. As such, your personal data will typically be stored and processed within India. Our
                            current operational model does not generally involve the transfer of data outside of India for
                            the services provided through our platform. Should circumstances necessitate international data
                            transfers in the future, we commit to implementing appropriate safeguards to ensure robust data
                            protection in compliance with applicable regulations.</p>
                    </div>


                    <div class="content" id="amendments_to_this_privacy_policy">
                        <h4>12. Amendments to This Privacy Policy</h4>
                        <p>We reserve the right to revise this Privacy Policy periodically to reflect changes in our data
                            handling practices or to comply with evolving legal requirements. Any modifications will be
                            posted on this page, accompanied by an updated effective date. We encourage you to regularly
                            review this Privacy Policy for any changes. Significant amendments will be communicated to you
                            as required by prevailing laws.</p>
                    </div>

                    <div class="content" id="grievance_redressal_officer">
                        <h4>13. Grievance Redressal Officer</h4>
                        <p>For any inquiries, concerns, or grievances related to this Privacy Policy or the handling of your
                            personal data, please direct your correspondence to our designated Grievance Redressal Officer:
                        </p>
                        <p><strong>Contact:</strong> <a href="tel:01204109418 ">0120-4109418 </a> | <a
                                href="tel:01204106050">0120-4106050</a></p>
                        <p><strong>Name and Address of the Institution:</strong> {{ env('COLLEGE_NAME') }}, Plot No. 25/1,
                            Knowledge Park III, Greater Noida, Uttar Pradesh 201310 </p>
                    </div>

                    <div class="content" id="contact_information">
                        <h4>14. Contact Information</h4>
                        <p>Should you have any questions regarding this Privacy Policy or wish to discuss any aspect of our
                            data practices, please do not hesitate to contact us:</p>
                        <p><strong>Phone:</strong> <a href="tel:+919560201536">+91-9560-201-536</a> | <a
                                href="tel:+919560339929">+91-9560-339-929</a>, <a href="tel:01204109418">0120-4109418</a>
                        </p>
                        <p><strong>Email:</strong> <a href="mailto:admissions@simt.net.in">admissions@simt.net.in</a> <a
                                href="mailto:info@simt.net.in">info@simt.net.in</a>
                            (For admission-related inquiries, please contact
                            <a href="mailto:admissions@sitasrm.ac.in">admissions@sitasrm.ac.in</a>)
                        </p>
                        <p><strong>Mailing Address:</strong> {{ env('COLLEGE_NAME') }}, Plot No. 25/1, Knowledge Park III,
                            Greater Noida, Uttar Pradesh 201310</p>
                        <p><strong>Website:</strong> <a target="__blank" href="https://simt.net.in">SIMT Official
                                Website</a></p>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

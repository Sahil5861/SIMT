@extends('frontend.layout')
@section('title', 'Anti Ragging Policy at')

@section('css')    
<link rel="stylesheet" href="{{asset('css/tabs_container.css')}}">
<link rel="stylesheet" href="{{asset('css/test-form.css')}}">
@endsection




@section('main_content') 
<div data-elementor-type="wp-post" data-elementor-id="436" class="elementor elementor-436 elementor-304">
    {{-- here it is --}}      
    <section class="banner" style="background: url('../images/anti_ragging.jpg') no-repeat center center / cover;">
        <div class="banner-content">
            <h2 class="text-light" style="">Anti-Ragging policy | Zero Tolerance Policy SITASRM</h2>
            {{-- <h4 class="text-white">SITASRM Institute of Management & Technology (SIMT), Greater Noida</h4>         --}}
        {{-- <p>Apply now for SIMT’s two-year full-time PGDM program—where academic excellence meets professional growth.</p> --}}
        </div>
    </section>
    <script>
        // Counter Animation
        const counters = document.querySelectorAll('.counter');
        counters.forEach(counter => {
            const updateCount = () => {
                const target = +counter.getAttribute('data-target');
                let count = +counter.innerText;
                const increment = target / 100;

                if (count < target) {
                    counter.innerText = Math.ceil(count + increment);
                    setTimeout(updateCount, 50);
                } else {
                    counter.innerText = target;
                }
            };
            updateCount();
        });
    </script>
    <section class="container-lg p-4">
        {{-- <p style="font-family: Arial, Helvetica, sans-serif; margin: 30px 0 50px 0;">HOME > <span class="text-primary">ADMISSIONS</span></p> --}}
        <div class="row d-flex flex-column-reverse flex-lg-row">
            <div class="col-lg-12 main" style="font-family:Arial, Helvetica, sans-serif;">
                <h1 style="margin:20px 0; font-weight:100; line-height:1.6;">{{env('COLLEGE_NAME') }} - Anti-Ragging Policy</h1>                
                <h5><i>"Ragging is a Criminal Offense. Ragging is Strictly Prohibited."</i></h5>

                <h6><b>{{env('COLLEGE_NAME')}} follows a ZERO TOLERANCE APPROACH TOWARDS RAGGING, PHYSICAL or MENTAL ABUSE. {{env('COLLEGE_NAME')}} advocates Psychological Safety </b></h6>
                <p>At {{env('COLLEGE_NAME')}}, we are committed to fostering an environment that is safe, respectful, and inclusive for all students. We will not tolerate ragging in any form and strictly comply with the State Government and Central Government guidelines and regulations to eliminate this negative practice.</p>                

                <p>The policy aims to create an educational, living environment that is free from intimidation, hostility or abuse ensuring a congenial environment for all.</p>
                <br>
                <div class="content"> 
                    <h4>Nomenclature followed- the Consequences of Ragging</h4>                   
                    <p>Any student found to have violated the Terms of Anti-Ragging may face devastating consequences, including: </p>

                    <ul>
                        <li style="list-style: upper-alpha;">Filing of a formal complaint by the offended with an Initial Review by the Anti-Ragging Committee</li>
                        <li style="list-style: upper-alpha;">Assignment of an Investigator by the Anti-Ragging Committee </li>
                        <li style="list-style: upper-alpha;">Written Notice to Parties mentioning the Objection by the Anti-Ragging  Committee</li>
                        <li style="list-style: upper-alpha;">Written Statement from Respondent</li>
                        <li style="list-style: upper-alpha;">Submission of Investigation report by the Anti-Ragging Committee with penalization which could be suspension/rustication or other measures as deemed fit</li>
                    </ul>

                    <strong>{{env('COLLEGE_NAME')}} Established Anti-Ragging Committee</strong>
                    <p>We critically ensure compliance with all anti-ragging laws and regulations that are in effect, and actively monitor and oversee the prevention of ragging at the institution.</p>

                    {{-- <table class="table table-stripped">
                        <thead>
                            <tr>
                                <th>S. No.</th>
                                <th>Name</th>
                                <th>Position</th>
                                <th>Designation</th>
                                <th>Email id.</th>
                                <th>Contact</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Dr. S. S. S. Rao</td>
                                <td>Chairman</td>
                                <td>Anti-Ragging Committee</td>
                                <td>sssr@simt.ac.in</td>
                                <td>94400 12345</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Dr. S. S. S. Rao</td>
                                <td>Member</td>
                                <td>Anti-Ragging Committee</td>
                                <td>sssr@simt.ac.in</td>
                                <td>94400 12345</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Dr. S. S. S. Rao</td>
                                <td>Member</td>
                                <td>Anti-Ragging Committee</td>
                                <td>sssr@simt.ac.in</td>
                                <td>94400 12345</td>
                            </tr>
                        </tbody>
                    </table> --}}
                </div>

                <div class="content">
                    <h4>Our Proactive Approach to Addressing Ragging Incidents:</h4>
                    <p>Upon receiving a recommendation from the Anti-Ragging Squad or any information about a reported ragging incident, the Head of the Institution must take prompt action: </p>

                    <ul>
                        <li style="list-style:disc;"><strong>Legal Analysis:</strong> The Head must promptly determine if the reported incident amounts to a cognizable offence under the penal laws. </li>
                        <li style="list-style:disc;"><strong>Filing FIR:</strong> If it is established that a case is made out, the Head will file a First Information Report (“FIR”) with the police or appropriate local authorities, either directly or through an authorized member of the Anti-Ragging Committee.</li>
                        <li style="list-style:disc;"><strong>Internal Inquiry:</strong> In parallel, the institution will, through an inquiry (to be conducted in such a manner that is deemed appropriate), initiate its own comprehensive inquiry into the facts of the incident.</li>
                        <li style="list-style:disc;"><strong>Immediate Action:</strong> Suitable action will be taken against the student(s) involved, based on the inquiry findings and whether the latter has occurred with or without deliberation having taken place in an Anti-Ragging Committee meeting. </li>
                        <li style="list-style:disc;"><strong>Convening of the Committee:</strong> The Head of the Institution, as the Chair of the Anti-Ragging Committee, will summon a meeting of all members of the Committee within twenty-four hours of receipt of information/recommendation regarding a ragging incident to discuss and determine the action to be recommended.</li>
                    </ul>
                </div>

                <div class="content">
                    <h4>Guaranteeing Fast and Fair Resolution</h4>
                    <p>{{env('COLLEGE_NAME')}} is dedicated to ensuring a prompt and fair resolution of all reported cases of ragging. The internal enquiry process by the institution will begin and will be concluded without delay on no occasion later than seven days from the occurrence being reported.</p>

                    <ul>
                        <li><strong>The Role of an Anti-Ragging Committee in the Enquiry:</strong> The Anti-Ragging Committee will undertake an enquiry into all instances of ragging referred to it by the Head of the Institution, or upon receiving any information pertaining to such an incident.</li>
                        <li><strong>Fair and Transparent Process:</strong> The Anti-Ragging Committee will provide and conduct the enquiry with respect to a fair and transparent process and will naturally behove to the principles and practices of natural justice.</li>
                        <li><strong>Opportunity for Fair Hearing:</strong> The student(s) accused of ragging and any other pertinent witnesses will have an appropriate fair opportunity to respond to the facts, documents, or circumstances concerning the alleged incident regarding their conduct.</li>
                        <li><strong>Consideration of All Relevant Evidence:</strong> The Committee will take careful consideration and review all evidence presented and any other relevant issues as appropriate.</li>
                        <li><strong>Recommendations to the Head:</strong> Upon consideration of the enquiry, the Anti-Ragging Committee will write a full report with their recommendations and submit the report to the Head for appropriate action.</li>
                    </ul>
                    <p>{{env('COLLEGE_NAME')}} is committed to ensuring that every student can learn and develop in a safe and supportive environment that is free of ragging. We invite all students to report any incidents of ragging without fear. Your physical and psychological safety and well-being is our primary concern.</p>
                </div>


                
            </div>            
        </div>
    </section>
</div>
@endsection

@extends('frontend.layout')
@section('title', 'Rules and Regulations')

<link rel="stylesheet" href="{{asset('css/tabs_container.css')}}">
<link rel="stylesheet" href="{{asset('css/test-form.css')}}">

<style>    
    .main h3, .main h1{
        font-family: yale, TimesNewRoman, Times New Roman, Times, Baskerville, Georgia, serif;
        font-weight: bold;
    }
    .banner-content h1, .banner-content h2{
        font-size: 50px;
    }


    .main p{
        /* font-family: Mallory, 'Gill Sans', 'Gill Sans MT', Calibri, Arial, sans-serif; */
        line-height: 1.6;
        font-weight: 400;
        font-size: 18px;
    }

    .nav-list {
        list-style: none;
        padding: 0;
        margin: 0;
        width: 100%;
        max-width: 300px; /* Adjust width as needed */
    }

    .nav-list li {
        font-family: "Arial", sans-serif; /* Choose a clean font */
        font-size: 16px;
        font-weight: normal;
        padding: 15px;
        border-bottom: 1px solid #ddd; /* Light separator */
        text-align: left;
        cursor: pointer;
        transition: background 0.3s;
    }

    .nav-list li:hover {
        background-color: #f5f5f5; /* Light hover effect */
    }

    .main .content{
        margin:20px auto;
    }

    .content li{        
        font-size: 18px;
        line-height: 1.5;
        margin: 20px 0;
    }
    

    @media screen and (max-width:990px){
        .nav-responsive-div{
            overflow-x: auto;
            white-space: nowrap; /* Prevent text from wrapping */
            position: sticky;
            top: 135px;
            /* background: #333; */
            background-color: #fff;
            /* box-shadow: 0px 5px 10px rgba(0, 0, 0, 0.5); */
            border-bottom: 1px solid #888;

        }
        .nav-responsive{
            display: flex;
            width: 100%;                         
        }
        .nav-responsive li{
            flex: 1 1 100%;
            text-align: left;
            cursor: pointer;
        }

        .nav-responsive li.active-nav {
            border-bottom: 1px solid #000;
        }
    }


        .btn-primary_2{
            background-color: var(--e-global-color-primary) !important;
        }

        
        .counter-section {
            position: absolute;
            top: 50%;
            right: 5%;
            transform: translateY(-50%);            
            color: white;
            padding: 40px;
            width: 35%;
        }
        .counter-table {
            width: 100%;
            padding: 20px;
            background-color: #fff;
        }
        .counter-table td {
            padding: 10px;
            text-align: left;
            cursor: pointer;
        }
        .counter-table p{
            font-weight: bold;
        }
        .counter {
            font-size: 2.5rem;
            font-weight: bold;
            color: red;
        }

    .section-dark{
        position: relative;
    }

    .section-dark::before{
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        height: 100%;
        width: 100%;
        background-color: rgba(0, 0, 0, 0.6);
        z-index: 1;
    }
    .card .card-img-top{
        max-height: 344px !important;
    }

</style>

@section('main_content') 
<div data-elementor-type="wp-post" data-elementor-id="436" class="elementor elementor-436 elementor-304">
    {{-- here it is --}}      
    <section class="banner" style="background: url('../images/rules_banenr.jpg') no-repeat center center / cover;">
        <div class="banner-content">
            <h2 class="text-light" style="">Student Guidelines: Rules and Regulations</h2>            
            {{-- <h4>To ensure a productive and respectful learning environment, we have established the following rules and regulations for students.</h4> --}}
            <p style="color:#fff;"><i>The Mission is to educate and prepare Leaders <br> and Technocrats for our Society.</i></p>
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
               
                <div class="content"> 
                    <h4>A. College Timings</h4>                   
                    {{-- <li>Our academic day runs from 9:40 a.m. to 4:40 p.m.</li>
                    <li>To minimize disruptions, students are expected to arrive by 9:40 a.m. and are not permitted to leave before 4:40 p.m.</li> --}}
                    <li>For convenient commuting, we provide bus service with various boarding points.</li>                                      
                </div>
                      
                {{-- <div class="content"> 
                    <h4>B. Dress Code</h4>                   
                    <b>We expect all students to maintain a neat and professional appearance while on campus.</b>
                    <li><strong>Boys:</strong> Formal pants and tucked-in shirts are required, along with formal shoes. Sports shoes and slippers are not allowed.</li>
                    <li><strong>Girls:</strong> Salwar suits are the expected attire</li>
                    <li>In case the students are wearing expensive gold ornaments, the institution will not be liable for any loss.   </li>
                    <li><strong>Lab/Workshop Dress Code:</strong> For Physics, Chemistry, Computer, and Electronics Laboratories, both boys and girls must wear a white overcoat and shoes as prescribed.  </li>                    
                </div> --}}
            
                <div class="content">
                    <h4>B. Academic Activity and Support</h4>
                    <li>Students must wear their Identity Cards at all times while on campus</li>
                    <li>Every student is assigned a faculty co-ordinator who provides guidance on academic and other related matters. Students are encouraged to approach their faculty co-ordinator for assistance.</li>
                    <li>We conduct two internal assessments per semester, and results are shared with parents via SMS and WhatsApp</li>
                    <li>Parents are encouraged to actively monitor their child's academic progress and communicate with the student’s counselor.  </li>
                    <li>Special coaching classes are regularly held for students who need additional academic support.  </li>
                    <li>Regular attendance in theory and laboratory classes is mandatory.  </li>
                    <li>Students must obtain prior permission for any leave of absence. Parents will be notified of absences via SMS and WhatsApp.  </li>
                    <li>All leave requests, medical certificates, and permissions for academic and hostel-related matters should be addressed to the HOD/Director</li>
                    <li>Requests for bonafide certificates, expenditure certificates, Government scholarship forms, and book bank applications should be addressed to the Director.  </li>
                </div>

                <div class="content">
                    <h4>C. Leaves Regulations</h4>
                    <p>Please take note of the following leave regulations:  </p>

                    <strong>One day Leave:</strong>
                    <ul>
                        <li style="list-style: square">A leave letter, signed by the student and parents (for day scholars) or warden (for hostellers), must be submitted the previous day</li>
                        <li style="list-style: square">OR, in case of unavoidable circumstances, a leave letter signed by the parents can be submitted on the same day. </li>
                    </ul>

                    <strong>Leave for four days or more:</strong>
                    <ul>
                       <li style="list-style: square;">The leave letter, with the parent’s signature, must be submitted the previous day.</li>
                       <li style="list-style: square;">An additional leave letter should be submitted on the first day of leave through a parent/guardian.</li>
                       <li style="list-style: square;">Parents may also call the office to inform the respective HOD about their ward’s leave. </li>
                       <li style="list-style: square;">For family functions or medical reasons, parents should meet the respective attendance in-charge in person to request leave.</li>
                    </ul>
                </div>

                <div class="content">
                    <h4>D. Attendance Requirements</h4>
                    <li>UG degree course students must maintain a <b style="font-weight: bold;">minimum of 75% attendance</b> to be eligible to appear for University Examinations. </li>
                    <li>As per guidelines, the conditions to qualify for completing a semester are: </li>

                    <style>
                        ul.diamond-list {
                          list-style: none;
                          padding-left: 1.5rem;
                        }
                    
                        ul.diamond-list li::before {
                          content: "♦";                          
                          font-size: 0.8rem;
                          display: inline-block;
                          width: 1em;
                          margin-left: -1em;
                        }
                    </style>
                    <ul class="diamond-list">
                        <li style="list-style:">Students are expected to attend all classes. </li>
                        <li style="list-style:">However, for unavoidable reasons like medical issues, sports participation, or personal reasons, students must secure at least 75% attendance in each semester.</li>
                        <li style="list-style:">In extraordinary cases, such as severe medical problems or representing the college at state or national level competitions, students with 65% attendance may be permitted to take University Examinations.  </li>
                        <li style="list-style:">Students with less than 65% overall attendance will not be allowed to take the University Examination under any circumstances.</li>
                        <li style="list-style:">These students will be required to repeat the entire year. </li>
                    </ul>
                </div>

                <div class="content">
                    <h4>E. EXAMINATION RULES </h4>
                    <p>Students should adhere to the following rules during the administration of regularly scheduled midyear or final examinations. </p>
                    <li>During bathroom breaks, students should not use computers, telephones (land line or cellular), tablets, or other communications devices. </li>
                    <li>In order to avoid any possible suggestion of improper behavior during an examination, undergraduates should refrain from communication with other students while an exam is in progress.  </li>
                    <li>Students should also not retain or refer to any books or papers during an examination except with the express permission of the instructor or teaching staff. </li>
                    <li>Eating and drinking are not permitted in any examination room. </li>
                    <li>Personal belongings should be put away and all mobile phones and other electronic devices should be turned off. </li>
                    <li>In the event of a fire, students should take their personal belongings, their exam, and booklets and meet in the location announced at the beginning of the exam. Students should not leave the exam site or the emergency meeting location with any exam materials, nor should they discuss the exam with other students during the emergency procedures. </li>
                    <li>A student who is present for an student who is present for any part of an examination is never entitled to a makeup exam. </li>
                    <li>For violation of the examination rules or dishonesty in an examination, a student may be required to withdraw from the College. Students who fail to obey instructions are liable to disciplinary act.</li>

                    <p><strong>LATE ARRIVAL TO EXAMINATION:</strong></p>

                    <li>A student who is late for an exam may be refused admission and reported as absent. Students who are late for a final exam should report directly to the exam room. No one will be admitted to an examination more than 30 minutes after the start of the exam. Ordinarily, latecomers will not be allowed to make up lost time.</li>
                </div>

                <div class="content">
                    <h4>F. Technology Use</h4>
                    <li>We recognizes the importance of technology in modern education, the use of cell phones during class hours is strictly prohibited to minimize distractions and maintain a focused learning environment</li>
                    <li>Students are expected to use college computer and internet resources responsibly and ethically, adhering to all institutional policies regarding online behavior.</li>
                    <li>Any misuse of technology, including but not limited to cyberbullying, unauthorized access to systems, or distribution of inappropriate content, will result in disciplinary action.</li>
                </div>

                <div class="content">
                    <h4>G. General Conduct and Discipline</h4>
                    <li>Students are expected to conduct themselves with respect and courtesy towards faculty, staff, and fellow students at all times.</li>
                    <li>Any form of disruptive behavior, including but not limited to shouting, loitering in unauthorized areas, or causing disturbances in classrooms or the library, is strictly prohibited.</li>
                    <li>We maintains a zero-tolerance policy towards ragging. Any student involved in ragging will face severe disciplinary action, including the possibility of expulsion and legal consequences.  </li>
                    <li>Students are responsible for maintaining cleanliness of the campus and its facilities. Littering, vandalism, or damage to college property will not be tolerated.</li>
                    <li>Violation of any of these rules and regulations may result in disciplinary action, the severity of which will be determined by the institution based on the nature of the offense.</li>

                    <li>We prohibits unauthorized recording of any kind; this includes audio, video, or photographic recording. Any recording or attempt to record, inside the classroom or elsewhere, requires prior consent from all those being recorded. Secretly recording any conversation is not permitted, whether in person, over the phone, or by any other medium. We believe that these guidelines will help in maintaining a disciplined and ethically progressive academic community. </li>
                    <li>To safeguard the integrity of we resources, the College relies on its students to use them with care, appropriately, and as authorized; to respect the rights of others who also have access; and to observe the rules granting access to, and use of, those resources. Failure to abide by the rules governing use of College resources ordinarily will result in disciplinary action.</li>
                    <li>Physical Violence:  We strives to maintain a safe and secure environment for all members of the community and thus does not tolerate physical violence or threats of physical violence used by or against the members of the community. Students are expected to avoid all physical conflicts, confrontations, and altercations unless their own safety or that of another is at extreme jeopardy. Failure to do so will ordinarily result in disciplinary action, including, but not limited to, requirement to withdraw from the College. </li>

                    <li>Honesty: The College expects that all students will be honest and forthcoming in their dealings with the members of this community. A student who commits an offense against law and order during a public disturbance or demonstration or who disregards the instructions of any other College Authority at such a time is subject to disciplinary action and may be required to withdraw. </li>
                    <li>Drugs and Alcohol: Institute expects its students and employees to maintain an environment that is safe and healthy. The unlawful possession, use, or distribution of illicit drugs and alcohol by students on institute's property or as a part of any colege activity are violations of College rules as well as the law. Possession, use, or distribution of certain nonprescription drugs, including marijuana, amphetamines, heroin, cocaine, and nonprescription synthetics; procurement or distribution of alcohol by anyone are violations of the law and of institute policy. All students are expected to comply with all applicable city, state, and country laws and regulations as well as with all College rules governing the use and possession of alcohol. The College does not permit transportation or consumption of alcoholic beverages in open containers in public areas or otherwise on campus. </li>
                    <li>DISCIPLINARY ACTION:  The College will take serious action on students, requirement to suspension, expulsion, rustication, in any case involving the possession in quantity or the sale or distribution of drugs, or when cases of drug and alcohol use create a danger to individuals or to the community at large. The College will also take action in cases in which a student is involved in the falsification of identification with the intent of obtaining alcohol. If a person was seriously harmed, or could have been seriously harmed, as a result of consuming drugs or alcohol provided by another person, then the College may take disciplinary action against the person who provided the drugs or alcohol, up to and including requirement to withdraw from college.</li>
                </div>

                <strong><i>"The Institute welcomes students to the campus for intellectual expansiveness, wide-ranging perspectives, and freedom to buzz with ideas and innovation. Approaching questions with curiosity and pursuing excellence in all we do—this is our ethos. In our effort to make meaningful contributions to society, we expect our students to abide by the academic and non-academic rules"</i></strong>
                                
                
            </div>            
        </div>
    </section>
</div>
@endsection

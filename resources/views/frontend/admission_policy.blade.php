@extends('frontend.layout')
@section('title', 'Admission Policy')

@section('css') 
<link rel="stylesheet" href="{{asset('css/tabs_container.css')}}">
<link rel="stylesheet" href="{{asset('css/test-form.css')}}">
@endsection

@section('main_content') 
<div data-elementor-type="wp-post" data-elementor-id="436" class="elementor elementor-436 elementor-304">
    {{-- here it is --}}      
    <div class="banner" style="background: url('../images/admission_policy.png') no-repeat center center / cover;">
        <div class="banner-content">
            <h2 class="text-light" style="">Admission Policy & Eligibility Criteria | PGDM</h2>    
            <h4 class="text-white">SITASRM Institute of Management & Technology , Greater Noida</h4>        
            <p>Apply now for two-year full-time PGDM program—where academic excellence meets professional growth.</p>
        </div>
    </div>    
    <section class="container-lg p-4">
        {{-- <p style="font-family: Arial, Helvetica, sans-serif; margin: 30px 0 50px 0;">HOME > <span class="text-primary">ADMISSIONS</span></p> --}}
        <div class="row d-flex flex-column-reverse flex-lg-row">
            <div class="col-lg-12 main" style="font-family:Arial, Helvetica, sans-serif;">                
                <div class="content">
                    <h1>Overview</h1>                   
                    <p>Welcome to the <strong>SITASRM Institute of Management & Technology</strong>. Our two-year, full-time <strong>Post Graduate Diploma in Management (PGDM)</strong> is a professional programme meticulously designed to cultivate the next generation of business leaders, entrepreneurs, and managers.</p>
                    <p>We take pride in an admission process that is transparent, merit-based, and fair, strictly adhering to the guidelines.</p>
                    
                </div>                

                <div class="content">
                    <h4>Eligibility Criteria</h4>
                    <p>To be considered for the PGDM programme, candidates must meet the following requirements:</p>
                    <ul>
                        <li><strong>Educational Qualification:</strong> A Bachelor’s Degree in any discipline from a recognized university.</li>
                        <li><strong>Minimum Marks:</strong> At least 50% marks in graduation (45% for reserved categories as per government norms).</li>
                        <li><strong>Final Year Students:</strong> If you are currently appearing for your final year exams, you are eligible to apply, provided you submit proof of completion before the programme begins.</li>
                        <li><strong>Entrance Exams:</strong> Candidates must have a valid score from any of the following national-level management exams: <strong>CAT, MAT, XAT, CMAT, ATMA, or GMAT</strong>.</li>
                    </ul>                    
                </div>

                <div class="content">
                    <h4>The Admission Journey</h4>
                    <p>Our multi-stage selection process evaluates your academic foundation, aptitude, and leadership potential.</p>

                    <li style="list-style: none">
                        <b style="font-weight: 600">Step 1: Application</b>
                        <p>Submit your application (online or offline) with your academic records, entrance exam scorecard, ID proof, photographs, and the application fee.</p>
                    </li>

                    <li style="list-style: none">
                        <b style="font-weight: 600">Step 2: Shortlisting</b>
                        <p>We shortlist candidates based on entrance exam scores, past academic performance, and relevant work experience.</p>
                    </li>

                    <li style="list-style: none">
                        <b style="font-weight: 600">Step 3: Selection Rounds</b>
                        <p>Shortlisted candidates are invited for:</p>
                        <ul>
                            <li>Group Discussion (GD)</li>
                            <li>Personal Interview (PI)</li>
                            <li>Written Ability Test (WAT) (Optional)</li>
                        </ul>
                    </li>  
                    <p>These rounds help us assess your communication, analytical abilities, and personality traits.</p>                  
                </div>


                <div class="content">
                    <h4>Final Selection Weightage</h4>
                    <p>Your final merit is calculated using a comprehensive weightage system:</p>

                    <table>
                        <thead>
                            <tr>
                                <th>Component</th>
                                <th>Weightage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Entrance Exam Score</td>
                                <td>40%</td>
                            </tr>

                            <tr>
                                <td>Personal Interview</td>
                                <td>20%</td>
                            </tr>

                            <tr>
                                <td>Academic Performance</td>
                                <td>20%</td>
                            </tr>

                            <tr>
                                <td>Group Discussion</td>
                                <td>15%</td>
                            </tr>

                            <tr>
                                <td>Work Experience / Extra Achievements</td>
                                <td>5%</td>
                            </tr>

                        </tbody>
                    </table>

                </div>

                <div class="content">
                    <h4>Essential Information</h4>
                    <ul>
                        <li><strong>Reservation Policy:</strong> We follow Government of India, State Government for seat reservations (SC/ST/OBC/EWS/PwD).</li>
                        <li><strong>Fee Structure:</strong> Fees cover tuition, academic resources, library/IT services, and placement support. Annual notifications are provided by the institute.</li>
                        {{-- <li><strong>Refund Policy:</strong> Fee refunds are governed by AICTE norms.</li> --}}
                        <li><strong>Campus Safety:</strong> {{env('COLLEGE_NAME')}} maintains a zero-tolerance policy towards ragging, in compliance with UGC.</li>
                    </ul>
                    <p><strong>Note:</strong> The Director and Admission Committee reserve the right to amend rules or modify eligibility requirements as necessary.</p>
                </div>
                
            </div>            
        </div>
    </section>
</div>
@endsection

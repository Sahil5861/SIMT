@extends('frontend.layout')
@section('title', 'Admission Eligibility for')
@section('css')
<link rel="stylesheet" href="{{ asset('css/tabs_container.css') }}">
<link rel="stylesheet" href="{{ asset('css/test-form.css') }}">
@endsection

@section('main_content')
    <div data-elementor-type="wp-post" data-elementor-id="436" class="elementor elementor-436 elementor-304">
        {{-- here it is --}}
        <section class="banner" style="background: url('../images/eligibility_banner.jpg') no-repeat center center / cover;">
            <div class="banner-content" style="max-width: 1000px;">
                <h2 class="text-light" style="">Eligibility Criteria for PGDM</h2>
                <p>Experience a rigorous, two-year PGDM programme that blends foundational management principles with the
                    flexibility to tailor your education toward your specific career aspirations. </p>
            </div>
        </section>      
        <section class="container-lg p-4">
            {{-- <p style="font-family: Arial, Helvetica, sans-serif; margin: 30px 0 50px 0;">HOME > <span class="text-primary">ADMISSIONS</span></p> --}}
            <div class="row d-flex flex-column-reverse flex-lg-row">
                <div class="col-lg-12 main" style="font-family:Arial, Helvetica, sans-serif;">

                    <div class="content">
                        <h1>PGDM Eligibility Criteria</h1>
                        <strong>Merit-Based Admission Process at {{ env('COLLEGE_NAME') }}</strong>
                        <p>Admission to the Two-Year Full-Time PGDM Programme at SITASRM Institute of Management &
                            Technology is conducted through a rigorous, merit-based selection process designed to identify
                            academically strong and career-driven candidates.</p>
                    </div>

                    <hr>

                    <div class="content">
                        <h4>Academic Qualification</h4>
                        <strong>Candidates must fulfil the following criteria:</strong>
                        <ul style="list-style: disc;">
                            <li>Bachelor’s Degree in any discipline from a recognised university</li>
                            <li>Minimum 50% aggregate marks (45% for reserved categories as per government norms)</li>
                            <li>Final-year graduation students may also apply (admission subject to submission of final mark
                                sheet within the stipulated timeline)</li>
                        </ul>

                        <p>Admissions are granted strictly on merit and subject to verification of credentials.</p>
                    </div>

                    <hr>


                    <div class="content">
                        <h4>Selection Process</h4>
                        <p>The PGDM programme follows a competitive and holistic selection process, which may include:</p>
                        <ul>
                            <li>Evaluation of academic performance</li>
                            <li>Assessment of aptitude and analytical ability</li>
                            <li>Personal interaction/interview</li>
                            <li>Overall profile assessment</li>
                        </ul>
                    </div>

                    <hr>

                    <div class="content">
                        <h4>Important Note</h4>
                        <p>The programme maintains a rigorous academic structure, ensuring that only deserving candidates
                            demonstrating managerial potential and commitment to excellence are admitted.</p>
                    </div>

                </div>
            </div>
        </section>
    </div>
@endsection

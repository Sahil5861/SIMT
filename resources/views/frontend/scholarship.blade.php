@extends('frontend.layout')
@section('title', 'Scholarships ')


@section('css')
<link rel="stylesheet" href="{{ asset('css/tabs_container.css') }}">
<link rel="stylesheet" href="{{ asset('css/test-form.css') }}">
<link rel="stylesheet" href="{{ asset('css/accordion.css') }}">
@endsection

@section('main_content')
    <div data-elementor-type="wp-post" data-elementor-id="436" class="elementor elementor-436 elementor-304"
        style="background-color: #fff;">
        {{-- here it is --}}
        <section class="banner" style="background: url('../images/scholar2.png') no-repeat center center / cover;">
            <div class="banner-content">
                <h1 style="">{{isset($page->title) ? $page->title : 'PDGM SCHOLARSHIPS 2026'}}</h1>                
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

        @if (isset($page->content))
            {!! $page->content !!}
        @else 
        <section class="container-lg p-4">            
            <div class="row d-flex flex-column-reverse flex-lg-row">
                <div class="col-lg-12 main" style="font-family:Arial, Helvetica, sans-serif;">
                    <div class="content">
                        <h2>Scholarship Policy for PGDM Programme</h2>
                        <p>for Academic Session 2026 onwards</p>
                    </div>
                </div>
            </div>


            <div class="content">
                <h4>1. Objective of the Scholarship Policy</h4>
                <ul>
                    <li>Encourage meritorious students to pursue management education. </li>
                    <li>Provide financial support to deserving students. </li>
                    <li>Promote academic excellence, diversity and leadership potential.</li>
                    <li>Attract high quality candidates to the PGDM programme.</li>
                </ul>
            </div>

            <div class="content">
                <h4>2. Scope of the Scholarship </h4>
                <p>The scholarship is applicable to students admitted to the PGDM (Post Graduate Diploma in Management)
                    programme at {{ env('COLLEGE_NAME') }}</p>
            </div>

            <div class="container">
                <div class="accordion-item my-2 active">
                    <div class="accordion-header btn-primary_2 text-light">
                        Sholarship Categories
                        <i class="bi bi-chevron-double-right"></i>
                    </div>
                    <div class="accordion-content">
                        <div class="table-responsive">
                            <table class="table custom-table table-bordered align-middle">

                                <thead>
                                    <tr>
                                        <th>S.no</th>
                                        <th style="width: 35%">Scholarship Category</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <th>A</th>
                                        <td>Graduation Based Scholarship </td>
                                        <td>Based on Graduation Marks* </td>
                                    </tr>

                                    <tr>
                                        <th>B</th>
                                        <td>Entrance Exam Score Scholarship</td>
                                        <td>Based on CAT / MAT / XAT / CMAT / ATMA / GMAT scores</td>
                                    </tr>
                                    <tr>
                                        <th>C</th>
                                        <td>Academic Background Scholarship</td>
                                        <td>Based on consistent performance in 10th, 12th and Graduation</td>
                                    </tr>
                                    <tr>
                                        <th>D</th>
                                        <td>Special Category Scholarship</td>
                                        <td>For specific categories such as female candidates, ward of defense Personnel,
                                            EWS </td>
                                    </tr>
                                    <tr>
                                        <th>E</th>
                                        <td>Early Admission Scholarship</td>
                                        <td>For candidates confirming admission early</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="accordion-item my-2 active">
                    <div class="accordion-header btn-primary_2 text-light">
                        A. Graduation Based Scholarship
                        <i class="bi bi-chevron-double-right"></i>
                    </div>

                    <div class="accordion-content">
                        <div class="table-responsive">
                            <table class="table custom-table table-bordered align-middle">

                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Graduation Percentage</th>
                                        <th>Scholarship Amount</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td>A1</td>
                                        <td>80% and above</td>
                                        <td>₹ 1,00,000</td>
                                    </tr>
                                    <tr>
                                        <td>A2</td>
                                        <td>70% – 79.99%</td>
                                        <td>₹ 60,000</td>
                                    </tr>
                                    <tr>
                                        <td>A3</td>
                                        <td>0% – 69.99%</td>
                                        <td>₹ 25,000</td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>

                        <p class="mt-2">
                            *Applicable only for degrees from recognized universities.
                        </p>
                    </div>
                </div>

                <div class="accordion-item my-2 active">
                    <div class="accordion-header btn-primary_2 text-light">
                        B. Entrance Exam Based Scholarship
                        <i class="bi bi-chevron-double-right"></i>
                    </div>

                    <div class="accordion-content">
                        <div class="table-responsive">
                            <table class="table custom-table table-bordered align-middle">

                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Exam Score</th>
                                        <th>Scholarship Amount</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td>B1</td>
                                        <td>CAT/XAT 80 percentile & above</td>
                                        <td>₹ 1,50,000</td>
                                    </tr>
                                    <tr>
                                        <td>B2</td>
                                        <td>CAT/XAT 70–79 percentile</td>
                                        <td>₹ 1,00,000</td>
                                    </tr>
                                    <tr>
                                        <td>B3</td>
                                        <td>MAT/CMAT 90 percentile & above</td>
                                        <td>₹ 1,00,000</td>
                                    </tr>
                                    <tr>
                                        <td>B4</td>
                                        <td>MAT/CMAT 80–89 percentile</td>
                                        <td>₹ 75,000</td>
                                    </tr>
                                    <tr>
                                        <td>B5</td>
                                        <td>MAT/CMAT 70–79 percentile</td>
                                        <td>₹ 50,000</td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>

                <div class="accordion-item my-2 active">
                    <div class="accordion-header btn-primary_2 text-light">
                        C. Academic Excellence Scholarship (10th + 12th + Graduation)
                        <i class="bi bi-chevron-double-right"></i>
                    </div>

                    <div class="accordion-content">
                        <div class="table-responsive">
                            <table class="table custom-table table-bordered align-middle">

                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Academic Performance </th>
                                        <th>Scholarship Amount</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td>C1</td>
                                        <td>70% or above in 10th, 12th and Graduation</td>
                                        <td>₹ 75,000</td>
                                    </tr>
                                    <tr>
                                        <td>C2</td>
                                        <td>60% or above in 10th, 12th and Graduation</td>
                                        <td>₹ 50,000</td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>

                <div class="accordion-item my-2 active">
                    <div class="accordion-header btn-primary_2 text-light">
                        D. Special Category Scholarship
                        <i class="bi bi-chevron-double-right"></i>
                    </div>

                    <div class="accordion-content">

                        <p>
                            We encourages inclusive education and supports students from diverse backgrounds.
                        </p>

                        <div class="table-responsive">
                            <table class="table custom-table table-bordered align-middle">

                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Category</th>
                                        <th>Scholarship Amount</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td>D1</td>
                                        <td>Girl Students</td>
                                        <td>₹ 25,000</td>
                                    </tr>
                                    <tr>
                                        <td>D2</td>
                                        <td>Wards of Defense Personnel</td>
                                        <td>₹ 25,000</td>
                                    </tr>
                                    <tr>
                                        <td>D3</td>
                                        <td>Economically Weaker Section (EWS)</td>
                                        <td>₹ 25,000</td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>

                    </div>
                </div>

                <div class="accordion-item my-2 active">
                    <div class="accordion-header btn-primary_2 text-light">
                        E. Early Admission Scholarship
                        <i class="bi bi-chevron-double-right"></i>
                    </div>

                    <div class="accordion-content">
                        <div class="table-responsive">
                            <table class="table custom-table table-bordered align-middle">

                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Admission Confirmation Date</th>
                                        <th>Scholarship Amount</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td>E1</td>
                                        <td>Before 30 April</td>
                                        <td>₹ 50,000</td>
                                    </tr>
                                    <tr>
                                        <td>E2</td>
                                        <td>Before 31 May</td>
                                        <td>₹ 30,000</td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>

                <div class="accordion-item my-2 active">
                    <div class="accordion-header btn-primary_2 text-light">
                        Scholarship Policy Rules
                        <i class="bi bi-chevron-double-right"></i>
                    </div>

                    <div class="accordion-content">
                        <div class="table-responsive">
                            <table class="table custom-table table-bordered align-middle">

                                <thead>
                                    <tr>
                                        <th>Policy Rule</th>
                                        <th>Details</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td>Major Scholarship</td>
                                        <td>A student can avail scholarship in scholarship category (A-E).</td>
                                    </tr>
                                    <tr>
                                        <td>Maximum Scholarship</td>
                                        <td>Up to ₹ 1,50,000 per student.</td>
                                    </tr>
                                    <tr>
                                        <td>Special Approval</td>
                                        <td>Scholarship Committee may consider higher Scholarship.</td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>

                <div class="accordion-item my-2 active">
                    <div class="accordion-header btn-primary_2 text-light">
                        Committee Members
                        <i class="bi bi-chevron-double-right"></i>
                    </div>

                    <div class="accordion-content">
                        <div class="table-responsive">
                            <table class="table custom-table table-bordered align-middle">

                                <tbody>
                                    <tr>
                                        <th>A</th>
                                        <td>Girl Students </td>
                                    </tr>
                                    <tr>
                                        <th>B</th>
                                        <td>Chairperson of Committee </td>
                                    </tr>
                                    <tr>
                                        <th>C</th>
                                        <td>Director Admissions</td>
                                    </tr>
                                    <tr>
                                        <th>D</th>
                                        <td>Academic Dean </td>
                                    </tr>
                                    <tr>
                                        <th>E</th>
                                        <td>Registrar</td>
                                    </tr>
                                    <tr>
                                        <th>F</th>
                                        <td>Co – opted members</td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>

            </div>

            <div class="content">
                <h4>Note:</h4>
                <ul>
                    <li style="list-style:decimal"> A student can avail scholarship only in one scholarship category (A – E)</li>
                    <li style="list-style:decimal">Maximum scholarship per students: ₹ 1,50,000/-</li>
                    <li style="list-style:decimal">Maximum scholarship per students: ₹ 1,50,000/-</li>
                    <li style="list-style:decimal">The committee reserves the right to modify, approve, or withdraw scholarships based on institutional policies</li>
                </ul>
            </div>
        </section>            
        @endif

        <script>            
            document.querySelectorAll('.accordion-header').forEach(header => {
                header.addEventListener('click', function() {
                    const item = this.parentElement;
                    const isActive = item.classList.toggle('active');

                    // document.querySelectorAll('.accordion-item').forEach(el => el.classList.remove('active'));

                    // if (!isActive) {
                    //     item.classList.add('active');
                    // }
                });
            });
        </script>
    </div>
@endsection
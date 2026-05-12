@extends('frontend.layout')
@section('title', 'Fee structure ')

@section('css')    
<link rel="stylesheet" href="{{ asset('css/tabs_container.css') }}">
<link rel="stylesheet" href="{{ asset('css/test-form.css') }}">
<link rel="stylesheet" href="{{ asset('css/accordion.css') }}">
@endsection


@section('main_content')
    <div data-elementor-type="wp-post" data-elementor-id="436" class="elementor elementor-436 elementor-304"
        style="background-color: #fff;">
        {{-- here it is --}}
        <section class="banner" style="background: url('../images/fee.avif') no-repeat center center / cover;">
            <div class="banner-content">
                <h2 class="text-light" style="">PGDM Fee Structure</h2>
                <p style="color:#fff;">Empowering Your Education: Financial Clarity.</p>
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
                        {{-- <h2>PGDM Fee Structure 2026-28</h2> --}}
                        <h1>{{isset($page->title) ? $page->title :  'PGDM Fee Structure 2026-28'}}</h1>
                        <h4>{{isset($page->tag) ? $page->tag : 'Fee Structure for Academic Programs'}}</h4>
                        <p>The annual fee structure for various programs offered at {{env('COLLEGE_NAME')}}  as follows:</p>
                    </div>
                </div>
            </div>

            

            @if (isset($page->content))                
            {!! $page->content !!}

            @else 
            <div class="container">
                <div class="accordion-item my-2 active">
                    <div class="accordion-header btn-primary_2 text-light">
                        PGDM Fee structure
                        <i class="bi bi-chevron-double-right"></i>
                    </div>
                    <div class="accordion-content">                        
                        <div class="table-responsive">
                            <table class="table custom-table table-bordered align-middle">

                                <thead>
                                    <tr>
                                        <th>S.no</th>
                                        <th style="width: 35%">Head</th>
                                        <th>I-Year Fee</th>
                                        <th>II-Year Fee</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td rowspan="2">1</td>
                                        <td rowspan="2">Tution Fee</td>
                                        <td>2026-27</td>
                                        <td>2027-28</td>
                                    </tr>
                                    <tr>
                                        <td>₹ 2,97,000</td>
                                        <td>₹ 2,97,000</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Other Charges Including examination fee,
                                            Study Resources, Library Charges
                                            Student Welfare Activities
                                            IT & Internet Charges,
                                            Infrastructure Development Charges,
                                            Research & Training Module,
                                            Industry Interface/Corporate Activities
                                            Sports and Student Activities Charges</td>
                                        <td>₹ 1,98,000</td>
                                        <td>₹ 1,98,000</td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td>Total</td>
                                        <td>₹ 4,95,000</td>
                                        <td>₹ 4,95,000</td>
                                    </tr>
                                </tbody>


                            </table>
                        </div>
                    </div>
                </div>

                <div class="accordion-item my-2 active">
                    <div class="accordion-header btn-primary_2 text-light">
                        Fees Instalment for First Year
                        <i class="bi bi-chevron-double-right"></i>
                    </div>
                    <div class="accordion-content">                        
                        <div class="table-responsive">
                            <table class="table custom-table table-bordered align-middle">

                                <thead>
                                    <tr>
                                        <th class="text-center" colspan="2">Schedule Date</th>
                                        <th>PGDM</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td>FIRST INSTALLMENT</td>
                                        <td>As Mentioned in Offer Letter</td>
                                        <td>₹ 75,000</td>
                                    </tr>
                                    <tr>
                                        <td>SECOND INSTALLMENT</td>
                                        <td>September 15,2026</td>
                                        <td>₹ 2,10,000</td>
                                    </tr>
                                    <tr>
                                        <td>THIRD INSTALLMENT</td>
                                        <td>December 15,2026</td>
                                        <td>₹ 2,10,000</td>
                                    </tr>
                                </tbody>


                            </table>
                        </div>
                    </div>
                </div>

                <div class="accordion-item my-2 active">
                    <div class="accordion-header btn-primary_2 text-light">
                        Fees Instalment for Second Year
                        <i class="bi bi-chevron-double-right"></i>
                    </div>
                    <div class="accordion-content">                        
                        <div class="table-responsive">
                            <table class="table custom-table table-bordered align-middle">

                                <thead>
                                    <tr>
                                        <th class="text-center" colspan="2">Schedule Date</th>
                                        <th>PGDM</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td>FIRST INSTALLMENT</td>
                                        <td>March 15 2027</td>
                                        <td>₹ 1,65,000 </td>
                                    </tr>
                                    <tr>
                                        <td>SECOND INSTALLMENT</td>
                                        <td>September 15,2027</td>
                                        <td>₹ 1,65,000</td>
                                    </tr>
                                    <tr>
                                        <td>THIRD INSTALLMENT</td>
                                        <td>December 15,2027</td>
                                        <td>₹ 1,65,000</td>
                                    </tr>
                                </tbody>


                            </table>
                        </div>
                    </div>
                </div>

                <div class="accordion-item my-2 active">
                    <div class="accordion-header btn-primary_2 text-light">
                        Hostel Fee I Year
                        <i class="bi bi-chevron-double-right"></i>
                    </div>
                    <div class="accordion-content">                        
                        <div class="table-responsive">
                            <table class="table custom-table table-bordered align-middle">

                                <thead>
                                    <tr>
                                        <th class="text-center" colspan="3">₹ 2,00,000 </th>
                                    </tr>
                                    <tr>
                                        <th class="text-center" colspan="2">Schedule Date</th>
                                        <th>Hostel</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td>FIRST INSTALLMENT</td>
                                        <td>At the time of admission </td>
                                        <td>₹ 1,00,000</td>
                                    </tr>                                    
                                    <tr>
                                        <td>SECOND INSTALLMENT</td>
                                        <td>September 15, 2026</td>
                                        <td>₹ 1,00,000</td>
                                    </tr>
                                </tbody>


                            </table>
                        </div>
                    </div>
                </div>

                <div class="accordion-item my-2 active">
                    <div class="accordion-header btn-primary_2 text-light">
                        Hostel Fee II Year
                        <i class="bi bi-chevron-double-right"></i>
                    </div>
                    <div class="accordion-content">                        
                        <div class="table-responsive">
                            <table class="table custom-table table-bordered align-middle">

                                <thead>
                                    <tr>
                                        <th class="text-center" colspan="3">₹ 2,00,000 </th>
                                    </tr>
                                    <tr>
                                        <th class="text-center" colspan="2">Schedule Date</th>
                                        <th>Hostel</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td>FIRST INSTALLMENT</td>
                                        <td>March 15, 2027 </td>
                                        <td>₹ 1,00,000</td>
                                    </tr>                                    
                                    <tr>
                                        <td>SECOND INSTALLMENT</td>
                                        <td>September 15, 2027</td>
                                        <td>₹ 1,00,000</td>
                                    </tr>
                                </tbody>


                            </table>
                        </div>
                    </div>
                </div>

            </div>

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
        </section>
    </div>
@endsection

@extends('frontend.layout')
@section('title', 'PGDM Admission in')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!-- <link rel="stylesheet" href="{{ asset('css/test-form.css') }}" /> -->
<link rel="stylesheet" href="{{asset('css/apply_page.css')}}">

@section('main_content')
    <div data-elementor-type="wp-post" data-elementor-id="436" class="elementor elementor-436 elementor-304">
        <section class="container-lg" style="padding: 40px">
            <div class="row admission-wrapper">
                <div class="col-lg-12 steps-panel">
                    <ul class="steps">
                        <li class="step">
                            <div class="step-circle">1</div>
                            <span>Register</span>
                        </li>

                        <li class="step">
                            <div class="step-circle">2</div>
                            <span>Verify OTP</span>
                        </li>

                        <li class="step">
                            <div class="step-circle">3</div>
                            <span>Application</span>
                        </li>

                        <li class="step">
                            <div class="step-circle">4</div>
                            <span>Documents</span>
                        </li>
                        <li class="step">
                            <div class="step-circle">5</div>
                            <span>Review</span>
                        </li>

                        <li class="step">
                            <div class="step-circle">6</div>
                            <span>Payment</span>
                        </li>

                        <li class="step active">
                            <div class="step-circle">7</div>
                            <span>Success</span>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-12">
                    <div class="form-step active">
                        <!-- Success Card -->
                        <div id="successCard">

                            <div class="success-card">

                                {{-- SUCCESS --}}
                                @if ($status === 'COMPLETED')
                                    <div class="success-icon" style="color:#28a745;">
                                        <i class="fa-solid fa-circle-check"></i>
                                    </div>

                                    <h3>Payment Successful 🎉</h3>

                                    <p>
                                        Your application has been submitted successfully.<br>
                                        Transaction ID: <strong>{{ $merchantOrderId }}</strong><br>
                                        Our team will contact you soon.
                                    </p>

                                    {{-- FAILED --}}
                                @elseif($status === 'FAILED')
                                    <div class="success-icon" style="color:crimson;">
                                        <i class="fa-solid fa-circle-xmark"></i>
                                    </div>

                                    <h3>Payment Failed ❌</h3>

                                    <p>
                                        Your payment was not successful.<br>
                                        Please try again.<br>
                                        Transaction ID: <strong>{{ $merchantOrderId }}</strong>
                                    </p>

                                    {{-- PENDING --}}
                                @elseif($status === 'PENDING')
                                    <div class="success-icon" style="color:orange;">
                                        <i class="fa-solid fa-hourglass-half"></i>
                                    </div>

                                    <h3>Payment Processing ⏳</h3>

                                    <p>
                                        Your payment is still being processed.<br>
                                        Please wait or refresh after some time.<br>
                                        Transaction ID: <strong>{{ $merchantOrderId }}</strong>
                                    </p>

                                    {{-- ERROR --}}
                                @else
                                    <div class="success-icon" style="color:gray;">
                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                    </div>

                                    <h3>Something went wrong ⚠️</h3>

                                    <p>
                                        We could not verify your payment status.<br>
                                        Please contact support or try again.
                                    </p>
                                @endif

                            </div>

                            {{-- BUTTONS --}}
                            <div class="text-center mt-3">

                                @if ($status === 'COMPLETED')
                                    <button type="button" class="btn btn-success-custom ok-btn"
                                        onclick="reload()">Done</button>
                                @elseif($status === 'FAILED')
                                    <button type="button" class="btn btn-primary-custom ok-btn"
                                        onclick="retryPayment()">Retry Payment</button>
                                @elseif($status === 'PENDING')
                                    <button type="button" class="btn btn-secondary-custom ok-btn"
                                        onclick="location.reload()">Refresh</button>
                                @else
                                    <button type="button" class="btn btn-primary-custom ok-btn" onclick="reload()">Go
                                        Back</button>
                                @endif

                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </section>
    </div>


    @if($status === 'PENDING')
    <script>
        setTimeout(() => {
            location.reload();
        }, 5000);
    </script>
    @endif

    <script>
        function reload() {
            window.location.href = "{{ route('apply_now') }}";
        }

        function retryPayment() {
            window.location.href = "{{ route('apply_now') }}?retry=1&email={{ urlencode($applicationEmail ?? '') }}&order={{ $merchantOrderId }}";
        }
    </script>

@endsection

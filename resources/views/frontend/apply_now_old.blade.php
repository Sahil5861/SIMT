@extends('frontend.layout')
@section('title', 'PGDM Admission in')
<!-- <link rel="stylesheet" href="{{ asset('css/test-form.css') }}" /> -->

<link rel="stylesheet" href="{{ asset('css/apply_page.css') }}">

<style>
    .login-tag{
        color:#777; font-size:14px; margin-bottom:20px;
    }

    @media screen and (max-width:476px){
        .header-text{
            font-size:20px !important;
        }
        .login-tag{
            font-size: 10px
        }

        .phone-input-group{
            height: 36px;
        }
        .login-card{
            padding: 15px;
        }
    }

    .send-otp.disabled {
        color: #a51c30 !important;;
        background-color: #fff !important;
        border: 1px solid #a51c30 !important;
        cursor: not-allowed !important;
    }
</style>

@section('main_content')
    <div data-elementor-type="wp-post" data-elementor-id="436" class="elementor elementor-436 elementor-304">
        <section class="container-lg" style="padding: 40px">
            <div class="d-flex justify-content-start gap-3 flex-wrap">

                <h3 class="text-left header-text">ADMISSIONS OPEN {{ date('Y') }}</h3>

                <!-- TAB TOGGLE — session hai toh LOGIN tab active -->
                <div class="tab-toggle-wrapper">
                    <button class="tab-toggle-btn {{ session('applicant_logged_in') ? '' : 'active' }}" id="tabRegister"
                        onclick="switchTab('register')">REGISTER</button>
                    <button class="tab-toggle-btn {{ session('applicant_logged_in') ? 'active' : '' }}" id="tabLogin"
                        onclick="switchTab('login')">{{ session('applicant_logged_in') ? 'View Details' : 'LOGIN' }}
                    </button>
                </div>
            </div>

            <!-- ===== LOGIN SECTION ===== -->
            {{-- Session active hai toh loginSection visible, warna hidden --}}
            <div id="loginSection" style="{{ session('applicant_logged_in') ? 'display:block' : 'display:none' }}">

                {{-- ===== LOGGED-IN DASHBOARD ===== --}}
                {{-- Session hai toh seedha dashboard dikhao --}}
                <div id="loginWelcome" style="{{ session('applicant_logged_in') ? 'display:block' : 'display:none' }}">

                    {{-- Header bar --}}
                    <div class="logged-in-header">
                        <div class="user-info">
                            <div class="avatar"><i class="bi bi-person"></i></div>
                            <div>
                                <h5 class="text-white">Welcome back, <span
                                        id="loginUserName">{{ session('applicant_name', '') }}</span>!</h5>
                                <p id="loginUserEmail">{{ session('applicant_email', '') }}</p>
                            </div>
                        </div>
                        <a href="{{ route('applicant.logout') }}" class="logout-btn text-white">
                            <i class="fa-solid fa-right-from-bracket"></i> Logout
                        </a>
                    </div>

                    {{-- Application status banner --}}
                    <div id="appStatusBanner" class="app-status-banner submitted">
                        <i class="fa-solid fa-circle-check"></i>
                        <div>
                            <strong id="appStatusTitle">Application Submitted</strong>
                            <div id="appStatusSub" style="font-size:13px; margin-top:2px;">Your application has been
                                received and is under review.</div>
                        </div>
                    </div>

                    {{-- Info cards grid --}}
                    <div class="dashboard-grid">

                        {{-- Personal Details --}}
                        <div class="info-card">
                            <div class="card-heading">
                                <i class="bi bi-person-circle"></i> Personal Details
                            </div>
                            <div class="info-row">
                                <span class="label">Full Name</span>
                                <span class="value" id="d_name">—</span>
                            </div>
                            <div class="info-row">
                                <span class="label">Email</span>
                                <span class="value" id="d_email">—</span>
                            </div>
                            <div class="info-row">
                                <span class="label">Mobile</span>
                                <span class="value" id="d_mobile">—</span>
                            </div>
                            <div class="info-row">
                                <span class="label">State</span>
                                <span class="value" id="d_state">—</span>
                            </div>
                            <div class="info-row">
                                <span class="label">City</span>
                                <span class="value" id="d_city">—</span>
                            </div>
                        </div>

                        {{-- Course & Application Details --}}
                        <div class="info-card">
                            <div class="card-heading">
                                <i class="fa-solid fa-graduation-cap"></i> Application Details
                            </div>
                            <div class="info-row">
                                <span class="label">Course</span>
                                <span class="value" id="d_discipline">—</span>
                            </div>
                            {{-- <div class="info-row">
                                <span class="label">Specialization</span>
                                <span class="value" id="d_specialization">—</span>
                            </div> --}}
                            <div class="info-row">
                                <span class="label">App. Status</span>
                                <span class="value" id="d_status">—</span>
                            </div>
                            <div class="info-row">
                                <span class="label">Applied On</span>
                                <span class="value" id="d_created_at">—</span>
                            </div>
                            {{-- <div class="info-row">
                                <span class="label">Schedule Call</span>
                                <span class="value" id="d_schedule_call">—</span>
                            </div> --}}
                        </div>

                        {{-- Uploaded Documents --}}
                        <div class="info-card">
                            <div class="card-heading">
                                <i class="fa-solid fa-file-lines"></i> Uploaded Documents
                            </div>
                            <div class="docs-list" id="d_docs_list">
                                {{-- filled by JS --}}
                            </div>
                        </div>

                        {{-- Payment Details --}}
                        <div class="info-card">
                            <div class="card-heading">
                                <i class="fa-solid fa-credit-card"></i> Payment Details
                            </div>
                            <div class="info-row">
                                <span class="label">Payment Status</span>
                                <span class="value" id="d_payment_status">—</span>
                            </div>
                            <div class="info-row">
                                <span class="label">Amount</span>
                                <span class="value" id="d_fees_amount">—</span>
                            </div>
                            <div class="info-row">
                                <span class="label">Transaction ID</span>
                                <span class="value" id="d_transaction_id">—</span>
                            </div>
                        </div>

                    </div>{{-- end dashboard-grid --}}
                </div>{{-- end loginWelcome --}}

                {{-- ===== LOGIN FORM ===== --}}
                {{-- Session hai toh form chhupao --}}
                <div class="login-card" id="loginFormWrapper"
                    style="{{ session('applicant_logged_in') ? 'display:none' : '' }}">
                    <h4 class="step-title">Login to Your Account</h4>
                    <p class="login-tag">Enter your registered mobile number to receive an OTP.</p>

                    <div id="loginEmailStep">
                        <div class="input-field">
                            <div class="phone-input-group">
                                <input 
                                    type="tel" 
                                    id="loginEmail"
                                    inputmode="numeric" 
                                    maxlength="10"
                                    pattern="[0-9]{10}"
                                    placeholder="Enter Mobile Number"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);"
                                    />
                            </div>

                            <span class="phone-error-text text-danger"></span>
                        </div>

                        <div id="loginMessage"></div>

                        <button type="button" class="btn-primary-custom" id="loginSendOtpBtn" onclick="loginSendOtp()"
                            style="margin-top:8px;">
                            <span class="btn-text">Send OTP</span>
                            <span class="btn-loader" style="display:none;"><i class="fa fa-spinner fa-spin"></i>
                                Sending...</span>
                        </button>
                    </div>

                    <div id="loginOtpStep">
                        <p style="font-size:14px; color:#555; margin-bottom:12px;">OTP sent to <strong><span
                                    id="loginEmailDisplay"></span></strong></p>

                        <div class="input-field">
                            <div class="input-icon-group">
                                <div class="icon"><i class="fa-solid fa-key"></i></div>
                                <input type="text" maxlength="6" id="loginOtp" inputmode="numeric"
                                    oninput="this.value=this.value.replace(/[^0-9]/g,'')" placeholder="Enter OTP">
                            </div>
                        </div>

                        <div class="counter mb-2" id="loginOtpTimer">Resend OTP in 15s</div>
                        <button type="button" id="loginResendBtn"
                            class="btn btn-primary-custom resend-btn disabled mb-2" disabled
                            onclick="loginResendOtp()">Resend OTP</button>

                        <div id="loginMessage2"></div>

                        <div class="form-buttons" style="margin-top:12px;">
                            <button type="button" class="btn btn-secondary-custom" onclick="loginGoBack()">Back</button>
                            <button type="button" class="btn-primary-custom" id="loginVerifyBtn"
                                onclick="loginVerifyOtp()">
                                <span class="btn-text">Verify & Login</span>
                                <span class="btn-loader" style="display:none;"><i class="fa fa-spinner fa-spin"></i>
                                    Verifying...</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ===== REGISTER SECTION ===== -->
            {{-- Session active hai toh register section hide karo --}}
            <div id="registerSection" style="{{ session('applicant_logged_in') ? 'display:none' : '' }}">
                <div class="row admission-wrapper">
                    <!-- LEFT SIDE STEPS -->

                    <div class="col-lg-12 steps-panel">
                        <ul class="steps">
                            <li class="step active">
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

                            {{-- <li class="step">
                                <div class="step-circle">4</div>
                                <span>Documents</span>
                            </li>
                            <li class="step">
                                <div class="step-circle">5</div>
                                <span>Review</span>
                            </li>

                            <li class="step">
                                <div class="step-circle active">6</div>
                                <span>Payment</span>
                            </li> --}}

                            <li class="step">
                                <div class="step-circle">4</div>
                                <span>Success</span>
                            </li>
                        </ul>
                    </div>

                    <!-- RIGHT SIDE FORM -->

                    <div class="col-lg-12">
                        <div id="otpMessage"></div>

                        <form id="admissionForm" class="admission-form" method="POST">
                            <input type="hidden" id="lead_id" />

                            <!-- ================= STEP 1 ================= -->

                            <div class="form-step active">

                                <div class="step-card">
                                    <h4 class="step-title">Register Yourself</h4>

                                    <div class="input-field">

                                        <div class="input-icon-group">
                                            <div class="icon">
                                                <i class="bi bi-person"></i>
                                            </div>

                                            <input type="text" id="name" name="name" required
                                                autocomplete="new-password" placeholder="Enter Your Name" autofocus>
                                        </div>

                                    </div>

                                    <div class="input-field">

                                        <div class="input-icon-group">
                                            <div class="icon">
                                                <i class="fa-solid fa-envelope"></i>
                                            </div>

                                            <input type="email" id="email" name="email" required
                                                autocomplete="new-password" placeholder="Enter Your Email">
                                        </div>

                                    </div>

                                    <div class="input-field">

                                        <div class="input-icon-group">
                                            <div class="icon">
                                                <i class="fa-solid fa-phone"></i>
                                            </div>

                                            <input type="tel" id="phone" name="phone" required
                                                autocomplete="new-password" placeholder="Enter Phone Number">
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-start align-items-center gap-3">
                                        <input 
                                            type="checkbox" 
                                            id="apply_now_checkbox" 
                                            name="checked" 
                                            style="margin: 0; width: 16px; height: 16px;"
                                            onchange="
                                                let btn = document.getElementById('sendOtpBtn');
                                                btn.disabled = !this.checked;
                                                btn.classList.toggle('disabled', !this.checked);
                                            "
                                        >
                                    
                                        <label for="apply_now_checkbox" style="margin-bottom: 0; font-size: 10px; user-select:none; cursor: pointer;">
                                            I hereby authorize SITASRM Institute of Management and Technology to contact me via email/SMS/WhatsApp/Social Media messages and Google Ads. 
                                            <br>
                                            I agree that I have read and understood the Privacy Policy.
                                            <br>
                                            I agree that this consent will override my NDNC Registration.
                                        </label>
                                    </div>

                                    <button type="button" id="sendOtpBtn" class="btn-primary-custom send-otp disabled" disabled onclick="sendOtp()"
                                        id="sendOtpBtn" style="margin-top: 8px;">

                                        <span class="btn-text">Send OTP</span>

                                        <span class="btn-loader" style="display:none;">
                                            <i class="fa fa-spinner fa-spin"></i> Sending...
                                        </span>

                                    </button>
                                </div>

                            </div>

                            <!-- ================= STEP 2 ================= -->

                            <div class="form-step">
                                <div class="step-card">
                                    <h4 class="step-title">Verify OTP</h4>
                                    <p>Please enter the OTP sent to your registered mobile number and email.</p>
                                    <div class="input-field">

                                        <div class="input-icon-group">

                                            <div class="icon">
                                                <i class="fa-solid fa-key"></i>
                                            </div>

                                            <input type="text" maxlength="6" required name="otp" id="otp"
                                                placeholder="Enter OTP" autocomplete="one-time-code" inputmode="numeric"
                                                oninput="this.value = this.value.replace(/[^0-9]/g,'')">
                                        </div>

                                    </div>

                                    <div class="counter mb-2" id="otpTimer">Resend OTP in 59s</div>
                                    <button type="button" id="resendBtn"
                                        class="btn btn-primary-custom resend-btn disabled mb-2" disabled
                                        onclick="resendOTP()">
                                        Resend OTP
                                    </button>

                                    <div class="form-buttons">
                                        <button type="button" class="btn btn-secondary-custom prev" onclick="prev()">
                                            Back
                                        </button>

                                        <button type="button" class="btn-primary-custom verify-otp"
                                            onclick="verifyOTP()" id="verify-otp-btn">
                                            <span class="btn-text">Verify OTP</span>

                                            <span class="btn-loader" style="display:none;">
                                                <i class="fa fa-spinner fa-spin"></i> Verifying...
                                            </span>
                                        </button>


                                    </div>
                                </div>
                            </div>

                            <!-- ================= STEP 3 ================= -->

                            <div class="form-step">
                                <div class="step-card">
                                    <h4 class="step-title">Application Details</h4>
                                    <?php
                                    $states = \App\Models\State::all();
                                    $cities = \App\Models\City::all();
                                    // $courses = \App\Models\Course::all();
                                    ?>

                                    <div class="form-group mb-3">

                                        <label>Select State <span class="red-ast">*</span></label>

                                        <div class="input-icon-group">

                                            <div class="icon">
                                                <i class="fa-solid fa-map"></i>
                                            </div>

                                            <select id="state" name="state" required onchange="getCities(this)">
                                                <option value="">Select State</option>
                                                @foreach ($states as $state)
                                                    <option value="{{ $state->state }}" data-id="{{ $state->id }}">
                                                        {{ $state->state }}
                                                    </option>
                                                @endforeach

                                            </select>

                                        </div>

                                    </div>

                                    <div class="form-group mb-3">

                                        <label>Select City <span class="red-ast">*</span></label>

                                        <div class="input-icon-group">

                                            <div class="icon">
                                                <i class="fa-solid fa-location-dot"></i>
                                            </div>

                                            <select id="city" name="city" class="city" required>
                                                <option value="">Select City</option>
                                            </select>

                                        </div>

                                    </div>
                                    <div class="form-group mb-4">
                                        <label>Program / Course <span class="red-ast">*</span></label>
                                        <div class="custom-select">
                                            @php $courses = \App\Models\Course::all(); @endphp
                                            <select id="course" name="discipline"
                                                onchange="updateFeeAmount(this); updateCourseInfo(this)">
                                                <option value="">--Select Course--</option>
                                                @foreach ($courses as $course)
                                                    <option value="{{ $course->short_name }}"
                                                        data-fullname="{{ $course->name }}"
                                                        data-tagline="with Dual Specializations"
                                                        data-specs="Finance, Marketing, HRM, Business Analytics, Strategy & Consulting Areas">
                                                        {{ $course->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        {{-- Info Card --}}
                                        <div class="course-info-card" id="courseInfoCard">
                                            <div class="card-header-custom">
                                                <h4 class="text-white" id="courseFullName"></h4>
                                                <p id="courseTagline"></p>
                                            </div>
                                            <div class="card-body-specs" id="courseSpecs"></div>
                                        </div>
                                    </div>

                                    <div class="form-buttons">
                                        <button type="button" class="btn btn-secondary-custom prev" onclick="prev()">
                                            Back
                                        </button>

                                        <button id="submit-btn" type="button" class="btn btn-primary-custom saveApplication"
                                            onclick="submitAdmission()">
                                            Submit Application
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- ================= STEP 4 ================= -->

                            {{-- <div class="form-step">
                                <div class="step-card">
                                    <h4 class="step-title">Upload Documents</h4>


                                    <!-- Academic Documents -->

                                    <div class="file-upload-group mb-3">

                                        <span class="file-upload-label">
                                            Academic Documents <span class="red-ast">*</span>
                                        </span>

                                        <p class="file-upload-desc">
                                            Upload Class 10, Class 12 and Graduation marksheets or degree certificate.
                                            PDF or image format accepted.
                                        </p>

                                        <div class="custom-file">

                                            <div class="custom-file-box"
                                                onclick="document.getElementById('academic_docs').click();">
                                                <i class="fa-solid fa-upload"></i>
                                                <span id="academic_docs_text">Click to upload documents</span>
                                            </div>

                                            <input type="file" id="academic_docs" name="academic_docs[]"
                                                accept=".pdf,.jpg,.png" multiple required
                                                onchange="validateFileSize(this,'academic_docs_text')">

                                        </div>

                                    </div>


                                    <!-- Entrance Exam Score -->

                                    <div class="file-upload-group mb-3">

                                        <span class="file-upload-label">
                                            Entrance Exam Scorecard
                                        </span>

                                        <p class="file-upload-desc">
                                            Upload CAT / XAT / CMAT / MAT / GMAT scorecard if available.
                                        </p>

                                        <div class="custom-file">

                                            <div class="custom-file-box"
                                                onclick="document.getElementById('exam_score').click();">
                                                <i class="fa-solid fa-upload"></i>
                                                <span id="exam_score_text">Upload Socrecard</span>
                                            </div>

                                            <input type="file" id="exam_score" name="exam_score"
                                                accept=".pdf,.jpg,.png"
                                                onchange="validateFileSize(this,'exam_score_text')">

                                        </div>

                                    </div>


                                    <!-- ID Proof -->

                                    <div class="file-upload-group mb-3">

                                        <span class="file-upload-label">
                                            Government ID Proof <span class="red-ast">*</span>
                                        </span>

                                        <p class="file-upload-desc">
                                            Upload Aadhaar Card / Passport / Voter ID / Driving License.
                                        </p>

                                        <div class="custom-file">

                                            <div class="custom-file-box"
                                                onclick="document.getElementById('id_proof').click();">
                                                <i class="fa-solid fa-upload"></i>
                                                <span id="id_proof_text">Upload Id Proof</span>
                                            </div>

                                            <input type="file" id="id_proof" name="id_proof" accept=".pdf,.jpg,.png"
                                                required onchange="validateFileSize(this,'id_proof_text')">

                                        </div>

                                    </div>


                                    <!-- Photo -->

                                    <div class="file-upload-group mb-3">

                                        <span class="file-upload-label">
                                            Passport Size Photo <span class="red-ast">*</span>
                                        </span>

                                        <p class="file-upload-desc">
                                            Upload a recent passport size photograph in JPG or PNG format.
                                        </p>

                                        <div class="custom-file">

                                            <div class="custom-file-box"
                                                onclick="document.getElementById('photo').click();">
                                                <i class="fa-solid fa-upload"></i>
                                                <span id="photo_text">Upload Photo</span>
                                            </div>

                                            <input type="file" id="photo" name="photo" accept=".jpg,.png"
                                                required onchange="validateFileSize(this,'photo_text')">

                                        </div>

                                    </div>


                                    <!-- Signature -->

                                    <div class="file-upload-group mb-4">

                                        <span class="file-upload-label">
                                            Scanned Signature
                                        </span>

                                        <p class="file-upload-desc">
                                            Upload your signature on white paper (JPG or PNG).
                                        </p>

                                        <div class="custom-file">

                                            <div class="custom-file-box"
                                                onclick="document.getElementById('signature').click();">
                                                <i class="fa-solid fa-upload"></i>
                                                <span id="signature_text">Upload Signature</span>
                                            </div>

                                            <input type="file" id="signature" name="signature" accept=".jpg,.png"
                                                onchange="validateFileSize(this,'signature_text')">

                                        </div>

                                    </div>


                                    <div class="form-buttons">

                                        <button type="button" class="btn btn-secondary-custom prev" onclick="prev()">
                                            Back
                                        </button>

                                        <button type="button" class="btn btn-primary-custom saveApplication"
                                            onclick="next()">
                                            Continue
                                        </button>
                                    </div>
                                </div>

                            </div> --}}

                            <!-- ================= STEP 5 ================= -->
                            {{-- <div class="form-step">
                                <div class="step-card">
                                    <h4 class="step-title">Review Your Application</h4>

                                    <div id="previewContainer">

                                        <h5>Basic Details</h5>
                                        <div class="row mb-3">
                                            <div class="col-lg-4">
                                                <div class="preview-item">
                                                    <label>Name</label>
                                                    <input type="text" id="preview_name" class="form-control"
                                                        readonly>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="preview-item">
                                                    <label>Email</label>
                                                    <input type="text" id="preview_email" class="form-control"
                                                        readonly>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="preview-item">
                                                    <label>Phone</label>
                                                    <input type="text" id="preview_phone" class="form-control"
                                                        readonly>
                                                </div>
                                            </div>

                                            <div class="col-lg-4">
                                                <div class="preview-item">
                                                    <label>State</label>
                                                    <input type="text" id="preview_state" class="form-control"
                                                        readonly>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="preview-item">
                                                    <label>City</label>
                                                    <input type="text" id="preview_city" class="form-control"
                                                        readonly>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row mb-3">
                                            <h5>Course Details</h5>
                                            <div class="col-lg-4">
                                                <div class="preview-item">
                                                    <label>Course</label>
                                                    <input type="text" id="preview_course" class="form-control"
                                                        readonly>
                                                </div>
                                            </div>
                                        </div>


                                        <h5>Uploaded Documents</h5>

                                        <div class="doc-section">
                                            <h6>Academic Documents</h6>
                                            <div id="preview_academic_docs"></div>
                                        </div>

                                        <div class="doc-section">
                                            <h6>Entrance Exam Score</h6>
                                            <div id="preview_exam_score"></div>
                                        </div>

                                        <div class="doc-section">
                                            <h6>ID Proof</h6>
                                            <div id="preview_id_proof"></div>
                                        </div>

                                        <div class="doc-section">
                                            <h6>Passport Size Photo</h6>
                                            <div id="preview_photo"></div>
                                        </div>

                                        <div class="doc-section">
                                            <h6>Signature</h6>
                                            <div id="preview_signature"></div>
                                        </div>

                                    </div>

                                    <div class="form-buttons">

                                        <button type="button" class="btn btn-secondary-custom prev" onclick="prev()">
                                            Back
                                        </button>

                                        <button type="button" class="btn btn-primary-custom saveApplication"
                                            onclick="next()">
                                            Continue
                                        </button>

                                    </div>
                                </div>

                            </div> --}}

                            <!-- ================= STEP 6 PAYMENT ================= -->
                            {{-- <div class="form-step">

                                <div class="payment-card">

                                    <h4 class="step-title text-center">Application Fee Payment</h4>

                                    <div class="payment-icon">
                                        <i class="fa-solid fa-credit-card"></i>
                                    </div>

                                    <div class="payment-details">

                                        <div class="fee-box">
                                            <span>Application Fee</span>
                                            <strong>₹ <span id="fees_amount">1000</span></strong>
                                        </div>

                                        <p class="payment-note">
                                            Your application will be processed only after successful payment.
                                        </p>

                                    </div>

                                    <div class="form-buttons">

                                        <button type="button" class="btn btn-secondary-custom prev" onclick="prev()">
                                            Back
                                        </button>

                                        <button type="button" class="btn btn-primary-custom" id="submit-btn"
                                            onclick="submitAdmission()">
                                            <span class="btn-text">Complete your Application</span>
                                            <span class="btn-loader" style="display:none;">
                                                <i class="fa fa-spinner fa-spin"></i> Submitting...
                                            </span>
                                        </button>

                                    </div>

                                </div>

                            </div> --}}
                            <!-- ================= STEP 7 Success ================= -->
                            <div class="form-step">
                                <!-- Success Card -->
                                <div id="successCard">

                                    <div class="success-card">

                                        <div class="success-icon">
                                            <i class="fa-solid fa-circle-check"></i>
                                        </div>

                                        <h3>Application Submitted Successfully</h3>

                                        <p>
                                            Thank you for applying.
                                            Our admission team will review your application and contact you soon.
                                        </p>

                                    </div>


                                    <button type="reset" class="btn btn-primary-custom ok-btn"
                                        onclick="reload()">Done</button>

                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div><!-- end registerSection -->
        </section>
    </div>

    <script>
        let step = 0;

        // let resendOTP = false;

        const steps = document.querySelectorAll(".form-step");
        const indicators = document.querySelectorAll(".step");


        function updateCourseInfo(sel) {
            const card = document.getElementById('courseInfoCard');
            const option = sel.options[sel.selectedIndex];

            if (!sel.value) {
                card.classList.remove('visible');
                return;
            }

            const fullName = option.getAttribute('data-fullname') || sel.options[sel.selectedIndex].text;
            const tagline = option.getAttribute('data-tagline') || '';
            const specsRaw = option.getAttribute('data-specs') || '';

            document.getElementById('courseFullName').textContent = fullName;
            document.getElementById('courseTagline').textContent = tagline;

            // specs comma-separated string se tags banao
            const specsHtml = specsRaw ?
                specsRaw.split(',').map(s => `<span class="spec-tag">${s.trim()}</span>`).join('') :
                '';
            document.getElementById('courseSpecs').innerHTML = specsHtml;

            card.classList.add('visible');
        }


        let otpTimerInterval;

        function startOtpTimer() {

            let timeLeft = 59;

            const timerEl = document.getElementById("otpTimer");
            const resendBtn = document.getElementById("resendBtn");

            // disable button initially
            resendBtn.disabled = true;
            resendBtn.classList.add("disabled");

            timerEl.innerText = `Resend OTP in ${timeLeft}s`;

            otpTimerInterval = setInterval(() => {

                timeLeft--;

                timerEl.innerText = `Resend OTP in ${timeLeft}s`;

                if (timeLeft <= 0) {

                    clearInterval(otpTimerInterval);

                    timerEl.innerText = "You can resend OTP now";

                    resendBtn.disabled = false;
                    resendBtn.classList.remove("disabled");

                }

            }, 1000);
        }


        function updateFeeAmount(self) {

            let value = self.value;

            if (value == '') {
                return;
            }

            fetch(`{{ route('get-fee-for-course') }}?course_id=${value}`)
                .then(response => response.json())
                .then(data => {
                    console.log('data : ', data);

                    if (data.status == true) {
                        document.getElementById('fees_amount').innerText = data.fees_amount;
                    }

                })
                .catch(error => {
                    console.error('Error:', error);
                });

        }

        function showStep(i) {
            steps.forEach((s) => s.classList.remove("active"));
            steps[i].classList.add("active");

            indicators.forEach((s) => s.classList.remove("active"));
            indicators[i].classList.add("active");

        }

        // document.querySelectorAll(".prev").forEach((btn) => {
        //     btn.onclick = () => {
        //         step--;
        //         showStep(step);
        //     };
        // });

        // document.querySelectorAll(".mext").forEach((btn) => {
        //     btn.onclick = () => {
        //         step--;
        //         showStep(step);
        //     };
        // });


        function validateFileSize(input, textId) {

            let maxSize = 2 * 1024 * 1024; // 2MB

            if (input.files.length === 0) return;

            for (let i = 0; i < input.files.length; i++) {

                let file = input.files[i];

                if (file.size > maxSize) {

                    alert("File size must be less than 2 MB");

                    input.value = "";

                    document.getElementById(textId).innerText = "Click to upload documents";

                    return false;
                }
            }

            showFileNames(input, textId);
        }


        function showFileNames(input, textId) {

            let files = input.files;

            if (files.length === 0) return;

            let names = [];

            for (let i = 0; i < files.length; i++) {
                names.push(files[i].name);
            }

            document.getElementById(textId).innerText = names.join(', ');
        }


        function checkEmail(self) {
            let email = self.value;

            if (email === '') return;

            let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!emailPattern.test(email)) {
                alert('Please enter a valid email address');
                self.value = '';
                self.focus();
            }
        }


        function reload() {

            // reset form
            document.getElementById("admissionForm").reset();

            // reset step
            step = 0;
            showStep(step);

            // remove validation errors
            $(".error-msg").remove();
            $(".input-error").removeClass("input-error");

            // reset custom file text
            $("#academic_docs_text").text("Click to upload documents");
            $("#exam_score_text").text("Upload Scorecard");
            $("#id_proof_text").text("Upload Id Proof");
            $("#photo_text").text("Upload Photo");
            $("#signature_text").text("Upload Signature");

            // remove alerts
            $("#otpMessage").html("");

        }


        function sendOtp() {
            let name = $("#name").val();
            let email = $("#email").val();
            let phone = $("#phone").val();

            if (validateStep()) {
                let btn = $("#sendOtpBtn");


                btn.prop("disabled", true);
                btn.find(".btn-text").hide();
                btn.find(".btn-loader").show();

                $.ajax({
                    url: "{{ route('send-apply-otp-new') }}",
                    type: 'POST',
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    },
                    data: {
                        name: name,
                        email: email,
                        phone: phone
                    },

                    success: function(response) {
                        btn.prop("disabled", false);
                        btn.find(".btn-text").show();
                        btn.find(".btn-loader").hide();
                        if (response.status) {

                            $("#otpMessage").html(
                                `<div class="alert-success-custom alert-box">
                                <span>OTP sent successfully to your email.</span>
                                <span class="alert-close" onclick="closeAlert(this)">
                                    <i class="fa-solid fa-xmark"></i>
                                </span>
                            </div>`
                            );

                            setTimeout(function() {
                                let alertBox = $("#otpMessage .alert-box");
                                if (alertBox.length) {
                                    alertBox.fadeOut(300, function() {
                                        $(this).remove();
                                    });
                                }
                            }, 3000);

                            next();
                        }
                    },
                    error: function() {

                        btn.prop("disabled", false);
                        btn.find(".btn-text").show();
                        btn.find(".btn-loader").hide();

                        alert("Something went wrong");

                    }
                })
            } else {
                return;
            }



        }

        function resendOTP() {

            let btn = $("#resendBtn");

            btn.prop("disabled", true).addClass("disabled");

            // step --;

            // resendOTP = true;
            // same API call as sendOtp()
            sendOtp();

            // restart timer
            startOtpTimer();
        }


        function validateStep() {

            let currentStep = $(".form-step").eq(step);
            let inputs = currentStep.find("input, select");

            let isValid = true;
            let firstInvalid = null;

            currentStep.find(".error-msg").remove();
            currentStep.find(".input-error").removeClass("input-error");

            inputs.each(function() {

                if ($(this).prop("required")) {

                    if ($(this).attr("type") === "file") {

                        if (this.files.length === 0) {

                            showError($(this), "Please upload this file");
                            if (!firstInvalid) firstInvalid = $(this);
                            isValid = false;
                            return false;

                        }
                    } else if ($(this).attr("type") === "email") {
                        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                        let val = $(this).val().trim();


                        if (!emailPattern.test(val)) {

                            showError($(this), "Invalid Email");
                            if (!firstInvalid) firstInvalid = $(this);
                            isValid = false;
                            return false;
                        } else if ($(this).val().trim() === "") {
                            showError($(this), "This field is required");
                            if (!firstInvalid) firstInvalid = $(this);
                            isValid = false;
                            return false;
                        }

                    } else {

                        if ($(this).val().trim() === "") {

                            showError($(this), "This field is required");

                            isValid = false;
                            return false;

                        }

                    }

                }

            });

            if (!isValid && firstInvalid) {
                firstInvalid.focus();
            }

            return isValid;
        }

        function scrollTopPage() {
            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        }

        function next() {
            console.log('i am calling !!');

            console.log('step : ', step);

            if (step == 5) {
                step++;

                showStep(step);
                scrollTopPage();
            } else {
                if (validateStep()) {
                    step++;
                    if (step === 4) { // preview step
                        generatePreview();
                    }

                    showStep(step);
                    scrollTopPage();
                }
            }

            if (step === 1) {
                startOtpTimer();
            }
        }

        function prev() {
            step--;
            showStep(step);
            scrollTopPage();
        }





        function verifyOTP() {

            let otp = $('#otp').val();
            let name = $("#name").val();
            let email = $("#email").val();
            let phone = $("#phone").val();

            if (otp == '') {
                return;
            }

            let btn = $("#verify-otp-btn");

            btn.prop("disabled", true);
            btn.find(".btn-text").hide();
            btn.find(".btn-loader").show();


            $.ajax({
                url: "{{ route('verify-apply-otp-new') }}",
                type: 'POST',
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                },
                data: {
                    otp: otp,
                    name: name,
                    email: email,
                    phone: phone,
                },

                success: function(response) {
                    btn.prop("disabled", false);
                    btn.find(".btn-text").show();
                    btn.find(".btn-loader").hide();
                    if (response.status) {

                        $("#otpMessage").html(
                            `<div class="alert-success-custom alert-box">
                            <span>OTP Verified Successfully.</span>
                            <span class="alert-close" onclick="closeAlert(this)">
                                <i class="fa-solid fa-xmark"></i>
                            </span>
                        </div>`
                        );

                        setTimeout(function() {
                            let alertBox = $("#otpMessage .alert-box");
                            if (alertBox.length) {
                                alertBox.fadeOut(300, function() {
                                    $(this).remove();
                                });
                            }
                        }, 3000);

                        next();
                    } else {
                        $("#otpMessage").html(
                            `<div class="alert-danger-custom alert-box">
                            <span>${response.message}.</span>
                            <span class="alert-close" onclick="closeAlert(this)">
                                <i class="fa-solid fa-xmark"></i>
                            </span>
                        </div>`
                        );

                        setTimeout(function() {
                            let alertBox = $("#otpMessage .alert-box");
                            if (alertBox.length) {
                                alertBox.fadeOut(300, function() {
                                    $(this).remove();
                                });
                            }
                        }, 3000);
                    }
                },

                error: function() {

                    btn.prop("disabled", false);
                    btn.find(".btn-text").show();
                    btn.find(".btn-loader").hide();

                    alert("Something went wrong");

                }
            })

        }

        function submitAdmission() {

            // ✅ Retry case — skip form submission, seedha payment
            // if (window._retryApplicationId) {
            //     let btn = $("#submit-btn");
            //     btn.prop("disabled", true);
            //     btn.find(".btn-text").hide();
            //     btn.find(".btn-loader").show();

            //     fetch("{{ route('phonepe.payment') }}", {
            //             method: 'POST',
            //             headers: {
            //                 'X-CSRF-TOKEN': '{{ csrf_token() }}',
            //                 'Content-Type': 'application/json'
            //             },
            //             body: JSON.stringify({
            //                 id: window._retryApplicationId
            //             })
            //         })
            //         .then(res => res.json())
            //         .then(data => {
            //             if (data.payment_url) {
            //                 window.location.href = data.payment_url;
            //             } else {
            //                 btn.prop("disabled", false);
            //                 btn.find(".btn-text").show();
            //                 btn.find(".btn-loader").hide();
            //                 alert("Payment initiation failed. Please try again.");
            //             }
            //         });

            //     return; // ← baaki code mat chalao
            // }

            let form = document.getElementById("admissionForm");

            let formData = new FormData(form);

            let is_validate = validateStep();

            console.log(is_validate);


            if (!is_validate) {
                return;
            }


            let btn = $("#submit-btn");

            btn.prop("disabled", true);
            btn.find(".btn-text").hide();
            btn.find(".btn-loader").show();



            $.ajax({

                url: "{{ route('admission-apply') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,

                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                success: function(res) {


                    if (res.status) {

                        next();
                        // btn.prop("disabled", false);
                        // btn.find(".btn-text").show();
                        // btn.find(".btn-loader").hide();

                        $("#otpMessage").html(
                            `<div class="alert-success-custom alert-box">
                                <span>${res.message}</span>
                                <span class="alert-close" onclick="closeAlert(this)">
                                    <i class="fa-solid fa-xmark"></i>
                                </span>
                            </div>`
                        );


                        $("#lead_id").val(res.lead_id);


                        let applicationId = res.id;

                        // fetch("{{ route('phonepe.payment') }}", {
                        //     method: 'POST',
                        //     headers: {
                        //         'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        //         'Content-Type': 'application/json'
                        //     },
                        //     body: JSON.stringify({
                        //         id: applicationId
                        //     })
                        // })
                        // .then(res => res.json())
                        // .then(data => {

                        //     if (data.payment_url) {
                        //         // next();
                        //         window.location.href = data.payment_url;
                        //     } else {
                        //         btn.prop("disabled", false);
                        //         btn.find(".btn-text").show();
                        //         btn.find(".btn-loader").hide();
                        //         setStep(0); // ← form reset
                        //         // alert("Payment initiation failed. Please try again.");


                        //         document.getElementById("admissionForm").reset();


                        //         $("#otpMessage").html(
                        //             `<div class="alert-danger-custom alert-box">
                        //             <span>Payment initiation failed. Admission not successful.</span>
                        //             <span class="alert-close" onclick="closeAlert(this)">
                        //                 <i class="fa-solid fa-xmark"></i>
                        //             </span>
                        //         </div>`
                        //         );

                        //         setTimeout(function() {
                        //             let alertBox = $("#otpMessage .alert-box");
                        //             if (alertBox.length) {
                        //                 alertBox.fadeOut(300, function() {
                        //                     $(this).remove();
                        //                 });
                        //             }
                        //         }, 3000);

                        //         // reset form

                        //     }
                        // })
                        // .catch(err => {
                        //     // Network error
                        //     btn.prop("disabled", false);
                        //     btn.find(".btn-text").show();
                        //     btn.find(".btn-loader").hide();
                        //     setStep(0); // ← form reset
                        //     // alert("Something went wrong. Please try again.");

                        //     document.getElementById("admissionForm").reset();


                        //     $("#otpMessage").html(
                        //         `<div class="alert-danger-custom alert-box">
                        //             <span>Something went wrong. Please try again.</span>
                        //             <span class="alert-close" onclick="closeAlert(this)">
                        //                 <i class="fa-solid fa-xmark"></i>
                        //             </span>
                        //         </div>`
                        //     );

                        //     setTimeout(function() {
                        //         let alertBox = $("#otpMessage .alert-box");
                        //         if (alertBox.length) {
                        //             alertBox.fadeOut(300, function() {
                        //                 $(this).remove();
                        //             });
                        //         }
                        //     }, 3000);
                        // });





                    }

                },
                error: function() {

                    btn.prop("disabled", false);
                    btn.find(".btn-text").show();
                    btn.find(".btn-loader").hide();

                    alert("Something went wrong");

                }

            });

        }

        function closeAlert(el) {
            $(el).closest('.alert-box').fadeOut(200, function() {
                $(this).remove();
            });
        }




        function previewFile(inputId, previewId) {

            let input = document.querySelector(inputId);
            let preview = document.getElementById(previewId);

            preview.innerHTML = "";

            if (!input.files.length) return;

            for (let i = 0; i < input.files.length; i++) {

                let file = input.files[i];

                let fileURL = URL.createObjectURL(file);

                if (file.type.startsWith("image/")) {

                    preview.innerHTML += `
                        <div class="preview-file">
                        <img src="${fileURL}" style="width:120px;border-radius:6px;">
                        <p>${file.name}</p>
                        </div>
                        `;

                } else if (file.type === "application/pdf") {

                    preview.innerHTML += `
                        <div class="preview-file">
                        <a href="${fileURL}" target="_blank" class="btn btn-sm btn-outline-primary">
                        📄 View PDF
                        </a>
                        <p>${file.name}</p>
                        </div>
                        `;

                } else {

                    preview.innerHTML += `
                        <div class="preview-file">
                        <p>${file.name}</p>
                        </div>
                        `;

                }

            }

        }


        function generatePreview() {

            $("#preview_name").val($("#name").val());
            $("#preview_email").val($("#email").val());
            $("#preview_phone").val($("#phone").val());

            $("#preview_state").val($("#state option:selected").text().trim());
            $("#preview_city").val($("#city option:selected").text().trim());
            $("#preview_course").val($("#course option:selected").text().trim());

            previewFile("#academic_docs", "preview_academic_docs");
            previewFile("#exam_score", "preview_exam_score");
            previewFile("#id_proof", "preview_id_proof");
            previewFile("#photo", "preview_photo");
            previewFile("#signature", "preview_signature");

        }




        function showError(input, message) {

            input.addClass("input-error");

            let error = `<div class="error-msg">${message}</div>`;

            input.closest(".input-field, .form-group, .file-upload-group").append(error);

        }

        $("input,select").on("input change", function() {
            $(this).removeClass("input-error");
            $(this).closest(".input-field, .form-group, .file-upload-group").find(".error-msg").remove();
        });

        // document.querySelector(".next").onclick = function() {
        //     let name = $("#name").val();
        //     let email = $("#email").val();
        //     let phone = $("#phone").val();
        // };

        showStep(step);

        // ===== TAB TOGGLE =====
        function switchTab(tab) {
            if (tab === 'login') {
                document.getElementById('loginSection').style.display = 'block';
                document.getElementById('registerSection').style.display = 'none';
                document.getElementById('tabLogin').classList.add('active');
                document.getElementById('tabRegister').classList.remove('active');
            } else {
                document.getElementById('loginSection').style.display = 'none';
                document.getElementById('registerSection').style.display = 'block';
                document.getElementById('tabRegister').classList.add('active');
                document.getElementById('tabLogin').classList.remove('active');
            }
        }

        // ===== LOGIN FLOW =====
        let loginOtpTimerInterval;

        function loginSendOtp() {
            let email = $('#loginEmail').val().trim();

            if (email.length != 10) {
                $('.phone-error-text').html('Phone number must be 10 digits long');

                return;
            }
            else{
                $('.phone-error-text').html('');
            }

            let btn = $('#loginSendOtpBtn');
            btn.prop('disabled', true);
            btn.find('.btn-text').hide();
            btn.find('.btn-loader').show();

            $.ajax({
                url: "{{ route('send-login-otp') }}",
                type: 'POST',
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                data: {
                    phone: email
                },
                success: function(response) {
                    btn.prop('disabled', false);
                    btn.find('.btn-text').show();
                    btn.find('.btn-loader').hide();

                    if (response.status) {
                        $('#loginEmailDisplay').text(email);
                        $('#loginEmailStep').hide();
                        $('#loginOtpStep').addClass('active').show();
                        loginStartOtpTimer();
                    } else {
                        $('#loginMessage').html(`<div class="alert-danger-custom alert-box" style="margin-top:10px;">
                            <span>${response.message || 'Failed to send OTP. Please try again.'}</span>
                            <span class="alert-close" onclick="closeAlert(this)"><i class="fa-solid fa-xmark"></i></span>
                        </div>`);
                    }
                },
                error: function() {
                    btn.prop('disabled', false);
                    btn.find('.btn-text').show();
                    btn.find('.btn-loader').hide();
                    $('#loginMessage').html(`<div class="alert-danger-custom alert-box" style="margin-top:10px;">
                        <span>Something went wrong. Please try again.</span>
                        <span class="alert-close" onclick="closeAlert(this)"><i class="fa-solid fa-xmark"></i></span>
                    </div>`);
                }
            });
        }

        function loginStartOtpTimer() {
            let timeLeft = 15;
            clearInterval(loginOtpTimerInterval);
            const timerEl = document.getElementById('loginOtpTimer');
            const resendBtn = document.getElementById('loginResendBtn');
            resendBtn.disabled = true;
            resendBtn.classList.add('disabled');
            timerEl.innerText = `Resend OTP in ${timeLeft}s`;
            loginOtpTimerInterval = setInterval(() => {
                timeLeft--;
                timerEl.innerText = `Resend OTP in ${timeLeft}s`;
                if (timeLeft <= 0) {
                    clearInterval(loginOtpTimerInterval);
                    timerEl.innerText = 'You can resend OTP now';
                    resendBtn.disabled = false;
                    resendBtn.classList.remove('disabled');
                }
            }, 1000);
        }

        function loginResendOtp() {
            $('#loginOtp').val('');
            $('#loginEmailStep').show();
            $('#loginOtpStep').hide().removeClass('active');
            clearInterval(loginOtpTimerInterval);
        }

        function loginGoBack() {
            $('#loginOtpStep').hide().removeClass('active');
            $('#loginEmailStep').show();
            $('#loginMessage').html('');
            $('#loginMessage2').html('');
            clearInterval(loginOtpTimerInterval);
        }

        function loginVerifyOtp() {
            let otp = $('#loginOtp').val().trim();
            let email = $('#loginEmail').val().trim();

            if (otp.length < 4) {
                $('#loginMessage2').html(`<div class="alert-danger-custom alert-box" style="margin-top:10px;">
                    <span>Please enter a valid OTP.</span>
                    <span class="alert-close" onclick="closeAlert(this)"><i class="fa-solid fa-xmark"></i></span>
                </div>`);
                return;
            }

            let btn = $('#loginVerifyBtn');
            btn.prop('disabled', true);
            btn.find('.btn-text').hide();
            btn.find('.btn-loader').show();

            $.ajax({
                url: "{{ route('verify-login-otp') }}",
                type: 'POST',
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                data: {
                    email: email,
                    otp: otp
                },
                success: function(response) {
                    btn.prop('disabled', false);
                    btn.find('.btn-text').show();
                    btn.find('.btn-loader').hide();

                    if (response.status) {
                        clearInterval(loginOtpTimerInterval);
                        $('#loginFormWrapper').hide();

                        $('#tabLogin').text('View Details');



                        // ── fill dashboard ──────────────────────────────────
                        fillDashboard(response);
                        // ───────────────────────────────────────────────────

                        $('#loginWelcome').addClass('active').show();

                    } else {
                        $('#loginMessage2').html(`<div class="alert-danger-custom alert-box" style="margin-top:10px;">
                            <span>${response.message || 'Invalid OTP. Please try again.'}</span>
                            <span class="alert-close" onclick="closeAlert(this)"><i class="fa-solid fa-xmark"></i></span>
                        </div>`);
                    }
                },
                error: function() {
                    btn.prop('disabled', false);
                    btn.find('.btn-text').show();
                    btn.find('.btn-loader').hide();
                    $('#loginMessage2').html(`<div class="alert-danger-custom alert-box" style="margin-top:10px;">
                        <span>Something went wrong. Please try again.</span>
                        <span class="alert-close" onclick="closeAlert(this)"><i class="fa-solid fa-xmark"></i></span>
                    </div>`);
                }
            });
        }

        // ── Dashboard fill helper ─────────────────────────────────────────
        function fillDashboard(response) {
            let e = response.entry || {};

            // Header
            $('#loginUserName').text(e.username || response.name || 'User');
            $('#loginUserEmail').text(e.email || '');

            // Personal details
            $('#d_name').text(e.username || '—');
            $('#d_email').text(e.email || '—');
            $('#d_mobile').text(e.mobile_number || '—');
            $('#d_state').text(e.state || '—');
            $('#d_city').text(e.city || '—');

            // Application details
            $('#d_discipline').text(e.discipline || '—');
            //$('#d_specialization').text(e.specialization || '—');
            // $('#d_schedule_call').text(e.schedule_call   || '—');

            // Status badge
            let statusVal = parseInt(e.status);
            let statusText = statusVal === 1 ? 'Approved' : statusVal === 0 ? 'Under Review' : '—';
            $('#d_status').html(`<span class="pay-badge ${statusVal === 1 ? 'success' : 'pending'}">${statusText}</span>`);

            // Applied on
            if (e.created_at) {
                let d = new Date(e.created_at);
                $('#d_created_at').text(d.toLocaleDateString('en-IN', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                }));
            } else {
                $('#d_created_at').text('—');
            }

            // Payment details
            let payStatus = (e.payment_status || 'pending').toLowerCase();
            let payBadgeClass = {
                success: 'success',
                completed: 'completed',
                pending: 'pending',
                failed: 'failed'
            } [payStatus] || 'pending';
            $('#d_payment_status').html(`<span class="pay-badge ${payBadgeClass}">${e.payment_status || 'Pending'}</span>`);
            $('#d_fees_amount').text(e.fees_amount ? '₹ ' + parseFloat(e.fees_amount).toLocaleString('en-IN') : '—');
            $('#d_transaction_id').text(e.transaction_id || '—');

            // Application status banner
            if (payStatus === 'success' || payStatus === 'completed') {
                $('#appStatusBanner').removeClass('pending-pay').addClass('submitted');
                $('#appStatusTitle').text('Application Submitted & Payment Received');
                $('#appStatusSub').text('Your application is under review. Our team will contact you soon.');
            } else {
                $('#appStatusBanner').removeClass('submitted').addClass('pending-pay');
                $('#appStatusTitle').html('Payment Pending');
                $('#appStatusSub').text('Your application is saved but payment is not completed yet.');
            }

            // Uploaded documents
            let docsList = '';
            // ── Academic Docs — JSON array (multiple files) ──────────────
            if (e.academic_docs) {
                let acadFiles = [];
                try {
                    acadFiles = JSON.parse(e.academic_docs);
                } catch (err) {
                    acadFiles = [e.academic_docs];
                }
                if (!Array.isArray(acadFiles)) acadFiles = [e.academic_docs];

                // Section heading
                docsList += `<div style="font-size:12px;font-weight:700;color:#b11226;margin:8px 0 6px;">
                                Academic Documents (${acadFiles.length} file${acadFiles.length > 1 ? 's' : ''})
                             </div>`;

                acadFiles.forEach(function(filePath, index) {
                    if (filePath) {
                        let ext = filePath.split('.').pop().toLowerCase();
                        let icon = (ext === 'pdf') ? 'fa-file-pdf' : 'fa-file-image';
                        let fileName = filePath.split('/').pop();
                        docsList += `<div class="doc-item">
                            <i class="fa-solid ${icon}"></i>
                            <div>
                                <div style="font-size:12px;color:#888;">Document ${index + 1} — ${fileName}</div>
                                <a href="/${filePath}" target="_blank">View File</a>
                            </div>
                        </div>`;
                    }
                });

            } else {
                docsList += `<div class="doc-item" style="opacity:0.45;">
                    <i class="fa-solid fa-file-circle-xmark"></i>
                    <div>
                        <div style="font-size:12px;color:#888;">Academic Documents</div>
                        <span style="color:#aaa;">Not uploaded</span>
                    </div>
                </div>`;
            }

            // ── Single file docs ─────────────────────────────────────────
            let singleDocs = {
                'Entrance Exam Score': e.exam_score,
                'ID Proof': e.id_proof,
                'Photo': e.photo,
                'Signature': e.signature,
            };

            $.each(singleDocs, function(label, filePath) {
                if (filePath) {
                    let ext = filePath.split('.').pop().toLowerCase();
                    let icon = (ext === 'pdf') ? 'fa-file-pdf' : 'fa-file-image';
                    docsList += `<div class="doc-item">
                        <i class="fa-solid ${icon}"></i>
                        <div>
                            <div style="font-size:12px;color:#888;">${label}</div>
                            <a href="/${filePath}" target="_blank">View File</a>
                        </div>
                    </div>`;
                } else {
                    docsList += `<div class="doc-item" style="opacity:0.45;">
                        <i class="fa-solid fa-file-circle-xmark"></i>
                        <div>
                            <div style="font-size:12px;color:#888;">${label}</div>
                            <span style="color:#aaa;">Not uploaded</span>
                        </div>
                    </div>`;
                }
            });

            $('#d_docs_list').html(docsList);
        }

        function logoutLogin() {
            $('#loginWelcome').hide().removeClass('active');
            $('#loginFormWrapper').show();
            $('#loginEmailStep').show();
            $('#loginOtpStep').hide().removeClass('active');
            $('#loginEmail').val('');
            $('#loginOtp').val('');
            $('#loginMessage').html('');
            $('#loginMessage2').html('');
            clearInterval(loginOtpTimerInterval);
        }
    </script>
    <script>
        $(document).ready(function() {
            $("#apply-form").on("submit", function(e) {
                e.preventDefault();

                var form = $(this);
                var url = form.data("action");
                var formData = form.serialize();

                $.ajax({
                    type: "POST",
                    url: url,
                    data: formData,
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    },
                    beforeSend: function() {
                        // Optional: show loading spinner or disable button
                    },
                    success: function(response) {
                        $("#successalert_apply").fadeIn(); // Show the alert
                        form[0].reset(); // Reset form
                        setTimeout(() => {
                            $("#successalert_apply").fadeOut();
                        }, 5000);

                        // Optional: close modal/popup
                    },
                    error: function(xhr) {
                        let errors = xhr.responseJSON?.errors;
                        if (errors) {
                            let firstError = Object.values(errors)[0][0];
                            alert("Error: " + firstError);
                        } else {
                            alert("An error occurred. Please try again.");
                        }
                    },
                });
            });
        });
    </script>




    {{-- ===== SESSION-BASED AUTO DASHBOARD FILL ===== --}}
    @if (session('applicant_logged_in'))
        <script>
            // Page load pe session se dashboard fill karo
            $(document).ready(function() {
                var sessionEntry = @json(session('applicant_entry', []));
                if (sessionEntry && Object.keys(sessionEntry).length > 0) {
                    fillDashboard({
                        entry: sessionEntry,
                        name: sessionEntry.username
                    });
                }
            });
        </script>
    @endif


    <script>
        // ====== RETRY PAYMENT LOGIC ======
        $(document).ready(function() {

            @if (session('otp_verified'))

                // alert('hii');
                $("#name").val("{{ session('verified_name') }}");
                $("#email").val("{{ session('verified_email') }}");
                $("#phone").val("{{ session('verified_phone') }}");

                step = 2;
                showStep(step);
                scrollTopPage();
            @endif

            @if (session('retry'))
                // ✅ session keys updated, aur JS mein string ke saath compare
                var retryEmail = "{{ session('retry_email') }}"; // ← quotes zaroori hain
                var retryOrder = "{{ session('retry_order') }}";

                if (retryEmail) {
                    $.ajax({
                        url: "{{ route('get-application-for-retry') }}",
                        type: 'GET',
                        data: {
                            email: retryEmail
                        },
                        headers: {
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        success: function(res) {
                            if (res.status && res.application) {
                                let app = res.application;

                                prefillForRetry(app);

                                step = 4;
                                generatePreview();
                                showStep(step);
                                scrollTopPage();

                                $("#otpMessage").html(`
                            <div class="alert-danger-custom alert-box">
                                <span>⚠️ Your Payment Failed. Please review and retry.</span>
                                <span class="alert-close" onclick="closeAlert(this)">
                                    <i class="fa-solid fa-xmark"></i>
                                </span>
                            </div>
                        `);

                                // ✅ Session use ho gayi, ab clear karo
                                $.post("{{ route('clear-retry-session') }}", {
                                    _token: "{{ csrf_token() }}"
                                });

                            } else {
                                alert('Application data not found.');
                            }
                        },
                        error: function() {
                            alert('Something went wrong. Please try again.');
                        }
                    });
                }
            @endif

        });

        function prefillForRetry(app) {
            // Form fields fill karo DB data se
            // (taaki validateStep() aur generatePreview() kaam kare)

            console.log('App : ', app);

            $("#name").val(app.username);
            $("#email").val(app.email);
            $("#phone").val(app.mobile_number);
            $("#state").val(app.state).trigger('change');

            setTimeout(() => {
                $("#city").val(app.city);
            }, 500);
            $("#course").val(app.discipline).trigger('change');

            // Step 3 fields (Application form)
            // Apne form fields ke IDs match karke fill karo
            // e.g. $("#discipline").val(app.discipline);
            // $("#state").val(app.state);
            // etc.

            // Retry flag set karo — submitAdmission() mein use hoga
            window._retryApplicationId = app.id;
        }
    </script>

@endsection

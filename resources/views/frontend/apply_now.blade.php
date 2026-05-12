@extends('frontend.layout')
@section('title', 'PGDM Admission in')
{{-- Font Awesome (body ke baad, blocking nahi karega) --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<link rel="stylesheet" href="{{ asset('css/apply_page.css') }}?v=2">

<style>
    .login-tag {
        color: #777;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .header-text {
        text-align: left;
        width: 100%;
        font-weight: 600;
        font-size: 20px;
    }

    .header-sub-text {
        text-align: left;
        font-size: 14px;
    }


    .header-text-section {
        display: flex;
        align-items: center;   
        flex-direction: column;  
    }

    @media screen and (max-width:476px) {
        .header-text {
            text-align: center;
            font-size: 30px;
        }

        .header-sub-text {
            text-align: center;
        }

        .header-text-section {
            align-items: center;
        }

        .login-tag {
            font-size: 10px
        }

        .phone-input-group {
            height: 36px;
        }

        .login-card {
            padding: 15px;
        }

        #sendOtpBtn {
            padding: 12px !important;
            font-size: 8px !important;
        }
    }

    .send-otp.disabled {
        color: #a51c30 !important;
        ;
        background-color: #fff !important;
        border: 1px solid #a51c30 !important;
        cursor: not-allowed !important;
    }

    /* ── Document Upload Section (Post-Login) ── */
    .doc-upload-section {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 20px;
        margin-top: 16px;
    }

    .doc-upload-section .upload-title {
        font-weight: 700;
        font-size: 15px;
        color: #a51c30;
        margin-bottom: 14px;
    }

    .doc-upload-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #f0f0f0;
        flex-wrap: wrap;
        gap: 8px;
    }

    .doc-upload-row:last-child {
        border-bottom: none;
    }

    .doc-upload-label {
        font-size: 13px;
        color: #444;
        flex: 1;
        min-width: 140px;
    }

    .doc-upload-status {
        font-size: 12px;
        color: #888;
    }

    .doc-upload-btn {
        background: #a51c30;
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: 6px 14px;
        font-size: 12px;
        cursor: pointer;
    }

    .doc-upload-btn.uploaded {
        background: #16a34a;
    }

    .doc-upload-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    /* ── Payment button in dashboard ── */
    .pay-now-btn {
        background: #a51c30;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px 28px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        margin-top: 16px;
        width: 100%;
    }

    .pay-now-btn:hover {
        background: #881524;
    }

    .pay-now-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    /* ── Duplicate warning ── */
    .duplicate-warning {
        background: #fff3cd;
        border: 1px solid #ffc107;
        color: #856404;
        border-radius: 6px;
        padding: 8px 12px;
        font-size: 13px;
        margin-top: 8px;
        display: none;
    }

    /* new */
    .upload-header {
        background: #f8fafc;
        border: 1px solid #dbeafe;
        padding: 18px;
        border-radius: 12px;
        margin-bottom: 20px;
    }

    .upload-title {
        font-size: 22px;
        font-weight: 700;
        color: #1e3a8a;
        margin-bottom: 8px;
    }

    .upload-subtitle {
        color: #475569;
        margin-bottom: 15px;
        line-height: 1.6;
    }

    .upload-guidelines {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 10px;
    }

    .guide-item {
        background: #fff;
        border: 1px solid #e2e8f0;
        padding: 10px 12px;
        border-radius: 8px;
        font-size: 14px;
    }

    .doc-upload-row {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 18px;
        margin-bottom: 15px;
        display: flex;
        justify-content: space-between;
        gap: 20px;
        align-items: center;
        background: #fff;
        transition: .3s;
    }

    .doc-upload-row:hover {
        border-color: #2563eb;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.08);
    }

    .doc-info {
        flex: 1;
    }

    .doc-upload-label {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 6px;
        color: #0f172a;
    }

    .doc-help {
        color: #64748b;
        line-height: 1.5;
    }

    .doc-action {
        text-align: right;
    }

    .doc-upload-btn {
        background: #2563eb;
        color: #fff;
        border: none;
        padding: 10px 18px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        transition: .3s;
    }

    .doc-upload-btn:hover {
        background: #1d4ed8;
    }

    .selected-file-name {
        margin-top: 8px;
        font-size: 13px;
        color: #16a34a;
    }

    .upload-note {
        background: #ecfeff;
        border: 1px solid #a5f3fc;
        padding: 14px;
        border-radius: 10px;
        color: #0f766e;
        margin: 20px 0;
        font-size: 14px;
    }


    /* new  */

    .login-tabs {
        display: flex;
        gap: 10px;
        margin-bottom: 15px;
    }

    .login-tab {
        flex: 1;
        border: none;
        padding: 12px;
        border-radius: 10px;
        background: #f1f1f1;
        cursor: pointer;
        font-weight: 600;
    }

    .login-tab.active {
        background: #213153;
        color: #fff;
    }

    .form-error {
        border: 1px solid #dc2626;
        background-color: #fee2e2;
    }

    .header-section {
        display: flex;
        justify-content: center;
        flex-direction: column;
        align-items: center;
        gap: 20px;
    }

    @media(max-width:768px) {
        .doc-upload-row {
            flex-direction: column;
            align-items: flex-start;
        }

        .doc-action {
            width: 100%;
            text-align: left;
        }

        .doc-upload-btn {
            width: 100%;
        }
    }

    @media(max-width:576px) {
        .header-section {
            justify-content: center;
        }

        .counter.mb-2 {
            text-align: center;
        }

        #loginVerifyBtn {
            width: 100%;
        }

        #loginResendBtn {
            margin: 5px auto;
            /*background: transparent;*/
        }
    }
</style>



@section('main_content')
    <div data-elementor-type="wp-post" data-elementor-id="436" class="elementor elementor-436 elementor-304">
        <section class="container-lg" style="padding: 40px 10px">
            @php
                $startYear = date('Y');
                $endYear = $startYear + 2;

                $title = \App\Models\Page::where('type', 'apply_now')->value('title');
            @endphp


            <div class="header-section gap-3 flex-wrap">

                <div class="header-text-section">
                    <h3 class="header-text mb-0">
                        {{ $title }}
                    </h3>

                    @if (!session('applicant_logged_in'))
                        <small class="text-muted header-sub-text">
                            Please register yourself
                        </small>
                    @endif
                </div>

                @if (!session('applicant_logged_in'))
                    <!-- TAB TOGGLE — session hai toh LOGIN tab active -->
                    <div class="tab-toggle-wrapper">
                        <button class="tab-toggle-btn {{ session('applicant_logged_in') ? '' : 'active' }}" id="tabRegister"
                            onclick="switchTab('register')">REGISTER</button>
                        <button class="tab-toggle-btn {{ session('applicant_logged_in') ? 'active' : '' }}" id="tabLogin"
                            onclick="switchTab('login')">{{ session('applicant_logged_in') ? 'View Details' : 'LOGIN' }}
                        </button>
                    </div>
                @endif
            </div>

            <!-- ===== LOGIN SECTION ===== -->
            <div id="loginSection" style="{{ session('applicant_logged_in') ? 'display:block' : 'display:none' }}">

                {{-- ===== LOGGED-IN DASHBOARD ===== --}}
                <div id="loginWelcome" style="{{ session('applicant_logged_in') ? 'display:block' : 'display:none' }}">

                    {{-- Header bar --}}
                    <div class="logged-in-header">
                        <div class="user-info">
                            <div class="avatar"><i class="fa-solid fa-user"></i></div>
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
                    <div id="appStatusBanner" class="app-status-banner submitted" style="display: none;">
                        <i class="fa-solid fa-circle-check"></i>
                        <div>
                            <strong id="appStatusTitle"></strong>
                            <div id="appStatusSub" style="font-size:13px; margin-top:2px;"></div>
                        </div>
                    </div>

                    {{-- Info cards grid --}}
                    <div class="dashboard-grid">

                        {{-- Personal Details --}}
                        <div class="info-card">
                            <div class="card-heading">
                                <i class="fa-solid fa-user-circle"></i> Personal Details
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
                            <div class="info-row">
                                <span class="label">App. Status</span>
                                <span class="value" id="d_status">—</span>
                            </div>
                            <div class="info-row">
                                <span class="label">Applied On</span>
                                <span class="value" id="d_created_at">—</span>
                            </div>
                        </div>

                        {{-- ===== FEATURE 5: Uploaded Documents + Upload Option ===== --}}
                        <div class="doc-upload-section info-card" id="docUploadSection" style="display:none;">

                            <!-- Header -->
                            <div class="upload-header">
                                <div class="upload-title">
                                    <i class="fa-solid fa-cloud-arrow-up"></i>
                                    Upload Required Documents
                                </div>

                                <p class="upload-subtitle">
                                    Please upload clear and valid documents to complete your admission verification
                                    process.
                                    Supported formats:
                                    <strong>PDF, JPG, JPEG, PNG</strong>
                                </p>

                                <div class="upload-guidelines">
                                    <div class="guide-item">
                                        <i class="fa-solid fa-circle-check"></i>
                                        Max file size: <strong>2MB</strong>
                                    </div>

                                    <div class="guide-item">
                                        <i class="fa-solid fa-circle-check"></i>
                                        Ensure documents are clearly visible
                                    </div>

                                    <div class="guide-item">
                                        <i class="fa-solid fa-circle-check"></i>
                                        Upload original scanned copies only
                                    </div>

                                    <div class="guide-item">
                                        <i class="fa-solid fa-circle-exclamation"></i>
                                        Fields marked with <span style="color:red">*</span> are mandatory
                                    </div>
                                </div>
                            </div>

                            <form id="docUploadForm" enctype="multipart/form-data">
                                @csrf

                                <!-- Academic Docs -->
                                <div class="doc-upload-row" id="row_academic_docs">
                                    <div class="doc-info">
                                        <div class="doc-upload-label">
                                            <i class="fa-solid fa-graduation-cap"></i>
                                            Academic Documents
                                            <span style="color:red">*</span>
                                        </div>

                                        <small class="doc-help">
                                            Upload 10th, 12th, Graduation marksheets/certificates (Multiple files
                                            allowed)
                                        </small>
                                    </div>

                                    <div class="doc-action">
                                        <input type="file" id="ul_academic_docs" name="academic_docs[]"
                                            accept=".pdf,.jpg,.png" multiple style="display:none;"
                                            onchange="markFileSelected(this,'row_academic_docs','ul_btn_academic')">

                                        <button type="button" class="doc-upload-btn" id="ul_btn_academic"
                                            onclick="document.getElementById('ul_academic_docs').click()">

                                            <i class="fa-solid fa-upload"></i>
                                            Upload
                                        </button>

                                        <div class="selected-file-name"></div>
                                    </div>
                                </div>

                                <!-- ID Proof -->
                                <div class="doc-upload-row" id="row_id_proof">
                                    <div class="doc-info">
                                        <div class="doc-upload-label">
                                            <i class="fa-solid fa-id-card"></i>
                                            Government ID Proof
                                            <span style="color:red">*</span>
                                        </div>

                                        <small class="doc-help">
                                            Aadhaar Card, PAN Card, Passport, Voter ID, etc.
                                        </small>
                                    </div>

                                    <div class="doc-action">
                                        <input type="file" id="ul_id_proof" name="id_proof" accept=".pdf,.jpg,.png"
                                            style="display:none;"
                                            onchange="markFileSelected(this,'row_id_proof','ul_btn_id')">

                                        <button type="button" class="doc-upload-btn" id="ul_btn_id"
                                            onclick="document.getElementById('ul_id_proof').click()">

                                            <i class="fa-solid fa-upload"></i>
                                            Upload
                                        </button>

                                        <div class="selected-file-name"></div>
                                    </div>
                                </div>

                                <!-- Exam Score -->
                                <div class="doc-upload-row" id="row_exam_score">
                                    <div class="doc-info">
                                        <div class="doc-upload-label">
                                            <i class="fa-solid fa-file-lines"></i>
                                            Entrance Exam Scorecard
                                        </div>

                                        <small class="doc-help">
                                            CAT, MAT, JEE, CUET, NEET or any applicable exam scorecard
                                        </small>
                                    </div>

                                    <div class="doc-action">
                                        <input type="file" id="ul_exam_score" name="exam_score"
                                            accept=".pdf,.jpg,.png" style="display:none;"
                                            onchange="markFileSelected(this,'row_exam_score','ul_btn_exam')">

                                        <button type="button" class="doc-upload-btn" id="ul_btn_exam"
                                            onclick="document.getElementById('ul_exam_score').click()">

                                            <i class="fa-solid fa-upload"></i>
                                            Upload
                                        </button>

                                        <div class="selected-file-name"></div>
                                    </div>
                                </div>

                                <!-- Photo -->
                                <div class="doc-upload-row" id="row_photo">
                                    <div class="doc-info">
                                        <div class="doc-upload-label">
                                            <i class="fa-solid fa-image"></i>
                                            Passport Size Photo
                                            <span style="color:red">*</span>
                                        </div>

                                        <small class="doc-help">
                                            Recent passport size photograph with clear face visibility
                                        </small>
                                    </div>

                                    <div class="doc-action">
                                        <input type="file" id="ul_photo" name="photo" accept=".jpg,.png"
                                            style="display:none;"
                                            onchange="markFileSelected(this,'row_photo','ul_btn_photo')">

                                        <button type="button" class="doc-upload-btn" id="ul_btn_photo"
                                            onclick="document.getElementById('ul_photo').click()">

                                            <i class="fa-solid fa-upload"></i>
                                            Upload
                                        </button>

                                        <div class="selected-file-name"></div>
                                    </div>
                                </div>

                                <!-- Signature -->
                                <div class="doc-upload-row" id="row_signature">
                                    <div class="doc-info">
                                        <div class="doc-upload-label">
                                            <i class="fa-solid fa-signature"></i>
                                            Scanned Signature
                                        </div>

                                        <small class="doc-help">
                                            Upload a clean signature on white paper/background
                                        </small>
                                    </div>

                                    <div class="doc-action">
                                        <input type="file" id="ul_signature" name="signature" accept=".jpg,.png"
                                            style="display:none;"
                                            onchange="markFileSelected(this,'row_signature','ul_btn_sig')">

                                        <button type="button" class="doc-upload-btn" id="ul_btn_sig"
                                            onclick="document.getElementById('ul_signature').click()">

                                            <i class="fa-solid fa-upload"></i>
                                            Upload
                                        </button>

                                        <div class="selected-file-name"></div>
                                    </div>
                                </div>

                                <!-- Footer Info -->
                                <div class="upload-note">
                                    <i class="fa-solid fa-lock"></i>
                                    Your documents are safe and used only for admission verification purposes.
                                </div>

                                <!-- Submit -->
                                <button type="button" class="pay-now-btn" id="saveDocsBtn" onclick="saveDocuments()"
                                    style="background:#1e40af;">

                                    <span class="btn-text">
                                        <i class="fa-solid fa-floppy-disk"></i>
                                        Save & Submit Documents
                                    </span>

                                    <span class="btn-loader" style="display:none;">
                                        <i class="fa fa-spinner fa-spin"></i>
                                        Uploading Documents...
                                    </span>
                                </button>

                                <div id="docUploadMsg" style="margin-top:15px;"></div>
                            </form>
                        </div>

                        {{-- Payment Details --}}
                        <div class="info-card" id="paymentCard">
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

                            {{-- FEATURE 6: Pay Now button — sirf tab show ho jab payment pending ho --}}
                            <div id="payNowWrapper" style="display:none;">
                                <button type="button" class="pay-now-btn" id="payNowBtn" data-application-id=""
                                    onclick="initiatePayment()">
                                    <span class="btn-text"><i class="fa-solid fa-credit-card"></i> Pay Application
                                        Fee</span>
                                    <span class="btn-loader" style="display:none;"><i class="fa fa-spinner fa-spin"></i>
                                        Processing...</span>
                                </button>
                                <p style="font-size:11px;color:#888;margin-top:6px;text-align:center;">
                                    Secure payment via PhonePe
                                </p>
                            </div>

                            <div id="downloadinvoiceWrapper" style="display:none;">
                                <button type="button" class="download-btn" id="downloadBtn" data-application-id=""
                                    onclick="downloadInvoice()">
                                    <span class="btn-text"><i class="fa-solid fa-download"></i> Download Invoice</span>
                                    <span class="btn-loader" style="display:none;"><i class="fa fa-spinner fa-spin"></i>
                                        Processing...</span>
                                </button>
                            </div>


                        </div>

                        {{-- ===== PAYMENT SUCCESS / FAILED BANNER ===== --}}
                        @if (session('payment_success'))
                            <div id="paymentSuccessBanner"
                                style="
                            background:#dcfce7; border:1px solid #16a34a; border-radius:10px;
                            padding:16px 20px; margin-bottom:24px;
                            display:flex; align-items:center; gap:12px;
                            font-size:14px; color:#15803d;">
                                <i class="fa-solid fa-circle-check" style="font-size:24px; flex-shrink:0;"></i>
                                <div>
                                    <strong style="font-size:16px;">🎉 Payment Successful!</strong>
                                    <div style="font-size:13px; margin-top:4px;">
                                        Your application fee has been received. A confirmation email has been sent to your
                                        registered email.
                                    </div>
                                    <div style="font-size:12px; margin-top:4px; color:#166534;">
                                        Order ID: <strong>{{ session('payment_order_id') }}</strong>
                                    </div>
                                </div>
                                <span onclick="this.parentElement.style.display='none'"
                                    style="margin-left:auto; cursor:pointer; font-size:22px; line-height:1;">×</span>
                            </div>
                        @endif

                        @if (session('payment_failed'))
                            <div
                                style="
                            background:#fee2e2; border:1px solid #dc2626; border-radius:10px;
                            padding:16px 20px; margin-bottom:24px;
                            display:flex; align-items:center; gap:12px;
                            font-size:14px; color:#dc2626;">
                                <i class="fa-solid fa-circle-xmark" style="font-size:24px; flex-shrink:0;"></i>
                                <div>
                                    <strong>Payment Failed</strong>
                                    <div style="font-size:13px; margin-top:4px;">
                                        Your payment could not be processed. Please try again from the dashboard.
                                    </div>
                                </div>
                            </div>
                        @endif

                    </div>{{-- end dashboard-grid --}}
                </div>{{-- end loginWelcome --}}

                {{-- ===== LOGIN FORM ===== --}}
                <div class="login-card" id="loginFormWrapper"
                    style="{{ session('applicant_logged_in') ? 'display:none' : '' }}">
                    <h4 class="step-title">Login to Your Account</h4>
                    {{-- <p class="login-tag">Enter your registered mobile number to receive an OTP.</p> --}}

                    {{-- <div id="loginEmailStep">
                        <div class="input-field">
                            <div class="phone-input-group">
                                <input type="tel" id="loginEmail" inputmode="numeric" maxlength="10"
                                    pattern="[0-9]{10}" placeholder="Enter Mobile Number"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);" />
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
                    </div> --}}

                    <div id="loginEmailStep">
                        {{-- <div class="login-tabs">

                            <button type="button" class="login-tab active" onclick="switchLoginTab('phone')">
                                <span style="font-size:20px; margin-right:8px;"><i class="bi bi-telephone"></i></span>
                                Login with Phone
                            </button>

                            <button type="button" class="login-tab" onclick="switchLoginTab('email')">
                                <span style="font-size:20px; margin-right:8px;"><i class="bi bi-envelope"></i></span>
                                Login with Email
                            </button>

                        </div> --}}


                        <!-- PHONE LOGIN -->
                        <div id="phoneLoginBox">

                            <div class="input-field">
                                <input type="text" id="loginPhone" {{-- maxlength="10"  --}}
                                    placeholder="Enter Email or mobile Number"
                                    oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)">
                            </div>

                        </div>


                        <!-- EMAIL LOGIN -->
                        <div id="emailLoginBox" style="display:none;">

                            <div class="input-field">
                                <input type="email" id="loginEmail" placeholder="Enter Email Address">
                            </div>

                        </div>


                        <div id="loginMessage"></div>

                        <button type="button" class="btn-primary-custom" id="loginSendOtpBtn" onclick="loginSendOtp()">

                            <span class="btn-text">Send OTP</span>

                            <span class="btn-loader" style="display:none;">
                                <i class="fa fa-spinner fa-spin"></i>
                                Sending...
                            </span>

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

                        <div class="d-flex align-items-center flex-wrap">
                            <button type="button" class="btn-primary-custom" id="loginVerifyBtn"
                                onclick="loginVerifyOtp()">
                                <span class="btn-text">Verify & Login</span>
                                <span class="btn-loader" style="display:none;"><i class="fa fa-spinner fa-spin"></i>
                                    Verifying...</span>
                            </button>&nbsp;
                            <button type="button" id="loginResendBtn" class="btn btn-primary-custom resend-btn disabled"
                                disabled onclick="loginResendOtp()"><span class="btn-text">Resend OTP</span></button>
                        </div>
                        <div class="counter mb-2" id="loginOtpTimer">Resend OTP in 60s</div>
                        <div id="loginMessage2"></div>

                        {{-- <div class="form-buttons" style="margin-top:12px;">
                            <button type="button" class="btn btn-secondary-custom" onclick="loginGoBack()">Back</button>
                            <button type="button" class="btn-primary-custom" id="loginVerifyBtn"
                                onclick="loginVerifyOtp()">
                                <span class="btn-text">Verify & Login</span>
                                <span class="btn-loader" style="display:none;"><i class="fa fa-spinner fa-spin"></i>
                                    Verifying...</span>
                            </button>
                        </div> --}}
                    </div>
                </div>
            </div>

            <!-- ===== REGISTER SECTION ===== -->
            <div id="registerSection" style="{{ session('applicant_logged_in') ? 'display:none' : '' }}">
                <div class="row admission-wrapper">
                    <!-- LEFT SIDE STEPS -->
                    {{-- <div class="col-lg-12 steps-panel">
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
                            <li class="step">
                                <div class="step-circle">4</div>
                                <span>Success</span>
                            </li>
                        </ul>
                    </div> --}}

                    <!-- RIGHT SIDE FORM -->
                    <div class="col-lg-12">
                        <div id="otpMessage"></div>

                        <form id="admissionForm" class="admission-form" method="POST">
                            <input type="hidden" id="lead_id" />

                            <!-- ================= STEP 1 ================= -->
                            <div class="step-card">
                                {{-- <h4 class="step-title">Register Yourself</h4> --}}
                                <small class="error-message text-danger"></small>

                                <div class="input-field">
                                    <div class="input-icon-group">
                                        <div class="icon"><i class="fa-solid fa-user"></i></div>
                                        {{--
                                            FEATURE 1: name ke blur pe AJAX call hogi
                                            FEATURE 4: duplicate check bhi usi time hoga
                                        --}}
                                        <input type="text" id="name" name="name" required
                                            autocomplete="new-password" placeholder="Name*" autofocus>
                                    </div>
                                    <small class="name-error text-danger"></small>
                                </div>


                                <div class="input-field form-item">
                                    <div class="input-icon-group">
                                        <div class="icon"><i class="fa-solid fa-envelope"></i></div>
                                        <input type="email" id="email" name="email" required
                                            autocomplete="new-password" placeholder="Email*">
                                    </div>
                                    <small class="email-error text-danger"></small>
                                </div>

                                <!-- PHONE + SEND OTP -->
                                <div class="row g-2 align-items-center mb-2">

                                    <!-- PHONE -->
                                    <div class="col-8 col-sm-9">

                                        <div class="input-field form-item mb-0">

                                            <div class="input-icon-group">

                                                <div class="icon">
                                                    <i class="fa-solid fa-phone"></i>
                                                </div>

                                                <input type="tel" id="phone" name="phone" required
                                                    autocomplete="new-password" placeholder="Mobile Number*">
                                            </div>
                                            <small class="phone-error text-danger"></small>

                                        </div>

                                    </div>

                                    <!-- SEND OTP -->
                                    <div class="col-4 col-sm-3">

                                        <button type="button" id="sendOtpBtn" class="btn-primary-custom send-otp w-100"
                                            onclick="sendOtp()">

                                            <span class="btn-text">Send OTP</span>

                                            <span class="btn-loader" style="display:none;">
                                                <i class="fa fa-spinner fa-spin"></i>
                                            </span>

                                        </button>

                                    </div>

                                </div>

                                <!-- OTP SECTION -->
                                <div id="otpSection" style="display:none;">

                                    <div class="row g-2 align-items-center mb-2">

                                        <!-- OTP INPUT -->
                                        <div class="col-8 col-sm-9">

                                            <div class="input-field form-item mb-0">

                                                <div class="input-icon-group">

                                                    <div class="icon">
                                                        <i class="fa-solid fa-key"></i>
                                                    </div>

                                                    <input type="text" maxlength="6" id="otp" name="otp"
                                                        placeholder="Enter OTP" autocomplete="one-time-code"
                                                        inputmode="numeric"
                                                        oninput="this.value=this.value.replace(/[^0-9]/g,'')">

                                                </div>

                                            </div>

                                        </div>

                                        <!-- VERIFY OTP -->
                                        <div class="col-4 col-sm-3">

                                            <button type="button" id="verifyOtpBtn" class="btn-primary-custom w-100"
                                                onclick="verifyOTP()">

                                                <span class="btn-text">Verify</span>

                                                <span class="btn-loader" style="display:none;">
                                                    <i class="fa fa-spinner fa-spin"></i>
                                                </span>

                                            </button>

                                        </div>

                                    </div>

                                    <!-- TIMER -->
                                    <small id="otpTimer" class="text-muted d-block mb-2">
                                        Resend OTP in 60s
                                    </small>

                                </div>

                                <?php
                                $states = \App\Models\State::all();
                                $cities = \App\Models\City::all();
                                ?>
                                {{-- <div class="form-group mb-2">                                    
                                    <div class="input-icon-group">
                                        <div class="icon"><i class="fa-solid fa-map"></i></div>
                                        <select id="state" name="state" required onchange="getCities(this)">
                                            <option value="">Select State* </option>
                                            @foreach ($states as $state)
                                                <option value="{{ $state->state }}" data-id="{{ $state->id }}">
                                                    {{ $state->state }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>


                                <div class="form-group mb-2">                            
                                    <div class="input-icon-group">
                                        <div class="icon"><i class="fa-solid fa-location-dot"></i></div>
                                        <select id="city" name="city" class="city" required>
                                            <option value="">Select City*</option>
                                        </select>
                                    </div>
                                </div> --}}


                                <div class="form-group mb-2">
                                    <div class="custom-select">
                                        @php $courses = \App\Models\Course::all(); @endphp
                                        <select id="course" name="discipline"
                                            onchange="updateFeeAmount(this); updateCourseInfo(this)">
                                            <option value="">--Select Programme--</option>
                                            @foreach ($courses as $course)
                                                <option value="{{ $course->short_name }}"
                                                    data-fullname="{{ $course->name }}"
                                                    data-tagline="with Dual Specializations"
                                                    data-specs="Finance, Marketing, HRM, Business Analytics, Strategy & Consulting Areas">
                                                    {{ $course->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="course-info-card" id="courseInfoCard">
                                        <div class="card-header-custom">
                                            <h4 class="text-white" id="courseFullName"></h4>
                                            <p id="courseTagline"></p>
                                        </div>
                                        <div class="card-body-specs" id="courseSpecs"></div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-start gap-2 mb-4">

                                    <input type="checkbox" id="apply_now_checkbox" name="checked"
                                        onchange="
                                            let btn = document.getElementById('submit-btn');
                                            btn.disabled = !this.checked;
                                            btn.classList.toggle('disabled', !this.checked);"
                                        style="margin-top:4px; width:16px; height:16px;">

                                    <label for="apply_now_checkbox"
                                        style="font-size:11px; line-height:1.5; cursor:pointer;">

                                        I hereby authorize SITASRM Institute of Management and Technology to contact me via
                                        Email, SMS and WhatsApp and I confirm that I have read and understood the <a
                                            href="{{ route('privacy-policy') }}" class="text-danger">Privacy Policy</a>
                                        and agree that this consent overrides my NDNC registration.

                                    </label>

                                </div>

                                <!-- SUBMIT -->
                                <div class="form-buttons">

                                    <button id="submit-btn" type="button" disabled
                                        class="btn btn-primary-custom saveApplication disabled"
                                        onclick="submitAdmission()">

                                        <span class="btn-text">
                                            Submit Application
                                        </span>

                                        <span class="btn-loader" style="display:none;">
                                            <i class="fa fa-spinner fa-spin"></i>
                                            Submitting...
                                        </span>

                                    </button>

                                </div>
                            </div>
                            {{-- <div class="form-step active">
                            </div> --}}

                            <!-- ================= STEP 2 ================= -->
                            {{-- <div class="form-step">
                                <div class="step-card">
                                    <h4 class="step-title">Verify OTP</h4>
                                    <p>Please enter the OTP sent to your registered mobile number and email.</p>
                                    <div class="input-field">
                                        <div class="input-icon-group">
                                            <div class="icon"><i class="fa-solid fa-key"></i></div>
                                            <input type="text" maxlength="6" required name="otp" id="otp"
                                                placeholder="Enter OTP" autocomplete="one-time-code" inputmode="numeric"
                                                oninput="this.value = this.value.replace(/[^0-9]/g,'')">
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center flex-wrap">
                                        <button type="button" class="btn-primary-custom" id="loginVerifyBtn"
                                            onclick="verifyOTP()">
                                            <span class="btn-text">Verify OTP</span>
                                            <span class="btn-loader" style="display:none;"><i
                                                    class="fa fa-spinner fa-spin"></i>
                                                Verifying...</span>
                                        </button>&nbsp;
                                        <button type="button" id="resendBtn"
                                            class="btn btn-primary-custom resend-btn disabled" disabled
                                            onclick="resendOTP()"><span class="btn-text">Resend OTP</span></button>
                                    </div>
                                    <div class="counter mb-2" id="otpTimer">Resend OTP in 60s</div>
                                    <div id="loginMessage2"></div>

                                    <div class="form-buttons" style="margin-top:12px;text-align:right">
                                        <span class="fw-bold" onclick="prev()" style="cursor:pointer;"><i
                                                class="fa fa-arrow-left" aria-hidden="true"></i>Back</span>

                                    </div>
                                </div>
                            </div> --}}

                            <!-- ================= STEP 3 ================= -->
                            {{-- <div class="form-step">
                                <div class="step-card">
                                    <h4 class="step-title">Application Details</h4>

                                    <div class="form-group mb-3">
                                        <label>Select State <span class="red-ast">*</span></label>
                                        <div class="input-icon-group">
                                            <div class="icon"><i class="fa-solid fa-map"></i></div>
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
                                            <div class="icon"><i class="fa-solid fa-location-dot"></i></div>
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
                                        <button id="submit-btn" type="button"
                                            class="btn btn-primary-custom saveApplication" onclick="submitAdmission()">
                                            <span class="btn-text">Submit Application</span>
                                            <span class="btn-loader" style="display:none;">
                                                <i class="fa fa-spinner fa-spin"></i> Submitting...
                                            </span>
                                        </button>
                                        <button type="button" id="reset-btn" onclick="resetForm()"
                                            style="float:right; margin-top:8px;" class="btn btn-secondary-custom p-3">
                                            <i class="fa-solid fa-rotate-left"></i> Reset
                                        </button>
                                    </div>
                                </div>
                            </div> --}}

                            <!-- ================= STEP 4 SUCCESS ================= -->
                            {{-- <div class="form-step">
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
                            </div> --}}
                        </form>
                    </div>
                </div>
            </div><!-- end registerSection -->
        </section>
    </div>


    <script>
        // =========================================================================
        // CONSTANTS & STATE
        // =========================================================================

        let step = 0;
        const steps = document.querySelectorAll(".form-step");
        const indicators = document.querySelectorAll(".step");

        // =========================================================================
        // OTP VERIFIED FLAG — ye track karta hai ki OTP verify hua ya nahi
        // =========================================================================
        let otpVerified = false;

        // =========================================================================
        // FEATURE 2 & 3: localStorage helpers
        // =========================================================================

        const LS_KEY_ID = 'admission_entry_id';
        const LS_KEY_STEP = 'admission_current_step';

        let currentLoginType = 'phone';

        function switchLoginTab(type) {
            currentLoginType = type;
            $('.login-tab').removeClass('active');
            if (type === 'phone') {
                $('.login-tab').eq(0).addClass('active');
                $('#phoneLoginBox').show();
                $('#emailLoginBox').hide();
            } else {
                $('.login-tab').eq(1).addClass('active');
                $('#phoneLoginBox').hide();
                $('#emailLoginBox').show();
            }
            $('#loginMessage').html('');
        }

        function lsSave(id, currentStep) {
            try {
                localStorage.setItem(LS_KEY_ID, id);
                localStorage.setItem(LS_KEY_STEP, currentStep);
            } catch (e) {}
        }

        function lsGetId() {
            try {
                return localStorage.getItem(LS_KEY_ID);
            } catch (e) {
                return null;
            }
        }

        function lsGetStep() {
            try {
                return parseInt(localStorage.getItem(LS_KEY_STEP)) || 0;
            } catch (e) {
                return 0;
            }
        }

        function lsClear() {
            try {
                localStorage.removeItem(LS_KEY_ID);
                localStorage.removeItem(LS_KEY_STEP);
            } catch (e) {}
        }

        // =========================================================================
        // FEATURE 3: Step sync
        // =========================================================================

        function syncStep(newStep) {
            let entryId = lsGetId();
            lsSave(entryId, newStep);
            if (entryId) {
                $.post("{{ route('update-current-step') }}", {
                    _token: "{{ csrf_token() }}",
                    entry_id: entryId,
                    current_step: newStep,
                });
            }
        }

        // =========================================================================
        // FEATURE 1 & 4: Name blur pe duplicate check
        // =========================================================================

        let _blurDebounce = null;

        function onNameBlur() {
            clearTimeout(_blurDebounce);
            _blurDebounce = setTimeout(function() {
                let name = $('#name').val().trim();
                let email = $('#email').val().trim();
                let phone = $('#phone').val().trim();
                if (!name) return;
                $.ajax({
                    url: "{{ route('check-duplicate-user') }}",
                    type: 'POST',
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    data: {
                        name,
                        email,
                        phone
                    },
                    success: function(res) {
                        if (res.status) {
                            if (res.is_duplicate) $('#duplicateWarning').slideDown();
                            else $('#duplicateWarning').hide();
                            if (res.id) lsSave(res.id, lsGetStep());
                        }
                    }
                });
            }, 600);
        }

        // =========================================================================
        // COURSE & FEE helpers
        // =========================================================================

        // function updateCourseInfo(sel) {
        //     const card = document.getElementById('courseInfoCard');
        //     const option = sel.options[sel.selectedIndex];
        //     if (!sel.value) {
        //         card.classList.remove('visible');
        //         return;
        //     }
        //     const fullName = option.getAttribute('data-fullname') || option.text;
        //     const tagline = option.getAttribute('data-tagline') || '';
        //     const specsRaw = option.getAttribute('data-specs') || '';
        //     document.getElementById('courseFullName').textContent = fullName;
        //     document.getElementById('courseTagline').textContent = tagline;
        //     const specsHtml = specsRaw ?
        //         specsRaw.split(',').map(s => `<span class="spec-tag">${s.trim()}</span>`).join('') :
        //         '';
        //     document.getElementById('courseSpecs').innerHTML = specsHtml;
        //     card.classList.add('visible');
        // }

        function updateFeeAmount(self) {
            let value = self.value;
            if (value == '') return;
            fetch(`{{ route('get-fee-for-course') }}?course_id=${value}`)
                .then(r => r.json())
                .then(data => {
                    if (data.status == true) {
                        document.getElementById('fees_amount') &&
                            (document.getElementById('fees_amount').innerText = data.fees_amount);
                    }
                })
                .catch(err => console.error('Fee fetch error:', err));
        }

        // =========================================================================
        // OTP TIMER (Register form)
        // =========================================================================

        let otpTimerInterval;

        function startOtpTimer() {
            let timeLeft = 60;
            const timerEl = document.getElementById("otpTimer");
            const resendBtn = document.getElementById("resendBtn");
            if (resendBtn) {
                resendBtn.disabled = true;
                resendBtn.classList.add("disabled");
            }
            if (timerEl) timerEl.innerText = `Resend OTP in ${timeLeft}s`;
            otpTimerInterval = setInterval(() => {
                timeLeft--;
                if (timerEl) timerEl.innerText = `Resend OTP in ${timeLeft}s`;
                if (timeLeft <= 0) {
                    clearInterval(otpTimerInterval);
                    if (timerEl) timerEl.innerText = "You can resend OTP now";
                    if (resendBtn) {
                        resendBtn.disabled = false;
                        resendBtn.classList.remove("disabled");
                    }
                }
            }, 1000);
        }

        // =========================================================================
        // STEP NAVIGATION
        // =========================================================================

        function showStep(i) {
            steps.forEach(s => s.classList.remove("active"));
            steps[i].classList.add("active");
            indicators.forEach(s => s.classList.remove("active"));
            if (indicators[i]) indicators[i].classList.add("active");
        }

        function next() {
            if (step == 5) {
                step++;
                showStep(step);
                syncStep(step);
                scrollTopPage();
            } else {
                if (validateStep()) {
                    step++;
                    showStep(step);
                    syncStep(step);
                    scrollTopPage();
                }
            }
            if (step === 1) startOtpTimer();
        }

        function prev() {
            step--;
            showStep(step);
            syncStep(step);
            scrollTopPage();
        }

        function scrollTopPage() {
            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        }

        // =========================================================================
        // FILE SIZE VALIDATION
        // =========================================================================

        function validateFileSize(input, textId) {
            let maxSize = 2 * 1024 * 1024;
            if (input.files.length === 0) return;
            for (let i = 0; i < input.files.length; i++) {
                if (input.files[i].size > maxSize) {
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
            for (let i = 0; i < files.length; i++) names.push(files[i].name);
            document.getElementById(textId).innerText = names.join(', ');
        }

        // =========================================================================
        // FORM VALIDATION
        // =========================================================================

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
            if (!isValid && firstInvalid) firstInvalid.focus();
            return isValid;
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

        // =========================================================================
        // SEND OTP — Step 1
        // Lock karo: state/city/course/submit sirf OTP verify ke baad enable honge
        // =========================================================================

        function lockFormFields(lock) {
            // State, city, course, submit button — OTP verify se pehle disabled
            // $('#state, #city, #course').prop('disabled', lock);
            $('#course').prop('disabled', lock);
            // $('#submit-btn').prop('disabled', lock).toggleClass('disabled', lock);
            if (lock) {
                $('#apply_now_checkbox').prop('disabled', true);
            } else {
                $('#apply_now_checkbox').prop('disabled', false);
            }
        }

        // Page load pe lock karo
        $(document).ready(function() {
            lockFormFields(true);
        });

        function sendOtp(resend = false) {

            let name = $("#name").val().trim();
            let email = $("#email").val().trim();
            let phone = $("#phone").val().trim();

            // Validations
            if (!name) {
                $('.name-error').text('This field is required');
                return;
            } else {
                $('.name-error').text('');
            }

            if (!email) {
                $('.email-error').text('This field is required');
                return;
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                $('.email-error').text('Invalid email address');
                return;
            } else {
                $('.email-error').text('');
            }

            if (!phone) {
                $('.phone-error').text('This field is required');
                return;
            } else if (phone.length < 10) {
                $('.phone-error').text('Invalid Phone Number');
                return;
            } else if (!/^[7-9]/.test(phone)) {
                $('.phone-error').text('Phone number must start with 7, 8, or 9');
                return;
            } else {
                $('.phone-error').text('');
            }

            let btn = $("#sendOtpBtn");
            btn.prop("disabled", true);
            btn.find(".btn-text").hide();
            btn.find(".btn-loader").show();

            $.ajax({
                url: "{{ route('send-apply-otp-new') }}",
                type: 'POST',
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                data: {
                    name,
                    email,
                    phone,
                    resend
                },
                success: function(response) {
                    btn.prop("disabled", false);
                    btn.find(".btn-text").show();
                    btn.find(".btn-loader").hide();

                    if (response.is_duplicate == true) {
                        $('.error-message').text(response.message);
                        $('.form-item').addClass('form-error');
                        return;
                    } else {
                        $('.form-item').removeClass('form-error');
                    }

                    if (response.status) {
                        if (response.entry_id) lsSave(response.entry_id, 1);

                        $("#otpMessage").html(`
                    <div class="alert-success-custom alert-box">
                        <span>OTP sent successfully to your email and mobile number.</span>
                        <span class="alert-close" onclick="closeAlert(this)">
                            <i class="fa-solid fa-xmark"></i>
                        </span>
                    </div>`);

                        setTimeout(function() {
                            let alertBox = $("#otpMessage .alert-box");
                            if (alertBox.length) alertBox.fadeOut(300, function() {
                                $(this).remove();
                            });
                        }, 3000);

                        // OTP section show karo, timer start karo
                        $("#otpSection").slideDown();
                        startOtpTimer();

                        // Fields abhi bhi locked rahenge — sirf verify ke baad unlock
                        lockFormFields(true);

                        // OTP field pe focus
                        setTimeout(() => $('#otp').focus(), 400);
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

        function resendOTP() {
            let btn = $("#resendBtn");
            btn.prop("disabled", true).addClass("disabled");
            sendOtp(true);
            startOtpTimer();
        }

        // =========================================================================
        // VERIFY OTP — FIX: sahi button ID, otpVerified flag set karo, fields unlock
        // =========================================================================

        function verifyOTP() {
            let otp = $('#otp').val().trim();
            let name = $("#name").val().trim();
            let email = $("#email").val().trim();
            let phone = $("#phone").val().trim();

            if (!otp) {
                $("#otpMessage").html(`
            <div class="alert-danger-custom alert-box">
                <span>Please enter OTP.</span>
                <span class="alert-close" onclick="closeAlert(this)">
                    <i class="fa-solid fa-xmark"></i>
                </span>
            </div>`);
                return;
            }

            // FIX: sahi ID — verifyOtpBtn (pehle galat tha: verify-otp-btn)
            let btn = $("#verifyOtpBtn");
            btn.prop("disabled", true);
            btn.find(".btn-text").hide();
            btn.find(".btn-loader").show();

            $.ajax({
                url: "{{ route('verify-apply-otp-new') }}",
                type: 'POST',
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                data: {
                    otp,
                    name,
                    email,
                    phone
                },
                success: function(response) {
                    btn.prop("disabled", false);
                    btn.find(".btn-text").show();
                    btn.find(".btn-loader").hide();

                    if (response.status) {
                        if (response.entry_id) lsSave(response.entry_id, 2);

                        // ✅ OTP verified flag set karo
                        otpVerified = true;

                        // ✅ Fields unlock karo
                        lockFormFields(false);

                        // Checkbox pe focus (user ko guide karo)
                        // setTimeout(() => {
                        //     $('#state').focus();
                        //     // Smooth scroll to fields
                        //     $('html, body').animate({
                        //         scrollTop: $('#state').offset().top - 100
                        //     }, 400);
                        // }, 200);

                        // OTP section hide, success message
                        $("#otpSection").slideUp();
                        // Send OTP button ko "Verified" dikha do
                        $("#sendOtpBtn")
                            .prop("disabled", true)
                            .html(
                                '<i class="fa-solid fa-circle-check" style="color:#fff"></i> <span style="color:#fff">OTP Verified</span>'
                            );

                        $("#otpMessage").html(`
                    <div class="alert-success-custom alert-box">
                        <span>OTP Verified Successfully. Please fill in course details below.</span>
                        <span class="alert-close" onclick="closeAlert(this)">
                            <i class="fa-solid fa-xmark"></i>
                        </span>
                    </div>`);

                        setTimeout(function() {
                            let alertBox = $("#otpMessage .alert-box");
                            if (alertBox.length) alertBox.fadeOut(300, function() {
                                $(this).remove();
                            });
                        }, 4000);

                    } else {
                        // Wrong OTP
                        $("#otpMessage").html(`
                    <div class="alert-danger-custom alert-box">
                        <span>${response.message || 'Invalid OTP. Please try again.'}</span>
                        <span class="alert-close" onclick="closeAlert(this)">
                            <i class="fa-solid fa-xmark"></i>
                        </span>
                    </div>`);

                        setTimeout(function() {
                            let alertBox = $("#otpMessage .alert-box");
                            if (alertBox.length) alertBox.fadeOut(300, function() {
                                $(this).remove();
                            });
                        }, 3000);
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

        // =========================================================================
        // SUBMIT ADMISSION — FIX: OTP verify check + auto-login flow sahi hai
        // =========================================================================

        function submitAdmission() {

            // =========================================
            // OTP VERIFIED CHECK
            // =========================================

            if (!otpVerified) {

                $("#otpMessage").html(`

                    <div class="alert-danger-custom alert-box">

                        <span>
                            Please verify your OTP first before submitting the application.
                        </span>

                        <span class="alert-close" onclick="closeAlert(this)">
                            <i class="fa-solid fa-xmark"></i>
                        </span>

                    </div>

                `);

                $('html, body').animate({
                    scrollTop: $('#otpSection').offset().top - 100
                }, 400);

                return;
            }

            // =========================================
            // FORM DATA
            // =========================================

            let form = document.getElementById("admissionForm");

            let formData = new FormData(form);

            if (!validateStep()) return;

            // =========================================
            // BUTTON LOADING
            // =========================================

            let btn = $("#submit-btn");

            btn.prop("disabled", true);

            btn.find(".btn-text").hide();

            btn.find(".btn-loader").show();

            // =========================================
            // SUBMIT APPLICATION
            // =========================================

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

                    btn.prop("disabled", false);

                    btn.find(".btn-text").show();

                    btn.find(".btn-loader").hide();

                    // =========================================
                    // APPLICATION SUCCESS
                    // =========================================

                    if (res.status) {

                        lsSave(res.id, 3);

                        $("#lead_id").val(res.id);

                        // SUCCESS MESSAGE
                        $("#otpMessage").html(`

                            <div class="alert-success-custom alert-box">

                                <span>
                                    Application submitted successfully.
                                    Redirecting to secure payment gateway...
                                </span>

                                <span class="alert-close"
                                    onclick="closeAlert(this)">

                                    <i class="fa-solid fa-xmark"></i>

                                </span>

                            </div>

                        `);

                        // =========================================
                        // PAYMENT INITIATE
                        // =========================================

                        $.ajax({

                            url: "{{ route('phonepe.payment') }}",

                            type: "POST",

                            headers: {
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            },

                            data: {
                                application_id: res.id
                            },

                            success: function(paymentRes) {

                                // PAYMENT SUCCESS
                                if (paymentRes.status) {

                                    // REDIRECT TO PHONEPE
                                    window.location.href = paymentRes.payment_url;

                                } else {

                                    $("#otpMessage").html(`

                                        <div class="alert-danger-custom alert-box">

                                            <span>
                                                ${paymentRes.message || 'Payment initiation failed'}
                                            </span>

                                            <span class="alert-close"
                                                onclick="closeAlert(this)">
                                                <i class="fa-solid fa-xmark"></i>
                                            </span>

                                        </div>

                                    `);

                                }

                            },

                            error: function() {

                                $("#otpMessage").html(`

                                    <div class="alert-danger-custom alert-box">
                                        <span>
                                            Unable to initiate payment.
                                            Please try again.
                                        </span>
                                        <span class="alert-close"
                                            onclick="closeAlert(this)">

                                            <i class="fa-solid fa-xmark"></i>
                                        </span>
                                    </div>

                                `);
                            }

                        });

                    } else {

                        $("#otpMessage").html(`

                    <div class="alert-danger-custom alert-box">

                        <span>
                            ${res.message || 'Something went wrong'}
                        </span>

                        <span class="alert-close"
                            onclick="closeAlert(this)">

                            <i class="fa-solid fa-xmark"></i>

                        </span>

                    </div>

                `);

                    }

                },

                error: function() {

                    btn.prop("disabled", false);

                    btn.find(".btn-text").show();

                    btn.find(".btn-loader").hide();

                    $("#otpMessage").html(`

                <div class="alert-danger-custom alert-box">

                    <span>
                        Something went wrong. Please try again.
                    </span>

                    <span class="alert-close"
                        onclick="closeAlert(this)">

                        <i class="fa-solid fa-xmark"></i>

                    </span>

                </div>

            `);

                }

            });

        }

        // =========================================================================
        // MISC HELPERS
        // =========================================================================

        function closeAlert(el) {
            $(el).closest('.alert-box').fadeOut(200, function() {
                $(this).remove();
            });
        }

        function reload() {
            document.getElementById("admissionForm").reset();
            step = 0;
            otpVerified = false;
            showStep(step);
            $(".error-msg").remove();
            $(".input-error").removeClass("input-error");
            $("#otpMessage").html("");
            lockFormFields(true);
            // Send OTP button reset
            $("#sendOtpBtn")
                .prop("disabled", false)
                .html(
                    '<span class="btn-text">Send OTP</span><span class="btn-loader" style="display:none;"><i class="fa fa-spinner fa-spin"></i></span>'
                );
            lsClear();
        }

        function resetForm() {
            if (!confirm('Are you sure you want to reset? All entered data will be cleared.')) return;
            let btn = $('#reset-btn');
            btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Resetting...');
            $.ajax({
                url: "{{ route('reset-apply-session') }}",
                type: 'POST',
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                complete: function() {
                    lsClear();
                    document.getElementById('admissionForm').reset();
                    clearInterval(otpTimerInterval);
                    otpVerified = false;
                    step = 0;
                    showStep(step);
                    scrollTopPage();
                    $(".error-msg").remove();
                    $(".input-error").removeClass("input-error");
                    $("#otpMessage").html("");
                    $("#duplicateWarning").hide();
                    $("#courseInfoCard").removeClass("visible");
                    $("#otpSection").hide();
                    lockFormFields(true);
                    $('#apply_now_checkbox').prop('checked', false);
                    $("#sendOtpBtn")
                        .prop("disabled", false)
                        .html(
                            '<span class="btn-text">Send OTP</span><span class="btn-loader" style="display:none;"><i class="fa fa-spinner fa-spin"></i></span>'
                        );
                    btn.prop('disabled', false).html('<i class="fa-solid fa-rotate-left"></i> Reset');
                }
            });
        }

        function checkEmail(self) {
            let email = self.value;
            if (email === '') return;
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                alert('Please enter a valid email address');
                self.value = '';
                self.focus();
            }
        }

        function generatePreview() {
            $("#preview_name").val($("#name").val());
            $("#preview_email").val($("#email").val());
            $("#preview_phone").val($("#phone").val());
            // $("#preview_state").val($("#state option:selected").text().trim());
            // $("#preview_city").val($("#city option:selected").text().trim());
            $("#preview_course").val($("#course option:selected").text().trim());
        }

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

        // =========================================================================
        // LOGIN FLOW
        // =========================================================================

        let loginOtpTimerInterval;

        function loginSendOtp() {
            let identity = currentLoginType === 'phone' ?
                $('#loginPhone').val().trim() :
                $('#loginEmail').val().trim();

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
                    type: currentLoginType,
                    identity
                },
                success: function(response) {
                    $('#loginEmailDisplay').text(identity);
                    btn.prop('disabled', false);
                    btn.find('.btn-text').show();
                    btn.find('.btn-loader').hide();
                    if (response.status) {
                        $('#loginEmailStep').hide();
                        $('#loginOtpStep').addClass('active').show();
                        loginStartOtpTimer();
                    } else {
                        $('#loginMessage').html(`
                    <div class="alert-danger-custom alert-box" style="margin-top:10px;">
                        <span>${response.message}</span>
                    </div>`);
                    }
                },
                error: function() {
                    btn.prop('disabled', false);
                    btn.find('.btn-text').show();
                    btn.find('.btn-loader').hide();
                    $('#loginMessage').html(`
                <div class="alert-danger-custom alert-box" style="margin-top:10px;">
                    <span>Something went wrong.</span>
                </div>`);
                }
            });
        }

        function loginStartOtpTimer() {
            let timeLeft = 60;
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
            let identity = currentLoginType === 'phone' ?
                $('#loginPhone').val().trim() :
                $('#loginEmail').val().trim();

            if (otp.length < 4) {
                $('#loginMessage2').html(`
            <div class="alert-danger-custom alert-box" style="margin-top:10px;">
                <span>Please enter a valid OTP.</span>
                <span class="alert-close" onclick="closeAlert(this)">
                    <i class="fa-solid fa-xmark"></i>
                </span>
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
                    type: currentLoginType,
                    identity,
                    otp
                },
                success: function(response) {
                    btn.prop('disabled', false);
                    btn.find('.btn-text').show();
                    btn.find('.btn-loader').hide();
                    if (response.status) {
                        clearInterval(loginOtpTimerInterval);
                        $('#loginFormWrapper').hide();
                        $('#tabLogin').text('View Details');
                        $('#loginWelcome').addClass('active').show();
                        setTimeout(() => {
                            window.location.reload();
                        }, 100);
                    } else {
                        $('#loginMessage2').html(`
                    <div class="alert-danger-custom alert-box" style="margin-top:10px;">
                        <span>${response.message || 'Invalid OTP. Please try again.'}</span>
                        <span class="alert-close" onclick="closeAlert(this)">
                            <i class="fa-solid fa-xmark"></i>
                        </span>
                    </div>`);
                    }
                },
                error: function() {
                    btn.prop('disabled', false);
                    btn.find('.btn-text').show();
                    btn.find('.btn-loader').hide();
                    $('#loginMessage2').html(`
                <div class="alert-danger-custom alert-box" style="margin-top:10px;">
                    <span>Something went wrong. Please try again.</span>
                    <span class="alert-close" onclick="closeAlert(this)">
                        <i class="fa-solid fa-xmark"></i>
                    </span>
                </div>`);
                }
            });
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

        // =========================================================================
        // DASHBOARD FILL HELPER
        // =========================================================================

        function fillDashboard(response) {
            let e = response.entry || {};
            $('#loginUserName').text(e.username || response.name || 'User');
            $('#loginUserEmail').text(e.email || '');
            $('#d_name').text(e.username || '—');
            $('#d_email').text(e.email || '—');
            $('#d_mobile').text(e.mobile_number || '—');
            $('#d_state').text(e.state || '—');
            $('#d_city').text(e.city || '—');
            $('#d_discipline').text(e.discipline || '—');
            let statusVal = parseInt(e.status);
            let statusText = statusVal === 1 ? 'Approved' : statusVal === 0 ? 'Under Review' : '—';
            $('#d_status').html(`<span class="pay-badge ${statusVal === 1 ? 'success' : 'pending'}">${statusText}</span>`);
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
            let payStatus = (e.payment_status || 'pending').toLowerCase();
            let payBadgeClass = {
                success: 'success',
                completed: 'completed',
                pending: 'pending',
                failed: 'failed'
            } [payStatus] || 'pending';
            $('#d_payment_status').html(`<span class="pay-badge ${payBadgeClass}">${e.payment_status || 'Pending'}</span>`);
            $('#d_fees_amount').text(e.fees_amount ? '₹ ' + parseFloat(e.fees_amount).toLocaleString('en-IN') : '—');
          
            $('#appStatusBanner').hide();
            if (payStatus === 'success' || payStatus === 'completed') {

                $('#d_transaction_id').text(e.transaction_id);
                $('#appStatusBanner').show();
                $('#appStatusBanner').removeClass('pending-pay').addClass('submitted');
                $('#appStatusTitle').text('Application Submitted & Payment Received');
                $('#appStatusSub').text('Your application is under review. Our team will contact you soon.');
                $('#payNowWrapper').hide();
                $('#downloadinvoiceWrapper').show();

                $('#docUploadSection').show();
            } else {

                $('#d_transaction_id').text('—');
                $('#appStatusBanner').show();
                $('#appStatusBanner').removeClass('submitted').addClass('pending-pay');
                $('#appStatusTitle').html('Payment Pending');
                $('#appStatusSub').text('Your application is saved but payment is not completed yet.');
                $('#payNowBtn').data('application-id', e.id || '');
                $('#downloadBtn').data('application-id', e.id || '');
                $('#payNowWrapper').show();
                $('#downloadinvoiceWrapper').hide();

                $('#docUploadSection').hide();
            }
            buildDocsList(e);
        }

        // =========================================================================
        // FEATURE 5: Documents list + upload section builder
        // =========================================================================

        function buildDocsList(e) {
            handleDocumentRow({
                key: 'academic_docs',
                value: e.academic_docs,
                rowId: '#row_academic_docs',
                btnId: '#ul_btn_academic',
                multiple: true
            });
            handleDocumentRow({
                key: 'id_proof',
                value: e.id_proof,
                rowId: '#row_id_proof',
                btnId: '#ul_btn_id'
            });
            handleDocumentRow({
                key: 'exam_score',
                value: e.exam_score,
                rowId: '#row_exam_score',
                btnId: '#ul_btn_exam'
            });
            handleDocumentRow({
                key: 'photo',
                value: e.photo,
                rowId: '#row_photo',
                btnId: '#ul_btn_photo'
            });
            handleDocumentRow({
                key: 'signature',
                value: e.signature,
                rowId: '#row_signature',
                btnId: '#ul_btn_sig'
            });
        }

        function handleDocumentRow({
            key,
            value,
            rowId,
            btnId,
            multiple = false
        }) {
            let row = $(rowId);
            let btn = $(btnId);
            row.find('.uploaded-box').remove();
            if (multiple) {
                if (value) {
                    let files = [];
                    try {
                        files = JSON.parse(value);
                    } catch (err) {
                        files = [value];
                    }
                    if (!Array.isArray(files)) files = [value];
                    btn.html('<i class="fa-solid fa-circle-check"></i> Uploaded');
                    btn.prop('disabled', true).css({
                        background: '#16a34a',
                        cursor: 'not-allowed',
                        opacity: '1'
                    });
                    let fileLinks = '';
                    files.forEach((filePath, index) => {
                        if (!filePath) return;
                        fileLinks += `
                    <a href="/${filePath}" target="_blank" style="display:inline-flex;align-items:center;gap:6px;margin-top:8px;margin-right:8px;padding:6px 12px;border-radius:8px;background:#eff6ff;color:#1d4ed8;font-size:13px;text-decoration:none;font-weight:600;">
                        <i class="fa-solid fa-eye"></i> View ${index + 1}
                    </a>`;
                    });
                    row.find('.doc-info').append(`
                <div class="uploaded-box">
                    <div style="color:#16a34a;font-size:13px;font-weight:700;margin-top:10px;">
                        <i class="fa-solid fa-circle-check"></i> ${files.length} File(s) Uploaded
                    </div>
                    <div class="uploaded-links">${fileLinks}</div>
                </div>`);
                }
            } else {
                if (value) {
                    btn.html('<i class="fa-solid fa-circle-check"></i> Uploaded');
                    btn.prop('disabled', true).css({
                        background: '#16a34a',
                        cursor: 'not-allowed',
                        opacity: '1'
                    });
                    row.find('.doc-info').append(`
                <div class="uploaded-box">
                    <div style="color:#16a34a;font-size:13px;font-weight:700;margin-top:10px;">
                        <i class="fa-solid fa-circle-check"></i> File Uploaded
                    </div>
                    <a href="/${value}" target="_blank" style="display:inline-flex;align-items:center;gap:6px;margin-top:8px;padding:6px 12px;border-radius:8px;background:#eff6ff;color:#1d4ed8;font-size:13px;text-decoration:none;font-weight:600;">
                        <i class="fa-solid fa-eye"></i> View File
                    </a>
                </div>`);
                }
            }
        }

        function markFileSelected(input, rowId, btnId) {
            if (input.files.length > 0) {
                let names = Array.from(input.files).map(f => f.name).join(', ');
                $('#' + btnId).addClass('uploaded').html('<i class="fa-solid fa-check"></i> ' + (input.files.length > 1 ?
                    input.files.length + ' files' : names.substring(0, 20)));
            }
        }

        function saveDocuments() {
            let formData = new FormData(document.getElementById('docUploadForm'));
            let hasFile = false;
            document.querySelectorAll('#docUploadForm input[type="file"]').forEach(function(el) {
                if (el.files.length > 0) hasFile = true;
            });
            if (!hasFile) {
                $('#docUploadMsg').html(`<div class="alert-danger-custom alert-box">
            <span>Please select at least one file to upload.</span>
            <span class="alert-close" onclick="closeAlert(this)"><i class="fa-solid fa-xmark"></i></span>
        </div>`);
                return;
            }
            let btn = $('#saveDocsBtn');
            btn.prop('disabled', true);
            btn.find('.btn-text').hide();
            btn.find('.btn-loader').show();
            $.ajax({
                url: "{{ route('upload-documents-after-login') }}",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                success: function(res) {
                    btn.prop('disabled', false);
                    btn.find('.btn-text').show();
                    btn.find('.btn-loader').hide();
                    if (res.status) {
                        $('#docUploadMsg').html(`<div class="alert-success-custom alert-box">
                    <span>${res.message}</span>
                    <span class="alert-close" onclick="closeAlert(this)"><i class="fa-solid fa-xmark"></i></span>
                </div>`);
                        fillDashboard({
                            entry: res.application,
                            name: res.application.username
                        });
                    } else {
                        $('#docUploadMsg').html(`<div class="alert-danger-custom alert-box">
                    <span>${res.message || 'Upload failed.'}</span>
                    <span class="alert-close" onclick="closeAlert(this)"><i class="fa-solid fa-xmark"></i></span>
                </div>`);
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false);
                    btn.find('.btn-text').show();
                    btn.find('.btn-loader').hide();
                    let msg = xhr.responseJSON?.message || 'Something went wrong.';
                    $('#docUploadMsg').html(`<div class="alert-danger-custom alert-box">
                <span>${msg}</span>
                <span class="alert-close" onclick="closeAlert(this)"><i class="fa-solid fa-xmark"></i></span>
            </div>`);
                }
            });
        }

        // =========================================================================
        // FEATURE 6: Payment
        // =========================================================================

        function initiatePayment() {
            let btn = $('#payNowBtn');
            btn.prop('disabled', true);
            btn.find('.btn-text').hide();
            btn.find('.btn-loader').show();
            $.ajax({
                url: "{{ route('phonepe.payment') }}",
                type: 'POST',
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                data: {
                    application_id: $('#payNowBtn').data('application-id') || ''
                },
                success: function(res) {
                    if (res.status && res.payment_url) {
                        window.location.href = res.payment_url;
                    } else {
                        btn.prop('disabled', false);
                        btn.find('.btn-text').show();
                        btn.find('.btn-loader').hide();
                        alert(res.message || 'Payment initiation failed. Please try again.');
                    }
                },
                error: function() {
                    btn.prop('disabled', false);
                    btn.find('.btn-text').show();
                    btn.find('.btn-loader').hide();
                    alert('Something went wrong. Please try again.');
                }
            });
        }

        function downloadInvoice() {
            let applicationId = $('#downloadBtn').data('application-id');
            window.location.href = "/download-invoice?application_id=" + applicationId;
        }

        function getCities(self) {
            let state = self.value;
            if (!state) return;
            $.ajax({
                url: "{{ route('get-cities') }}",
                type: 'GET',
                data: {
                    state
                },
                success: function(res) {
                    if (res.status) {
                        let options = '<option value="">Select City</option>';
                        res.cities.forEach(function(city) {
                            options += `<option value="${city.city}">${city.city}</option>`;
                        });
                        $('#city').html(options);
                    }
                }
            });
        }
    </script>
    <script>
        // ====== RETRY PAYMENT LOGIC ======
        $(document).ready(function() {

            @if (session('payment_success'))
                switchTab('login');
                // Scroll to top taaki banner dikhe
                setTimeout(function() {
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                }, 200);
            @endif

            @if (session('payment_failed'))
                switchTab('login');
            @endif

            // @if (session('otp_verified'))
            //     alert('hii')
            //     $("#name").val("{{ session('verified_name') }}");
            //     $("#email").val("{{ session('verified_email') }}");
            //     $("#phone").val("{{ session('verified_phone') }}");
            //     step = 2;
            //     showStep(step);
            //     scrollTopPage();
            // @endif

            @if (session('retry'))
                var retryEmail = "{{ session('retry_email') }}";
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
                                // prefillForRetry(app);

                                step = 3;
                                generatePreview();
                                showStep(step);
                                scrollTopPage();

                                $("#otpMessage").html(`
                                    <div class="alert-danger-custom alert-box">
                                        <span>⚠️ Your Payment Failed. Please review and retry.</span>
                                        <span class="alert-close" onclick="closeAlert(this)">
                                            <i class="fa-solid fa-xmark"></i>
                                        </span>
                                    </div>`);

                                $.post("{{ route('clear-retry-session') }}", {
                                    _token: "{{ csrf_token() }}"
                                });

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
            console.log('App : ', app);
            $("#name").val(app.username);
            $("#email").val(app.email);
            $("#phone").val(app.mobile_number);
            // $("#state").val(app.state).trigger('change');

            setTimeout(() => {
                $("#city").val(app.city);
            }, 500);
            $("#course").val(app.discipline).trigger('change');

            window._retryApplicationId = app.id;
        }
    </script>


    {{-- ===== SESSION-BASED AUTO DASHBOARD FILL ===== --}}
    @if (session('applicant_logged_in'))
        <script>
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


    {{-- ===== FEATURE 2 & 3: LocalStorage se resume karo ===== --}}
    @if (!session('applicant_logged_in'))
        <script>
            $(document).ready(function() {
                var savedId = lsGetId();
                var savedStep = lsGetStep();

                // Sirf tab resume karo jab koi step progress ho aur step 4 (success) na ho
                if (savedId && savedStep > 0 && savedStep < 3) {
                    // User ne pehle kuch fill kiya tha — usi step se start karo
                    step = 1;
                    showStep(step);

                    // Note: Name/email/phone fields blank honge (browser refresh ke baad)
                    // Isliye sirf step show karo, data user ko refill karna hoga
                    // (Alternatively: session se data fill karo — but that requires login)
                }
            });
        </script>
    @endif

@endsection

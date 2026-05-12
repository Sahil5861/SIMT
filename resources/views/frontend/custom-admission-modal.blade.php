<!-- =========================
ADMISSION POPUP MODAL
========================= -->
<style>
    /* =========================
       MODAL
    ========================= */

    .custom-admission-modal {

        position: fixed;

        inset: 0;

        z-index: 99999;

        display: flex;

        align-items: center;

        justify-content: center;

        padding: 20px;

    }

    .custom-admission-overlay {

        position: absolute;

        inset: 0;

        background: rgba(0, 0, 0, 0.65);

        backdrop-filter: blur(3px);

    }

    /* =========================
       BOX
    ========================= */

    .custom-admission-box {

        position: relative;

        max-height: 100vh;
        overflow: auto;

        width: 100%;

        max-width: 700px;

        background: #ffffff;

        border-radius: 10px;

        padding: 16px 40px;

        z-index: 2;

        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);

        animation: popupFade .4s ease;

    }

    @keyframes popupFade {

        from {
            opacity: 0;
            transform: translateY(20px) scale(.96);
        }

        to {
            opacity: 1;
            transform: none;
        }

    }

    /* =========================
       CLOSE
    ========================= */

    .popup-close-btn {
        position: absolute;
        top: 8px;
        right: 8px;
        width: 24px;
        height: 24;
        border: none;
        border-radius: 50%;
        /* background: #f5f5f5; */
        font-size: 20px;
        color: #555;
        cursor: pointer;
        transition: .3s;
        background: transparent;
        font-size: 16px !important;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .popup-close-btn:hover {

        background: #e9e9e9;

    }

    /* =========================
       HEADER
    ========================= */

    .popup-header {

        text-align: center;

        margin-bottom: 30px;

    }

    .popup-header h2 {

        font-size: 42px;

        font-weight: 800;

        color: #102c67;

        margin-bottom: 8px;

    }

    .popup-header p {

        font-size: 22px;

        color: #777;

        margin: 0;

    }

    /* =========================
       INPUT GROUP
    ========================= */

    .popup-input-group {

        display: flex;

        align-items: center;

        border: 1px solid #e2e2e2;

        border-radius: 14px;

        overflow: hidden;

        margin-bottom: 8px;

        background: #fff;

    }

    .popup-icon {

        width: 70px;

        min-width: 70px;

        display: flex;

        align-items: center;

        justify-content: center;

        color: #d90429;

        font-size: 20px;

        border-right: 1px solid #ececec;

    }

    .popup-input-group input,
    .popup-input-group select {

        width: 100%;

        border: none;

        outline: none;

        height: 50px;

        padding: 0 18px;

        font-size: 18px;

        background: transparent;

        color: #333;

    }

    /* =========================
       OTP BTN
    ========================= */

    .popup-otp-btn {

        width: 100%;

        height: 50px;

        border: none;

        border-radius: 14px;

        background: var(--e-global-color-accent);

        color: #fff;

        font-size: 17px;

        font-weight: 700;

        cursor: pointer;

        transition: .3s;

    }

    .popup-otp-btn:hover {

        transform: translateY(-2px);

    }

    /* =========================
       CHECKBOX
    ========================= */

    .popup-checkbox-wrap {

        display: flex;

        align-items: flex-start;

        gap: 12px;

        margin-top: 10px;

        margin-bottom: 24px;

    }

    .popup-checkbox-wrap input {

        margin-top: 4px;

    }

    .popup-checkbox-wrap label {

        font-size: 14px;

        line-height: 1.2;

        color: #444;

    }

    .popup-checkbox-wrap a {

        color: #d90429;

        font-weight: 700;

        text-decoration: none;

    }

    /* =========================
       SUBMIT BTN
    ========================= */

    .popup-submit-btn {

        width: 100%;

        border: none;

        height: 50px;

        border-radius: 14px;

        background: var(--e-global-color-accent);

        color: #fff;

        font-size: 22px;

        font-weight: 700;

        letter-spacing: .5px;

        cursor: pointer;

        transition: .3s;

    }

    .popup-submit-btn.disabled {
        cursor: not-allowed;
        outline: 1px solid var(--e-global-color-accent);
        background: #fff;
        color: #d90429;
    }

    .popup-submit-btn.disabled:hover {
        background: #fff !important;
        color: var(--e-global-color-accent) !important;
    }



    .popup-submit-btn:hover {

        transform: translateY(-2px);

    }

    /* =========================
       MOBILE
    ========================= */

    @media(max-width:768px) {

        .custom-admission-box {

            padding: 6px;

            border-radius: 8px;

        }

        .popup-header {
            margin-bottom: 0;
        }

        .popup-header h2 {

            font-size: 20px;

        }

        .popup-header p {

            font-size: 17px;

        }

        .popup-input-group input,
        .popup-input-group select {

            height: 54px;

            font-size: 15px;

        }

        .popup-icon {

            width: 54px;
            min-width: 54px;

            font-size: 17px;

        }

        .popup-otp-btn {

            height: 54px;

            font-size: 9px !important;

        }

        .popup-submit-btn {

            height: 58px;

            font-size: 16px;

        }

        .popup-checkbox-wrap label {

            font-size: 11px;

            line-height: 1.6;

        }

    }
</style>

<div class="custom-admission-modal" id="admissionPopup">

    <div class="custom-admission-overlay"></div>

    <div class="custom-admission-box">

        <!-- CLOSE -->
        <button class="popup-close-btn" onclick="closeAdmissionPopup()">
            &times;
        </button>

        <!-- HEADER -->
        <div class="popup-header">

            <h2>ADMISSIONS 2026–27</h2>

            <p class="popup-sub-text">Please register yourself</p>
            <small class="text-danger popup-otp-error text-center"></small>
        </div>

        <!-- FORM -->
        <form method="POST" action="">

            <!-- NAME -->
            <small class="text-danger popup-name-error"></small>
            <div class="popup-input-group">

                <div class="popup-icon">
                    <i class="bi bi-person-fill"></i>
                </div>

                <input type="text" placeholder="Name*" required id="popupName" autocomplete="new-password">

            </div>


            <!-- EMAIL -->
            <small class="text-danger popup-email-error"></small>
            <div class="popup-input-group">

                <div class="popup-icon">
                    <i class="bi bi-envelope-fill"></i>
                </div>

                <input type="email" placeholder="Email*" required id="popupEmail" autocomplete="new-password">


            </div>

            <!-- PHONE + OTP -->
            <small class="text-danger popup-phone-error"></small>
            <div class="row g-2 mb-3">

                <div class="col-8">

                    <div class="popup-input-group mb-0">

                        <div class="popup-icon">
                            <i class="bi bi-telephone-fill"></i>
                        </div>

                        <input type="tel" placeholder="Mobile Number*" required id="popupPhone"
                            autocomplete="new-password"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);">

                    </div>

                </div>


                <div class="col-4">

                    <button type="button" id="popupSendOtpBtn" class="popup-otp-btn" onclick="sendPopupOtp()">
                        SEND OTP
                    </button>
                    
                    <button type="button" id="popupResendOtpBtn" class="popup-otp-btn" style="display:none;" onclick="reSendPopupOtp()">
                        RESEND OTP
                    </button>

                </div>
            </div>



            <!-- =========================
            OTP VERIFY SECTION
            ========================= -->

            <div id="popupOtpSection" style="display:none;">

                <div class="row g-2 mb-3">

                    <!-- OTP INPUT -->
                    <div class="col-8">

                        <div class="popup-input-group mb-0">

                            <div class="popup-icon">
                                <i class="bi bi-shield-lock-fill"></i>
                            </div>

                            <input type="text" id="popupOtp" maxlength="6" placeholder="Enter OTP">

                        </div>

                    </div>

                    <!-- VERIFY BUTTON -->
                    <div class="col-4">

                        <button type="button" class="popup-otp-btn" id="verifyPopupOtpBtn" onclick="verifyPopupOtp()">

                            VERIFY OTP

                        </button>

                    </div>

                </div>

            </div>

            <!-- STATE -->
            <!-- =========================
            STATE
            ========================= -->

            <?php
                $states = \App\Models\State::all();
                $cities = \App\Models\City::all();
                $courses = \App\Models\Course::all();
                ?>
            {{-- <div class="popup-input-group">

                <div class="popup-icon">
                    <i class="bi bi-map-fill"></i>
                </div>
                

                <select id="popupState" disabled required onchange="getCitiesPopup(this)">

                    <option value="">Select State*</option>
                    @foreach ($states as $state)
                        <option value="{{ $state->state }}" data-id="{{ $state->id }}">
                            {{ $state->state }}
                        </option>
                    @endforeach

                </select>

            </div> --}}

            <!-- =========================
            CITY
            ========================= -->

            {{-- <div class="popup-input-group">

                <div class="popup-icon">
                    <i class="bi bi-geo-alt-fill"></i>
                </div>

                <select id="popupCity" disabled required>

                    <option value="">
                        Select City*
                    </option>

                </select>

            </div> --}}

            <!-- =========================  COURSE  ========================= -->

            <div class="popup-input-group">

                <div class="popup-icon">
                    <i class="bi bi-book-half"></i>
                </div>

                <select id="popupCourse" disabled required>

                    {{-- <option value="">--Select Programme--</option> --}}
                    @foreach ($courses as $course)
                        <option value="{{ $course->short_name }}" selected data-fullname="{{ $course->name }}"
                            data-tagline="with Dual Specializations"
                            data-specs="Finance, Marketing, HRM, Business Analytics, Strategy & Consulting Areas">
                            {{ $course->name }}</option>
                    @endforeach

                </select>

            </div>

            <!-- CHECKBOX -->
            <div class="popup-checkbox-wrap">

                <input type="checkbox" id="popupConsent"
                    onchange="
                        let btn = document.getElementById('popup-submit-btn');
                        btn.disabled = !this.checked;
                        btn.classList.toggle('disabled', !this.checked);
                    ">

                <label for="popupConsent" style="font-size:10px;">

                    I Hereby Authorize SITASRM Institute Of Management And Technology
                    To Contact Me Via Email, SMS And WhatsApp And I Confirm
                    That I Have Read And Understood The

                    <a href="{{ route('privacy-policy') }}">
                        Privacy Policy
                    </a>

                    And Agree That This Consent Overrides My NDNC Registration.

                </label>

            </div>

            <!-- SUBMIT -->
            <button type="submit" id="popup-submit-btn" class="popup-submit-btn disabled" disabled>

                SUBMIT APPLICATION

            </button>

        </form>

    </div>

</div>

<script>
    /* =========================
       SHOW ONLY ONCE
    ========================= */
    window.onload = function() {

        if (!localStorage.getItem("admission_popup_shown")) {

            document.getElementById("admissionPopup")
                .style.display = "flex";

            localStorage.setItem(
                "admission_popup_shown",
                "yes"
            );

            // body.style.overflow = 'hidden';
        }

    };

    /* =========================
       CLOSE POPUP
    ========================= */

    function closeAdmissionPopup() {

        $("#admissionPopup").fadeOut();

        $("#popupOtpSection").hide();

        popupOtpVerified = false;

        $("#popupPhone").prop("readonly", false);

        // $("#popupState").prop("disabled", true);

        // $("#popupCity").prop("disabled", true);

        $("#popupCourse").prop("disabled", true);

    }

    // =========================================
    // GLOBAL TIMER VARIABLES
    // =========================================

    let popupOtpVerified = false;

    let popupOtpTimer = null;

    let popupOtpSeconds = 60;


    // =========================================
    // START OTP TIMER
    // =========================================

    function startPopupOtpTimer() {

        let btn = $("#popupSendOtpBtn");
        let reendBtn = $('#popupResendOtpBtn');

        // RESET
        clearInterval(popupOtpTimer);

        popupOtpSeconds = 60;

        // DISABLE BUTTON
        btn.hide();
        reendBtn.prop('disabled', true);
        reendBtn.show();

        // INITIAL TEXT
        reendBtn.html(`Resend in ${popupOtpSeconds}s`);

        // TIMER
        popupOtpTimer = setInterval(function() {

            popupOtpSeconds--;

            // UPDATE TEXT
            reendBtn.html(`Resend in ${popupOtpSeconds}s`);

            // TIMER COMPLETE
            if (popupOtpSeconds <= 0) {

                clearInterval(popupOtpTimer);

                reendBtn.prop("disabled", false);

                reendBtn.html(`RESEND OTP`);
            }

        }, 1000);

    }



    // =========================================
    // SEND OTP
    // =========================================


    function reSendPopupOtp() {

        let btn = $("#popupResendOtpBtn");

        btn.prop("disabled", true).addClass("disabled");

        sendPopupOtp(true);

        startOtpTimer();
    }

    function sendPopupOtp(resend = false) {

        let name = $("#popupName").val().trim();
        let email = $("#popupEmail").val().trim();
        let phone = $("#popupPhone").val().trim();

        // RESET ERRORS
        $('.popup-name-error').text('');
        $('.popup-email-error').text('');
        $('.popup-phone-error').text('');
        $('.popup-otp-error').text('');

        /* =========================
        VALIDATION
        ========================= */

        if (name == '') {

            $('.popup-name-error').text('This field is required');

            return;
        }

        if (email == '') {

            $('.popup-email-error').text('This field is required');

            return;
        }

        // EMAIL VALIDATION
        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!emailPattern.test(email)) {

            $('.popup-email-error').text('Enter valid email address');

            return;
        }

        if (phone == '') {

            $('.popup-phone-error').text('This field is required');

            return;
        }

        // VALID INDIAN MOBILE NUMBER
        if (!/^[7-9][0-9]{9}$/.test(phone)) {

            $('.popup-phone-error').text('Enter valid phone number');

            return;
        }

        let btn = $("#popupSendOtpBtn");

        // LOADING
        btn.prop("disabled", true);

        btn.html(`

            <span class="spinner-border spinner-border-sm"></span>

            Sending...

        `);

        /* =========================
        AJAX
        ========================= */

        $.ajax({

            url: "{{ route('send-apply-otp-new') }}",

            type: "POST",

            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },

            data: {
                name: name,
                email: email,
                phone: phone,
                resend: resend,

            },

            success: function(response) {

                /* =========================
                DUPLICATE CASE
                ========================= */

                if (response.is_duplicate == true) {
                    btn.prop("disabled", false);
                    btn.html("SEND OTP");
                    $('.popup-otp-error').html(`
                        <div class="alert alert-danger py-2 px-3 mt-2 mb-0">
                            ${response.message}
                        </div>
                    `);
                    return;
                }

                /* =========================
                SUCCESS
                ========================= */

                if (response.status) {

                    // SHOW OTP SECTION
                    $("#popupOtpSection").slideDown();

                    // LOCK FIELDS
                    $("#popupPhone").prop("readonly", true);

                    $("#popupName").prop("readonly", true);

                    $("#popupEmail").prop("readonly", true);

                    // SUCCESS MESSAGE
                    $('.popup-otp-error').html(`

                        <div class="alert alert-success py-2 px-3 mt-2 mb-0">

                            OTP sent successfully to your mobile number.

                        </div>

                    `);

                    // START COUNTDOWN
                    startPopupOtpTimer();

                } else {

                    btn.prop("disabled", false);

                    btn.html("SEND OTP");

                    $('.popup-otp-error').html(`

                    <div class="alert alert-danger py-2 px-3 mt-2 mb-0">

                        ${response.message}

                    </div>

                `);

                }

            },

            error: function(xhr) {

                btn.prop("disabled", false);

                btn.html("SEND OTP");

                $('.popup-otp-error').html(`

                <div class="alert alert-danger py-2 px-3 mt-2 mb-0">

                    Something went wrong. Please try again.

                </div>

            `);

            }

        });

    }



    // =========================================
    // VERIFY OTP
    // =========================================

    function verifyPopupOtp() {

        let otp = $('#popupOtp').val().trim();

        let name = $("#popupName").val().trim();

        let email = $("#popupEmail").val().trim();

        let phone = $("#popupPhone").val().trim();

        // VALIDATION
        if (otp === '') {

            $(".popup-otp-error").html(`

            <div class="alert alert-danger mt-2">

                Please enter OTP.

            </div>

        `);

            return;
        }

        let btn = $("#verifyPopupOtpBtn");

        btn.prop("disabled", true);

        btn.html(`

            <span class="spinner-border spinner-border-sm"></span>

            Verifying...

        `);

        $.ajax({

            url: "{{ route('verify-apply-otp-new') }}",

            type: "POST",

            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },

            data: {
                otp: otp,
                name: name,
                email: email,
                phone: phone
            },

            success: function(response) {

                // RESET BTN
                btn.prop("disabled", false);

                btn.html(`VERIFY OTP`);

                // VERIFIED
                if (response.status) {

                    popupOtpVerified = true;

                    // STOP TIMER
                    clearInterval(popupOtpTimer);

                    // ENABLE FIELDS
                    // $("#popupState").prop("disabled", false);

                    // $("#popupCity").prop("disabled", false);

                    $("#popupCourse").prop("disabled", false);

                    // SUCCESS
                    $(".popup-otp-error").html(`

                    <div class="alert alert-success mt-2">

                        OTP Verified Successfully.

                    </div>

                `);

                    // HIDE OTP BOX
                    $("#popupOtpSection").slideUp(300);

                    // UPDATE BUTTON
                    $("#popupResendOtpBtn")

                        .prop("disabled", true)

                        .html(`

                        <i class="fa-solid fa-circle-check"></i>

                        OTP Verified

                    `);

                    // SCROLL
                    // setTimeout(function() {

                    //     $('html, body').animate({

                    //         scrollTop: $("#popupState").offset().top - 120

                    //     }, 400);

                    //     $("#popupState").focus();

                    // }, 300);

                } else {

                    $(".popup-otp-error").html(`

                    <div class="alert alert-danger mt-2">

                        ${response.message || 'Invalid OTP. Please try again.'}

                    </div>

                `);

                }

            },

            error: function() {

                btn.prop("disabled", false);

                btn.html(`VERIFY OTP`);

                $(".popup-otp-error").html(`

                <div class="alert alert-danger mt-2">

                    Something went wrong.

                </div>

            `);

            }

        });

    }

    function getCitiesPopup(self) {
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
                    $('#popupCity').html(options);
                }
            }
        });
    }




    /* =========================================
       SUBMIT POPUP APPLICATION
    ========================================= */

    $("#popup-submit-btn").on("click", function(e) {

        e.preventDefault();

        submitPopupAdmission();

    });

    function submitPopupAdmission() {

        let name = $("#popupName").val().trim();
        let email = $("#popupEmail").val().trim();
        let phone = $("#popupPhone").val().trim();
        // let state = $("#popupState").val();
        // let city = $("#popupCity").val();
        let course = $("#popupCourse").val();
        let consent = $("#popupConsent").is(":checked");

        // RESET ERRORS
        $('.popup-name-error').text('');
        $('.popup-email-error').text('');
        $('.popup-phone-error').text('');
        $('.popup-otp-error').html('');

        /* =========================================
           OTP VERIFIED CHECK
        ========================================= */

        if (!popupOtpVerified) {

            $('.popup-otp-error').html(`
            <div class="alert alert-danger py-2 px-3 mt-2 mb-0">
                Please verify your OTP first before submitting the application.
            </div>
        `);

            $('html, body').animate({
                scrollTop: $('#popupOtpSection').offset().top - 100
            }, 400);

            return;
        }

        /* =========================================
           VALIDATIONS
        ========================================= */

        if (name == '') {

            $('.popup-name-error').text('This field is required');

            return;
        }

        if (email == '') {

            $('.popup-email-error').text('This field is required');

            return;
        }

        // EMAIL VALIDATION
        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!emailPattern.test(email)) {

            $('.popup-email-error').text('Enter valid email address');

            return;
        }

        if (phone == '') {

            $('.popup-phone-error').text('This field is required');

            return;
        }

        // INDIAN MOBILE VALIDATION
        if (!/^[7-9][0-9]{9}$/.test(phone)) {

            $('.popup-phone-error').text('Enter valid phone number');

            return;
        }

        // if (state == '') {

        //     $('.popup-otp-error').html(`
        //     <div class="alert alert-danger py-2 px-3 mt-2 mb-0">
        //         Please select state.
        //     </div>
        // `);

        //     return;
        // }

        // if (city == '') {

        //     $('.popup-otp-error').html(`
        //     <div class="alert alert-danger py-2 px-3 mt-2 mb-0">
        //         Please select city.
        //     </div>
        // `);

        //     return;
        // }

        if (course == '') {

            $('.popup-otp-error').html(`
            <div class="alert alert-danger py-2 px-3 mt-2 mb-0">
                Please select programme.
            </div>
        `);

            return;
        }

        if (!consent) {

            $('.popup-otp-error').html(`
            <div class="alert alert-danger py-2 px-3 mt-2 mb-0">
                Please accept privacy policy and consent.
            </div>
        `);

            return;
        }

        /* =========================================
           BUTTON LOADING
        ========================================= */

        let btn = $("#popup-submit-btn");

        btn.prop("disabled", true);

        btn.html(`
        <span class="spinner-border spinner-border-sm"></span>
        Submitting...
        `);

        /* =========================================
        AJAX SUBMIT
        ========================================= */

        $.ajax({

            url: "{{ route('admission-apply') }}",

            type: "POST",

            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },

            data: {

                name: name,
                email: email,
                phone: phone,
                // state: state,
                // city: city,
                discipline: course

            },

            success: function(res) {

                btn.prop("disabled", false);

                btn.html("SUBMIT APPLICATION");

                if (res.status) {

                    $('.popup-sub-text').hide();

                    // SUCCESS UI
                    $(".custom-admission-box form").html(`

                        <div class="text-center py-4">

                            <div style="font-size:60px;color:#16a34a;">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>

                            <h3 class="mt-3 mb-2">
                                Application Submitted
                            </h3>

                            <p class="text-muted mb-3">
                                Redirecting to secure payment gateway...
                            </p>

                            <div class="spinner-border text-danger"></div>

                        </div>

                    `);

                    // =========================
                    // INITIATE PAYMENT
                    // =========================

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

                            if (paymentRes.status) {

                                // REDIRECT TO PHONEPE
                                window.location.href = paymentRes.payment_url;

                            } else {

                                $('.popup-otp-error').html(`

                                    <div class="alert alert-danger mt-3">

                                        Payment initiation failed.
                                        Please try again.

                                    </div>

                                `);

                            }

                        },

                        error: function() {

                            $('.popup-otp-error').html(`

                                <div class="alert alert-danger mt-3">

                                    Unable to initiate payment.

                                </div>

                            `);

                        }

                    });

                } else {

                    $('.popup-otp-error').html(`
                        <div class="alert alert-danger py-2 px-3 mt-2 mb-0">
                            ${res.message || 'Something went wrong'}
                        </div>
                    `);

                }

            },

            error: function(xhr) {

                btn.prop("disabled", false);

                btn.html("SUBMIT APPLICATION");

                $('.popup-otp-error').html(`
                    <div class="alert alert-danger py-2 px-3 mt-2 mb-0">
                        Something went wrong. Please try again.
                    </div>
                `);

            }

        });

    }
</script>

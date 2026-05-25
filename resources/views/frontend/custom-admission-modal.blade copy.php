<div class="custom-admission-modal" id="admissionPopup">

    <div class="custom-admission-overlay"></div>

    <div class="custom-admission-box">

        <!-- CLOSE -->
        <button class="popup-close-btn" onclick="closeAdmissionPopup()">
            &times;
        </button>

        <!-- HEADER -->
        <div class="popup-header">

            <h2>ADMISSIONS OPEN 2026–27</h2>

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

                <input type="text" placeholder="Name*" required id="popupName" autocomplete="new-password"
                    oninput="
                        let value = $(this).val();

                        // Remove everything except alphabets and spaces
                        value = value.replace(/[^a-zA-Z\s]/g, '');

                        // Prevent multiple spaces
                        value = value.replace(/\s+/g, ' ');

                        // Prevent starting space
                        value = value.replace(/^\s/, '');

                        $(this).val(value);
                    ">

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

                <div class="col-12">

                    <div class="popup-input-group mb-0">

                        <div class="popup-icon">
                            <i class="bi bi-telephone-fill"></i>
                        </div>

                        <input type="tel" placeholder="Mobile Number*" required id="popupPhone"
                            autocomplete="new-password" inputmode="numeric" pattern="[6-9][0-9]{9}" maxlength="10">
                    </div>

                </div>
        
                {{-- <div class="col-4">

                    <button type="button" id="popupSendOtpBtn" class="popup-otp-btn disabled-2" onclick="sendPopupOtp()"
                        disabled>
                        SEND OTP
                    </button>

                    <button type="button" id="popupResendOtpBtn" class="popup-otp-btn disabled" style="display:none;"
                        onclick="reSendPopupOtp()">
                        RESEND OTP
                    </button>

                </div> --}}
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
            // $states = \App\Models\State::all();
            // $cities = \App\Models\City::all();
            $courses = \App\Models\Course::orderBy('order_number', 'asc')->get();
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

            <small class="text-danger popup-course-error"></small>
            <div class="popup-input-group">

                <div class="popup-icon">
                    <i class="bi bi-book-half"></i>
                </div>

                <select id="popupCourse" required>

                    <option value="">Select Programme</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->short_name }}" data-fullname="{{ $course->name }}"
                            data-tagline="with Dual Specializations"
                            data-specs="Finance, Marketing, HRM, Business Analytics, Strategy & Consulting Areas">
                            {{ $course->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- CHECKBOX -->
            <div class="popup-checkbox-wrap">
                <input type="checkbox" id="popupConsent">
                @php
                    $applyCheckboxFallback = 'I hereby authorize {{CHECKBOX_NAME}} to contact me via email, sms and WhatsApp and I confirm that I have read and understood the <a href="{{PRIVACY_POLICY_URL}}">privacy policy</a> and agree that this consent overrides my NDNC registration. I know that registration cum processing charges are - ₹1000.';
                    $applyCheckboxContent = \App\Models\CheckboxContent::getContent('apply_page', $applyCheckboxFallback);
                @endphp
                <label for="popupConsent" style="font-size:9px; text-transform:unset;">
                    {!! $applyCheckboxContent !!}
                </label>
            </div>

            <!-- SUBMIT -->
            <button type="submit" id="popup-submit-btn" class="popup-submit-btn disabled" disabled>

                Register Now

            </button>

            {{-- <p class="text-center text-dark"><small class=" text-dark" style="font-size:9px;">🔒 No spam. Your information is 100% confidential.</small></p> --}}
        </form>

    </div>

</div>


<div class="custom-admission-error-modal" id="admissionErrorPopup">

    <div class="custom-admission-error-overlay"></div>

    <div class="custom-admission-error-box">

        <!-- CLOSE -->
        <button class="popup-close-btn" onclick="closeAdmissionPopup()">
            &times;
        </button>

        <!-- HEADER -->
        <div class="popup-header">
            <h2>PAYMENT INITIATION ERROR</h2>
        </div>

        <div class="content">

        </div>
    </div>

</div>


<script src="{{ asset('js/custom-modal.js') }}"></script>

<script>    

    function sendPopupOtp(resend = false) {

        let name = $("#popupName").val().trim();
        let email = $("#popupEmail").val().trim();
        let phone = $("#popupPhone").val().trim();

        // RESET ERRORS
        $('.popup-otp-error').text('');

        /* =========================
        VALIDATION
        ========================= */

        const contactValidation = validatePopupContactFields({
            showErrors: true,
            focusInvalid: true
        });

        if (!contactValidation.isValid) {
            updatePopupSendOtpButtonState();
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
                    btn.html("SEND OTP");
                    updatePopupSendOtpButtonState();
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
                    // $("#popupPhone").prop("readonly", true);

                    // $("#popupName").prop("readonly", true);

                    // $("#popupEmail").prop("readonly", true);

                    // SUCCESS MESSAGE
                    $('.popup-otp-error').html(`

                        <div class="alert alert-success py-2 px-3 mt-2 mb-0">

                            OTP sent successfully to your mobile number.

                        </div>

                    `);

                    // REMOVE AFTER 3 SECONDS
                    setTimeout(function() {

                        $('.popup-otp-error').html('');

                    }, 3000);

                    // START COUNTDOWN
                    startPopupOtpTimer();

                } else {

                    btn.html("SEND OTP");
                    updatePopupSendOtpButtonState();

                    $('.popup-otp-error').html(`

                        <div class="alert alert-danger py-2 px-3 mt-2 mb-0">

                            ${response.message}

                        </div>
                    `);

                    setTimeout(function() {

                        $('.popup-otp-error').html('');

                    }, 3000);

                }

            },

            error: function(xhr) {

                btn.html("SEND OTP");
                updatePopupSendOtpButtonState();

                $('.popup-otp-error').html(`

                <div class="alert alert-danger py-2 px-3 mt-2 mb-0">

                    Something went wrong. Please try again.

                </div>

            `);

            }

        });

    }

    function reSendPopupOtp() {

        let btn = $("#popupResendOtpBtn");

        btn.prop("disabled", true).addClass("disabled");

        sendPopupOtp(true);

        startPopupOtpTimer();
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

                    // $("#popupCourse").prop("disabled", false);


                    // SUCCESS
                    $(".popup-otp-error").html(`

                        <div class="alert alert-success mt-2">

                            OTP Verified Successfully.

                        </div>

                    `);

                    updatePopupCheckboxState();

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

    $("#admissionPopup form").on("submit", function(e) {

        e.preventDefault();

        submitPopupAdmission();

    });


    // =========================================
    // RETRY APPLICATION
    // =========================================

    function retryPopupApplication() {

        let btn = $("#retryApplicationBtn");

        btn.prop("disabled", true);

        btn.html(`

            <span class="spinner-border spinner-border-sm"></span>

            Retrying...

        `);

        submitPopupAdmission();
    }

    function submitPopupAdmission() {

        let name = $("#popupName").val().trim();
        let email = $("#popupEmail").val().trim();
        let phone = $("#popupPhone").val().trim();
        // let state = $("#popupState").val();
        // let city = $("#popupCity").val();
        let course = $("#popupCourse").val();
        let consent = $("#popupConsent").is(":checked");

        // RESET ERRORS
        $('.popup-otp-error').html('');

        /* =========================================
           VALIDATIONS
        ========================================= */

        const contactValidation = validatePopupContactFields({
            showErrors: true,
            focusInvalid: true
        });

        if (!contactValidation.isValid) {
            updatePopupSendOtpButtonState();
            return;
        }

        /* =========================================
           OTP VERIFIED CHECK
        ========================================= */

        if (!popupOtpVerified) {

            $('.popup-otp-error').html(`
                <div class="alert alert-danger py-2 px-3 mt-2 mb-0">
                    Please verify your OTP first before submitting the application.
                </div>
            `);

            scrollAndFocusPopupField('popupPhone');

            return;
        }

        /* =========================================
           VALIDATIONS
        ========================================= */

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

                btn.prop("disabled", true);

                // btn.html("SUBMIT APPLICATION");


                if (res.payment_status === false) {

                    let application_id = res.application.id;

                    $(".custom-admission-error-box .content").html(`

                        <div class="text-center py-3">

                            <div style="
                                width:80px;
                                height:80px;
                                margin:auto;
                                border-radius:50%;
                                background:#fee2e2;
                                display:flex;
                                align-items:center;
                                justify-content:center;
                                font-size:40px;
                                color:#dc2626;
                            ">
                                <i class="bi bi-x-circle-fill"></i>
                            </div>

                            <h3 class="mt-4 mb-2 fw-bold text-danger">
                                Payment Failed
                            </h3>

                            <p class="text-muted mb-4" style="font-size:14px; line-height:1.6;">
                                Unable to initiate payment gateway at the moment.
                                Please try again after some time.
                            </p>

                            <button
                                type="button"
                                id="retryApplicationBtn"
                                class="popup-submit-btn"
                                onclick="retryPopupApplication()"
                                style="
                                    max-width:220px;
                                    margin:10px auto;
                                "
                            >
                                Retry Application
                            </button>

                            <button
                                type="button"
                                id="cancelBtn"
                                class="popup-submit-btn danger"
                                onclick="cancelApplication(${application_id})"
                                style="
                                    max-width:220px;
                                    margin:10px auto;
                                "
                            >
                                Pay Later
                            </button>

                        </div>

                    `);

                    $("#admissionPopup").fadeOut(200, function() {

                        $("#admissionErrorPopup")
                            .hide()
                            .css("display", "flex")
                            .fadeIn(200);

                    });

                    return;
                }
                if (res.status) {

                    $('.popup-sub-text').hide();

                    // SUCCESS UI
                    // $(".custom-admission-box form").html(`

                    //     <div class="text-center py-4">

                    //         <div style="font-size:60px;color:#16a34a;">
                    //             <i class="bi bi-check-circle-fill"></i>
                    //         </div>

                    //         <h3 class="mt-3 mb-2">
                    //             Registered Successfully
                    //         </h3>

                    //         <p class="text-muted mb-3">
                    //             Redirecting to secure payment gateway...
                    //         </p>

                    //         <div class="spinner-border text-danger"></div>

                    //     </div>

                    // `);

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
                                let application_id = paymentRes.application.id;

                                $(".custom-admission-error-box .content").html(`

                                    <div class="text-center py-3">

                                        <div style="
                                            width:80px;
                                            height:80px;
                                            margin:auto;
                                            border-radius:50%;
                                            background:#fee2e2;
                                            display:flex;
                                            align-items:center;
                                            justify-content:center;
                                            font-size:40px;
                                            color:#dc2626;
                                        ">
                                            <i class="bi bi-x-circle-fill"></i>
                                        </div>

                                        <h3 class="mt-4 mb-2 fw-bold text-danger">
                                            Payment Failed
                                        </h3>

                                        <p class="text-muted mb-4" style="font-size:14px; line-height:1.6;">
                                            Unable to initiate payment gateway at the moment.
                                            Please try again after some time.
                                        </p>

                                        <button
                                            type="button"
                                            id="retryApplicationBtn"
                                            class="popup-submit-btn"
                                            onclick="retryPopupApplication()"
                                            style="
                                                max-width:220px;
                                                margin:10px auto;
                                            "
                                        >
                                            Retry Application
                                        </button>

                                        <button
                                            type="button"
                                            id="cancelBtn"
                                            class="popup-submit-btn danger"
                                            onclick="cancelApplication(${application_id})"
                                            style="
                                                max-width:220px;
                                                margin:10px auto;
                                            "
                                        >
                                            Pay Later
                                        </button>

                                    </div>

                                `);

                                $("#admissionPopup").fadeOut(200, function() {

                                    $("#admissionErrorPopup")
                                        .hide()
                                        .css("display", "flex")
                                        .fadeIn(200);

                                });

                                return;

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

                btn.prop("disabled", true);

                // btn.html("SUBMIT APPLICATION");

                $('.popup-otp-error').html(`
                    <div class="alert alert-danger py-2 px-3 mt-2 mb-0">
                        Something went wrong. Please try again.
                    </div>
                `);

            }

        });

    }


    function cancelApplication(id) {    
        window.location.reload();
    }
</script>
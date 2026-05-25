
/* =========================
   SHOW ONLY ONCE
========================= */
window.onload = function () {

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



function isPopupNameValid(name) {
    const value = name ?? (document.getElementById('popupName')?.value || '');

    return String(value).trim().length > 0;
}

function isPopupEmailValid(email) {
    const value = email ?? (document.getElementById('popupEmail')?.value || '');

    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(String(value).trim());
}

function isPopupPhoneValid(phone) {
    const value = phone ?? (document.getElementById('popupPhone')?.value || '');

    return /^[6-9][0-9]{9}$/.test(String(value).trim());
}

function setPopupFieldError(fieldId, message = '') {
    const field = document.getElementById(fieldId);
    const errorClass = {
        popupName: 'popup-name-error',
        popupEmail: 'popup-email-error',
        popupPhone: 'popup-phone-error'
    }[fieldId];

    if (!field || !errorClass) {
        return;
    }

    const group = field.closest('.popup-input-group');
    const errorNode = document.querySelector(`.${errorClass}`);

    group?.classList.toggle('has-error', Boolean(message));

    if (errorNode) {
        errorNode.textContent = message;
    }
}

function scrollAndFocusPopupField(fieldId) {
    const field = document.getElementById(fieldId);

    if (!field) {
        return;
    }

    const target = field.closest('.popup-input-group') || field;

    target.scrollIntoView({
        behavior: 'smooth',
        block: 'center'
    });

    setTimeout(() => field.focus({
        preventScroll: true
    }), 250);
}

function getPopupFieldError(fieldId, {
    showRequired = true
} = {}) {
    const value = document.getElementById(fieldId)?.value.trim() || '';

    if (fieldId === 'popupName' && !isPopupNameValid(value)) {
        return showRequired ? 'Name is required' : '';
    }

    if (fieldId === 'popupEmail') {
        if (!value) {
            return showRequired ? 'Email is required' : '';
        }

        if (!isPopupEmailValid(value)) {
            return 'Enter valid email address';
        }
    }

    if (fieldId === 'popupPhone') {
        if (!value) {
            return showRequired ? 'Mobile number is required' : '';
        }

        if (!isPopupPhoneValid(value)) {
            return 'Enter valid 10 digit mobile number';
        }
    }

    return '';
}

function validatePopupContactFields({
    showErrors = false,
    focusInvalid = false,
    showRequired = true
} = {}) {
    const errors = {};

    ['popupName', 'popupEmail', 'popupPhone'].forEach((fieldId) => {
        const error = getPopupFieldError(fieldId, {
            showRequired
        });

        if (error) {
            errors[fieldId] = error;
        }
    });

    if (showErrors) {
        ['popupName', 'popupEmail', 'popupPhone'].forEach((fieldId) => {
            setPopupFieldError(fieldId, errors[fieldId] || '');
        });
    }

    const firstInvalidField = Object.keys(errors)[0];

    if (focusInvalid && firstInvalidField) {
        scrollAndFocusPopupField(firstInvalidField);
    }

    return {
        isValid: !firstInvalidField,
        firstInvalidField,
        errors
    };
}

function updatePopupSendOtpButtonState() {
    const isPhoneValid = isPopupPhoneValid();
    const sendOtpBtn = document.getElementById('popupSendOtpBtn');

    if (!sendOtpBtn) {
        return;
    }

    sendOtpBtn.disabled = !isPhoneValid;
    sendOtpBtn.classList.toggle('disabled-2', !isPhoneValid);
}

const customphoneInput = document.getElementById('popupPhone');

customphoneInput.addEventListener('input', function () {

    // Only numbers allowed
    let value = this.value.replace(/\D/g, '');

    /*
    |--------------------------------------------------------------------------
    | Remove leading 0 if autofill adds it
    |--------------------------------------------------------------------------
    |
    | Example:
    | 09315907212 -> 9315907212
    |
    */

    while (value.length > 0 && value[0] === '0') {
        value = value.substring(1);
    }

    /*
    |--------------------------------------------------------------------------
    | First digit must be 6-9
    |--------------------------------------------------------------------------
    */

    if (value.length > 0) {

        let firstDigit = parseInt(value.charAt(0));

        if (firstDigit >= 0 && firstDigit <= 5) {

            value = value.substring(1);
        }
    }

    // Max 10 digits
    value = value.slice(0, 10);

    this.value = value;

    updatePopupSendOtpButtonState();
});

['popupName', 'popupEmail'].forEach((fieldId) => {
    document.getElementById(fieldId)?.addEventListener('input', updatePopupSendOtpButtonState);
});

['popupName', 'popupEmail', 'popupPhone'].forEach((fieldId) => {
    const field = document.getElementById(fieldId);

    field?.addEventListener('input', function () {
        setPopupFieldError(fieldId, '');
        updatePopupSendOtpButtonState();
    });

    field?.addEventListener('blur', function () {
        setPopupFieldError(fieldId, getPopupFieldError(fieldId, {
            showRequired: false
        }));
        updatePopupSendOtpButtonState();
    });
});

document.addEventListener('DOMContentLoaded', updatePopupSendOtpButtonState);

function updatePopupSubmitButton() {

    let checkboxes = $('#admissionPopup form input[type="checkbox"]:enabled');
    let allChecked = true;
    if (checkboxes.length === 0) {
        allChecked = false;
    }

    checkboxes.each(function () {

        if (!$(this).is(':checked')) {

            allChecked = false;
        }
    });

    let btn = $('#popup-submit-btn');

    btn.prop('disabled', !allChecked);

    btn.toggleClass('disabled', !allChecked);
}

// ON CHECKBOX CHANGE
$(document).on(
    'change',
    '#admissionPopup form input[type="checkbox"]',
    function () {
        updatePopupSubmitButton();
    }
);

// INITIAL CALL
updatePopupSubmitButton();

function resetPopupOtpVerification() {

    popupOtpVerified = false;

    // stop timer
    clearInterval(popupOtpTimer);

    // hide otp section
    $("#popupOtpSection").hide();

    // reset otp input
    $("#popupOtp").val('');

    // reset resend btn
    $("#popupResendOtpBtn")
        .hide()
        .prop("disabled", true)
        .html("RESEND OTP");

    // show send btn again
    $("#popupSendOtpBtn")
        .show()
        .removeClass("disabled")
        .html("SEND OTP");

    updatePopupSendOtpButtonState();

    // disable course again
    $("#popupCourse").prop("disabled", true);

    // clear messages
    $(".popup-otp-error").html('');
}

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
    popupOtpTimer = setInterval(function () {

        popupOtpSeconds--;

        // UPDATE TEXT
        reendBtn.html(`Resend in ${popupOtpSeconds}s`);

        // TIMER COMPLETE
        if (popupOtpSeconds <= 0) {

            clearInterval(popupOtpTimer);

            reendBtn.prop("disabled", false).removeClass('disabled');

            reendBtn.html(`RESEND OTP`);
        }

    }, 1000);

}




function clearErrorMessage(fieldId) {
    setPopupFieldError(fieldId, getPopupFieldError(fieldId, {
        showRequired: false
    }));
    updatePopupSendOtpButtonState();
}

$('#popupName, #popupEmail, #popupPhone').on('blur', function () {
    clearErrorMessage(this.id);
});


function updatePopupCheckboxState() {

    let name = $("#popupName").val().trim();

    let email = $("#popupEmail").val().trim();

    let phone = $("#popupPhone").val().trim();

    let course = $("#popupCourse").val();

    // VALID PHONE
    let validPhone = isPopupPhoneValid(phone);

    // ALL CONDITIONS
    let enableCheckboxes = (
        name !== '' &&
        email !== '' &&
        isPopupEmailValid(email) &&
        validPhone &&
        popupOtpVerified === true &&
        course !== ''
    );


    // ALL CHECKBOXES
    let checkboxes = $('#admissionPopup form input[type="checkbox"]');

    checkboxes.prop('disabled', !enableCheckboxes);

    // OPTIONAL UI
    $('.popup-checkbox-wrap').toggleClass(
        'opacity-50',
        !enableCheckboxes
    );

    /*
    |--------------------------------------------------------------------------
    | IF DISABLED -> UNCHECK ALL
    |--------------------------------------------------------------------------
    */

    if (!enableCheckboxes) {

        checkboxes.prop('checked', false);
    }

    // UPDATE SUBMIT BTN
    updatePopupSubmitButton();
}

function updatePopupSubmitButton() {

    let checkboxes = $('#admissionPopup form input[type="checkbox"]:enabled');
    let allChecked = true;

    if (checkboxes.length === 0) {
        allChecked = false;
    }

    checkboxes.each(function () {

        if (!$(this).is(':checked')) {

            allChecked = false;
        }
    });

    let btn = $('#popup-submit-btn');

    btn.prop('disabled', !allChecked);

    btn.toggleClass('disabled', !allChecked);
}

$(document).on(
    'change',
    '#admissionPopup form input[type="checkbox"]',
    function () {

        updatePopupSubmitButton();
    }
);

$("#popupName, #popupEmail, #popupPhone, #popupCourse").on(
    "input change",
    function () {

        updatePopupCheckboxState();
        updatePopupSendOtpButtonState();
    }
);

function resetPopupOtpVerification() {

    popupOtpVerified = false;

    clearInterval(popupOtpTimer);

    $("#popupOtpSection").hide();

    $("#popupOtp").val('');

    $("#popupResendOtpBtn")
        .hide()
        .prop("disabled", true)
        .html("RESEND OTP");

    $("#popupSendOtpBtn")
        .show()
        .removeClass("disabled")
        .html("SEND OTP");

    updatePopupSendOtpButtonState();

    $("#popupCourse").prop("disabled", true);

    $(".popup-otp-error").html('');

    // DISABLE CHECKBOXES AGAIN
    updatePopupCheckboxState();
}

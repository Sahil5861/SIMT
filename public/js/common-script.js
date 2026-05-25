
const lazyloadRunObserver = () => {
    const lazyloadBackgrounds = document.querySelectorAll(`.e-con.e-parent:not(.e-lazyloaded)`);
    const lazyloadBackgroundObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                let lazyloadBackground = entry.target;
                if (lazyloadBackground) {
                    lazyloadBackground.classList.add('e-lazyloaded');
                }
                lazyloadBackgroundObserver.unobserve(entry.target);
            }
        });
    }, { rootMargin: '200px 0px 200px 0px' });
    lazyloadBackgrounds.forEach((lazyloadBackground) => {
        lazyloadBackgroundObserver.observe(lazyloadBackground);
    });
};
const events = ['DOMContentLoaded', 'elementor/lazyload/observe'];
events.forEach((event) => {
    document.addEventListener(event, lazyloadRunObserver);
});

document.addEventListener("DOMContentLoaded", function () {
    const animatedElements = document.querySelectorAll('.animate');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('show');
            }
        });
    }, { threshold: 0.2 });
    animatedElements.forEach(el => {
        observer.observe(el);
    });
});

window.addEventListener('scroll', function () {
    const header2 = document.querySelector('.header-2');
    if (window.scrollY > 150) {
        header2.classList.add('show');
    } else {
        header2.classList.remove('show');
    }
});


document.addEventListener("DOMContentLoaded", function () {
    const menuToggle = document.getElementById("menu-toggle");
    const menuClose = document.getElementById("menu-close");
    const mobileMenu = document.getElementById("mobile-menus");
    const overlay = document.getElementById("menu-overlay");

    function openMenu() {
        mobileMenu.classList.add("open");
        overlay.classList.add("active");
        document.body.classList.add("menu-open");
    }

    function closeMenu() {
        mobileMenu.classList.remove("open");
        overlay.classList.remove("active");
        document.body.classList.remove("menu-open");
        menuToggle.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg"
                width="34"
                height="34"
                viewBox="0 0 24 24">

                <path fill="#23345d"
                    d="M3 4h18v2H3zm0 7h18v2H3zm0 7h18v2H3z" />
            </svg>`;
    }

    menuToggle.addEventListener("click", function () {
        mobileMenu.classList.contains("open") ? closeMenu() : openMenu();
    });

    // Close button inside menu
    menuClose.addEventListener("click", closeMenu);

    // Click on overlay = close menu
    overlay.addEventListener("click", closeMenu);

    // ESC key = close menu
    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") closeMenu();
    });

    // ── Mobile submenu toggle (NO Bootstrap) ──
    document.querySelectorAll('#mobile-menus .mob-dropdown-toggle').forEach(function (toggle) {
        toggle.addEventListener('click', function (e) {
            e.preventDefault();
            const submenu = this.nextElementSibling;
            const isOpen = submenu.classList.contains('open');

            // Close all first
            document.querySelectorAll('#mobile-menus .mob-submenu').forEach(function (s) {
                s.classList.remove('open');
            });
            document.querySelectorAll('#mobile-menus .mob-dropdown-toggle').forEach(
                function (t) {
                    t.classList.remove('active');
                });

            // Open clicked one if it was closed
            if (!isOpen) {
                submenu.classList.add('open');
                this.classList.add('active');
            }
        });
    });
});



function opensmallPopup(type) {
    document.getElementById("small-popup").style.display = "flex";

    // Page wrapper ko blur karo, body ko nahi
    document.querySelector('.elementor') &&
        document.querySelector('.elementor').classList.add('blurred-bg');

    if (type == "helpline") {

        document.getElementById("popupTitle").innerText = "Helpline";

        document.getElementById("popupContent").innerHTML = `
                
                <div class="helpline-box">

                    <a href="tel:9085686868" class="helpline-item">
                        <i class="fa-solid fa-phone-volume"></i>
                        <span>9085-68-68-68</span>
                    </a>

                    <a href="tel:9217676022" class="helpline-item">
                        <i class="fa-solid fa-phone-volume"></i>
                        <span>921-7676-022</span>
                    </a>

                    <a href="tel:9217676023" class="helpline-item">
                        <i class="fa-solid fa-phone-volume"></i>
                        <span>921-7676-023</span>
                    </a>

                </div>

            `;

    }

    if (type == "chat") {
        document.getElementById("popupTitle").innerText = "Chat with Expert";
        document.getElementById("popupContent").innerHTML =
            `<p style="font-size:22px;"><i class="fa-brands fa-whatsapp mx-2"></i><a style="text-decoration:none;" href="https://wa.me/918800495724" target="_blank">Start WhatsApp Chat</a></p>`;
    }
}

function closesmallPopup() {
    document.getElementById("small-popup").style.display = "none";
    document.querySelector('.elementor') &&
        document.querySelector('.elementor').classList.remove('blurred-bg');
}

$(document).ready(function () {
    $('#contact-form').on('submit', function (e) {
        e.preventDefault();

        var form = $(this);
        var url = form.data('action');
        var formData = form.serialize();

        $.ajax({
            type: 'POST',   
            url: url,
            data: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            beforeSend: function () {
                // Optional: show loading spinner or disable button
            },
            success: function (response) {
                $('#successalert').fadeIn(); // Show the alert
                form[0].reset(); // Reset form
                setTimeout(() => {
                    $('#successalert').fadeOut();
                }, 5000);

            },
            error: function (xhr) {
                let errors = xhr.responseJSON?.errors;
                if (errors) {
                    let firstError = Object.values(errors)[0][0];
                    alert('Error: ' + firstError);
                } else {
                    alert('An error occurred. Please try again.');
                }
            }
        });
    });
});

function getCities(elem) {

    // alert('hii')
    let form = $(elem).closest('form'); // same form ko pakdo
    let cityDropdown = form.find('.city'); // us form ke andar wala city
    let state = $(elem).val();

    cityDropdown.empty();
    cityDropdown.append('<option value="">Select your City</option>');

    if (state === "") return;

    $.ajax({
        type: 'GET',
        url: "/get-cities",
        data: {
            state: state
        },
        success: function (response) {
            if (response.status === true) {

                response.cities.forEach(function (item) {
                    cityDropdown.append(
                        '<option value="' + item.city + '">' + item.city + '</option>'
                    );
                });

            }
        }
    });
}

const data = {
    'BBA': [],
    'BCA': [],
    'MCA': [],
    'MBA': ['HR', 'Marketing', 'Finance', 'Business Analytics'],
};

$('#select_program').on('change', function () {
    let selected = $('#select_program').find('option:selected').val();

    let specializationDropdown = $('#select_specialization');
    specializationDropdown.empty();


    let options = data[selected];

    if (options && options.length) {
        specializationDropdown.append(`<option value="">--Select Specialization--</option>`);
        options.forEach(function (opt) {
            specializationDropdown.append(`<option value="${opt}">${opt}</option>`);
        });
        $('#specialization_div').show();
    } else {
        specializationDropdown.append(`<option value=""></option>`);
        $('#specialization_div').hide();
    }
    console.log(options);
})


function openPopup() {
    const popup = document.getElementById("popup");
    const mobileMenus = document.getElementById("mobile-menus");

    if (!popup) {
        return;
    }

    popup.style.display = "flex";

    if (mobileMenus) {
        mobileMenus.style.display = 'none';
    }

    document.body.style.overflow = "hidden"; // Disable scrolling
}

function closePopup() {
    const popup = document.getElementById("popup");
    const mobileMenus = document.getElementById("mobile-menus");

    if (popup) {
        popup.style.display = "none";
    }

    if (mobileMenus) {
        mobileMenus.style.display = '';
    }

    document.body.style.overflow = "auto"; // Enable scrolling
}

function closealert() {
    $('#successalert_popup').addClass('d-none').removeClass('show')
}

$(document).ready(function () {
    $('#admission-enquiry-form').on('submit', function (e) {
        e.preventDefault();

        var form = $(this);
        var url = form.data('action');
        var formData = form.serialize();

        $.ajax({
            type: 'POST',
            url: url,
            data: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            beforeSend: function () {
                // Optional: show loading spinner or disable button
            },
            success: function (response) {
                $('#successalert_popup').addClass('show').removeClass('d-none');
                form[0].reset(); // Reset form
                // setTimeout(() => {
                //     $('#successalert_popup').fadeOut();
                // }, 5000);
            },
            error: function (xhr) {
                let errors = xhr.responseJSON?.errors;
                if (errors) {
                    let firstError = Object.values(errors)[0][0];
                    alert('Error: ' + firstError);
                } else {
                    alert('An error occurred. Please try again.');
                }
            }
        });
    });
});

const data_apply = {
    'BBA': [],
    'BCA': [],
    'MCA': [],
    'MBA': ['HR', 'Marketing', 'Finance', 'Business Analytics'],
};

$('#select_program_apply').on('change', function () {
    let selected = $('#select_program_apply').find('option:selected').val();

    let specializationDropdown = $('#select_specialzation_apply');
    specializationDropdown.empty();


    let options = data_apply[selected];

    if (options && options.length) {
        specializationDropdown.append(`<option value="">--Select Specialization--</option>`);
        options.forEach(function (opt) {
            specializationDropdown.append(`<option value="${opt}">${opt}</option>`);
        });
        $('#specialization_div_apply').show();
    } else {
        specializationDropdown.append(`<option value=""></option>`);
        $('#specialization_div_apply').hide();
    }
    console.log(options);
})
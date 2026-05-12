@extends('frontend.layout')
@section('title', "India's Best PGDM College Brochure")
<link href="https://fonts.googleapis.com/css2?family=Special+Elite&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/tabs_container.css') }}">
<link rel="stylesheet" href="{{ asset('css/test-form.css') }}">

<style>

    .card {
        height: 400px;
        background-position: left;
        background-position-x: left;
        background-size: contain;
        background-repeat: no-repeat;
        margin-bottom: 50px;
        border: none;
        border-bottom: 1px solid #555;
    }

    .main .content {
        margin: 20px auto;
    }

    /* broucher styles */


    .brochure-card {
        max-width: 700px;
        margin: auto;
        border-radius: 10px;
        border: 1px solid #e5e5e5;
    }

    .brochure-title {
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 25px;
    }

    .brochure-form .form-control,
    .brochure-form select {
        height: 48px;
        border-radius: 6px;
        border: 1px solid #ddd;
        font-size: 15px;
    }

    .brochure-form label {
        font-weight: 600;
        margin-bottom: 6px;
    }

    .phone-group {
        display: flex;
        align-items: center;
        width: 100%;
        /* max-width: 350px; */
        border: none !important;
        border-radius: 5px !important;
        height: 42px;
        flex-wrap: wrap;
    }

    .phone-group .input-group-text {
        background: #f5f5f5;
        border: 1px solid #ddd;
    }

    .brochure-btn {
        height: 48px;
        font-weight: 600;
        border-radius: 6px;
        background: #0d6efd;
        border: none;
    }

    .brochure-btn:hover {
        background: #0b5ed7;
    }

    .agree-text {
        font-size: 14px !important;
        color: #555 !important;
    }

    .check-box-container {
        display: flex !important;
        justify-content: flex-start !important;
        align-items: flex-start !important;
        gap: 10px;
    }

    .captcha-box {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    #captchaText {

        font-family: 'Special Elite', monospace;
        font-size: 26px;
        letter-spacing: 6px;
        font-weight: bold;

        background: #f1f1f1;
        padding: 8px 15px;

        display: inline-block;

        transform: skew(-5deg);

        color: #333;

        border-radius: 4px;

        user-select: none;

    }



    .refreshCaptcha {
        border: 1px solid #2c3e50 !important;
        background: #eee !important;
        color: #2c3e50 !important;
        padding: 6px 10px;
        cursor: pointer;
        border-radius: 4px;
        font-size: 16px !important;
    }


    #captchaCanvas {
        background: #f3f3f3;
        border-radius: 4px;
        cursor: pointer;
    }

    /* .refreshCaptcha {
        background: #2c3e50;
        color: white;
        border: none;
        padding: 8px 12px;
        border-radius: 4px;
    } */


    .download-btn.disabled {
        color: #a51c30 !important;
        ;
        background-color: #fff;
        border: 1px solid #a51c30;
        cursor: not-allowed !important;
    }
</style>

@section('main_content')
    <div data-elementor-type="wp-post" data-elementor-id="436" class="elementor elementor-436 elementor-304">
        {{-- here it is --}}
        <div class="banner" style="background: url('../images/admission_policy.png') no-repeat center center / cover;">
            <div class="banner-content">
                <h2 class="text-light" style="">Download PGDM Prospectus</h2>
                {{-- <h4 class="text-white">SITASRM Institute of Management & Technology (SIMT), Greater Noida</h4>         --}}
            {{-- <p>Apply now for SIMT’s two-year full-time PGDM program—where academic excellence meets professional growth.</p> --}}
            </div>
        </div>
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

            <div class="card brochure-card shadow-sm">
                <div class="card-body p-4">

                    <h4 class="brochure-title">Download Brochure</h4>

                    <form class="brochure-form" id="brochureForm" method="POST"
                        data-action="{{ route('submit-broucher') }}">
                        @csrf
                        <div class="row">
                            <div class="col-lg-6 col-sm-12">
                                <div class="mb-3">
                                    <label>Enter Name *</label>
                                    <input type="text" class="form-control" name="name" required placeholder="Enter Name">
                                </div>
                            </div>


                            <div class="col-lg-6 col-sm-12">
                                <div class="mb-3">
                                    <label>Enter Email Address *</label>
                                    <input type="email" class="form-control" name="email" required placeholder="Enter Email Address">
                                </div>
                            </div>

                            <div class="col-lg-6 col-sm-12">
                                <div class="mb-3 phone-group">
                                    <label>Enter Mobile Number *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">+91</span>
                                        <input type="tel" class="form-control" name="phone" required oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="Enter Mobile Number">
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 col-sm-12">
                                <div class="mb-3">
                                    <label>Select Course *</label>
                                    <select class="form-control" name="course" required>
                                        <option value="">Select Course</option>
                                        <option value="PGDM">PGDM</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-12 col-sm-12">
                                <div class="mb-3">
                                    <label>Enter Captcha *</label>

                                    <div class="captcha-box">

                                        {{-- <div id="captchaText"></div> --}}
                                        <canvas id="captchaCanvas" width="180" height="50"></canvas>

                                        <button type="button" class="refreshCaptcha" onclick="refreshCaptcha()">↻</button>

                                    </div>

                                    <input type="text" class="form-control mt-2" id="captchaInput"
                                        placeholder="Enter Captcha" required>

                                </div>
                            </div>

                        </div>
                        <div class=""
                            style="width: 100%; display: flex; align-items: flex-start; gap: 10px;padding: 10px;">
                            <input type="checkbox" id="brouser-check" name="checked"
                                style="margin: 0; width: 16px; height: 16px;" onchange="toggleDownloadBtn(this)">
                            <label for="brouser-check"
                                style="margin-bottom: 0; font-size: 11px; user-select:none; cursor: pointer; text-transform:none">
                                I hereby authorize SITASRM Institute of Management and Technology to contact me via email/SMS/WhatsApp/Social Media messages and Google Ads.
                                <br>
                                I agree that I have read and understood the Privacy Policy. 
                                <br>
                                I agree that this consent will override my NDNC Registration.
                            </label>
                        </div>

                        <button type="submit" class="btn brochure-btn w-100 download-btn disabled" disabled>
                            Download Brochure
                        </button>
                    </form>
                </div>
            </div>

        </section>
    </div>
@endsection

<script>
    function loadCaptcha() {

        fetch('/generate-captcha')

            .then(res => res.json())

            .then(data => {

                drawCaptcha(data.captcha)

            })

    }

    function toggleDownloadBtn(self) {

        let btn = document.querySelector('.download-btn');

        console.log(btn);

        if (self.checked) {
            btn.classList.remove('disabled');
            btn.disabled = false;
        } else {
            btn.classList.add('disabled');
            btn.disabled = true;
        }

    }


    function drawCaptcha(text) {

        let canvas = document.getElementById("captchaCanvas")

        let ctx = canvas.getContext("2d")

        ctx.clearRect(0, 0, canvas.width, canvas.height)

        ctx.fillStyle = "#f3f3f3"
        ctx.fillRect(0, 0, canvas.width, canvas.height)


        /* noise lines */

        for (let i = 0; i < 5; i++) {

            ctx.strokeStyle = randomColor()

            ctx.beginPath()

            ctx.moveTo(Math.random() * 180, Math.random() * 50)

            ctx.lineTo(Math.random() * 180, Math.random() * 50)

            ctx.stroke()

        }


        /* draw letters */

        for (let i = 0; i < text.length; i++) {

            let x = 20 + i * 25
            let y = 30

            let angle = (Math.random() * 30 - 15) * Math.PI / 180

            ctx.save()

            ctx.translate(x, y)
            ctx.rotate(angle)

            ctx.font = "24px Arial"
            ctx.fillStyle = randomColor()

            ctx.fillText(text[i], 0, 0)

            ctx.restore()

        }


        /* noise dots */

        for (let i = 0; i < 30; i++) {

            ctx.fillStyle = randomColor()

            ctx.beginPath()

            ctx.arc(Math.random() * 180, Math.random() * 50, 1, 0, Math.PI * 2)

            ctx.fill()

        }

    }


    function randomColor() {

        let letters = "0123456789ABCDEF"

        let color = "#"

        for (let i = 0; i < 6; i++) {

            color += letters[Math.floor(Math.random() * 16)]

        }

        return color

    }


    function refreshCaptcha() {

        loadCaptcha()

    }



    loadCaptcha()
</script>

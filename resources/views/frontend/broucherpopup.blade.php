<div id="brochurePopup" class="brochure-popup">

    <div class="brochure-popup-overlay"></div>

    <div class="brochure-popup-box">

        <button class="popup-close" onclick="closeBrochurePopup()">×</button>

        <h4 class="popup-title">Download Brochure</h4>

        <div class="card brochure-card shadow-sm border-0">
            <div class="card-body p-4">            
                <div id="brochureMessage" style="display:none;"></div>


                <form class="brochure-form" id="brochureForm" method="POST" data-action="{{ route('submit-broucher') }}">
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
                                    <input type="tel" class="form-control"  name="phone" required maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="Enter Mobile Number">                                    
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
        
                                <input type="text" class="form-control mt-2" id="captchaInput" placeholder="Enter Captcha"
                                    required>
        
                            </div>
                        </div>

                    </div>





                    <div class=""
                        style="width: 100%; display: flex; align-items: center; gap: 10px;padding: 10px;">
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
    </div>
</div>

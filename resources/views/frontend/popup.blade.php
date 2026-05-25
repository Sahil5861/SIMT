<div class="newpopup" id="popup" style="display: none;">
    <div class="form-section">
        <form id="admission-enquiry-form" method="POST" data-action="{{ route('add-enquiry') }}">
            @csrf
            <div class="alert alert-success alert-dismissible d-none" id="successalert_popup">
                <strong>Success</strong> Enquiry submitted.
                <button type="button" onclick="closealert()" class="close" data-dismiss="alert" aria-label="Close"
                    style="background-color: transparent !important;border: 1px solid #000;color: #000;font-weight: bold;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <h3>Get in Touch</h3>
            <button type="button" class="close-btn" onclick="closePopup()">&times</button>
            <div class="form-group">
                <input class="form-control" id="name" name="name" type="text" placeholder="Enter your name"
                    required pattern="[A-Za-z\s]+">
                <script>
                    document.getElementById('name').addEventListener('input', function(e) {
                        this.value = this.value.replace(/[^A-Za-z\s]/g, ''); // Remove numbers and special characters
                    });
                </script>
            </div>
            <div class="form-group">
                <input class="form-control" id="email" name="email" type="email"
                    placeholder="Enter email address" required>
            </div>
            {{-- <div class="form-group">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text" style="background: transparent; width:100px; border-radius:0;" id="telPrepend">+ 91</span>
                    </div>
                    <input type="tel" class="form-control tel-input" style="height: 38px;" id="phone" name="phone" placeholder="Phone number" required 
                    pattern="[0-9]+" title="Only numbers are allowed" inputmode="numeric" maxlength="10" max="10">
                    <script>
                        document.getElementById('phone').addEventListener('input', function (e) {
                            this.value = this.value.replace(/\D/g, ''); // Remove non-numeric characters
                        });
                    </script>
                </div>
            </div> --}}

            <?php
            $courses = \App\Models\Course::all();
            // $states = \App\Models\State::all();
            // $cities = \App\Models\City::all();
            ?>

            <div class="mb-3">
                <div class="phone-group" style="border: 1px solid #ddd !important">
                    <span class="country-code">+91</span>

                    <input type="tel" id="phone" name="phone" placeholder="Phone number" required
                        maxlength="10" inputmode="numeric" pattern="[0-9]{10}" title="Enter 10 digit mobile number"
                        style="border: none; margin-bottom:0;">
                </div>

                <script>
                    document.getElementById('phone').addEventListener('input', function() {
                        this.value = this.value.replace(/\D/g, '').slice(0, 10);
                    });
                </script>
            </div>
            <div class="form-group">
                <select class="form-control" name="program" id="select_program_apply" required>
                    <option value="">--Select Program--</option>
                    {{-- <option value="PGDM" selected>Post Graduate Diploma in Management (PGDM)</option> --}}
                    @foreach ($courses as $course)
                        <option value="{{ $course->short_name }}">{{$course->name}}</option>
                    @endforeach
                    {{-- <option value="BCA">Bachelor of Computer Application (BCA)</option>            
                    <option value="MCA">Master of Computer Application (MCA)</option>            
                    <option value="MBA">Master of Business Administration (MBA)</option>             --}}
                </select>
            </div>


            

            {{-- <div class="form-group">
                <select name="state" id="state" style="border-color:#dbdbdb" onchange="getCities(this);">
                    <option>Select your State</option>
                    @foreach ($states as $state)
                    <option value="{{ $state->state }}" data-id="{{ $state->id }}">{{ $state->state }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">            
                <select name="city" id="city" style="border-color:#dbdbdb" class="city">
                    <option>Select your City</option>
                </select>
            </div> --}}
            <div class="box" style="width: 100%; display: flex; align-items: center; gap: 10px;padding: 10px;">
    


    <div class="d-flex justify-content-start align-items-center gap-3">
        <input 
            type="checkbox" 
            id="customControlAutosizing" 
            name="checked" 
            style="margin: 0; width: 16px; height: 16px;"
            onchange="
                let btn = document.getElementById('submitBtn');
                btn.disabled = !this.checked;
                btn.classList.toggle('disabled', !this.checked);
            "
        >
    
        @php
            $enquiryCheckboxFallback = 'I hereby authorize {{CHECKBOX_NAME}} to contact me via email, sms and WhatsApp and I confirm that I have read and understood the <a class="fw-bold" href="{{PRIVACY_POLICY_URL}}">privacy policy</a> and agree that this consent overrides my NDNC registration. I know that registration cum processing charges are ₹1000.';
            $enquiryCheckboxContent = \App\Models\CheckboxContent::getContent('enquiry', $enquiryCheckboxFallback);
        @endphp
        <label for="customControlAutosizing" style="margin-bottom: 0; font-size: 9px; user-select:none; cursor: pointer;">
            {!! $enquiryCheckboxContent !!}
        </label>
    </div>

</div>

<button 
    id="submitBtn"
    class="btn btn-sm btn-primary submit-btn disabled" 
    disabled 
    style="width: 100px;" 
    type="submit"
>
    Submit
</button>
        </form>
    </div>
</div>


<?php
$courses = \App\Models\Course::all();
$states = \App\Models\State::all();
$cities = \App\Models\City::all();
?>

<!-- Light Red Background Section -->
<section style="background: linear-gradient(to bottom, #ffffff 0%, #ffffff 50%, #f8f9fa 50%, #f8f9fa 100%); padding: 60px 0;">
    <!-- Contact Form Section -->
    <div class="container">
        <div class="card p-4 shadow" style="border: none;">
            <h3 class="mb-4">Contact Us</h3>

            <div class="alert alert-success alert-dismissible fade show" role="alert" id="successalert"
                style="display: none;">
                <strong>Success</strong> Enquiry Form submitted.
                <button type="button" onclick="closealert()"
                    style="background-color: transparent !important; color:#000 !important;" class="close"
                    data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="contact-form" method="POST" data-action="{{ route('submit-contact') }}">
                @csrf
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="form-name" class="mb-2">Your Name*</label>
                        <input type="text" name="name" id="form-name" class="form-control" required autocomplete="new-password" placeholder="Enter Name">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="form-email" class="mb-2">Your Email*</label>
                        <input type="email" name="email" id="form-email" class="form-control" required autocomplete="new-password" placeholder="Enter Email">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="form-phone" class="mb-2">Your Phone Number*</label>
                        <input type="tel" name="phone" id="form-phone" class="form-control" maxlength="10" minlength="10" required placeholder="Enter Phone Number"
                            autocomplete="new-password" oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="select_program" class="mb-2">Select Program*</label>
                        <select class="form-control" name="program" id="select_program" required autocomplete="new-password">
                            {{-- <option value="BBA" selected>Post Graduate Diploma in Management (PGDM)</option> --}}
                            <option value="">--Select Course--</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->short_name }}">{{$course->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label for="state" class="mb-2">Your State*</label>
                        {{-- <input type="text" name="state" class="form-control" required autocomplete="new-password"> --}}
                        <select class="form-control" name="state" id="state" style="border-color:#dbdbdb" onchange="getCities(this);">
                            <option>Select your State</option>
                            @foreach ($states as $state)
                            <option value="{{ $state->state }}" data-id="{{ $state->id }}">{{ $state->state }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="city" class="mb-2">Your City*</label>
                        {{-- <input type="text" name="city" class="form-control" required autocomplete="new-password"> --}}
                        <select class="form-control city" name="city" id="city" style="border-color:#dbdbdb">
                            <option>Select your City</option>                        
                        </select>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary_2 px-5 submit-btn"
                            style="padding:15px 25px !important; width:200px;">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

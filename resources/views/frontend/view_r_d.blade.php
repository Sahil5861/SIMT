@extends('frontend.layout')
@section('title', 'R & D cell')
@section('css')
<link rel="stylesheet" href="{{asset('css/tabs_container.css')}}">
<link rel="stylesheet" href="{{asset('css/test-form.css')}}">
@endsection

@section('main_content') 
<div data-elementor-type="wp-post" data-elementor-id="436" class="elementor elementor-436 elementor-304">
    {{-- here it is --}}      
    <section class="banner" style="background: url('../images/r&d_image2.png') no-repeat center center / cover;">
        <div class="banner-content" style="max-width: 800px;">
            <h2 class="text-light" style="">Research & Development (R&D) Cell | SITASRM Institute</h2>            
            <p>Looking for more than just a degree in management or technology? Come be part of the transformation Innovation & Research Cell, where curiosity meets creation and ambition leads to impact.</p>
        </div>
    </section>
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
        {{-- <p style="font-family: Arial, Helvetica, sans-serif; margin: 30px 0 50px 0;">HOME > <span class="text-primary">ADMISSIONS</span></p> --}}
        <div class="row d-flex flex-column-reverse flex-lg-row">
            <div class="col-lg-12 main" style="font-family:Arial, Helvetica, sans-serif;">                              
                <div class="content"> 
                    <h4>Release Your Inner Innovator at {{ env('COLLEGE_NAME') }} Centre for Innovation and Research Excellence</h4>                   
                    <p>At {{ env('COLLEGE_NAME') }}, we don’t just teach management and technology—we prepare you to shape the future of business and innovation. Our Research and Innovation Cell is a powerhouse of creativity and collaboration, where students and faculty work together to solve real-world problems in business and technology.</p>
                    <p>Whether your interest lies in AI & Data Analytics, Digital Business, or cutting-edge applications of technology in management, this is your lab, your launchpad, and your legacy.</p>
                </div>

                <div class="content">
                    <h4>Why {{ env('COLLEGE_NAME') }}’s R&D Cell is Your Innovation HQ:</h4>
                    <ul>
                        <li style="list-style: disc;">Hands-on R&D on real-world business and technology challenges</li>
                        <li style="list-style: disc;">Strong ties with industry for practical exposure in management and technology sectors</li>
                        <li style="list-style: disc;">Regular interaction with entrepreneurs & thought leaders in the business and tech world</li>
                        <li style="list-style: disc;">Incubation support for student startups focused on tech-driven business solutions</li>
                        <li style="list-style: disc;"> Participate in expos, conferences, competitions</li>
                        <li style="list-style: disc;">24/7 access to digital tools, simulation software, and relevant resources</li>
                        <li style="list-style: disc;">Utilize the expertise of faculty and labs for innovation and research</li>
                        <li style="list-style: disc;">Guided mentorship by experienced faculty and industry professionals</li>
                        <li style="list-style: disc;">Workshops, hackathons, exhibitions & more, centered on management and technology innovation</li>
                    </ul>

                    <b>We convert ideas into execution, empowering students to experiment, invent, and excel in the fields of management and technology.</b>

                </div>

                <div class="content">
                    <h4>{{ env('COLLEGE_NAME') }}’s Innovation Journey: 5 Simple Steps</h4>
                    <ul>
                        <li style="list-style: decimal;"><strong>Find your Passion - </strong>Discover your spark in management and technology</li>
                        <li style="list-style: decimal;"><strong>Define the Problem - </strong>Focus on real-life business and tech applications</li>
                        <li style="list-style: decimal;"><strong>Design a Solution –</strong>Collaborate with our expert mentors</li>
                        <li style="list-style: decimal;"><strong>Develop a Prototype - </strong>Utilize {{ env('COLLEGE_NAME') }}’s innovation resources</li>
                        <li style="list-style: decimal;"><strong>Deploy Your Idea - </strong>Present at college expos, demos, and competitions</li>
                    </ul>
                </div>

                <div class="content">
                    <h4>Transform Ideas into Impact</h4>
                    <ul>
                        <li style="list-style: disc;">Have ideas but need space and tools at a Management and Technology Institute?</li>
                        <li style="list-style: disc;">Want expert mentorship to develop your projects?</li>
                        <li style="list-style: disc;">Want to work with real companies?</li>
                        <li style="list-style: disc;">Dream of launching a startup?</li>                        
                    </ul>
                    <p>If you said YES to any of these—you belong with us!</p>
                </div>
            </div>            
        </div>
    </section>
</div>
@endsection

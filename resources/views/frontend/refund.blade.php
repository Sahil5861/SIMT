@extends('frontend.layout')
@section('title', 'Refund Policy   ')

@section('css')
<link rel="stylesheet" href="{{asset('css/tabs_container.css')}}">
<link rel="stylesheet" href="{{asset('css/test-form.css')}}">
@endsection

@section('main_content') 
<div data-elementor-type="wp-post" data-elementor-id="436" class="elementor elementor-436 elementor-304" style="background-color: #fff;">
    {{-- here it is --}}      
    <section class="banner" style="background: url('../images/refund.jpg') no-repeat center center / cover;">
        <div class="banner-content">
            <h1 style="">SIMT Refund Policy</h1>                        
            <p style="color:#fff;">Clarity for Your Investment</p>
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
                    <h2>SITASRM Institute of Management and Technology - Refund Policy</h2>
                    <h4>Refund Policy</h4>
                    <p>SIMT adheres to a structured refund policy for admitted students. The policy is generally based on the date of application for withdrawal from a program:</p>
                    <ul>
                        <li><strong>Withdrawal within a stipulated period:</strong> If an application for withdrawal is received on or before a specified cut-off date a substantial portion of the fee, after deduction of a nominal registration fee, will be refunded(The refund amount will be credited within 4 - 5 business days on the original payment method).</li>
                        <li><strong>Withdrawal after the stipulated period:</strong> For applications received after the officially communicated cut-off date, typically no amount will be refunded, except for the caution money (if deposited).</li>
                    </ul>
                    <p>Students are strongly advised to refer to the official institute communications or contact the Admissions Office for precise details regarding the refund policy for their respective academic session.</p>
                </div>
                
                <div class="content" id="eligibility_criteria">
                    <h4>For More Information:</h4>
                    <p>Please do not hesitate to contact us, we are here at you assistance:</p>
                    <li style="list-style:disc;"><p><strong>Phone:</strong> <a href="tel:+919560201536">+91-9560-201-536</a> | <a href="tel:+919560339929">+91-9560-339-929</a>, <a href="tel:01204109418">0120-4109418</a></p></li>
                    <li style="list-style:disc;"><p><strong>Email:</strong> <a href="mailto:admissions@simt.net.in">admissions@simt.net.in</a>, <a href="mailto:info@simt.net.in">info@simt.net.in</a> </p></li>
                    <li style="list-style:disc;"><p><strong>Mailing Address:</strong> SITASRM Institute of Management and Technology, Plot No. 25/1, Knowledge Park III, Greater Noida, Uttar Pradesh 201310</p></li>
                    <li style="list-style:disc;"><p><strong>Website:</strong> <a target="__blank" href="https://simt.net.in">SIMT Official Website</a></p>    </li>                                 
                </div> 
            </div>            
        </div>
    </section>
</div>
@endsection

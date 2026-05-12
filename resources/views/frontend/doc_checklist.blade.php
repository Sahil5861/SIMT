@extends('frontend.layout')
@section('title', 'Admission Checklist for')

@section('css')
<link rel="stylesheet" href="{{asset('css/tabs_container.css')}}">
<link rel="stylesheet" href="{{asset('css/test-form.css')}}">

<style>    
    .main h3, .main h1{
        font-family: yale, TimesNewRoman, Times New Roman, Times, Baskerville, Georgia, serif;
        font-weight: bold;
    }



    .main p{
        /* font-family: Mallory, 'Gill Sans', 'Gill Sans MT', Calibri, Arial, sans-serif; */
        line-height: 1.6;
        font-weight: 400;
        font-size: 18px;
    }



    .banner {
        height: 73vh;
        position: relative;            
        display: flex;
        align-items: flex-start;
        justify-content: center;
        padding: 2rem;
        color: white;
    }
    .banner img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }        

    .comprehensive-data{
        display: flex;
        justify-content: center;
        align-content: center;
        gap: 20px;
        flex-wrap: wrap;
    }
    .comprehensive-data li{
        cursor: pointer;
        padding: 20px;
        width: 150px;
        text-align: center;
        background-color: var(--e-global-color-primary);
        color: #fff;        
    }
    .comprehensive-data li:hover{
        box-shadow: .1rem .1rem 10px rgba(00, 0, 0, 0.5);
    }

    @media screen and (max-width:500px){

        .comprehensive-data{
            width: 100%;
            display: flex;
            justify-content: flex-start;
            align-content: center;
            gap: 20px;
            overflow-x:  auto;            
        }
        .comprehensive-data li{
            cursor: pointer;
            padding: 8px;
            width: 70px;
            font-size: 12px;
            text-align: center;
            background-color: var(--e-global-color-primary);
            color: #fff;        
        }   
    }

    .owl-carousel .item{
        padding: 20px;
    }
    .owl-carousel .item img {
        width: 90%;
        height: 200px; /* Adjust as needed */
        object-fit: contain;
        border-radius: 10px;
        background-blend-mode: color-burn;
        mix-blend-mode: multiply;            
    } 
    .section-dark{
        position: relative;
    }

    .section-dark::before{
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        height: 100%;
        width: 100%;
        background-color: rgba(0, 0, 0, 0.6);
        z-index: 1;
    }
    .card .card-img-top{
        max-height: 344px !important;
    }

    

    .banner-content {
        position: absolute;
        z-index: 2;
        max-width: 900px;
        color: white;            
        padding: 20px;
        border-radius: 10px;
        right: 50px;
        top: 40%;
        /* transform: translateY(-50%); */
    }

</style>
@endsection

@section('main_content') 
<div data-elementor-type="wp-post" data-elementor-id="436" class="elementor elementor-436 elementor-304">
    {{-- here it is --}}      
    <div class="banner" style="background: url('../images/doc_checklist.jpg') no-repeat center center / cover;">
        <div class="banner-content">
            <h2 class="text-light" style="">Document Checklist for PGDM Admission</h2>            
            <p>Essential Documents for Seamless Enrollment and Success</p>
        </div>
    </div>
    <section class="container-lg p-4">
        {{-- <p style="font-family: Arial, Helvetica, sans-serif; margin: 30px 0 50px 0;">HOME > <span class="text-primary">ADMISSIONS</span></p> --}}
        <div class="row d-flex flex-column-reverse flex-lg-row">
            <div class="col-lg-12 main" style="font-family:Arial, Helvetica, sans-serif;">
                <h1 style="margin:20px 0; font-weight:100; line-height:1.6;">Admission Essentials</h1>                
                <h5>Get started with your journey at SERI!</h5>

                <br>
                <div class="content"> 
                    <h4>DOCUMENT CHECKLIST</h4>                   
                    <li>Class 10th & 12th Mark Sheets</li>
                    <li>Graduation Mark Sheets / Degree Certificate</li>
                    <li>Entrance Exam Scorecard (CAT, MAT, XAT, CMAT, ATMA, or GMAT)</li>
                    <li>Aadhaar Card or valid ID Proof</li>
                    <li>Transfer Certificate / migration Certificate</li>
                    <li>Category Certificate (if applying under SC/ST/OBC/EWS/PwD quotas)</li>                    
                    <li>Work Experience Certificate (if applicable)</li>                    
                    <li>Recent Passport Size Photographs.</li>
                    <li>Anti-Ragging Undertaking (required at the time of admission).</li>                    
                </div>
                
            </div>            
        </div>
    </section>
</div>
@endsection

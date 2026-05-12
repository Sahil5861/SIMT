@extends('frontend.layout')
@section('title', 'Approval Process')

<style>
    .pdf-wrapper {
    margin-top: 20px;
    border: 1px solid #e5e5e5;
    border-radius: 6px;
    overflow: hidden;
    background: #fff;
}

.pdf-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 16px;
    background-color: #f8f9fa;
    border-bottom: 1px solid #ddd;
}

.pdf-title {
    font-weight: 600;
    font-size: 15px;
    color: #222;
}

.pdf-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}

.pdf-btn {
    text-decoration: none;
    font-size: 14px;
    color: #0d6efd;
    font-weight: 500;
}

.pdf-btn:hover {
    text-decoration: underline;
}

.pdf-separator {
    color: #999;
}

.pdf-frame {
    width: 100%;
    height: 50vh;
    border: none;
}

.pdf-frame::-webkit-scrollbar {
    width: 8px;
}

.pdf-frame::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.pdf-frame::-webkit-scrollbar-thumb {
    background: #b0b0b0;
    border-radius: 10px;
}

.pdf-frame::-webkit-scrollbar-thumb:hover {
    background: #888;
}


.elementor-1184 .elementor-element.elementor-element-c059924 img{
    height: 700px !important;
}

/* Mobile Optimization */
@media (max-width: 768px) {
    .pdf-frame {
        height: 60vh;
    }
}

</style>

@section('main_content')   
<div data-elementor-type="wp-post" data-elementor-id="1184" class="elementor elementor-1184" style="background-color: #fff;">
    <div class="elementor-element elementor-element-9c0d281 e-flex e-con-boxed e-con e-parent e-lazyloaded" style="background-image: url('../images/red_buildings_households.webp')"
        data-id="9c0d281" data-element_type="container"
        data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
        <div class="e-con-inner">
            <div class="elementor-element elementor-element-3871437 e-con-full e-flex e-con e-child"
                data-id="3871437" data-element_type="container">
                <div class="elementor-element elementor-element-72ef988 elementor-widget elementor-widget-heading animated fadeInDown"
                    data-id="72ef988" data-element_type="widget"
                    data-settings="{&quot;_animation&quot;:&quot;fadeInDown&quot;}"
                    data-widget_type="heading.default">
                    <div class="elementor-widget-container">
                        <h1 class="elementor-heading-title elementor-size-default">AICTE Approvals</h1>
                    </div>
                </div>
                <div class="elementor-element elementor-element-8765ec4 elementor-widget elementor-widget-heading animated fadeInLeft"
                    data-id="8765ec4" data-element_type="widget"
                    data-settings="{&quot;_animation&quot;:&quot;fadeInLeft&quot;}"
                    data-widget_type="heading.default">
                    <div class="elementor-widget-container">
                        {{-- <h3 class="elementor-heading-title" style="font-size: 30px;">Welcome to</h3>
                        <br> --}}
                        <h2 class="elementor-heading-title elementor-size-default">{{ENV('COLLEGE_NAME')}} ({{env('COLLEGE_NAME_SHORT')}})</h2>
                    </div>
                </div>
                <div class="elementor-element elementor-element-18bcc94 e-flex e-con-boxed e-con e-child"
                    data-id="18bcc94" data-element_type="container">
                    <div class="e-con-inner">
                        <div class="elementor-element elementor-element-61ad27f elementor-widget__width-initial elementor-widget-divider--view-line elementor-widget elementor-widget-divider animated fadeInUp"
                            data-id="61ad27f" data-element_type="widget"
                            data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}"
                            data-widget_type="divider.default">
                            <div class="elementor-widget-container">
                                <div class="elementor-divider">
                                    <span class="elementor-divider-separator">
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-162d4ad elementor-widget-mobile__width-initial elementor-widget elementor-widget-text-editor animated fadeInRight"
                            data-id="162d4ad" data-element_type="widget"
                            data-settings="{&quot;_animation&quot;:&quot;fadeInRight&quot;}"
                            data-widget_type="text-editor.default">
                            <div class="elementor-widget-container">
                                <p>{{env('COLLEGE_NAME')}}, is a premier technical institution committed to delivering quality education in engineering and technology in accordance with national academic standards.The institute is approved by the All India Council for Technical Education (AICTE), Government of India, and operates in full compliance with the norms, guidelines, and regulations prescribed by AICTE from time to time.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="elementor-element elementor-element-023796d e-flex e-con-boxed e-con e-parent e-lazyloaded"
        data-id="023796d" data-element_type="container">
        {{-- <div class="e-con-inner">
            <div class="elementor-element elementor-element-e33acf4 e-con-full e-flex e-con e-child"
                data-id="e33acf4" data-element_type="container">
                <div class="elementor-element elementor-element-c059924 elementor-invisible elementor-widget elementor-widget-image"
                    data-id="c059924" data-element_type="widget"
                    data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="image.default">
                    <div class="elementor-widget-container">
                        <img decoding="async" width="1080" height="100%"
                            src="{{asset('images/aicte.avif')}}"
                            class="attachment-full size-full wp-image-1253" alt=""                            
                            sizes="(max-width: 1080px) 100vw, 1080px">
                    </div>
                </div>
                
            </div>
            <div class="elementor-element elementor-element-61a7bf0 e-con-full e-flex e-con e-child"
                data-id="61a7bf0" data-element_type="container">
                <div class="elementor-element elementor-element-2051bf3 elementor-invisible elementor-widget elementor-widget-elementskit-heading"
                    data-id="2051bf3" data-element_type="widget"
                    data-settings="{&quot;_animation&quot;:&quot;fadeInRight&quot;}"
                    data-widget_type="elementskit-heading.default">
                    <div class="elementor-widget-container">
                        <div class="ekit-wid-con">                           
                            <div
                                class="ekit-heading elementskit-section-title-wraper text_left ekit_heading_tablet- ekit_heading_mobile-">
                                
                                <h2 class="ekit-heading--title elementskit-section-title">
                                    AICTE Approved Institution
                                </h2>

                                <h3 class="ekit-heading--subtitle elementskit-section-subtitle">
                                    Ensuring quality technical education in compliance with AICTE norms and standards.
                                </h3>

                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="pdf-wrapper">
                    
                    <div class="pdf-toolbar">
                        <span class="pdf-title">AICTE Approval Letter</span>

                        <div class="pdf-actions">        
                            <a href="{{ asset('approval.PDF') }}" target="_blank" class="pdf-btn">
                                Open in New Tab
                            </a>

                            <span style="font-weight: bold">|</span>

                            <a href="{{ asset('approval.PDF') }}" download class="pdf-btn">
                                Download
                            </a>
                        </div>
                    </div>
                    
                    <iframe 
                        src="{{ asset('approval.PDF') }}"
                        class="pdf-frame"
                        width="100%"
                        height="600px"
                        title="AICTE Approval Letter">
                    </iframe>

                </div>

            </div>
        </div> --}}

        {{-- <div class="e-con-inner">

            <!-- LEFT IMAGE SECTION -->
            <div class="elementor-element elementor-element-e33acf4 e-con-full e-flex e-con e-child"
                data-id="e33acf4" data-element_type="container">

                <div class="elementor-element elementor-element-c059924 elementor-invisible elementor-widget elementor-widget-image"
                    data-id="c059924" data-element_type="widget"
                    data-settings='{"_animation":"fadeInUp"}'
                    data-widget_type="image.default">

                    <div class="elementor-widget-container">
                        <img 
                            decoding="async"
                            src="{{ asset('images/aicte.avif') }}"
                            class="attachment-full size-full"
                            alt="AICTE Approved Institution"
                            width="1080"
                            height="700">
                    </div>

                </div>
            </div>

            <!-- RIGHT CONTENT SECTION -->
            <div class="elementor-element elementor-element-61a7bf0 e-con-full e-flex e-con e-child"
                data-id="61a7bf0" data-element_type="container">

                <!-- HEADING -->
                <div class="elementor-element elementor-element-2051bf3 elementor-invisible elementor-widget elementor-widget-elementskit-heading"
                    data-id="2051bf3" data-element_type="widget"
                    data-settings='{"_animation":"fadeInRight"}'
                    data-widget_type="elementskit-heading.default">

                    <div class="elementor-widget-container">
                        <div class="ekit-wid-con">
                            <div class="ekit-heading elementskit-section-title-wraper text_left">

                                <h2 class="ekit-heading--title elementskit-section-title">
                                    AICTE Approved Institution
                                </h2>

                                <h3 class="ekit-heading--subtitle elementskit-section-subtitle">
                                    SIMT - LOA - 2025 - 26
                                </h3>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- PDF VIEWER SECTION -->
                <div class="pdf-wrapper">

                    <!-- Toolbar -->
                    <div class="pdf-toolbar">
                        <span class="pdf-title">AICTE Approval Letter</span>

                        <div class="pdf-actions">
                            <a href="{{ asset('approval.pdf') }}" target="_blank" class="pdf-btn">
                                Open in New Tab
                            </a>

                            <span class="pdf-separator">|</span>

                            <a href="{{ asset('approval.pdf') }}" download class="pdf-btn">
                                Download
                            </a>
                        </div>
                    </div>

                    <!-- PDF IFRAME -->
                    <iframe
                        src="{{ asset('approval.pdf') }}"
                        class="pdf-frame"
                        title="AICTE Approval Letter">
                    </iframe>

                </div>

            </div>

        </div> --}}

        <div class="container py-4">

            <!-- HEADING -->
            <div class="row mb-3">
                <div class="col-12">
                    <h2 class="fw-bold mb-1">
                        AICTE APPROVAL PROCESS
                    </h2>
                    <h5 class="text-muted">
                        Letter of Approval – 2025 – 26
                    </h5>
                </div>
            </div>

            <!-- PDF VIEWER -->
            <div class="row">
                <div class="col-12">

                    <div class="pdf-wrapper">

                        <!-- Toolbar -->
                        <div class="pdf-toolbar">
                            <span class="pdf-title">AICTE Approval Letter</span>

                            <div class="pdf-actions">
                                <a href="{{ asset('approval.pdf') }}" target="_blank" class="pdf-btn">
                                    Open in New Tab
                                </a>

                                <span class="pdf-separator">|</span>

                                <a href="{{ asset('approval.pdf') }}" download class="pdf-btn">
                                    Download
                                </a>
                            </div>
                        </div>

                        <!-- PDF IFRAME -->
                        <iframe
                            src="{{ asset('approval.pdf') }}"
                            class="pdf-frame"
                            title="AICTE Approval Letter">
                        </iframe>

                    </div>

                </div>
            </div>

        </div>



    </div>    
    

</div>
@endsection
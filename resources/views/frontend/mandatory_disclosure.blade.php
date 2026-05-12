@extends('frontend.layout')
@section('title', 'Mandatory Disclosure')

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
                        <h1 class="elementor-heading-title elementor-size-default">MANDATORY DISCLOSURE</h1>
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
                                <p>{{env('COLLEGE_NAME')}}, is a premier technical institution committed to delivering quality education in engineering and technology in accordance with national academic standards.The institute is approved by the  Government of India, and operates in full compliance with the norms, guidelines.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="elementor-element elementor-element-023796d e-flex e-con-boxed e-con e-parent e-lazyloaded"
        data-id="023796d" data-element_type="container">
        

        <div class="container py-4">

            <!-- HEADING -->
            <div class="row mb-3">
                <div class="col-12">
                    <h2 class="fw-bold mb-1">
                        MANDATORY DISCLOSURE
                    </h2>
                    <h5 class="text-muted">
                        Will be updated shortly
                    </h5>
                </div>
            </div>
        </div>



    </div>    
    

</div>
@endsection
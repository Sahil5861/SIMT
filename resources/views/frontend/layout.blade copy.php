@php
    $route = request()->path();

    // dd($route);exit;

    $page = \App\Models\WebPages::where('route', $route)->first();

    if ($page) {
        $page_key = $page->page_key;
        $page_data = \App\Models\SEOPages::where('page_name', $page_key)->first();
    }

    $site_settings = \App\Models\SiteSeting::first();

@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">


    @if (isset($current_blog))
    <title>{{ $current_blog->meta_title }}</title>
    <meta name="keywords" content="{{ $current_blog->meta_keywords }}">
    <meta name="title" content="{{ $current_blog->meta_title }}">
    <meta name="description" content="{{ $current_blog->meta_description ?? 'Default Description' }}">   


    <meta property="og:title" content="{{ $current_blog->meta_title ?? 'Default Title' }}">
    <meta property="og:description" content="{{ $current_blog->meta_description ?? 'Default Description' }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ isset($blog_image) ? asset($blog_image) : '' }}?v=2">
    <meta property="og:type" content="article">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1" />


    <!-- Twitter Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta property="twitter:domain" content="simt.net.in">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="{{ $current_blog->meta_title ?? 'Default Title' }}"/>
    <meta name="twitter:description" content="{{ $current_blog->meta_description ?? 'Default Description' }}">
    <meta name="twitter:image" content="{{ isset($blog_image) ? asset($blog_image) : '' }}?v=2">


    <meta name="author" content="SITASRM" />
    <meta name="email" content="info@simt.net.in" />
    <meta name="googlebot" content="index, follow" />
    <meta name="yahooSeeker" content="index, follow" />

    <meta name="msnbot" content="index, follow" />
    <meta name="Rating" content="General" />
    <meta name="Revisit-after" content="7 Days" />
    <meta name="publisher" content="SITASRM - SIMT"/>
    <link rel="canonical" href="{{ url()->current() }}" />
    @endif
    {{-- new tags --}}
    @if (isset($page_data))
        {!! $page_data->page_script !!}
    @endif

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ asset($site_settings->site_logo) }}?v=2">

    {{-- Preconnect --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    {{-- RSS / API Links --}}
    <link rel="alternate" type="application/rss+xml" title="Edupreme » Feed"
        href="https://tebewebe.online/edupreme/feed/">
    <link rel="alternate" type="application/rss+xml" title="Edupreme » Comments Feed"
        href="https://tebewebe.online/edupreme/comments/feed/">
    <link rel="https://api.w.org/" href="https://tebewebe.online/edupreme/wp-json/">
    <link rel="EditURI" type="application/rsd+xml" title="RSD"
        href="https://tebewebe.online/edupreme/xmlrpc.php?rsd">
        
        
    <link rel="alternate" title="oEmbed (JSON)" type="application/json+oembed"
        href="https://tebewebe.online/edupreme/wp-json/oembed/1.0/embed?url=https%3A%2F%2Ftebewebe.online%2Fedupreme%2Ftemplate-kit%2Fhomepage%2F">
    <link rel="alternate" title="oEmbed (XML)" type="text/xml+oembed"
        href="https://tebewebe.online/edupreme/wp-json/oembed/1.0/embed?url=https%3A%2F%2Ftebewebe.online%2Fedupreme%2Ftemplate-kit%2Fhomepage%2F&amp;format=xml">
    <meta name="generator"
        content="Elementor 3.27.2; features: e_font_icon_svg, additional_custom_breakpoints; settings: css_print_method-external, google_font-enabled, font_display-auto">

    {{-- ========== ALL CSS ========== --}}

    {{-- Elementor Core CSS --}}
    <link rel="stylesheet" href="{{ asset('css/video-overlay.css') }}?v=2"   media="all">
    <link rel="stylesheet" id="elementor-frontend-css" href="{{ asset('css/frontend.min.css') }}?v=2" media="all">
    <link rel="stylesheet" id="elementor-post-32-css" href="{{ asset('css/post-32.css') }}?v=2" media="all">
    <link rel="stylesheet" id="elementor-post-312-css" href="{{ asset('css/post-312.css') }}?v=2" media="all">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>     --}}


    {{-- Internal CSS --}}
    <link rel="stylesheet" href="{{ asset('css/global_style_inline_css.css') }}">
    <link rel="stylesheet" id="template-kit-export-css" href="{{ asset('css/template-kit-export-public.css') }}" media="all">
    {{-- <link rel="stylesheet" id="cute-alert-css" href="{{ asset('css/style.css') }}" media="all"> --}}
    {{-- <link rel="stylesheet" id="text-editor-style-css" href="{{ asset('css/text-editor.css') }}" media="all"> --}}
    {{-- <link rel="stylesheet" id="hello-elementor-css" href="{{ asset('css/all.min.css') }}?v=2" media="all"> --}}
    <link rel="stylesheet" href="{{ asset('css/apple-webkit.min.css') }}" media="all">
    <link rel="stylesheet" href="{{ asset('css/e-animation-grow.min.css') }}" media="all">
    <link rel="stylesheet" href="{{ asset('css/style.min.css') }}" media="all">
    <link rel="stylesheet" id="hello-elementor-theme-style-css" href="{{ asset('css/theme.min.css') }}" media="all">
    <link rel="stylesheet" id="hello-elementor-header-footer-css" href="{{ asset('css/header-footer.min.css') }}" media="all">
    <link rel="stylesheet" id="elementor-post-6-css" href="{{ asset('css/post-6.css') }}" media="all">
    <link rel="stylesheet" id="widget-heading-css" href="{{ asset('css/widget-heading.min.css') }}" media="all">
    <link rel="stylesheet" id="widget-text-editor-css" href="{{ asset('css/widget-text-editor.min.css') }}" media="all">
    <link rel="stylesheet" id="e-animation-fadeIn-css" href="{{ asset('css/fadeIn.min.css') }}" media="all">
    <link rel="stylesheet" id="e-animation-fadeInLeft-css" href="{{ asset('css/fadeInLeft.min.css') }}" media="all">
    <link rel="stylesheet" id="e-animation-fadeInRight-css" href="{{ asset('css/fadeInRight.min.css') }}" media="all">
    <link rel="stylesheet" id="e-animation-fadeInUp-css" href="{{ asset('css/fadeInUp.min.css') }}" media="all">
    <link rel="stylesheet" id="e-animation-fadeInDown-css" href="{{ asset('css/fadeInDown.min.css') }}" media="all">
    {{-- <link rel="stylesheet" href="{{ asset('css/v4-shims.min.css') }}" media="all"> --}}
    {{-- <link rel="stylesheet" id="widget-image-css" href="{{ asset('css/widget-image.min.css') }}" media="all"> --}}
    {{-- <link rel="stylesheet" id="widget-spacer-css" href="{{ asset('css/widget-spacer.min.css') }}" media="all"> --}}
    {{-- <link rel="stylesheet" id="widget-counter-css" href="{{ asset('css/widget-counter.min.css') }}" media="all"> --}}
    {{-- <link rel="stylesheet" id="widget-divider-css" href="{{ asset('css/widget-divider.min.css') }}" media="all"> --}}
    {{-- <link rel="stylesheet" id="widget-testimonial-css" href="{{ asset('css/widget-testimonial.min.css') }}" media="all"> --}}
    {{-- <link rel="stylesheet" id="widget-icon-box-css" href="{{ asset('css/widget-icon-box.min.css') }}" media="all"> --}}
    {{-- <link rel="stylesheet" id="widget-icon-list-css" href="{{ asset('css/widget-icon-list.min.css') }}" media="all"> --}}
    {{-- <link rel="stylesheet" id="mediaelement-css" href="{{ asset('css/mediaelementplayer-legacy.min.css') }}" media="all"> --}}
    {{-- <link rel="stylesheet" id="wp-mediaelement-css" href="{{ asset('css/wp-mediaelement.min.css') }}" media="all"> --}}
    <link rel="stylesheet" id="elementor-post-304-css" href="{{ asset('css/post-304.css') }}" media="all">
    <link rel="stylesheet" id="elementor-post-1184-css" href="{{ asset('css/post-1184.css') }}?v=1.1" media="all">
    {{-- <link rel="stylesheet" id="elementor-post-2112-css" href="{{ asset('css/post-2112.css') }}" media="all">
    <link rel="stylesheet" id="elementor-post-898-css" href="{{ asset('css/post-898.css') }}" media="all">
    <link rel="stylesheet" id="elementor-post-436-css" href="{{ asset('css/post-436.css') }}" media="all"> --}}
    {{-- <link rel="stylesheet" id="ekit-widget-styles-css" href="{{ asset('css/widget-styles.css') }}" media="all"> --}}
    {{-- <link rel="stylesheet" id="ekit-widget-social-css" href="{{ asset('css/widget-social-icons.min.css') }}" media="all"> --}}
    <link rel="stylesheet" id="ekit-responsive-css" href="{{ asset('css/responsive.css') }}" media="all">
    <link rel="stylesheet" id="google-fonts-1-css" href="{{ asset('css/css') }}" media="all">
    {{-- <link rel="stylesheet" id="elementor-icons-ekiticons-css" href="{{ asset('css/ekiticons.css') }}" media="all"> --}}    
    <link rel="stylesheet" href="{{ asset('css/banner.css') }}">


    {{-- <link rel="stylesheet" href="{{ asset('css/broucher-popup.css') }}" media="all"> --}}
    <link rel="preload"
      href="{{ asset('css/broucher-popup.css') }}"
      as="style"
      onload="this.onload=null;this.rel='stylesheet'">

    <noscript>
    <link rel="stylesheet"
        href="{{ asset('css/broucher-popup.css') }}">
    </noscript>

    {{-- Owl Carousel CSS --}}
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"> --}}

    <link rel="stylesheet" href="{{ asset('css/layouts.min.css') }}?v=2">

    @if (!session('applicant_logged_in'))
    <link rel="stylesheet" href="{{ asset('css/custom-modal.css') }}?v=3">
    @endif 
    @yield('css')

    {{-- ========== INLINE STYLES ========== --}}
    

    {{-- ========== HEAD SCRIPTS (only config/inline — no blocking JS) ========== --}}

    <!-- Google Tag Manager -->
    <script defer>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-5NNRCLJL');
    </script>
    <!-- End Google Tag Manager -->

    {{-- Emoji detection script (inline, must stay in head) --}}
    <script>
        window._wpemojiSettings = {
            "baseUrl": "https:\/\/s.w.org\/images\/core\/emoji\/15.0.3\/72x72\/",
            "ext": ".png",
            "svgUrl": "https:\/\/s.w.org\/images\/core\/emoji\/15.0.3\/svg\/",
            "svgExt": ".svg",
            "source": {
                "concatemoji": "https:\/\/tebewebe.online\/edupreme\/wp-includes\/js\/wp-emoji-release.min.js?ver=ed3f10f838a351563df2b55103f4defe"
            }
        };
        /*! This file is auto-generated */
        !function(i, n) {
            var o, s, e;
            function c(e) { try { var t = { supportTests: e, timestamp: (new Date).valueOf() }; sessionStorage.setItem(o, JSON.stringify(t)) } catch (e) {} }
            function p(e, t, n) { e.clearRect(0, 0, e.canvas.width, e.canvas.height), e.fillText(t, 0, 0); var t = new Uint32Array(e.getImageData(0, 0, e.canvas.width, e.canvas.height).data), r = (e.clearRect(0, 0, e.canvas.width, e.canvas.height), e.fillText(n, 0, 0), new Uint32Array(e.getImageData(0, 0, e.canvas.width, e.canvas.height).data)); return t.every(function(e, t) { return e === r[t] }) }
            function u(e, t, n) { switch (t) { case "flag": return n(e, "\ud83c\udff3\ufe0f\u200d\u26a7\ufe0f", "\ud83c\udff3\ufe0f\u200b\u26a7\ufe0f") ? !1 : !n(e, "\ud83c\uddfa\ud83c\uddf3", "\ud83c\uddfa\u200b\ud83c\uddf3") && !n(e, "\ud83c\udff4\udb40\udc67\udb40\udc62\udb40\udc65\udb40\udc6e\udb40\udc67\udb40\udc7f", "\ud83c\udff4\u200b\udb40\udc67\u200b\udb40\udc62\u200b\udb40\udc65\u200b\udb40\udc6e\u200b\udb40\udc67\u200b\udb40\udc7f"); case "emoji": return !n(e, "\ud83d\udc26\u200d\u2b1b", "\ud83d\udc26\u200b\u2b1b") } return !1 }
            function f(e, t, n) { var r = "undefined" != typeof WorkerGlobalScope && self instanceof WorkerGlobalScope ? new OffscreenCanvas(300, 150) : i.createElement("canvas"), a = r.getContext("2d", { willReadFrequently: !0 }), o = (a.textBaseline = "top", a.font = "600 32px Arial", {}); return e.forEach(function(e) { o[e] = t(a, e, n) }), o }
            function t(e) { var t = i.createElement("script"); t.src = e, t.defer = !0, i.head.appendChild(t) }
            "undefined" != typeof Promise && (o = "wpEmojiSettingsSupports", s = ["flag", "emoji"], n.supports = { everything: !0, everythingExceptFlag: !0 }, e = new Promise(function(e) { i.addEventListener("DOMContentLoaded", e, { once: !0 }) }), new Promise(function(t) { var n = function() { try { var e = JSON.parse(sessionStorage.getItem(o)); if ("object" == typeof e && "number" == typeof e.timestamp && (new Date).valueOf() < e.timestamp + 604800 && "object" == typeof e.supportTests) return e.supportTests } catch (e) {} return null }(); if (!n) { if ("undefined" != typeof Worker && "undefined" != typeof OffscreenCanvas && "undefined" != typeof URL && URL.createObjectURL && "undefined" != typeof Blob) try { var e = "postMessage(" + f.toString() + "(" + [JSON.stringify(s), u.toString(), p.toString()].join(",") + "));", r = new Blob([e], { type: "text/javascript" }), a = new Worker(URL.createObjectURL(r), { name: "wpTestEmojiSupports" }); return void(a.onmessage = function(e) { c(n = e.data), a.terminate(), t(n) }) } catch (e) {} c(n = f(s, u, p)) } t(n) }).then(function(e) { for (var t in e) n.supports[t] = e[t], n.supports.everything = n.supports.everything && n.supports[t], "flag" !== t && (n.supports.everythingExceptFlag = n.supports.everythingExceptFlag && n.supports[t]); n.supports.everythingExceptFlag = n.supports.everythingExceptFlag && !n.supports.flag, n.DOMReady = !1, n.readyCallback = function() { n.DOMReady = !0 } }).then(function() { return e }).then(function() { var e; n.supports.everything || (n.readyCallback(), (e = n.source || {}).concatemoji ? t(e.concatemoji) : e.wpemoji && e.twemoji && (t(e.twemoji), t(e.wpemoji))) }))
        }((window, document), window._wpemojiSettings);
    </script>

    {{-- Elementor config (must come before frontend.min.js) --}}
    <script id="elementor-frontend-js-before">
        var elementorFrontendConfig = {
            "environmentMode": { "edit": false, "wpPreview": false, "isScriptDebug": false },
            "i18n": {
                "shareOnFacebook": "Share on Facebook", "shareOnTwitter": "Share on Twitter",
                "pinIt": "Pin it", "download": "Download", "downloadImage": "Download image",
                "fullscreen": "Fullscreen", "zoom": "Zoom", "share": "Share",
                "playVideo": "Play Video", "previous": "Previous", "next": "Next", "close": "Close",
                "a11yCarouselPrevSlideMessage": "Previous slide",
                "a11yCarouselNextSlideMessage": "Next slide",
                "a11yCarouselFirstSlideMessage": "This is the first slide",
                "a11yCarouselLastSlideMessage": "This is the last slide",
                "a11yCarouselPaginationBulletMessage": "Go to slide"
            },
            "is_rtl": false,
            "breakpoints": { "xs": 0, "sm": 480, "md": 768, "lg": 1025, "xl": 1440, "xxl": 1600 },
            "responsive": {
                "breakpoints": {
                    "mobile": { "label": "Mobile Portrait", "value": 767, "default_value": 767, "direction": "max", "is_enabled": true },
                    "mobile_extra": { "label": "Mobile Landscape", "value": 880, "default_value": 880, "direction": "max", "is_enabled": false },
                    "tablet": { "label": "Tablet Portrait", "value": 1024, "default_value": 1024, "direction": "max", "is_enabled": true },
                    "tablet_extra": { "label": "Tablet Landscape", "value": 1200, "default_value": 1200, "direction": "max", "is_enabled": false },
                    "laptop": { "label": "Laptop", "value": 1366, "default_value": 1366, "direction": "max", "is_enabled": false },
                    "widescreen": { "label": "Widescreen", "value": 2400, "default_value": 2400, "direction": "min", "is_enabled": false }
                },
                "hasCustomBreakpoints": false
            },
            "version": "3.27.2",
            "is_static": false,
            "experimentalFeatures": {
                "e_font_icon_svg": true, "additional_custom_breakpoints": true, "container": true,
                "e_swiper_latest": true, "e_onboarding": true, "hello-theme-header-footer": true,
                "home_screen": true, "landing-pages": true, "nested-elements": true,
                "editor_v2": true, "link-in-bio": true, "floating-buttons": true
            },
            "urls": {
                "assets": "https:\/\/tebewebe.online\/edupreme\/wp-content\/plugins\/elementor\/assets\/",
                "ajaxurl": "https:\/\/tebewebe.online\/edupreme\/wp-admin\/admin-ajax.php",
                "uploadUrl": "https:\/\/tebewebe.online\/edupreme\/wp-content\/uploads\/sites\/63"
            },
            "nonces": { "floatingButtonsClickTracking": "aae2858eba" },
            "settings": { "page": [], "editorPreferences": [] },
            "kit": {
                "active_breakpoints": ["viewport_mobile", "viewport_tablet"],
                "global_image_lightbox": "yes", "lightbox_enable_counter": "yes",
                "lightbox_enable_fullscreen": "yes", "lightbox_enable_zoom": "yes",
                "lightbox_enable_share": "yes", "lightbox_title_src": "title",
                "lightbox_description_src": "description", "hello_header_logo_type": "title",
                "hello_header_menu_layout": "horizontal", "hello_footer_logo_type": "logo"
            },
            "post": {
                "id": 1184,
                "title": "About%20Us%20%E2%80%93%20Edupreme",
                "excerpt": "",
                "featuredImage": "https:\/\/tebewebe.online\/edupreme\/wp-content\/uploads\/sites\/63\/2023\/12\/About-Us-439x1024.jpg"
            }
        };
    </script>

    {{-- ElementsKit config --}}
    <script id="elementskit-elementor-js-extra">
        var ekit_config = {
            "ajaxurl": "https:\/\/tebewebe.online\/edupreme\/wp-admin\/admin-ajax.php",
            "nonce": "7e255b411d"
        };
    </script>

    <script>
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window, document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '2495282210887486');
        fbq('track', 'PageView');
    </script>

    

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body
    data-rsssl="1"
    class="envato_tk_templates-template envato_tk_templates-template-elementor_header_footer single single-envato_tk_templates postid-304 wp-embed-responsive theme-default elementor-default elementor-template-full-width elementor-kit-6 elementor-page elementor-page-304 e--ua-blink e--ua-chrome e--ua-webkit"
    data-elementor-device-mode="desktop">

    <!-- Google Tag Manager (noscript) -->
    <noscript>
        <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5NNRCLJL"
            height="0" width="0" style="display:none;visibility:hidden"></iframe>
    </noscript>
    <!-- End Google Tag Manager (noscript) -->


    <noscript><img height="1" width="1" style="display:none"
        src="https://www.facebook.com/tr?id=2495282210887486&ev=PageView&noscript=1"/>
    </noscript>

    <div id="content">
        @include('frontend.includes.header')
        {{-- main code start --}}
        <div class="section_box">
            @yield('main_content')
        </div>
        {{-- main code end --}}
        @include('frontend.includes.footer')
    </div>

    <!-- Fixed Apply Now Button -->
    <div class="apply-btn" onclick="openPopup()">Enquiry</div>
    {{-- Font Awesome (body ke baad, blocking nahi karega) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">


    <div class="social-sidebar">
        <ul>
            <li title="Facebook"><a target="__blank" href="{{ env('FACEBOOK_LINK') }}" class="e-s-i"><i class="bi bi-facebook"></i></a></li>
            <li title="Twitter"><a target="__blank" href="{{ env('TWITTER_LINK') }}" class="e-s-i"><i class="bi bi-twitter-x"></i></a></li>
            <li title="Linkedin"><a target="__blank" href="{{ env('LINKEDIN_LINK') }}" class="e-s-i"><i class="bi bi-linkedin"></i></a></li>
            <li title="Instagram"><a target="__blank" href="{{ env('INSTAGRAM_LINK') }}" class="e-s-i"><i class="bi bi-instagram"></i></a></li>
            {{-- <li title="Youtube"><a target="__blank" href="#" class="e-s-i"><i class="bi bi-youtube"></i></a></li> --}}
        </ul>
    </div>

    @include('frontend.popup')
    @include('frontend.broucherpopup')
    
    @if (!session('applicant_logged_in'))
    @include('frontend.custom-admission-modal')
    @endif
        

    {{-- ========== ALL JS (body ke end mein) ========== --}}

    {{-- jQuery (sabse pehle) --}}    
    {{-- <script src="{{ asset('js/jquery.min.js') }}"></script> --}}
    {{-- <script src="{{ asset('js/jquery-migrate.min.js') }}"></script> --}}

    {{-- Elementor core scripts --}}
    <script src="{{ asset('js/webpack.runtime.min.js') }}" id="elementor-webpack-runtime-js"></script>
    {{-- <script src="{{ asset('js/frontend-modules.min.js') }}" id="elementor-frontend-modules-js"></script> --}}
    <script src="{{ asset('js/core.min.js') }}" id="core-js"></script>
    <script src="{{ asset('js/frontend.min.js') }}" id="frontend-script-js"></script>

    {{-- Media --}}
    {{-- <script src="{{ asset('js/mediaelement-and-player.min.js') }}"></script> --}}
    {{-- <script src="{{ asset('js/mediaelement-migrate.min.js') }}"></script> --}}
    {{-- <script src="{{ asset('js/wp-mediaelement.min.js') }}"></script> --}}

    {{-- Misc WP --}}
    {{-- <script src="{{ asset('js/wp-emoji-release.min.js') }}"></script> --}}
    <script src="{{ asset('js/template-kit-export-public.js') }}"></script>

    {{-- Animation / icons --}}
    <script src="{{ asset('js/animate-circle.min.js') }}"></script>
    {{-- <script src="{{ asset('js/v4-shims.min.js') }}"></script> --}}

    {{-- Elementor plugin scripts --}}
    <script defer src="{{ asset('js/elementor.js') }}" id="elementor-js"></script>
    <script defer src="{{ asset('js/hello-frontend.min.js') }}" id="hello-theme-frontend-js"></script>
    <script defer src="{{ asset('js/frontend-script.js') }}" id="elementskit-framework-js-frontend-js"></script>

    <script id="elementskit-framework-js-frontend-js-after">
        var elementskit = {
            resturl: 'https://tebewebe.online/edupreme/wp-json/elementskit/v1/',
        }
    </script>

    {{-- <script src="{{ asset('js/widget-scripts.js') }}" id="ekit-widget-scripts-js"></script> --}}
    <script defer src="{{ asset('js/jquery-numerator.min.js') }}" id="jquery-numerator-js"></script>
    
    {{-- Popup / overlay scripts --}}
    <script defer src="{{ asset('js/broucher-popup.js') }}?v=2"></script>
    <script defer src="{{ asset('js/cute-alert.js') }}?v=2" id="cute-alert-js"></script>
    <script defer src="{{ asset('js/common-script.js') }}?v=2" id="common-script-js"></script>

    {{-- Owl Carousel JS --}}
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script> --}}

    

    <!--Start of Tawk.to Script-->
    {{-- <script type="text/javascript">
        if (window.innerWidth > 800) {
            var Tawk_API = Tawk_API || {}, Tawk_LoadStart = new Date();
            (function() {
                var s1 = document.createElement("script"),
                    s0 = document.getElementsByTagName("script")[0];
                s1.async = true;
                s1.src = 'https://embed.tawk.to/67f8ba7409f119190daf1e18/1iohpgm80';
                s1.charset = 'UTF-8';
                s1.setAttribute('crossorigin', '*');
                s0.parentNode.insertBefore(s1, s0);
            })();
        }
    </script> --}}
    <!--End of Tawk.to Script-->

    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @yield('target-x')

</body>

</html>
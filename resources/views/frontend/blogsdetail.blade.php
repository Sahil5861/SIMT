@extends('frontend.layout')

@section('title', $blog->blog_title)

@section('css')
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

<style>
    /* HERO */
    .blog-hero{
        height: 450px;
        background-size: cover;
        background-position: center;
        position: relative;
    }

    .hero-overlay{
        background: linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(0,0,0,0.7));
        height: 100%;
    }

    /* OVERLAP SECTION */
    .blog-overlap-wrapper{
        margin-top: -120px;
        position: relative;
        z-index: 2;
    }

    /* WHITE CARD */
    .blog-overlap-card{
        background:#fff;
        padding:50px;
        border-radius:8px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.08);
        position: relative;
    }

    /* CATEGORY */
    .blog-category{
        font-size:14px;
        color:#777;
    }

    .category-badge{
        font-weight: 600;
    }

    .category-badge:hover{
        color: var(--e-global-color-primary);
    }



    /* TITLE */
    .blog-title{
        font-size:38px;
        font-weight:700;
        line-height:1.3;
        margin:15px 0;
        padding-right: 40px;
    }

    /* META */
    .blog-meta{
        font-size:14px;
        color:#777;
        margin-bottom:20px;
    }

    /* INTRO */
    .blog-intro{
        font-size:16px;
        color:#555;
        line-height:1.8;
    }

    /* DATE BADGE */
    .blog-date-badge{
        position:absolute;
        top:0px;
        right:0px;
        background: var(--e-global-color-primary) !important;
        color:#fff;
        padding:18px 16px;
        text-align:center;
        font-weight:600;
        /* border-radius:6px; */
        font-size:20px;
    }

    .blog-date-badge span{
        display:block;
        font-size:12px;
        margin-top:4px;
    }

    /* SHARE BUTTONS */
    .share-buttons{
        display:flex;
        gap:10px;
        margin:25px 0;
        flex-wrap:wrap;    
    }

    .share-buttons a{
        color: #fff !important;
    }

    .share{
        padding:8px 16px;
        border-radius:4px;
        color:#fff;
        text-decoration:none;
        font-size:14px;
        transition:0.3s;
    }

    .share:hover{
        opacity:0.8;
    }

    .share.fb{ background:#3b5998; }
    .share.insta{
        background: linear-gradient(
            45deg,
            #f09433,
            #e6683c,
            #dc2743,
            #cc2366,
            #bc1888
        );
        color:#fff;
    }
    .share.tw{ background:#000; }
    .share.wa{ background:#25D366; }
    .share.li{ background:#0077b5; }

    .views{
        background:#eee;
        padding:8px 16px;
        border-radius:4px;
        font-size:14px;
    }

    /* BLOG CONTENT */
    .main-blog{
        font-size:16px;
        line-height:1.9;
        color:#333;
    }

    /* RIGHT FORM */
    .apply-form-card{
        background:#fff;
        padding:30px;
        /* border-radius:8px; */
        position: sticky;
        top:100px;
        box-shadow:0,1rem 0.1rem 10px rgba(0,0,0,0.05);
    }

    .apply-form-card h5{
        font-weight:600;
        margin-bottom:20px;
    }

    .cumment-btn{
        padding: 20px !important;
        background-color: var(--e-global-color-primary) !important;
    }

    .main-blog a{
        color: var(--e-global-color-accent) !important;
        font-weight: 600;
    }
</style>

@endsection

@section('main_content')   
<div data-elementor-type="wp-post" class="elementor">

    {{-- BLOG HERO BANNER --}}
    <section class="blog-hero" style="background-image: url('{{ asset($blog->image) }}');">
        <div class="hero-overlay"></div>
    </section>


    {{-- MAIN SECTION --}}
    <section class="container-lg blog-overlap-wrapper">
        <div class="row">

            {{-- LEFT SIDE --}}
            <div class="col-lg-8">

                <div class="blog-overlap-card">

                    {{-- CATEGORY --}}
                    <div class="blog-category">
                        {{-- {{ $blog->categories->first()->title ?? 'AI Impact Summit 2026' }} --}}

                        @foreach ($blog->categories as $key => $category)
                            @if ($key == 0)                                                                
                            <span class="category-badge">{{$category->title}}</span>
                            @else 
                            <span class="category-badge">| &nbsp;{{$category->title}}</span>
                            @endif
                        @endforeach
                    </div>

                    {{-- DATE BADGE --}}
                    <div class="blog-date-badge">
                        {{ $blog->created_at->format('d') }}
                        <span>
                            {{ $blog->created_at->format('M') }} <br>
                            {{ $blog->created_at->format('Y') }}
                        </span>
                    </div>

                    {{-- TITLE --}}
                    <h1 class="blog-title">
                        {{$blog->blog_title}}
                    </h1>

                    {{-- META --}}
                    <div class="blog-meta">
                        By {{$blog->author->name ?? 'Anonymous'}} |
                        {{$blog->created_at->format('d M Y')}}
                    </div>

                    {{-- INTRO --}}
                    <p class="blog-intro">
                        {!! strip_tags(Str::limit($blog->meta_description, 350)) !!}
                    </p>

                    {{-- SHARE BUTTONS --}}
                    <div class="share-buttons">
                    </div>

                    {{-- FULL BLOG CONTENT --}}
                    <div class="main-blog mt-4">
                        {!! $blog->description !!}
                    </div>

                </div>
            </div>


            {{-- RIGHT SIDE FORM --}}
            <div class="col-lg-4">

                <div class="apply-form-card">
                    <h5>LEAVE A COMMNET</h5>

                    <form id="comment-form">
                        @csrf
                        <textarea name="comment" class="form-control mb-3" rows="10" placeholder="Enter a comment"></textarea>
                        <input type="hidden" name="blog_id" value="{{$blog->id}}">

                        <div class="g-recaptcha mb-3" data-sitekey="{{env('CAPTCHA_SITE_KEY')}}"></div>

                        <button type="submit" class="btn btn-danger w-100 cumment-btn">
                            POST COMMENT
                        </button>
                    </form>
                    <script src="https://www.google.com/recaptcha/api.js" async defer></script>  
                </div>

            </div>

        </div>
    </section>

</div>
</section>    
</div>
<script>
    $(document).ready(function () {        
        $("#comment-form").submit(function (e) {
            e.preventDefault(); // Prevent default form submission

            var formData = $(this).serialize(); // Serialize form data

            var comment = $('#comment').val();

            if (comment == '') {
                $("#comment-alert-error").text( "Please Enter a comment").fadeIn();

                    // Hide alert after 5 seconds
                    setTimeout(function () {
                        $("#comment-alert-error").fadeOut();
                    }, 5000);
                return;
            }

            // Get reCAPTCHA response
            var recaptchaResponse = grecaptcha.getResponse();

            

            if (!recaptchaResponse) {                
                $("#comment-alert-error").text( "Please verify the reCAPTCHA.").fadeIn();

                    // Hide alert after 5 seconds
                    setTimeout(function () {
                        $("#comment-alert-error").fadeOut();
                    }, 5000);
                return;
            }

            // Append reCAPTCHA response to formData
            formData += "&g-recaptcha-response=" + recaptchaResponse;
            $.ajax({
                url: "{{ route('store-comment') }}",
                type: "POST",
                data: formData,
                success: function (response) {
                    // alert(response.message);

                    $("#comment-alert").text(response.message).fadeIn();

                    // Hide alert after 5 seconds
                    setTimeout(function () {
                        $("#comment-alert").fadeOut();
                    }, 5000);


                    $("#comment-form")[0].reset(); // Reset form
                    grecaptcha.reset(); // Reset reCAPTCHA
                },
                error: function (xhr) {
                    // alert("Error: " + xhr.responseJSON.error);

                    $("#comment-alert-error").text( `Error: ${xhr.responseJSON.error}`).fadeIn();

                    // Hide alert after 5 seconds
                    setTimeout(function () {
                        $("#comment-alert-error").fadeOut();
                    }, 5000);
                }
            });
        });
    });
</script>
@endsection


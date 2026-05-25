@extends('frontend.layout')
@section('title', 'Blogs')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/blog-cards.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('css/pagination.css') }}?v=1">
    <style>
        .card {
            height: 400px;
            background-position: left;
            background-position-x: left;
            background-size: contain;
            background-repeat: no-repeat;
        }

        .blog-card .card-body img {
            width: 250px;
            height: 250px;
            object-fit: cover;
            flex-shrink: 0;
        }

        .color-primary {
            color: #2d1c66 !important;
        }

        /* sidebar css */

        /* STICKY SIDEBAR */

        .blog-sticky-sidebar {

            position: sticky;

            top: 65px;

            transition: .3s ease;
        }


        /* SIDEBAR CARD */

        .sidebar-card {

            background: #fff;

            border-radius: 5px;

            padding: 12px;

            box-shadow:
                0 4px 18px rgba(0, 0, 0, .06);

            border: 1px solid #eee;
        }


        /* TITLE */

        .sidebar-title {

            font-size: 1.25rem;

            font-weight: 800;

            margin-bottom: 18px;

            position: relative;

            padding-bottom: 12px;
        }

        .sidebar-title::after {

            content: '';

            position: absolute;

            left: 0;
            bottom: 0;

            width: 100px;
            height: 3px;

            background: var(--e-global-color-accent);
        }


        /* SEARCH */

        .search-box {

            position: relative;
        }

        .search-box input {

            width: 100%;

            height: 38px;

            border: none;

            outline: none;

            background: #fff;

            padding: 0 55px 0 18px;

            border-radius: 12px;

            box-shadow:
                0 3px 12px rgba(0, 0, 0, .08);
        }

        .search-box button {

            position: absolute;

            top: 50%;
            right: 18px;

            transform: translateY(-50%);

            border: none;
            background: none;

            color: #555;

            font-size: 1rem;
        }


        /* POPULAR POSTS */

        .popular-post-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 18px;
            text-decoration: none;
            color: #111;
            transition: .25s ease;
        }

        .popular-post-item:hover {

            transform: translateX(4px);

            color: #f5b400;
        }

        .popular-post-item img {

            width: 55px;
            height: 55px;

            object-fit: cover;

            border-radius: 8px;

            flex-shrink: 0;
        }

        .popular-post-item span {

            font-size: 0.7rem;

            font-weight: 600;

            line-height: 1.2;
        }


        /* MOBILE */

        @media(max-width:991px) {

            .blog-sticky-sidebar {

                position: relative;

                top: 0;

                margin-top: 30px;
            }

        }
    </style>
@endsection

@section('main_content')
    <div data-elementor-type="wp-post" data-elementor-id="1184" class="elementor elementor-1184">

        <div class="banner" style="background: url('../images/blog_banner_new.jpg') no-repeat center / cover;">
            <div class="banner-content">
                <h1 style="">Knowledge to Lead. Insights to Grow.</h1>
                <p>Guides designed to bridge the gap between academic theory and real-world corporate success.</p>
            </div>
        </div>
        <div class="container">
            <div class="row p-4" style="margin-top: 50px;">                                
                <div class="col-lg-12">
                    <div id="ajax-content">
                        @include('frontend.components.blog-list')
                    </div>
                </div>            
            </div>
        </div>
    @endsection

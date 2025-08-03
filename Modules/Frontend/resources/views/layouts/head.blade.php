<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta Tags For Seo + Page Optimization -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="Themes Industry">

    <!-- Dynamic SEO Meta title,description,keywords-->
    {!! seo()->render() !!}

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ getConfig('config_app_favicon_icon') ?? '' }}">

    <!-- Bundle -->
    <link rel="stylesheet" href="{{ url('frontend/vendor/css/bundle.min.css') }}">
    <!-- Plugin Css -->
    <link rel="stylesheet" href="{{ url('frontend/vendor/css/jquery.fancybox.min.css') }}">
    <link rel="stylesheet" href="{{ url('frontend/vendor/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ url('frontend/vendor/css/swiper.min.css') }}">
    <link rel="stylesheet" href="{{ url('frontend/vendor/css/cubeportfolio.min.css') }}">
    <link rel="stylesheet" href="{{ url('frontend/vendor/css/wow.css') }}">
    <link rel="stylesheet" href="{{ url('frontend/vendor/css/LineIcons.min.css') }}">
    <link rel="stylesheet" href="{{ url('frontend/book-shop/css/nouislider.min.css') }}">
    <link rel="stylesheet" href="{{ url('frontend/book-shop/css/range-slider.css') }}">
    <!-- Slider Setting Css  -->
    <link rel="stylesheet" href="{{ url('frontend/book-shop/css/settings.css') }}">
    <!-- Mega Menu  -->
    <link rel="stylesheet" href="{{ url('frontend/book-shop/css/megamenu.css') }}">
    <!-- StyleSheet  -->
    <link rel="stylesheet" href="{{ url('frontend/book-shop/css/style.css') }}">
    <!-- Custom Css  -->
    <link rel="stylesheet" href="{{ url('frontend/book-shop/css/custom.css') }}">

    <!-- Slick Carousel CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <link rel="stylesheet" type="text/css"
        href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css" />

    <link rel="stylesheet" href="{{ asset('frontend/style.css') }}">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- LineIcons CDN -->
    <link rel="stylesheet" href="https://cdn.lineicons.com/3.0/lineicons.css">

    <!-- Add Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Include Slick Slider JS and CSS -->
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css">

    @stack('styles')

    <style>
        body {
            background-color: {{ getConfig('website_color', '#0339AD') }};
            color: {{ getConfig('website_color_text', 'white') }};
        }

        .portfolio-title,
        .breadcrumb,
        .pro-heading,
        .real-price,
        .pro-description,
        .breadcrumb-item *,
        .product-description *,
        .blog-description * {
            color: {{ getConfig('website_color_text', '#000000') }} !important;
        }

        .header-area.fixednavbar,
        .side-menu,
        .header-area.fixednavbar nav .dropdown-menu {
            background-color: {{ getConfig('menu_background_color', 'rgb(255, 255, 255)') }} !important;
        }

        .navbar-nav .nav-link,
        .navbar-nav .nav-link:hover,
        .nav-icon-section,
        .social-icons-simple li a,
        .side-nav .navbar-nav .nav-link {
            color: {{ getConfig('menu_text_color', '#26313c') }} !important;
        }

        .header-area.fixednavbar nav .dropdown-menu .dropdown-item,
        .side-menu p,
        .side-footer {
            color: {{ getConfig('menu_text_color', 'black') }} !important;
        }

        .page-item.active .page-link {
            background-color: {{ getConfig('menu_text_color', 'rgb(255, 255, 255)') }} !important;
            border-color: {{ getConfig('menu_text_color', 'rgb(255, 255, 255)') }} !important;
            color: {{ getConfig('menu_background_color', 'rgb(255, 255, 255)') }} !important;
        }

        #comments-tab,
        #quality-quiz-tab,
        #home-tab {
            color: {{ getConfig('menu_background_color', 'rgb(255, 255, 255)') }} !important;
        }

        .sidemenu_btn i {
            color: {{ getConfig('menu_text_color', 'black') }} !important;
        }

        .side-nav .navbar-nav .nav-item ul li.nav-item .nav-link {
            -webkit-text-fill-color: {{ getConfig('menu_text_color', 'black') }} !important;
        }

        .side-menu .btn-close {
            -webkit-text-fill-color: {{ getConfig('menu_text_color', 'black') }} !important;
        }

        .side-menu .btn-close {
            background: {{ getConfig('menu_text_color', 'black') }} !important;
        }

        /* contect us */
        .contact-sec .contact-detail .location-details ul li i,
        .contact-sec .contact-detail .location-details ul li a {
            color: {{ getConfig('website_color_text', '#000000') }} !important;
        }

        .fly-text {
            color: {{ getConfig('website_color_text', '#000000') }} !important;
        }

        /* end contect us */

        /* product */
        .product-detail-slider .swiper-slide img {
            background-color: {{ getConfig('website_color', '#0339AD') }} !important;
        }

        /* end product */

        /* comments in subject option */
        #subject option {
            background-color: {{ getConfig('website_color_text', '#0339AD') }} !important;
        }

        #commentForm input,
        select,
        textarea {
            color: {{ getConfig('website_color', '#0339AD') }} !important;
        }

        /* end comments in subject option */

        /* category icon in menu */
        .header-area.fixednavbar #category-menu-icon {
            color: {{ getConfig('menu_text_color', 'black') }} !important;
        }

        /* end category icon in menu */
    </style>

</head>

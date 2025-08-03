<!-- START HEADER NAVIGATION -->
<div class="header-area">
    <div class="container">
        <div class="row upper-nav">
            <div class=" text-left nav-logo">
                <a href="{{ route('frontend.home') }}" class="navbar-brand"><img
                        src="{{ getConfig('website_front_logo') }}" alt="img"></a>
                <div class="nav-icon-section">
                    <ul>
                        <li><a href="mailto:{{ getConfig('contact_email') }}" target="_blank">
                                <i class="fas fa-envelope nav-icon-logo"></i>{{ getConfig('contact_email') }}
                            </a>
                        </li>
                        <li> <a href="tel:{{ getConfig('contact_phone_number') }}" target="_blank">
                                <i class="fas fa-phone nav-icon-logo"></i>{{ getConfig('contact_phone_number') }}
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="ml-auto nav-mega d-flex justify-content-end align-items-center">
                <header class="site-header" id="header">
                    <nav class="navbar navbar-expand-md  static-nav">
                        <div class="container position-relative megamenu-custom">
                            <a class="navbar-brand center-brand" href="#">
                                <img src="#" alt="logo" class="logo-scrolled">
                            </a>
                            <div class="collapse navbar-collapse">
                                <ul class="navbar-nav ml-auto">
                                    <li class="nav-item">
                                        <a class="nav-link"
                                            href="{{ route('frontend.home') }}">{{ __('frontend.home') }}</a>
                                    </li>

                                    @php
                                        use Modules\Catalog\Models\Category;
                                        $categories = Category::orderBy('visible_priority_no', 'asc')->get();
                                    @endphp

                                    <li class="nav-item dropdown position-relative">
                                        <a class="nav-link dropdown-toggle" href="javascript:void(0)"
                                            data-toggle="dropdown" aria-haspopup="true"
                                            aria-expanded="false">{{ __('frontend.categories') }}</a>
                                        <div class="dropdown-menu">
                                            <ul>
                                                @foreach ($categories as $category)
                                                    <li>
                                                        <i class="lni-angle-double-right right-arrow"
                                                            id="category-menu-icon"></i>
                                                        <a class="dropdown-item menu-a-category"
                                                            href="{{ route('category.wise.product', ['slug' => $category->slug]) }}">{{ getTranslated($category, 'name') }}</a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link"
                                            href="{{ route('quiz.page') }}">{{ __('frontend.quiz') }}</a>
                                    </li>
                                    <!--
                                    <li class="nav-item dropdown static">
                                        <a class="nav-link dropdown-toggle active" href="javascript:void(0)"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> BOOKS
                                        </a>
                                        <ul class="dropdown-menu megamenu flexable-megamenu">
                                            <li>
                                                <div class="container">
                                                    <div class="row">
                                                        <div class="col-lg-3 col-md-6 col-sm-12 mengmenu_border">
                                                            <h5 class="dropdown-title"> Most Wanted </h5>
                                                            <ul>
                                                                <li><i class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Love
                                                                        Does</a></li>
                                                                <li><i class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">No One
                                                                        Belongs</a></li>
                                                                <li><i class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">As I Lay
                                                                        Dying</a></li>
                                                                <li><i class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Life is
                                                                        Elsewhere</a></li>
                                                                <li><i class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">The
                                                                        Road</a></li>
                                                                <li><i class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Why
                                                                        Me?</a></li>
                                                            </ul>
                                                            <h5 class="dropdown-title"> Classic </h5>
                                                            <ul>
                                                                <li><i class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Lorna
                                                                        Doone</a></li>
                                                                <li><i class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Lord of
                                                                        Flies</a></li>
                                                                <li><i class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Kidnapped</a>
                                                                </li>
                                                                <li><i class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">End
                                                                        World</a></li>
                                                            </ul>
                                                        </div>
                                                        <div class="col-lg-3 col-md-6 col-sm-12 mengmenu_border">
                                                            <h5 class="dropdown-title"> NOVEL's </h5>
                                                            <ul>
                                                                <li><i class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Romance</a>
                                                                </li>
                                                                <li><i class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Fantasy</a>
                                                                </li>
                                                                <li><i class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Thrillers</a>
                                                                </li>
                                                                <li><i class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Science
                                                                        Fiction</a></li>
                                                                <li><i class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Historical
                                                                        Fiction</a></li>
                                                                <li><i class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Others</a>
                                                                </li>
                                                            </ul>

                                                            <h5 class="dropdown-title"> HISTORY </h5>
                                                            <ul>
                                                                <li><i class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Creative
                                                                        Thinking</a></li>
                                                                <li><i class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Historical
                                                                        Fiction</a></li>
                                                                <li><i class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Creative
                                                                        Thinking</a></li>
                                                                <li><i class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Personal
                                                                        Finance</a></li>
                                                            </ul>

                                                        </div>

                                                        <div class="col-lg-6 col-md-12 col-sm-12">
                                                            <h5 class="dropdown-title text-left">Featured Items </h5>
                                                            <div class="carousel-menu mt-4">
                                                                <div
                                                                    class="featured-megamenu-carousel owl-carousel owl-theme">
                                                                    <div class="item ">
                                                                        <img src="book-shop/img/shop1.jpg"
                                                                            alt="shop-image">
                                                                    </div>
                                                                    <div class="item">
                                                                        <img src="book-shop/img/shop2.jpg"
                                                                            alt="shop-image">
                                                                    </div>
                                                                </div>
                                                                <i class="lni-chevron-left ini-customPrevBtn"></i>
                                                                <i class="lni-chevron-right ini-customNextBtn"></i>
                                                            </div>
                                                            <p class="mt-4 megamenu-slider-para">Lorem Ipsum is simply
                                                                dummy text of the printing and typesetting industry.
                                                                Lorem Ipsum has been the industry's standard dummy text
                                                            </p>
                                                            <a href="book-shop/product-listing.html"
                                                                class="btn black-border-color-yellow-gradient-btn slider-btn text-left">Buy
                                                                Now</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="nav-item dropdown static">
                                        <a class="nav-link dropdown-toggle" href="javascript:void(0)"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            E-BOOKS </a>
                                        <ul class="dropdown-menu megamenu flexable-megamenu">
                                            <li>
                                                <div class="container">
                                                    <div class="row">
                                                        <div class="col-lg-3 col-md-6 col-sm-12 mengmenu_border">
                                                            <h5 class="dropdown-title bottom10"> Categories </h5>

                                                            <ul>
                                                                <li><i
                                                                        class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Art</a>
                                                                </li>
                                                                <li><i
                                                                        class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Autobiography</a>
                                                                </li>
                                                                <li><i
                                                                        class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Biography</a>
                                                                </li>
                                                                <li><i
                                                                        class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Chick
                                                                        lit</a></li>
                                                                <li><i
                                                                        class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Anthology</a>
                                                                </li>
                                                                <li><i
                                                                        class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Coming-of-age</a>
                                                                </li>
                                                                <li><i
                                                                        class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Drama</a>
                                                                </li>

                                                            </ul>

                                                        </div>
                                                        <div class="col-lg-3 col-md-6 col-sm-12 mengmenu_border">
                                                            <h5 class="dropdown-title opacity-10"> Others </h5>
                                                            <ul>
                                                                <li><i
                                                                        class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Crime</a>
                                                                </li>
                                                                <li><i class="lni-angle-double-right right-arrow"></i>
                                                                    <a class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Dictionary</a>
                                                                </li>
                                                                <li><i class="lni-angle-double-right right-arrow"></i>
                                                                    <a class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Health</a>
                                                                </li>
                                                                <li><i
                                                                        class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">History</a>
                                                                </li>
                                                                <li><i
                                                                        class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Journal
                                                                    </a></li>
                                                                <li><i
                                                                        class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Horror</a>
                                                                </li>
                                                                <li><i
                                                                        class="lni-angle-double-right right-arrow"></i><a
                                                                        class="dropdown-item"
                                                                        href="book-shop/product-listing.html">Poetry</a>
                                                                </li>
                                                            </ul>

                                                        </div>
                                                        <div class="col-lg-3 col-md-6 col-sm-12 mengmenu_border">
                                                            <h5 class="dropdown-title bottom10"> Author's </h5>

                                                            <div class="media outlet-media mt-3">
                                                                <div class="box">
                                                                    <img class="align-self-start"
                                                                        src="book-shop/img/author1.jpg"
                                                                        alt="Generic placeholder image">
                                                                </div>
                                                                <div class="media-body">
                                                                    <h6 class="mt-3 ml-3"><a href="#">Eva
                                                                            Smith</a></h6>
                                                                </div>
                                                            </div>

                                                            <div class="media outlet-media">
                                                                <div class="box">
                                                                    <img class="align-self-start"
                                                                        src="book-shop/img/author2.jpg"
                                                                        alt="Generic placeholder image">
                                                                </div>
                                                                <div class="media-body">
                                                                    <h6 class="mt-3 ml-3"><a href="#">Rosa
                                                                            Parks</a></h6>
                                                                </div>
                                                            </div>

                                                            <div class="media outlet-media">
                                                                <div class="box">
                                                                    <img class="align-self-start"
                                                                        src="book-shop/img/author3.jpg"
                                                                        alt="Generic placeholder image">
                                                                </div>
                                                                <div class="media-body">
                                                                    <h6 class="mt-3 ml-3"><a href="#">Alan
                                                                            Yang</a></h6>
                                                                </div>
                                                            </div>


                                                            <div class="media outlet-media">
                                                                <div class="box">
                                                                    <img class="align-self-start"
                                                                        src="book-shop/img/author4.jpg"
                                                                        alt="Generic placeholder image">
                                                                </div>
                                                                <div class="media-body">
                                                                    <h6 class="mt-3 ml-3"><a href="#">Kam
                                                                            John</a></h6>
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <div class="col-lg-3 col-md-6 col-sm-12 pt-3">
                                                            <a href="javascript:void(0);"><img
                                                                    src="book-shop/img/featured-product.jpg"
                                                                    alt="image"></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="nav-item dropdown position-relative">
                                        <a class="nav-link dropdown-toggle" href="javascript:void(0)"
                                            data-toggle="dropdown" aria-haspopup="true"
                                            aria-expanded="false">PAGES</a>
                                        <div class="dropdown-menu">
                                            <ul>
                                                <li><i class="lni-angle-double-right right-arrow"></i><a
                                                        class="dropdown-item"
                                                        href="book-shop/product-listing.html">Listing One</a></li>
                                                <li><i class="lni-angle-double-right right-arrow"></i><a
                                                        class="dropdown-item"
                                                        href="book-shop/product-detail.html">Detail Page</a></li>
                                                <li><i class="lni-angle-double-right right-arrow"></i><a
                                                        class="dropdown-item"
                                                        href="book-shop/shop-cart.html.html">ShopCart Page</a></li>
                                            </ul>
                                        </div>
                                    </li> -->
                                    <li class="nav-item">
                                        <a class="nav-link"
                                            href="{{ route('contact.page') }}">{{ __('frontend.contact') }}</a>
                                    </li>
                                    {{--
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#">
                                            {{ strtoupper(app()->getLocale()) }}
                                        </a>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item"
                                                href="{{ route('change.web.language', ['locale' => 'en']) }}">English</a>
                                            <a class="dropdown-item"
                                                href="{{ route('change.web.language', ['locale' => 'es']) }}">Español</a>
                                        </div>
                                    </li> --}}

                                    <li class="nav-item dropdown position-relative">
                                        <a class="nav-link dropdown-toggle" href="javascript:void(0)"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            {{ strtoupper(app()->getLocale()) }}</a>
                                        <div class="dropdown-menu">
                                            <ul>
                                                <li>
                                                    <i class="lni-angle-double-right right-arrow"
                                                        id="category-menu-icon"></i>
                                                    <a class="dropdown-item menu-a-category"
                                                        href="{{ route('change.web.language', ['locale' => 'en']) }}">English</a>
                                                </li>

                                                <li>
                                                    <i class="lni-angle-double-right right-arrow"
                                                        id="category-menu-icon"></i>
                                                    <a class="dropdown-item menu-a-category"
                                                        href="{{ route('change.web.language', ['locale' => 'es']) }}">Español</a>
                                                </li>

                                                {{-- @foreach ($categories as $category)
                                                    <li>
                                                        <i class="lni-angle-double-right right-arrow"
                                                            id="category-menu-icon"></i>
                                                        <a class="dropdown-item menu-a-category"
                                                            href="{{ route('category.wise.product', ['slug' => $category->slug]) }}">{{ $category->name }}</a>
                                                    </li>
                                                @endforeach --}}
                                            </ul>
                                        </div>
                                    </li>


                                </ul>
                            </div>
                        </div>
                    </nav>

                    <!-- side menu -->
                    <div class="side-menu opacity-0 gradient-bg hidden">
                        <div class="inner-wrapper">
                            <span class="btn-close btn-close-no-padding" id="btn_sideNavClose"><i></i><i></i></span>
                            <nav class="side-nav w-100">
                                <ul class="navbar-nav">

                                    <li class="nav-item">
                                        <a class="nav-link"
                                            href="{{ route('frontend.home') }}">{{ __('frontend.home') }}</a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link collapsePagesSideMenu" data-toggle="collapse"
                                            href="#sideNavPages2">
                                            {{ __('frontend.categories') }} <i class="fas fa-chevron-down"></i>
                                        </a>
                                        <div id="sideNavPages2" class="collapse sideNavPages">
                                            <ul class="navbar-nav">
                                                @foreach ($categories as $category)
                                                    <li class="nav-item">
                                                        <a class="nav-link"
                                                            href="{{ route('category.wise.product', ['slug' => $category->slug]) }}">{{ $category->name }}</a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </li>

                                    <!-- <li class="nav-item">
                                        <a class="nav-link collapsePagesSideMenu" data-toggle="collapse"
                                            href="#sideNavPages1">
                                            BOOKS <i class="fas fa-chevron-down"></i>
                                        </a>
                                        <div id="sideNavPages1" class="collapse sideNavPages">

                                            <ul class="navbar-nav mt-2">
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">Love Does</a></li>
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">No One Belongs</a></li>
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">As I Lay Dying</a></li>
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">Life is Elsewhere</a>
                                                </li>
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">The Road</a></li>
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">Why Me?</a></li>
                                            </ul>
                                            <h5 class="sub-title">1. Classic</h5>
                                            <ul class="navbar-nav mt-2">
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">Lorna Doone</a></li>
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">Lord of Flies</a></li>
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">Kidnapped</a></li>
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">End World</a></li>
                                            </ul>

                                            <h5 class="sub-title">2. Novel's</h5>
                                            <ul class="navbar-nav mt-2">
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">Romance</a></li>
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">Fantasy</a></li>
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">Thrillers</a></li>
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">Historical Fiction</a>
                                                </li>
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">Others</a></li>
                                            </ul>

                                            <h5 class="sub-title">3. History</h5>
                                            <ul class="navbar-nav mt-2">
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">Creative Thinking</a>
                                                </li>
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">Historical Fiction</a>
                                                </li>
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">Creative Thinking</a>
                                                </li>
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">Personal Finance</a></li>
                                            </ul>
                                        </div>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link collapsePagesSideMenu" data-toggle="collapse"
                                            href="#sideNavPages3">
                                            E-BOOKS <i class="fas fa-chevron-down"></i>
                                        </a>
                                        <div id="sideNavPages3" class="collapse sideNavPages">
                                            <ul class="navbar-nav mt-2">
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">Art</a></li>
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">Autobiography</a></li>
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">Biography</a></li>
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">Chick lit</a></li>
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">Coming-of-age</a></li>
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">Anthology</a></li>
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">Drama</a></li>
                                            </ul>
                                            <h5 class="sub-title">1. Others</h5>
                                            <ul class="navbar-nav mt-2">
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">Crime</a></li>
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html"> Dictionary</a></li>
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html"> Health</a></li>
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">History</a></li>
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">Horror</a></li>
                                                <li class="nav-item"><a class="nav-link"
                                                        href="book-shop/product-listing.html">Poetry</a></li>
                                            </ul>
                                        </div>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link collapsePagesSideMenu" data-toggle="collapse"
                                            href="#sideNavPages2">
                                            PAGES <i class="fas fa-chevron-down"></i>
                                        </a>
                                        <div id="sideNavPages2" class="collapse sideNavPages">
                                            <ul class="navbar-nav">
                                                <li class="nav-item">
                                                    <a class="nav-link" href="book-shop/product-listing.html">Listing
                                                        One</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" href="book-shop/product-detail.html">Detail
                                                        Page</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" href="book-shop/shop-cart.html">ShopCart
                                                        Page</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>-->
                                    <li class="nav-item">
                                        <a class="nav-link"
                                            href="{{ route('contact.page') }}">{{ __('frontend.contact') }}</a>
                                    </li>
                                </ul>
                            </nav>
                            <div class="side-footer w-100">
                                <ul class="social-icons-simple white top40">
                                    <li><a class="facebook-bg-hvr" href="javascript:void(0)"><i
                                                class="fab fa-facebook-f"></i> </a> </li>
                                    <li><a class="twitter-bg-hvr" href="javascript:void(0)"><i
                                                class="fab fa-x-twitter"></i> </a> </li>
                                    <li><a class="instagram-bg-hvr" href="javascript:void(0)"><i
                                                class="fab fa-instagram"></i> </a> </li>
                                </ul>
                                <p class="whitecolor">&copy; <span id="year"></span>&copy; {{ date('Y') }}
                                    {{ request()->getHost() }}. Made With Love by <a class="web-link"
                                        href="{{ route('frontend.home') }}"
                                        target="_blank">{{ getConfig('config_app_name') }}</a></p>
                            </div>
                        </div>
                    </div>
                    <div id="close_side_menu" class="tooltip"></div>
                    <!-- End side menu -->
                </header>
                <div class="nav-utility">
                    <div class="manage-icons d-inline-block">
                        <ul class="d-flex justify-content-center align-items-center">
                            <!--  <li class="d-inline-block">
                                <a id="add_search_box">
                                    <i class="lni lni-search search-sidebar-hover"></i>
                                </a>
                            </li>
                            <li class="d-inline-block mini-menu-card">
                                <a class="nav-link" id="add_cart_box" href="javascript:void(0)">
                                    <i class="lni lni-shopping-basket"></i>
                                </a>
                            </li> -->
                            <!-- <a href="javascript:void(0)" class="d-inline-block sidemenu_btn d-block"
                                id="sidemenu_toggle">
                                <i class="lni lni-menu"></i>
                            </a> -->
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- END HEADER NAVIGATION -->

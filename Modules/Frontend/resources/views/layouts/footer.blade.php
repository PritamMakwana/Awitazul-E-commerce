<!-- Mobile Bottom Navigation -->
<nav class="navbar navbar-dark bg-dark fixed-bottom d-md-none">
    <div class="container-fluid d-flex justify-content-between">
        <a class="foooter-icon" href="{{ route('frontend.home') }}" class="nav-link text-white text-center">
            <i class="fa fa-home fa-lg"></i>
            <p class="mb-0 small">{{ __('frontend.home') }}</p>
        </a>
        <a class="foooter-icon" href="javascript:void(0)" class="nav-link text-white text-center" id="openCategoryModal">
            <i class="fa fa-list fa-lg"></i>
            <p class="mb-0 small">{{ __('frontend.categories') }}</p>
        </a>
        <a class="foooter-icon" href="{{ route('contact.page') }}" class="nav-link text-white text-center">
            <i class="fa fa-envelope fa-lg"></i>
            <p class="mb-0 small">{{ __('frontend.contact') }}</p>
        </a>

        <a class="foooter-icon" href="{{ route('quiz.page') }}" class="nav-link text-white text-center">
            <i class="fa fa-question-circle fa-lg"></i>
            <p class="mb-0 small">{{ __('frontend.quiz') }}</p>
        </a>

        <a class="foooter-icon" href="javascript:void(0)" class="nav-link text-white text-center" data-toggle="modal"
            data-target="#languageModal">
            <i class="fa fa-globe fa-lg"></i>
            <p class="mb-0 small">{{ strtoupper(app()->getLocale()) }}</p>
        </a>

    </div>
</nav>

<!-- Category Modal -->
<div id="categoryModal" class="modal">
    <div class="modal-content">
        <span class="close" id="closeCategoryModal">&times;</span>
        <h3 style="color: black;">{{ __('frontend.categories') }}</h3>
        <ul id="categoryList">
            <li style="color: black;">{{ __('frontend.loading_categories') }}</li>
            <!-- Categories will be loaded here -->
        </ul>
    </div>
</div>


<!-- Language Selection Modal -->
<div class="modal fade" id="languageModal" tabindex="-1" role="dialog" aria-labelledby="languageModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content" style="width: 100%;">
            <div class="modal-header">
                <h5 class="modal-title" style="color: black;" id="languageModalLabel">{{ __('Choose Language') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <a href="{{ route('change.web.language', ['locale' => 'en']) }}"
                    class="btn btn-outline-primary btn-block mb-2">English</a>
                <a href="{{ route('change.web.language', ['locale' => 'es']) }}"
                    class="btn btn-outline-secondary btn-block">Español</a>
            </div>
        </div>
    </div>
</div>

<!--footer1 sec start-->
<!--<div class="footer">
    <div class="container">
        <div class="row footer-container">
            <div class="col-sm-12 col-lg-4 f-sec1  text-center text-lg-left">
                <h4 class="high-lighted-heading">About Us</h4>
                <p>Nuestro equipo ha desarrollado este sitio para satisfacer verdaderamente las necesidades de las
                    personas
                    cuando requieran agua dulce de altísima pureza y calidad.</p>
                <a href="#">Read more</a>
                <h4>Social Network</h4>
                <div class="s-icons">
                    <ul class="social-icons-simple">
                        <li><a href="javascript:void(0)" class="facebook-bg-hvr"><i class="fab fa-facebook-f"
                                    aria-hidden="true"></i></a></li>
                        <li><a href="javascript:void(0)" class="twitter-bg-hvr"><i class="lni lni-twitter"
                                    aria-hidden="true"></i></a> </li>
                        <li><a href="javascript:void(0)" class="instagram-bg-hvr"><i class="fab fa-instagram"
                                    aria-hidden="true"></i></a></li>
                    </ul>
                </div>
            </div>
            <div class="col-sm-12 col-lg-5 f-sec2 ">
                <div class="row">
                    <div class="col-12 col-md-6">
                        <h4 class="text-center text-md-left">Information</h4>
                        <ul class="text-center text-md-left">
                            <li><a href="javascript:void(0)">About Us</a></li>
                            <li><a href="javascript:void(0)">Delivery Information</a></li>
                            <li><a href="javascript:void(0)">Privacy Policy</a></li>
                            <li><a href="javascript:void(0)">Terms & Condition</a></li>
                            <li><a href="javascript:void(0)">FAQ</a></li>
                            <li><a href="book-shop/contact.html">Contact Us</a></li>
                            <li><a href="book-shop/product-listing.html">Products</a></li>
                        </ul>
                    </div>
                    <div class="col-12 col-md-6">
                        <h4 class="text-center text-md-left">Account Info</h4>
                        <ul class="text-center text-md-left">
                            <li><a href="javascript:void(0)">Login & Register</a></li>
                            <li><a href="book-shop/shop-cart.html">Order History</a></li>
                            <li><a href="javascript:void(0)">Shipping Info</a></li>
                            <li><a href="javascript:void(0)">Refund Policy</a></li>
                            <li><a href="javascript:void(0)">Responsive Website</a></li>
                            <li><a href="javascript:void(0)">Subscription</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-3 f-sec3  text-center text-lg-left">
                <h4>Our Portfolio</h4>
                <div class="foot-tag-list">
                    <span>Classic</span>
                    <span>Journal</span>
                    <span>History</span>
                    <span>Poetry</span>
                    <span>Dictionary</span>
                    <span>Shopping</span>
                    <span>Fantasy</span>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12 footer_notes">
                <p class="whitecolor text-center w-100 wow fadeInDown">&copy; 2024 MegaOne. Made With Love by <a
                        class="web-link" href="http://www.themesindustry.com/" target="_blank">Themesindustry</a></p>
            </div>
        </div>
    </div>
</div> -->
<!--foo0ter1 sec end-->

<div class="footer">
    <div class="container">
        <div class="row footer-container">
            <div class="col-sm-12 col-lg-6 f-sec1  text-center text-lg-left">
                <h4 class="high-lighted-heading">{{ __('frontend.about_heading') }}</h4>
                <p>{{ __('frontend.about_p1') }}</p>
                <p>{{ __('frontend.about_p2') }}</p>
                <p>{{ __('frontend.about_p3') }}</p>
            </div>
            <div class="col-sm-12 col-lg-6 f-sec1 text-center text-lg-left">
                <h4 class="text-center text-md-left">{{ __('frontend.delivery_heading') }}</h4>
                <p>{{ __('frontend.delivery_text') }}</p>

                <h4 class="high-lighted-heading">{{ __('frontend.footer_customer_service') }}</h4>
                <a class="nav-link"
                    href="{{ route('privacy.policy') }}">{{ __('frontend.footer_privacy_policy') }}</a>
                <a class="nav-link"
                    href="{{ route('return.policy') }}">{{ __('frontend.footer_return_policy') }}</a>
            </div>
            <!-- <div class="col-sm-12 col-lg-5 f-sec2 ">
                <div class="row">
                    <div class="col-12 col-md-6">
                        <h4 class="text-center text-md-left">Delivery and Shipping Information</h4>
                        <p>Una vez que se haya determinado que producto es el más adecuado para el área en donde el
                            cliente viva el
                            envío y la entrega de los productos se acordara con el cliente.</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-3 f-sec3  text-center text-lg-left">
                <h4>Our Portfolio</h4>
                <div class="foot-tag-list">
                    <span>Classic</span>
                    <span>Journal</span>
                    <span>History</span>
                    <span>Poetry</span>
                    <span>Dictionary</span>
                    <span>Shopping</span>
                    <span>Fantasy</span>
                </div>
            </div> -->
        </div>
        <div class="row">
            <div class="col-12 footer_notes">
                <p class="whitecolor text-center w-100 wow fadeInDown">&copy; {{ date('Y') }}
                    {{ request()->getHost() }}. {{ __('frontend.copyright') }} <a class="web-link"
                        href="{{ route('frontend.home') }}" target="_blank">{{ getConfig('config_app_name') }}</a>
                </p>
            </div>
        </div>
    </div>

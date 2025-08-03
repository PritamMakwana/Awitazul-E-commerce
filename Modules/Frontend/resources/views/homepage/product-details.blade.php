@extends('frontend::layouts.master')
@section('content')

    @push('styles')
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />

        <style>
            /* product details tabs */
            #home-tab,
            #review-tab,
            #comments-tab {
                font-size: 13px !important;
            }

            /* product description p space */
            .product-description p {
                line-height: 1.5;
                margin-bottom: 1em;
            }

            .product-description p.special-case {
                line-height: 1.2;
            }

            .product-description p.long-paragraph {
                line-height: 1.6;
            }

            .product-description p.has-span {
                line-height: 1.4;
            }

            .product-description p {
                line-height: 1.5;
                margin-bottom: 1em;
            }

            .rating-icons {
                display: flex;
                gap: 10px;
            }

            .rating-icons input[type="radio"] {
                display: none;
            }

            .rating-icons label span {
                transition: transform 0.2s ease;
                cursor: pointer;
                font-size: xxx-large;
            }

            .rating-icons input[type="radio"]:checked+span {
                transform: scale(1.4);
            }

            /* end product description p space */

            /* Responsive adjustments */
            @media only screen and (max-width: 500px) {
                .rating-icons {
                    display: flex;
                    gap: 0px;
                }

                .rating-icons span {
                    font-size: 2.2rem !important;
                }
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            // product description p space
            document.addEventListener("DOMContentLoaded", function() {
                const descriptionDiv = document.querySelector(".product-description");
                if (descriptionDiv) {
                    const paragraphs = descriptionDiv.querySelectorAll("p");

                    paragraphs.forEach(p => {

                        const textLength = p.textContent.trim().length;
                        p.style.lineHeight = textLength <= 60 ? "3px" : "1.5";

                        if (p.textContent.trim().split(/\s+/).length > 40) {
                            p.classList.add("long-paragraph");
                        }

                        if (p.querySelector("span")) {
                            p.classList.add("has-span");
                        }
                    });
                }
            });
            // end product description p space
        </script>
    @endpush

    @php
        $ratings = [
            'very_bad' => '😵',
            'bad' => '😞',
            'average' => '😐',
            'good' => '🙂',
            'very_good' => '😁',
        ];
    @endphp
    <!--slider sec strat-->
    <section id="slider-sec" class="slider-sec parallax "
        style="background: url('{{ getConfig('secondary_banner_image') ?? asset('frontend/image/banner1.1.jpg') }}') !important;">
    </section>
    <!--slider sec end-->
    <!-- START HEADING SECTION -->
    <div class="about_content">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="product-body">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb text-center text-lg-left">
                                <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ __('frontend.home') }}</a></li>
                                <li class="breadcrumb-item"><a
                                        href="javascript:void(0)">{{ __('frontend.product_details') }}</a></li>
                            </ol>
                        </nav>
                        <div class="pro-detail-sec row">
                            <div class="col-12">
                                <h4 class="pro-heading text-center text-lg-left">
                                    {{ getTranslated($product, 'title') ?? '' }}</h4>
                            </div>
                        </div>
                        <div class="row product-list product-detail">

                            <div class="col-12 col-lg-6 product-detail-slider">
                                <div class="wrapper">
                                    <div class="Gallery swiper-container img-magnifier-container" id="gallery">
                                        <div class="swiper-wrapper myimgs">

                                            <div class="swiper-slide">
                                                <a href="{{ $product->thumbnail }}" data-fancybox="gallery" title="Zoom In">
                                                    <img class="myimage" src="{{ $product->thumbnail }}"
                                                        alt="gallery image" />
                                                </a>
                                            </div>

                                            <!-- Loop through gallery images -->
                                            @foreach ($product->gallery as $gallery)
                                                <div class="swiper-slide">
                                                    <a href="{{ $gallery->image }}" data-fancybox="gallery" title="Zoom In">
                                                        <img class="myimage" src="{{ $gallery->image }}"
                                                            alt="gallery image" />
                                                    </a>
                                                </div>
                                            @endforeach

                                        </div>
                                    </div>

                                    <div class="Thumbs swiper-container" id="thumbs">
                                        <div class="swiper-wrapper">
                                            @if ($product->gallery && count($product->gallery) > 0)
                                                <div class="swiper-slide">
                                                    <img src="{{ $product->thumbnail }}" alt="gallery thumbnail" />
                                                </div>

                                                <!-- Loop through gallery thumbnails -->
                                                @foreach ($product->gallery as $gallery)
                                                    <div class="swiper-slide">
                                                        <img src="{{ $gallery->image }}" alt="gallery thumbnail" />
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="col-12 col-lg-6 text-center text-lg-left">
                                <div class="product-single-price">
                                    {{-- <h4>
                                        @if ($product->discount_price)
                                            <span
                                                class="real-price">${{ number_format($product->discount_price, 2) }}</span>
                                            <span><del>${{ number_format($product->regular_price, 2) }}</del></span>
                                        @else
                                            <span
                                                class="real-price">${{ number_format($product->regular_price, 2) }}</span>
                                        @endif
                                    </h4> --}}
                                    <p class="pro-description">{{ getTranslated($product, 'short_description') ?? '' }}</p>
                                </div>

                                <div class="dropdown-divider"></div>

                                <div class="product-tags-list">
                                    <nav aria-label="breadcrumb">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><span
                                                    class="d-inline">{{ __('frontend.categories') }}: <a
                                                        href="javascript:void(0)">{{ getTranslated($product->category()->first(), 'name') ?? '' }}</a>
                                        </ol>
                                    </nav>
                                </div>

                                <div class="row product-quantity input_plus_mins no-gutters">

                                    <div class="col-12 col-lg-9">
                                        @if (filled(getConfig('whatsapp_number')))
                                            <a href="https://wa.me/{{ getConfig('whatsapp_number') }}/?text={{ urlencode('Check out this product: ' . getTranslated($product, 'title') . ' ' . route('product.details', $product->slug)) }}"
                                                target="_blank" class="btn green-color-yellow-gradient-btn"> <i
                                                    class="fab fa-whatsapp"
                                                    style="margin-right: 12px;font-size: 20px;"></i><span>{{ __('frontend.contact_us_whatsapp') }}</span></a>
                                        @endif
                                        @if (getTranslated($product, 'pdf_file'))
                                            <a class="btn green-color-yellow-gradient-btn mt-3"
                                                href="{{ getTranslated($product, 'pdf_file') }}" target="_blank"><i
                                                    class="lni lni-menu"
                                                    style="margin-right: 12px;font-size: 20px;"></i><span>{{ __('frontend.preview_pdf') }}</span></a>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Add video section -->
                            @php
                                $videoExists = false;
                                if (getTranslated($product, 'video')) {
                                    $baseUrl = url('/') . '/';
                                    $relativePath = str_replace($baseUrl, '', getTranslated($product, 'video'));
                                    $videoExists = file_exists(public_path($relativePath));
                                }
                            @endphp


                            @if ($videoExists)
                                <div class="col-12 mt-4">
                                    <h5>{{ __('frontend.product_video') }}</h5>
                                    <video width="100%" style="height: 500px;" controls>
                                        <source src="{{ asset(getTranslated($product, 'video')) }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                            @endif

                            <div class="col-12 mt-4 mb-4">
                                <div class="row no-gutters product-all-details">

                                    {{-- <ul class="col-12 nav nav-tabs" id="myTab" role="tablist">
                                        <li class="col-4 nav-item">
                                            <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home"
                                                role="tab" aria-controls="home" aria-selected="true">
                                                Products Information</a>
                                        </li>
                                    </ul>
                                    <div class="col-12 tab-content" id="myTabContent">
                                        <div class="tab-pane fade show active" id="home" role="tabpanel"
                                            aria-labelledby="home-tab">
                                            {!! $product->description !!}
                                        </div>
                                    </div> --}}

                                    <ul class="col-12 nav nav-tabs" id="myTab" role="tablist">
                                        <li class="col-4 nav-item">
                                            <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home"
                                                role="tab" aria-controls="home" aria-selected="true">
                                                {{ __('frontend.product_description') }}
                                            </a>
                                        </li>
                                        <li class="col-4 nav-item">
                                            <a class="nav-link" id="comments-tab" data-toggle="tab" href="#comments"
                                                role="tab" aria-controls="comments" aria-selected="false">
                                                {{ __('frontend.comments') }}
                                            </a>
                                        </li>
                                        <li class="col-4 nav-item">
                                            <a class="nav-link" id="quality-quiz-tab" data-toggle="tab"
                                                href="#quality-quiz" role="tab" aria-controls="quality-quiz"
                                                aria-selected="false">
                                                {{ __('frontend.quality-quiz') }}
                                            </a>
                                        </li>
                                    </ul>

                                    <div class="col-12 tab-content" id="myTabContent">
                                        <!-- Products Information -->
                                        <div class="tab-pane fade show active product-description" id="home"
                                            role="tabpanel" aria-labelledby="home-tab">
                                            {!! getTranslated($product, 'description') !!}
                                        </div>

                                        <!-- Comments Section -->
                                        <div class="tab-pane fade" id="comments" role="tabpanel"
                                            aria-labelledby="comments-tab">

                                            <h5>{{ __('frontend.customer_reviews') }}</h5>

                                            <div id="commentSection">
                                            </div>

                                            <!-- Leave a Comment Button -->
                                            <button id="toggleCommentForm"
                                                class="btn green-color-yellow-gradient-btn mt-3">{{ __('frontend.leave_comment') }}</button>

                                            <!-- Comment Form (Hidden Initially) -->
                                            <div id="commentFormContainer" style="display: none; margin-top: 20px;">
                                                <form id="commentForm">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                                                    <div class="form-group">
                                                        <label for="name">{{ __('frontend.your_name') }}</label>
                                                        <input type="text" name="name" id="name"
                                                            class="form-control" required>
                                                        <span id="error-name" class="error-message"></span>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="email">{{ __('frontend.your_email') }}</label>
                                                        <input type="email" name="email" id="email"
                                                            class="form-control" required>
                                                        <span id="error-email" class="error-message"></span>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="subject">{{ __('frontend.select_subject') }}</label>
                                                        <select name="subject" id="subject" class="form-control"
                                                            required>
                                                            <option value="" disabled selected>
                                                                {{ __('frontend.choose_subject') }}
                                                            </option>
                                                            <option value="review">{{ __('frontend.review') }}</option>
                                                            <option value="suggestion">{{ __('frontend.suggestion') }}
                                                            </option>
                                                            <option value="price enquiry">
                                                                {{ __('frontend.price_enquiry') }}</option>
                                                        </select>
                                                        <span id="error-subject" class="error-message"></span>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="message">{{ __('frontend.your_comment') }}</label>
                                                        <textarea name="message" id="message" class="form-control" rows="4" required></textarea>
                                                        <span id="error-message" class="error-message"></span>
                                                    </div>

                                                    <button type="submit"
                                                        class="btn green-color-yellow-gradient-btn">{{ __('frontend.submit_comment') }}</button>
                                                </form>
                                            </div>
                                        </div>

                                        <!-- Quality Quiz Section -->
                                        <div class="tab-pane fade product-description" id="quality-quiz" role="tabpanel"
                                            aria-labelledby="quality-quiz-tab">
                                            <div id="qualityQuizFormContainer">
                                                <form id="qualityQuizForm">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                                                    <div class="form-group">
                                                        <label for="attention_rating">
                                                            <p>{{ __('frontend.how-would-you-rate-the-attention-of-our-representation') }}
                                                            </p>
                                                        </label>
                                                        <div class="rating-icons">
                                                            @foreach ($ratings as $key => $emoji)
                                                                <label>
                                                                    <input type="radio" name="attention_rating"
                                                                        value="{{ $key }}">
                                                                    <span
                                                                        title="{{ ucfirst(str_replace('_', ' ', $key)) }}">{{ $emoji }}</span>
                                                                </label>
                                                            @endforeach
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="product_quality_rating">
                                                            <p>{{ __('frontend.how-do-you-rate-the-quality-of-our-products') }}
                                                            </p>
                                                        </label>
                                                        <div class="rating-icons">
                                                            @foreach ($ratings as $key => $emoji)
                                                                <label>
                                                                    <input type="radio" name="product_quality_rating"
                                                                        value="{{ $key }}">
                                                                    <span
                                                                        title="{{ ucfirst(str_replace('_', ' ', $key)) }}">{{ $emoji }}</span>
                                                                </label>
                                                            @endforeach
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="recommendation_rating">
                                                            <p>{{ __('frontend.would-you-recommend-our-products-and-services') }}
                                                            </p>
                                                        </label>
                                                        <div class="rating-icons">
                                                            @foreach ($ratings as $key => $emoji)
                                                                <label>
                                                                    <input type="radio" name="recommendation_rating"
                                                                        value="{{ $key }}">
                                                                    <span
                                                                        title="{{ ucfirst(str_replace('_', ' ', $key)) }}">{{ $emoji }}</span>
                                                                </label>
                                                            @endforeach
                                                        </div>
                                                    </div>

                                                    <button type="submit"
                                                        class="btn green-color-yellow-gradient-btn">{{ __('frontend.submit_rating') }}</button>
                                                </form>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('frontend::carousel-slider.product-slider')

    </div>
    <!-- END HEADING SECTION -->
@endsection
@push('scripts')
    <script>
        // comments form open
        document.getElementById("toggleCommentForm").addEventListener("click", function() {
            let form = document.getElementById("commentFormContainer");
            let toggleCommentFormBtn = document.getElementById("toggleCommentForm");

            if (form.style.display === "none" || form.style.display === "") {
                form.style.display = "block";
                toggleCommentFormBtn.style.display = "none";
            } else {
                form.style.display = "none";
                toggleCommentFormBtn.style.display = "block";
            }
        });
        // end comments form open
        // comments form add data
        $(document).ready(function() {
            $('#commentForm').submit(function(e) {
                let form = document.getElementById("commentFormContainer");
                let toggleCommentFormBtn = document.getElementById("toggleCommentForm");
                let submitBtn = $(this).find('button[type="submit"]'); // Get the submit button

                e.preventDefault();
                $('.text-danger').text('');
                $('#successMessage').hide();

                submitBtn.prop('disabled', true);
                submitBtn.html(
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> {{ __('frontend.Submitting...') }}'
                );

                $.ajax({
                    url: "{{ route('comments.store') }}",
                    type: "POST",
                    data: $(this).serialize(),
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: '{{ __('frontend.Success!') }}',
                            text: response.success,
                            confirmButtonColor: '#28a745',
                            confirmButtonText: '{{ __('frontend.swal_ok') }}',
                        });
                        $('#commentForm')[0].reset();
                        form.style.display = "none";
                        toggleCommentFormBtn.style.display = "block";
                    },
                    error: function(xhr) {
                        let errors = xhr.responseJSON.errors;
                        if (errors) {
                            $.each(errors, function(key, value) {
                                $('.error-' + key).text(value[0]);
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: '{{ __('frontend.Oops...') }}',
                                text: '{{ __('frontend.Something went wrong Please try again!') }}',
                                confirmButtonText: '{{ __('frontend.swal_ok') }}',
                            });
                        }
                    },
                    complete: function() {
                        submitBtn.prop('disabled', false);
                        submitBtn.text('{{ __('frontend.Submit Comment') }}');
                    }
                });
            });
        });
        // end comments form add data

        // load comments
        $(document).ready(function() {
            let productId = "{{ $product->id }}";

            function loadComments(url = "{{ route('fetch.comments', $product->id) }}") {
                $.ajax({
                    url: url,
                    type: "GET",
                    beforeSend: function() {
                        $('#commentSection').html('<p>{{ __('frontend.Loading comments...') }}</p>');
                    },
                    success: function(response) {
                        $('#commentSection').html(response.comments);
                    }
                });
            }

            loadComments();

            $(document).on('click', '.load-comments', function(e) {
                e.preventDefault();
                let url = $(this).data('url');
                if (url) {
                    loadComments(url);
                }
            });
        });
        // end load comments
        // quiz rating


        $(document).ready(function() {
            // Hide the submit button initially
            $('#qualityQuizForm button[type="submit"]').hide();

            // Function to check if any radio is selected
            function checkIfAnyRatingSelected() {
                const isAnySelected =
                    $('input[name="attention_rating"]:checked').length > 0 ||
                    $('input[name="product_quality_rating"]:checked').length > 0 ||
                    $('input[name="recommendation_rating"]:checked').length > 0;

                if (isAnySelected) {
                    $('#qualityQuizForm button[type="submit"]').show();
                } else {
                    $('#qualityQuizForm button[type="submit"]').hide();
                }
            }

            // Listen to changes in all radio buttons inside the form
            $('#qualityQuizForm input[type="radio"]').on('change', checkIfAnyRatingSelected);

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('#qualityQuizForm').on('submit', function(e) {
                e.preventDefault();

                let submitBtn = $('#qualityQuizForm button[type="submit"]');
                let formData = $(this).serialize();

                // Disable button and show loading text
                submitBtn.prop('disabled', true).text(`{{ __('frontend.Submitting...') }}`);

                $.ajax({
                    url: '{{ route('quality_quiz.submit') }}',
                    method: 'POST',
                    data: formData,
                    success: function(response) {
                        Swal.fire({
                            title: `{{ __('frontend.thank_you') }}`,
                            text: `{{ __('frontend.thank_you_feedback') }}`,
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            title: 'Oops!',
                            text: 'Something went wrong. Please try again.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    },
                    complete: function() {
                        // Restore button text (in case you don't reload)
                        submitBtn.prop('disabled', false).text(
                            `{{ __('frontend.submit_rating') }}`);
                    }
                });
            });
        });
        // end quiz rating
    </script>
@endpush

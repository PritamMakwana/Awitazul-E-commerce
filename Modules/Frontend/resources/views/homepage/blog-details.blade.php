@extends('frontend::layouts.master')
@section('content')
    @push('styles')
        <style>
            /* blog description p space */
            .blog-description p {
                line-height: 1.5;
                margin-bottom: 1em;
            }

            .blog-description p.special-case {
                line-height: 1.2;
            }

            .blog-description p.long-paragraph {
                line-height: 1.6;
            }

            .blog-description p.has-span {
                line-height: 1.4;
            }

            .blog-description p {
                line-height: 1.5;
                margin-bottom: 1em;
            }

            /* end blog description p space */
        </style>
    @endpush

    @push('scripts')
        <script>
            // blog description p space
            document.addEventListener("DOMContentLoaded", function() {
                const descriptionDiv = document.querySelector(".blog-description");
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
            // end blog description p space
        </script>
    @endpush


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
                                        href="{{ route('blog.details', $blog->slug) }}">{{ __('frontend.blog') }}</a></li>
                            </ol>
                        </nav>
                        <div class="pro-detail-sec row">
                            <div class="col-12">
                                <h4 class="pro-heading text-center text-lg-left">{{ getTranslated($blog, 'title') ?? '' }}
                                </h4>
                            </div>
                        </div>
                        <div class="row product-list product-detail">

                            <div class="col-12 col-lg-6 product-detail-slider">
                                <div class="wrapper">
                                    <div class="Gallery swiper-container img-magnifier-container" id="gallery">
                                        <div class="swiper-wrapper myimgs">

                                            <div class="swiper-slide">
                                                <a href="{{ $blog->featured_image }}" data-fancybox="gallery"
                                                    title="Zoom In">
                                                    <img class="myimage" src="{{ $blog->featured_image }}"
                                                        alt="{{ getTranslated($blog, 'title') ?? '' }}" />
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>


                            <div class="col-12 col-lg-6 text-center text-lg-left">
                                <div class="product-single-price">
                                    <p class="pro-description">{{ __('frontend.publish_date') }}:
                                        {{ \Carbon\Carbon::parse($blog->publish_date)->format('d M Y h:i A') }}</p>
                                </div>

                                <div class="dropdown-divider"></div>

                                <div class="product-tags-list">
                                    <nav aria-label="breadcrumb">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><span
                                                    class="d-inline">{{ __('frontend.categories') }}:

                                                    @foreach ($blog->categories as $category)
                                                        <a
                                                            href="javascript:void(0)">{{ getTranslated($category, 'name') ?? '' }}</a>
                                                        @if (!$loop->last)
                                                            |
                                                        @endif
                                                    @endforeach
                                        </ol>
                                    </nav>
                                </div>
                            </div>

                            <div class="col-12 mt-4 mb-4">
                                {{-- <div class="row no-gutters product-all-details blog-description">
                                    {!! getTranslated($blog, 'content') ?? '' !!}
                                </div> --}}
                                <div class="blog-description">
                                    {!! getTranslated($blog, 'content') ?? '' !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--START LATEST ARRIVALS-->
        <div class="lastest_arrivals">
            <div class="container">
                <div class="row">
                    <div class="col-12 mb-4">
                        <h1>{{ __('frontend.related_blogs') }}</h1>
                    </div>

                    <div class="col-12">
                        <div class="lastest_featured_products owl-carousel owl-theme">
                            @foreach ($relatedBlogs as $blog)
                                <div class="lastest_arrival_items item"
                                    onclick="location.href='{{ route('blog.details', $blog->slug) }}'">
                                    <a href="{{ route('blog.details', $blog->slug) }}">
                                        <div class="card">
                                            <div class="image-holder">
                                                <img src="{{ $blog->featured_image }}" class="card-img-top"
                                                    alt="{{ getTranslated($blog, 'title') ?? '' }}"
                                                    style="height: 350px;width:350px;">
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-12 text-center">
                                                        <h5 class="card-title">
                                                            {{ \Illuminate\Support\Str::limit(getTranslated($blog, 'title') ?? '', 30, '...') }}
                                                        </h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--END LATEST ARRIVALS-->

    </div>
    <!-- END HEADING SECTION -->
@endsection

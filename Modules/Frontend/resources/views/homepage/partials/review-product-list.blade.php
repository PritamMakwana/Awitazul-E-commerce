@foreach ($products as $product)
    <div class="cbp-item product-card">
        <a href="{{ route('product.details', $product->slug) }}" class="text-decoration-none">
            <div class="card h-100 border-0 shadow-sm hover-shadow transition">
                <!-- Image Carousel -->
                <div class="card-img-top overflow-hidden">
                    <div class="cbp-caption-defaultWrap owl-theme sync-portfolio-carousel owl-carousel ratio ratio-1x1">
                        <div class="item">
                            <img src="{{ $product->thumbnail }}" alt="{{ getTranslated($product, 'title') }}"
                                class="img-fluid object-fit-cover">
                        </div>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="card-body p-3">
                    <!-- Product Title -->
                    <h5 class="card-title text-dark mb-3 line-clamp-2" style="min-height: 3rem;">
                        {{ getTranslated($product, 'title') }}
                    </h5>

                    <!-- Ratings -->
                    @php
                        $average = $product->ratingAverage;

                        $ratingMap = [
                            'very_bad' => 1,
                            'bad' => 2,
                            'neutral' => 3,
                            'good' => 4,
                            'very_good' => 5,
                        ];

                        $rating1 = $ratingMap[$average->answer_1_average] ?? 0;
                        $rating2 = $ratingMap[$average->answer_2_average] ?? 0;
                        $rating3 = $ratingMap[$average->answer_3_average] ?? 0;
                    @endphp

                    <div class="ratings-container">
                        <div class="rating-item d-flex flex-column align-items-start mb-2">
                            <div class="rating-label me-2 fw-semibold text-muted ">
                                <p>1.{{ __('frontend.how-would-you-rate-the-attention-of-our-representation') }}</p>
                            </div>
                            <div class="rating-stars ">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star{{ $i <= $rating1 ? ' text-warning' : ' text-light' }}"></i>
                                @endfor
                            </div>
                        </div>

                        <div class="rating-item d-flex flex-column align-items-start mb-2">
                            <div class="rating-label me-2 fw-semibold text-muted ">
                                <p>2.{{ __('frontend.how-do-you-rate-the-quality-of-our-products') }}
                                </p>
                            </div>
                            <div class="rating-stars">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star{{ $i <= $rating2 ? ' text-warning' : ' text-light' }}"></i>
                                @endfor
                            </div>
                        </div>

                        <div class="rating-item d-flex flex-column align-items-start">
                            <div class="rating-label me-2 fw-semibold text-muted ">
                                <p>3.{{ __('frontend.would-you-recommend-our-products-and-services') }}
                                </p>
                            </div>
                            <div class="rating-stars ">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star{{ $i <= $rating3 ? ' text-warning' : ' text-light' }}"></i>
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
@endforeach

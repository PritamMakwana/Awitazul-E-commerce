@extends('frontend::layouts.master')

@push('styles')
    <style>
        .ratings-container {
            text-align: start;
        }

        .product-card {
            width: 330px;
            margin-bottom: 1.5rem;
        }

        .hover-shadow:hover {
            box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.1) !important;
            transform: translateY(-5px);
            transition: all 0.3s ease;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .rating-stars {
            color: #ffc107;
        }

        .rating-stars .text-light {
            color: #e4e4e4 !important;
        }

        .object-fit-cover {
            object-fit: cover;
            width: 100%;
            height: 100%;
        }

        #load-more {
            padding: 10px 30px;
            border-radius: 50px;
            font-weight: 600;
            background-color: #0d6efd;
            border: none;
            color: white;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        #load-more:hover {
            background-color: #0b5ed7;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        #load-more:disabled {
            background-color: #6c757d;
            cursor: not-allowed;
        }

        #load-more:disabled:hover {
            transform: none;
            box-shadow: none;
        }

        #load-more .spinner-border {
            vertical-align: middle;
            margin-right: 8px;
        }
    </style>
@endpush

@section('content')
    <!--slider sec strat-->
    <section id="slider-sec" class="slider-sec parallax "
        style="background: url('{{ getConfig('secondary_banner_image') ?? asset('frontend/image/banner1.1.jpg') }}') !important;">
    </section>
    <!--slider sec end-->
    <div class="portfolio-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="portfolioHeading text-center">
                        <h1 class="mb-3"> {{ __('frontend.product_quality_review') }}</h1>

                        <div class="col-12">
                            <div class="product-container">

                                @if (isset($emptyState) && $emptyState)
                                    <div class="text-center py-5">
                                        <i class="fas fa-info-circle fa-3x text-muted mb-3"></i>
                                        <h4>No products with reviews yet</h4>
                                        <p class="text-muted">Check back later for product quality reviews</p>
                                    </div>
                                @else
                                    <div class="row" id="product-list-container">
                                        @include('frontend::homepage.partials.review-product-list', [
                                            'products' => $products,
                                        ])
                                    </div>

                                    @if ($products->hasMorePages())
                                        <div class="text-center mt-4">
                                            <button id="load-more" class="btn btn-primary"
                                                data-next-page="{{ $products->nextPageUrl() }}">
                                                {{ __('frontend.load_more') }}
                                            </button>
                                        </div>
                                    @endif
                                @endif
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END PORTOLIO SECTION -->
@endsection



@push('scripts')
    <script>
        $(document).ready(function() {
            $('#load-more').click(function() {
                var button = $(this);
                var url = button.data('next-page');

                if (url) {
                    button.prop('disabled', true);
                    button.html(
                        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>{{ __('frontend.loading') }}'
                    );

                    $.ajax({
                        url: url,
                        type: 'get',
                        dataType: 'json',
                        success: function(response) {
                            if (response.html) {
                                $('#product-list-container').append(response.html);
                                button.data('next-page', response.next_page_url);

                                if (!response.next_page_url) {
                                    button.remove();
                                } else {
                                    button.prop('disabled', false);
                                    button.text(`{{ __('frontend.load_more') }}`);
                                }
                            }
                        },
                        error: function() {
                            button.prop('disabled', false);
                            button.text(`{{ __('frontend.load_more') }}`);
                            alert('Error loading more products');
                        }
                    });
                }
            });
        });
    </script>
@endpush

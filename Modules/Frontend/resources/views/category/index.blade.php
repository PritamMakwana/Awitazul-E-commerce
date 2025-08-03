@extends('frontend::layouts.master')

@section('content')
    <div class="portfolio-section">
        <div class="container">
            <div class="row">

                <div class="col-12">
                    <div class="portfolio-heading text-center my-4">
                        <h2 class="text-center">
                            {{ __('frontend.category') . ': ' . ucfirst(getTranslated($category, 'name')) }}</h2>
                    </div>
                </div>

                <div class="col-12">
                    <div id="product-container">
                        <div class="text-center">
                            <i class="fas fa-spinner fa-spin"></i> {{ __('frontend.products_loading') }}
                        </div>
                    </div>
                    <div class="product-pagination-wrapper"></div>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // product load category wise
        function loadProducts(page = 1) {
            $.ajax({
                url: "{{ route('category.products.ajax', ['slug' => $category->slug]) }}?page=" + page,
                type: "GET",
                beforeSend: function() {
                    $("#product-container").html(
                        '<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</div>');
                },
                success: function(response) {
                    $("#product-container").html(response.products);
                    $(".product-pagination-wrapper").html(response.pagination);
                }
            });
        }

        $(document).on('click', '.pagination a', function(e) {
            e.preventDefault();
            var page = $(this).attr('href').split('page=')[1];
            loadProducts(page);
        });

        $(document).ready(function() {
            loadProducts();
        });
        // end product load category wise
    </script>
@endpush


@push('styles')
    <style>
        .pagination a {
            color: {{ getConfig('website_color_text', '#000000') }} !important;
            border-color: {{ getConfig('website_color_text', '#000000') }} !important;
        }

        .product-pagination-wrapper .pagination .active a {
            background-color: {{ getConfig('website_color_text', '#000000') }} !important;
            border-color: {{ getConfig('website_color_text', '#000000') }} !important;
            color: {{ getConfig('website_color', '#0339AD') }} !important;
        }

        .product-pagination-wrapper .pagination a:hover {
            background-color: {{ getConfig('website_color_text', '#000000') }} !important;
            color: {{ getConfig('website_color', '#0339AD') }} !important;
            border-color: {{ getConfig('website_color_text', '#000000') }} !important;
        }

        .product-pagination-wrapper .page-item.active .page-link {
            z-index: 1;
            color: {{ getConfig('website_color', '#0339AD') }} !important;
            background-color: {{ getConfig('website_color_text', '#000000') }} !important;
            border-color: {{ getConfig('website_color_text', '#000000') }} !important;
        }
    </style>
@endpush

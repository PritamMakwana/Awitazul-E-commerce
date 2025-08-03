@extends('frontend::layouts.master')

@section('content')
    @include('frontend::homepage.banner')

    @include('frontend::homepage.product-section')

    @include('frontend::homepage.our-services')

    @include('frontend::homepage.blog-section')

    {{-- @include('frontend::homepage.banner-2') --}}

    @include('frontend::homepage.testimonials')

    @include('frontend::carousel-slider.product-slider')
@endsection
@push('scripts')
    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: '{{ session('success') }}',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });
            });
        </script>
    @endif


    <script>
        $(document).ready(function() {

            const categoryId = $('.product-category-filter-item').data('filter');
            const url = '{{ route('products.filter') }}?category_id=' + 0;
            loadProducts(url);

            // category click
            $(document).on('click', '.product-category-filter-item', function() {
                const categoryId = $(this).data('filter');
                const url = '{{ route('products.filter') }}?category_id=' + categoryId;
                $('.product-category-filter-item').removeClass('cbp-filter-item-active');
                $(this).addClass('cbp-filter-item-active');
                loadProducts(url);
            });
            // Handle Pagination Click (without reload)
            $(document).on('click', '.pagination a', function(e) {
                e.preventDefault();
                const url = $(this).attr('href');
                const categoryId = $('.cbp-filter-item-active').data('filter');
                const pageUrl = url + '&category_id=' + categoryId;
                loadProducts(pageUrl);
            });
            // funcation use category click and pagination cli
            function loadProducts(url) {
                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        $('.product-container').html(response.products);
                        $('.product-pagination-wrapper').html(response.pagination);
                    },
                    error: function() {
                        alert('Failed to load products.');
                    },
                });
            }
        });
    </script>

@endpush

@push('styles')
    <!-- Other head content -->
    <style>
        .pagination a {
            color: black !important;
            border-color: black !important;
        }

        .product-pagination-wrapper .pagination .active a {
            background-color: black !important;
            border-color: black !important;
            color: white !important;
        }

        .product-pagination-wrapper .pagination a:hover {
            background-color: #333 !important;
            color: white !important;
            border-color: #333 !important;
        }

        .product-pagination-wrapper .page-item.active .page-link {
            z-index: 1;
            color: #fff;
            background-color: black !important;
            border-color: black !important;
        }
    </style>
@endpush

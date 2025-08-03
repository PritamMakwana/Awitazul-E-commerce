<div class="portfolio-section">
    <div class="container">
        <div class="row">

            <div class="col-12">
                <div class="portfolioHeading text-center">
                    <h6 style="margin-bottom: 20px;">{{__('frontend.blog_heading')}}</h6>
                </div>
            </div>
            <!-- END PORTFOLIO HEADING -->

            <div class="col-12">
                <div class="clearfix d-flex justify-content-center">
                    <div id="js-filters-blog-posts" class="cbp-l-filters-button cbp-1-filters-alignCenter">
                        <div data-filter="0" class="blog-category-filter-item cbp-filter-item cbp-filter-item-active">
                            All</div>
                        @foreach ($blogCategories as $category)
                            <div data-filter="{{ $category->id }}" class="blog-category-filter-item cbp-filter-item">
                                {{ ucfirst(getTranslated($category, 'name') ?? '') }}
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="blog-container">
                    @include('frontend::homepage.partials.blogs-list', ['blogs' => $blogs])
                </div>
                <div class="blog-pagination-wrapper">
                </div>
            </div>

        </div>
    </div>
</div>
<!-- END PORTOLIO SECTION -->

@push('scripts')
    <script>
        $(document).ready(function() {

            const categoryId = $('.blog-category-filter-item').data('filter');
            const url = '{{ route('blogs.filter') }}?category_id=' + 0;
            loadBlogs(url);

            // category click
            $(document).on('click', '.blog-category-filter-item', function() {
                const categoryId = $(this).data('filter');
                const url = '{{ route('blogs.filter') }}?category_id=' + categoryId;
                $('.blog-category-filter-item').removeClass('cbp-filter-item-active');
                $(this).addClass('cbp-filter-item-active');
                loadBlogs(url);
            });
            // Handle Pagination Click (without reload)
            $(document).on('click', '.pagination a', function(e) {
                e.preventDefault();
                const url = $(this).attr('href');
                const categoryId = $('.cbp-filter-item-active').data('filter');
                const pageUrl = url + '&category_id=' + categoryId;
                loadBlogs(pageUrl);
            });
            // funcation use category click and pagination click
            function loadBlogs(url) {
                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        $('.blog-container').html(response.blogs);
                        $('.blog-pagination-wrapper').html(response.pagination);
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

        .blog-pagination-wrapper .pagination .active a {
            background-color: black !important;
            border-color: black !important;
            color: white !important;
        }

        .blog-pagination-wrapper .pagination a:hover {
            background-color: #333 !important;
            color: white !important;
            border-color: #333 !important;
        }

        .blog-pagination-wrapper .page-item.active .page-link {
            z-index: 1;
            color: #fff;
            background-color: black !important;
            border-color: black !important;
        }
    </style>
@endpush

   <div class="portfolio-section">
       <div class="container">
           <div class="row">

               <div class="col-12">
                   <div class="portfolioHeading text-center">

                       @if (getConfig('portfolio_title_font_size') == 'default' || !getConfig('portfolio_title_font_size'))
                           <h1
                               style=" color:
{{ getConfig('portfolio_title_color') }} !important; font-family:
{{ getConfig('portfolio_title_font_family') }} !important;padding-bottom: 20px;">
                               {{ getTranslatedConfig('portfolio_title','portfolio_en_title') }}
                           </h1>
                       @else
                           <{{ getConfig('portfolio_title_font_size') }}
                               style=" color:
{{ getConfig('portfolio_title_color') }} !important; font-family:
{{ getConfig('portfolio_title_font_family') }} !important;padding-bottom: 20px;">
                               {{ getTranslatedConfig('portfolio_title','portfolio_en_title') }}
                               </{{ getConfig('portfolio_title_font_size') }}>
                       @endif


                       @if (getConfig('portfolio_desc_font_size') == 'default' || !getConfig('portfolio_desc_font_size'))
                           <p
                               style=" color:
                {{ getConfig('portfolio_desc_color') }} !important; font-family:
                {{ getConfig('portfolio_desc_font_family') }} !important;padding-bottom: 20px;">
                               {{ getTranslatedConfig('portfolio_desc','portfolio_en_desc') }}
                           </p>
                       @else
                           <{{ getConfig('portfolio_desc_font_size') }}
                               style=" color:
                    {{ getConfig('portfolio_desc_color') }} !important; font-family:
                    {{ getConfig('portfolio_desc_font_family') }} !important;padding-bottom: 20px;">
                               {{ getTranslatedConfig('portfolio_desc','portfolio_en_desc') }}
                               </{{ getConfig('portfolio_desc_font_size') }}>
                       @endif

                   </div>
               </div>
               <!-- END PORTFOLIO HEADING -->

               <!-- Filters -->

               <div class="col-12">
                   <div class="clearfix d-flex justify-content-center">
                       <div id="js-filters-blog-posts" class="cbp-l-filters-button cbp-1-filters-alignCenter">
                           <div data-filter="0"
                               class="product-category-filter-item cbp-filter-item cbp-filter-item-active">All</div>
                           @foreach ($categories as $category)
                               <div data-filter="{{ $category->id }}"
                                   class="product-category-filter-item cbp-filter-item">
                                   {{ ucfirst(getTranslated($category, 'name') ?? '') }}
                               </div>
                           @endforeach
                       </div>
                   </div>
               </div>

               <div class="col-12">
                   <div class="product-container">
                       @include('frontend::homepage.partials.product-list', ['products' => $products])
                   </div>
                   <div class="product-pagination-wrapper">
                   </div>
               </div>

           </div>
       </div>
   </div>
   <!-- END PORTOLIO SECTION -->

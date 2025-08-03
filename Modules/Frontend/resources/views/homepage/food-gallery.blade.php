 <!--Food Gallery Start-->
 {{-- <section class="gallery-sec padding-top padding-bottom bg-2" id="gallery-sec">
     <div class="container">
         <div class="row">
             <div class="col-12">
                 <div class="row no-gutters">
                     <div class="col-12 col-lg-6 text-center text-lg-left">
                         <div class="heading-area">
                             <span class="sub-heading"
                                 style="font-size: {{ getConfig('browse_sub_heading_font_size') }}px;
                                font-family: {{ getConfig('browse_sub_heading_font_family') }};
                               color:{{ getConfig('browse_sub_heading_color') }};">{{ getConfig('browse_food_sub_heading') }}</span>
                             <h4 class="heading"
                                 style="font-size: {{ getConfig('browse_heading_font_size') }}px;
                             font-family: {{ getConfig('browse_heading_font_family') }};
                            color:{{ getConfig('browse_heading_color') }};">
                                 {{ getConfig('browse_food_heading') }}</h4>
                         </div>
                     </div>
                     <div class="col-12 col-lg-6 my-auto">
                         <div class="mini-services">
                             <div class="row">
                                 <div class="col-12 col-md-4">
                                     <div class="mini-service-card">
                                         {{-- <i class="las la-brush"></i> --}}
 <i class="{{ getConfig('browse_food_service_icon_1') }}"></i>
 <h4 class="number">{{ getConfig('browse_food_service_number_1') }}</h4>
 <p class="text"
     style="font-size: {{ getConfig('browse_food_service_name_1_font_size') }}px;
                             font-family: {{ getConfig('browse_food_service_name_1_font_family') }};
                            color:{{ getConfig('browse_food_service_name_1_color') }};">
     {{ getConfig('browse_food_service_name_1') }}</p>
 </div>
 </div>
 <div class="col-12 col-md-4">
     <div class="mini-service-card">
         {{-- <i class="las la-pizza-slice"></i> --}}
         <i class="{{ getConfig('browse_food_service_icon_2') }}"></i>
         <h4 class="number">{{ getConfig('browse_food_service_number_2') }}</h4>
         <p class="text"
             style="font-size: {{ getConfig('browse_food_service_name_1_font_size') }}px;
                                         font-family: {{ getConfig('browse_food_service_name_2_font_family') }};
                                        color:{{ getConfig('browse_food_service_name_2_color') }};">
             {{ getConfig('browse_food_service_name_2') }}</p>
     </div>
 </div>
 <div class="col-12 col-md-4">
     <div class="mini-service-card">
         {{-- <i class="las la-mug-hot"></i> --}}
         <i class="{{ getConfig('browse_food_service_icon_3') }}"></i>
         <h4 class="number">{{ getConfig('browse_food_service_number_3') }}</h4>
         <p class="text"
             style="font-size: {{ getConfig('browse_food_service_name_3_font_size') }}px;
                                         font-family: {{ getConfig('browse_food_service_name_3_font_family') }};
                                        color:{{ getConfig('browse_food_service_name_3_color') }};">
             {{ getConfig('browse_food_service_name_3') }}</p>
     </div>
 </div>
 </div>
 </div>
 </div>
 </div>
 </div>
 <div class="col-12">
     <div class="row padding-top portfolio-area">

         @foreach ($products as $product)
             <div class="col-12 col-md-6 col-lg-4 portfolio-item">
                 <div class="portfolio-inner-content">
                     <a href="{{ route('product.details', $product->slug) }}">
                         <div class="item-img-holder position-relative">
                             @php
                                 $videoLink = '';
                                 if (!empty($product->video_link)) {
                                     if (
                                         preg_match('/youtu\.be\/([a-zA-Z0-9_-]+)/', $product->video_link, $matches) ||
                                         preg_match('/v=([a-zA-Z0-9_-]+)/', $product->video_link, $matches)
                                     ) {
                                         $videoLink = 'https://www.youtube.com/embed/' . $matches[1];
                                     }
                                 }
                             @endphp
                             @if (!empty($videoLink))
                                 <iframe width="100%" height="200" style="height: 235px;" src="{{ $videoLink }}"
                                     frameborder="0" allowfullscreen>
                                 </iframe>
                             @else
                                 <img src="{{ $product->thumbnail }}" alt="{{ $product->title }}">
                             @endif

                         </div>
                         <div class="item-detail-area">
                             <div class="d-flex justify-content-between">
                                 <h4 class="item-name">{{ $product->title }}</h4>
                             </div>
                             <div class="d-flex justify-content-between align-items-center">
                                 <div>
                                     <p class="text">
                                         {{ $product->short_description }}
                                     </p>
                                 </div>
                                 <div class="d-flex product-action-buttons"
                                     style="display: flex !important;flex-wrap: wrap;flex-direction: column;">
                                     <div class="item-reviews"
                                         style="display: flex;justify-content: flex-end;margin-bottom: 6px;margin-right: 12px;">
                                         <p class="text">$ {{ $product->discount_price }}</p>
                                     </div>
                                     <div style="display: flex !important;flex-direction: row;">
                                         <div style="margin-right: 10px;margin-top: 0px !important;border: none !important;padding: 0px !important;"
                                             class="main-btn rounded-pill">
                                             <a href="https://wa.me/{{ getConfig('contact_phone_number') }}/?text={{ urlencode('Check out this product: ' . $product->title . '' . route('product.details', $product->slug)) }}"
                                                 target="_blank" class="btn btn-success btn-sm">
                                                 <i class="fab fa-whatsapp"></i>
                                             </a>
                                         </div>
                                         <div style="margin-right: 10px;margin-top: 0px !important;border: none !important;padding: 0px !important;"
                                             class="main-btn rounded-pill">
                                             <button type="button"
                                                 style="color: #FFFFFF !important;background-color:#fc2547 !important;background-image: linear-gradient(to right, #fc2547 0%, #ff5a00 50%, #fc2547 100%) !important;"
                                                 class="btn btn-danger btn-sm"
                                                 onclick="addToCart({{ $product->id }})">
                                                 <i class="fas fa-cart-plus"></i>
                                             </button>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </a>
                 </div>
             </div>
         @endforeach

     </div>
     @if ($hasMoreThanValueProducts)
         <div class="row">
             <div class="col-12 col-lg-6 offset-lg-3">
                 <a href="{{ route('browse.food.index') }}" class="btn main-btn rounded-pill w-100">
                     Browse More Food Options
                 </a>
             </div>
         </div>
     @endif
 </div>
 </div>
 </div>
 </section> --}}
 <!--Food Gallery End end-->

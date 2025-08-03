        <!--START LATEST ARRIVALS-->
        {{-- <div class="lastest_arrivals"> --}}
        <div class="">
            <div class="container">
                <div class="row">
                    <div class="col-12 mb-4 product-carousel-heading">
                        <h1>{{ __('frontend.other_products') }}</h1>
                    </div>

                    <div class="col-12">
                        <div class="lastest_featured_products owl-carousel owl-theme">
                            @foreach ($randomProducts as $product)
                                <div class="lastest_arrival_items item"
                                    onclick="location.href='{{ route('product.details', $product->slug) }}'">
                                    <a href="{{ route('product.details', $product->slug) }}">
                                        <div class="card">
                                            <div class="image-holder">
                                                <img src="{{ $product->thumbnail }}" class="card-img-top"
                                                    alt="{{ getTranslated($product, 'title') }}">
                                            </div>
                                            <div class="card-body">
                                                <div class="col-12 text-center">
                                                    <h5 class="card-title product-carousel-title">
                                                        {{ \Illuminate\Support\Str::limit(getTranslated($product, 'title'), 30, '...') }}
                                                    </h5>
                                                </div>
                                                <div class="col-12 text-center">
                                                    <a href="mailto:{{ getConfig('contact_email') }}?subject=Check%20out%20this%20product&body=Check%20out%20this%20product:%20{{ getTranslated($product, 'title') }}%20-%20$%20{{ route('product.details', $product->slug) }}"
                                                        target="_blank" class="btn btn-primary btn-sm"
                                                        style="margin-left: 5px;">
                                                        <i class="fas fa-envelope"></i>
                                                    </a>

                                                    <a href="tel:{{ getConfig('contact_phone_number') }}"
                                                        class="btn btn-info btn-sm" style="margin-left: 5px;">
                                                        <i class="fas fa-phone"></i>
                                                    </a>
                                                    @if (filled(getConfig('whatsapp_number')))
                                                        <a href="https://wa.me/{{ getConfig('whatsapp_number') }}/?text={{ urlencode('Check out this product: ' . getTranslated($product, 'title') . ' ' . route('product.details', $product->slug)) }}"
                                                            target="_blank" class="btn btn-success btn-sm">
                                                            <i class="fab fa-whatsapp"></i>
                                                        </a>
                                                    @endif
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

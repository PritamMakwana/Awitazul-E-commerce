@foreach ($products as $product)
    <div class="cbp-item {{ $product->category->name ?? '' }}">
        <a href="{{ route('product.details', $product->slug) }}">
            <div class="cbp-caption-defaultWrap  owl-theme sync-portfolio-carousel owl-carousel">
                <div class="item">
                    <img src="{{ $product->thumbnail }}" alt="{{ getTranslated($product, 'title') }}">
                </div>
            </div>
            <div class="row">

                <div class="col-12 text-center">
                    <div class="cbp-l-grid-blog-title product-section-title">
                        <a href="{{ route('product.details', $product->slug) }}" target="_blank"
                            class="portfolio-title">{{ getTranslated($product, 'title') }}</a>

                        <div class="product-icon">
                            <a href="mailto:{{ getConfig('contact_email') }}?subject=Check%20out%20this%20product&body=Check%20out%20this%20product:%20{{ $product->title }}%20%20{{ route('product.details', $product->slug) }}"
                                target="_blank" class="btn btn-primary btn-sm">
                                <i class="fas fa-envelope"></i>
                            </a>

                            <a href="tel:{{ getConfig('contact_phone_number') }}" class="btn btn-info btn-sm">
                                <i class="fas fa-phone"></i>
                            </a>

                            @if (filled(getConfig('whatsapp_number')))
                                <a href="https://wa.me/{{ getConfig('whatsapp_number') }}/?text={{ urlencode('Check out this product: ' . $product->title . ' ' . route('product.details', $product->slug)) }}"
                                    target="_blank" class="btn btn-success btn-sm">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </a>
    </div>
@endforeach

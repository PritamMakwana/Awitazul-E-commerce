<!-- START TESTIMONIALS SECTION -->
<div class="testimonials">
    <div class="container">
        <div class="row">
            <div class="col-12 mb-4 text-center">
                <h1>{{ __('frontend.testimonials_heading') }}</h1>
            </div>
        </div>

        <div class="testimonial-slider">
            @foreach ($testimonials as $testimonial)
                <div class="testimonial-item">
                    <div class="">
                        @if ($testimonial->image)
                            <div class="image-holder">
                                <img src="{{ $testimonial->image }}" class="card-img-top" alt="{{ $testimonial->name }}">
                            </div>
                        @endif
                        <div class=" text-center">
                            <h5 class="card-title">{{ $testimonial->name ?? '' }}</h5>
                            <h6 class="card-subtitle text-muted">{{ $testimonial->city ?? '' }}</h6>
                            <p class="card-text mt-2">{{ getTranslated($testimonial, 'message') ?? '' }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
<!-- END TESTIMONIALS SECTION -->

@push('scripts')
    <script>
        $(document).ready(function() {
            $('.testimonial-slider').slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 3000,
                dots: true,
                arrows: false,
                adaptiveHeight: true
            });
        });
    </script>
@endpush

@push('styles')
    <style>
        .testimonial-slider {
            margin: 0 auto;
            max-width: 800px;
        }

        .testimonial-item {
            padding: 15px;
        }

        .testimonials .card {
            border: none;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            width: 100%;
        }

        .testimonials .image-holder {
            text-align: center;
            padding: 25px;
            display: flex;
            flex-direction: row;
            justify-content: center;
        }

        .testimonials .image-holder img {
            max-width: 100px;
            height: auto;
            border-radius: 50%;
        }
    </style>
@endpush

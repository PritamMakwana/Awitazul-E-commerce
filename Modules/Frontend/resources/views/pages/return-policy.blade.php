@extends('frontend::layouts.master')

@push('styles')
    <style>
        .return-content {
            font-size: 16px;
            line-height: 1.8;
        }

        .return-section {
            margin-bottom: 40px;
        }

        .return-title {
            font-size: 28px;
            margin-bottom: 20px;
            color: {{ getConfig('website_color_text', 'white') }};
            font-weight: 600;
        }

        .return-subtitle {
            font-size: 22px;
            margin: 25px 0 15px;
            color: {{ getConfig('website_color_text', 'white') }};
            font-weight: 500;
        }
    </style>
@endpush

@section('content')
    <!-- Return Policy Start -->
    <section class="contact-sec" id="contact-sec">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="return-header text-center mb-5 wow fadeInUp">
                        <span class="fly-text">{{ __('frontend.return_policy') }}</span>
                        <h1 class="large-heading">
                            {{ __('frontend.return_policy_title') }}
                        </h1>
                    </div>

                    <div class="return-content wow fadeInUp" data-wow-delay="0.2s">
                        <div class="return-section">
                            <h2 class="return-title">{{ __('frontend.return_introduction') }}</h2>
                            <p>{{ __('frontend.return_introduction_content') }}</p>
                        </div>

                        <div class="return-section">
                            <h2 class="return-subtitle">{{ __('frontend.return_eligibility') }}</h2>
                            <p>{{ __('frontend.return_eligibility_content') }}</p>
                            <ul>
                                <li>{{ __('frontend.return_timeframe') }}</li>
                                <li>{{ __('frontend.return_condition') }}</li>
                                <li>{{ __('frontend.original_packaging') }}</li>
                            </ul>
                        </div>

                        <div class="return-section">
                            <h2 class="return-subtitle">{{ __('frontend.non_returnable_items') }}</h2>
                            <p>{{ __('frontend.non_returnable_items_content') }}</p>
                        </div>

                        <div class="return-section">
                            <h2 class="return-subtitle">{{ __('frontend.return_process') }}</h2>
                            <p>{{ __('frontend.return_process_content') }}</p>
                            <ol>
                                <li>{{ __('frontend.contact_customer_service') }}</li>
                                <li>{{ __('frontend.package_item') }}</li>
                                <li>{{ __('frontend.ship_return') }}</li>
                            </ol>
                        </div>

                        <div class="return-section">
                            <h2 class="return-subtitle">{{ __('frontend.refund_process') }}</h2>
                            <p>{{ __('frontend.refund_process_content') }}</p>
                        </div>

                        <div class="return-section">
                            <h2 class="return-subtitle">{{ __('frontend.exchanges') }}</h2>
                            <p>{{ __('frontend.exchanges_content') }}</p>
                        </div>

                        <div class="return-section">
                            <h2 class="return-subtitle">{{ __('frontend.shipping_costs') }}</h2>
                            <p>{{ __('frontend.shipping_costs_content') }}</p>
                        </div>

                        <div class="return-section">
                            <h2 class="return-subtitle">{{ __('frontend.contact_us') }}</h2>
                            <p>{{ __('frontend.return_contact_content') }}</p>
                            <p>
                                <strong>{{ __('frontend.email') }}:</strong>
                                <a href="mailto:{{ getConfig('contact_email') }}">{{ getConfig('contact_email') }}</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Return Policy End -->
@endsection

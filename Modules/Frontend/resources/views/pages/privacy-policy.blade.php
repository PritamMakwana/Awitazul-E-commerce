@extends('frontend::layouts.master')

@push('styles')
    <style>
        .privacy-content {
            font-size: 16px;
            line-height: 1.8;
        }

        .privacy-section {
            margin-bottom: 40px;
        }

        .privacy-title {
            font-size: 28px;
            margin-bottom: 20px;
            color: {{ getConfig('website_color_text', 'white') }};
            font-weight: 600;
        }

        .privacy-subtitle {
            font-size: 22px;
            margin: 25px 0 15px;
            color: {{ getConfig('website_color_text', 'white') }};
            font-weight: 500;
        }
    </style>
@endpush

@section('content')
    <!-- Privacy Policy Start -->
    <section class="contact-sec" id="contact-sec">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="privacy-header text-center mb-5 wow fadeInUp">
                        <span class="fly-text">{{ __('frontend.privacy_policy') }}</span>
                        <h1 class="large-heading">
                            {{ __('frontend.privacy_policy_title') }}
                        </h1>
                    </div>

                    <div class="privacy-content wow fadeInUp" data-wow-delay="0.2s">
                        <div class="privacy-section">
                            <h2 class="privacy-title">{{ __('frontend.privacy_introduction') }}</h2>
                            <p>{{ __('frontend.privacy_introduction_content') }}</p>
                        </div>

                        <div class="privacy-section">
                            <h2 class="privacy-subtitle">{{ __('frontend.information_we_collect') }}</h2>
                            <p>{{ __('frontend.information_we_collect_content') }}</p>
                            <ul>
                                <li>{{ __('frontend.personal_information') }}</li>
                                <li>{{ __('frontend.usage_data') }}</li>
                                <li>{{ __('frontend.cookies_data') }}</li>
                            </ul>
                        </div>

                        <div class="privacy-section">
                            <h2 class="privacy-subtitle">{{ __('frontend.how_we_use_info') }}</h2>
                            <p>{{ __('frontend.how_we_use_info_content') }}</p>
                        </div>

                        <div class="privacy-section">
                            <h2 class="privacy-subtitle">{{ __('frontend.data_protection') }}</h2>
                            <p>{{ __('frontend.data_protection_content') }}</p>
                        </div>

                        <div class="privacy-section">
                            <h2 class="privacy-subtitle">{{ __('frontend.third_party_disclosure') }}</h2>
                            <p>{{ __('frontend.third_party_disclosure_content') }}</p>
                        </div>

                        <div class="privacy-section">
                            <h2 class="privacy-subtitle">{{ __('frontend.your_rights') }}</h2>
                            <p>{{ __('frontend.your_rights_content') }}</p>
                        </div>

                        <div class="privacy-section">
                            <h2 class="privacy-subtitle">{{ __('frontend.changes_to_policy') }}</h2>
                            <p>{{ __('frontend.changes_to_policy_content') }}</p>
                        </div>

                        <div class="privacy-section">
                            <h2 class="privacy-subtitle">{{ __('frontend.contact_us') }}</h2>
                            <p>{{ __('frontend.privacy_contact_content') }}</p>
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
    <!-- Privacy Policy End -->
@endsection

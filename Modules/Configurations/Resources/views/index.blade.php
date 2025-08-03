@extends('admin.layouts.app')
@section('title', __('configurations::lang.name'))
@section('content')
    <div class="app-main__inner">
        <div class="row mb-2 mb-xl-3">
            <div class="col-auto d-none d-sm-block">
                <h3>{{ __('global-lang.configurations') }}</h3>
                <hr>
            </div>
        </div>
        <form action="{{ route('configurations.save') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-12">
                    <!-- configurations -->
                    @include('configurations::configurations.config')
                    <div class="divider">
                    </div>

                    <!-- banner configurations -->
                    @include('configurations::banner.banner')

                    @include('configurations::our-services.our-services')

                    @include('configurations::portfolio.portfolio')

                    @include('configurations::banner-2.banner-2')



                    <!-- footer configurations -->
                    {{-- @include('configurations::footer.footer-config')

                    <!-- social media configurations -->
                    @include('configurations::social_media.social_media')

                    @include('configurations::login.login-config')

                    @include('configurations::register.register-config')

                    @include('configurations::browse_food.browse-food-config')

                    @include('configurations::testimonial.testimonial-config')

                    @include('configurations::footer_service.footer-service-config') --}}

                    @include('configurations::seo_home.seo-home-config')

                    @include('configurations::google_analytics.google-analytics-config')

                    @include('configurations::contact-details.contact-details')

                    @include('configurations::website-color.website-color')

                    @include('configurations::menu-color.menu-color')

                    <!-- footer configurations -->
                    {{-- @include('configurations::system.system') --}}

                    <div class="card main-card mb-3">
                        <div class="card-body">
                            <button type="submit"
                                class="btn btn-primary my-2 col-md-1">{{ __('global-lang.save') }}</button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
@endsection

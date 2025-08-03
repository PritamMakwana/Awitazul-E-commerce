@php
    $desktopBanner = getConfig('banner_image') ?: '';
    $tabletBanner = getConfig('banner_image_tablet') ?: $desktopBanner;
    $mobileBanner = getConfig('banner_image_mobile') ?: $desktopBanner;
@endphp
@push('styles')
    <style>
        .banner-home-image {
            background: url('{{ asset($desktopBanner) }}') !important;
            ;
            background-size: cover;
        }

        /* Tablet */
        @media (max-width: 991.98px) {
            .banner-home-image {
                background-image: url('{{ asset($tabletBanner) }}') !important;
            }
        }

        /* Mobile */
        @media (max-width: 767.98px) {
            .banner-home-image {
                background-image: url('{{ asset($mobileBanner) }}') !important;
            }
        }
    </style>
@endpush

<!--BANNER START-->
<div class="homer-banner banner-home-image"
    style="
   background-size: cover !important;
    background-position: center !important;
    background-repeat: no-repeat; !important">
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-12">
                <div class="banner-description-old">

                    @if (getConfig('banner_sub_title_font_size') == 'default' || !getConfig('banner_sub_title_font_size'))
                        <span class="animated fadeInRight delay-1s mt-1 {{ getConfig('banner_sub_title_position') }}"
                            style=" color:
                           {{ getConfig('banner_sub_title_color') }} !important; font-family:
                        {{ getConfig('banner_sub_title_font_family') }} !important;
                        @if (getConfig('banner_sub_title_bg_color_apply') == 'YES') background-color: {{ getConfig('banner_sub_title_bg_color') }} !important; @endif">
                            {{ getTranslatedConfig('banner_sub_title', 'banner_en_sub_title') }}
                        </span>
                    @else
                        <{{ getConfig('banner_sub_title_font_size') }}
                            class="animated fadeInRight delay-1s mt-1 {{ getConfig('banner_sub_title_position') }}"
                            style=" color:
                               {{ getConfig('banner_sub_title_color') }} !important; font-family:
                               {{ getConfig('banner_sub_title_font_family') }} !important;
                            @if (getConfig('banner_sub_title_bg_color_apply') == 'YES') background-color: {{ getConfig('banner_sub_title_bg_color') }} !important; @endif">
                            {{ getTranslatedConfig('banner_sub_title', 'banner_en_sub_title') }}
                            </{{ getConfig('banner_sub_title_font_size') }}>
                    @endif


                    @if (getConfig('banner_title_font_size') == 'default' || !getConfig('banner_title_font_size'))
                        <span
                            class="mt-1 w-sm-100 w-md-100 w-lg-25 animated fadeInLeft delay-1s {{ getConfig('banner_title_position') }}"
                            style=" color:
                       {{ getConfig('banner_title_color') }} !important; font-family:
                       {{ getConfig('banner_title_font_family') }} !important;">
                            {{ getTranslatedConfig('banner_title', 'banner_en_title') }}
                        </span>
                    @else
                        <{{ getConfig('banner_title_font_size') }}
                            class="mt-1 w-sm-100 w-md-100 w-lg-25 animated fadeInLeft delay-1s {{ getConfig('banner_title_position') }}"style=" color:
                           {{ getConfig('banner_title_color') }} !important; font-family:
                           {{ getConfig('banner_title_font_family') }} !important;">
                            {{ getTranslatedConfig('banner_title', 'banner_en_title') }}
                            </{{ getConfig('banner_title_font_size') }}>
                    @endif

                    @if (getConfig('banner_description_font_size') == 'default' || !getConfig('banner_description_font_size'))
                        <span
                            class="mt-1 w-sm-100 w-md-100 w-lg-25 animated fadeInLeft delay-1s {{ getConfig('banner_position') }}"
                            style=" color:
                   {{ getConfig('banner_description_color') }} !important; font-family:
                   {{ getConfig('banner_description_font_family') }} !important;">
                            {{ getTranslatedConfig('banner_description', 'banner_en_description') }}
                        </span>
                    @else
                        <{{ getConfig('banner_description_font_size') }}
                            class="mt-1 w-sm-100 w-md-100 w-lg-25 animated fadeInLeft delay-1s {{ getConfig('banner_position') }}"style=" color:
                       {{ getConfig('banner_description_color') }} !important; font-family:
                       {{ getConfig('banner_description_font_family') }} !important;">
                            {{ getTranslatedConfig('banner_description', 'banner_en_description') }}
                            </{{ getConfig('banner_description_font_size') }}>
                    @endif

                    {{-- <a href="book-shop/product-listing.html" class="btn animated fadeInLeft delay-1s"><h1>SHOP NOW </h1><i
                        class="fas fa-arrow-right"></i>
                </a> --}}
                    @if (getConfig('banner_button') != '')
                        <a href="{{ getConfig('banner_button_link') }}" target="_blank"
                            class="btn animated fadeInLeft delay-1s "
                            style="display: flex;{{ getConfig('banner_button_position') }};">
                            @if (getConfig('banner_button_font_size') == 'default' || !getConfig('banner_button_font_size'))
                                <h1
                                    style="color:{{ getConfig('banner_button_color') }} !important; font-family:
                                        {{ getConfig('banner_button_font_family') }} !important;
                                          border-bottom: 1px solid {{ getConfig('banner_button_color') }};">
                                    {{ getTranslatedConfig('banner_button', 'banner_en_button') }}<i
                                        class="fas fa-arrow-right" style="margin-left: 10px;"></i>
                                </h1>
                            @else
                                <{{ getConfig('banner_button_font_size') }}
                                    style=" color:
                                            {{ getConfig('banner_button_color') }} !important; font-family:
                                            {{ getConfig('banner_button_font_family') }} !important;
                                            border-bottom: 1px solid {{ getConfig('banner_button_color') }};">
                                    {{ getTranslatedConfig('banner_button', 'banner_en_button') }}<i
                                        class="fas fa-arrow-right" style="margin-left: 10px;"></i>
                                    </{{ getConfig('banner_button_font_size') }}>
                            @endif



                        </a>

                    @endif





                </div>
            </div>
        </div>
    </div>
</div>
<!--BANNER END-->

    <!--START BANNER SECTION-->
    {{-- <div class="banner-section parallax-slide"
        style="background-image: url('{{ asset(getConfig('banner_2_image')) }}') !important;
    background-size: cover !important;
    background-repeat: no-repeat !important;
    background-attachment: fixed !important;
    background-position: center -258.35px !important;"> --}}

    <div class="banner-section parallax-slide"
        style="
background-size: cover !important;
background-repeat: no-repeat !important;
background-attachment: fixed !important;
background-position: center -258.35px !important;">
        <div class="container">
            <div class="row">
                <div class="col-12 col-lg-12 text-center text-lg-left">
                    <div class="banner-content-wrapper">

                        @if (getConfig('banner_2_sub_title_font_size') == 'default' || !getConfig('banner_2_sub_title_font_size'))
                            <span
                                style=" color:
                        {{ getConfig('banner_2_sub_title_color') }} !important; font-family:
                        {{ getConfig('banner_2_sub_title_font_family') }} !important;">
                                {{ getConfig('banner_2_sub_title') }}
                            </span>
                        @else
                            <{{ getConfig('banner_2_sub_title_font_size') }}
                                style=" color:
                            {{ getConfig('banner_2_sub_title_color') }} !important; font-family:
                            {{ getConfig('banner_2_sub_title_font_family') }} !important;">
                                {{ getConfig('banner_2_sub_title') }}
                                </{{ getConfig('banner_2_sub_title_font_size') }}>
                        @endif

                        @if (getConfig('banner_2_title_font_size') == 'default' || !getConfig('banner_2_title_font_size'))
                            <h1
                                style=" color:
                    {{ getConfig('banner_2_title_color') }} !important; font-family:
                    {{ getConfig('banner_2_title_font_family') }} !important;">
                                {{ getConfig('banner_2_title') }}
                            </h1>
                        @else
                            <{{ getConfig('banner_2_title_font_size') }}
                                style=" color:
                        {{ getConfig('banner_2_title_color') }} !important; font-family:
                        {{ getConfig('banner_2_title_font_family') }} !important;">
                                {{ getConfig('banner_2_title') }}
                                </{{ getConfig('banner_2_title_font_size') }}>
                        @endif

                        @if (getConfig('banner_2_description_font_size') == 'default' || !getConfig('banner_2_description_font_size'))
                            <p
                                style=" color:
                {{ getConfig('banner_2_description_color') }} !important; font-family:
                {{ getConfig('banner_2_description_font_family') }} !important;">
                                {{ getConfig('banner_2_description') }}
                            </p>
                        @else
                            <{{ getConfig('banner_2_description_font_size') }}
                                style=" color:
                    {{ getConfig('banner_2_description_color') }} !important; font-family:
                    {{ getConfig('banner_2_description_font_family') }} !important;">
                                {{ getConfig('banner_2_description') }}
                                </{{ getConfig('banner_2_description_font_size') }}>
                        @endif


                        <button type="button" class="btn green-color-yellow-gradient-btn">BUY NOW</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--END BANNER SECTION-->

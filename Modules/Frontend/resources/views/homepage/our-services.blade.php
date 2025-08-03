    <!--START OUR SERVICES-->
    {{-- <div class="our-services">
        <div class="container">
            <div class="row">

                <div class="col-sm-12 col-md-12 col-lg-3">
                    <div class="service">
                        <div class="media">
                            <div class="service-card">
                                <i class="fas fa-truck mr-3"></i>
                                <div class="media-body">
                                    <h5 class="mt-0">Free Shipping Item</h5>
                                    <span>Order over $500</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-12 col-lg-3">
                    <div class="service">
                        <div class="media">
                            <div class="service-card">
                                <i class="fas fa-undo mr-3"></i>
                                <div class="media-body">
                                    <h5 class="mt-0">Money Back Guarantee</h5>
                                    <span>100% money back</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-12 col-lg-3">
                    <div class="service">
                        <div class="media">
                            <div class="service-card">
                                <i class="fas fa-piggy-bank mr-3"></i>
                                <div class="media-body">
                                    <h5 class="mt-0">Cash On Delivery</h5>
                                    <span>Lorem ipsum dolor amet</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-12 col-lg-3">
                    <div class="service">
                        <div class="media">
                            <div class="service-card">
                                <i class="fas fa-hands-helping mr-3"></i>
                                <div class="media-body">
                                    <h5 class="mt-0">Help & Support</h5>
                                    <span>Call us: +0123,4567.89</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    <!--END OUR SERVICES-->


    <!--START OUR SERVICES-->

    <div class="our-services">
        <div class="container">
            <div class="row">
                @php
                    $services = [
                        [
                            'icon' => getConfig('service_1_icon') ?? 'fas fa-truck',
                            'heading' => getTranslatedConfig('service_1_heading', 'service_1_en_heading'),
                            'heading_font_size' => getConfig('service_1_heading_font_size'),
                            'heading_color' => getConfig('service_1_heading_color'),
                            'heading_font_family' => getConfig('service_1_heading_font_family'),
                            'sub_heading' => getTranslatedConfig('service_1_sub_heading', 'service_1_en_sub_heading'),
                            'sub_heading_font_size' => getConfig('service_1_sub_heading_font_size'),
                            'sub_heading_color' => getConfig('service_1_sub_heading_color'),
                            'sub_heading_font_family' => getConfig('service_1_sub_heading_font_family'),
                        ],
                        [
                            'icon' => getConfig('service_2_icon') ?? 'fas fa-undo',
                            'heading' => getTranslatedConfig('service_2_heading', 'service_2_en_heading'),
                            'heading_font_size' => getConfig('service_2_heading_font_size'),
                            'heading_color' => getConfig('service_2_heading_color'),
                            'heading_font_family' => getConfig('service_2_heading_font_family'),
                            'sub_heading' => getTranslatedConfig('service_2_sub_heading', 'service_2_en_sub_heading'),
                            'sub_heading_font_size' => getConfig('service_2_sub_heading_font_size'),
                            'sub_heading_color' => getConfig('service_2_sub_heading_color'),
                            'sub_heading_font_family' => getConfig('service_2_sub_heading_font_family'),
                        ],
                        [
                            'icon' => getConfig('service_3_icon') ?? 'fas fa-piggy-bank',
                            'heading' => getTranslatedConfig('service_3_heading', 'service_3_en_heading'),
                            'heading_font_size' => getConfig('service_3_heading_font_size'),
                            'heading_color' => getConfig('service_3_heading_color'),
                            'heading_font_family' => getConfig('service_3_heading_font_family'),
                            'sub_heading' => getTranslatedConfig('service_3_sub_heading', 'service_3_en_sub_heading'),
                            'sub_heading_font_size' => getConfig('service_3_sub_heading_font_size'),
                            'sub_heading_color' => getConfig('service_3_sub_heading_color'),
                            'sub_heading_font_family' => getConfig('service_3_sub_heading_font_family'),
                        ],
                        [
                            'icon' => getConfig('service_4_icon') ?? 'fas fa-hands-helping',
                            'heading' => getTranslatedConfig('service_4_heading', 'service_4_en_heading'),
                            'heading_font_size' => getConfig('service_4_heading_font_size'),
                            'heading_color' => getConfig('service_4_heading_color'),
                            'heading_font_family' => getConfig('service_4_heading_font_family'),
                            'sub_heading' => getTranslatedConfig('service_4_sub_heading', 'service_4_en_sub_heading'),
                            'sub_heading_font_size' => getConfig('service_4_sub_heading_font_size'),
                            'sub_heading_color' => getConfig('service_4_sub_heading_color'),
                            'sub_heading_font_family' => getConfig('service_4_sub_heading_font_family'),
                        ],
                    ];
                @endphp

                @foreach ($services as $service)
                    <div class="col-sm-12 col-md-12 col-lg-3">
                        <div class="service">
                            <div class="">
                                <div class="service-card">
                                    <div class="media-body text-center">
                                        <i class="{{ $service['icon'] }} mr-3"></i>
                                        @if ($service['heading_font_size'] == 'default' || !$service['heading_font_size'])
                                            <h5 class="mt-0"
                                                style="color: {{ $service['heading_color'] }} !important; font-family: {{ $service['heading_font_family'] }} !important;">
                                                {{ $service['heading'] }}
                                            </h5>
                                        @else
                                            <<?php echo $service['heading_font_size']; ?> class="mt-0"
                                                style="color: {{ $service['heading_color'] }} !important; font-family: {{ $service['heading_font_family'] }} !important;">
                                                {{ $service['heading'] }}
                                                </<?php echo $service['heading_font_size']; ?>>
                                        @endif

                                        @if ($service['sub_heading_font_size'] == 'default' || !$service['sub_heading_font_size'])
                                            <span
                                                style="color: {{ $service['sub_heading_color'] }} !important; font-family: {{ $service['sub_heading_font_family'] }} !important;">
                                                {{ $service['sub_heading'] }}
                                            </span>
                                        @else
                                            <<?php echo $service['sub_heading_font_size']; ?>
                                                style="color: {{ $service['sub_heading_color'] }} !important; font-family: {{ $service['sub_heading_font_family'] }} !important;">
                                                {{ $service['sub_heading'] }}
                                                </<?php echo $service['sub_heading_font_size']; ?>>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </div>
    <!--END OUR SERVICES-->

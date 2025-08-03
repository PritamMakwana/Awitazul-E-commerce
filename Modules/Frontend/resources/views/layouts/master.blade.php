@include('frontend::layouts.head')

<body>

    <a class="scroll-top-arrow" href="javascript:void(0);"><i class="fa fa-angle-up"></i></a>

    <!--LOADER-->
    <div class="loader">
        <div class="loader-spinner"></div>
    </div>
    <!--LOADER-->

    <!--Header Start-->
    @include('frontend::layouts.header')
    <!--Header End-->

    @yield('content')
    @include('frontend::layouts.models')

    <!--Footer Start-->
    @include('frontend::layouts.footer')
    <!--Footer End-->

    @include('frontend::layouts.js')
</body>

</html>

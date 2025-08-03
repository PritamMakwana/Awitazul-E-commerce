<!-- JavaScript -->
<script>
    let baseUrl = window.location.origin;
</script>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id={{ getConfig('google_analytics_id') ?? 'TGS5S59SW6' }}">
</script>
<script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());
    gtag('config', '{{ getConfig('google_analytics_id') ?? 'TGS5S59SW6' }}');
</script>

<!-- Google tag (gtag.js) -->
{{-- <script async src="https://www.googletagmanager.com/gtag/js?id=G-Z4CX9MLGVP"></script>
<script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());
    gtag('config', 'G-Z4CX9MLGVP');
</script> --}}

<!-- JavaScript -->
<script src="{{ url('frontend/vendor/js/bundle.min.js') }}"></script>
<!-- Plugin Js -->
<script src="{{ url('frontend/vendor/js/jquery.fancybox.min.js') }}"></script>
<script src="{{ url('frontend/vendor/js/owl.carousel.min.js') }}"></script>
<script src="{{ url('frontend/vendor/js/swiper.min.js') }}"></script>
<script src="{{ url('frontend/vendor/js/jquery.cubeportfolio.min.js') }}"></script>
<script src="{{ url('frontend/vendor/js/wow.min.js') }}"></script>
<script src="{{ url('frontend/vendor/js/bootstrap-input-spinner.js') }}"></script>
<script src="{{ url('frontend/vendor/js/parallaxie.min.js') }}"></script>
<script src="{{ url('frontend/vendor/js/stickyfill.min.js') }}"></script>
<script src="{{ url('frontend/book-shop/js/nouislider.min.js') }}"></script>

<script src="{{ url('frontend/vendor/js/jquery.themepunch.tools.min.js') }}"></script>
<script src="{{ url('frontend/vendor/js/jquery.themepunch.revolution.min.js') }}"></script>
<!-- SLIDER REVOLUTION EXTENSIONS -->
<script src="{{ url('frontend/vendor/js/extensions/revolution.extension.actions.min.js') }}"></script>
<script src="{{ url('frontend/vendor/js/extensions/revolution.extension.carousel.min.js') }}"></script>
<script src="{{ url('frontend/vendor/js/extensions/revolution.extension.kenburn.min.js') }}"></script>
<script src="{{ url('frontend/vendor/js/extensions/revolution.extension.layeranimation.min.js') }}"></script>
<script src="{{ url('frontend/vendor/js/extensions/revolution.extension.migration.min.js') }}"></script>
<script src="{{ url('frontend/vendor/js/extensions/revolution.extension.navigation.min.js') }}"></script>
<script src="{{ url('frontend/vendor/js/extensions/revolution.extension.parallax.min.js') }}"></script>
<script src="{{ url('frontend/vendor/js/extensions/revolution.extension.slideanims.min.js') }}"></script>
<script src="{{ url('frontend/vendor/js/extensions/revolution.extension.video.min.js') }}"></script>

<!-- Custom Script -->
<script src="{{ url('frontend/book-shop/js/script.js') }}"></script>

<!-- Slick Carousel JS -->
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>

@php
    $locale = app()->getLocale();
    $local = empty($locale) ? ' ' : $locale;
    $local = $local == 'en' ? 'en_' : '';
@endphp

@stack('scripts')

<script>
    // categoty model
    document.addEventListener("DOMContentLoaded", function() {
        let modal = document.getElementById("categoryModal");
        let openModal = document.getElementById("openCategoryModal");
        let closeModal = document.getElementById("closeCategoryModal");
        let categoryList = document.getElementById("categoryList");

        // Open Modal
        openModal.addEventListener("click", function() {
            modal.style.display = "flex";
            fetchCategories();
        });

        // Close Modal
        closeModal.addEventListener("click", function() {
            modal.style.display = "none";
        });

        // Close modal when clicking outside content
        window.addEventListener("click", function(event) {
            if (event.target === modal) {
                modal.style.display = "none";
            }
        });

        // Fetch categories via AJAX
        function fetchCategories() {
            fetch("/categories/list")
                .then(response => response.json())
                .then(data => {
                    categoryList.innerHTML = ""; // Clear previous items
                    data.categories.forEach(category => {
                        let listItem = document.createElement("li");
                        let link = document.createElement("a");
                        link.href = `/category/${category.slug}`;

                        if (`{{ $local }}` === 'en_') {
                            if (category.en_name && typeof category.en_name === "string") {
                                link.textContent = category.en_name.charAt(0).toUpperCase() +
                                    category.en_name.slice(1);
                            } else if (category.name && typeof category.name === "string") {
                                link.textContent = category.name.charAt(0).toUpperCase() + category
                                    .name.slice(1);
                            } else {
                                link.textContent = "Unnamed Category";
                            }
                        } else {
                            if (category.name && typeof category.name === "string") {
                                link.textContent = category.name.charAt(0).toUpperCase() + category
                                    .name.slice(1);
                            } else {
                                link.textContent = "Unnamed Category";
                            }
                        }

                        listItem.appendChild(link);
                        categoryList.appendChild(listItem);
                    });
                })
                .catch(error => console.error("Error loading categories:", error));
        }
    });
    //end categoty model
</script>

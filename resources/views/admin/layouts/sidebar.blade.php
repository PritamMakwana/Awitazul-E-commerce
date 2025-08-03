<nav id="sidebar" class="sidebar js-sidebar">
    <div class="sidebar-content js-simplebar">
        <a class="sidebar-brand" href="{{ url('/dashboard') }}">
            <span class="sidebar-brand-text align-middle">
                {{ getConfig('config_app_name') ?? '' }}
            </span>
            <svg class="sidebar-brand-icon align-middle" width="32px" height="32px" viewBox="0 0 24 24" fill="none"
                stroke="#FFFFFF" stroke-width="1.5" stroke-linecap="square" stroke-linejoin="miter" color="#FFFFFF"
                style="margin-left: -3px">
                <path d="M12 4L20 8.00004L12 12L4 8.00004L12 4Z"></path>
                <path d="M20 12L12 16L4 12"></path>
                <path d="M20 16L12 20L4 16"></path>
            </svg>
        </a>

        <div class="sidebar-user">
            <div class="d-flex justify-content-center">
                <div class="flex-shrink-0">
                    <img src="{{ Auth::user()->profile_pic }}" class="avatar img-fluid rounded me-1"
                        alt="{{ Auth::user()->name }}" />
                </div>
                <div class="flex-grow-1 ps-2">
                    <a class="sidebar-user-title dropdown-toggle" href="#" data-bs-toggle="dropdown"
                        style="text-wrap: balance;">
                        {{ Auth::user()->name }}
                    </a>
                    <div class="dropdown-menu dropdown-menu-start">
                        <a class="dropdown-item" href="#"><i class="align-middle me-1" data-feather="user"></i>
                            Perfil</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="{{ route('get.logout') }}">Cerrar sesión</a>
                    </div>
                    <div class="sidebar-user-subtitle">{{ getRoleName() }} | {{ getGroupName() }}</div>
                </div>
            </div>
        </div>

        <ul class="sidebar-nav">
            <li class="sidebar-item {{ isActive('dashboard') }}">
                <a class="sidebar-link" href="{{ route('dashboard') }}">
                    <i class="align-middle" data-feather="home"></i>
                    <span class="align-middle">Panel de control</span>
                </a>
            </li>
            <li
                class="sidebar-item {{ request()->is('admin/catalog/products/*') || request()->is('admin/catalog/products/*') || request()->is('admin/catalog/products') || request()->is('admin/catalog/products') ? 'active' : '' }}">
                <a data-bs-target="#dashboards" data-bs-toggle="collapse"
                    class="sidebar-link {{ request()->is('admin/catalog/products/*') || request()->is('admin/catalog/products/*') || request()->is('admin/catalog/products') || request()->is('admin/catalog/products') ? '' : 'collapsed' }}"
                    aria-expanded="{{ request()->is('admin/catalog/products/*') || request()->is('admin/catalog/products/*') ? 'true' : 'false' }}">
                    <i class="align-middle" data-feather="folder"></i>
                    <span class="align-middle">Catálogo</span>
                </a>
                <ul id="dashboards"
                    class="sidebar-dropdown list-unstyled collapse {{ request()->is('admin/catalog/products/*') || request()->is('admin/catalog/products') || request()->is('admin/catalog/products') || request()->is('admin/catalog/products/*') ? 'show' : '' }}"
                    data-bs-parent="#sidebar">
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('catalog.admin.product') }}">Productos</a>
                    </li>
                </ul>

                <ul id="dashboards"
                    class="sidebar-dropdown list-unstyled collapse {{ request()->is('admin/catalog/category/*') || request()->is('admin/catalog/category') || request()->is('admin/catalog/category') || request()->is('admin/catalog/category/*') ? 'show' : '' }}"
                    data-bs-parent="#sidebar">
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('catalog.admin.category') }}">Categorías</a>
                    </li>
                </ul>
            </li>

            <!-- Blog Categories and Blogs -->
            <li
                class="sidebar-item {{ request()->is('admin/blogs*') || request()->is('admin/blogs/categories*') ? 'active' : '' }}">
                <a data-bs-target="#blogMenu" data-bs-toggle="collapse"
                    class="sidebar-link {{ request()->is('admin/blogs*') || request()->is('admin/blogs/categories*') ? '' : 'collapsed' }}"
                    aria-expanded="{{ request()->is('admin/blogs*') || request()->is('admin/blogs/categories*') ? 'true' : 'false' }}">
                    <i class="align-middle" data-feather="book"></i>
                    <span class="align-middle">Blogs</span>
                </a>
                <ul id="blogMenu"
                    class="sidebar-dropdown list-unstyled collapse {{ request()->is('admin/blogs*') || request()->is('admin/blogs/categories*') ? 'show' : '' }}"
                    data-bs-parent="#sidebar">
                    <!-- Blog Management -->
                    <li
                        class="sidebar-item {{ request()->is('admin/blogs') || (request()->is('admin/blogs/*') && !request()->is('admin/blogs/categories*')) ? 'active' : '' }}">
                        <a class="sidebar-link" href="{{ route('admin.blogs.index') }}">All Blogs</a>
                    </li>
                    <!-- Blog Categories -->
                    <li class="sidebar-item
      {{ request()->is('admin/blogs/categories*') ? 'active' : '' }}">
                        <a class="sidebar-link" href="{{ route('admin.blogs.categories.index') }}">Categories</a>
                    </li>
                </ul>
            </li>

            <!-- End Blog Categories and Blogs -->

            <li class="sidebar-item {{ request()->is('admin/testimonials*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('admin.testimonials') }}">
                    <i class="align-middle" data-feather="message-circle"></i>
                    <span class="align-middle">Testimonios</span>
                </a>
            </li>

            <li class="sidebar-item {{ request()->is('admin/comments*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('admin.comments.index') }}">
                    <i class="align-middle fas fa-comments"></i>
                    <span class="align-middle">Comments</span>
                </a>
            </li>

            <li class="sidebar-item {{ request()->is('admin/contact-us*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('admin.contact-us.index') }}">
                    <i class="align-middle fas fa-envelope"></i>
                    <span class="align-middle">Contact Us</span>
                </a>
            </li>

            <li class="sidebar-item {{ request()->is('admin/quiz*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('admin.quiz.index') }}">
                    <i class="align-middle fas fa-brain"></i>
                    <span class="align-middle">Quiz</span>
                </a>
            </li>

            {{-- <li class="sidebar-item  {{ isActive('configurations') }}">
                <a class="sidebar-link" href="{{ route('configurations.index') }}">
                    <i class="align-middle" data-feather="sliders"></i>
                    <span class="align-middle">Configuraciones</span>
                </a>
            </li> --}}

            <!-- Configuration -->
            <li class="sidebar-item {{ request()->is('admin/configurations*') ? 'active' : '' }}">
                <a data-bs-target="#configurationsMenu" data-bs-toggle="collapse"
                    class="sidebar-link {{ request()->is('admin/configurations*') ? '' : 'collapsed' }}"
                    aria-expanded="{{ request()->is('admin/configurations*') ? 'true' : 'false' }}">
                    <i class="align-middle" data-feather="sliders"></i>
                    <span class="align-middle">Configuraciones</span>
                </a>
                <ul id="configurationsMenu"
                    class="sidebar-dropdown list-unstyled collapse {{ request()->is('admin/configurations*') ? 'show' : '' }}"
                    data-bs-parent="#sidebar">

                    <!-- website name and logo -->
                    <li
                        class="sidebar-item {{ request()->is('admin/configurations/website-name-and-logo') ? 'active' : '' }}">
                        <a class="sidebar-link"
                            href="{{ route('configurations.website.name.logo.save.get') }}">Website Name And Logo</a>
                    </li>
                    <!-- website banner -->
                    <li class="sidebar-item {{ request()->is('admin/configurations/website-banner') ? 'active' : '' }}">
                        <a class="sidebar-link" href="{{ route('configurations.website.banner.get') }}">Website Banner</a>
                    </li>

                    <!-- website product section -->
                    <li class="sidebar-item {{ request()->is('admin/configurations/website-product') ? 'active' : '' }}">
                        <a class="sidebar-link" href="{{ route('configurations.website.product.section.get') }}">Website Product Section</a>
                    </li>

                    <!-- website our services -->
                    <li class="sidebar-item {{ request()->is('admin/configurations/website-our-services') ? 'active' : '' }}">
                        <a class="sidebar-link" href="{{ route('configurations.website.our.services.get') }}">Website Our Services</a>
                    </li>

                    <!-- website seo -->
                    <li class="sidebar-item {{ request()->is('admin/configurations/website-seo') ? 'active' : '' }}">
                        <a class="sidebar-link" href="{{ route('configurations.seo.get') }}">Website Seo</a>
                    </li>

                    <!-- website contact details -->
                    <li class="sidebar-item {{ request()->is('admin/configurations/website-contact-details') ? 'active' : '' }}">
                        <a class="sidebar-link" href="{{ route('configurations.contact.details.get') }}">Website Contact Details</a>
                    </li>

                    <!-- website color -->
                    <li class="sidebar-item {{ request()->is('admin/configurations/website-color') ? 'active' : '' }}">
                        <a class="sidebar-link" href="{{ route('configurations.color.get') }}">Website Color</a>
                    </li>

                </ul>
            </li>

        </ul>

        <div class="p-1">
            <div class="text-center">
                <div class="d-flex justify-content-center">
                    <div class="flex-shrink-0">
                        <img height="50" width="100" src="{{ asset('images/logo_completo_mr.png') }}"
                            class="img-fluid rounded me-1" alt="NCC" />
                    </div>
                </div>
                <div class="flex-grow-1 ps-2">
                    <span class="sidebar-user-title">
                        Abanicoytu
                    </span><br>
                    <span class="sidebar-user-title">
                        CIUDAD DE MÉXICO
                    </span>
                </div>
            </div>
        </div>
    </div>

</nav>

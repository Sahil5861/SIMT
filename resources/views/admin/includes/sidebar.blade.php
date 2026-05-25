<!-- Main sidebar -->
<div class="sidebar sidebar-dark sidebar-main sidebar-expand-lg">
    <!-- Sidebar content -->
    <div class="sidebar-content">
        <!-- Sidebar header -->
        <div class="sidebar-section">
            <div class="sidebar-section-body d-flex justify-content-center">
                <h5 class="sidebar-resize-hide flex-grow-1 my-auto">Navigation</h5>
                <div>
                    <button type="button"
                        class="btn btn-flat-white btn-icon btn-sm rounded-pill border-transparent sidebar-control sidebar-main-resize d-none d-lg-inline-flex">
                        <i class="ph-arrows-left-right"></i>
                    </button>

                    <button type="button"
                        class="btn btn-flat-white btn-icon btn-sm rounded-pill border-transparent sidebar-mobile-main-toggle d-lg-none">
                        <i class="ph-x"></i>
                    </button>
                </div>
            </div>
        </div>
        <!-- /sidebar header -->

        <!-- Main navigation -->
        <div class="sidebar-section">
            <ul class="nav nav-sidebar" data-nav-type="accordion">

                <!-- Main -->
                <li class="nav-item-header pt-0">
                    <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide">Main</div>
                    <i class="ph-dots-three sidebar-resize-show"></i>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}"
                        class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="ph-house"></i><span>Dashboard</span>
                    </a>
                </li>

                <li class="nav-item-header pt-0">
                    <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide">Masters</div>
                    <i class="ph-dots-three sidebar-resize-show"></i>
                </li>


                <li class="nav-item">
                    <a href="{{ route('admin.brochures.index') }}"
                        class="nav-link {{ request()->routeIs('admin.brochures.index') ? 'active' : '' }}">
                        <i class="fas fa-book-open"></i>
                        <span>Manage Brochures</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.courses.index') }}"
                        class="nav-link {{ request()->routeIs('admin.courses.index') ? 'active' : '' }}">
                        <i class="fas fa-graduation-cap"></i>
                        <span>Manage Courses</span>
                    </a>
                </li>


                @if (Auth::User()->name == 'admin' || Auth::User()->name == 'Admin')
                    <li
                        class="nav-item nav-item-submenu {{ request()->routeIs('admin.blogs.index', 'admin.authors.index', 'admin.blogs.category.index') ? 'nav-item-expanded' : '' }}">
                        <a href="#"
                            class="nav-link {{ request()->routeIs('admin.blogs.index', 'admin.authors.index') ? 'active' : '' }}"><i
                                class="fas fa-blog"></i><span>Manage Blogs</span></a>
                        <ul
                            class="nav-group-sub {{ request()->routeIs('admin.blogs.index', 'admin.authors.index', 'admin.blogs.category.index') ? 'nav-group-sub-expanded' : 'collapse' }}">
                            <li class="nav-item">
                                <a href="{{ route('admin.blogs.index') }}"
                                    class="nav-link {{ request()->routeIs('admin.blogs.index') ? 'active' : '' }}">
                                    <i class="fas fa-newspaper"></i><span>Blogs</span>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('admin.blogs.category.index') }}"
                                    class="nav-link {{ request()->routeIs('admin.blogs.category.index') ? 'active' : '' }}">
                                    <i class="fas fa-file-alt"></i><span>&nbsp; Blogs Category</span>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('admin.authors.index') }}"
                                    class="nav-link {{ request()->routeIs('admin.orders') ? 'active' : '' }}">
                                    <i class="fas fa-users"></i><span>Blog Authors</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif


                @if (Auth::user()->name == 'admin' || Auth::user()->name == 'Admin')
                    <li
                        class="nav-item nav-item-submenu {{ request()->routeIs('admin.college-contacts.index', 'admin.admission-contacts.index') ? 'nav-item-expanded' : '' }}">

                        <a href="#"
                            class="nav-link {{ request()->routeIs('admin.college-contacts.index', 'admin.admission-contacts.index') ? 'active' : '' }}">
                            <i class="fas fa-address-book"></i>
                            <span>Manage Contacts</span>
                        </a>

                        <ul
                            class="nav-group-sub {{ request()->routeIs('admin.college-contacts.index', 'admin.admission-contacts.index') ? 'nav-group-sub-expanded' : 'collapse' }}">

                            <li class="nav-item">
                                <a href="{{ route('admin.college-contacts.index') }}"
                                    class="nav-link {{ request()->routeIs('admin.college-contacts.index') ? 'active' : '' }}">
                                    <i class="fas fa-phone"></i>
                                    <span>College Contact</span>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('admin.admission-contacts.index') }}"
                                    class="nav-link {{ request()->routeIs('admin.admission-contacts.index') ? 'active' : '' }}">
                                    <i class="fas fa-user-graduate"></i>
                                    <span>Admission Contact</span>
                                </a>
                            </li>

                        </ul>
                    </li>
                @endif


                @if (Auth::user()->name == 'admin' || Auth::user()->name == 'Admin')
                    <li
                        class="nav-item nav-item-submenu {{ request()->routeIs('admin.pages.feestructure', 'admin.pages.scholarship', 'admin.pages.applynow') ? 'nav-item-expanded' : '' }}">

                        <a href="javascript:void(0)"
                            class="nav-link {{ request()->routeIs('admin.pages.home', 'admin.pages.feestructure', 'admin.pages.scholarship', 'admin.pages.applynow', 'admin.pages.terms', 'admin.pages.privacy', 'admin.pages.refund') ? 'active' : '' }}">
                            <i class="fas fa-file-alt"></i>
                            <span>Manage Pages</span>
                        </a>

                        <ul
                            class="nav-group-sub {{ request()->routeIs('admin.pages.home','admin.pages.feestructure', 'admin.pages.scholarship', 'admin.pages.applynow', 'admin.pages.terms', 'admin.pages.privacy', 'admin.pages.refund') ? 'nav-group-sub-expanded' : 'collapse' }}">

                            <li class="nav-item">
                                <a href="{{ route('admin.pages.home') }}"
                                    class="nav-link {{ request()->routeIs('admin.pages.home') ? 'active' : '' }}">
                                    <i class="fas fa-home"></i>
                                    <span>Home</span>
                                </a>
                            </li>


                            <li class="nav-item">
                                <a href="{{ route('admin.pages.feestructure') }}"
                                    class="nav-link {{ request()->routeIs('admin.pages.feestructure') ? 'active' : '' }}">
                                    <i class="fas fa-money-bill-wave"></i>
                                    <span>Fee Structure</span>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('admin.pages.scholarship') }}"
                                    class="nav-link {{ request()->routeIs('admin.pages.scholarship') ? 'active' : '' }}">
                                    <i class="fas fa-graduation-cap"></i>
                                    <span>Scholarship</span>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('admin.pages.applynow') }}"
                                    class="nav-link {{ request()->routeIs('admin.pages.applynow') ? 'active' : '' }}">
                                    <i class="fas fa-file-signature"></i>
                                    <span>Apply Now</span>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('admin.pages.terms') }}"
                                    class="nav-link {{ request()->routeIs('admin.pages.terms') ? 'active' : '' }}">

                                    <i class="fas fa-file-contract"></i>

                                    <span>Terms and Conditions</span>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('admin.pages.privacy') }}"
                                    class="nav-link {{ request()->routeIs('admin.pages.privacy') ? 'active' : '' }}">

                                    <i class="fas fa-user-shield"></i>

                                    <span>Privacy Policy</span>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('admin.pages.refund') }}"
                                    class="nav-link {{ request()->routeIs('admin.pages.refund') ? 'active' : '' }}">

                                    <i class="fas fa-undo-alt"></i>

                                    <span>Refund Policy</span>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('admin.pages.checkboxes') }}"
                                    class="nav-link {{ request()->routeIs('admin.pages.checkboxes') ? 'active' : '' }}">
                                    <i class="fas fa-check-square"></i>
                                    <span>Check Boxes</span>
                                </a>
                            </li>

                        </ul>
                    </li>
                @endif


                <li class="nav-item-header pt-0">
                    <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide">Enquiries</div>
                    <i class="ph-dots-three sidebar-resize-show"></i>
                </li>
                {{-- <li
                    class="nav-item nav-item-submenu  {{ request()->routeIs('admin.admission-enquiry.*', 'admin.apply-inquiries.*', 'admin.contacts.*', 'admin.apply-brochures.*') ? 'nav-item-expanded' : '' }}">

                    <a href="#"
                        class="nav-link {{ request()->routeIs('admin.admission-enquiry.*', 'admin.apply-inquiries.*', 'admin.contacts.*', 'admin.apply-brochures.*') ? 'active' : '' }}">
                        <i class="fas fa-address-book"></i>
                        <span>Manage Enquiries</span>
                    </a>

                    <ul
                        class="nav-group-sub {{ request()->routeIs('admin.admission-enquiry.*', 'admin.apply-inquiries.*', 'admin.contacts.*', 'admin.apply-brochures.*') ? 'nav-group-sub-expanded' : 'collapse' }}">

                        <li class="nav-item">
                            <a href="{{ route('admin.admission-enquiry.index') }}"
                                class="nav-link {{ request()->routeIs('admin.admission-enquiry.*') ? 'active' : '' }}">
                                <i class="fas fa-question-circle"></i>
                                <span>&nbsp;Admission Enquiries</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.apply-inquiries.index') }}"
                                class="nav-link {{ request()->routeIs('admin.apply-inquiries.*') ? 'active' : '' }}">
                                <i class="fas fa-user-plus"></i>
                                <span>Admission Apply</span>
                            </a>
                        </li>


                        <li class="nav-item">
                            <a href="{{ route('admin.apply-brochures.index') }}"
                                class="nav-link {{ request()->routeIs('admin.apply-brochures.*') ? 'active' : '' }}">
                                <i class="fas fa-file-signature"></i>
                                <span>Brochures</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.contacts.index') }}"
                                class="nav-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
                                <i class="fas fa-address-book"></i>
                                <span>&nbsp;Contacts</span>
                            </a>
                        </li>

                    </ul>
                </li> --}}

                <li class="nav-item">
                    <a href="{{ route('admin.apply-inquiries.index') }}"
                        class="nav-link {{ request()->routeIs('admin.apply-inquiries.*') ? 'active' : '' }}">
                        <i class="fas fa-question-circle"></i>
                        <span>&nbsp;Admission Enquiries</span>
                    </a>
                </li>

                <li class="nav-item-header pt-0">
                    <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide">Settings</div>
                    <i class="ph-dots-three sidebar-resize-show"></i>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.site-settings.index') }}"
                        class="nav-link {{ request()->routeIs('admin.site-settings.*') ? 'active' : '' }}">
                        <i class="fas fa-cog"></i>
                        <span>&nbsp;Site Settings</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.seo.pages.index') }}"
                        class="nav-link {{ request()->routeIs('admin.seo.pages.*') ? 'active' : '' }}">
                        <i class="fas fa-search"></i>
                        <span>&nbsp;SEO Pages</span>
                    </a>
                </li>


                <li class="nav-item">
                    <a href="{{ route('admin.faq.index') }}"
                        class="nav-link {{ request()->routeIs('admin.faq.*') ? 'active' : '' }}">
                        <i class="fas fa-comments"></i>
                        <span>&nbsp;Manage FAQ</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.social.index') }}"
                        class="nav-link {{ request()->routeIs('admin.social.*') ? 'active' : '' }}">
                        <i class="fas fa-globe"></i>
                        <span>&nbsp;Manage Social Links</span>
                    </a>
                </li>



                {{-- for both admin and vendor --}}

            </ul>
        </div>
        <!-- /main navigation -->
    </div>
    <!-- /sidebar content -->
</div>
<!-- /main sidebar -->

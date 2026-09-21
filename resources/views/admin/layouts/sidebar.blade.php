<!-- Sidebar  -->

<nav id="sidebar" class="d-flex flex-column p-3">
    <div class="logo-container">
        <img src="{{env('APP_URL')}}/storage/logo/logo-ready.png" alt="{{ __('cms.sidebar.logo') }}">
    </div>
    <div class="search-container position-relative">
        <input type="text" class="form-control" placeholder="{{ __('cms.sidebar.search_placeholder') }}" id="searchInput" autocomplete="off">
    </div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link {{ Route::currentRouteName() == 'admin.dashboard' ? 'active' : '' }}" href="{{ route('admin.dashboard') }}" href="#"><i class="fas fa-home me-2"></i> <span>{{ __('cms.sidebar.dashboard') }}</span></a>
        </li>
        @if (auth()->user()->role =='admin')
        <li class="nav-item">
            <a class="nav-link {{ Route::currentRouteName() == 'admin.gallery' ? 'active' : '' }}"
                href="{{ route('admin.gallery') }}" href="#"><i class="fas fa-credit-card me-2"></i> <span>Gallery</span></a>
        </li>
            <li class="nav-item">
                <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#customerMenu"
                    role="button" aria-expanded="false" aria-controls="customerMenu">
                    <span><i class="fas fa-users me-2"></i> <span>{{ __('cms.sidebar.customers.title') }}</span></span>
                    <i class="fas fa-chevron-down"></i>
                </a>
                <div class="collapse {{ in_array(Route::currentRouteName(), ['admin.customers.create', 'admin.customers.index']) ? 'show' : '' }}"
                    id="customerMenu">
                    <ul class="nav flex-column ms-3">
                        <li><a class="nav-link {{ Route::currentRouteName() == 'admin.customers.index' ? 'active' : '' }}"
                                href="{{ route('admin.customers.index') }}">Manage Customer</a></li>
                    </ul>
                    <ul class="nav flex-column ms-3">
                        <li><a class="nav-link {{ Route::currentRouteName() == 'admin.customers.stories' ? 'active' : '' }}"
                                href="{{ route('admin.customerstory.index') }}">Customer Stories </a></li>
                    </ul>
                </div>
            </li>
 <li class="nav-item">
                <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#bannerMenu"
                    role="button" aria-expanded="false" aria-controls="bannerMenu">
                    <span><i class="fas fa-image me-2"></i> <span>Slider</span></span>
                    <i class="fas fa-chevron-down"></i>
                </a>
                <div class="collapse {{ Route::currentRouteName() == 'admin.banners.create' || Route::currentRouteName() == 'admin.banners.index' ? 'show' : '' }}"
                    id="bannerMenu">
                    <ul class="nav flex-column ms-3">
                        <li><a class="nav-link {{ Route::currentRouteName() == 'admin.banners.index' ? 'active' : '' }}"
                                href="{{ route('admin.banners.index') }}">Home Slider</a></li>
                        <li><a class="nav-link {{ Route::currentRouteName() == 'admin.blog.index' ? 'active' : '' }}"
                                href="{{ route('admin.blog.index') }}">Blog Slider</a></li>
                        <li><a class="nav-link {{ Route::currentRouteName() == 'admin.livebanner.index' ? 'active' : '' }}"
                                        href="{{ route('admin.livebanner.index') }}">LiveBanner Slider</a></li>
                    </ul>
                </div>
            </li>

@if (auth()->user()->email =='superadmin@gmail.com')
            <li class="nav-item">
                <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#categoryMenu"
                    role="button" aria-expanded="false" aria-controls="categoryMenu">
                    <span><i class="fas fa-th-large me-2"></i> <span>Service</span></span>
                    <i class="fas fa-chevron-down"></i>
                </a>
                <div class="collapse {{ Route::currentRouteName() == 'admin.categories.create' || Route::currentRouteName() == 'admin.categories.index' ? 'show' : '' }}"
                    id="categoryMenu">
                    <ul class="nav flex-column ms-3">
                        <li><a class="nav-link {{ Route::currentRouteName() == 'admin.categories.create' ? 'active' : '' }}"
                                href="{{ route('admin.categories.create') }}">Create Service</a></li>
                        <li><a class="nav-link {{ Route::currentRouteName() == 'admin.categories.index' ? 'active' : '' }}"
                                href="{{ route('admin.categories.index') }}">Manage Service</a></li>
                    </ul>
                </div>
            </li>
@endif
         <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#productMenu" role="button" aria-expanded="false" aria-controls="productMenu">
                <span><i class="fas fa-box me-2"></i> <span>Group Product</span></span>
                <i class="fas fa-chevron-down"></i>
            </a>
            <div class="collapse {{ Route::currentRouteName() == 'admin.products.create' || Route::currentRouteName() == 'admin.products.index' ? 'show' : '' }}" id="productMenu">
                <ul class="nav flex-column ms-3">
                    <li><a class="nav-link {{ Route::currentRouteName() == 'admin.brands.index' ? 'active' : '' }}"
                            href="{{ route('admin.brands.index') }}">Brand</a></li>
                    <li><a class="nav-link {{ Route::currentRouteName() == 'admin.models.index' ? 'active' : '' }}"
                            href="{{ route('admin.models.index') }}">Product </a></li>

                    <li><a class="nav-link {{ Route::currentRouteName() == 'admin.spare.index' ? 'active' : '' }}"
                                    href="{{ route('admin.spare.index') }}"> Spare Title </a>
                                    <li><a class="nav-link {{ Route::currentRouteName() == 'admin.products.index' ? 'active' : '' }}"
                                            href="{{ route('admin.products.index') }}"> Grouping </a>



                                    {{-- <ul class="nav flex-column ms-3">
                                        <li><a class="nav-link {{ Route::currentRouteName() == 'admin.products.create' ? 'active' : '' }}"
                                                href="{{ route('admin.products.create') }}">Spare options 1</a></li> --}}

                                </li>


                    {{-- <li><a class="nav-link {{ Route::currentRouteName() == 'admin.products.create' ? 'active' : '' }}" href="{{ route('admin.products.create') }}">{{ __('cms.sidebar.products.add_new') }}</a></li>
                    <li><a class="nav-link {{ Route::currentRouteName() == 'admin.products.index' ? 'active' : '' }}" href="{{ route('admin.products.index') }}">{{ __('cms.sidebar.products.list') }}</a></li> --}}
                </ul>
            </div>
        </li>
        {{-- <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#categoryMenu" role="button" aria-expanded="false" aria-controls="categoryMenu">
                <span><i class="fas fa-th-large me-2"></i> <span>{{ __('cms.sidebar.categories.title') }}</span></span>
                <i class="fas fa-chevron-down"></i>
            </a>
            <div class="collapse {{ Route::currentRouteName() == 'admin.categories.create' || Route::currentRouteName() == 'admin.categories.index' ? 'show' : '' }}" id="categoryMenu">
                <ul class="nav flex-column ms-3">
                    <li><a class="nav-link {{ Route::currentRouteName() == 'admin.categories.create' ? 'active' : '' }}" href="{{ route('admin.categories.create') }}">{{ __('cms.sidebar.categories.add_new') }}</a></li>
                    <li><a class="nav-link {{ Route::currentRouteName() == 'admin.categories.index' ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">{{ __('cms.sidebar.categories.list') }}</a></li>
                </ul>
            </div>
        </li>
        <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#brandMenu" role="button" aria-expanded="false" aria-controls="brandMenu">
                <span><i class="fas fa-tags me-2"></i> <span>{{ __('cms.sidebar.brands.title') }}</span></span>
                <i class="fas fa-chevron-down"></i>
            </a>
            <div class="collapse {{ Route::currentRouteName() == 'admin.brands.create' || Route::currentRouteName() == 'admin.brands.index' ? 'show' : '' }}" id="brandMenu">
                <ul class="nav flex-column ms-3">
                    <li><a class="nav-link {{ Route::currentRouteName() == 'admin.brands.create' ? 'active' : '' }}" href="{{ route('admin.brands.create') }}">{{ __('cms.sidebar.brands.add_new') }}</a></li>
                    <li><a class="nav-link {{ Route::currentRouteName() == 'admin.brands.index' ? 'active' : '' }}" href="{{ route('admin.brands.index') }}">{{ __('cms.sidebar.brands.list') }}</a></li>
                </ul>
            </div>
        </li>
            <li class="nav-item">
                <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#attributeMenu" role="button" aria-expanded="false" aria-controls="attributeMenu">
                    <span><i class="fas fa-cogs me-2"></i> <span>{{ __('cms.sidebar.attributes.title') }}</span></span>
                    <i class="fas fa-chevron-down"></i>
                </a>
                <div class="collapse {{ Route::currentRouteName() == 'admin.attributes.create' || Route::currentRouteName() == 'admin.attributes.index' ? 'show' : '' }}" id="attributeMenu">
                    <ul class="nav flex-column ms-3">
                        <li><a class="nav-link {{ Route::currentRouteName() == 'admin.attributes.create' ? 'active' : '' }}" href="{{ route('admin.attributes.create') }}">{{ __('cms.sidebar.attributes.add_new') }}</a></li>
                        <li><a class="nav-link {{ Route::currentRouteName() == 'admin.attributes.index' ? 'active' : '' }}" href="{{ route('admin.attributes.index') }}">{{ __('cms.sidebar.attributes.list') }}</a></li>
                    </ul>
                </div>
            </li> --}}


<li class="nav-item">
    <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#storeMenu"
        role="button" aria-expanded="false" aria-controls="storeMenu">
        <span><i class="fas fa-tags me-2"></i> <span>Our Store</span></span>
        <i class="fas fa-chevron-down"></i>
    </a>
    <div class="collapse {{ Route::currentRouteName() == 'admin.store.create' || Route::currentRouteName() == 'admin.store.index' ? 'show' : '' }}"
        id="storeMenu">
        <ul class="nav flex-column ms-3">
            <li><a class="nav-link {{ Route::currentRouteName() == 'admin.store.create' ? 'active' : '' }}"
                    href="{{ route('admin.store.create') }}">Create Store</a></li>
            <li><a class="nav-link {{ Route::currentRouteName() == 'admin.store.index' ? 'active' : '' }}"
                    href="{{ route('admin.store.index') }}">Manage Store</a></li>

        </ul>
    </div>
</li>

<li class="nav-item">
    <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#courseMenu"
        role="button" aria-expanded="false" aria-controls="courseMenu">
        <span><i class="fas fa-book me-2"></i> <span>Course</span></span>
        <i class="fas fa-chevron-down"></i>
    </a>
    <div class="collapse {{ Route::currentRouteName() == 'admin.course.create' || Route::currentRouteName() == 'admin.course.index' ? 'show' : '' }}"
        id="courseMenu">
        <ul class="nav flex-column ms-3">
            <li><a class="nav-link {{ Route::currentRouteName() == 'admin.course.create' ? 'active' : '' }}"
                    href="{{ route('admin.course.create') }}">Create Course</a></li>
            <li><a class="nav-link {{ Route::currentRouteName() == 'admin.course.index' ? 'active' : '' }}"
                    href="{{ route('admin.course.index') }}">Manage Course</a></li>

        </ul>
    </div>
</li>

    <li class="nav-item">
        <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#vendorMenu"
            role="button" aria-expanded="false" aria-controls="vendorMenu">
            <span><i class="fas fa-user-tag me-2"></i> <span>Staff</span></span>
            <i class="fas fa-chevron-down"></i>
        </a>
        <div class="collapse {{ in_array(Route::currentRouteName(), ['admin.vendors.create', 'admin.vendors.index']) ? 'show' : '' }}"
            id="vendorMenu">
            <ul class="nav flex-column ms-3">
                <li>
                    <a class="nav-link {{ Route::currentRouteName() == 'admin.vendors.create' ? 'active' : '' }}"
                        href="{{ route('admin.vendors.create') }}">
                        Add Staff
                    </a>
                </li>
                <li>
                    <a class="nav-link {{ Route::currentRouteName() == 'admin.vendors.index' ? 'active' : '' }}"
                        href="{{ route('admin.vendors.index') }}">
                        List Staff
                    </a>
                </li>
            </ul>
        </div>
    </li>

    <li class="nav-item">
        <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#deliveryPersonMenu"
            role="button" aria-expanded="false" aria-controls="deliveryPersonMenu">
            <span><i class="fas fa-truck me-2"></i> <span>Delivery Person</span></span>
            <i class="fas fa-chevron-down"></i>
        </a>
        <div class="collapse {{ in_array(Route::currentRouteName(), ['admin.delivery-persons.create', 'admin.delivery-persons.index', 'admin.delivery-persons.edit']) ? 'show' : '' }}"
            id="deliveryPersonMenu">
            <ul class="nav flex-column ms-3">
                <li>
                    <a class="nav-link {{ Route::currentRouteName() == 'admin.delivery-persons.create' ? 'active' : '' }}"
                        href="{{ route('admin.delivery-persons.create') }}">
                        Add Delivery Person
                    </a>
                </li>
                <li>
                    <a class="nav-link {{ Route::currentRouteName() == 'admin.delivery-persons.index' ? 'active' : '' }}"
                        href="{{ route('admin.delivery-persons.index') }}">
                        List Delivery Persons
                    </a>
                </li>
            </ul>
        </div>
    </li>

<li class="nav-item">
    <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#faqMenu"
        role="button" aria-expanded="false" aria-controls="faqMenu">
        <span><i class="fas fa-tags me-2"></i> <span>FAQ</span></span>
        <i class="fas fa-chevron-down"></i>
    </a>
    <div class="collapse {{ Route::currentRouteName() == 'admin.faq.create' || Route::currentRouteName() == 'admin.faq.index' ? 'show' : '' }}"
        id="faqMenu">
        <ul class="nav flex-column ms-3">
            <li><a class="nav-link {{ Route::currentRouteName() == 'admin.faq.create' ? 'active' : '' }}"
                    href="{{ route('admin.faq.create') }}">Create FAQ</a></li>
            <li><a class="nav-link {{ Route::currentRouteName() == 'admin.faq.index' ? 'active' : '' }}"
                    href="{{ route('admin.faq.index') }}">Manage FAQ</a></li>

        </ul>
    </div>
</li>

<li class="nav-item">
    <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#reviewMenu"
        role="button" aria-expanded="false" aria-controls="reviewMenu">
        <span><i class="fas fa-tags me-2"></i> <span>Review</span></span>
        <i class="fas fa-chevron-down"></i>
    </a>
    <div class="collapse {{ Route::currentRouteName() == 'admin.review.create' || Route::currentRouteName() == 'admin.review.index' ? 'show' : '' }}"
        id="reviewMenu">
        <ul class="nav flex-column ms-3">
            <li><a class="nav-link {{ Route::currentRouteName() == 'admin.review.create' ? 'active' : '' }}"
                    href="{{ route('admin.review.create') }}">Create Review</a></li>
            <li><a class="nav-link {{ Route::currentRouteName() == 'admin.review.index' ? 'active' : '' }}"
                    href="{{ route('admin.review.index') }}">Manage Review</a></li>

        </ul>
    </div>
</li>

<li class="nav-item">
    <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#studentMenu"
        role="button" aria-expanded="false" aria-controls="studentMenu">
        <span><i class="fas fa-tags me-2"></i> <span>Course Form</span></span>
        <i class="fas fa-chevron-down"></i>
    </a>
    <div class="collapse {{ Route::currentRouteName() == 'admin.student.create' || Route::currentRouteName() == 'admin.student.index' ? 'show' : '' }}"
        id="studentMenu">
        <ul class="nav flex-column ms-3">
            {{-- <li><a class="nav-link {{ Route::currentRouteName() == 'admin.student.create' ? 'active' : '' }}"
                    href="{{ route('admin.student.create') }}">Create Student</a></li> --}}
            <li><a class="nav-link {{ Route::currentRouteName() == 'admin.student.index' ? 'active' : '' }}"
                    href="{{ route('admin.student.index') }}">Manage Course form</a></li>

        </ul>
    </div>
</li>
<li class="nav-item">
    <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#videoMenu"
        role="button" aria-expanded="false" aria-controls="videoMenu">
        <span><i class="fas fa-tags me-2"></i> <span>Video</span></span>
        <i class="fas fa-chevron-down"></i>
    </a>
    <div class="collapse {{ Route::currentRouteName() == 'admin.video.create' || Route::currentRouteName() == 'admin.video.index' ? 'show' : '' }}"
        id="videoMenu">
        <ul class="nav flex-column ms-3">
            <li><a class="nav-link {{ Route::currentRouteName() == 'admin.video.create' ? 'active' : '' }}"
                    href="{{ route('admin.video.create') }}">Create Video</a></li>
            <li><a class="nav-link {{ Route::currentRouteName() == 'admin.video.index' ? 'active' : '' }}"
                    href="{{ route('admin.video.index') }}">Manage Video</a></li>

        </ul>
    </div>
</li>

<li class="nav-item">
    <a class="nav-link {{ Route::currentRouteName() == 'admin.import' ? 'active' : '' }}"
        href="{{ route('admin.import') }}" href="#"><i class="fas fa-home me-2"></i> <span>Import</span></a>
</li>

@endif



             <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#ordersMenu" role="button" aria-expanded="false" aria-controls="ordersMenu">
                <span><i class="fas fa-shopping-cart me-2"></i> <span>{{ __('cms.sidebar.orders.title') }}</span></span>
                <i class="fas fa-chevron-down"></i>
            </a>
            <div class="collapse {{ Route::currentRouteName() == 'admin.orders.index' || Route::currentRouteName() == 'admin.orders.pending' || Route::currentRouteName() == 'admin.orders.completed' ? 'show' : '' }}" id="ordersMenu">
                <ul class="nav flex-column ms-3">
                    <li><a class="nav-link {{ Route::currentRouteName() == 'admin.orders.index' ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">{{ __('cms.sidebar.orders.all_orders') }}</a></li>

                   {{-- <li><a class="nav-link {{ Route::currentRouteName() == 'admin.orders.index?New Order' ? 'active' : '' }}"
                        href="{{ route('admin.orders.index/New Order') }}">New Order</a></li>

                    <li><a class="nav-link {{ Route::currentRouteName() == 'admin.orders.index?Pickup' ? 'active' : '' }}"
                            href="{{ route('admin.orders.index/Pickup') }}">Pickup</a></li>
                    <li><a class="nav-link {{ Route::currentRouteName() == 'admin.orders.index?Processing' ? 'active' : '' }}"
                            href="{{ route('admin.orders.index') }}">Processing</a></li> --}}
                    {{-- <li><a class="nav-link {{ Route::currentRouteName() == 'admin.orders.index?Completed' ? 'active' : '' }}"
                            href="{{ route('admin.orders.index') }}">Completed</a></li>

                    <li><a class="nav-link {{ Route::currentRouteName() == 'admin.orders.index?Cancel' ? 'active' : '' }}"
                            href="{{ route('admin.orders.index') }}">Cancel</a></li> --}}
                    {{-- <li><a class="nav-link {{ Route::currentRouteName() == 'admin.orders.index?Dispatch' ? 'active' : '' }}"
                            href="{{ route('admin.orders.index') }}">Dispatch</a></li> --}}


                </ul>
            </div>
        </li>
        {{-- <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#paymentsMenu" role="button" aria-expanded="false" aria-controls="paymentsMenu">
                <span><i class="fas fa-credit-card me-2"></i> <span>{{ __('cms.sidebar.payments.title') }}</span></span>
                <i class="fas fa-chevron-down"></i>
            </a>
            <div class="collapse {{ in_array(Route::currentRouteName(), ['admin.payments.index', 'admin.payments.getData']) ? 'show' : '' }}" id="paymentsMenu">
                <ul class="nav flex-column ms-3">
                    <li>
                        <a class="nav-link {{ Route::currentRouteName() == 'admin.payments.index' ? 'active' : '' }}" href="{{ route('admin.payments.index') }}">{{ __('cms.sidebar.payments.list') }}</a>
                    </li>
                </ul>
            </div>
        </li> --}}
        {{-- <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#refundsMenu" role="button" aria-expanded="false" aria-controls="refundsMenu">
                <span><i class="fas fa-undo me-2"></i> <span>{{ __('cms.sidebar.refunds.title') }}</span></span>
                <i class="fas fa-chevron-down"></i>
            </a>
            <div class="collapse {{ in_array(Route::currentRouteName(), ['admin.refunds.index', 'admin.refunds.getData']) ? 'show' : '' }}" id="refundsMenu">
                <ul class="nav flex-column ms-3">
                    <li>
                        <a class="nav-link {{ Route::currentRouteName() == 'admin.refunds.index' ? 'active' : '' }}" href="{{ route('admin.refunds.index') }}">{{ __('cms.sidebar.refunds.list') }}</a>
                    </li>
                </ul>
            </div>
        </li> --}}
        {{-- <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#gatewaysMenu" role="button" aria-expanded="false" aria-controls="gatewaysMenu">
                <span><i class="fas fa-cogs me-2"></i> <span>{{ __('cms.sidebar.payment_gateways.title') }}</span></span>
                <i class="fas fa-chevron-down"></i>
            </a>
            <div class="collapse {{ in_array(Route::currentRouteName(), ['admin.payment-gateways.index', 'admin.payment-gateways.getData', 'admin.payment-gateways.edit']) ? 'show' : '' }}" id="gatewaysMenu">
                <ul class="nav flex-column ms-3">
                    <li>
                        <a class="nav-link {{ Route::currentRouteName() == 'admin.payment-gateways.index' ? 'active' : '' }}" href="{{ route('admin.payment-gateways.index') }}">{{ __('cms.sidebar.payment_gateways.list') }}</a>
                    </li>
                </ul>
            </div>
        </li> --}}
         {{-- <li class="nav-item">
                <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#productReviewMenu" role="button" aria-expanded="false" aria-controls="productReviewMenu">
                    <span><i class="fas fa-star me-2"></i> <span>{{ __('cms.sidebar.product_reviews.title') }}</span></span>
                    <i class="fas fa-chevron-down"></i>
                </a>
                <div class="collapse {{ in_array(Route::currentRouteName(), ['admin.product_reviews.create', 'admin.product_reviews.index']) ? 'show' : '' }}" id="productReviewMenu">
                    <ul class="nav flex-column ms-3">
                        <li><a class="nav-link {{ Route::currentRouteName() == 'admin.product_reviews.index' ? 'active' : '' }}" href="{{ route('admin.reviews.index') }}">{{ __('cms.sidebar.product_reviews.list') }}</a></li>
                    </ul>
                </div>
            </li>

        <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#menuMenu" role="button" aria-expanded="false" aria-controls="menuMenu">
                <span><i class="fas fa-bars me-2"></i> <span>{{ __('cms.sidebar.menu.title') }}</span></span>
                <i class="fas fa-chevron-down"></i>
            </a>
            <div class="collapse {{ Route::currentRouteName() == 'admin.menus.create' || Route::currentRouteName() == 'admin.menus.index' ? 'show' : '' }}" id="menuMenu">
                <ul class="nav flex-column ms-3">
                    <li><a class="nav-link {{ Route::currentRouteName() == 'admin.menus.create' ? 'active' : '' }}" href="{{ route('admin.menus.create') }}">{{ __('cms.sidebar.menu.add_new') }}</a></li>
                    <li><a class="nav-link {{ Route::currentRouteName() == 'admin.menus.index' ? 'active' : '' }}" href="{{ route('admin.menus.index') }}">{{ __('cms.sidebar.menu.list') }}</a></li>
                </ul>
            </div>
        </li> --}}
        {{-- <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#menuItemMenu" role="button" aria-expanded="false" aria-controls="menuItemMenu">
                <span><i class="fas fa-list me-2"></i> <span>{{ __('cms.sidebar.menu_items.title') }}</span></span>
                <i class="fas fa-chevron-down"></i>
            </a>
            <div class="collapse {{ Route::currentRouteName() == 'admin.menuitems.create' || Route::currentRouteName() == 'admin.menuitems.index' ? 'show' : '' }}" id="menuItemMenu">
                <ul class="nav flex-column ms-3">
                    @if(isset($menu) && $menu)
                    <li><a class="nav-link {{ Route::currentRouteName() == 'admin.menu.items.create' ? 'active' : '' }}" href="{{ route('admin.menus.items.create', $menu) }}">{{ __('cms.sidebar.menu_items.add_new') }}</a></li>
                    <li><a class="nav-link {{ Route::currentRouteName() == 'admin.menus.item.index' ? 'active' : '' }}" href="{{ route('admin.menus.item.index') }}">{{ __('cms.sidebar.menu_items.list') }}</a></li>
                    @endif
                </ul>
            </div>
        </li> --}}
        {{-- <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#socialMediaLinkMenu" role="button" aria-expanded="false" aria-controls="socialMediaLinkMenu">
                <span><i class="fas fa-link me-2"></i> <span>{{ __('cms.sidebar.social_media_links.title') }}</span></span>
                <i class="fas fa-chevron-down"></i>
            </a>
            <div class="collapse {{ Route::currentRouteName() == 'admin.social-media-links.create' || Route::currentRouteName() == 'admin.social-media-links.index' ? 'show' : '' }}" id="socialMediaLinkMenu">
                <ul class="nav flex-column ms-3">
                    <li><a class="nav-link {{ Route::currentRouteName() == 'admin.social-media-links.create' ? 'active' : '' }}" href="{{ route('admin.social-media-links.create') }}">{{ __('cms.sidebar.social_media_links.add_new') }}</a></li>
                    <li><a class="nav-link {{ Route::currentRouteName() == 'admin.social-media-links.index' ? 'active' : '' }}" href="{{ route('admin.social-media-links.index') }}">{{ __('cms.sidebar.social_media_links.list') }}</a></li>
                </ul>
            </div>
        </li> --}}
         {{-- <li class="nav-item">
        <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#pageMenu" role="button" aria-expanded="false" aria-controls="pageMenu">
            <span><i class="fas fa-file-alt me-2"></i> <span>{{ __('cms.sidebar.pages.title') }}</span></span>
            <i class="fas fa-chevron-down"></i>
        </a>
        <div class="collapse {{ Route::currentRouteName() == 'admin.pages.create' || Route::currentRouteName() == 'admin.pages.index' ? 'show' : '' }}" id="pageMenu">
            <ul class="nav flex-column ms-3">
                <li>
                    <a class="nav-link {{ Route::currentRouteName() == 'admin.pages.create' ? 'active' : '' }}" href="{{ route('admin.pages.create') }}">
                    {{ __('cms.sidebar.pages.add_new') }}
                    </a>
                </li>
                <li>
                    <a class="nav-link {{ Route::currentRouteName() == 'admin.pages.index' ? 'active' : '' }}" href="{{ route('admin.pages.index') }}">
                    {{ __('cms.sidebar.pages.list') }}
                    </a>
                </li>
            </ul>
        </div>
         </li> --}}

        <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#siteSettingsMenu" role="button" aria-expanded="false" aria-controls="siteSettingsMenu">
                <span><i class="fas fa-cog me-2"></i> <span>{{ __('cms.sidebar.site_settings.title') }}</span></span>
                <i class="fas fa-chevron-down"></i>
            </a>
            <div class="collapse {{ Route::currentRouteName() == 'site-settings.index' ? 'show' : '' }}" id="siteSettingsMenu">
                <ul class="nav flex-column ms-3">
                    <li><a class="nav-link {{ Route::currentRouteName() == 'site-settings.index' ? 'active' : '' }}" href="{{ route('site-settings.index') }}">{{ __('cms.sidebar.site_settings.manage') }}</a></li>
                </ul>
            </div>
        </li>
    </ul>
</nav>
<audio id="orderSound" src="{{ asset('storage/sounds/Alaram.mp3') }}" preload="auto"></audio>

<script>
    // 1. Initialize the ID from PHP when the page loads
    let lastOrderId = {{ \App\Models\Order::max('id') ?? 0 }};

    // 2. The Sound Function
    function playOrderSound() {
        const sound = document.getElementById('orderSound');
        if (sound) {
            sound.currentTime = 0;
            sound.play().catch(e => console.log("Sound autoplay blocked by browser until user clicks anywhere on page."));
        }
    }

    // 3. The Polling Logic (Runs every 10 seconds)
    setInterval(function() {
        fetch("{{ route('admin.orders.checkorders') }}?last_id=" + lastOrderId)
            .then(response => {
                if (!response.ok) throw new Error('Network error');
                return response.json();
            })
            .then(data => {
                if (data.new_order && data.latest_id > lastOrderId) {
                    lastOrderId = data.latest_id; // Update variable to prevent repeat sounds
                    playOrderSound();

                    // Show Toastr alert
                    if (typeof toastr !== 'undefined') {
                        toastr.success(
                            `New Order #${data.latest_id} received from ${data.customer_name || 'Customer'} (Total: Rs. ${data.amount || 0})`,
                            "New Order Alert!",
                            {
                                timeOut: 12000,
                                closeButton: true,
                                progressBar: true,
                                positionClass: "toast-top-right",
                                onclick: function() {
                                    window.location.href = "{{ route('admin.orders.index') }}";
                                }
                            }
                        );
                    }

                    // If on the Orders page, automatically refresh the DataTable
                    if (window.jQuery && typeof $.fn.DataTable !== 'undefined' && $('#orders-table').length && $.fn.DataTable.isDataTable('#orders-table')) {
                        $('#orders-table').DataTable().ajax.reload(null, false);
                    }

                    // If on the Dashboard, automatically reload to display latest data
                    if (window.location.pathname.includes('/admin/dashboard') || window.location.pathname.endsWith('/dashboard')) {
                        setTimeout(function() {
                            window.location.reload();
                        }, 2000);
                    }
                }
            })
            .catch(error => console.error('Error checking orders:', error));
    }, 10000);

    // 4. Browser Autoplay Workaround (user interaction unlocks audio)
    function unlockAudio() {
        const sound = document.getElementById('orderSound');
        if (sound) {
            sound.muted = true;
            sound.play().then(() => {
                sound.pause();
                sound.currentTime = 0;
                sound.muted = false;
            }).catch(() => {});
        }
    }
    document.addEventListener('click', unlockAudio, { once: true });
    document.addEventListener('keydown', unlockAudio, { once: true });
</script>

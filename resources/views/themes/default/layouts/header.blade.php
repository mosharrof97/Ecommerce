<header class="muktamart-header sticky-top">

    @php
        $wishlistCount = 0;

        if (auth('customer')->check()) {
            $wishlistCount = auth('customer')->user()->wishlistProducts()->count();
        }
    @endphp

    {{-- =====================================================
        TOP BAR
    ====================================================== --}}
    <div class="header-top">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-md-6">
                    <div class="top-info">
                        <span>
                            <i class="fa-solid fa-phone me-1"></i>
                            {{ siteSetting()->contact_phone }}
                        </span>

                        <span class="ms-3">
                            <i class="fa-solid fa-envelope me-1"></i>
                            {{ siteSetting()->contact_email }}
                        </span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="top-right">

                        <form action="{{ route('change.store.language') }}" method="POST">
                            @csrf

                            <select name="lang" onchange="this.form.submit()" class="top-select">
                                <option value="en" {{ app()->getLocale() == 'en' ? 'selected' : '' }}>
                                    English
                                </option>

                                <option value="bn" {{ app()->getLocale() == 'bn' ? 'selected' : '' }}>
                                    বাংলা
                                </option>
                            </select>
                        </form>


                        <form action="{{ route('change.currency') }}" method="POST">
                            @csrf

                            <select name="currency_code" onchange="this.form.submit()" class="top-select">
                                @foreach (\App\Models\Currency::all() as $currency)
                                    <option value="">select</option>
                                    <option value="{{ $currency->code }}"
                                        {{ session('currency', 'BDT') == $currency->code ? 'selected' : '' }}>
                                        {{ strtoupper($currency->code) }}
                                    </option>
                                @endforeach
                            </select>
                        </form>


                        @guest('customer')
                            <a href="{{ route('customer.login') }}">
                                Sign In
                            </a>

                            <span>|</span>

                            <a href="{{ route('customer.register') }}">
                                Register
                            </a>
                        @else
                            <a href="{{ route('customer.profile.edit') }}">
                                My Account
                            </a>
                        @endguest

                    </div>
                </div>

            </div>
        </div>
    </div>


    {{-- =====================================================
        MAIN HEADER
    ====================================================== --}}
    <div class="header-main">

        <div class="container">

            <div class="row align-items-center">

                {{-- LOGO --}}
                <div class="col-lg-2 col-md-3 col-5">

                    <a href="{{ route('default.home') }}" class="muktamart-logo">
                        <img src="{{  Storage::url(siteSetting()->logo) }}" alt="Muktamart">
                    </a>

                </div>


                {{-- SEARCH --}}
                <div class="col-lg-7 col-md-6 col-7">

                    <form action="{{ url('/search') }}" method="GET" class="header-search">

                        <div class="search-wrapper">

                            <input type="text" name="q" id="search-input" value="{{ request('q') }}"
                                placeholder="{{ __('store.header.search_placeholder') }}" autocomplete="off">

                            <button type="submit">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </button>

                            <div id="search-suggestions" class="search-suggestions d-none"></div>

                        </div>

                    </form>

                </div>


                {{-- ACTIONS --}}
                <div class="col-lg-3 col-md-3 d-none d-md-block">

                    <div class="header-actions">

                        {{-- Wishlist --}}

                        {{-- <a href="{{ auth('customer')->check()
                                ? route('customer.wishlist.index')
                                : route('customer.login') }}"
                            class="header-action">

                            <div class="action-icon">

                                <i class="fa-regular fa-heart"></i>

                                @if ($wishlistCount > 0)

                                    <span class="action-badge">
                                        {{ $wishlistCount }}
                                    </span>

                                @endif

                            </div>

                            <div class="action-text">
                                <small>Wishlist</small>
                                <strong>My Wishlist</strong>
                            </div>

                        </a> --}}


                        {{-- Account --}}
                        {{-- <div class="dropdown">

                            <a
                                href="#"
                                class="header-action dropdown-toggle"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                            >

                                <div class="action-icon">

                                    @auth('customer')

                                        @php
                                            $customer = auth('customer')->user();
                                        @endphp

                                        @if ($customer->profile_image)

                                            <img
                                                src="{{ asset('storage/' . $customer->profile_image) }}"
                                                class="account-image"
                                                alt="Profile"
                                            >

                                        @else

                                            <img
                                                src="https://ui-avatars.com/api/?name={{ urlencode($customer->name) }}"
                                                class="account-image"
                                                alt="Avatar"
                                            >

                                        @endif

                                    @else

                                        <i class="fa-regular fa-user"></i>

                                    @endauth

                                </div>

                                <div class="action-text">

                                    <small>Hello,</small>

                                    <strong>
                                        @auth('customer')
                                            {{ Str::limit(auth('customer')->user()->name, 14) }}
                                        @else
                                            Sign In
                                        @endauth
                                    </strong>

                                </div>

                            </a>


                            <ul class="dropdown-menu dropdown-menu-end account-menu">

                                @guest('customer')

                                    <li>
                                        <a
                                            class="dropdown-item"
                                            href="{{ route('customer.login') }}"
                                        >
                                            <i class="fa-solid fa-right-to-bracket"></i>
                                            Sign In
                                        </a>
                                    </li>

                                    <li>
                                        <a
                                            class="dropdown-item"
                                            href="{{ route('customer.register') }}"
                                        >
                                            <i class="fa-solid fa-user-plus"></i>
                                            Create Account
                                        </a>
                                    </li>

                                @else

                                    <li>
                                        <a
                                            class="dropdown-item"
                                            href="{{ route('customer.profile.edit') }}"
                                        >
                                            <i class="fa-regular fa-user"></i>
                                            My Profile
                                        </a>
                                    </li>

                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>

                                    <li>

                                        <a
                                            href="{{ route('customer.logout') }}"
                                            class="dropdown-item text-danger"
                                            onclick="event.preventDefault(); document.getElementById('customer-logout-form').submit();"
                                        >
                                            <i class="fa-solid fa-right-from-bracket"></i>
                                            Logout
                                        </a>

                                        <form
                                            id="customer-logout-form"
                                            action="{{ route('customer.logout') }}"
                                            method="POST"
                                            class="d-none"
                                        >
                                            @csrf
                                        </form>

                                    </li>

                                @endguest

                            </ul>

                        </div> --}}


                        {{-- Cart --}}
                        <a href="{{ route('cart.view') }}" class="header-action">

                            <div class="action-icon">

                                <i class="fa-solid fa-bag-shopping"></i>

                                <span class="action-badge" id="cart-count">
                                    {{ session('cart') ? collect(session('cart'))->sum('quantity') : 0 }}
                                </span>

                            </div>

                            <div class="action-text">

                                <small>Shopping Cart</small>

                                {{-- <strong>
                                    {{ session('cart') ? collect(session('cart'))->sum('quantity') : 0 }}
                                    Items
                                </strong> --}}

                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- =====================================================
        NAVIGATION
    ====================================================== --}}
    <div class="navigation-bar">
        <div class="container ps-0">
            <div class="row align-items-center">
                <div class="col-lg-2 col-md-3">
                    {{-- <button class="category-button" type="button">
                        <i class="fa-solid fa-bars"></i>
                        <span>Shop By Category</span>
                        <i class="fa-solid fa-chevron-down ms-auto"></i>
                    </button> --}}
                    <a href="{{ route('shop.index') }}" class="category-button">
                        <i class="fa-solid fa-bars"></i>
                        <span>All Products</span>
                        <i class="fa-solid fa-chevron-down ms-auto"></i>

                    </a>
                </div>

                <div class="col-lg-10 col-md-9">
                    <nav class="main-menu" ‍ style="text-align: center;">
                        {{-- @if ($headerMenu && $headerMenu->menuItems->count())

                            @foreach ($headerMenu->menuItems as $menuItem)
                                <a href="{{ url($menuItem->slug) }}">
                                    {{ $menuItem->translation->title ?? 'No Translation' }}
                                </a>
                            @endforeach

                        @endif --}}


                        @foreach ($categories as $category)
                            <a href="{{ route('category.show', $category->slug) }}">
                                {{ $category->translation->name ?? 'No Translation' }}
                            </a>
                        @endforeach

                    </nav>

                </div>

            </div>

        </div>

    </div>

</header>


<style>
    /* ==========================================================
   HEADER
========================================================== */

    .muktamart-header {
        background: #fff;
        z-index: 1050;
        box-shadow: 0 2px 10px rgba(0, 0, 0, .08);
    }


    /* ==========================================================
   TOP BAR
========================================================== */

    .header-top {
        /* background: #f7f7f7; */
        background: var(--main-color-white);
        border-bottom: 1px solid #eeeeee;
        font-size: 12px;
        color: #555;
    }

    .header-top .container {
        max-width: 1320px;
    }

    .top-info {
        padding: 3px 0;
    }

    .top-right {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
    }

    .top-right a {
        color: #444;
        text-decoration: none;
        transition: .2s;
    }

    .top-right a:hover {
        color: #000;
    }

    .top-select {
        border: none;
        background: transparent;
        font-size: 12px;
        outline: none;
        cursor: pointer;
        color: #444;
    }


    /* ==========================================================
   MAIN HEADER
========================================================== */

    .header-main {
        background: #fff;
        padding: 0px 0px;
    }

    .muktamart-logo img {
        width: 105px;
        max-height: 50px;
        object-fit: contain;
    }


    /* ==========================================================
   SEARCH
========================================================== */

    .header-search {
        width: 100%;
    }

    .search-wrapper {
        position: relative;
        display: flex;
        width: 100%;
        max-width: 650px;
        margin: auto;
    }

    .search-wrapper input {
        width: 100%;
        height: 46px;
        border: 1px solid #ddd;
        border-right: 0;
        border-radius: 6px 0 0 6px;
        outline: none;
        padding: 0 18px;
        font-size: 14px;
        background: #fff;
    }

    .search-wrapper input:focus {
        border-color: #222;
    }

    .search-wrapper button {
        width: 58px;
        height: 46px;
        border: none;
        background: #222;
        color: #fff;
        border-radius: 0 6px 6px 0;
        transition: .2s;
    }

    .search-wrapper button:hover {
        background: #000;
    }


    /* ==========================================================
   SEARCH SUGGESTION
========================================================== */

    .search-suggestions {
        position: absolute;
        top: calc(100% + 8px);
        left: 0;
        width: 100%;
        background: #fff;

        border-radius: 8px;

        box-shadow:
            0 10px 30px rgba(0, 0, 0, 0.12),
            0 2px 8px rgba(0, 0, 0, 0.06);

        border: 1px solid #eeeeee;

        z-index: 99999;

        overflow: hidden;

        max-height: 470px;
        overflow-y: auto;
        padding: 12px;
        /* display: none; */
    }

    /* =========================================
   Scrollbar
========================================= */

    .search-suggestions::-webkit-scrollbar {
        width: 7px;
    }

    .search-suggestions::-webkit-scrollbar-track {
        background: #f5f5f5;
    }

    .search-suggestions::-webkit-scrollbar-thumb {
        background: #999;
        border-radius: 10px;
    }

    .search-suggestions::-webkit-scrollbar-thumb:hover {
        background: #777;
    }


    /* =========================================
   HEADER
========================================= */

    .search-result-header {

        height: 46px;

        display: flex;
        align-items: center;

        gap: 10px;

        padding: 0 20px;

        color: #555;

        font-size: 13px;
        font-weight: 500;

        background: #fff;
    }

    .search-result-header i {

        font-size: 14px;

        color: #777;
    }


    /* =========================================
   PRODUCT ITEM
========================================= */

    .search-product-item {
        display: flex;
        align-items: center;
        width: 100%;
        min-height: 88px;
        padding: 12px 18px;
        text-decoration: none;
        background: #fff;
        border-top: 1px solid #eeeeee;
        transition:
            background-color 0.2s ease,
            padding 0.2s ease;
    }


    /* Last item */

    .search-product-item:last-child {
        border-bottom: none;
    }


    /* Hover */

    .search-product-item:hover {
        background: #fafafa;
        text-decoration: none;
    }


    /* =========================================
   PRODUCT IMAGE
========================================= */

    .search-product-image {
        flex: 0 0 64px;
        width: 64px;
        height: 64px;
        margin-right: 14px;
        background: #fff0f2;
        border-radius: 8px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .search-product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }


    /* =========================================
   PRODUCT INFORMATION
========================================= */

    .search-product-info {
        flex: 1;
        min-width: 0;
        padding-right: 10px;
    }


    /* Product name */

    .search-product-name {
        font-size: 14px;
        line-height: 20px;
        font-weight: 500;
        color: #222;
        margin-bottom: 7px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }


    /* =========================================
   META
========================================= */

    .search-product-meta {

        display: flex;

        align-items: center;

        gap: 8px;

        flex-wrap: wrap;
    }


    /* Category */

    .search-category {

        display: inline-flex;

        align-items: center;

        padding: 3px 8px;

        border-radius: 12px;

        background: #eef4ff;

        color: #3775d6;

        font-size: 11px;

        line-height: 15px;

        font-weight: 500;
    }


    /* =========================================
   STOCK
========================================= */

    .search-stock {

        display: inline-flex;

        align-items: center;

        gap: 4px;

        font-size: 11px;

        line-height: 15px;
    }


    .search-stock i {
        font-size: 11px;
    }


    .search-stock.in-stock {
        color: #4b8d69;
    }


    .search-stock.out-stock {
        color: #dc3545;
    }


    /* =========================================
   PRICE
========================================= */

    .search-product-price {
    flex: 0 0 75px;
    width: 75px;

    text-align: right;

    display: flex;
    flex-direction: column;
    align-items: flex-end;
    justify-content: center;
}

.search-original-price {
    font-size: 12px;
    color: var(--main-color-light);
    text-decoration: line-through;
    line-height: 16px;
}

.search-discount-price {
    font-size: 15px;
    font-weight: 600;
    color: var(--main-color);
    line-height: 20px;
}

.search-normal-price {
    font-size: 15px;
    font-weight: 600;
    color: var(--main-color);
    line-height: 20px;
}

.search-product-price small {
    font-size: 10px;
    color: var(--grid-color-1);
    line-height: 14px;
}


    /* =========================================
   NO RESULT
========================================= */

    .search-no-result {

        height: 100px;

        display: flex;

        align-items: center;

        justify-content: center;

        gap: 10px;

        color: #777;

        font-size: 14px;
    }


    .search-no-result i {

        color: #999;

        font-size: 15px;
    }


    /* =========================================
   MOBILE
========================================= */

    @media (max-width: 576px) {

        .search-suggestions {

            top: calc(100% + 5px);

            max-height: 420px;

            border-radius: 6px;
        }


        .search-product-item {

            min-height: 78px;

            padding: 10px 12px;
        }


        .search-product-image {

            flex: 0 0 52px;

            width: 52px;
            height: 52px;

            margin-right: 10px;
        }


        .search-product-name {

            font-size: 13px;

            line-height: 18px;

            margin-bottom: 5px;
        }


        .search-product-price {

            flex: 0 0 55px;

            width: 55px;
        }


        .search-product-price strong {

            font-size: 14px;
        }


        .search-category,
        .search-stock {

            font-size: 10px;
        }

    }


    /* ==========================================================
   HEADER ACTIONS
========================================================== */

    .header-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 18px;
    }

    .header-action {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #222;
        text-decoration: none;
        min-width: max-content;
    }

    .header-action:hover {
        color: #000;
    }

    .action-icon {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        font-size: 21px;
    }

    .action-text {
        display: flex;
        flex-direction: column;
        line-height: 1.2;
    }

    .action-text small {
        font-size: 10px;
        color: #777;
    }

    .action-text strong {
        font-size: 12px;
        font-weight: 600;
    }

    .account-image {
        width: 34px;
        height: 34px;
        object-fit: cover;
        border-radius: 50%;
    }


    /* ==========================================================
   BADGE
========================================================== */

    .action-badge {
        position: absolute;
        top: -4px;
        right: -4px;

        min-width: 17px;
        height: 17px;

        display: flex;
        align-items: center;
        justify-content: center;

        padding: 0 4px;

        background: #dc3545;
        color: #fff;

        border: 2px solid #fff;
        border-radius: 50%;

        font-size: 9px;
        font-weight: 600;
    }


    /* ==========================================================
   ACCOUNT DROPDOWN
========================================================== */

    .account-menu {
        margin-top: 12px !important;
        min-width: 190px;
        border: none;
        border-radius: 8px;
        padding: 7px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, .12);
    }

    .account-menu .dropdown-item {
        padding: 9px 12px;
        border-radius: 5px;
        font-size: 13px;
    }

    .account-menu .dropdown-item i {
        width: 20px;
    }


    /* ==========================================================
   NAVIGATION
========================================================== */

    .navigation-bar {
        /* border-top: 1px solid #eeeeee;
        border-bottom: 1px solid #eeeeee; */

        /* background: var(--main-color-white); */
        background: var(--grid-color-3);
    }

    .category-button {
        width: 100%;
        height: 30px;
        border: none;
        background: var(--main-color);
        color: #fff;
        display: flex;
        align-items: center;
        padding: 0px 8px;
        gap: 8px;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
    }

    .category-button:hover {
        background: #000;
    }

    /* .main-menu {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        height: 30px;
    } */

    .main-menu {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 5px;
        min-height: 30px;
        width: 100%;
    }

    .main-menu a {
        /* height: 30px; */
        display: inline-block;
        white-space: nowrap;
        display: flex;
        align-items: center;
        padding: 1px 5px;
        color: #333;
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        transition: .2s;

    }

    .main-menu a:hover {
        background: var(--main-color-white-2);
        color: var(--main-color-menu);
        border-radius: 5px;
        padding: 1px 5px;

    }


    /* ==========================================================
   MOBILE
========================================================== */

    @media (max-width: 991.98px) {

        .header-actions {
            gap: 8px;
        }

        .action-text {
            display: none;
        }

        .main-menu a {
            padding: 0 8px;
            font-size: 12px;
        }

    }


    @media (max-width: 767.98px) {

        .header-top {
            display: none;
        }

        .header-main {
            padding: 12px 0;
        }

        .muktamart-logo img {
            width: 70px;
        }

        .search-wrapper input {
            height: 40px;
            font-size: 12px;
            padding-left: 10px;
        }

        .search-wrapper button {
            width: 42px;
            height: 40px;
        }

        .navigation-bar {
            padding: 5px 0;
        }

        .category-button {
            height: 40px;
            font-size: 12px;
        }

        .main-menu {
            /* display: none; */
        }

    }


    /* ==========================================================
   VERY SMALL MOBILE
========================================================== */

    @media (max-width: 400px) {

        .muktamart-logo img {
            width: 60px;
        }

        .search-wrapper input {
            font-size: 11px;
        }

    }
</style>

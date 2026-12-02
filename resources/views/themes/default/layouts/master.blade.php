<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mukta Mart</title>
    @if (!App::environment('testing'))
        @vite(['resources/views/themes/default/sass/app.scss'])
    @endif
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    @if (!App::environment('testing'))
        @vite(['resources/views/themes/default/css/animate.min.css'])
    @endif
    @if (!App::environment('testing'))
        @vite(['resources/views/themes/default/css/slick.css'])
    @endif
    <link rel="stylesheet" href="{{ asset('assets/css/slick-theme.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    @if (!App::environment('testing'))
        @vite(['resources/views/themes/default/css/style.css'])
    @endif
    @if (!App::environment('testing'))
        @vite(['resources/views/themes/default/css/custom.css'])
    @endif
    @yield('css')
    <link rel="stylesheet" href="{{ asset('assets/css/toastr.min.css') }}" />


    <!-- Slick CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>
</head>

<body>
    @include('themes.default.layouts.header')
    @yield('content')
    @include('themes.default.layouts.footer')
    @if (!App::environment('testing'))
        @vite(['resources/views/themes/default/js/app.js'])
    @endif
    <script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    @if (!App::environment('testing'))
        @vite(['resources/views/themes/default/js/slick.min.js'])
    @endif
    @if (!App::environment('testing'))
        @vite(['resources/views/themes/default/js/main.js'])
    @endif
    <script src="{{ asset('assets/js/toastr.min.js') }}"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    @yield('js')
    <script>
        $(document).ready(function() {
            $('.category-slider').slick({
                slidesToShow: 4,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 2000,
                dots: false,
                arrows: true,
                prevArrow: '<button class="slick-prev"><i class="fa fa-angle-left"></i></button>',
                nextArrow: '<button class="slick-next"><i class="fa fa-angle-right"></i></button>',
                responsive: [{
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 3,
                        }
                    },
                    {
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 1,
                        }
                    },
                    {
                        breakpoint: 480,
                        settings: {
                            slidesToShow: 1,
                        }
                    }
                ]
            });
            $('.banner-slider').slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                autoplay: true,
                fade: true,
                speed: 500,
                cssEase: 'linear',
                autoplaySpeed: 5000,
                dots: false,
                arrows: false,
            });
            $('.product-slider').slick({
                slidesToShow: 6,
                slidesToScroll: 1,
                infinite: true,
                autoplay: true,
                autoplaySpeed: 3000,
                arrows: true,
                prevArrow: $('.prev'),
                nextArrow: $('.next'),
                responsive: [{
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 6,
                        }
                    },
                    {
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 3,
                        }
                    },
                    {
                        breakpoint: 480,
                        settings: {
                            slidesToShow: 2,
                        }
                    }
                ]
            });
        });
    </script>
    <script>
        /* header script */
        document.addEventListener('DOMContentLoaded', function() {
            const accountToggle = document.getElementById('accountDropdown');
            const accountMenu = document.querySelector('.account-menu');

            if (accountToggle && accountMenu) {
                document.addEventListener('click', function(event) {
                    if (!accountToggle.contains(event.target) && !accountMenu.contains(event.target)) {
                        accountMenu.classList.remove('show');
                    }
                });
            }
        });
    </script>
    {{-- <script>
        /* product seach input */
        $(document).ready(function() {
            $('#search-input').on('keyup', function() {
                let query = $(this).val();
                
                if (query.length > 2) {
                    $.ajax({
                        url: '{{ url('/search-suggestions') }}',
                        type: 'GET',
                        data: {
                            q: query,
                            locale : @json(app()->getLocale())
                        },
                        success: function(data) {
                            
                            let suggestions = $('#search-suggestions');
                            suggestions.html('');
                            if (data.length > 0) {
                                data.forEach(product => {
                                    suggestions.append(`
                                        <a href="/product/${product.slug}" class="dropdown-item d-flex align-items-center">
                                            <img src="${product.thumbnail}" alt="${product.name}" class="me-2" width="40" height="40" style="object-fit: cover; border-radius: 5px;">
                                            <span class="search-product-title">${product.name}</span>
                                        </a>
                                    `);
                                });
                                suggestions.removeClass('d-none');
                            } else {
                                suggestions.addClass('d-none');
                            }
                        }
                    });
                } else {
                    $('#search-suggestions').addClass('d-none');
                }
            });

            $(document).on('click', function(event) {
                if (!$(event.target).closest('#search-input, #search-suggestions').length) {
                    $('#search-suggestions').addClass('d-none');
                }
            });
        });
    </script> --}}

    {{-- <script>
        $(document).ready(function() {

            $('#search-input').on('keyup', function() {

                let query = $(this).val().trim();
                let suggestions = $('#search-suggestions');

                if (query.length > 2) {
                    $.ajax({
                        url: '{{ url('/search-suggestions') }}',
                        type: 'GET',

                        data: {
                            q: query,
                            locale: @json(app()->getLocale())
                        },

                        success: function(response) {

                            suggestions.html('');

                            console.log(response.products);

                            if (response.products && response.products.length > 0) {

                            response.products.forEach(function(product) {

                                suggestions.append(`
                                    <a href="{{ url('/product') }}/${product.slug}"
                                       class="dropdown-item d-flex align-items-center">

                                        <img src="${product.thumbnail}"
                                             alt="${product.name}"
                                             class="me-2"
                                             width="40"
                                             height="40"
                                             style="
                                                object-fit: cover;
                                                border-radius: 5px;
                                             ">

                                        <span class="search-product-title">
                                            ${product.name}
                                        </span>

                                    </a>
                                `);

                            });

                            suggestions.removeClass('d-none');

                            } else {

                                suggestions.addClass('d-none');

                            }
                        },

                        error: function(xhr) {

                            console.log(xhr.responseText);

                            suggestions.addClass('d-none');
                        }
                    });

                } else {

                    suggestions.html('').addClass('d-none');

                }
            });


            // Close suggestions when clicking outside
            $(document).on('click', function(event) {

                if (!$(event.target).closest(
                        '#search-input, #search-suggestions'
                    ).length) {

                    $('#search-suggestions').addClass('d-none');
                }
            });

        });
    </script> --}}


    <script>
        $(document).ready(function() {

            let searchTimer;

            $('#search-input').on('keyup', function() {

                let query = $(this).val().trim();
                let suggestions = $('#search-suggestions');

                clearTimeout(searchTimer);

                if (query.length < 2) {
                    suggestions
                        .html('')
                        .addClass('d-none');

                    return;
                }


                searchTimer = setTimeout(function() {

                    $.ajax({
                        url: '{{ url('/search-suggestions') }}',
                        type: 'GET',

                        data: {
                            q: query,
                            locale: '{{ app()->getLocale() }}'
                        },

                        dataType: 'json',

                        success: function(response) {
                            suggestions.removeClass('d-none');
                            suggestions.html('');

                            let products = response.products || [];


                            if (products.length > 0) {

                                let priceHtml = '';



                                // Header
                                let header = `
                                        <div class="search-result-header">
                                            <i class="fa-solid fa-magnifying-glass"></i>
                                            <span>Found ${products.length} products</span>
                                        </div>
                                    `;

                                suggestions.append(header);


                                // Products
                                $.each(products, function(index, product) {

                                    let category = product.category ??
                                        'Product';

                                    let stockHtml = '';


                                    if (product.stock) {

                                        stockHtml = `
                                            <span class="search-stock in-stock">
                                                <i class="fa-regular fa-circle-check"></i>
                                                In Stock
                                            </span>
                                        `;

                                    } else {

                                        stockHtml = `
                                            <span class="search-stock out-stock">
                                                <i class="fa-solid fa-circle-xmark"></i>
                                                Out of Stock
                                            </span>
                                        `;
                                    }



                                    if (product.discount_price) {

                                        priceHtml = `
                                                <div class="search-product-price">

                                                    <span class="search-original-price">
                                                        <span>${product.currency}</span>
                                                        <span>${product.price}</span>
                                                    </span>

                                                    <span class="search-discount-price">
                                                        <span>${product.currency}</span>
                                                        <span>${product.discount_price}</span>
                                                    </span>

                                                    <small>per kg</small>

                                                </div>
                                            `;

                                    } else {

                                        priceHtml = `
                                                <div class="search-product-price">

                                                    <span class="search-normal-price">
                                                        <span>${product.currency}</span>
                                                        <span>${product.price}</span>
                                                    </span>

                                                    <small>per kg</small>

                                                </div>
                                            `;
                                    }


                                    let html = `
                                            <a href="{{ url('/product') }}/${product.slug}"
                                            class="search-product-item">

                                                <div class="search-product-image">

                                                    <img src="${product.thumbnail}"
                                                        alt="${product.name}">

                                                </div>


                                                <div class="search-product-info">

                                                    <div class="search-product-name">
                                                        ${product.name}
                                                    </div>


                                                    <div class="search-product-meta">

                                                        <span class="search-category">
                                                            ${category}
                                                        </span>

                                                        ${stockHtml}

                                                    </div>

                                                </div>


                                                <div class="search-product-price">

                                                ${priceHtml}

                                                </div>

                                            </a>
                                        `;

                                    suggestions.append(html);

                                });


                                suggestions.removeClass('d-none');

                            } else {

                                suggestions.html(`
                                    <div class="search-no-result">

                                        <i class="fa-solid fa-magnifying-glass"></i>

                                        <span>
                                            No products found
                                        </span>

                                    </div>
                                `);

                                suggestions.removeClass('d-none');
                            }
                        },

                        error: function(xhr) {

                            console.log(xhr.responseText);

                            suggestions
                                .html('')
                                .addClass('d-none');
                        }

                    });

                }, 300);

            });

            
            // Outside click
            $(document).on('click', function(event) {

                if (!$(event.target).closest(
                        '.search-wrapper'
                    ).length) {

                    $('#search-suggestions')
                        .addClass('d-none');

                }

            });

        });
    </script>
</body>

</html>

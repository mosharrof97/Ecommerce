@extends('themes.default.layouts.master')
@section('css')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
@endsection
@section('content')
    <style>
        /* Main Big Image Container */
        .main-img-wrapper {
            width: 100%;
            height: 300px;
            /* Mobile Default Height */
            border-radius: 8px;
            overflow: hidden;
            background: #e9e9e9;
        }

        .main-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Thumbnails Container */
        .thumb-img-wrapper {
            width: 100%;
            height: 70px;
            /* Mobile Default Height */
            border-radius: 6px;
            overflow: hidden;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }

        .thumb-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Active Thumbnail Highlight */
        .product-slider-thumbs .slick-slide {
            opacity: 0.6;
        }

        .product-slider-thumbs .slick-slide.slick-current {
            opacity: 1;
        }

        .product-slider-thumbs .slick-slide.slick-current .thumb-img-wrapper {
            border-color: #0d6efd;
            /* Active Highlight Color */
        }

        /* Tablet Responsive */
        @media (min-width: 768px) {
            .main-img-wrapper {
                height: 400px;
            }

            .thumb-img-wrapper {
                height: 85px;
            }
        }

        /* Desktop Responsive */
        @media (min-width: 992px) {
            .main-img-wrapper {
                height: 450px;
            }

            .thumb-img-wrapper {
                height: 90px;
            }
        }

        .slick-prev {
            left: 1px;
        }

        .slick-next {
            right: 1px;
        }


        .variant-card-title {
            font-size: 0.75rem;
            line-height: 1.25;
            margin-bottom: 0.2rem;
            font-weight: 700;
        }
    </style>

    @php $currency = activeCurrency(); @endphp
    <section class="breadcrumb-section">
        <div class="container">
            <div class="breadcrumbs" aria-label="breadcrumb">
                <a href="{{ url('/') }}">{{ __('store.product_detail.home') }}</a>
                <i class="fa fa-angle-right"></i>
                @foreach ($breadcrumbs as $category)
                    <a href="{{ url('category/' . $category->slug) }}">
                        {{ $category->translation->name ?? $category->slug }}
                    </a>
                    <i class="fa fa-angle-right"></i>
                @endforeach
                {{-- <span>{{ $product->translation->name }}</span> --}}
            </div>
        </div>
    </section>
    <div class="main-detail pt-5 pb-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    {{-- <!-- Main Big Image Slider --> --}}
                    <div class="card border-0  mb-4 p-3 shadow">
                        <div class="position-relative">
                            <h3
                                style="color: #222; font-size: 18px; font-weight: 600; margin-bottom: 8px; min-height: 12px;">
                                {{ $product->translation->name ?? 'Product Name Not Available' }}</h3>
                            @php
                                $averageRating = round($product->reviews_avg_rating, 1);
                            @endphp
                            <div class="stars">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= floor($averageRating))
                                        <i class="fa-solid fa-star text-warning"></i>
                                    @elseif ($i - 0.5 == $averageRating)
                                        <i class="fa-solid fa-star-half-alt text-warning"></i>
                                    @else
                                        <i class="fa-regular fa-star text-muted"></i>
                                    @endif
                                @endfor
                                <span class="spanstar"> ({{ $product->reviews_count }} reviews)</span>
                            </div>

                            <div class="product-slider-main mb-2">
                                @foreach ($product->images as $image)
                                    <div>
                                        <div class="main-img-wrapper">
                                            <img src="{{ Storage::url($image['image_url']) }}" alt="{{ $image['name'] }}" />
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Thumbnail Slider -->
                            <div class="product-slider-thumbs">
                                @foreach ($product->images as $image)
                                    <div class="px-1">
                                        <div class="thumb-img-wrapper">
                                            <img src="{{ Storage::url($image['image_url']) }}" alt="{{ $image['name'] }}" />
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card border-0 p-3 shadow">
                        <h3 style="color: #222; font-size: 18px; font-weight: 600; margin-bottom: 8px; min-height: 12px;">
                            Buy as you wish</h3>

                        {{-- @dd($product->variants) --}}
                        <div class="row">
                             @foreach ($product->variants as $key => $variant)
                                {{-- @dd($variant->images) --}}
                                <div class="col-md-4 mb-3">
                                    <div class="card h-100 variant-card">
                                        <div class="product-img">
                                            <img src="{{ Storage::url(optional($variant->images)->image_url ?? 'default.jpg') }}"
                                                alt="{{ $variant->translation->name ?? 'Product Name Not Available' }}"
                                                class="img-fluid w-100">
                                        </div>

                                        <div class="pro-textarea p-2">
                                            <h4 class="variant-card-title">
                                                {{ $product->translation->name ?? 'Product Name Not Available' }}
                                            </h4>

                                            <p class="" style="font-size: 12px; margin: 0px 0px 0px 2px; font-weight: 400; color: var(--bs-body-color);">
                                                Size: {{ $variant->size ?? 'No Size' }}
                                                {{-- @dd($variant) --}}
                                            </p>

                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <span class="" style="background: var(--main-color); font-size: 11px; color: #ffffff; padding: 1px 3px; border-radius: 5px;">
                                                    <i class="fa-solid fa-bag-shopping me-1"></i>
                                                    {{ $variant->weight }} {{ $variant->unit }}
                                                </span>

                                                <div class="text-end">
                                                    @if($variant->discount_price !== null && $variant->discount_price > 0)
                                                        {{-- Discount Price --}}
                                                        <div class="variant-price fw-bold text-danger">
                                                            {{ $currency->symbol }} {{ number_format($variant->price - $variant->discount_price, 2) }}
                                                        </div>

                                                        {{-- Original Price --}}
                                                        <div class="text-muted text-decoration-line-through" style="font-size: 12px;">
                                                            {{ $currency->symbol }} {{ number_format($variant->price, 2) }}
                                                        </div>

                                                    @else

                                                        {{-- Regular Price --}}
                                                        <div class="variant-price fw-bold">
                                                            {{ $currency->symbol }} {{ number_format($variant->price, 2) }}
                                                        </div>

                                                    @endif

                                                </div>
                                            </div>

                                            @if ($inStock)
                                                <div class="mb-2 mt-3 btnss">
                                                    {{ __('store.product_detail.in_stock') }}
                                                </div>
                                            @else
                                                <div class="mb-2 mt-3 btnss text-danger">
                                                    OUT OF STOCK
                                                </div>
                                            @endif

                                            <div
                                                class="cart-actions mt-3 d-flex justify-content-between align-items-center gap-2">
                                                <div class="quantity d-flex align-items-center">
                                                    <button type="button" class="qty-minus"
                                                        aria-label="Decrease quantity">−</button>

                                                    <input type="text" class="qty-input" value="1" min="1"
                                                        max="99" aria-label="Quantity">

                                                    <button type="button" class="qty-plus"
                                                        aria-label="Increase quantity">+</button>
                                                </div>

                                                <button type="button" class="add-to-cart"
                                                    data-product-id="{{ $product->id }}"
                                                    data-variant-id="{{ $variant->id }}"
                                                    data-product-type="{{ $product->product_type }}"
                                                    {{ !$inStock ? 'disabled' : '' }}>
                                                    {{ __('store.product_detail.add_to_cart') }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="reviewbox py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">

                    <!-- Tabs -->
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="description-tab" data-bs-toggle="tab"
                                data-bs-target="#description" type="button" role="tab" aria-controls="description"
                                aria-selected="true">{{ __('store.product_detail.description') }}</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews"
                                type="button" role="tab" aria-controls="reviews"
                                aria-selected="false">{{ __('store.product_detail.reviews') }}
                                ({{ $product->reviews_count }})</button>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content pt-3" id="myTabContent">
                        <div class="tab-pane fade show active" id="description" role="tabpanel"
                            aria-labelledby="description-tab">
                            {{-- {!! $product->translation->description !!} --}}
                        </div>
                        <div class="tab-pane fade" id="reviews" role="tabpanel" aria-labelledby="reviews-tab">
                            <div class="product-detail-customer-review">

                                {{-- Review Form Always Visible Above Review List --}}
                                @auth('customer')
                                    <div class="mt-4 mb-4">
                                        <h5>{{ __('store.product_detail.submit_review_title') }}</h5>

                                        <form action="{{ route('review.store') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <input type="hidden" name="rating" id="rating-value" required>

                                            {{-- Star Rating --}}
                                            <div id="starWrapper"
                                                style="font-size: 1.5rem; line-height: 1; display: inline-block;">
                                                <span class="star" data-value="1"
                                                    style="color:#ccc; cursor:pointer;">★</span>
                                                <span class="star" data-value="2"
                                                    style="color:#ccc; cursor:pointer;">★</span>
                                                <span class="star" data-value="3"
                                                    style="color:#ccc; cursor:pointer;">★</span>
                                                <span class="star" data-value="4"
                                                    style="color:#ccc; cursor:pointer;">★</span>
                                                <span class="star" data-value="5"
                                                    style="color:#ccc; cursor:pointer;">★</span>
                                            </div>

                                            {{-- Optional Review Text --}}
                                            <div class="mb-3 mt-3">
                                                <label>{{ __('store.product_detail.review_optional') }}</label>
                                                <textarea name="review" class="form-control" rows="3"></textarea>
                                            </div>

                                            <button
                                                class="btn btn-primary">{{ __('store.product_detail.submit_review_btn') }}</button>
                                        </form>
                                    </div>

                                    {{-- JS for Star Rating --}}
                                @else
                                    <p class="mt-3">{{ __('store.product_detail.please') }} <a
                                            href="{{ route('customer.login') }}">{{ __('store.product_detail.login') }}</a>
                                        {{ __('store.product_detail.submit') }}</p>
                                @endauth

                                {{-- Now Show Review List --}}
                                @if ($product->reviews->isEmpty())
                                    <p>{{ __('store.product_detail.no_reviews_yet') }}</p>
                                @else
                                    <ul>
                                        @foreach ($product->reviews as $review)
                                            @if ($review->is_approved)
                                                <li>
                                                    <!-- Display Customer's Image -->
                                                    <div class="review-customer-info">
                                                        <img src="{{ $review->customer->profile_image
                                                            ? asset('storage/' . $review->customer->profile_image)
                                                            : 'https://ui-avatars.com/api/?name=' . urlencode($review->customer->name) . '&background=0D8ABC&color=fff&size=70' }}"
                                                            alt="{{ $review->customer->name }}"
                                                            class="review-customer-avatar"
                                                            style="width:45px; height:45px; border-radius:50%; object-fit:cover;" />
                                                        <strong>{{ ucwords($review->customer->name) }}</strong>
                                                    </div>

                                                    <!-- Display Rating with Stars -->
                                                    <div class="review-rating">
                                                        @for ($i = 1; $i <= 5; $i++)
                                                            <span
                                                                style="color: {{ $i <= $review->rating ? 'gold' : '#ccc' }}">&#9733;</span>
                                                        @endfor
                                                        <span class="review-time">
                                                            @php
                                                                $created_at = \Carbon\Carbon::parse(
                                                                    $review->created_at,
                                                                );
                                                                $diffInDays = $created_at->diffInDays(
                                                                    \Carbon\Carbon::now(),
                                                                );
                                                            @endphp
                                                            ({{ $diffInDays }}
                                                            {{ $diffInDays == 1 ? __('store.product_detail.day') : __('store.product_detail.days') }}
                                                            {{ __('store.product_detail.ago') }})
                                                        </span>
                                                    </div>

                                                    <!-- Display Review Text -->
                                                    @if ($review->review)
                                                        <p>{{ $review->review }}</p>
                                                    @else
                                                        <p>{{ __('store.product_detail.no_review_text') }}</p>
                                                    @endif
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>

                                    <!-- Display Average Rating -->
                                    <div class="average-rating">


                                        <div class="review-rating">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= floor($product->reviews_avg_rating))
                                                    <span style="color: gold">★</span>
                                                @elseif(
                                                    $i == ceil($product->reviews_avg_rating) &&
                                                        $product->reviews_avg_rating - floor($product->reviews_avg_rating) >= 0.5)
                                                    <span style="color: gold">★</span>
                                                @else
                                                    <span style="color: #ccc">★</span>
                                                @endif
                                            @endfor
                                            {{ number_format($product->reviews_avg_rating, 1) }}
                                            <span>{{ __('store.product_detail.average_rating') }}</span>
                                        </div>
                                    </div>
                                @endif
                            </div> <!-- End div.product-detail-customer-review -->
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    </div>


@endsection

@section('js')
    {{-- Image Gallary --}}
    <script>
        $(document).ready(function() {
            // Main Slider
            $('.product-slider-main').slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                arrows: false,
                fade: true,
                asNavFor: '.product-slider-thumbs'
            });

            // Thumbnail Slider (Responsive Configuration)
            $('.product-slider-thumbs').slick({
                slidesToShow: 4, // Default Desktop
                slidesToScroll: 1,
                asNavFor: '.product-slider-main',
                dots: false,
                centerMode: false,
                focusOnSelect: true,
                responsive: [{
                        breakpoint: 992, // Laptop / Tablet Horizontal
                        settings: {
                            slidesToShow: 4
                        }
                    },
                    {
                        breakpoint: 768, // Tablet Vertical
                        settings: {
                            slidesToShow: 4
                        }
                    },
                    {
                        breakpoint: 480, // Small Mobile
                        settings: {
                            slidesToShow: 3 // মোবাইলে ৩টি করে থাম্বনেইল দেখাবে
                        }
                    }
                ]
            });
        });
    </script>
    {{-- Image Gallary --}}

    <script>
        $(document).ready(function() {
            $('#test-heart').on('click', function() {
                var button = $(this);
                var icon = button.find('i');
                var productId = {{ $product->id }};
                $.ajax({
                    url: '{{ route('customer.wishlist.toggle') }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        product_id: productId
                    },
                    success: function(response) {
                        if (response.status === 'added') {
                            icon.removeClass('fa-regular text-secondary')
                                .addClass('fa-solid text-danger');
                            toastr.success(response.message || 'Added to favorites ❤️');
                        } else if (response.status === 'removed') {
                            icon.removeClass('fa-solid text-danger')
                                .addClass('fa-regular text-secondary');
                            toastr.info(response.message || 'Removed from favorites 💔');
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 401) {
                            toastr.warning(
                                '{{ __('store.product_detail.login_to_wishlist') }}');
                        } else {
                            toastr.error('Something went wrong.');
                        }
                    }
                });
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const stars = document.querySelectorAll('#starWrapper .star');
            const ratingInput = document.getElementById('rating-value');

            stars.forEach(star => {
                star.addEventListener('mouseover', function() {
                    const val = parseInt(this.dataset.value);
                    stars.forEach(s => {
                        s.style.color = (parseInt(s.dataset.value) <= val) ? 'gold' :
                            '#ccc';
                    });
                });

                star.addEventListener('mouseout', function() {
                    const currentRating = parseInt(ratingInput.value) || 0;
                    stars.forEach(s => {
                        s.style.color = (parseInt(s.dataset.value) <= currentRating) ?
                            'gold' : '#ccc';
                    });
                });

                star.addEventListener('click', function() {
                    const val = parseInt(this.dataset.value);
                    ratingInput.value = val;
                    stars.forEach(s => {
                        s.style.color = (parseInt(s.dataset.value) <= val) ? 'gold' :
                            '#ccc';
                    });
                });
            });
        });
    </script>

    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script> --}}
    <script src="{{ asset('assets/js/toastr.min.js') }}"></script>
    <script>
        @if (Session::has('success'))
            toastr.success("{{ session('success') }}");
        @endif

        @if (Session::has('error'))
            toastr.error("{{ session('error') }}");
        @endif
    </script>

    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script> --}}
    {{-- <script src="{{ asset('assets/js/toastr.min.js') }}"></script> --}}
    <script>
        $(document).ready(function() {
            $('.product-slider').slick({
                arrows: true,
                dots: false,
                infinite: true,
                slidesToShow: 1,
                slidesToScroll: 1,
                prevArrow: '<button type="button" class="slick-prev">←</button>',
                nextArrow: '<button type="button" class="slick-next">→</button>',
            });
        });
    </script>


    <script>
        const variantMap = @json($variantMap);
    </script>
    {{-- <script>
        $(document).ready(function() {
            const productId = {{ $product->id }};

            function getSelectedAttributeValueIds() {
                let selected = [];
                $('#product-attributes input[type="radio"]:checked').each(function() {
                    selected.push(parseInt($(this).val()));
                });
                return selected.sort((a, b) => a - b);
            }

            function findMatchingVariantId(selectedAttrIds) {
                for (const variant of variantMap) {
                    const variantAttrIds = variant.attributes.slice().sort((a, b) => a - b);
                    if (JSON.stringify(variantAttrIds) === JSON.stringify(selectedAttrIds)) {
                        return variant.id;
                    }
                }
                return null;
            }

            $('input[type="radio"]').on('change', function() {
                const selectedAttrIds = getSelectedAttributeValueIds();
                const variantId = findMatchingVariantId(selectedAttrIds);

                if (!variantId) {
                    alert('Selected variant not available.');
                    return;
                }

                $.ajax({
                    url: '/get-variant-price',
                    type: 'GET',
                    data: {
                        variant_id: variantId,
                        product_id: productId
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#variant-price').text(response.price);
                            $('#product-stock').text(response.stock);
                            $('#currency-symbol').text(response.currency_symbol);

                            if (response.is_out_of_stock) {
                                $('#product-stock').addClass('text-danger');
                            } else {
                                $('#product-stock').removeClass('text-danger');
                            }
                        } else {
                            console.log('Unable to fetch variant price.');
                        }
                    },
                    error: function() {
                        alert('Something went wrong. Please try again.');
                    }
                });
            });

            // Trigger change on load to set default variant
            $('input[type="radio"]:checked').trigger('change');
        });
    </script> --}}

    {{-- <script>
        // function changeQty(amount) {
        //     let qtyInput = document.getElementById("qty");

        //     let currentQty = parseInt(qtyInput.value);
        //     let newQty = currentQty + amount;

        //     if (newQty < 1) newQty = 1;
        //     qtyInput.value = newQty;
        // }

        function changeQty(button, amount) {
            let qtyInput = button.parentElement.querySelector('.qty-input');

            let currentQty = parseInt(qtyInput.value) || 1;
            let newQty = currentQty + amount;

            if (newQty < 1) newQty = 1;

            qtyInput.value = newQty;
        }

        function addToCart(productId, product_type) {
            const quantity = parseInt(document.getElementById("qty").value);
            const attributeInputs = document.querySelectorAll('#product-attributes input[type="radio"]:checked');

            let selectedAttributes = [];
            attributeInputs.forEach(input => {
                selectedAttributes.push(parseInt(input.value));
            });

            fetch("{{ route('cart.add') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        quantity: quantity,
                        attribute_value_ids: selectedAttributes,
                        product_type: product_type
                    })
                })
                .then(response => response.json())
                .then(data => {
                    toastr.success(data.message);
                    updateCartCount(data.cart);
                })
                .catch(error => console.error("Error:", error));
        }


        function getSelectedVariantId(attributes) {
            // Custom logic to determine the variant ID based on selected attributes (size, color)
            // This is a simplified version. In practice, you'd likely query the backend to determine the exact variant ID
            // based on these attributes.
            return null; // For now, assuming no variant is selected directly
        }

        function updateCartCount(cart) {
            let totalCount = Object.values(cart).reduce((sum, item) => sum + item.quantity, 0);
            document.getElementById("cart-count").textContent = totalCount;
        }
    </script> --}}

    <script>
        document.addEventListener('click', function(event) {
            const minusBtn = event.target.closest('.qty-minus');
            const plusBtn = event.target.closest('.qty-plus');

            if (minusBtn || plusBtn) {
                const card = event.target.closest('.variant-card');
                const input = card.querySelector('.qty-input');

                const min = Number(input.min) || 1;
                const max = Number(input.max) || 99;
                let quantity = Number(input.value) || min;

                quantity = minusBtn ?
                    Math.max(min, quantity - 1) :
                    Math.min(max, quantity + 1);

                input.value = quantity;
            }
        });

        document.addEventListener('change', function(event) {
            if (!event.target.matches('.qty-input')) return;

            const input = event.target;
            const min = Number(input.min) || 1;
            const max = Number(input.max) || 99;

            let quantity = Number(input.value);

            if (!Number.isFinite(quantity)) quantity = min;

            input.value = Math.max(min, Math.min(max, Math.floor(quantity)));
        });

        document.addEventListener('click', async function(event) {
            const button = event.target.closest('.add-to-cart');

            if (!button || button.disabled) return;

            const card = button.closest('.variant-card');
            const quantity = Number(card.querySelector('.qty-input').value);

            const payload = {
                product_id: Number(button.dataset.productId),
                variant_id: Number(button.dataset.variantId),
                quantity: quantity,
                product_type: button.dataset.productType,
                attribute_value_ids: []
            };

            button.disabled = true;

            try {
                const response = await fetch("{{ route('cart.add') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    body: JSON.stringify(payload)
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Unable to add product to cart.');
                }

                toastr.success(data.message || 'Added to cart successfully.');

                if (data.cart) {
                    updateCartCount(data.cart);
                }
            } catch (error) {
                toastr.error(error.message || 'Something went wrong.');
                console.error(error);
            } finally {
                button.disabled = false;
            }
        });

        function updateCartCount(cart) {
            const cartCount = document.getElementById('cart-count');

            if (!cartCount || !cart) return;

            const totalCount = Object.values(cart).reduce(
                (sum, item) => sum + Number(item.quantity || 0),
                0
            );

            cartCount.textContent = totalCount;
        }
    </script>
@endsection

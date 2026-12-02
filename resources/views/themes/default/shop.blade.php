@extends('themes.default.layouts.master')
@section('css')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
@endsection
@section('content')
    @php $currency = activeCurrency(); @endphp
    <section class="products-home py-5 mb-5 main-shop">
        <div class="container">
            <div class="row">
                <aside class="col-md-3 d-none d-lg-inline">
                    @include('themes.default.components.filter-sidebar')
                </aside>

                <div class="col-md-9">
                    <div class="products-topbar d-flex justify-content-between align-items-center mb-4">

                        {{-- Product Count --}}
                        <div class="products-count">
                            @if ($products->total() > 0)
                                Showing {{ $products->firstItem() }}
                                to {{ $products->lastItem() }}
                                of {{ $products->total() }} products
                            @else
                                Showing 0 to 0 of 0 products
                            @endif
                        </div>

                        {{-- Sort --}}
                        <form method="GET" class="sort-form">

                            {{-- Keep other filters --}}
                            @foreach (request()->except('sort', 'page') as $key => $value)
                                @if (is_array($value))
                                    @foreach ($value as $item)
                                        <input type="hidden" name="{{ $key }}[]" value="{{ $item }}">
                                    @endforeach
                                @else
                                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                @endif
                            @endforeach

                            <select name="sort" class="form-select sort-select" onchange="this.form.submit()">

                                <option value="">Sort By</option>

                                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>
                                    Newest First
                                </option>

                                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>
                                    Oldest First
                                </option>

                                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>
                                    Price: Low to High
                                </option>

                                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>
                                    Price: High to Low
                                </option>

                                <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>
                                    Top Rated
                                </option>
                            </select>
                        </form>

                    </div>


                    <div class="row" id="productList">
                        @include('themes.default.partials.product-list')
                    </div>
                    <div class="paginations d-flex justify-content-center align-items-center mt-5">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('js')
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script> --}}
    <script src="{{ asset('assets/js/latest/toastr.min.js') }}"></script>

    {{-- <script>
        const minSlider = document.getElementById('minPrice');
        const maxSlider = document.getElementById('maxPrice');
        const minPriceText = document.getElementById('minPriceText');
        const maxPriceText = document.getElementById('maxPriceText');

        function updatePriceDisplay() {
            let minVal = parseInt(minSlider.value);
            let maxVal = parseInt(maxSlider.value);

            if (minVal > maxVal) {
                [minVal, maxVal] = [maxVal, minVal];
            }

            minPriceText.textContent = minVal;
            maxPriceText.textContent = maxVal;

            // Trigger the filter request after price changes
            sendFilterRequest();
        }

        minSlider.addEventListener('input', updatePriceDisplay);
        maxSlider.addEventListener('input', updatePriceDisplay);

        // Function to send filters including price
        function sendFilterRequest() {
            let url = new URL("{{ route('shop.index') }}", window.location.origin);
            let params = new URLSearchParams();

            // Include all checked filter inputs
            document.querySelectorAll('.filter-input:checked').forEach(checked => {
                params.append(checked.name, checked.value);
            });

            // Include price range
            let minVal = parseInt(minSlider.value);
            let maxVal = parseInt(maxSlider.value);

            if (minVal > maxVal) {
                [minVal, maxVal] = [maxVal, minVal];
            }

            params.append('price_min', minVal);
            params.append('price_max', maxVal);

            url.search = params.toString();

            fetch(url, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.text())
                .then(html => {
                    document.getElementById('productList').innerHTML = html;
                });
        }

        // Trigger filter when other inputs change
        document.querySelectorAll('.filter-input').forEach(input => {
            input.addEventListener('change', sendFilterRequest);
        });

        // Optional: Initial load
        updatePriceDisplay();
    </script> --}}


    <script>
        function addToCart(productId) {

            fetch("{{ route('cart.add') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        quantity: 1
                    })
                })
                .then(response => response.json())
                .then(data => {
                    toastr.success("{{ session('success') }}", data.message, {
                        closeButton: true,
                        progressBar: true,
                        positionClass: "toast-top-right",
                        timeOut: 5000
                    });
                    updateCartCount(data.cart);
                })
                .catch(error => console.error("Error:", error));
        }

        function updateCartCount(cart) {
            let totalCount = Object.values(cart).reduce((sum, item) => sum + item.quantity, 0);
            document.getElementById("cart-count").textContent = totalCount;
        }
    </script>
@endsection

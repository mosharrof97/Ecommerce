@extends('themes.default.layouts.master')
@section('css')
    <link href=" {{ asset('assets/js/toastr.min.js') }}" rel="stylesheet">
@endsection
@section('content')
    @php $currency = activeCurrency(); @endphp
    <section class="category-header-section py-4">
        <div class="container">
            <div class="category-header">

                {{-- Category Image --}}
                <div class="category-icon">
                    <img src="{{ Storage::url(optional($category->translation)->image_url ?? 'default.jpg') }}"
                        alt="{{ $category->translation->name ?? 'No Translation' }}" loading="lazy">
                </div>

                {{-- Category Content --}}
                <div class="category-content">
                    <h3 class="category-title">
                        {{ $category->translation->name ?? 'No Translation' }}
                    </h3>

                    {{-- <p class="category-description">
                        {!! $category->translation->description ?? 'No Translation' !!}
                    </p> --}}

                    <div class="category-products">
                        <i class="fa-solid fa-box-open"></i>
                        <span>{{ $products->total() ?? $products->count() }} Products Available</span>
                    </div>
                </div>

            </div>
        </div>
    </section>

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
    <script src="{{ asset('assets/js/toastr.min.js') }}"></script>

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

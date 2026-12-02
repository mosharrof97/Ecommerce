<div class="filter-sidebar" id="filterSidebar">

        <form method="GET" action="{{ url()->current() }}" id="filterForm">

            {{-- Header --}}
            <div class="filter-header">
                <h4>Filters</h4>

                <a href="{{ url()->current() }}" class="clear-filter">
                    Clear
                </a>
            </div>

            {{-- Price Range --}}
            <div class="filter-section">
                <h5>Price Range</h5>

                <div class="price-range-input">
                    <input
                        type="number"
                        name="min_price"
                        id="minPrice"
                        min="0"
                        value="{{ request('min_price') }}"
                        placeholder="Min"
                    >

                    <span>-</span>

                    <input
                        type="number"
                        name="max_price"
                        id="maxPrice"
                        min="0"
                        value="{{ request('max_price') }}"
                        placeholder="Max"
                    >
                </div>
            </div>


            {{-- Type --}}
            <div class="filter-section">
                <h5>Type</h5>

                <label class="filter-option">
                    <input
                        type="checkbox"
                        name="type"
                        value="simple"
                        {{ request('type') == 'simple' ? 'checked' : '' }}
                    >
                    <span>Simple</span>
                </label>

                <label class="filter-option">
                    <input
                        type="checkbox"
                        name="type"
                        value="weight_range"
                        {{ request('type') == 'weight_range' ? 'checked' : '' }}
                    >
                    <span>Weight Range</span>
                </label>
            </div>


            {{-- Quick Price --}}
            <div class="filter-section">
                <h5>Quick Price</h5>

                <label class="filter-option">
                    <input
                        type="radio"
                        name="quick_price"
                        value="500"
                        {{ request('quick_price') == '500' ? 'checked' : '' }}
                    >
                    <span>Under ৳500</span>
                </label>

                <label class="filter-option">
                    <input
                        type="radio"
                        name="quick_price"
                        value="500-1000"
                        {{ request('quick_price') == '500-1000' ? 'checked' : '' }}
                    >
                    <span>৳500 - ৳1000</span>
                </label>

                <label class="filter-option">
                    <input
                        type="radio"
                        name="quick_price"
                        value="1000-2000"
                        {{ request('quick_price') == '1000-2000' ? 'checked' : '' }}
                    >
                    <span>৳1000 - ৳2000</span>
                </label>

                <label class="filter-option">
                    <input
                        type="radio"
                        name="quick_price"
                        value="2000"
                        {{ request('quick_price') == '2000' ? 'checked' : '' }}
                    >
                    <span>৳2000+</span>
                </label>
            </div>


            {{-- Categories --}}
            {{-- <div class="filter-section">
                <h5>Categories</h5>

                @foreach ($categories as $category)
                    <label class="filter-option">
                        <input
                            type="checkbox"
                            name="category[]"
                            value="{{ $category->id }}"
                            {{ in_array($category->id, request('category', [])) ? 'checked' : '' }}
                        >

                        <span>
                            {{ mb_convert_case(
                                $category->translation->name ?? $category->slug,
                                MB_CASE_TITLE,
                                'UTF-8'
                            ) }}
                        </span>

                        <small>
                            ({{ $category->products_count }})
                        </small>
                    </label>
                @endforeach
            </div> --}}


            {{-- Colors --}}
            {{-- <div class="filter-section">
                <h5>{{ __('store.shop.colors') ?? 'Color' }}</h5>

                @foreach (['red', 'black'] as $color)
                    <label class="filter-option">
                        <input
                            type="checkbox"
                            name="color[]"
                            value="{{ strtolower($color) }}"
                            {{ in_array(strtolower($color), request('color', [])) ? 'checked' : '' }}
                        >

                        <span>
                            {{ __('store.shop.' . strtolower($color)) }}
                        </span>
                    </label>
                @endforeach
            </div> --}}


            {{-- Stock --}}
            <div class="filter-section">
                <h5>Stock</h5>

                <label class="filter-option">
                    <input
                        type="radio"
                        name="stock"
                        value="in_stock"
                        {{ request('stock') == 'in_stock' ? 'checked' : '' }}
                    >
                    <span>In Stock</span>
                </label>

                <label class="filter-option">
                    <input
                        type="radio"
                        name="stock"
                        value="pre_order"
                        {{ request('stock') == 'pre_order' ? 'checked' : '' }}
                    >
                    <span>Pre-order</span>
                </label>
            </div>


            {{-- Size --}}
            <div class="filter-section">
                <h5>{{ __('store.shop.size') ?? 'Size' }}</h5>

                @foreach ([
                    'S' => 'Small',
                    'M' => 'Medium',
                    'L' => 'Large'
                ] as $key => $size)

                    <label class="filter-option">
                        <input
                            type="checkbox"
                            name="size[]"
                            value="{{ $key }}"
                            {{ in_array($key, request('size', [])) ? 'checked' : '' }}
                        >

                        <span>
                            {{ __('store.shop.' . $key) ?? $size }}
                        </span>
                    </label>

                @endforeach
            </div>


            {{-- Apply --}}
            <button type="submit" class="apply-filter-btn">
                Apply Filters
            </button>

        </form>
    </div>
<style>
    /* Product Image */
.product-img {
    position: relative;
    overflow: hidden;
}

/* Product Image */
.product-img img {
    width: 100%;
    display: block;
    transition: transform 0.4s ease;
}

/* Overlay */
.product-overlay {
    position: absolute;
    inset: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    background: rgba(0, 0, 0, 0.45);

    opacity: 0;
    visibility: hidden;

    transition: all 0.3s ease;

    z-index: 2;
}

/* Hover Overlay */
.product-card:hover .product-overlay {
    opacity: 1;
    visibility: visible;
}

/* Image Zoom */
.product-card:hover .product-img img {
    transform: scale(1.05);
}

/* View Product Button */
.view-details-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;

    padding: 6px 13px;

    background: #ffffff00;
    color: #fffefe;

    border-radius: 5px;

    font-size: 10px;
    font-weight: 500;

    text-decoration: none;

    transform: translateY(15px);
    transition: all 0.3s ease;
}

/* Button Animation */
.product-card:hover .view-details-btn {
    transform: translateY(0);
}

/* Button Hover */
.view-details-btn:hover {
    background: var(--main-color);
    color: #fff;
}
</style>
<div class="product-card">
    <div class="product-img">
        <a href="{{ route('product.show', $product->slug) }}">
            <img src="{{ Storage::url(optional($product->thumbnail)->image_url ?? 'default.jpg') }}"
                alt="{{ $product->translation->name ?? 'Product Name Not Available' }}">
        </a>
        {{-- <button class="wishlist-btn"><i class="fa-solid fa-heart"></i></button> --}}

        {{-- Hover Overlay --}}
        <div class="product-overlay">
            <a href="{{ route('product.show', $product->slug) }}" class="view-details-btn">
                <i class="fa-solid fa-eye"></i>
                View details
            </a>
        </div>

    </div>
    <div class="product-info">
        {{-- <div class="top-info">
            <div class="reviews"><i class="fa-solid fa-star"></i>({{ $product->reviews_count }}
                {{ __('store.home.reviews') }})</div>
        </div> --}}
        <div class="bottom-info">
            <div class="left">
                <h3>
                    <a href="{{ route('product.show', $product->slug) }}" class="product-title">
                        {{ $product->translation->name ?? 'Product Name Not Available' }}
                    </a>
                </h3>
                <div class="price">
                    {{-- <span
                        class="original {{ optional($product->primaryVariant)->discount_price ? 'has-discount' : '' }}">
                        <span>{{ $currency->symbol }}</span>
                        <span>{{ optional($product->primaryVariant)->price ?? 'N/A' }}</span>
                    </span>

                    @if (optional($product->primaryVariant)->discount_price)
                        <span class="discount">
                            <span>{{ $currency->symbol }}</span>
                            <span>{{ $product->primaryVariant->discount_price }}</span>
                        </span>
                    @endif --}}

                    @php
                        $variant = optional($product->primaryVariant);
                    @endphp

                    @if($variant->discount_price !== null && $variant->discount_price > 0)
                        <div class="variant-price fw-bold text-danger">
                            {{ $currency->symbol }} {{ number_format($variant->price - $variant->discount_price, 2) }}
                        </div>

                        <div class="text-muted text-decoration-line-through" style="font-size: 12px;">
                            {{ $currency->symbol }} {{ number_format($variant->price, 2) }}
                        </div>

                    @else
                        <div class="variant-price fw-bold text-danger">
                            {{ $currency->symbol }} {{ number_format($variant->price, 2) }}
                        </div>

                    @endif
                </div>
                <p
                    style="--tw-text-opacity: 1; color: rgb(107 114 128 / var(--tw-text-opacity, 1)); font-size: 0.75rem; line-height: 1rem; margin: 0px 0px 4px 0px">
                    {{ $product->primaryVariant->weight }} {{ $product->primaryVariant->unit }}</p>
            </div>

            <a href="{{ route('product.show', $product->slug) }}" class="cart-btn">
                        <i class="fa fa-eye"></i> <span>View</span>
                    </a>
            {{-- <button class="cart-btn" onclick="addToCart({{ $product->id }})">
                <i class="fa fa-shopping-bag"></i> <span>Add to Cart</span>
            </button> --}}
        </div>
    </div>
</div>

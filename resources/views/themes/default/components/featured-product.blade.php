<div class="product-card">
    <div class="product-img">
        <a href="{{ route('product.show', $product->slug) }}">
            <img src="{{ Storage::url(optional($product->thumbnail)->image_url ?? 'default.jpg') }}"
                alt="{{ $product->translation->name ?? 'Product Name Not Available' }}">
        </a>
        {{-- <button class="wishlist-btn"><i class="fa-solid fa-heart"></i></button> --}}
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
                <p style="--tw-text-opacity: 1; color: rgb(107 114 128 / var(--tw-text-opacity, 1)); font-size: 0.75rem; line-height: 1rem; margin: 0px 0px 4px 0px">
                    per kg</p>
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

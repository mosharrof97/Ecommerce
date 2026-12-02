<section class="shop-category-section">

    <div class="container">

        {{-- Section Header --}}
        <div class="category-section-header">

            <div>
                <span class="category-subtitle">
                    {{ __('store.home.explore_popular_categories') }}
                </span>

                <h2>
                    Shop by Category
                </h2>
            </div>

            <a
                href="{{ route('shop.index') }}"
                class="category-view-all"
            >
                View All
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>


        {{-- Categories --}}
        <div class="category-grid">

            @foreach ($categories as $category)

                <a
                    href="{{ route('category.show', $category->slug) }}"
                    class="category-card"
                >

                    {{-- Image --}}
                    <div class="category-image">

                        <img
                            src="{{ Storage::url(
                                optional($category->translation)->image_url ?? 'default.jpg'
                            ) }}"
                            alt="{{ $category->translation->name ?? 'No Translation' }}"
                            loading="lazy"
                        >

                    </div>


                    {{-- Name --}}
                    <div class="category-name">

                        <h3>
                            {{ $category->translation->name ?? 'No Translation' }}
                        </h3>

                        <span>
                            Shop Now
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>

                    </div>

                </a>

            @endforeach

        </div>

    </div>

</section>


<style>

/* =====================================================
   SHOP BY CATEGORY
===================================================== */

.shop-category-section {
    padding: 20px 0;
    background: #fff;
}


/* =====================================================
   HEADER
===================================================== */

.category-section-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    margin-bottom: 28px;
}

.category-subtitle {
    display: block;
    color: #777;
    font-size: 12px;
    font-weight: 500;
    margin-bottom: 5px;
    text-transform: uppercase;
    letter-spacing: .5px;
}

.category-section-header h2 {
    margin: 0;
    color: #222;
    font-size: 28px;
    font-weight: 700;
}


/* View All */

.category-view-all {
    display: inline-flex;
    align-items: center;
    gap: 8px;

    color: #222;
    text-decoration: none;

    font-size: 13px;
    font-weight: 600;

    transition: all .2s ease;
}

.category-view-all:hover {
    color: #000;
    gap: 12px;
}


/* =====================================================
   CATEGORY GRID
===================================================== */

.category-grid {
    display: grid;

    grid-template-columns: repeat(4, 1fr);

    gap: 18px;
}


/* =====================================================
   CATEGORY CARD
===================================================== */

.category-card {
    display: block;

    background: #fff;

    border: 1px solid #eeeeee;
    border-radius: 10px;

    overflow: hidden;

    text-decoration: none;

    transition:
        transform .25s ease,
        box-shadow .25s ease,
        border-color .25s ease;
}

.category-card:hover {
    transform: translateY(-5px);

    border-color: var(--main-color);

    box-shadow: 0 6px 20px var(--main-color-2);
}


/* =====================================================
   IMAGE
===================================================== */

.category-image {
    width: 100%;

    aspect-ratio: 1 / 1;

    background: #f8f8f8;

    overflow: hidden;
}

.category-image img {
    width: 100%;
    height: 100%;

    object-fit: cover;

    display: block;

    transition: transform .4s ease;
}

.category-card:hover .category-image img {
    transform: scale(1.06);
}


/* =====================================================
   CATEGORY NAME
===================================================== */

.category-name {
    padding: 5px 12px 10px;
    text-align: center;
}

.category-name h3 {
    margin: 0;
    color: #222;
    font-size: 14px;
    font-weight: 600;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}


/* Shop Now */

.category-name span {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    margin-top: 5px;
    color: #777;
    font-size: 11px;
    font-weight: 500;
    transition: all .2s ease;
}

.category-card:hover .category-name span {
    color: #222;
    gap: 8px;
}


/* =====================================================
   LARGE TABLET
===================================================== */

@media (max-width: 1199.98px) {

    .category-grid {
        grid-template-columns: repeat(5, 1fr);
    }

}


/* =====================================================
   TABLET
===================================================== */

@media (max-width: 991.98px) {

    .shop-category-section {
        padding: 45px 0;
    }

    .category-grid {
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
    }

    .category-section-header h2 {
        font-size: 24px;
    }

}


/* =====================================================
   MOBILE
===================================================== */

@media (max-width: 767.98px) {

    .shop-category-section {
        padding: 35px 0;
    }

    .category-section-header {
        align-items: center;
        margin-bottom: 20px;
    }

    .category-section-header h2 {
        font-size: 21px;
    }

    .category-subtitle {
        font-size: 10px;
    }

    .category-view-all {
        font-size: 11px;
    }

    .category-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }

    .category-name {
        padding: 10px 6px 12px;
    }

    .category-name h3 {
        font-size: 12px;
    }

    .category-name span {
        font-size: 9px;
    }

}


/* =====================================================
   SMALL MOBILE
===================================================== */

@media (max-width: 480px) {

    .category-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .category-section-header h2 {
        font-size: 19px;
    }

    .category-name h3 {
        font-size: 13px;
    }

}

</style>

<style>
    .banner-area {
        width: 100%;
        padding: 0px 0;
        background: #fff;
    }

    .banner-slider {
        width: 100%;
    }

    .banner-slide {
        width: 100%;
        overflow: hidden;
        border-radius: 0px;
    }

    .banner-image {
        display: block;
        width: 100%;
        height: auto;
        max-height: 500px;
        object-fit: cover;
        border-radius: 0px;
    }

    /* Mobile */
    @media (max-width: 767.98px) {

        .banner-area {
            padding: 10px 0;
        }

        .banner-slide {
            border-radius: 0px;
        }

        .banner-image {
            min-height: 160px;
            object-fit: cover;
            border-radius: 0px;
        }

    }
</style>
<section class="banner-area animate__animated animate__fadeIn">
    <div class="container banner-slider" style="padding: 0px;">

        @foreach ($banners as $banner)
            <div class="banner-slide">

                <img src="{{ Storage::url(optional($banner->translation)->image_url ?? 'default.jpg') }}"
                    class="banner-image" alt="{{ $banner->translation ? $banner->translation->title : $banner->title }}">

            </div>
        @endforeach

    </div>
</section>

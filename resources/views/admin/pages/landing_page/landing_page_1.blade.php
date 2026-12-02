
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $product->translation->name ?? $product->name }} | Mukta Mart</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --brand-brown: #4A2511;
            --brand-brown-dark: #2E1508;
            --brand-amber: #D97706;
            --brand-gold: #F59E0B;
            --brand-cream: #FFFBEB;
            --brand-green: #15803D;
        }

        body {
            font-family: 'Hind Siliguri', sans-serif;
            background: var(--brand-cream);
            color: #291D16;
            overflow-x: hidden;
        }

        .top-bar {
            background: linear-gradient(90deg, #2E1508, #4A2511, #2E1508);
            color: #FEF3C7;
            font-weight: 600;
            z-index: 1030;
        }

        .muktamart-logo img {
            width: 105px;
            max-height: 50px;
            object-fit: contain;
        }

        .brand-header {
            background: #fff;
            border-bottom: 2px solid #FDE68A;
            box-shadow: 0 4px 12px rgba(74,37,17,.06);
        }

        .teacher-badge {
            background: #DCFCE7;
            color: var(--brand-green);
            border: 1px solid #86EFAC;
            font-size: .85rem;
            padding: 4px 12px;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .hero-section {
            background: radial-gradient(circle at top right, #FEF3C7, #FFFBEB 60%, #FDE68A);
            border-bottom: 3px dashed var(--brand-gold);
            padding: 3rem 0;
        }

        .hero-title {
            color: var(--brand-brown);
            font-weight: 700;
            line-height: 1.3;
        }

        .price-banner {
            background: white;
            border: 2px solid var(--brand-amber);
            border-radius: 16px;
            padding: 1rem 1.5rem;
            box-shadow: 0 10px 25px rgba(217,119,6,.12);
        }

        .old-price {
            text-decoration: line-through;
            color: #9CA3AF;
            font-size: 1.2rem;
        }

        .new-price {
            color: #DC2626;
            font-size: 2rem;
            font-weight: 700;
        }

        .free-delivery-pill {
            background: var(--brand-green);
            color: white;
            padding: 6px 16px;
            border-radius: 50px;
            display: inline-block;
            font-weight: 600;
        }

        .countdown-wrapper {
            background: var(--brand-brown);
            color: white;
            border-radius: 16px;
            padding: 1.2rem;
            border: 2px solid var(--brand-gold);
        }

        .timer-box {
            background: white;
            color: var(--brand-brown);
            border-radius: 10px;
            padding: 8px 10px;
            min-width: 60px;
        }

        .timer-num {
            font-size: 1.5rem;
            font-weight: 700;
            color: #DC2626;
        }

        .timer-label {
            font-size: .8rem;
            font-weight: 600;
        }

        .btn-cta-order {
            background: linear-gradient(135deg, #16A34A, #15803D);
            color: white;
            font-weight: 700;
            font-size: 1.15rem;
            padding: 13px 28px;
            border-radius: 50px;
            border: 2px solid #BBF7D0;
            box-shadow: 0 8px 20px rgba(21,128,61,.3);
            transition: .25s;
        }

        .btn-cta-order:hover {
            background: #14532D;
            color: white;
            transform: translateY(-2px);
        }

        .section-heading {
            color: var(--brand-brown);
            font-weight: 700;
            position: relative;
            display: inline-block;
            padding-bottom: 10px;
        }

        .section-heading:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--brand-amber);
            border-radius: 4px;
        }

        .combo-card {
            background: white;
            border: 1px solid #FDE68A;
            border-radius: 16px;
            padding: 1.5rem;
            height: 100%;
            transition: .25s;
        }

        .combo-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(74,37,17,.1);
        }

        .item-number-badge {
            background: var(--brand-brown);
            color: #FDE68A;
            padding: 4px 14px;
            border-radius: 50px;
            font-weight: 700;
        }

        .weight-badge {
            background: #FEF3C7;
            color: #92400E;
            padding: 4px 12px;
            border-radius: 8px;
            font-weight: 700;
        }

        .story-section {
            background: white;
            border-top: 2px solid #FDE68A;
            border-bottom: 2px solid #FDE68A;
        }

        .trust-box, .review-card {
            background: var(--brand-cream);
            border: 1px solid #FDE68A;
            border-radius: 14px;
            padding: 1.25rem;
            height: 100%;
        }

        .checkout-section {
            background: linear-gradient(180deg, #FFFBEB, #FEF3C7);
        }

        .checkout-container {
            background: white;
            border: 2px solid var(--brand-amber);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(74,37,17,.1);
            overflow: hidden;
        }

        .checkout-header {
            background: var(--brand-brown);
            color: white;
            padding: 1.25rem;
        }

        .package-option {
            border: 2px solid #E5E7EB;
            border-radius: 12px;
            padding: 1rem;
            cursor: pointer;
            transition: .2s;
            background: #FAFAFA;
            height: 100%;
        }

        .package-option.active {
            border-color: var(--brand-green);
            background: #F0FDF4;
            box-shadow: 0 4px 12px rgba(21,128,61,.12);
        }

        .qty-btn {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: 1px solid #D1D5DB;
            background: white;
            font-weight: 700;
            cursor: pointer;
        }

        .qty-btn:hover {
            background: #FEF3C7;
            border-color: var(--brand-amber);
        }

        .form-control, .form-select {
            border-radius: 10px;
            padding: .7rem 1rem;
            border: 1.5px solid #D1D5DB;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--brand-amber);
            box-shadow: 0 0 0 .2rem rgba(217,119,6,.2);
        }

        .cod-box {
            background: #F0FDF4;
            border: 1.5px dashed var(--brand-green);
            border-radius: 12px;
            padding: 1rem;
        }

        .whatsapp-float {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #25D366;
            color: white;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            box-shadow: 0 6px 16px rgba(37,211,102,.4);
            z-index: 1040;
            text-decoration: none;
        }

        @media(max-width: 576px) {
            .hero-title { font-size: 2rem; }
            .new-price { font-size: 1.6rem; }
            .btn-cta-order { width: 100%; }
        }
    </style>
</head>

<body>

    {{-- Top Announcement Bar --}}
    <div class="top-bar py-2 text-center sticky-top">
        <div class="container">
            🚚 সারাদেশে হোম ডেলিভারি | অগ্রিম পেমেন্ট লাগবে না — পণ্য হাতে পেয়ে টাকা পরিশোধ করুন
        </div>
    </div>

    {{-- Brand Header --}}
    <header class="brand-header py-3">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">

                <div class="d-flex align-items-center gap-3">
                    {{-- <div class="rounded-circle d-flex align-items-center justify-content-center shadow-sm"
                         style="width:52px;height:52px;background:linear-gradient(135deg,#4A2511,#92400E);color:#FDE68A;font-size:1.5rem;"> --}}
                    <div class="muktamart-logo">                        
                        <img src="{{ Storage::url(siteSetting()->logo) }}" alt="">
                    </div>

                    <div>
                        {{-- <h1 class="h4 mb-1 fw-bold" style="color:var(--brand-brown);">
                            Mukta Mart
                        </h1> --}}
                        <span class="teacher-badge">
                            <i class="bi bi-patch-check-fill"></i>
                            আপনাদের বিশ্বস্ত প্রতিষ্ঠান
                        </span>
                    </div>
                </div>

                <a href="#checkout"
                   class="btn btn-success fw-bold rounded-pill px-4 py-2 scroll-to-checkout">
                    <i class="bi bi-cart-check-fill me-1"></i>
                    অর্ডার করুন
                </a>
            </div>
        </div>
    </header>

    {{-- Hero Section --}}
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center g-4">

                <div class="col-lg-7 text-center text-lg-start">

                    <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill mb-3 fs-6">
                        🌴 সরাসরি গাছিদের তৈরি
                    </span>

                    <h2 class="display-5 hero-title mb-3">
                        {{ $product->translation->name ?? $product->name }}
                    </h2>

                    <p class="lead text-muted fw-medium mb-4">
                        একই প্যাকেজে পাচ্ছেন শীতের সেরা স্বাদের খাঁটি খেজুরের গুড়।
                        পিঠা-পুলি, পায়েস কিংবা সকালের নাস্তায় আনুন গ্রামবাংলার আসল স্বাদ!
                    </p>

                    @php
                        $primaryVariant = $product->primaryVariant ?? $product->variants->first();
                        $heroPrice = $primaryVariant
                            ? $primaryVariant->price - ($primaryVariant->discount_price ?? 0)
                            : 0;
                    @endphp

                    <div class="price-banner d-inline-block w-100 mb-4">
                        <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-between gap-3">

                            <div>
                                @if($primaryVariant && $primaryVariant->discount_price > 0)
                                    <div class="text-muted fw-semibold small">
                                        রেগুলার মূল্য:
                                        <span class="old-price">
                                            {{ number_format($primaryVariant->price, 0) }} টাকা
                                        </span>
                                    </div>
                                @endif

                                <div class="new-price">
                                    মাত্র {{ number_format($heroPrice, 0) }}/- টাকা
                                </div>
                            </div>

                            <div class="text-center text-lg-end">
                                <span class="free-delivery-pill">
                                    🚚 সারা দেশে ফ্রী ডেলিভারি
                                </span>

                                <div class="small fw-bold text-success mt-1">
                                    <i class="bi bi-shield-check"></i>
                                    এক টাকাও অগ্রিম লাগবে না
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- Countdown --}}
                    <div class="countdown-wrapper mb-4 text-center">
                        <div class="fw-bold mb-2 text-warning fs-5">
                            🔥 অফার সীমিত সময়ের জন্য 🔥
                        </div>

                        <div class="d-flex justify-content-center gap-2" id="countdown-timer">
                            <div class="timer-box">
                                <div class="timer-num" id="days">01</div>
                                <div class="timer-label">দিন</div>
                            </div>
                            <div class="timer-box">
                                <div class="timer-num" id="hours">14</div>
                                <div class="timer-label">ঘণ্টা</div>
                            </div>
                            <div class="timer-box">
                                <div class="timer-num" id="minutes">45</div>
                                <div class="timer-label">মিনিট</div>
                            </div>
                            <div class="timer-box">
                                <div class="timer-num" id="seconds">30</div>
                                <div class="timer-label">সেকেন্ড</div>
                            </div>
                        </div>
                    </div>

                    <a href="#checkout" class="btn btn-cta-order scroll-to-checkout">
                        অর্ডার করতে ক্লিক করুন
                        <i class="bi bi-arrow-down-circle-fill ms-2"></i>
                    </a>

                </div>

                {{-- Product Showcase --}}
                <div class="col-lg-5">
                    <div class="card border-0 rounded-4 shadow-lg overflow-hidden"
                         style="background:#FFFBEB;border:3px solid #D97706!important;">

                        <div class="p-3 text-center text-white fw-bold"
                             style="background:var(--brand-brown);">
                            🎁 স্পেশাল ৫-ইন-১ কম্বো প্যাক
                        </div>

                        <div class="p-4 text-center">

                            @if($product->thumbnail)
                                <img src="{{ Storage::url($product->thumbnail->image_url) }}"
                                     alt="{{ $product->translation->name ?? $product->name }}"
                                     class="img-fluid rounded-3"
                                     style="max-height:350px;object-fit:contain;">
                            @else
                                <div class="py-5 bg-white rounded-3">
                                    <i class="bi bi-box-seam display-1 text-warning"></i>
                                    <h5 class="mt-3">খেজুর গুড় কম্বো</h5>
                                </div>
                            @endif

                            <div class="mt-3 d-flex justify-content-around text-center border-top pt-3">
                                <div>
                                    <div class="fw-bold text-success fs-5">৫ আইটেম</div>
                                    <small class="text-muted">ভিন্ন স্বাদের গুড়</small>
                                </div>
                                <div class="border-start"></div>
                                <div>
                                    <div class="fw-bold text-danger fs-5">০% চিনি</div>
                                    <small class="text-muted">আপনার পণ্যের বৈশিষ্ট্য অনুযায়ী</small>
                                </div>
                                <div class="border-start"></div>
                                <div>
                                    <div class="fw-bold text-success fs-5">ফ্রী শিপিং</div>
                                    <small class="text-muted">হোম ডেলিভারি</small>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- Product Details --}}
    <section class="py-5">
        <div class="container">

            <div class="text-center mb-5">
                <h2 class="section-heading h1">
                    কম্বো প্যাকেজে যে ৫ ধরনের গুড় থাকছে
                </h2>
                <p class="text-muted mt-2 fs-5">
                    প্রতিটি গুড় আলাদা ফুড-গ্রেড প্যাকেজিংয়ে পাঠানো হয়
                </p>
            </div>

            <div class="row g-4 justify-content-center">

                @php
                    $items = [
                        [
                            'title' => '🍯 খাঁটি পাটালি গুড়',
                            'description' => 'ভোরের টাটকা খেজুরের রস জ্বাল দিয়ে তৈরি নরম ও রসালো পাটালি।',
                            'usage' => 'পিঠা ও পুলি তৈরির জন্য উপযোগী'
                        ],
                        [
                            'title' => '🏺 ঘন ঝোলা / তরল গুড়',
                            'description' => 'মধুর মতো ঘন এবং সোনালি রঙের তরল খেজুর গুড়।',
                            'usage' => 'রুটি, পরোটা ও চিতই পিঠার সাথে'
                        ],
                        [
                            'title' => '🌿 স্পেশাল নলেন গুড়',
                            'description' => 'শীতের বিশেষ স্বাদের সুগন্ধি নলেন গুড়।',
                            'usage' => 'পায়েস ও মিষ্টান্ন তৈরিতে'
                        ],
                        [
                            'title' => '✨ দানাদার গুড়',
                            'description' => 'প্রাকৃতিকভাবে দানা বাঁধা খেজুর গুড়।',
                            'usage' => 'সরাসরি খাওয়ার জন্য'
                        ],
                        [
                            'title' => '🥥 নারকেল ও তিলের পাটালি',
                            'description' => 'খেজুর গুড়ের সাথে নারকেল ও ভাজা তিলের সংমিশ্রণ।',
                            'usage' => 'সরাসরি স্ন্যাকস হিসেবে'
                        ],
                    ];
                @endphp

                @foreach($items as $index => $item)
                    <div class="col-md-6 col-lg-4">
                        <div class="combo-card">

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="item-number-badge">
                                    আইটেম ০{{ $index + 1 }}
                                </span>
                                <span class="weight-badge">ওজন: ৫০০ গ্রাম</span>
                            </div>

                            <h4 class="fw-bold mb-2" style="color:var(--brand-brown);">
                                {{ $item['title'] }}
                            </h4>

                            <p class="text-muted mb-3">
                                {{ $item['description'] }}
                            </p>

                            <div class="small fw-semibold text-success">
                                <i class="bi bi-check-circle-fill me-1"></i>
                                {{ $item['usage'] }}
                            </div>

                        </div>
                    </div>
                @endforeach

            </div>

            <div class="text-center mt-5">
                <a href="#checkout" class="btn btn-cta-order scroll-to-checkout">
                    এখনই কম্বোটি অর্ডার করুন
                </a>
            </div>

        </div>
    </section>

    {{-- Trust Section --}}
    <section class="story-section py-5">
        <div class="container">

            <div class="row align-items-center g-4 mb-5">

                <div class="col-lg-6">
                    <span class="badge bg-success-subtle text-success fw-bold px-3 py-2 rounded-pill mb-2">
                        আমাদের অঙ্গীকার ও সততা
                    </span>

                    <h2 class="fw-bold mb-3" style="color:var(--brand-brown);">
                        আমাদের গল্প: গ্রাম থেকে আপনার টেবিলে খাঁটি খেজুর গুড়
                    </h2>

                    <p class="text-secondary fs-5" style="line-height:1.7;">
                        ভালো মানের খেজুর গুড় সংগ্রহ এবং যত্নসহকারে প্যাকেজিং করে
                        আপনার ঘরে পৌঁছে দেওয়াই আমাদের লক্ষ্য।
                    </p>

                    <p class="text-secondary" style="line-height:1.7;">
                        প্রতিটি অর্ডার যাচাই করে পাঠানো হয়। পণ্য হাতে পাওয়ার পর
                        ডেলিভারিম্যানের কাছে মূল্য পরিশোধ করতে পারবেন।
                    </p>
                </div>

                <div class="col-lg-6">
                    <div class="row g-3">

                        <div class="col-sm-6">
                            <div class="trust-box">
                                <h5 class="fw-bold">🚫 মানসম্মত পণ্য</h5>
                                <p class="small text-muted mb-0">
                                    পণ্যের মান বজায় রাখার সর্বোচ্চ চেষ্টা করা হয়।
                                </p>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="trust-box">
                                <h5 class="fw-bold">📦 যত্নসহকারে প্যাকেজিং</h5>
                                <p class="small text-muted mb-0">
                                    নিরাপদ প্যাকেজিংয়ের মাধ্যমে পণ্য পাঠানো হয়।
                                </p>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="trust-box">
                                <h5 class="fw-bold">💵 ক্যাশ অন ডেলিভারি</h5>
                                <p class="small text-muted mb-0">
                                    পণ্য হাতে পেয়ে মূল্য পরিশোধ করুন।
                                </p>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="trust-box">
                                <h5 class="fw-bold">🚚 হোম ডেলিভারি</h5>
                                <p class="small text-muted mb-0">
                                    আপনার ঠিকানায় পণ্য পৌঁছে দেওয়া হবে।
                                </p>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

            {{-- Reviews --}}
            <div class="text-center mb-4">
                <h3 class="fw-bold" style="color:var(--brand-brown);">
                    সম্মানিত ক্রেতাদের মতামত
                </h3>
            </div>

            <div class="row g-3">

                <div class="col-md-4">
                    <div class="review-card">
                        <div class="text-warning mb-2">★★★★★</div>
                        <p class="fst-italic">
                            "আলহামদুলিল্লাহ, পণ্য ভালো পেয়েছি। প্যাকেজিংও সুন্দর ছিল।"
                        </p>
                        <div class="fw-bold">— একজন সম্মানিত ক্রেতা</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="review-card">
                        <div class="text-warning mb-2">★★★★★</div>
                        <p class="fst-italic">
                            "৫ রকমের গুড় একসাথে পাওয়ায় দারুণ সুবিধা হয়েছে।"
                        </p>
                        <div class="fw-bold">— একজন সম্মানিত ক্রেতা</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="review-card">
                        <div class="text-warning mb-2">★★★★★</div>
                        <p class="fst-italic">
                            "অগ্রিম টাকা ছাড়াই অর্ডার করেছিলাম। ভালো সার্ভিস পেয়েছি।"
                        </p>
                        <div class="fw-bold">— একজন সম্মানিত ক্রেতা</div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- Single Product Checkout --}}
    <section id="checkout" class="checkout-section py-5">
        <div class="container">

            <div class="row justify-content-center">
                <div class="col-lg-10">

                    <div class="checkout-container">

                        <div class="checkout-header text-center">
                            <h2 class="h3 fw-bold mb-1">
                                অর্ডারটি সম্পন্ন করতে নিচের ফর্মটি পূরণ করুন
                            </h2>
                            <p class="mb-0 text-warning">
                                কোনো অগ্রিম পেমেন্ট লাগবে না — ক্যাশ অন ডেলিভারি
                            </p>
                        </div>

                        <div class="p-3 p-md-5">

                            {{-- Laravel Validation Errors --}}
                            @if($errors->any())
                                <div class="alert alert-danger">
                                    <strong>অর্ডার সম্পন্ন করা যায়নি!</strong>
                                    <ul class="mb-0 mt-2">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if(session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <form id="orderForm"
                                  action="{{ route('landing.checkout.store', $product->slug) }}"
                                  method="POST"
                                  novalidate>

                                @csrf

                                {{-- Package Selection --}}
                                <div class="mb-4">

                                    <h5 class="fw-bold mb-3" style="color:var(--brand-brown);">
                                        ১. আপনার পছন্দের প্যাকেজটি সিলেক্ট করুন:
                                    </h5>

                                    <div class="row g-3">

                                        @forelse($product->variants as $key => $variant)

                                            @php
                                                $finalPrice = $variant->price - ($variant->discount_price ?? 0);
                                                $variantName = $variant->variant_name ?? $variant->name ?? 'কম্বো প্যাকেজ';
                                            @endphp

                                            <div class="col-md-6">

                                                <label class="package-option d-block {{ $key === 0 ? 'active' : '' }}">

                                                    <div class="d-flex align-items-start gap-2">

                                                        <input
                                                            class="form-check-input mt-1 pkg-radio"
                                                            type="radio"
                                                            name="variant_id"
                                                            value="{{ $variant->id }}"
                                                            data-price="{{ $finalPrice }}"
                                                            data-name="{{ $variantName }}"
                                                            {{ old('variant_id', $key === 0 ? $variant->id : null) == $variant->id ? 'checked' : '' }}
                                                            required
                                                        >

                                                        <div class="w-100">

                                                            <div class="fw-bold" style="color:var(--brand-brown);">
                                                                {{ $variantName }}
                                                            </div>

                                                            <div class="small text-muted">
                                                                {{ $variant->variant_name ?? 'পাটালি + ঝোলা + নলেন + দানা + নারকেল পাটালি' }}
                                                            </div>

                                                            <div class="mt-2 d-flex justify-content-between align-items-center">

                                                                <span class="fw-bold text-danger fs-5">
                                                                    {{ number_format($finalPrice, 0) }}/- টাকা
                                                                </span>

                                                                <span class="badge bg-success">
                                                                    ফ্রী ডেলিভারি
                                                                </span>

                                                            </div>

                                                        </div>

                                                    </div>

                                                </label>

                                            </div>

                                        @empty

                                            <div class="col-12">
                                                <div class="alert alert-warning">
                                                    এই পণ্যের কোনো প্যাকেজ পাওয়া যায়নি।
                                                </div>
                                            </div>

                                        @endforelse

                                    </div>

                                    @error('variant_id')
                                        <div class="text-danger small mt-2">{{ $message }}</div>
                                    @enderror

                                </div>

                                <hr class="my-4">

                                <div class="row g-4">

                                    {{-- Customer Information --}}
                                    <div class="col-lg-6">

                                        <h5 class="fw-bold mb-3" style="color:var(--brand-brown);">
                                            ২. ডেলিভারি ঠিকানা দিন
                                        </h5>

                                        {{-- Name --}}
                                        <div class="mb-3">

                                            <label for="customerName" class="form-label fw-semibold">
                                                আপনার নাম <span class="text-danger">*</span>
                                            </label>

                                            <input
                                                type="text"
                                                class="form-control @error('name') is-invalid @enderror"
                                                id="customerName"
                                                name="name"
                                                value="{{ old('name') }}"
                                                placeholder="সম্পূর্ণ নাম লিখুন"
                                                minlength="2"
                                                maxlength="255"
                                                required
                                            >

                                            <div class="invalid-feedback">
                                                অনুগ্রহ করে আপনার নাম লিখুন।
                                            </div>

                                            @error('name')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror

                                        </div>

                                        {{-- Phone --}}
                                        <div class="mb-3">

                                            <label for="customerPhone" class="form-label fw-semibold">
                                                মোবাইল নম্বর (১১ ডিজিট)
                                                <span class="text-danger">*</span>
                                            </label>

                                            <input
                                                type="tel"
                                                class="form-control @error('phone') is-invalid @enderror"
                                                id="customerPhone"
                                                name="phone"
                                                value="{{ old('phone') }}"
                                                placeholder="যেমন: 017XXXXXXXX"
                                                maxlength="11"
                                                pattern="01[3-9][0-9]{8}"
                                                required
                                            >

                                            <div class="invalid-feedback">
                                                সঠিক ১১ ডিজিটের মোবাইল নম্বর দিন।
                                            </div>

                                            @error('phone')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror

                                        </div>

                                        {{-- District --}}
                                        <div class="mb-3">

                                            <label for="customerDistrict" class="form-label fw-semibold">
                                                জেলা সিলেক্ট করুন
                                                <span class="text-danger">*</span>
                                            </label>

                                            @php
                                                $districts = [
                                                    'ঢাকা','চট্টগ্রাম','রাজশাহী','সিলেট',
                                                    'খুলনা','বরিশাল','রংপুর','ময়মনসিংহ',
                                                    'গাজীপুর','নারায়ণগঞ্জ','কুমিল্লা','বগুড়া',
                                                    'ফরিদপুর','যশোর','কুষ্টিয়া','পাবনা',
                                                    'নোয়াখালী','ফেনী','লক্ষ্মীপুর','চাঁদপুর',
                                                    'ব্রাহ্মণবাড়িয়া','কক্সবাজার','বান্দরবান',
                                                    'রাঙামাটি','খাগড়াছড়ি','দিনাজপুর','ঠাকুরগাঁও',
                                                    'পঞ্চগড়','নীলফামারী','লালমনিরহাট','কুড়িগ্রাম',
                                                    'গাইবান্ধা','জামালপুর','শেরপুর','নেত্রকোণা',
                                                    'টাঙ্গাইল','মানিকগঞ্জ','মুন্সিগঞ্জ','নরসিংদী',
                                                    'মাদারীপুর','শরীয়তপুর','গোপালগঞ্জ','রাজবাড়ী',
                                                    'ঝিনাইদহ','মাগুরা','নড়াইল','সাতক্ষীরা',
                                                    'বাগেরহাট','চুয়াডাঙ্গা','মেহেরপুর','মৌলভীবাজার',
                                                    'হবিগঞ্জ','সুনামগঞ্জ','ভোলা','পটুয়াখালী',
                                                    'পিরোজপুর','বরগুনা','ঝালকাঠি','অন্যান্য জেলা'
                                                ];
                                            @endphp

                                            <select
                                                class="form-select @error('district') is-invalid @enderror"
                                                id="customerDistrict"
                                                name="district"
                                                required>

                                                <option value="">-- আপনার জেলা নির্বাচন করুন --</option>

                                                @foreach($districts as $district)
                                                    <option value="{{ $district }}"
                                                        {{ old('district') == $district ? 'selected' : '' }}>
                                                        {{ $district }}
                                                    </option>
                                                @endforeach

                                            </select>

                                            <div class="invalid-feedback">
                                                অনুগ্রহ করে আপনার জেলা সিলেক্ট করুন।
                                            </div>

                                            @error('district')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror

                                        </div>

                                        {{-- Address --}}
                                        <div class="mb-3">

                                            <label for="customerAddress" class="form-label fw-semibold">
                                                সম্পূর্ণ ঠিকানা
                                                <span class="text-danger">*</span>
                                            </label>

                                            <textarea
                                                class="form-control @error('address') is-invalid @enderror"
                                                id="customerAddress"
                                                name="address"
                                                rows="3"
                                                placeholder="বাসা নং, রোড নং, এলাকা/গ্রাম, থানা লিখুন..."
                                                minlength="5"
                                                maxlength="1000"
                                                required>{{ old('address') }}</textarea>

                                            <div class="invalid-feedback">
                                                অনুগ্রহ করে বিস্তারিত ঠিকানা লিখুন।
                                            </div>

                                            @error('address')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror

                                        </div>

                                        {{-- Note --}}
                                        <div class="mb-3">

                                            <label for="orderNote" class="form-label fw-semibold">
                                                অর্ডার নোট (ঐচ্ছিক)
                                            </label>

                                            <input
                                                type="text"
                                                class="form-control"
                                                id="orderNote"
                                                name="note"
                                                value="{{ old('note') }}"
                                                maxlength="500"
                                                placeholder="বিশেষ কোনো নির্দেশনা থাকলে লিখুন..."
                                            >

                                        </div>

                                    </div>

                                    {{-- Order Summary --}}
                                    <div class="col-lg-6">

                                        <h5 class="fw-bold mb-3" style="color:var(--brand-brown);">
                                            ৩. আপনার অর্ডারের বিবরণ
                                        </h5>

                                        <div class="border rounded-4 p-3 p-sm-4 bg-light">

                                            <div class="d-flex justify-content-between fw-bold border-bottom pb-2 mb-3">
                                                <span>পণ্য</span>
                                                <span>মূল্য</span>
                                            </div>

                                            {{-- Selected Product --}}
                                            <div class="d-flex justify-content-between align-items-center mb-3">

                                                <div class="pe-2">

                                                    <div class="fw-bold text-dark" id="summaryPkgName">
                                                        {{ $primaryVariant->variant_name ?? $primaryVariant->name ?? 'কম্বো প্যাকেজ' }}
                                                    </div>

                                                    <div class="d-flex align-items-center gap-2 mt-2">

                                                        <span class="small text-muted fw-semibold">
                                                            পরিমাণ:
                                                        </span>

                                                        <button type="button" class="qty-btn" id="qtyMinus">
                                                            -
                                                        </button>

                                                        <span class="fw-bold px-2" id="qtyDisplay">
                                                            1
                                                        </span>

                                                        <button type="button" class="qty-btn" id="qtyPlus">
                                                            +
                                                        </button>

                                                    </div>

                                                </div>

                                                <div class="fw-bold fs-5 text-dark" id="summarySubtotal">
                                                    {{ number_format($heroPrice, 0) }}৳
                                                </div>

                                            </div>

                                            {{-- Hidden Quantity --}}
                                            <input
                                                type="hidden"
                                                name="quantity"
                                                id="orderQuantity"
                                                value="1"
                                            >

                                            <hr>

                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="text-muted fw-semibold">সাবটোটাল:</span>
                                                <span class="fw-bold" id="tableSubtotal">
                                                    {{ number_format($heroPrice, 0) }}৳
                                                </span>
                                            </div>

                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="text-muted fw-semibold">ডেলিভারি চার্জ:</span>
                                                <span class="badge bg-success fs-6">
                                                    ফ্রী (০৳)
                                                </span>
                                            </div>

                                            <hr>

                                            <div class="d-flex justify-content-between align-items-center mb-4">

                                                <span class="h5 fw-bold mb-0" style="color:var(--brand-brown);">
                                                    সর্বমোট বিল:
                                                </span>

                                                <span class="h4 fw-bold text-danger mb-0" id="grandTotal">
                                                    {{ number_format($heroPrice, 0) }}৳
                                                </span>

                                            </div>

                                            {{-- COD --}}
                                            <div class="cod-box mb-4">

                                                <div class="form-check">

                                                    <input
                                                        class="form-check-input"
                                                        type="radio"
                                                        name="payment_method"
                                                        id="codRadio"
                                                        value="cod"
                                                        checked
                                                        disabled
                                                    >

                                                    <label class="form-check-label fw-bold text-success" for="codRadio">
                                                        💵 ক্যাশ অন ডেলিভারি (Cash on Delivery)
                                                    </label>

                                                </div>

                                                <p class="small text-dark mb-0 mt-1 ps-4">
                                                    পণ্য হাতে পেয়ে, চেক করে ডেলিভারিম্যানের কাছে টাকা পরিশোধ করবেন।
                                                </p>

                                            </div>

                                            {{-- Submit --}}
                                            <button type="submit"
                                                    id="submitOrderBtn"
                                                    class="btn btn-cta-order w-100 py-3 fs-5">

                                                <i class="bi bi-lock-fill me-1"></i>
                                                অর্ডার কনফার্ম করুন
                                                (<span id="btnTotalPrice">{{ number_format($heroPrice, 0) }}৳</span>)

                                            </button>

                                            <p class="text-center text-muted small mt-3 mb-0">
                                                <i class="bi bi-shield-check text-success"></i>
                                                আপনার তথ্য নিরাপদে সংরক্ষণ করা হবে।
                                            </p>

                                        </div>

                                    </div>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>
            </div>

        </div>
    </section>

    {{-- Footer --}}
    <footer class="py-4 text-white" style="background:var(--brand-brown-dark);">
        <div class="container text-center">

            <h4 class="fw-bold text-warning mb-2">Mukta Mart</h4>

            <p class="small text-light mb-3">
                আপনাদের বিশ্বস্ত ই-কমার্স প্রতিষ্ঠান
            </p>

            <div class="d-flex flex-wrap justify-content-center gap-3 mb-3">

                <a href="tel:+8801700000000"
                   class="btn btn-outline-warning btn-sm rounded-pill px-3">
                    <i class="bi bi-telephone-fill me-1"></i>
                    হটলাইন: ০১৭০০-০০০০০০
                </a>

                <a href="https://wa.me/8801700000000"
                   target="_blank"
                   class="btn btn-success btn-sm rounded-pill px-3">
                    <i class="bi bi-whatsapp me-1"></i>
                    হোয়াটসঅ্যাপে মেসেজ দিন
                </a>

            </div>

            <div class="border-top border-secondary pt-3 small text-secondary">
                &copy; {{ date('Y') }} Mukta Mart — সর্বস্বত্ব সংরক্ষিত।
            </div>

        </div>
    </footer>

    {{-- WhatsApp Floating Button --}}
    <a href="https://wa.me/8801700000000"
       target="_blank"
       class="whatsapp-float"
       title="WhatsApp-এ যোগাযোগ করুন">

        <i class="bi bi-whatsapp"></i>

    </a>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function () {

            // Bengali Digit Converter
            function toBengaliDigits(number) {
                const digits = ['০','১','২','৩','৪','৫','৬','৭','৮','৯'];

                return String(number).replace(/\d/g, digit => digits[digit]);
            }

            // Smooth Scrolling
            $('.scroll-to-checkout').on('click', function (e) {
                e.preventDefault();

                $('html, body').animate({
                    scrollTop: $('#checkout').offset().top - 45
                }, 600);
            });

            // Countdown Timer
            let totalSeconds = (1 * 86400) + (14 * 3600) + (45 * 60) + 30;

            function updateCountdown() {

                if (totalSeconds <= 0) {
                    totalSeconds = 86400;
                }

                const days = Math.floor(totalSeconds / 86400);
                const hours = Math.floor((totalSeconds % 86400) / 3600);
                const minutes = Math.floor((totalSeconds % 3600) / 60);
                const seconds = totalSeconds % 60;

                $('#days').text(toBengaliDigits(String(days).padStart(2, '0')));
                $('#hours').text(toBengaliDigits(String(hours).padStart(2, '0')));
                $('#minutes').text(toBengaliDigits(String(minutes).padStart(2, '0')));
                $('#seconds').text(toBengaliDigits(String(seconds).padStart(2, '0')));

                totalSeconds--;
            }

            updateCountdown();
            setInterval(updateCountdown, 1000);

            // Checkout Pricing
            let selectedPackage = $('.pkg-radio:checked');

            let unitPrice = selectedPackage.length
                ? parseFloat(selectedPackage.data('price'))
                : 0;

            let packageName = selectedPackage.length
                ? selectedPackage.data('name')
                : 'কম্বো প্যাকেজ';

            let quantity = 1;

            function updateOrderSummary() {

                const total = unitPrice * quantity;
                const formattedTotal = toBengaliDigits(total.toFixed(0)) + '৳';

                $('#summaryPkgName').text(packageName);
                $('#qtyDisplay').text(toBengaliDigits(quantity));
                $('#orderQuantity').val(quantity);

                $('#summarySubtotal').text(formattedTotal);
                $('#tableSubtotal').text(formattedTotal);
                $('#grandTotal').text(formattedTotal);
                $('#btnTotalPrice').text(formattedTotal);
            }

            // Package Selection
            $('.pkg-radio').on('change', function () {

                const selected = $(this);

                $('.package-option').removeClass('active');

                selected.closest('.package-option').addClass('active');

                unitPrice = parseFloat(selected.data('price'));
                packageName = selected.data('name');

                updateOrderSummary();
            });

            // Package Card Click
            $('.package-option').on('click', function (e) {

                if (!$(e.target).is('input')) {
                    $(this).find('.pkg-radio').prop('checked', true).trigger('change');
                }

            });

            // Quantity Plus
            $('#qtyPlus').on('click', function () {

                if (quantity < 10) {
                    quantity++;
                    updateOrderSummary();
                }

            });

            // Quantity Minus
            $('#qtyMinus').on('click', function () {

                if (quantity > 1) {
                    quantity--;
                    updateOrderSummary();
                }

            });

            // Phone Numeric Filter
            $('#customerPhone').on('input', function () {
                this.value = this.value.replace(/[^0-9]/g, '');
            });

            // Initial Summary
            updateOrderSummary();

            // Form Validation and Laravel Submission
            $('#orderForm').on('submit', function (e) {

                let isValid = true;

                const nameInput = $('#customerName');
                const phoneInput = $('#customerPhone');
                const districtInput = $('#customerDistrict');
                const addressInput = $('#customerAddress');

                // Name Validation
                if ($.trim(nameInput.val()).length < 2) {
                    nameInput.addClass('is-invalid');
                    isValid = false;
                } else {
                    nameInput.removeClass('is-invalid').addClass('is-valid');
                }

                // Bangladesh Phone Validation
                const phoneRegex = /^01[3-9]\d{8}$/;

                if (!phoneRegex.test($.trim(phoneInput.val()))) {
                    phoneInput.addClass('is-invalid');
                    isValid = false;
                } else {
                    phoneInput.removeClass('is-invalid').addClass('is-valid');
                }

                // District Validation
                if (!districtInput.val()) {
                    districtInput.addClass('is-invalid');
                    isValid = false;
                } else {
                    districtInput.removeClass('is-invalid').addClass('is-valid');
                }

                // Address Validation
                if ($.trim(addressInput.val()).length < 5) {
                    addressInput.addClass('is-invalid');
                    isValid = false;
                } else {
                    addressInput.removeClass('is-invalid').addClass('is-valid');
                }

                // Variant Validation
                if (!$('.pkg-radio:checked').length) {
                    isValid = false;
                    alert('অনুগ্রহ করে একটি প্যাকেজ নির্বাচন করুন।');
                }

                if (!isValid) {

                    e.preventDefault();

                    const firstInvalid = $('.is-invalid').first();

                    if (firstInvalid.length) {
                        $('html, body').animate({
                            scrollTop: firstInvalid.offset().top - 100
                        }, 400);
                    }

                    return false;
                }

                // Important:
                // No preventDefault here.
                // The form will submit normally to Laravel Controller.

                $('#submitOrderBtn')
                    .prop('disabled', true)
                    .html('<span class="spinner-border spinner-border-sm me-2"></span> অর্ডার প্রসেস হচ্ছে...');

            });

        });
    </script>

</body>
</html>

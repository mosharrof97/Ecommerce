<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>খাঁটি খেজুরের গুড়ের স্পেশাল কম্বো | Mukta Mart</title>

    <!-- Google Fonts: Hind Siliguri for clean & authentic Bengali typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --brand-brown: #4A2511;
            --brand-brown-dark: #2E1508;
            --brand-amber: #D97706;
            --brand-gold: #F59E0B;
            --brand-cream: #FFFBEB;
            --brand-cream-alt: #FEF3C7;
            --brand-green: #15803D;
            --brand-green-hover: #166534;
        }

        body {
            font-family: 'Hind Siliguri', sans-serif;
            background-color: var(--brand-cream);
            color: #291D16;
            overflow-x: hidden;
        }

        /* Top Announcement Bar */
        .top-bar {
            background: linear-gradient(90deg, var(--brand-brown-dark), var(--brand-brown), var(--brand-brown-dark));
            color: #FEF3C7;
            font-size: 0.95rem;
            font-weight: 600;
            letter-spacing: 0.3px;
            z-index: 1030;
        }

        /* Navbar / Brand Header */
        .brand-header {
            background-color: #ffffff;
            border-bottom: 2px solid #FDE68A;
            box-shadow: 0 4px 12px rgba(74, 37, 17, 0.06);
        }

        .teacher-badge {
            background-color: #DCFCE7;
            color: var(--brand-green);
            border: 1px solid #86EFAC;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 4px 12px;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        /* Hero Section */
        .hero-section {
            background: radial-gradient(circle at top right, #FEF3C7 0%, #FFFBEB 60%, #FDE68A 100%);
            border-bottom: 3px dashed #F59E0B;
            padding: 2.5rem 0 3.5rem 0;
        }

        .hero-title {
            color: var(--brand-brown);
            font-weight: 700;
            line-height: 1.25;
        }

        .price-banner {
            background: #ffffff;
            border: 2px solid var(--brand-amber);
            border-radius: 16px;
            padding: 1rem 1.5rem;
            box-shadow: 0 10px 25px rgba(217, 119, 6, 0.12);
        }

        .old-price {
            text-decoration: line-through;
            color: #9CA3AF;
            font-size: 1.35rem;
            font-weight: 600;
        }

        .new-price {
            color: #DC2626;
            font-size: 2.2rem;
            font-weight: 700;
        }

        .free-delivery-pill {
            background-color: var(--brand-green);
            color: #ffffff;
            font-weight: 600;
            padding: 6px 16px;
            border-radius: 50px;
            display: inline-block;
            font-size: 1rem;
            box-shadow: 0 4px 10px rgba(21, 128, 61, 0.25);
        }

        /* Countdown Timer */
        .countdown-wrapper {
            background-color: var(--brand-brown);
            color: #ffffff;
            border-radius: 16px;
            padding: 1.2rem;
            border: 2px solid var(--brand-gold);
        }

        .timer-box {
            background-color: #ffffff;
            color: var(--brand-brown);
            border-radius: 10px;
            padding: 8px 10px;
            min-width: 65px;
            box-shadow: inset 0 -3px 0 #F59E0B;
        }

        .timer-num {
            font-size: 1.6rem;
            font-weight: 700;
            line-height: 1.1;
            color: #DC2626;
        }

        .timer-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--brand-brown);
        }

        /* Pulsing CTA Button */
        .btn-cta-order {
            background: linear-gradient(135deg, #16A34A 0%, #15803D 100%);
            color: #ffffff;
            font-weight: 700;
            font-size: 1.25rem;
            padding: 14px 32px;
            border-radius: 50px;
            border: 2px solid #BBF7D0;
            box-shadow: 0 8px 20px rgba(21, 128, 61, 0.35);
            transition: all 0.25s ease;
            animation: pulseGlow 2s infinite;
        }

        .btn-cta-order:hover {
            background: linear-gradient(135deg, #15803D 0%, #14532D 100%);
            color: #ffffff;
            transform: translateY(-2px);
        }

        @keyframes pulseGlow {
            0% {
                box-shadow: 0 0 0 0 rgba(22, 163, 74, 0.5);
            }

            70% {
                box-shadow: 0 0 0 12px rgba(22, 163, 74, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(22, 163, 74, 0);
            }
        }

        /* Section Headings */
        .section-heading {
            color: var(--brand-brown);
            font-weight: 700;
            position: relative;
            display: inline-block;
            padding-bottom: 10px;
        }

        .section-heading::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background-color: var(--brand-amber);
            border-radius: 4px;
        }

        /* Combo Cards */
        .combo-card {
            background: #ffffff;
            border: 1px solid #FDE68A;
            border-radius: 16px;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            overflow: hidden;
            height: 100%;
        }

        .combo-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(74, 37, 17, 0.1);
            border-color: var(--brand-amber);
        }

        .item-number-badge {
            background-color: var(--brand-brown);
            color: #FDE68A;
            font-weight: 700;
            padding: 4px 14px;
            border-radius: 50px;
            font-size: 0.9rem;
        }

        .weight-badge {
            background-color: #FEF3C7;
            color: #92400E;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 8px;
            font-size: 0.9rem;
        }

        /* Story & Trust Section */
        .story-section {
            background-color: #ffffff;
            border-top: 2px solid #FDE68A;
            border-bottom: 2px solid #FDE68A;
        }

        .trust-box {
            background-color: var(--brand-cream);
            border-left: 5px solid var(--brand-amber);
            border-radius: 12px;
            padding: 1.25rem;
        }

        /* Review Cards */
        .review-card {
            background-color: #FFFBEB;
            border: 1px solid #FDE68A;
            border-radius: 14px;
            padding: 1.25rem;
        }

        /* Checkout Section */
        .checkout-section {
            background: linear-gradient(180deg, #FFFBEB 0%, #FEF3C7 100%);
        }

        .checkout-container {
            background: #ffffff;
            border: 2px solid var(--brand-amber);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(74, 37, 17, 0.1);
        }

        .checkout-header {
            background-color: var(--brand-brown);
            color: #ffffff;
            border-radius: 17px 17px 0 0;
            padding: 1.25rem;
        }

        /* Package Selector Cards */
        .package-option {
            border: 2px solid #E5E7EB;
            border-radius: 12px;
            padding: 1rem;
            cursor: pointer;
            transition: all 0.2s ease;
            background-color: #FAFAFA;
        }

        .package-option.active {
            border-color: var(--brand-green);
            background-color: #F0FDF4;
            box-shadow: 0 4px 12px rgba(21, 128, 61, 0.12);
        }

        .qty-btn {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: 1px solid #D1D5DB;
            background: #ffffff;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            user-select: none;
        }

        .qty-btn:hover {
            background: #FEF3C7;
            border-color: var(--brand-amber);
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            padding: 0.7rem 1rem;
            border: 1.5px solid #D1D5DB;
            font-size: 1rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--brand-amber);
            box-shadow: 0 0 0 0.2rem rgba(217, 119, 6, 0.2);
        }

        .cod-box {
            background-color: #F0FDF4;
            border: 1.5px dashed var(--brand-green);
            border-radius: 12px;
            padding: 1rem;
        }

        /* Floating WhatsApp Button */
        .whatsapp-float {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: #25D366;
            color: #ffffff;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            box-shadow: 0 6px 16px rgba(37, 211, 102, 0.4);
            z-index: 1040;
            text-decoration: none;
            transition: transform 0.2s;
        }

        .whatsapp-float:hover {
            transform: scale(1.08);
            color: #ffffff;
        }
    </style>
</head>

<body>

    <!-- 1. Top Announcement Bar -->
    <div class="top-bar py-2 text-center sticky-top">
        <div class="container">
            🚚 সারাদেশে হোম ডেলিভারি | অগ্রিম পেমেন্ট লাগবে না — পণ্য হাতে পেয়ে টাকা পরিশোধ করুন
        </div>
    </div>

    <!-- 2. Brand Header -->
    <header class="brand-header py-3">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <!-- Brand Emblem & Name -->
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center shadow-sm"
                        style="width: 52px; height: 52px; background: linear-gradient(135deg, #4A2511, #92400E); color: #FDE68A; font-size: 1.5rem;">
                        🍯

                    </div>
                    <div>
                        <h1 class="h4 mb-1 fw-bold" style="color: var(--brand-brown);">Mukta Mart</h1>
                        <span class="teacher-badge">
                            <i class="bi bi-patch-check-fill"></i> আপনাদের বিশ্বস্ত প্রতিষ্ঠান
                        </span>
                    </div>
                </div>

                <!-- Header Quick Order CTA -->
                <div>
                    <a href="#checkout"
                        class="btn btn-success fw-bold rounded-pill px-4 py-2 scroll-to-checkout shadow-sm">
                        <i class="bi bi-cart-check-fill me-1"></i> অর্ডার করুন
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- 3. Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center g-4">
                <!-- Left Column: Offer Text, Pricing, Timer & CTA -->
                <div class="col-lg-7 text-center text-lg-start">
                    <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill mb-3 fs-6 shadow-sm">
                        🌴 সরাসরি গাছিদের তৈরি
                    </span>
                    <h2 class="display-5 hero-title mb-3">
                        খাঁটি খেজুরের গুড়ের স্পেশাল কম্বো
                    </h2>
                    <p class="lead text-muted fw-medium mb-4">
                        একই প্যাকেজে পাচ্ছেন শীতের সেরা স্বাদের ১০০% কেমিক্যাল ও চিনিমুক্ত খাঁটি খেজুরের গুড়। পিঠা-পুলি,
                        পায়েস কিংবা সকালের নাস্তায় আনুন গ্রামবাংলার আসল স্বাদ!

                    </p>

                    <!-- Price & Free Delivery Highlight -->
                    <div class="price-banner d-inline-block w-100 mb-4">
                        <div
                            class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-between gap-3">
                            <div>
                                @php
                                    $variant = optional($product->primaryVariant);
                                @endphp

                                @if ($variant->discount_price !== null && $variant->discount_price > 0)
                                    <div class="text-muted fw-semibold small">রেগুলার মূল্য: <span
                                            class="old-price">{{ number_format($variant->price, 2) }} /-
                                            টাকা</span></div>
                                    <div class="new-price">মাত্র
                                        {{ number_format($variant->price - $variant->discount_price, 2) }}/- টাকা</div>
                                @else
                                    <div class="new-price">মাত্র {{ number_format($variant->price, 2) }}/- টাকা</div>
                                @endif
                            </div>
                            <div class="text-center text-lg-end">
                                <span class="free-delivery-pill mb-1">
                                    🚚 সারা দেশে ফ্রী ডেলিভারি
                                </span>
                                <div class="small fw-bold text-success mt-1">
                                    <i class="bi bi-shield-check"></i> এক টাকাও অগ্রিম লাগবে না
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Countdown Timer -->
                    <div class="countdown-wrapper mb-4 text-center">
                        <div class="fw-bold mb-2 text-warning fs-5">
                            🔥 অফার সীমিত সময়ের জন্য 🔥
                        </div>
                        <div class="d-flex justify-content-center gap-2 gap-sm-3" id="countdown-timer">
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

                    <!-- Primary Hero CTA -->
                    <div class="d-grid d-sm-inline-block">
                        <a href="#checkout" class="btn btn-cta-order scroll-to-checkout">
                            অর্ডার করতে ক্লিক করুন <i class="bi bi-arrow-down-circle-fill ms-2"></i>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Visual Combo Showcase Basket -->
                <div class="col-lg-5">
                    <div class="card border-0 rounded-4 shadow-lg overflow-hidden"
                        style="background: #FFFBEB; border: 3px solid #D97706 !important;">
                        <div class="p-3 text-center text-white fw-bold" style="background-color: var(--brand-brown);">
                            🎁 স্পেশাল ৫-ইন-১ কম্বো প্যাক (মোট ওজন: ২.৫ কেজি)
                        </div>
                        <div class="p-4 text-center">
                            <!-- Custom SVG Illustration of the 5-Item Jaggery Combo -->
                            <svg viewBox="0 0 400 290" class="w-100 h-auto rounded-3 shadow-sm bg-white p-2"
                                xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <linearGradient id="jaggeryGrad1" x1="0%" y1="0%" x2="100%"
                                        y2="100%">
                                        <stop offset="0%" stop-color="#B45309" />
                                        <stop offset="100%" stop-color="#78350F" />
                                    </linearGradient>
                                    <linearGradient id="jaggeryGrad2" x1="0%" y1="0%" x2="0%"
                                        y2="100%">
                                        <stop offset="0%" stop-color="#F59E0B" />
                                        <stop offset="100%" stop-color="#B45309" />
                                    </linearGradient>
                                    <linearGradient id="potGrad" x1="0%" y1="0%" x2="100%"
                                        y2="0%">
                                        <stop offset="0%" stop-color="#9A3412" />
                                        <stop offset="50%" stop-color="#C2410C" />
                                        <stop offset="100%" stop-color="#7C2D12" />
                                    </linearGradient>
                                </defs>
                                <!-- Warm Background Circle -->
                                <circle cx="200" cy="145" r="125" fill="#FEF3C7" />

                                <!-- Palm Leaf Accents -->
                                <path d="M40 220 Q90 120 150 90 Q110 150 85 225 Z" fill="#15803D" opacity="0.2" />
                                <path d="M360 220 Q310 120 250 90 Q290 150 315 225 Z" fill="#15803D" opacity="0.2" />

                                <!-- Item 1: Patali Gur Discs (Left) -->
                                <ellipse cx="95" cy="185" rx="45" ry="18"
                                    fill="url(#jaggeryGrad1)" />
                                <ellipse cx="95" cy="175" rx="45" ry="18"
                                    fill="#D97706" />
                                <ellipse cx="95" cy="162" rx="40" ry="15"
                                    fill="url(#jaggeryGrad2)" />
                                <text x="95" y="218" font-size="12" font-weight="bold" fill="#4A2511"
                                    text-anchor="middle">১. পাটালি গুড়</text>

                                <!-- Item 2: Clay Pot / Jhola Gur (Center Back) -->
                                <path d="M155 110 C140 140, 145 185, 200 185 C255 185, 260 140, 245 110 Z"
                                    fill="url(#potGrad)" />
                                <ellipse cx="200" cy="110" rx="45" ry="12"
                                    fill="#4A2511" />
                                <ellipse cx="200" cy="110" rx="38" ry="8"
                                    fill="#F59E0B" />
                                <!-- Dripping liquid jaggery -->
                                <path d="M175 116 Q180 142 185 120 Q192 150 198 122 Q208 138 214 118" fill="#D97706" />
                                <text x="200" y="90" font-size="13" font-weight="bold" fill="#4A2511"
                                    text-anchor="middle">২. ঝোলা ও ৩. নলেন গুড়</text>

                                <!-- Item 4: Dana Gur Jar (Right) -->
                                <rect x="265" y="130" width="65" height="65" rx="10" fill="#FDE68A"
                                    stroke="#B45309" stroke-width="3" />
                                <rect x="262" y="120" width="71" height="12" rx="4" fill="#4A2511" />
                                <circle cx="285" cy="155" r="4" fill="#B45309" />
                                <circle cx="305" cy="165" r="5" fill="#92400E" />
                                <circle cx="292" cy="175" r="4" fill="#D97706" />
                                <circle cx="312" cy="148" r="3" fill="#B45309" />
                                <text x="298" y="215" font-size="12" font-weight="bold" fill="#4A2511"
                                    text-anchor="middle">৪. দানা গুড়</text>

                                <!-- Item 5: Special Narikel/Til Patali (Front Center) -->
                                <rect x="150" y="195" width="100" height="32" rx="14"
                                    fill="url(#jaggeryGrad1)" stroke="#F59E0B" stroke-width="2" />
                                <circle cx="175" cy="208" r="2.5" fill="#FEF3C7" />
                                <circle cx="195" cy="212" r="2.5" fill="#FEF3C7" />
                                <circle cx="215" cy="207" r="2.5" fill="#FEF3C7" />
                                <circle cx="230" cy="213" r="2.5" fill="#FEF3C7" />
                                <text x="200" y="248" font-size="12" font-weight="bold" fill="#4A2511"
                                    text-anchor="middle">৫. নারকেল-তিল পাটালি</text>

                                <!-- Purity Seal -->
                                <circle cx="345" cy="52" r="34" fill="#15803D" />
                                <text x="345" y="49" font-size="12" font-weight="bold" fill="#FFFFFF"
                                    text-anchor="middle">১০০%</text>
                                <text x="345" y="64" font-size="11" font-weight="bold" fill="#DCFCE7"
                                    text-anchor="middle">খাঁটি গুড়</text>
                            </svg>

                            <div class="mt-3 d-flex justify-content-around text-center border-top pt-3">
                                <div>
                                    <div class="fw-bold text-success fs-5">৫ আইটেম</div>
                                    <small class="text-muted">ভিন্ন স্বাদের গুড়</small>
                                </div>
                                <div class="border-start"></div>
                                <div>
                                    <div class="fw-bold text-danger fs-5">০% চিনি</div>
                                    <small class="text-muted">সম্পূর্ণ কেমিক্যালমুক্ত</small>
                                </div>
                                <div class="border-start"></div>
                                <div>
                                    <div class="fw-bold" style="color: var(--brand-brown); font-size: 1.25rem;">ফ্রী
                                        শিপিং</div>
                                    <small class="text-muted">হোম ডেলিভারি</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Combo Items Breakdown Section (5 Varieties) -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-heading h1">কম্বো প্যাকেজে যে ৫ ধরনের গুড় থাকছে</h2>
                <p class="text-muted mt-2 fs-5">প্রতিটি গুড় আলাদা ফুড-গ্রেড এয়ারটাইট বক্স ও স্বাস্থ্যসম্মত প্যাকেজিংয়ে
                    পাঠানো হয়</p>
            </div>

            <div class="row g-4 justify-content-center">
                <!-- Item 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="combo-card p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="item-number-badge">আইটেম ০১</span>
                            <span class="weight-badge">ওজন: ৫০০ গ্রাম</span>
                        </div>
                        <h4 class="fw-bold mb-2" style="color: var(--brand-brown);">🍯 খাঁটি পাটালি গুড় (চাক পাটালি)
                        </h4>
                        <p class="text-muted mb-3">
                            ভোরের টাটকা খেজুরের রস জ্বাল দিয়ে তৈরি নরম ও রসালো পাটালি। হাতে চাপ দিলেই গুঁড়ো হয়ে যায়,
                            কোনো হাইড্রোজ বা ফিটকিরি ছাড়াই তৈরি।
                        </p>
                        <div class="small fw-semibold text-success">
                            <i class="bi bi-check-circle-fill me-1"></i> পিঠা ও পুলি তৈরির জন্য সেরা
                        </div>
                    </div>
                </div>

                <!-- Item 2 -->
                <div class="col-md-6 col-lg-4">
                    <div class="combo-card p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="item-number-badge">আইটেম ০২</span>
                            <span class="weight-badge">ওজন: ৫০০ গ্রাম</span>
                        </div>
                        <h4 class="fw-bold mb-2" style="color: var(--brand-brown);">🏺 ঘন ঝোলা / তরল গুড়</h4>
                        <p class="text-muted mb-3">
                            মধুর মতো ঘন এবং সোনালি রঙের তরল খেজুর গুড়। রুটি, পরোটা, মুড়ি কিংবা চিতই পিঠার সাথে ভিজিয়ে
                            খাওয়ার জন্য অতুলনীয়।
                        </p>
                        <div class="small fw-semibold text-success">
                            <i class="bi bi-check-circle-fill me-1"></i> লিক প্রুফ ফুড-গ্রেড জারে প্যাক করা
                        </div>
                    </div>
                </div>

                <!-- Item 3 -->
                <div class="col-md-6 col-lg-4">
                    <div class="combo-card p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="item-number-badge">আইটেম ০৩</span>
                            <span class="weight-badge">ওজন: ৫০০ গ্রাম</span>
                        </div>
                        <h4 class="fw-bold mb-2" style="color: var(--brand-brown);">🌿 স্পেশাল নলেন গুড় (জিরেন কাঠের)
                        </h4>
                        <p class="text-muted mb-3">
                            শীতের তীব্র কুয়াশায় গাছ কাটার প্রথম রাতের জিরেন রস থেকে তৈরি সুগন্ধি নলেন গুড়। ঢাকনা খুললেই
                            মনমাতানো ঘ্রাণ ছড়িয়ে পড়ে।
                        </p>
                        <div class="small fw-semibold text-success">
                            <i class="bi bi-check-circle-fill me-1"></i> পায়েস ও সন্দেশের জন্য রাজকীয় স্বাদ
                        </div>
                    </div>
                </div>

                <!-- Item 4 -->
                <div class="col-md-6 col-lg-4">
                    <div class="combo-card p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="item-number-badge">আইটেম ০৪</span>
                            <span class="weight-badge">ওজন: ৫০০ গ্রাম</span>
                        </div>
                        <h4 class="fw-bold mb-2" style="color: var(--brand-brown);">✨ দানাদার গুড় (দানা গুড়)</h4>
                        <p class="text-muted mb-3">
                            প্রাকৃতিকভাবে দানা বাঁধা খাঁটি খেজুর গুড়। মুখে দিলেই মিছরির মতো গলে যায় এবং প্রাকৃতিক খনিজ ও
                            আয়রনে ভরপুর।
                        </p>
                        <div class="small fw-semibold text-success">
                            <i class="bi bi-check-circle-fill me-1"></i> চিনির স্বাস্থ্যকর বিকল্প হিসেবে দারুণ
                        </div>
                    </div>
                </div>

                <!-- Item 5 -->
                <div class="col-md-6 col-lg-4">
                    <div class="combo-card p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="item-number-badge">আইটেম ০৫</span>
                            <span class="weight-badge">ওজন: ৫০০ গ্রাম</span>
                        </div>
                        <h4 class="fw-bold mb-2" style="color: var(--brand-brown);">🥥 নারকেল ও ভাজা তিলের পাটালি</h4>
                        <p class="text-muted mb-3">
                            খাঁটি পাটালির সাথে কুড়ানো নারকেল ও ভাজা তিলের সংমিশ্রণে তৈরি স্পেশাল মচমচে পাটালি, যা বাচ্চা
                            থেকে বড় সবার ভীষণ প্রিয়।
                        </p>
                        <div class="small fw-semibold text-success">
                            <i class="bi bi-check-circle-fill me-1"></i> সরাসরি স্ন্যাকস হিসেবে খাওয়ার উপযোগী
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mid-Page CTA -->
            <div class="text-center mt-5">
                <a href="#checkout" class="btn btn-cta-order scroll-to-checkout">
                    এখনি কম্বোটি অর্ডার করুন (১০০০/- টাকা)
                </a>
            </div>
        </div>
    </section>

    <!-- 5. Our Story & Purity Guarantee + Reviews -->
    <section class="story-section py-5">
        <div class="container">
            <div class="row align-items-center g-4 mb-5">
                <div class="col-lg-6">
                    <span class="badge bg-success-subtle text-success fw-bold px-3 py-2 rounded-pill mb-2">
                        আমাদের অঙ্গীকার ও সততা
                    </span>
                    <h2 class="fw-bold mb-3" style="color: var(--brand-brown);">
                        আমাদের গল্প: গ্রাম থেকে আপনার টেবিলে খাঁটি খেজুর গুড়
                    </h2>
                    <p class="text-secondary fs-5" style="line-height: 1.7;">
                        বর্তমান বাজারে চিনি, ফিটকিরি ও হাইড্রোজ মেশানো ভেজাল গুড়ের ভিড়ে আসল খেজুর গুড় খুঁজে পাওয়া কঠিন।
                        <strong>"রাজশাহীর আম ওয়ালা"</strong> একজন শিক্ষকের তত্ত্বাবধানে পরিচালিত একটি উদ্যোগ—যার মূল
                        লক্ষ্যই হলো নিজের পরিবারের জন্য আমরা যে মানের খাঁটি পণ্য খাই, ঠিক সেটিই আপনার ঘরে পৌঁছে দেওয়া।
                    </p>
                    <p class="text-secondary" style="line-height: 1.7;">
                        আমরা রাজশাহীর বাঘা ও চারঘাটের অভিজ্ঞ গাছিদের সামনে দাঁড়িয়ে থেকে সম্পূর্ণ প্রাকৃতিক উপায়ে রস
                        জ্বাল দিয়ে এই গুড় সংগ্রহ করি।
                    </p>
                </div>

                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="trust-box h-100">
                                <h5 class="fw-bold" style="color: var(--brand-brown);">🚫 ১০০% চিনি ও কেমিক্যালমুক্ত
                                </h5>
                                <p class="small text-muted mb-0">গুড় শক্ত বা সাদা করার জন্য কোনো চিনি, সোডা বা হাইড্রোজ
                                    ব্যবহার করা হয় না।</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="trust-box h-100">
                                <h5 class="fw-bold" style="color: var(--brand-brown);">👨‍🏫 শিক্ষক দ্বারা পরিচালিত
                                </h5>
                                <p class="small text-muted mb-0">নৈতিকতা ও মানের ব্যাপারে কোনো আপস করা হয় না। প্রতিটি
                                    পার্সেল চেক করে পাঠানো হয়।</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="trust-box h-100">
                                <h5 class="fw-bold" style="color: var(--brand-brown);">📦 পার্সেল খুলে দেখার সুযোগ
                                </h5>
                                <p class="small text-muted mb-0">ডেলিভারিম্যানের সামনে প্যাকেট খুলে গুড়ের ঘ্রাণ ও মান
                                    যাচাই করে টাকা পরিশোধ করবেন।</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="trust-box h-100">
                                <h5 class="fw-bold" style="color: var(--brand-brown);">🔄 শতভাগ মানি-ব্যাক গ্যারান্টি
                                </h5>
                                <p class="small text-muted mb-0">গুড়ে কোনো ধরনের ভেজাল প্রমাণিত হলে সাথে সাথেই সম্পূর্ণ
                                    মূল্য ফেরত পাবেন।</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customer Reviews -->
            <div class="text-center mb-4">
                <h3 class="fw-bold" style="color: var(--brand-brown);">সম্মানিত ক্রেতাদের মতামত</h3>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="review-card h-100">
                        <div class="text-warning mb-2">★★★★★</div>
                        <p class="fst-italic text-dark mb-3">"আলহামদুলিল্লাহ, বক্সটা খোলার সাথে সাথেই পুরো ঘর নলেন
                            গুড়ের
                            ঘ্রাণে ভরে গেছে। পাটালিটা একদম নরম ও খাঁটি। ধন্যবাদ রাজশাহীর আম ওয়ালাকে।"</p>
                        <div class="fw-bold" style="color: var(--brand-brown);">— তানভীর আহমেদ, উত্তরা, ঢাকা</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="review-card h-100">
                        <div class="text-warning mb-2">★★★★★</div>
                        <p class="fst-italic text-dark mb-3">"৫ রকমের গুড় একসাথে পাওয়ায় দারুণ সুবিধা হয়েছে। নারকেল-তিল
                            পাটালি আর ঝোলা গুড়টা আমার বাচ্চারা খুব পছন্দ করেছে।"</p>
                        <div class="fw-bold" style="color: var(--brand-brown);">— ডা. ফারহানা ইসলাম, চট্টগ্রাম</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="review-card h-100">
                        <div class="text-warning mb-2">★★★★★</div>
                        <p class="fst-italic text-dark mb-3">"অগ্রিম টাকা ছাড়াই অর্ডার করেছিলাম। ২ দিনের মধ্যে হাতে
                            পেয়েছি। একদম গ্রামের আসল খেজুর গুড়ের স্বাদ পেলাম।"</p>
                        <div class="fw-bold" style="color: var(--brand-brown);">— মাহবুবুর রহমান, সিলেট</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Single-Page Checkout Section (#checkout) -->
    <section id="checkout" class="checkout-section py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="checkout-container">
                        <div class="checkout-header text-center">
                            <h2 class="h3 fw-bold mb-1">অর্ডারটি সম্পন্ন করতে নিচের ফর্মটি পূরণ করুন</h2>
                            <p class="mb-0 text-warning">কোনো অগ্রিম পেমেন্ট লাগবে না — সারা দেশে হোম ডেলিভারি সম্পূর্ণ
                                ফ্রী!</p>
                        </div>

                        <div class="p-3 p-md-5">

                            <form id="orderForm" novalidate action="{{ route('landing.checkout.store', $product->slug) }}" method="POST">
                                    @csrf
                                
                                <div class="mb-4">
                                    <h5 class="fw-bold mb-3" style="color: var(--brand-brown);">
                                        ১. আপনার পছন্দের প্যাকেজটি সিলেক্ট করুন:
                                    </h5>
                                    <div class="row g-3">

                                        @foreach ($product->variants as $key => $variant)
                                            @php
                                                $finalPrice = $variant->price - ($variant->discount_price ?? 0);
                                            @endphp

                                            <div class="col-md-6">
                                                <div class="package-option {{ $key == 0 ? 'active' : '' }}"
                                                    data-price="{{ number_format($finalPrice, 2, '.', '') }}"
                                                    data-name="{{ $variant->variant_name ?? 'কম্বো প্যাকেজ' }}">

                                                    <div class="d-flex align-items-start gap-2">

                                                        <input
                                                            class="form-check-input mt-1 pkg-radio"
                                                            type="radio"
                                                            name="packageOption"
                                                            id="pkg_{{ $variant->id }}"
                                                            value="{{ $variant->id }}"
                                                            {{ $key == 0 ? 'checked' : '' }}
                                                        >

                                                        <div class="w-100">

                                                            <label class="form-check-label fw-bold d-block"
                                                                for="pkg_{{ $variant->id }}"
                                                                style="color: var(--brand-brown); cursor: pointer;">

                                                                {{ $variant->variant_name ?? '১ সেট কম্বো' }}

                                                            </label>

                                                            <div class="small text-muted">
                                                                {{ $variant->variant_name ?? 'পাটালি + ঝোলা + নলেন + দানা + নারকেল পাটালি' }}
                                                            </div>

                                                            <div class="mt-2 d-flex justify-content-between align-items-center">

                                                                <span class="fw-bold text-danger fs-5">
                                                                    {{ number_format($finalPrice, 2) }}/- টাকা
                                                                </span>

                                                                <span class="badge bg-success">
                                                                    ফ্রী ডেলিভারি
                                                                </span>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach


                                        <!-- Package 1 -->
                                        <div class="col-md-6">
                                            <div class="package-option active" data-price="1000"
                                                data-name="৫ আইটেম খেজুর গুড় কম্বো (১ সেট - ২.৫ কেজি)">
                                                <div class="d-flex align-items-start gap-2">
                                                    <input class="form-check-input mt-1 pkg-radio" type="radio"
                                                        name="packageOption" id="pkg1" value="1000" checked>
                                                    <div class="w-100">
                                                        <label class="form-check-label fw-bold d-block" for="pkg1"
                                                            style="color: var(--brand-brown); cursor: pointer;">
                                                            ১ সেট কম্বো (৫ আইটেম - ২.৫ কেজি)
                                                        </label>
                                                        <div class="small text-muted">পাটালি + ঝোলা + নলেন + দানা +
                                                            নারকেল পাটালি</div>
                                                        <div
                                                            class="mt-2 d-flex justify-content-between align-items-center">
                                                            <span class="fw-bold text-danger fs-5">১০০০/- টাকা</span>
                                                            <span class="badge bg-success">ফ্রী ডেলিভারি</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Package 2 -->
                                        <div class="col-md-6">
                                            <div class="package-option" data-price="1900"
                                                data-name="৫ আইটেম খেজুর গুড় কম্বো (২ সেট ফ্যামিলি প্যাক - ৫ কেজি)">
                                                <div class="d-flex align-items-start gap-2">
                                                    <input class="form-check-input mt-1 pkg-radio" type="radio"
                                                        name="packageOption" id="pkg2" value="1900">
                                                    <div class="w-100">
                                                        <label class="form-check-label fw-bold d-block" for="pkg2"
                                                            style="color: var(--brand-brown); cursor: pointer;">
                                                            ২ সেট ফ্যামিলি প্যাক (৫ কেজি) <span
                                                                class="badge bg-warning text-dark">১০০৳ ছাড়!</span>
                                                        </label>
                                                        <div class="small text-muted">নিজের পরিবার ও আত্মীয়দের উপহার
                                                            দেওয়ার জন্য সেরা</div>
                                                        <div
                                                            class="mt-2 d-flex justify-content-between align-items-center">
                                                            <span class="fw-bold text-danger fs-5">১৯০০/- টাকা</span>
                                                            <span class="badge bg-success">ফ্রী ডেলিভারি</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-4">

                                <div class="row g-4">
                                    <!-- Left Side: Billing Details -->
                                    <div class="col-lg-6">
                                        <h5 class="fw-bold mb-3" style="color: var(--brand-brown);">
                                            ২. ডেলিভারি ঠিকানা দিন (Billing Details)
                                        </h5>

                                        <!-- Full Name -->
                                        <div class="mb-3">
                                            <label for="customerName" class="form-label fw-semibold">আপনার নাম <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="customerName" name="name"
                                                placeholder="সম্পূর্ণ নাম লিখুন (যেমন: মো: আরিফুল ইসলাম)" required>
                                            <div class="invalid-feedback">অনুগ্রহ করে আপনার নাম লিখুন।</div>
                                        </div>

                                        <!-- Mobile Number -->
                                        <div class="mb-3">
                                            <label for="customerPhone" class="form-label fw-semibold">মোবাইল নম্বর (১১
                                                ডিজিট) <span class="text-danger">*</span></label>
                                            <input type="tel" class="form-control" id="customerPhone" name="phone"
                                                placeholder="যেমন: 017XXXXXXXX" maxlength="11" required>
                                            <div class="invalid-feedback" id="phoneError">সঠিক ১১ ডিজিটের মোবাইল নম্বর
                                                দিন (01 দিয়ে শুরু)।</div>
                                        </div>

                                        <!-- District -->
                                        <div class="mb-3">
                                            <label for="customerDistrict" class="form-label fw-semibold">জেলা সিলেক্ট
                                                করুন <span class="text-danger">*</span></label>
                                            <select class="form-select" id="customerDistrict" name="district" required>
                                                <option value="">-- আপনার জেলা নির্বাচন করুন --</option>
                                                <option value="ঢাকা">ঢাকা (Dhaka)</option>
                                                <option value="চট্টগ্রাম">চট্টগ্রাম (Chattogram)</option>
                                                <option value="রাজশাহী">রাজশাহী (Rajshahi)</option>
                                                <option value="সিলেট">সিলেট (Sylhet)</option>
                                                <option value="খুলনা">খুলনা (Khulna)</option>
                                                <option value="বরিশাল">বরিশাল (Barishal)</option>
                                                <option value="রংপুর">রংপুর (Rangpur)</option>
                                                <option value="ময়মনসিংহ">ময়মনসিংহ (Mymensingh)</option>
                                                <option value="গাজীপুর">গাজীপুর (Gazipur)</option>
                                                <option value="নারায়ণগঞ্জ">নারায়ণগঞ্জ (Narayanganj)</option>
                                                <option value="কুমিল্লা">কুমিল্লা (Cumilla)</option>
                                                <option value="বগুড়া">বগুড়া (Bogura)</option>
                                                <option value="অন্যান্য জেলা">অন্যান্য জেলা</option>
                                            </select>
                                            <div class="invalid-feedback">অনুগ্রহ করে আপনার জেলা সিলেক্ট করুন।</div>
                                        </div>

                                        <!-- Full Address -->
                                        <div class="mb-3">
                                            <label for="customerAddress" class="form-label fw-semibold">সম্পূর্ণ
                                                ঠিকানা
                                                <span class="text-danger">*</span></label>
                                            <textarea class="form-control" id="customerAddress" name="address" rows="2"
                                                placeholder="বাসা নং, রোড নং, এলাকা/গ্রাম, থানা লিখুন..." required></textarea>
                                            <div class="invalid-feedback">অনুগ্রহ করে বিস্তারিত ঠিকানা লিখুন।</div>
                                        </div>

                                        <!-- Order Note (Optional) -->
                                        <div class="mb-3">
                                            <label for="orderNote" class="form-label fw-semibold">অর্ডার নোট
                                                (ঐচ্ছিক)</label>
                                            <input type="text" class="form-control" id="orderNote" name="note"
                                                placeholder="বিশেষ কোনো নির্দেশনা থাকলে লিখতে পারেন...">
                                        </div>
                                    </div>

                                    <!-- Right Side: Your Order Summary -->
                                    <div class="col-lg-6">
                                        <h5 class="fw-bold mb-3" style="color: var(--brand-brown);">
                                            ৩. আপনার অর্ডারের বিবরণ (Your Order)
                                        </h5>

                                        <div class="border rounded-4 p-3 p-sm-4 bg-light">
                                            <div
                                                class="d-flex justify-content-between fw-bold border-bottom pb-2 mb-3">
                                                <span>পণ্য</span>
                                                <span>মূল্য</span>
                                            </div>

                                            <!-- Selected Product & Quantity Control -->
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <div class="pe-2">
                                                    <div class="fw-bold text-dark" id="summaryPkgName">৫ আইটেম খেজুর
                                                        গুড় কম্বো (১ সেট - ২.৫ কেজি)</div>
                                                    <div class="d-flex align-items-center gap-2 mt-2">
                                                        <span class="small text-muted fw-semibold">পরিমাণ:</span>
                                                        <button type="button" class="qty-btn"
                                                            id="qtyMinus">-</button>
                                                        <span class="fw-bold px-2" id="qtyDisplay">1</span>
                                                        <button type="button" class="qty-btn"
                                                            id="qtyPlus">+</button>
                                                    </div>
                                                </div>
                                                <div class="fw-bold fs-5 text-dark" id="summarySubtotal">১০০০৳</div>
                                            </div>

                                            <hr>

                                            <!-- Subtotal & Shipping -->
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="text-muted fw-semibold">সাবটোটাল:</span>
                                                <span class="fw-bold" id="tableSubtotal">১০০০৳</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="text-muted fw-semibold">ডেলিভারি চার্জ:</span>
                                                <span class="badge bg-success fs-6">সম্পূর্ণ ফ্রী (০৳)</span>
                                            </div>

                                            <hr>

                                            <!-- Grand Total -->
                                            <div class="d-flex justify-content-between align-items-center mb-4">
                                                <span class="h5 fw-bold mb-0"
                                                    style="color: var(--brand-brown);">সর্বমোট
                                                    বিল:</span>
                                                <span class="h4 fw-bold text-danger mb-0" id="grandTotal">১০০০৳</span>
                                            </div>

                                            <!-- Cash on Delivery Box -->
                                            <div class="cod-box mb-4">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio"
                                                        name="paymentMethod" id="codRadio" checked>
                                                    <label class="form-check-label fw-bold text-success"
                                                        for="codRadio">
                                                        💵 ক্যাশ অন ডেলিভারি (Cash on Delivery)
                                                    </label>
                                                </div>
                                                <p class="small text-dark mb-0 mt-1 ps-4">
                                                    পণ্য হাতে পেয়ে, চেক করে ডেলিভারিম্যানের কাছে টাকা পরিশোধ করবেন।
                                                </p>
                                            </div>

                                            <!-- Submit Order Button -->
                                            <button type="submit" class="btn btn-cta-order w-100 py-3 fs-5">
                                                <i class="bi bi-lock-fill me-1"></i> অর্ডার কনফার্ম করুন (<span
                                                    id="btnTotalPrice">১০০০৳</span>)
                                            </button>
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

    <!-- 7. Footer -->
    <footer class="py-4 text-white" style="background-color: var(--brand-brown-dark);">
        <div class="container text-center">
            <h4 class="fw-bold text-warning mb-2">রাজশাহীর আম ওয়ালা</h4>
            <p class="small text-light mb-3">শিক্ষক দ্বারা পরিচালিত একটি বিশ্বস্ত প্রতিষ্ঠান | বাঘা, রাজশাহী</p>

            <div class="d-flex flex-wrap justify-content-center gap-3 mb-3">
                <a href="tel:+8801700000000" class="btn btn-outline-warning btn-sm rounded-pill px-3">
                    <i class="bi bi-telephone-fill me-1"></i> হটলাইন: ০১৭০০-০০০০০০
                </a>
                <a href="https://wa.me/8801700000000" target="_blank"
                    class="btn btn-success btn-sm rounded-pill px-3">
                    <i class="bi bi-whatsapp me-1"></i> হোয়াটসঅ্যাপে মেসেজ দিন
                </a>
            </div>

            <div class="border-top border-secondary pt-3 small text-secondary">
                &copy; ২০২৬ রাজশাহীর আম ওয়ালা — সর্বস্বত্ব সংরক্ষিত।
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Quick Action -->
    <a href="https://wa.me/8801700000000" target="_blank" class="whatsapp-float" title="WhatsApp-এ যোগাযোগ করুন">
        <i class="bi bi-whatsapp"></i>
    </a>

    <!-- Order Confirmation Modal (Bootstrap 5) -->
    <div class="modal fade" id="orderSuccessModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header bg-success text-white rounded-top-4">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-check-circle-fill me-2"></i> আপনার অর্ডারটি সফলভাবে গৃহীত হয়েছে!
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="text-center mb-3">
                        <div class="display-4 text-success mb-2">🎉</div>
                        <h4 class="fw-bold" style="color: var(--brand-brown);">ধন্যবাদ, <span
                                id="modalCustomerName"></span>!</h4>
                        <p class="text-muted small">শীঘ্রই আমাদের প্রতিনিধি আপনার মোবাইলে কল করে অর্ডারটি কনফার্ম
                            করবেন।
                        </p>
                    </div>

                    <div class="bg-light p-3 rounded-3 border">
                        <h6 class="fw-bold border-bottom pb-2 mb-2" style="color: var(--brand-brown);">অর্ডার সামারি
                            (ইনভয়েস):</h6>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">অর্ডার আইডি:</span>
                            <span class="fw-bold text-dark" id="modalOrderId">#RA-8492</span>
                        </div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">প্যাকেজ:</span>
                            <span class="fw-bold text-dark text-end" id="modalPackage"></span>
                        </div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">পরিমাণ:</span>
                            <span class="fw-bold text-dark" id="modalQty"></span>
                        </div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">মোবাইল:</span>
                            <span class="fw-bold text-dark" id="modalPhone"></span>
                        </div>
                        <div class="d-flex justify-content-between small mb-2">
                            <span class="text-muted">ঠিকানা:</span>
                            <span class="fw-bold text-dark text-end" id="modalAddress"></span>
                        </div>
                        <div class="d-flex justify-content-between border-top pt-2">
                            <span class="fw-bold">সর্বমোট পরিশোধযোগ্য (COD):</span>
                            <span class="fw-bold text-danger fs-5" id="modalTotal"></span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-success w-100 rounded-pill fw-bold py-2"
                        data-bs-dismiss="modal">ঠিক আছে</button>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery 3.7.1 CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap 5 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function() {
            // Helper function to convert English digits to Bengali digits
            function toBengaliDigits(num) {
                const bnDigits = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
                return num.toString().replace(/\d/g, d => bnDigits[d]);
            }

            // 1. Smooth Scrolling to #checkout
            $('.scroll-to-checkout').on('click', function(e) {
                e.preventDefault();
                const target = $('#checkout');
                if (target.length) {
                    $('html, body').animate({
                        scrollTop: target.offset().top - 45
                    }, 600);
                }
            });

            // 2. Live Working Countdown Timer (2 Days, 14 Hours, 45 Mins, 30 Secs)
            let totalSeconds = (1 * 86400) + (14 * 3600) + (45 * 60) + 30;

            function updateCountdown() {
                if (totalSeconds <= 0) {
                    totalSeconds = 86400; // Reset for evergreen urgency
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

            // 3. Dynamic Checkout Pricing & Quantity Calculation
            let unitPrice = 1000;
            let packageName = "৫ আইটেম খেজুর গুড় কম্বো (১ সেট - ২.৫ কেজি)";
            let quantity = 1;

            function updateOrderSummary() {
                const total = unitPrice * quantity;
                const formattedTotal = toBengaliDigits(total) + '৳';

                $('#summaryPkgName').text(packageName);
                $('#qtyDisplay').text(toBengaliDigits(quantity));
                $('#summarySubtotal').text(formattedTotal);
                $('#tableSubtotal').text(formattedTotal);
                $('#grandTotal').text(formattedTotal);
                $('#btnTotalPrice').text(formattedTotal);
            }

            // Package Card Click Handler
            $('.package-option').on('click', function() {
                $('.package-option').removeClass('active');
                $(this).addClass('active');
                $(this).find('.pkg-radio').prop('checked', true);

                unitPrice = parseInt($(this).data('price'));
                packageName = $(this).data('name');
                updateOrderSummary();
            });

            // Quantity Plus / Minus Handlers
            $('#qtyPlus').on('click', function() {
                if (quantity < 10) {
                    quantity++;
                    updateOrderSummary();
                }
            });

            $('#qtyMinus').on('click', function() {
                if (quantity > 1) {
                    quantity--;
                    updateOrderSummary();
                }
            });

            // Real-time numeric filter for phone input
            $('#customerPhone').on('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '');
            });

            // 4. Form Validation & Order Submission
            $('#orderForm').on('submit', function(e) {
                e.preventDefault();
                let isValid = true;

                // Validate Name
                const nameInput = $('#customerName');
                if ($.trim(nameInput.val()).length < 2) {
                    nameInput.addClass('is-invalid');
                    isValid = false;
                } else {
                    nameInput.removeClass('is-invalid').addClass('is-valid');
                }

                // Validate 11-digit BD Mobile Number (starts with 01)
                const phoneInput = $('#customerPhone');
                const phoneVal = $.trim(phoneInput.val());
                const bdPhoneRegex = /^01[3-9]\d{8}$/;
                if (!bdPhoneRegex.test(phoneVal)) {
                    phoneInput.addClass('is-invalid');
                    isValid = false;
                } else {
                    phoneInput.removeClass('is-invalid').addClass('is-valid');
                }

                // Validate District
                const districtInput = $('#customerDistrict');
                if (districtInput.val() === "") {
                    districtInput.addClass('is-invalid');
                    isValid = false;
                } else {
                    districtInput.removeClass('is-invalid').addClass('is-valid');
                }

                // Validate Full Address
                const addressInput = $('#customerAddress');
                if ($.trim(addressInput.val()).length < 5) {
                    addressInput.addClass('is-invalid');
                    isValid = false;
                } else {
                    addressInput.removeClass('is-invalid').addClass('is-valid');
                }

                // If valid, show confirmation receipt modal
                if (isValid) {
                    const totalAmount = unitPrice * quantity;
                    const randomOrderNum = Math.floor(1000 + Math.random() * 9000);

                    $('#modalCustomerName').text($.trim(nameInput.val()));
                    $('#modalOrderId').text('#RA-' + toBengaliDigits(randomOrderNum));
                    $('#modalPackage').text(packageName);
                    $('#modalQty').text(toBengaliDigits(quantity) + ' টি');
                    $('#modalPhone').text(phoneVal);
                    $('#modalAddress').text($.trim(addressInput.val()) + ', ' + districtInput.val());
                    $('#modalTotal').text(toBengaliDigits(totalAmount) + '৳');

                    const successModal = new bootstrap.Modal(document.getElementById(
                        'orderSuccessModal'));
                    successModal.show();
                } else {
                    // Scroll to first invalid input
                    const firstInvalid = $('.is-invalid').first();
                    if (firstInvalid.length) {
                        $('html, body').animate({
                            scrollTop: firstInvalid.offset().top - 100
                        }, 400);
                    }
                }
            });
        });
    </script>
</body>

</html>

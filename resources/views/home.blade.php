@extends('layouts.admin')
@section('content')
    <style>
        /* ================= HERO ================= */
        .hero {
            position: relative;
            height: 100vh;
            width: 100%;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 1;
            transform: scale(1.1);
            transition: transform 1s ease;
        }

        .hero:hover .hero-bg {
            transform: scale(1.15);
        }

        .hero-overlay {
            position: relative;
            inset: 0;
            background: rgba(0, 0, 0, 0.3);
            z-index: 2;
        }

        .hero-content {
            position: relative;
            z-index: 3;
            text-align: center;
            color: #fff;
            max-width: 600px;
            padding: 0 20px;
            animation: fadeInUp 1s ease forwards;
        }

        .hero-content h1 {
            font-size: 64px;
            line-height: 1.1;
        }

        .hero-content span {
            color: var(--primary);
            font-weight: 700;
        }

        .hero-content p {
            margin: 20px 0 35px;
            font-size: 18px;
        }

        .hero-buttons {
            display: flex;
            justify-content: center;
            gap: 18px;
        }

        .hero-btn {
            padding: 14px 36px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 500;
            transition: .3s;
        }

        .hero-btn.primary {
            background: var(--primary);
            color: #fff;
        }

        .hero-btn.secondary {
            border: 2px solid var(--primary);
            color: #fff;
        }

        .hero-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(225, 29, 46, .4);
        }

        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(40px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ================= CATEGORY SECTION ================= */

        .main-categories {
            padding: 60px 60px;
            background: #0f0f0f;
            text-align: center;
        }

        .section-title {
            font-size: 38px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .section-subtitle {
            color: #bbb;
            font-size: 16px;
            margin-bottom: 60px;
        }

        .main-category-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 35px;
        }

        .main-category-card {
            position: relative;
            height: 460px;
            border-radius: 22px;
            overflow: hidden;
            cursor: pointer;
            transition: transform .4s ease;
        }

        .main-category-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .7s ease;
        }

        .main-category-card::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to top,
                    rgba(0, 0, 0, .65),
                    rgba(0, 0, 0, .15));
        }

        .main-category-card:hover img {
            transform: scale(1.12);
        }

        .main-category-card:hover {
            transform: translateY(-10px);
        }

        .category-content {
            position: absolute;
            bottom: 35px;
            left: 35px;
            z-index: 2;
        }

        .category-content h3 {
            font-size: 32px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .category-content span {
            font-size: 14px;
            color: #fff;
            padding-bottom: 4px;
            border-bottom: 2px solid var(--primary);
        }

        /* ================= PRODUCTS SECTION (WHITE) ================= */

        .products-section {
            padding: 60px 60px;
            background: #ffffff;
            text-align: center;
        }

        .products-section .section-title {
            color: #111;
        }

        .products-section .section-subtitle {
            color: #555;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 35px;
            margin-top: 60px;
        }

        .product-card {
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid #eee;
            transition: transform .35s ease, box-shadow .35s ease;
            cursor: pointer;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 18px 35px rgba(0, 0, 0, .12);
        }

        .product-img {
            position: relative;
            height: 320px;
            overflow: hidden;
            background: #f6f6f6;
        }

        .product-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .6s ease;
        }

        .product-card:hover img {
            transform: scale(1.1);
        }

        .product-badge {
            position: absolute;
            top: 14px;
            left: 14px;
            background: var(--primary);
            color: #fff;
            font-size: 12px;
            padding: 6px 12px;
            border-radius: 20px;
        }

        .product-badge.sale {
            background: #16a34a;
        }

        .product-info {
            padding: 18px;
            text-align: left;
        }

        .product-info h4 {
            font-size: 16px;
            font-weight: 500;
            margin-bottom: 6px;
            color: #111;
        }

        .price {
            font-size: 15px;
            font-weight: 600;
            color: #111;
        }

        .old-price {
            color: #999;
            text-decoration: line-through;
            margin-right: 6px;
        }

        .price {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
        }

        .old-price {
            color: #999;
            text-decoration: line-through;
            font-size: 14px;
        }

        .new-price {
            font-size: 16px;
            font-weight: 600;
            color: #111;
        }

        .product-actions {
            display: flex;
            gap: 10px;
        }

        .btn-cart,
        .btn-buy {
            flex: 1;
            padding: 10px 0;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: .3s;
        }

        .btn-cart {
            background: #fff;
            border: 1.5px solid #ddd;
            color: #111;
        }

        .btn-cart:hover {
            background: #111;
            color: #fff;
            border-color: #111;
        }

        .btn-buy {
            background: var(--primary);
            border: none;
            color: #fff;
        }

        .btn-buy:hover {
            background: #c80000;
        }

        .product-badge.sale {
            background: #16a34a;
        }

        /* ================= VIEW ALL PRODUCTS BUTTON ================= */

        .view-all-btn {
            margin-top: 40px;
            text-align: center;
        }

        .view-products-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 14px 42px;
            border-radius: 40px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            color: #111;
            border: 2px solid #111;
            background: transparent;
            transition: all .35s ease;
        }

        .view-products-btn i {
            font-size: 14px;
            transition: transform .35s ease;
        }

        .view-products-btn:hover {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
            box-shadow: 0 18px 30px rgba(225, 6, 0, .35);
        }

        .view-products-btn:hover i {
            transform: translateX(6px);
        }

        /* ================= HERO BUTTONS MOBILE FIX ================= */
        @media (max-width: 768px) {
            .hero {
                height: 50vh;
                min-height: unset;
                align-items: flex-start;
            }

            .hero-bg {
                height: 100%;
                object-fit: cover;
                object-position: top;
            }

            .hero-content {
                margin-top: 60px;
                transform: none;
            }

            .hero-content h1 {
                font-size: 42px;
                line-height: 1.1;
            }

            .hero-content p {
                font-size: 15px;
                margin: 12px 0 20px;
            }

            .hero-content {
                max-width: 100%;
                padding: 0 18px;
            }

            .hero-buttons {
                flex-direction: column;
                gap: 14px;
                align-items: center;
            }

            .hero-btn {
                width: 100%;
                max-width: 260px;
                text-align: center;
                padding: 14px 0;
            }

            .hero-content h1 {
                font-size: 42px;
                line-height: 1.1;
            }

            .hero-content p {
                font-size: 15px;
                margin: 14px 0 22px;
            }

            .main-categories {
                padding: 40px 20px;
            }

            .main-category-grid {
                grid-template-columns: 1fr;
                /* 👈 One by one */
                gap: 24px;
            }

            .main-category-card {
                height: 260px;
                /* 👈 Reduce height */
                border-radius: 18px;
            }

            .category-content {
                bottom: 20px;
                left: 20px;
            }

            .category-content h3 {
                font-size: 24px;
            }

            .section-title {
                font-size: 28px;
            }

            .section-subtitle {
                font-size: 14px;
                margin-bottom: 35px;
            }

            .products-section {
                padding: 40px 20px;
            }

            .product-grid {
                grid-template-columns: repeat(2, 1fr);
                /* 👈 2 per row */
                gap: 16px;
                margin-top: 35px;
            }

            .product-img {
                height: 200px;
                /* 👈 Reduce image height */
            }

            .product-info {
                padding: 14px;
            }

            .product-info h4 {
                font-size: 14px;
                line-height: 1.3;
            }

            .price {
                font-size: 14px;
                margin-bottom: 10px;
            }

            .new-price {
                font-size: 14px;
            }

            .old-price {
                font-size: 12px;
            }

            .product-actions {
                flex-direction: column;
                gap: 8px;
            }

            .btn-cart,
            .btn-buy {
                font-size: 12px;
                padding: 9px 0;
            }

            .product-badge {
                font-size: 10px;
                padding: 4px 8px;
            }
        }
    </style>
    <section class="hero">
        <img src="{{ asset('images/banner.png') }}" alt="Hero Model" class="hero-bg">
        <div class="hero-overlay"></div>

        <div class="hero-content">
            <h1 id="animated-text">
                WEAR YOUR<br>
                <span>ATTITUDE</span>
            </h1>
            <p style="font-size: 20px;">
                Premium men's fashion crafted for confidence, comfort and class.
            </p>

            <div class="hero-buttons">
                <a href="#tshirts" class="hero-btn primary">Explore T-Shirts</a>
                <a href="#collections" class="hero-btn secondary">New Collection</a>
            </div>
        </div>

    </section>

    <section class="main-categories">
        <h2 class="section-title">Shop by Category</h2>
        <p class="section-subtitle">
            Premium fashion crafted for every style and every age
        </p>

        <div class="main-category-grid">

            <div class="main-category-card">
                <img src="{{ asset('images/mens_category.png') }}" alt="Men Fashion">
                <div class="category-content">
                    <h3>Men</h3>
                    <span>Explore Collection</span>
                </div>
            </div>

            <div class="main-category-card">
                <img src="{{ asset('images/womens_category.png') }}" alt="Women Fashion">
                <div class="category-content">
                    <h3>Women</h3>
                    <span>Explore Collection</span>
                </div>
            </div>

            <div class="main-category-card">
                <img src="{{ asset('images/kids_category.png') }}" alt="Kids Fashion">
                <div class="category-content">
                    <h3>Kids</h3>
                    <span>Explore Collection</span>
                </div>
            </div>

        </div>
    </section>

    <section class="products-section">
        <h2 class="section-title">Featured T-Shirts</h2>
        <p class="section-subtitle">
            Premium quality tees designed for comfort and attitude
        </p>

        <div class="product-grid">

            @foreach ($mainProducts as $product)
                @php
                    $cart = session('cart', []);
                    $inCart = isset($cart[$product->id]);
                @endphp
                <div class="product-card">

                    <div class="product-img">
                        <img src="{{ asset($product->thumbnail) }}" alt="{{ $product->name }}">

                        @if (!empty($product->label))
                            <span class="product-badge">
                                {{ $product->label }}
                            </span>
                        @endif

                        @if ($product->discount_status == 1)
                            <span class="product-badge sale">
                                @if ($product->discount_type == 'percentage')
                                    {{ intval($product->discount_value) }}% OFF
                                @elseif ($product->discount_type == 'amount')
                                    ₹{{ number_format($product->discount_value) }} OFF
                                @endif
                            </span>
                        @endif

                    </div>

                    <div class="product-info">
                        <h4>{{ $product->name }}</h4>

                        <p class="price">
                            @if ($product->discount_status == 1)
                                <span class="old-price">₹{{ number_format($product->mrp) }}</span>
                                <span class="new-price">₹{{ number_format($product->price) }}</span>
                            @else
                                <span class="new-price">₹{{ number_format($product->price) }}</span>
                            @endif
                        </p>

                        <div class="product-actions">

                            @if ($inCart)
                                <button class="btn-cart" disabled
                                    style="background:black;color:#fff;border-color:black;cursor:default;">
                                    <i class="fa fa-check"></i> Added
                                </button>
                            @else
                                <button class="btn-cart add-to-cart" data-id="{{ $product->id }}">
                                    <i class="fa fa-shopping-cart"></i> Add to Cart
                                </button>
                            @endif

                            <button class="btn-buy">
                                Buy Now
                            </button>

                        </div>

                    </div>

                </div>
            @endforeach
        </div>
        <div class="view-all-btn">
            <a href="#" class="view-products-btn">
                View All Products
                <i class="fa fa-arrow-right"></i>
            </a>
        </div>

    </section>
@endsection

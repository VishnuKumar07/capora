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
            /* WHITE BACKGROUND */
            text-align: center;
        }

        /* Section title color fix */
        .products-section .section-title {
            color: #111;
        }

        .products-section .section-subtitle {
            color: #555;
        }

        /* Grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 35px;
            margin-top: 60px;
        }

        /* Product Card */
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

        /* Image */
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

        /* Badge */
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

        /* Info */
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

        /* Price styling */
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

        /* Buttons */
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

        /* Add to Cart */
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

        /* Buy Now */
        .btn-buy {
            background: var(--primary);
            border: none;
            color: #fff;
        }

        .btn-buy:hover {
            background: #c80000;
        }

        /* Sale badge */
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


        /* Cart Overlay */
        #cart-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .4);
            opacity: 0;
            visibility: hidden;
            transition: .3s;
            z-index: 998;
        }

        /* Mini Cart */
        #mini-cart {
            position: fixed;
            top: 0;
            right: -380px;
            width: 360px;
            height: 100vh;
            background: #fff;
            box-shadow: -10px 0 30px rgba(0, 0, 0, .15);
            transition: .4s ease;
            z-index: 999;
            display: flex;
            flex-direction: column;
        }

        /* Active */
        #mini-cart.active {
            right: 0;
        }

        #cart-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        /* Header */
        .mini-cart-header {
            padding: 18px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .mini-cart-header h4 {
            margin: 0;
        }

        #close-cart {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
        }

        /* Body */
        .mini-cart-body {
            padding: 16px;
            flex: 1;
            overflow-y: auto;
        }

        .mini-cart-item {
            display: flex;
            gap: 12px;
            margin-bottom: 15px;
        }

        .mini-cart-item img {
            width: 60px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
        }

        .mini-cart-item h5 {
            font-size: 14px;
            margin: 0 0 4px;
        }

        .mini-cart-item p {
            font-size: 13px;
            color: #555;
        }

        /* Footer */
        .mini-cart-footer {
            padding: 16px;
            border-top: 1px solid #eee;
        }

        .view-cart-btn {
            display: block;
            width: 100%;
            text-align: center;
            padding: 12px;
            border-radius: 30px;
            background: #000;
            color: #fff;
            text-decoration: none;
        }

        /* Empty */
        .empty-cart {
            text-align: center;
            color: #777;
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

    <div id="cart-overlay"></div>

    <div id="mini-cart">

        <div class="mini-cart-header">
            <h4>Your Cart</h4>
            <button id="close-cart">&times;</button>
        </div>

        <div class="mini-cart-body">

        </div>

        <div class="mini-cart-footer">
            <a href="#" class="view-cart-btn">View Cart</a>
        </div>

    </div>
@endsection
@section('scripts')
    <script>
        $(document).on('click', '.add-to-cart', function() {

            let productId = $(this).data('id');

            $.ajax({
                url: "{{ route('cart.add') }}",
                type: "POST",
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    product_id: productId
                },
                success: function(res) {

                    Swal.fire({
                        icon: 'success',
                        title: 'Added to Cart',
                        text: res.message,
                        timer: 1000,
                        showConfirmButton: false
                    });

                    if (res.count > 0) {
                        if ($('#cart-count').length) {
                            $('#cart-count').text(res.count);
                        } else {
                            $('.open-cart').append(
                                '<span class="badge" id="cart-count">' + res.count + '</span>'
                            );
                        }
                    }

                    let btn = $('.add-to-cart[data-id="' + productId + '"]');
                    btn.removeClass('add-to-cart')
                        .prop('disabled', true)
                        .html('<i class="fa fa-check"></i> Added')
                        .css({
                            background: '#16a34a',
                            color: '#fff',
                            borderColor: '#16a34a'
                        });

                    $('.mini-cart-body').load("{{ route('cart.mini') }}");

                    openCart();
                },

                error: function() {
                    Swal.fire('Error', 'Unable to add product', 'error');
                }
            });
        });

        $(document).on('click', '.cart-remove', function() {

            let productId = $(this).data('id');

            $.ajax({
                url: "{{ route('cart.remove') }}",
                type: "POST",
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    product_id: productId
                },
                success: function(res) {

                    Swal.fire({
                        icon: 'success',
                        title: 'Removed from Cart',
                        text: 'Item has been removed successfully',
                        timer: 1000,
                        showConfirmButton: false
                    });

                    $('.mini-cart-body').load("{{ route('cart.mini') }}");

                    if (res.count > 0) {
                        $('#cart-count').text(res.count);
                    } else {
                        $('#cart-count').remove();
                    }

                    let btn = $('.btn-cart').filter(function() {
                        return $(this).data('id') == productId;
                    });

                    btn.prop('disabled', false)
                        .addClass('add-to-cart')
                        .html('<i class="fa fa-shopping-cart"></i> Add to Cart')
                        .css({
                            background: '#fff',
                            color: '#111',
                            borderColor: '#ddd',
                            cursor: 'pointer'
                        });
                },
                error: function() {
                    Swal.fire('Error', 'Unable to remove from Cart', 'error');
                }
            });
        });
    </script>
@endsection

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - CAPORA FASION</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        :root {
            --primary: #e10600;
            --secondary: #0f0f0f;
            --card-dark: #1b1b1b;
            --card-light: #ffffff;
            --text-light: #ffffff;
            --text-dark: #111111;
        }

        body {
            color: var(--text-light);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        /* ================= HEADER ================= */
        .header {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 60px;
            z-index: 10;
            backdrop-filter: blur(8px);
        }

        .header.home-header {
            background: rgba(0, 0, 0, 0.3);
        }

        .header.inner-header {
            background: #000;
        }


        .logo {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
        }

        .logo img {
            height: 90px;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 45px;
        }

        .nav-left a {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
            position: relative;
        }

        .nav-left a::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -4px;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s;
        }

        .nav-left a:hover::after {
            width: 100%;
        }

        .nav-left a.active::after {
            width: 100%;
        }

        :root {
            --red: #e10600;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 16px;
            border: 1.5px solid #ddd;
            border-radius: 30px;
            background: rgba(0, 0, 0, .25);
            backdrop-filter: blur(6px);
        }

        .search-box input {
            background: transparent;
            border: none;
            outline: none;
            color: #fff;
            caret-color: #fff;
            font-size: 14px;
        }

        .search-box input::placeholder {
            color: #ddd;
        }

        .search-box i {
            color: #fff;
            font-size: 15px;
        }

        .search-box button {
            background: none;
            border: none;
            color: var(--red);
            font-size: 16px;
            cursor: pointer;
        }

        .icon-btn {
            position: relative;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 1.5px solid #eee;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0, 0, 0, .25);
            backdrop-filter: blur(6px);
            cursor: pointer;
            transition: .3s;
        }

        .icon-btn i {
            color: #fff;
            font-size: 16px;
        }

        .badge {
            position: absolute;
            top: -6px;
            right: -6px;
            background: var(--red);
            color: #fff;
            font-size: 10px;
            padding: 4px 6px;
            border-radius: 50%;
        }

        .icon-btn:hover {
            background: var(--red);
        }

        .icon-btn:hover i {
            color: #fff;
        }

        .search-box:hover {
            border-color: var(--red);
        }

        .nav-right .cta-btn {
            margin-left: 10px;
            border: 1px solid var(--primary);
            padding: 10px 26px;
            border-radius: 30px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .nav-right .cta-btn:hover {
            background: var(--primary);
            color: white;
        }


        /* ================= FOOTER ================= */
        .footer {
            padding: 20px;
            background: #111;
            color: #fff;
            text-align: center;
        }

        .dark-footer {
            background: #0f0f0f;
            padding: 80px 60px 25px;
            color: #ddd;
        }

        .dark-footer .footer-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .dark-footer .brand h3 {
            font-size: 28px;
            color: var(--primary);
            margin-bottom: 12px;
        }

        .dark-footer .brand p {
            font-size: 14px;
            line-height: 1.7;
            color: #aaa;
        }

        .dark-footer h4 {
            color: #fff;
            margin-bottom: 16px;
            font-size: 16px;
        }

        .dark-footer ul {
            list-style: none;
        }

        .dark-footer ul li {
            margin-bottom: 10px;
        }

        .dark-footer ul li a {
            text-decoration: none;
            color: #aaa;
            font-size: 14px;
            transition: .3s;
        }

        .dark-footer ul li a:hover {
            color: var(--primary);
            padding-left: 6px;
        }

        .dark-footer .social-icons {
            display: flex;
            gap: 14px;
            margin-top: 18px;
        }

        .dark-footer .social-icons a {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #1c1c1c;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            transition: .3s;
        }

        .dark-footer .social-icons a:hover {
            background: var(--primary);
            transform: translateY(-4px);
        }

        .dark-footer .newsletter p {
            font-size: 14px;
            color: #aaa;
            margin-bottom: 14px;
        }

        .dark-footer .newsletter form {
            display: flex;
            gap: 10px;
        }

        .dark-footer .newsletter input {
            flex: 1;
            padding: 10px 14px;
            border-radius: 30px;
            border: 1px solid #333;
            background: #1a1a1a;
            color: #fff;
            outline: none;
        }

        .dark-footer .newsletter input::placeholder {
            color: #777;
        }

        .dark-footer .newsletter button {
            padding: 10px 22px;
            border: none;
            border-radius: 30px;
            background: var(--primary);
            color: #fff;
            cursor: pointer;
            transition: .3s;
        }

        .dark-footer .newsletter button:hover {
            opacity: .9;
        }

        .dark-footer .footer-bottom {
            border-top: 1px solid #222;
            text-align: center;
            padding-top: 20px;
        }

        .dark-footer .footer-bottom p {
            font-size: 13px;
            color: #777;
        }

        .social-icons a {
            text-decoration: none;
        }

        #mini-cart {
            display: flex;
            flex-direction: column;
        }

        .mini-cart-body {
            flex: 1;
            overflow-y: auto;
            padding-bottom: 120px;
        }

        body.cart-open {
            overflow: hidden;
        }


        /* ================= DESKTOP HEADER ================= */
        .header {
            position: absolute;
            top: 0;
            width: 100%;
            height: 100px;
            padding: 0 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 10;
        }

        .header.home-header {
            background: rgba(0, 0, 0, 0.3);
        }

        .header.inner-header {
            background: #000;
        }

        .logo {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
        }

        .logo img {
            height: 90px;
        }

        .nav-left {
            display: flex;
            gap: 45px;
        }

        .nav-left a {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
            position: relative;
        }

        .nav-left a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: #e10600;
            transition: 0.3s;
        }

        .nav-left a:hover::after,
        .nav-left a.active::after {
            width: 100%;
        }

        .nav-right {
            display: flex;
            gap: 24px;
            align-items: center;
        }

        /* ================= ICON BUTTON ================= */
        .icon-btn {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 1.5px solid #eee;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0, 0, 0, .25);
            cursor: pointer;
            position: relative;
        }

        .icon-btn i {
            color: #fff;
        }

        .badge {
            position: absolute;
            top: -6px;
            right: -6px;
            background: #e10600;
            color: #fff;
            font-size: 10px;
            padding: 4px 6px;
            border-radius: 50%;
        }

        /* ================= MOBILE HEADER ================= */

        @media (max-width: 991px) {
            body {
                padding-top: 70px;
            }
        }

        .mobile-header {
            position: fixed;
            top: 0;
            width: 100%;
            height: 70px;
            background: #000;
            padding: 0 16px;
            display: flex;
            align-items: center;
            z-index: 1000;
        }


        .mobile-logo img {
            height: 55px;
        }

        .mobile-logo {
            position: absolute;
            left: 50%;
            transform: translateX(calc(-50% - 30px));
        }

        .hamburger {
            background: none;
            border: none;
            color: #fff;
            font-size: 22px;
        }

        /* ================= MOBILE MENU ================= */
        #mobile-menu {
            position: fixed;
            top: 0;
            left: -100%;
            width: 280px;
            height: 100%;
            background: #111;
            padding: 20px;
            z-index: 1200;
            transition: 0.4s ease;
        }

        #mobile-menu.active {
            left: 0;
        }

        .mobile-icons {
            display: flex;
            gap: 12px;
            margin-left: auto;

        }

        .hamburger {
            margin-left: 0;
        }

        .mobile-menu-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .mobile-menu-header h4 {
            color: #fff;
        }

        .mobile-menu-header button {
            background: none;
            border: none;
            font-size: 26px;
            color: #fff;
        }

        .mobile-menu-links {
            list-style: none;
            padding: 0;
        }

        .mobile-menu-links li {
            margin-bottom: 18px;
        }

        .mobile-menu-links a {
            color: #ddd;
            text-decoration: none;
            font-size: 16px;
        }

        .mobile-menu-links a:hover {
            color: #e10600;
            padding-left: 6px;
        }

        /* ================= OVERLAY ================= */
        #mobile-menu-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            z-index: 1100;
            display: none;
        }

        #mobile-menu-overlay.active {
            display: block;
        }

        /* ================= FOOTER MOBILE CENTER FIX ================= */
        @media (max-width: 768px) {

            .dark-footer {
                padding: 50px 20px 20px;
                text-align: center;
            }

            .dark-footer .footer-container {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .dark-footer .footer-col {
                text-align: center;
            }

            .dark-footer .brand h3 {
                font-size: 26px;
            }

            .dark-footer .brand p {
                max-width: 320px;
                margin: 0 auto;
                font-size: 14px;
            }

            .dark-footer ul {
                padding: 0;
            }

            .dark-footer ul li {
                margin-bottom: 8px;
            }

            .dark-footer ul li a {
                display: inline-block;
            }

            .dark-footer .social-icons {
                justify-content: center;
            }

            .dark-footer .newsletter p {
                max-width: 300px;
                margin: 0 auto 14px;
            }

            .dark-footer .newsletter form {
                justify-content: center;
            }

            .dark-footer .footer-bottom {
                padding-top: 18px;
            }

            .dark-footer .footer-bottom p {
                text-align: center;
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

    <div class="mobile-header d-lg-none">
        <button class="hamburger" id="open-mobile-menu">
            <i class="fa fa-bars"></i>
        </button>

        <div class="mobile-logo">
            <img src="{{ asset('images/logo.png') }}" alt="CAPORA">
        </div>

        <div class="mobile-icons">
            <div class="icon-btn open-cart">
                <i class="fa fa-shopping-cart"></i>
                @if (count(session('cart', [])) > 0)
                    <span class="badge">{{ count(session('cart', [])) }}</span>
                @endif
            </div>

            <div class="icon-btn">
                <i class="fa fa-user"></i>
            </div>
        </div>
    </div>

    <header class="header d-none d-lg-flex {{ request()->is('/') ? 'home-header' : 'inner-header' }}">
        <nav class="nav-left">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            <a href="#tshirts">Mens</a>
            <a href="#shirts">Womens</a>
            <a href="#collections">Kids</a>
            <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
        </nav>

        <div class="logo">
            <img src="{{ asset('images/logo.png') }}" alt="CAPORA">
        </div>

        <div class="nav-right">
            <div class="search-box">
                <input type="text" placeholder="Search products">
                <button><i class="fa fa-search"></i></button>
            </div>

            <div class="icon-btn open-cart">
                <i class="fa fa-shopping-cart"></i>
            </div>

            <div class="icon-btn">
                <i class="fa fa-user"></i>
            </div>
        </div>
    </header>

    <div id="mobile-menu">
        <div class="mobile-menu-header">
            <h4>Menu</h4>
            <button id="close-mobile-menu">&times;</button>
        </div>

        <ul class="mobile-menu-links">
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="#tshirts">Mens</a></li>
            <li><a href="#shirts">Womens</a></li>
            <li><a href="#collections">Kids</a></li>
            <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>
    </div>

    <div id="mobile-menu-overlay"></div>


    <main>
        @yield('content')
    </main>

    <footer class="site-footer dark-footer">
        <div class="footer-container">

            <div class="footer-col brand">
                <h3>CAPORA</h3>
                <p>
                    Premium men's fashion brand crafted for confidence, comfort & class.
                </p>

                <div class="social-icons">
                    <a href="https://www.instagram.com/capora_fashion/" target="_blank"><i
                            class="fab fa-instagram"></i></a>
                    {{-- <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-x-twitter"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a> --}}
                </div>
            </div>

            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#tshirts">Mens</a></li>
                    <li><a href="#shirts">Womens</a></li>
                    <li><a href="#collections">Kids</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Customer Care</h4>
                <ul>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                    <li><a href="{{ route('terms-and-conditions') }}">Terms & Conditions</a></li>
                    <li><a href="{{ route('pricacy-policy') }}">Privacy Policy</a></li>
                    {{-- <li><a href="#">Shipping Policy</a></li> --}}
                    {{-- <li><a href="#">Return & Refund</a></li> --}}
                </ul>
            </div>

            <div class="footer-col newsletter">
                <h4>Stay Updated</h4>
                <p>Exclusive drops & offers straight to your inbox.</p>

                {{-- <form>
                    <input type="email" placeholder="Enter your email">
                    <button>Subscribe</button>
                </form> --}}
            </div>

        </div>

        <div class="footer-bottom">
            <p>© {{ date('Y') }} CAPORA Fashion. All Rights Reserved.</p>
        </div>
    </footer>

    <div id="cart-overlay"></div>

    <div id="mini-cart" style="display:none">

        <div class="mini-cart-header">
            <div class="cart-header-left">
                <h4 class="brand-name">CAPORA Fashion</h4>
                <span class="cart-subtitle">My Cart</span>
            </div>
            <button id="close-cart">&times;</button>
        </div>
        <div class="mini-cart-body">

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function openCart() {
            $('#mini-cart')
                .css('display', 'flex')
                .addClass('active');
            $('#cart-overlay').addClass('active');
            $('body').addClass('cart-open');

            $('.mini-cart-body').load("{{ route('cart.mini') }}");
        }

        function closeCart() {
            $('#mini-cart')
                .removeClass('active')
                .css('display', 'none');
            $('#cart-overlay').removeClass('active');

            $('body').removeClass('cart-open');
        }
        $('#open-mobile-menu').on('click', function() {
            $('#mobile-menu').addClass('active');
            $('#mobile-menu-overlay').addClass('active');
            $('body').css('overflow', 'hidden');
        });

        $('#close-mobile-menu, #mobile-menu-overlay').on('click', function() {
            $('#mobile-menu').removeClass('active');
            $('#mobile-menu-overlay').removeClass('active');
            $('body').css('overflow', '');
        });
        $(document).on('click', '.open-cart', function() {
            openCart();
        });

        $(document).on('click', '#close-cart, #cart-overlay', function() {
            closeCart();
        });

        $(document).on('change', '.cart-size, .cart-qty', function() {
            let productId = $(this).data('id');
            let size = $('.cart-size[data-id="' + productId + '"]').val();
            let qty = $('.cart-qty[data-id="' + productId + '"]').val();

            $.post("{{ route('cart.update') }}", {
                _token: $('meta[name="csrf-token"]').attr('content'),
                product_id: productId,
                size: size,
                qty: qty
            }, function() {
                $('.mini-cart-body').load("{{ route('cart.mini') }}");
            });
        });

        $(document).on('click', '.add-to-cart', function() {

            let productId = $(this).data('id');
            let button = $(this);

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

                    if (button.length) {
                        button
                            .removeClass('add-to-cart')
                            .prop('disabled', true)
                            .html('<i class="fa fa-check"></i> Added')
                            .css({
                                background: '#111',
                                color: '#fff',
                                borderColor: '#111'
                            });
                    }

                    $('.mini-cart-body').load("{{ route('cart.mini') }}");
                    openCart();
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
                        text: 'Item removed successfully',
                        timer: 1000,
                        showConfirmButton: false
                    });

                    $('.mini-cart-body').load("{{ route('cart.mini') }}");

                    if (res.count > 0) {
                        $('#cart-count').text(res.count);
                    } else {
                        $('#cart-count').remove();
                    }

                    let btn = $('.btn-cart[data-id="' + productId + '"]');
                    if (btn.length) {
                        btn.prop('disabled', false)
                            .addClass('add-to-cart')
                            .html('<i class="fa fa-shopping-cart"></i> Add to Cart')
                            .css({
                                background: '#fff',
                                color: '#111',
                                borderColor: '#ddd',
                                cursor: 'pointer'
                            });
                    }
                }
            });
        });

        $(document).on('click', '#checkout-btn', function() {

            let valid = true;

            $('.cart-item-card').each(function() {
                let size = $(this).find('.cart-size').val();
                let qty = $(this).find('.cart-qty').val();
                if (!size || !qty) {
                    valid = false;
                }
            });

            if (!valid) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Incomplete Cart',
                    text: 'Please select Size and Quantity for all products before checkout'
                });
                return;
            }

            window.location.href = "{{ route('checkout') }}";
        });
    </script>

    @yield('scripts')

</body>

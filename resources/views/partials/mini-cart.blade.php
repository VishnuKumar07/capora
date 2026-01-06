<style>
    .mini-cart-items {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .mini-cart-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 12px;
        border-radius: 14px;
        background: #fafafa;
        box-shadow: 0 6px 16px rgba(0, 0, 0, .06);
        position: relative;
    }

    .cart-img img {
        width: 62px;
        height: 78px;
        object-fit: cover;
        border-radius: 10px;
        background: #fff;
    }

    .cart-details {
        flex: 1;
    }

    .cart-title {
        font-size: 14px;
        font-weight: 600;
        margin: 0 0 6px;
        color: #111;
        line-height: 1.3;
    }

    .cart-meta {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: #555;
    }

    .cart-price {
        font-weight: 600;
        color: #111;
    }

    .cart-remove {
        background: none;
        border: none;
        color: #aaa;
        font-size: 14px;
        cursor: pointer;
        transition: .3s;
    }

    .cart-remove:hover {
        color: #e10600;
    }

    .mini-cart-summary {
        margin-top: 18px;
        padding-top: 14px;
        border-top: 1px solid #eee;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        font-size: 15px;
        font-weight: 600;
        color: #111;
    }

    .mini-cart-footer {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .view-cart-btn {
        padding: 13px;
        border-radius: 30px;
        background: #000;
        color: #fff;
        text-align: center;
        font-weight: 600;
        text-decoration: none;
    }

    .view-cart-btn:hover {
        background: #e10600;
    }

    .empty-cart {
        text-align: center;
        padding: 40px 20px;
        color: #777;
    }

    .empty-cart i {
        font-size: 42px;
        margin-bottom: 12px;
        color: #ccc;
    }

    .empty-cart p {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .cart-item-card {
        position: relative;
        display: flex;
        gap: 14px;
        padding: 14px;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 6px 18px rgba(0, 0, 0, .08);
    }

    .cart-remove {
        position: absolute;
        top: 10px;
        right: 10px;
        border: none;
        background: none;
        color: #888;
        cursor: pointer;
    }

    .cart-img img {
        width: 80px;
        height: 100px;
        border-radius: 10px;
        object-fit: cover;
    }

    .cart-info h5 {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .cart-price {
        font-size: 14px;
        font-weight: 600;
        color: #111;
    }

    .cart-price .old-price {
        text-decoration: line-through;
        color: #999;
        font-size: 13px;
        margin-left: 6px;
    }

    .cart-price .discount {
        color: #16a34a;
        font-size: 13px;
        margin-left: 6px;
    }

    .cart-meta {
        font-size: 13px;
        color: #666;
        margin: 6px 0;
    }

    .cart-controls {
        display: flex;
        gap: 10px;
    }

    .cart-controls select {
        padding: 6px 18px;
        border-radius: 8px;
        border: 1px solid #ddd;
        font-size: 13px;
        cursor: pointer;
        margin-top: 5px;
    }

    .mini-cart-sticky {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        background: #fff;
        padding: 16px;
        border-top: 1px solid #eee;
        box-shadow: 0 -6px 18px rgba(0, 0, 0, .08);
        z-index: 5;
    }

    .cart-total {
        display: flex;
        justify-content: space-between;
        font-size: 15px;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .checkout-btn {
        width: 100%;
        padding: 14px;
        border-radius: 30px;
        border: none;
        background: #00e676;
        font-weight: 700;
        cursor: pointer;
    }

    .mini-cart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 18px;
        border-bottom: 1px solid #eee;
        background: #fff;
    }

    .cart-header-left {
        display: flex;
        flex-direction: column;
    }

    .brand-name {
        font-size: 16px;
        font-weight: 700;
        color: #111;
        letter-spacing: .5px;
    }

    .cart-subtitle {
        font-size: 12px;
        color: #777;
    }

    #close-cart {
        font-size: 24px;
        background: none;
        border: none;
        cursor: pointer;
        color: #111;
    }

    #cart-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, .4);
        opacity: 0;
        visibility: hidden;
        transition: .3s;
        z-index: 998;
    }

    #mini-cart {
        position: fixed;
        color: #111;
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

    #mini-cart.active {
        right: 0;
    }

    #cart-overlay.active {
        opacity: 1;
        visibility: visible;
    }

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

    .mini-cart-body {
        flex: 1;
        overflow-y: auto;
        padding: 16px;
        padding-bottom: 130px;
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

    .empty-cart {
        text-align: center;
        color: #777;
    }
</style>
@if (count($cart))
    <div class="mini-cart-items">

        @php $subtotal = 0; @endphp

        @foreach ($cart as $item)
            @php $subtotal += $item['price'] * $item['qty']; @endphp

            <div class="cart-item-card">

                <button class="cart-remove" data-id="{{ $item['id'] }}">
                    <i class="fa fa-times"></i>
                </button>

                <div class="cart-img">
                    <img src="{{ asset($item['image']) }}">
                </div>

                <div class="cart-info">
                    <h5>{{ $item['name'] }}</h5>
                    <div class="cart-price">
                        ₹{{ number_format($item['price']) }}
                        @if ($item['discount_status'] == 1)
                            <span class="old-price">₹{{ number_format($item['mrp']) }}</span>
                            @if ($item['discount_type'] == 'percentage')
                                <span class="discount">{{ intval($item['discount_value']) }}% OFF</span>
                            @else
                                <span class="discount">₹{{ intval($item['discount_value']) }} OFF</span>
                            @endif
                        @endif
                    </div>
                    <div class="cart-controls">
                        <select class="cart-size" data-id="{{ $item['id'] }}">
                            <option value="" disabled>Size</option>
                            @foreach (['S', 'M', 'L', 'XL', 'XXL'] as $size)
                                <option value="{{ $size }}"
                                    {{ ($item['size'] ?? '') == $size ? 'selected' : '' }}>
                                    {{ $size }}
                                </option>
                            @endforeach
                        </select>

                        <select class="cart-qty" data-id="{{ $item['id'] }}">
                            <option value="" disabled>Qty</option>
                            @for ($i = 1; $i <= 10; $i++)
                                <option value="{{ $i }}" {{ ($item['qty'] ?? 1) == $i ? 'selected' : '' }}>
                                    {{ $i }}
                                </option>
                            @endfor
                        </select>

                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mini-cart-sticky">
        <div class="cart-total">
            <span>Subtotal</span>
            <strong>₹{{ number_format($subtotal) }}</strong>
        </div>

        <button class="checkout-btn" id="checkout-btn">
            Checkout
        </button>

    </div>
@else
    <div class="empty-cart">
        <i class="fa fa-shopping-bag"></i>
        <p>Your cart is empty</p>
    </div>
@endif

<style>
    /* ================= MINI CART PREMIUM ================= */

    .mini-cart-items {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    /* Cart Item */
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

    /* Image */
    .cart-img img {
        width: 62px;
        height: 78px;
        object-fit: cover;
        border-radius: 10px;
        background: #fff;
    }

    /* Details */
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

    /* Remove */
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

    /* Summary */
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

    /* Footer Buttons */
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

    /* Empty Cart */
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
</style>
@if (count($cart))
    <div class="mini-cart-items">
        @php $subtotal = 0; @endphp

        @foreach ($cart as $item)
            @php $subtotal += $item['price'] * $item['qty']; @endphp

            <div class="mini-cart-item">
                <div class="cart-img">
                    <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}">
                </div>

                <div class="cart-details">
                    <h5 class="cart-title">{{ $item['name'] }}</h5>

                    <div class="cart-meta">
                        <span class="cart-price">₹{{ number_format($item['price']) }}</span>
                        <span class="cart-qty">× {{ $item['qty'] }}</span>
                    </div>
                </div>

                {{-- Optional remove button --}}
                <button class="cart-remove" data-id="{{ $item['id'] }}" title="Remove item">
                    <i class="fa fa-times"></i>
                </button>

            </div>
        @endforeach
    </div>

    {{-- Subtotal --}}
    <div class="mini-cart-summary">
        <div class="summary-row">
            <span>Subtotal</span>
            <strong>₹{{ number_format($subtotal) }}</strong>
        </div>
    </div>
@else
    <div class="empty-cart">
        <i class="fa fa-shopping-bag"></i>
        <p>Your cart is empty</p>
        <span>Add items to get started</span>
    </div>
@endif

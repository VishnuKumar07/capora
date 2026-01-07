@extends('layouts.admin')

@section('content')
    <style>
        /* ================= CHECKOUT ================= */
        .checkout-wrap {
            padding: 80px 0;
            color: #111;
            background: #f8f9fb;
        }

        .checkout-container {
            max-width: 1200px;
            margin: auto;
        }

        .checkout-card {
            background: #fff;
            border-radius: 18px;
            padding: 28px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, .08);
        }

        .checkout-card h3 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .checkout-item {
            display: flex;
            gap: 18px;
            padding: 16px 0;
            border-bottom: 1px solid #eee;
        }

        .checkout-item:last-child {
            border-bottom: none;
        }

        .checkout-item img {
            width: 90px;
            height: 110px;
            border-radius: 14px;
            object-fit: cover;
        }

        .item-info h5 {
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .item-meta {
            font-size: 13px;
            color: #666;
            margin-bottom: 6px;
        }

        .item-price {
            font-size: 14px;
            font-weight: 700;
        }

        .checkout-summary {
            background: #fff;
            border-radius: 18px;
            padding: 28px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, .08);
            position: sticky;
            top: 120px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 14px;
            font-size: 14px;
        }

        .summary-row.total {
            font-size: 17px;
            font-weight: 700;
            border-top: 1px solid #eee;
            padding-top: 14px;
            margin-top: 18px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border-radius: 12px;
            border: 1px solid #ddd;
            font-size: 14px;
            outline: none;
        }

        .form-group textarea {
            resize: none;
            height: 90px;
        }

        /* Button */
        .pay-btn {
            width: 100%;
            padding: 14px;
            border-radius: 30px;
            border: none;
            background: linear-gradient(135deg, #00e676, #00c853);
            color: #000;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            transition: .3s;
            margin-top: 20px;
        }

        .pay-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 200, 83, .35);
        }

        .shipping-free {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: linear-gradient(135deg, #ecfdf5, #d1fae5);
            border: 1px solid #bbf7d0;
            border-radius: 14px;
            padding: 12px 16px;
            margin: 12px 0;
        }

        .shipping-left {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 600;
            color: #065f46;
        }

        .shipping-left i {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #00e676;
            color: #000;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }

        .shipping-badge {
            background: #00e676;
            color: #000;
            font-size: 12px;
            font-weight: 700;
            padding: 6px 14px;
            border-radius: 20px;
        }

        .total-box {
            background: #f9fafb;
            border: 1px dashed #d1d5db;
            border-radius: 14px;
            padding: 18px 20px;
            margin: 18px 0 12px;
        }

        .total-box .row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .total-label {
            font-size: 14px;
            font-weight: 600;
            color: #111;
        }

        .total-sub {
            font-size: 12px;
            color: #6b7280;
            margin-top: 4px;
        }

        .total-amount {
            font-size: 24px;
            font-weight: 800;
            color: #16a34a;
        }

        .total-box-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }


        @media(max-width:900px) {
            .checkout-container {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="mt-5 checkout-wrap">
        <div class="container checkout-container">
            <div class="row g-4 align-items-stretch">

                <div class="col-lg-5 col-md-6">
                    <div class="checkout-card h-100">
                        <h3>Order Summary</h3>

                        @foreach ($cart as $item)
                            <div class="checkout-item">
                                <img src="{{ asset($item['image']) }}">
                                <div class="item-info">
                                    <h5>{{ $item['name'] }}</h5>
                                    <div class="item-meta">
                                        Size: {{ $item['size'] }} · Qty: {{ $item['qty'] }}
                                    </div>
                                    <div class="item-price">
                                        ₹{{ number_format($item['price']) }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-7 col-md-6">
                    <div class="checkout-summary h-100">
                        <h3>Delivery Details</h3>
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <strong>
                                ₹{{ number_format(collect($cart)->sum(fn($i) => $i['price'] * $i['qty'])) }}
                            </strong>
                        </div>

                        <div class="shipping-free">
                            <div class="shipping-left">
                                <i class="fa fa-truck"></i>
                                Free Shipping
                            </div>
                            <span class="shipping-badge">FREE</span>
                        </div>

                        <div class="total-box">
                            <div class="total-box-inner">
                                <div>
                                    <div class="total-label">Total Payable</div>
                                    <div class="total-sub">Inclusive of all taxes</div>
                                </div>

                                <div class="total-amount text-end">
                                    ₹{{ number_format(collect($cart)->sum(fn($i) => $i['price'] * $i['qty'])) }}
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" name="full_name" id="full_name"
                                        placeholder="Enter your full name">
                                    <span class="text-danger" id="full_name_error"></span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
                                    <input type="tel" name="mobile" id="mobile" placeholder="Enter mobile number">
                                    <span class="text-danger" id="mobile_error"></span>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Pincode <span class="text-danger">*</span></label>
                                    <input type="number" name="pincode" placeholder="Enter your pincode">
                                    <span class="text-danger" id="pincode_error"></span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Flat, House No., Building, Apartment <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="address_line1" id="address_line1"
                                        placeholder="House no., building name, apartment">
                                    <span class="text-danger" id="address_line1_error"></span>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Area, Street, Sector, Village <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="address_line2" id="address_line2"
                                        placeholder="Area, street, sector or village">
                                    <span class="text-danger" id="address_line2_error"></span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Landmark </label>
                                    <input type="text" name="landmark" id="landmark"
                                        placeholder="Nearby landmark (optional)">
                                </div>
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Town / City <span class="text-danger">*</span></label>
                                    <input type="text" name="town_city" id="town_city"
                                        placeholder="Enter your town or city">
                                    <span class="text-danger" id="town_city_error"></span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">State <span class="text-danger">*</span></label>
                                    <input type="text" name="state" id="state" value="Tamil Nadu" readonly>
                                    <span class="text-danger" id="state_error"></span>
                                </div>
                            </div>
                        </div>

                        <button class="pay-btn" id="pay_now">
                            Pay Now
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script>
        $("#document").ready(function() {
            $("#pay_now").click(function() {

                let full_name = $("#full_name").val();
                let mobile = $("#mobile").val();
                let pincode = $("#pincode").val()
                let address_line1 = $("#address_line1").val();
                let address_line2 = $("#address_line2").val()
                let landmark = $("#landmark").val()
                let town_city = $("#town_city").val()
                let state = $("#state").val()

                if (full_name == '') {
                    $("#full_name_error").text("Please enter your name")
                    $("#full_name").focus()
                    return false
                } else {
                    $("#full_name_error").text("")
                }

                if (mobile == '') {
                    $("#mobile_error").text("Please enter your mobile number")
                    return false
                } else if (mobile.length == 10) {
                    $("#mobile_error").text("Please enter vali mobile number")
                    return false
                } else {
                    $("#mobile_error").text("")
                }

            })
        })
    </script>
@endsection

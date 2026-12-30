@extends('frontend.layouts.master')

@section('title', 'Secure Checkout | ' . (get_setting('com_name') ?: 'FAST IT'))

@section('content')
<div class="shein-container co-container">
    
    <!-- Top Step Breadcrumbs Indicator -->
    <div class="co-steps-bar">
        <a href="{{ route('frontend.cart') }}" class="co-step-item" style="color: #888888; text-decoration: none;">
            <span class="co-step-num" style="background: #222222; color: #ffffff;">✓</span>
            <span style="font-weight: 600;">1. Bag</span>
        </a>
        <div class="co-step-line" style="background: #000000;"></div>
        <div class="co-step-item" style="color: #000000; font-weight: 800;">
            <span class="co-step-num" style="background: #000000; color: #ffffff;">2</span>
            <span>2. Place Order</span>
        </div>
        <div class="co-step-line" style="background: #e0e0e0;"></div>
        <div class="co-step-item" style="color: #aaaaaa;">
            <span class="co-step-num" style="background: #f0f0f0; color: #aaaaaa;">3</span>
            <span>3. Confirmed</span>
        </div>
    </div>

    <!-- Free Shipping Alert Banner -->
    <div class="co-alert-banner">
        <div style="font-size: 12px; font-weight: 700; color: #FA2C19; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-truck-fast" style="flex-shrink: 0;"></i>
            <span>{{ strtoupper(get_setting('com_name') ?: 'FAST IT') }}: FREE STANDARD SHIPPING ON ORDERS OVER {{ currency_symbol() }} 2,000!</span>
        </div>
        <span style="font-size: 11px; color: #666;">7-Day Easy Returns • Cash On Delivery Available</span>
    </div>

    <!-- Main Checkout Form Layout -->
    <form action="{{ route('frontend.place_order') }}" method="POST" id="sheinCheckoutForm" onsubmit="return handleCheckoutSubmit(event)">
        @csrf
        <input type="hidden" name="cart_items_json" id="inputCartItemsJson" value="">
        <input type="hidden" name="order_subtotal" id="inputOrderSubtotal" value="0">
        <input type="hidden" name="order_discount" id="inputOrderDiscount" value="0">
        <input type="hidden" name="shipping_fee" id="inputShippingFee" value="0">
        <input type="hidden" name="order_total" id="inputOrderTotal" value="0">

        <div class="co-main-grid">
            
            <!-- LEFT COLUMN: ADDRESS, SHIPPING & PAYMENT -->
            <div style="display: flex; flex-direction: column; gap: 22px; min-width: 0;">
                
                <!-- 1. SHIPPING ADDRESS SECTION -->
                <div class="co-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 6px; margin-bottom: 18px; border-bottom: 1px solid #eeeeee; padding-bottom: 12px;">
                        <h2 style="font-size: 15px; font-weight: 800; text-transform: uppercase; margin: 0; display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-location-dot" style="color: #000000;"></i>
                            <span>1. Shipping Address</span>
                        </h2>
                        <span style="font-size: 11px; color: #888888;">Ship to: 🇧🇩 Bangladesh</span>
                    </div>

                    <div class="co-grid-2" style="margin-bottom: 16px;">
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #222; margin-bottom: 6px;">First Name *</label>
                            <input type="text" name="first_name" required value="" placeholder="e.g. Rahim" style="width: 100%; height: 40px; border: 1px solid #d5d5d5; border-radius: 2px; padding: 0 12px; font-size: 13px; font-family: inherit; outline: none; box-sizing: border-box;">
                        </div>
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #222; margin-bottom: 6px;">Last Name *</label>
                            <input type="text" name="last_name" required value="" placeholder="e.g. Ahmed" style="width: 100%; height: 40px; border: 1px solid #d5d5d5; border-radius: 2px; padding: 0 12px; font-size: 13px; font-family: inherit; outline: none; box-sizing: border-box;">
                        </div>
                    </div>

                    <div class="co-grid-2" style="margin-bottom: 16px;">
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #222; margin-bottom: 6px;">Phone Number (+880) *</label>
                            <div style="display: flex;">
                                <span style="height: 40px; background: #f5f5f5; border: 1px solid #d5d5d5; border-right: none; display: flex; align-items: center; padding: 0 10px; font-size: 12px; font-weight: 700; color: #444; flex-shrink: 0;">+880</span>
                                <input type="tel" name="phone" required value="" placeholder="17XXXXXXXX" style="flex: 1; min-width: 0; height: 40px; border: 1px solid #d5d5d5; border-radius: 0 2px 2px 0; padding: 0 12px; font-size: 13px; font-family: inherit; outline: none; box-sizing: border-box;">
                            </div>
                        </div>
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #222; margin-bottom: 6px;">Email Address *</label>
                            <input type="email" name="email" required value="" placeholder="you@example.com" style="width: 100%; height: 40px; border: 1px solid #d5d5d5; border-radius: 2px; padding: 0 12px; font-size: 13px; font-family: inherit; outline: none; box-sizing: border-box;">
                        </div>
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #222; margin-bottom: 6px;">Full Address (House / Road / Area) *</label>
                        <input type="text" name="address" required value="" placeholder="House #, Road #, Area / Thana" style="width: 100%; height: 40px; border: 1px solid #d5d5d5; border-radius: 2px; padding: 0 12px; font-size: 13px; font-family: inherit; outline: none; box-sizing: border-box;">
                    </div>

                    <div class="co-grid-3" style="margin-bottom: 16px;">
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #222; margin-bottom: 6px;">Division *</label>
                            <select name="state" required style="width: 100%; height: 40px; border: 1px solid #d5d5d5; border-radius: 2px; padding: 0 8px; font-size: 12px; font-family: inherit; outline: none; background: #fff; box-sizing: border-box;">
                                <option value="Dhaka" selected>Dhaka</option>
                                <option value="Chattogram">Chattogram</option>
                                <option value="Sylhet">Sylhet</option>
                                <option value="Rajshahi">Rajshahi</option>
                                <option value="Khulna">Khulna</option>
                                <option value="Barishal">Barishal</option>
                                <option value="Rangpur">Rangpur</option>
                                <option value="Mymensingh">Mymensingh</option>
                            </select>
                        </div>
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #222; margin-bottom: 6px;">District / City *</label>
                            <input type="text" name="city" required value="Dhaka" style="width: 100%; height: 40px; border: 1px solid #d5d5d5; border-radius: 2px; padding: 0 12px; font-size: 13px; font-family: inherit; outline: none; box-sizing: border-box;">
                        </div>
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #222; margin-bottom: 6px;">Postal Code *</label>
                            <input type="text" name="postcode" required value="1216" style="width: 100%; height: 40px; border: 1px solid #d5d5d5; border-radius: 2px; padding: 0 12px; font-size: 13px; font-family: inherit; outline: none; box-sizing: border-box;">
                        </div>
                    </div>

                    <label style="display: flex; align-items: center; gap: 8px; font-size: 12px; color: #555; cursor: pointer;">
                        <input type="checkbox" checked style="width: 16px; height: 16px;">
                        <span>Save this as my default delivery address</span>
                    </label>
                </div>

                <!-- 2. SHIPPING METHOD SECTION -->
                <div class="co-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; border-bottom: 1px solid #eeeeee; padding-bottom: 12px;">
                        <h2 style="font-size: 15px; font-weight: 800; text-transform: uppercase; margin: 0; display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-truck" style="color: #000000;"></i>
                            <span>2. Shipping Method</span>
                        </h2>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        <!-- Option A: Inside Dhaka -->
                        <label style="display: flex; align-items: flex-start; gap: 12px; padding: 14px 16px; border: 2px solid #000000; border-radius: 4px; cursor: pointer; background: #fafafa;">
                            <input type="radio" name="shipping_method" value="Inside Dhaka (1-2 Business Days)" checked onchange="updateShippingOption(60)" style="margin-top: 3px; accent-color: #000000;">
                            <div style="flex: 1;">
                                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 4px;">
                                    <span style="font-size: 13px; font-weight: 800; color: #000;">Inside Dhaka Delivery</span>
                                    <span style="font-size: 12.5px; font-weight: 800; color: #FA2C19;" id="shippingOptLabel">{{ currency_symbol() }} 60.00 (Free > {{ currency_symbol() }} 2,000)</span>
                                </div>
                                <div style="font-size: 12px; color: #666; margin-top: 4px;">Estimated Delivery: {{ now()->addDays(1)->format('d M') }} - {{ now()->addDays(2)->format('d M Y') }}</div>
                                <div style="font-size: 11px; color: #00A65A; font-weight: 600; margin-top: 2px;">✓ Delivered directly to your door with real-time SMS tracking</div>
                            </div>
                        </label>

                        <!-- Option B: Outside Dhaka -->
                        <label style="display: flex; align-items: flex-start; gap: 12px; padding: 14px 16px; border: 1px solid #e0e0e0; border-radius: 4px; cursor: pointer;">
                            <input type="radio" name="shipping_method" value="Outside Dhaka (2-4 Business Days)" onchange="updateShippingOption(120)" style="margin-top: 3px; accent-color: #000000;">
                            <div style="flex: 1;">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span style="font-size: 13px; font-weight: 800; color: #000;">Outside Dhaka Delivery</span>
                                    <span style="font-size: 13px; font-weight: 800; color: #222;">{{ currency_symbol() }} 120.00</span>
                                </div>
                                <div style="font-size: 12px; color: #666; margin-top: 4px;">Estimated Delivery: {{ now()->addDays(2)->format('d M') }} - {{ now()->addDays(4)->format('d M Y') }}</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- 3. PAYMENT METHOD SECTION -->
                <div class="co-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 6px; margin-bottom: 18px; border-bottom: 1px solid #eeeeee; padding-bottom: 12px;">
                        <h2 style="font-size: 15px; font-weight: 800; text-transform: uppercase; margin: 0; display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-credit-card" style="color: #000000;"></i>
                            <span>3. Payment Method</span>
                        </h2>
                        <span style="font-size: 11px; color: #008800; font-weight: 700;"><i class="fa-solid fa-lock"></i> 256-Bit SSL Encrypted</span>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 14px;">
                        
                        <!-- Option 1: Cash On Delivery (COD) -->
                        <label style="display: flex; align-items: center; justify-content: space-between; padding: 14px 16px; border: 2px solid #000; border-radius: 4px; cursor: pointer; background: #fafafa;" id="payOptCOD">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <input type="radio" name="payment_method" value="Cash On Delivery (COD)" checked onchange="selectPaymentBox('payOptCOD')" style="accent-color: #000;">
                                <div>
                                    <span style="font-size: 13px; font-weight: 800; color: #000;">Cash On Delivery (COD)</span>
                                    <div style="font-size: 11px; color: #666;">Pay cash upon delivery at your doorstep across Bangladesh</div>
                                </div>
                            </div>
                            <span style="background: #4DB6AC; color: #fff; font-size: 10px; font-weight: 800; padding: 3px 8px; border-radius: 2px;">CASH</span>
                        </label>

                        <!-- Option 2: bKash -->
                        <label style="display: flex; align-items: center; justify-content: space-between; padding: 14px 16px; border: 1px solid #e0e0e0; border-radius: 4px; cursor: pointer;" id="payOptbKash">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <input type="radio" name="payment_method" value="bKash Mobile Banking" onchange="selectPaymentBox('payOptbKash')" style="accent-color: #000;">
                                <div>
                                    <span style="font-size: 13px; font-weight: 800; color: #000;">bKash Mobile Banking</span>
                                    <div style="font-size: 11px; color: #666;">Pay easily using your bKash account</div>
                                </div>
                            </div>
                            <span style="background: #E2136E; color: #fff; font-size: 10px; font-weight: 900; padding: 3px 8px; border-radius: 2px;">bKash</span>
                        </label>

                        <!-- Option 3: Nagad -->
                        <label style="display: flex; align-items: center; justify-content: space-between; padding: 14px 16px; border: 1px solid #e0e0e0; border-radius: 4px; cursor: pointer;" id="payOptNagad">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <input type="radio" name="payment_method" value="Nagad Mobile Banking" onchange="selectPaymentBox('payOptNagad')" style="accent-color: #000;">
                                <div>
                                    <span style="font-size: 13px; font-weight: 800; color: #000;">Nagad Mobile Banking</span>
                                    <div style="font-size: 11px; color: #666;">Fast digital payment via Nagad wallet</div>
                                </div>
                            </div>
                            <span style="background: #F7941D; color: #fff; font-size: 10px; font-weight: 800; padding: 3px 8px; border-radius: 2px;">Nagad</span>
                        </label>

                        <!-- Option 4: Rocket -->
                        <label style="display: flex; align-items: center; justify-content: space-between; padding: 14px 16px; border: 1px solid #e0e0e0; border-radius: 4px; cursor: pointer;" id="payOptRocket">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <input type="radio" name="payment_method" value="Rocket (DBBL)" onchange="selectPaymentBox('payOptRocket')" style="accent-color: #000;">
                                <div>
                                    <span style="font-size: 13px; font-weight: 800; color: #000;">Rocket (DBBL)</span>
                                    <div style="font-size: 11px; color: #666;">Pay directly through Dutch-Bangla Rocket</div>
                                </div>
                            </div>
                            <span style="background: #8C3494; color: #fff; font-size: 10px; font-weight: 800; padding: 3px 8px; border-radius: 2px;">Rocket</span>
                        </label>

                        <!-- Option 5: Credit / Debit Card -->
                        <label style="display: flex; align-items: center; justify-content: space-between; padding: 14px 16px; border: 1px solid #e0e0e0; border-radius: 4px; cursor: pointer;" id="payOptCard">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <input type="radio" name="payment_method" value="Credit / Debit Card (SSLCommerz)" onchange="selectPaymentBox('payOptCard')" style="accent-color: #000;">
                                <div>
                                    <span style="font-size: 13px; font-weight: 800; color: #000;">Credit / Debit Card</span>
                                    <div style="font-size: 11px; color: #666;">Visa, Mastercard, American Express via SSLCommerz</div>
                                </div>
                            </div>
                            <div style="display: flex; gap: 6px;">
                                <span style="background: #0D2B82; color: #fff; font-size: 10px; font-weight: 800; padding: 2px 6px; border-radius: 2px;">VISA</span>
                                <span style="background: #EB001B; color: #fff; font-size: 10px; font-weight: 800; padding: 2px 6px; border-radius: 2px;">MC</span>
                            </div>
                        </label>

                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN: STICKY ORDER SUMMARY -->
            <div class="co-summary-card">
                <h3 style="font-size: 16px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.5px; margin: 0 0 18px; border-bottom: 2px solid #222; padding-bottom: 12px;">
                    ORDER SUMMARY
                </h3>

                <!-- Cart Items Mini Preview -->
                <div style="max-height: 260px; overflow-y: auto; margin-bottom: 20px; padding-right: 4px;" id="checkoutItemsList">
                    <!-- Injected via JavaScript from shein_cart -->
                </div>

                <!-- Coupon Promo Code Input -->
                <div style="margin-bottom: 18px;">
                    <label style="display: block; font-size: 11px; font-weight: 800; color: #444; text-transform: uppercase; margin-bottom: 6px;">
                        <i class="fa-solid fa-ticket" style="color: #FA2C19;"></i> Coupon / Promo Code
                    </label>
                    <div style="display: flex; gap: 8px;">
                        <input type="text" id="checkoutCouponInput" placeholder="Code (e.g. NEW15)" style="flex: 1; height: 38px; border: 1px solid #ccc; padding: 0 12px; font-size: 12px; font-weight: 700; text-transform: uppercase; outline: none;">
                        <button type="button" onclick="applyCheckoutCoupon()" style="background: #000; color: #fff; font-weight: 800; font-size: 11px; padding: 0 16px; border: none; cursor: pointer; text-transform: uppercase;">APPLY</button>
                    </div>
                    <div style="font-size: 11px; color: #888; margin-top: 4px;">Available: <strong>NEW15</strong> (15% OFF) | <strong>BD10</strong> (10% OFF)</div>
                </div>

                <!-- Points Toggle -->
                <div style="background: #FFFBF0; border: 1px solid #FFE8A3; padding: 10px 14px; border-radius: 4px; margin-bottom: 18px; display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <div style="font-size: 12px; font-weight: 700; color: #9A6700;">🎁 {{ get_setting('com_name') ?: 'FAST IT' }} Bonus Points</div>
                        <div style="font-size: 11px; color: #666;">Redeem 350 pts (-{{ currency_symbol() }} 50.00)</div>
                    </div>
                    <input type="checkbox" id="checkoutPointsToggle" onchange="toggleCheckoutPoints(this)" style="width: 17px; height: 17px; cursor: pointer;">
                </div>

                <!-- Financial Calculation Breakdown -->
                <div style="display: flex; flex-direction: column; gap: 8px; font-size: 13px; color: #555; margin-bottom: 16px;">
                    <div style="display: flex; justify-content: space-between;">
                        <span>Retail Price Subtotal</span>
                        <span id="coSubtotalText" style="font-weight: 700; color: #222;">{{ currency_symbol() }} 0.00</span>
                    </div>
                    <div id="coCouponRow" style="display: none; justify-content: space-between; color: #FA2C19;">
                        <span>Coupon Discount (<span id="coCouponCodeName"></span>)</span>
                        <span id="coCouponDiscountText" style="font-weight: 700;">-{{ currency_symbol() }} 0.00</span>
                    </div>
                    <div id="coPointsRow" style="display: none; justify-content: space-between; color: #9A6700;">
                        <span>{{ get_setting('com_name') ?: 'FAST IT' }} Bonus Points</span>
                        <span style="font-weight: 700;">-{{ currency_symbol() }} 50.00</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Estimated Shipping</span>
                        <span id="coShippingText" style="font-weight: 700; color: #222;">{{ currency_symbol() }} 60.00</span>
                    </div>
                </div>

                <!-- Grand Total -->
                <div style="border-top: 2px solid #222; padding-top: 14px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: baseline;">
                    <span style="font-size: 16px; font-weight: 900; text-transform: uppercase;">Total ({{ currency_symbol() }})</span>
                    <div style="text-align: right;">
                        <div style="font-size: 26px; font-weight: 900; color: #FA2C19;" id="coTotalText">{{ currency_symbol() }} 0.00</div>
                        <div style="font-size: 10px; color: #888;">VAT & Delivery Summary</div>
                    </div>
                </div>

                <!-- Big Place Order Submit Button -->
                <button type="submit" id="btnPlaceOrder" style="width: 100%; height: 50px; background: #000000; color: #ffffff; font-weight: 800; font-size: 15px; letter-spacing: 0.5px; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px; text-transform: uppercase; transition: background 0.2s;" onmouseover="this.style.background='#222'" onmouseout="this.style.background='#000'">
                    <i class="fa-solid fa-lock"></i>
                    <span>PLACE ORDER NOW</span>
                </button>

                <!-- Security & Returns Trust Guarantee -->
                <div style="margin-top: 18px; text-align: center; font-size: 11px; color: #767676; line-height: 1.6;">
                    <div>🛡️ <strong>100% Safe & Secure Checkout</strong></div>
                    <div>7-Day Easy Returns • Cash On Delivery Supported</div>
                </div>
            </div>

        </div>
    </form>

</div>
@endsection

@push('styles')
<style>
    .co-container { max-width: 1240px; margin: 0 auto; padding: 24px 20px 80px; }
    .co-steps-bar { display: flex; justify-content: center; align-items: center; gap: 14px; margin-bottom: 28px; font-size: 13px; flex-wrap: wrap; }
    .co-step-item { display: flex; align-items: center; gap: 6px; white-space: nowrap; }
    .co-step-num { width: 22px; height: 22px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; flex-shrink: 0; }
    .co-step-line { width: 32px; height: 1px; }
    .co-alert-banner { background: #FFF7F5; border: 1px solid #FFE4DE; padding: 12px 18px; border-radius: 4px; margin-bottom: 22px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 6px 12px; }
    .co-main-grid { display: grid; grid-template-columns: minmax(0, 1fr) 400px; gap: 36px; align-items: start; }
    .co-card { background: #fff; border: 1px solid #e5e5e5; border-radius: 4px; padding: 24px; min-width: 0; }
    .co-summary-card { position: sticky; top: 90px; background: #fff; border: 1px solid #e5e5e5; border-radius: 4px; padding: 24px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); min-width: 0; }
    .co-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .co-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }

    @media (max-width: 900px) {
        .co-main-grid { grid-template-columns: 1fr; gap: 22px; }
        .co-summary-card { position: static; padding: 18px; }
    }
    @media (max-width: 640px) {
        .co-container { padding: 14px 12px 56px; }
        .co-steps-bar { gap: 8px; font-size: 11.5px; margin-bottom: 18px; }
        .co-step-line { width: 14px; }
        .co-step-num { width: 20px; height: 20px; font-size: 10px; }
        .co-card { padding: 16px 14px; }
        .co-grid-2, .co-grid-3 { grid-template-columns: 1fr; gap: 12px; }
    }
</style>
@endpush

@push('scripts')
<script>
    let checkoutCart = [];
    let checkoutDiscountRate = 0;
    let checkoutCouponCode = '';
    let checkoutUsePoints = false;
    let shippingCharge = DEFAULT_SHIPPING_FEE;

    document.addEventListener('DOMContentLoaded', () => {
        loadCheckoutData();
    });

    function loadCheckoutData() {
        try {
            checkoutCart = JSON.parse(localStorage.getItem('shein_cart') || '[]');
        } catch(e) {
            checkoutCart = [];
        }

        // If cart is empty, populate with sample products so the checkout is fully testable!
        if (checkoutCart.length === 0) {
            checkoutCart = [
                {
                    id: 101,
                    name: "Aloruh Women's Elegant Chiffon Contrast Lace Blouse White",
                    price: 54.00,
                    size: 'M',
                    qty: 1,
                    image: '//img.ltwebstatic.com/v4/j/pi/2025/08/20/a7/175567516072f9ba261241443373b007e93789199a_thumbnail_405x552.jpg'
                },
                {
                    id: 102,
                    name: "Siren Gaze Casual Polka Dot Puff Sleeve Blouse",
                    price: 37.00,
                    size: 'S',
                    qty: 1,
                    image: '//img.ltwebstatic.com/v4/j/pi/2026/03/16/66/177362915988faee9b44a22773360a55cb6e92d2cb_thumbnail_405x552.jpg'
                }
            ];
            // Save so subsequent actions know
            localStorage.setItem('shein_cart', JSON.stringify(checkoutCart));
        }

        renderCheckoutPreview();
    }

    function renderCheckoutPreview() {
        const box = document.getElementById('checkoutItemsList');
        if (!box) return;

        let subtotal = 0;
        let html = '';

        checkoutCart.forEach(item => {
            const itemTotal = item.price * item.qty;
            subtotal += itemTotal;
            html += `
                <div style="display: flex; gap: 12px; margin-bottom: 14px; padding-bottom: 12px; border-bottom: 1px solid #f2f2f2; align-items: center;">
                    <img src="${item.image}" alt="${item.name}" style="width: 50px; height: 66px; object-fit: cover; border-radius: 2px;">
                    <div style="flex: 1; min-width: 0;">
                        <div style="font-size: 12px; font-weight: 600; color: #222; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">${item.name}</div>
                        <div style="font-size: 11px; color: #777; margin: 2px 0;">Size: <strong>${item.size || 'Free Size'}</strong> | Qty: <strong>${item.qty}</strong></div>
                        <div style="font-size: 13px; font-weight: 800; color: #000;">${CURRENCY} ${(item.price).toFixed(2)}</div>
                    </div>
                </div>
            `;
        });

        box.innerHTML = html;

        // Shipping calculation (free over FREE_SHIPPING_THRESHOLD)
        const freeShipLimit = FREE_SHIPPING_THRESHOLD;
        const actualShipping = (subtotal >= freeShipLimit || shippingCharge === 0) ? 0.00 : shippingCharge;

        const discVal = subtotal * checkoutDiscountRate;
        const ptsVal = (checkoutUsePoints && subtotal > 100) ? 50.00 : 0.00;
        const grandTotal = Math.max(0, subtotal - discVal - ptsVal + actualShipping);

        // Update UI Text
        document.getElementById('coSubtotalText').innerText = `${CURRENCY} ${subtotal.toFixed(2)}`;
        
        const cpRow = document.getElementById('coCouponRow');
        if (checkoutDiscountRate > 0) {
            cpRow.style.display = 'flex';
            document.getElementById('coCouponCodeName').innerText = checkoutCouponCode;
            document.getElementById('coCouponDiscountText').innerText = `-${CURRENCY} ${discVal.toFixed(2)}`;
        } else {
            cpRow.style.display = 'none';
        }

        const ptsRow = document.getElementById('coPointsRow');
        ptsRow.style.display = ptsVal > 0 ? 'flex' : 'none';

        document.getElementById('coShippingText').innerText = actualShipping === 0 ? 'FREE' : `${CURRENCY} ${actualShipping.toFixed(2)}`;
        document.getElementById('coTotalText').innerText = `${CURRENCY} ${grandTotal.toFixed(2)}`;

        // Sync hidden form inputs
        document.getElementById('inputCartItemsJson').value = JSON.stringify(checkoutCart);
        document.getElementById('inputOrderSubtotal').value = subtotal.toFixed(2);
        document.getElementById('inputOrderDiscount').value = (discVal + ptsVal).toFixed(2);
        document.getElementById('inputShippingFee').value = actualShipping.toFixed(2);
        document.getElementById('inputOrderTotal').value = grandTotal.toFixed(2);
    }

    function applyCheckoutCoupon() {
        const code = document.getElementById('checkoutCouponInput').value.trim().toUpperCase();
        if (!code) return;

        if (code === 'NEW15') {
            checkoutDiscountRate = 0.15;
            checkoutCouponCode = 'NEW15';
            showToast('🎉 15% OFF Coupon Applied!');
        } else if (code === 'NEW29') {
            checkoutDiscountRate = 0.29;
            checkoutCouponCode = 'NEW29';
            showToast('🎉 29% OFF Special Deal Applied!');
        } else if (code === 'NEW36') {
            checkoutDiscountRate = 0.36;
            checkoutCouponCode = 'NEW36';
            showToast('🎉 36% OFF Special Deal Applied!');
        } else if (code === 'NEW38') {
            checkoutDiscountRate = 0.38;
            checkoutCouponCode = 'NEW38';
            showToast('🎉 38% OFF Special Deal Applied!');
        } else if (code === 'BD10' || code === 'MY10' || code === 'SHEIN10') {
            checkoutDiscountRate = 0.10;
            checkoutCouponCode = code;
            showToast('🎉 10% OFF Coupon Applied!');
        } else if (code === 'BD20' || code === 'MY25') {
            checkoutDiscountRate = 0.20;
            checkoutCouponCode = code;
            showToast('🎉 20% OFF Coupon Applied!');
        } else if (code === 'BD25' || code === 'MY50') {
            checkoutDiscountRate = 0.25;
            checkoutCouponCode = code;
            showToast('🎉 25% OFF Coupon Applied!');
        } else {
            showToast(`❌ Coupon "${code}" is invalid.`);
            return;
        }
        renderCheckoutPreview();
    }

    function toggleCheckoutPoints(cb) {
        checkoutUsePoints = cb.checked;
        if (checkoutUsePoints) {
            showToast('🎁 350 ' + {!! json_encode(get_setting('com_name') ?: 'FAST IT') !!} + ' points applied (-' + CURRENCY + ' 50.00)');
        }
        renderCheckoutPreview();
    }

    function updateShippingOption(fee) {
        shippingCharge = fee;
        renderCheckoutPreview();
    }

    function selectPaymentBox(selectedId) {
        ['payOptCOD', 'payOptbKash', 'payOptNagad', 'payOptRocket', 'payOptCard'].forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                if (id === selectedId) {
                    el.style.border = '2px solid #000000';
                    el.style.background = '#fafafa';
                } else {
                    el.style.border = '1px solid #e0e0e0';
                    el.style.background = '#ffffff';
                }
            }
        });
    }

    function handleCheckoutSubmit(e) {
        // Clear cart in localStorage after placing order
        localStorage.removeItem('shein_cart');
        return true;
    }

    // GTM dataLayer & Meta Pixel: InitiateCheckout / begin_checkout
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            try {
                if (!checkoutCart || !checkoutCart.length) return;
                const _total = parseFloat(document.getElementById('inputOrderTotal')?.value || 0) || 0;
                const _items = checkoutCart.map(function(it) {
                    return {
                        item_id: String(it.id || ''),
                        item_name: String(it.name || ''),
                        price: parseFloat(it.price) || 0,
                        quantity: parseInt(it.qty, 10) || 1
                    };
                });
                window.dataLayer = window.dataLayer || [];
                window.dataLayer.push({ ecommerce: null });
                window.dataLayer.push({
                    event: 'begin_checkout',
                    ecommerce: {
                        currency: 'BDT',
                        value: _total,
                        items: _items
                    }
                });
                if (typeof fbq === 'function') {
                    fbq('track', 'InitiateCheckout', {
                        content_ids: _items.map(function(i) { return i.item_id; }),
                        content_type: 'product',
                        num_items: _items.reduce(function(s, i) { return s + i.quantity; }, 0),
                        value: _total,
                        currency: 'BDT'
                    });
                }
            } catch (_e) {}
        }, 250);
    });
</script>
@endpush

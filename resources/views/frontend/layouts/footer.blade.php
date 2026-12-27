@php
    $footerPagesBySection = collect();
    if (\Illuminate\Support\Facades\Schema::hasTable('pages')) {
        $footerPagesBySection = \App\Models\Page::active()
            ->orderBy('order_num')
            ->orderBy('id')
            ->get()
            ->groupBy('section');
    }

    $siteName = get_setting('com_name') ?: 'FaizansBD.com';

    $fallbackCompanyPages = [
        ['slug' => 'about-us', 'title' => 'About ' . $siteName],
        ['slug' => 'fashion-blogger', 'title' => 'Fashion Blogger'],
        ['slug' => 'social-responsibility', 'title' => 'Social Responsibility'],
        ['slug' => 'careers', 'title' => 'Careers'],
    ];

    $fallbackHelpPages = [
        ['slug' => 'shipping-info', 'title' => 'Shipping Info'],
        ['slug' => 'returns', 'title' => 'Returns'],
        ['slug' => 'refund', 'title' => 'Refund'],
        ['slug' => 'how-to-order', 'title' => 'How To Order'],
        ['slug' => 'how-to-track', 'title' => 'How To Track'],
        ['slug' => 'size-guide', 'title' => 'Size Guide'],
    ];

    $fallbackCarePages = [
        ['slug' => 'contact-us', 'title' => 'Contact Us'],
        ['slug' => 'payment-method', 'title' => 'Payment Method'],
        ['slug' => 'faq', 'title' => 'FAQ'],
    ];

    $fallbackLegalPages = [
        ['slug' => 'privacy-center', 'title' => 'Privacy Center'],
        ['slug' => 'privacy-cookie-policy', 'title' => 'Privacy & Cookie Policy'],
        ['slug' => 'terms-conditions', 'title' => 'Terms & Conditions'],
        ['slug' => 'marketplace-ip-rules', 'title' => 'Marketplace IP Rules'],
        ['slug' => 'ip-notice', 'title' => 'IP Notice'],
        ['slug' => 'imprint', 'title' => 'Imprint'],
        ['slug' => 'ad-choice', 'title' => 'Ad Choice'],
    ];

    $companyPages = $footerPagesBySection->get('company_info');
    $helpPages = $footerPagesBySection->get('help_support');
    $carePages = $footerPagesBySection->get('customer_care');
    $legalPages = $footerPagesBySection->get('legal');

    $socialItems = [
        ['key' => 'social_facebook', 'label' => 'Facebook', 'icon' => 'fa-brands fa-facebook-f'],
        ['key' => 'social_instagram', 'label' => 'Instagram', 'icon' => 'fa-brands fa-instagram'],
        ['key' => 'social_youtube', 'label' => 'YouTube', 'icon' => 'fa-brands fa-youtube'],
        ['key' => 'social_twitter', 'label' => 'Twitter / X', 'icon' => 'fa-brands fa-x-twitter'],
        ['key' => 'social_tiktok', 'label' => 'TikTok', 'icon' => 'fa-brands fa-tiktok'],
    ];
@endphp

<!-- ==========================================
     OFFICIAL FOOTER
     ========================================== -->
<footer class="shein-official-footer ftr-root">
    <div class="shein-wrap ftr-wrap">
        
        <!-- MAIN FOOTER TOP ROW (LEFT 3 COLUMNS + RIGHT FORMS & SOCIALS) -->
        <div class="ftr-top-row">
            
            <!-- LEFT 3 COLUMNS: NAVIGATION LINKS -->
            <div class="ftr-links-cols">
                
                <!-- 1. COMPANY INFO -->
                <div class="ftr-link-col">
                    <h4 style="font-size: 13px; font-weight: 800; color: #000000; text-transform: uppercase; margin: 0 0 16px; letter-spacing: 0.3px;">COMPANY INFO</h4>
                    <ul style="list-style: none; padding: 0; margin: 0; font-size: 13px; color: #333333; line-height: 2.15;">
                        @if($companyPages && $companyPages->count())
                            @foreach($companyPages as $fp)
                                <li><a href="{{ route('frontend.page', $fp->slug) }}" style="color: #333333; text-decoration: none;" onmouseover="this.style.color='#FA2C19'" onmouseout="this.style.color='#333333'">{{ $fp->title }}</a></li>
                            @endforeach
                        @else
                            @foreach($fallbackCompanyPages as $fp)
                                <li><a href="{{ route('frontend.page', $fp['slug']) }}" style="color: #333333; text-decoration: none;" onmouseover="this.style.color='#FA2C19'" onmouseout="this.style.color='#333333'">{{ $fp['title'] }}</a></li>
                            @endforeach
                        @endif
                    </ul>
                </div>

                <!-- 2. HELP & SUPPORT -->
                <div class="ftr-link-col">
                    <h4 style="font-size: 13px; font-weight: 800; color: #000000; text-transform: uppercase; margin: 0 0 16px; letter-spacing: 0.3px;">HELP & SUPPORT</h4>
                    <ul style="list-style: none; padding: 0; margin: 0; font-size: 13px; color: #333333; line-height: 2.15;">
                        @if($helpPages && $helpPages->count())
                            @foreach($helpPages as $fp)
                                <li><a href="{{ route('frontend.page', $fp->slug) }}" style="color: #333333; text-decoration: none;" onmouseover="this.style.color='#FA2C19'" onmouseout="this.style.color='#333333'">{{ $fp->title }}</a></li>
                            @endforeach
                        @else
                            @foreach($fallbackHelpPages as $fp)
                                <li><a href="{{ route('frontend.page', $fp['slug']) }}" style="color: #333333; text-decoration: none;" onmouseover="this.style.color='#FA2C19'" onmouseout="this.style.color='#333333'">{{ $fp['title'] }}</a></li>
                            @endforeach
                        @endif
                    </ul>
                </div>

                <!-- 3. CUSTOMER CARE -->
                <div class="ftr-link-col">
                    <h4 style="font-size: 13px; font-weight: 800; color: #000000; text-transform: uppercase; margin: 0 0 16px; letter-spacing: 0.3px;">CUSTOMER CARE</h4>
                    <ul style="list-style: none; padding: 0; margin: 0; font-size: 13px; color: #333333; line-height: 2.15;">
                        @if($carePages && $carePages->count())
                            @foreach($carePages as $fp)
                                <li><a href="{{ route('frontend.page', $fp->slug) }}" style="color: #333333; text-decoration: none;" onmouseover="this.style.color='#FA2C19'" onmouseout="this.style.color='#333333'">{{ $fp->title }}</a></li>
                            @endforeach
                        @else
                            @foreach($fallbackCarePages as $fp)
                                <li><a href="{{ route('frontend.page', $fp['slug']) }}" style="color: #333333; text-decoration: none;" onmouseover="this.style.color='#FA2C19'" onmouseout="this.style.color='#333333'">{{ $fp['title'] }}</a></li>
                            @endforeach
                        @endif
                    </ul>
                </div>

            </div>

            <!-- RIGHT SECTION: SOCIALS, APP, NEWSLETTER, PAYMENTS -->
            <div class="ftr-right-col">
                
                <!-- TOP ROW: FIND US ON & APP -->
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 22px; flex-wrap: wrap; gap: 20px;">
                    <!-- FIND US ON -->
                    <div>
                        <h4 style="font-size: 13px; font-weight: 800; color: #000000; text-transform: uppercase; margin: 0 0 12px; letter-spacing: 0.3px;">FIND US ON</h4>
                        <div style="display: flex; align-items: center; gap: 16px; font-size: 18px; color: #000000;">
                            @foreach($socialItems as $social)
                                @php
                                    $rawUrl = trim((string) get_setting($social['key']));
                                    $finalUrl = '';
                                    if ($rawUrl !== '') {
                                        $finalUrl = preg_match('~^https?://~i', $rawUrl) ? $rawUrl : 'https://' . ltrim($rawUrl, '/');
                                    }
                                @endphp
                                @if($finalUrl !== '')
                                    <a href="{{ $finalUrl }}" target="_blank" rel="noopener noreferrer" title="{{ $social['label'] }}" style="color: #000000; text-decoration: none;" onmouseover="this.style.color='#FA2C19'" onmouseout="this.style.color='#000000'"><i class="{{ $social['icon'] }}"></i></a>
                                @else
                                    <a href="#" onclick="event.preventDefault(); showToast('{{ $social['label'] }} link is not configured yet in Admin Settings.')" title="{{ $social['label'] }}" style="color: #999999; text-decoration: none;"><i class="{{ $social['icon'] }}"></i></a>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <!-- APP -->
                    <div>
                        <h4 style="font-size: 13px; font-weight: 800; color: #000000; text-transform: uppercase; margin: 0 0 12px; letter-spacing: 0.3px;">APP</h4>
                        <div style="display: flex; align-items: center; gap: 14px; font-size: 20px; color: #000000;">
                            <a href="#" onclick="showToast('{{ get_setting('com_name') ?: 'FAST IT' }} App on iOS App Store')" title="Download iOS App" style="color: #000000; text-decoration: none;"><i class="fa-brands fa-apple"></i></a>
                            <a href="#" onclick="showToast('{{ get_setting('com_name') ?: 'FAST IT' }} App on Google Play Store')" title="Download Android App" style="color: #000000; text-decoration: none;"><i class="fa-brands fa-android"></i></a>
                        </div>
                    </div>
                </div>

                <!-- SIGN UP FOR STYLE NEWS -->
                <div style="margin-bottom: 24px;">
                    <h4 style="font-size: 13px; font-weight: 800; color: #000000; text-transform: uppercase; margin: 0 0 12px; letter-spacing: 0.3px;">SIGN UP FOR {{ strtoupper(get_setting('com_name') ?: 'FAST IT') }} STYLE NEWS</h4>
                    
                    <!-- Form 1: Email Address -->
                    <form onsubmit="event.preventDefault(); showToast('Thank you for subscribing to {{ get_setting('com_name') ?: 'FAST IT' }} Style News!'); this.reset();" class="ftr-sub-form" style="margin-bottom: 10px;">
                        <input type="email" placeholder="Your Email Address" required class="ftr-sub-input">
                        <button type="submit" class="ftr-sub-btn" onmouseover="this.style.background='#222'" onmouseout="this.style.background='#000'">Subscribe</button>
                    </form>

                    <!-- Form 2: Phone number for SMS -->
                    <form onsubmit="event.preventDefault(); showToast('Thank you for subscribing to {{ get_setting('com_name') ?: 'FAST IT' }} SMS Alerts!'); this.reset();" class="ftr-sub-form" style="margin-bottom: 10px;">
                        <div class="ftr-sub-prefix">
                            <span>BD +880</span>
                            <i class="fa-solid fa-caret-down" style="font-size: 10px; color: #666666;"></i>
                        </div>
                        <input type="tel" placeholder="Your phone number for SMS" required class="ftr-sub-input" style="border-left: none;">
                        <button type="submit" class="ftr-sub-btn" onmouseover="this.style.background='#222'" onmouseout="this.style.background='#000'">Subscribe</button>
                    </form>

                    <!-- Form 3: WhatsApp Account -->
                    <form onsubmit="event.preventDefault(); showToast('Thank you for subscribing to {{ get_setting('com_name') ?: 'FAST IT' }} WhatsApp Updates!'); this.reset();" class="ftr-sub-form">
                        <div class="ftr-sub-prefix">
                            <span>BD +880</span>
                            <i class="fa-solid fa-caret-down" style="font-size: 10px; color: #666666;"></i>
                        </div>
                        <input type="tel" placeholder="WhatsApp Account" required class="ftr-sub-input" style="border-left: none;">
                        <button type="submit" class="ftr-sub-btn" onmouseover="this.style.background='#222'" onmouseout="this.style.background='#000'">Subscribe</button>
                    </form>
                </div>

                <!-- WE ACCEPT (PAYMENT BADGES) -->
                <div>
                    <h4 style="font-size: 13px; font-weight: 800; color: #000000; text-transform: uppercase; margin: 0 0 12px; letter-spacing: 0.3px;">WE ACCEPT</h4>
                    
                    <!-- Row of 15 Official Payment Badges -->
                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 7px; margin-bottom: 12px;">
                        
                        <!-- 1. CASH ON DELIVERY -->
                        <div title="Cash On Delivery" style="height: 24px; padding: 0 6px; background: #4DB6AC; color: #ffffff; border-radius: 2px; display: inline-flex; align-items: center; gap: 4px; font-size: 10px; font-weight: 800; letter-spacing: -0.2px;">
                            <i class="fa-solid fa-money-bill-wave" style="font-size: 11px;"></i>
                            <span>CASH</span>
                        </div>

                        <!-- 2. VISA -->
                        <div title="Visa" style="height: 24px; width: 38px; background: #0D2B82; color: #ffffff; border-radius: 2px; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 900; font-style: italic; letter-spacing: 0.5px;">
                            VISA
                        </div>

                        <!-- 3. MASTERCARD -->
                        <div title="Mastercard" style="height: 24px; width: 36px; background: #ffffff; border: 1px solid #e0e0e0; border-radius: 2px; display: inline-flex; align-items: center; justify-content: center;">
                            <svg width="24" height="15" viewBox="0 0 24 15">
                                <circle cx="8" cy="7.5" r="6.5" fill="#EB001B"/>
                                <circle cx="16" cy="7.5" r="6.5" fill="#F79E1B"/>
                                <path d="M12 2.6a6.5 6.5 0 0 1 0 9.8 6.5 6.5 0 0 1 0-9.8z" fill="#FF5F00"/>
                            </svg>
                        </div>

                        <!-- 4. MAESTRO -->
                        <div title="Maestro" style="height: 24px; width: 36px; background: #ffffff; border: 1px solid #e0e0e0; border-radius: 2px; display: inline-flex; align-items: center; justify-content: center;">
                            <svg width="24" height="15" viewBox="0 0 24 15">
                                <circle cx="8" cy="7.5" r="6.5" fill="#00A2E5"/>
                                <circle cx="16" cy="7.5" r="6.5" fill="#EB001B"/>
                            </svg>
                        </div>

                        <!-- 5. AMERICAN EXPRESS -->
                        <div title="American Express" style="height: 24px; width: 44px; background: #0070CE; color: #ffffff; border-radius: 2px; display: inline-flex; align-items: center; justify-content: center; font-size: 8px; font-weight: 800; letter-spacing: -0.3px; line-height: 1; text-align: center;">
                            AMERICAN<br>EXPRESS
                        </div>

                        <!-- 6. DINERS CLUB -->
                        <div title="Diners Club" style="height: 24px; width: 42px; background: #004A97; color: #ffffff; border-radius: 2px; display: inline-flex; align-items: center; justify-content: center; font-size: 8px; font-weight: 800; letter-spacing: -0.2px;">
                            Diners Club
                        </div>

                        <!-- 7. DISCOVER -->
                        <div title="Discover" style="height: 24px; width: 44px; background: #ffffff; border: 1px solid #e0e0e0; border-radius: 2px; display: inline-flex; align-items: center; justify-content: center; font-size: 9px; font-weight: 800; color: #FF6600;">
                            DISCOVER
                        </div>

                        <!-- 8. UNIONPAY -->
                        <div title="UnionPay" style="height: 24px; width: 38px; background: #D91D2A; color: #ffffff; border-radius: 2px; display: inline-flex; align-items: center; justify-content: center; font-size: 8px; font-weight: 800;">
                            UnionPay
                        </div>

                        <!-- 9. PAYPAL -->
                        <div title="PayPal" style="height: 24px; width: 40px; background: #ffffff; border: 1px solid #e0e0e0; border-radius: 2px; display: inline-flex; align-items: center; justify-content: center; color: #003087; font-size: 13px; font-weight: 800;">
                            <i class="fa-brands fa-paypal"></i>
                        </div>

                        <!-- 10. bKash -->
                        <div title="bKash" style="height: 24px; padding: 0 8px; background: #E2136E; color: #ffffff; border-radius: 2px; display: inline-flex; align-items: center; justify-content: center; font-size: 10px; font-weight: 800;">
                            bKash
                        </div>

                        <!-- 11. Nagad -->
                        <div title="Nagad" style="height: 24px; padding: 0 8px; background: #F7941D; color: #ffffff; border-radius: 2px; display: inline-flex; align-items: center; justify-content: center; font-size: 10px; font-weight: 900; letter-spacing: 0.3px;">
                            Nagad
                        </div>

                        <!-- 12. Rocket -->
                        <div title="Rocket" style="height: 24px; padding: 0 8px; background: #8C3494; color: #ffffff; border-radius: 2px; display: inline-flex; align-items: center; justify-content: center; font-size: 10px; font-weight: 800;">
                            Rocket
                        </div>

                        <!-- 13. SSLCommerz -->
                        <div title="SSLCommerz" style="height: 24px; padding: 0 6px; background: #005BAA; color: #ffffff; border-radius: 2px; display: inline-flex; align-items: center; justify-content: center; font-size: 9px; font-weight: 800;">
                            SSLCommerz
                        </div>

                        <!-- 14. Google Pay -->
                        <div title="Google Pay" style="height: 24px; padding: 0 6px; background: #ffffff; border: 1px solid #e0e0e0; color: #333333; border-radius: 2px; display: inline-flex; align-items: center; gap: 2px; font-size: 10px; font-weight: 700;">
                            <i class="fa-brands fa-google-pay" style="font-size: 17px;"></i>
                        </div>

                        <!-- 15. Apple Pay -->
                        <div title="Apple Pay" style="height: 24px; padding: 0 6px; background: #ffffff; border: 1px solid #e0e0e0; color: #000000; border-radius: 2px; display: inline-flex; align-items: center; gap: 2px; font-size: 10px; font-weight: 700;">
                            <i class="fa-brands fa-apple-pay" style="font-size: 18px;"></i>
                        </div>

                    </div>

                    <!-- TRUST & SECURITY BADGES (TRUSTe & DMCA) -->
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <!-- TRUSTe Badge -->
                        <div style="height: 18px; padding: 0 6px; border: 1px solid #00509d; border-radius: 2px; background: #00509d; color: #ffffff; font-size: 9px; font-weight: 800; display: inline-flex; align-items: center; gap: 3px;">
                            <i class="fa-solid fa-check" style="font-size: 9px;"></i>
                            <span>TRUSTe</span>
                        </div>

                        <!-- DMCA Protected Badge -->
                        <div style="height: 18px; padding: 0 6px; border: 1px solid #333333; border-radius: 2px; background: #111111; color: #ffffff; font-size: 9px; font-weight: 800; display: inline-flex; align-items: center; gap: 3px;">
                            <i class="fa-solid fa-shield-halved" style="font-size: 9px; color: #FA2C19;"></i>
                            <span>DMCA</span>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <!-- BOTTOM LEGAL & COPYRIGHT ROW -->
        <div style="margin-top: 45px; font-size: 11px; color: #666666; line-height: 1.8;">
            <div>©2009-{{ date('Y') }} {{ get_setting('com_name') ?: 'FAST IT' }} All Rights Reserved</div>
            <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 6px; margin-top: 4px;">
                @if($legalPages && $legalPages->count())
                    @foreach($legalPages as $idx => $lp)
                        @if($idx > 0)
                            <span style="color: #cccccc;">|</span>
                        @endif
                        <a href="{{ route('frontend.page', $lp->slug) }}" style="color: #666666; text-decoration: underline;" onmouseover="this.style.color='#000'" onmouseout="this.style.color='#666'">{{ $lp->title }}</a>
                    @endforeach
                @else
                    @foreach($fallbackLegalPages as $idx => $lp)
                        @if($idx > 0)
                            <span style="color: #cccccc;">|</span>
                        @endif
                        <a href="{{ route('frontend.page', $lp['slug']) }}" style="color: #666666; text-decoration: underline;" onmouseover="this.style.color='#000'" onmouseout="this.style.color='#666'">{{ $lp['title'] }}</a>
                    @endforeach
                @endif
                <i class="fa-solid fa-location-dot" style="margin-left: 4px; color: #000000; font-size: 12px;" title="Bangladesh"></i>
            </div>
        </div>

    </div>

    <!-- FLOATING RIGHT-SIDE ACTION BUTTONS (FEEDBACK & SCROLL TO TOP) -->
    <div class="ftr-floating-btns">
        <!-- Survey / Feedback Button -->
        <button type="button" onclick="showToast('Customer Feedback Survey: We value your experience!')" title="Feedback" class="ftr-float-btn">
            <i class="fa-regular fa-comment-dots"></i>
        </button>

        <!-- Back to Top Button -->
        <button type="button" onclick="window.scrollTo({top: 0, behavior: 'smooth'})" title="Back to top" class="ftr-float-btn">
            <i class="fa-solid fa-arrow-up"></i>
        </button>
    </div>
</footer>

<style>
    .ftr-root { background: #ffffff; padding: 48px 0 32px; border-top: 1px solid #eeeeee; font-family: var(--shein-font), -apple-system, sans-serif; position: relative; }
    .ftr-wrap { max-width: 1440px; margin: 0 auto; padding: 0 24px; box-sizing: border-box; }
    .ftr-top-row { display: flex; justify-content: space-between; gap: 40px; flex-wrap: wrap; }
    .ftr-links-cols { display: flex; gap: 60px; flex-wrap: wrap; }
    .ftr-link-col { min-width: 135px; }
    .ftr-right-col { flex: 1; min-width: 0; width: 100%; max-width: 580px; }
    .ftr-sub-form { display: flex; height: 38px; width: 100%; box-sizing: border-box; }
    .ftr-sub-prefix { display: flex; align-items: center; gap: 5px; padding: 0 10px; background: #fff; border: 1px solid #e0e0e0; border-right: none; font-size: 12px; font-weight: 600; color: #222; cursor: pointer; white-space: nowrap; flex-shrink: 0; }
    .ftr-sub-input { flex: 1; min-width: 0; height: 100%; border: 1px solid #e0e0e0; border-right: none; padding: 0 12px; font-size: 13px; font-family: inherit; color: #222; outline: none; background: #fff; box-sizing: border-box; }
    .ftr-sub-btn { width: 118px; flex-shrink: 0; height: 100%; background: #000; color: #fff; font-weight: 800; font-size: 12.5px; border: none; cursor: pointer; text-transform: capitalize; letter-spacing: 0.2px; transition: background 0.2s; }
    .ftr-floating-btns { position: fixed; right: 16px; bottom: 28px; display: flex; flex-direction: column; gap: 8px; z-index: 999; }
    .ftr-float-btn { width: 40px; height: 40px; background: #fff; border: 1px solid #e0e0e0; box-shadow: 0 4px 12px rgba(0,0,0,0.1); border-radius: 4px; display: flex; align-items: center; justify-content: center; cursor: pointer; color: #333; font-size: 16px; transition: transform 0.2s; }
    .ftr-float-btn:hover { transform: scale(1.08); }

    @media (max-width: 900px) {
        .ftr-root { padding: 32px 0 24px; }
        .ftr-wrap { padding: 0 14px; }
        .ftr-top-row { flex-direction: column; gap: 28px; }
        .ftr-links-cols { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; width: 100%; }
        .ftr-link-col { min-width: 0; }
        .ftr-right-col { max-width: 100%; }
        .ftr-floating-btns { bottom: 112px; right: 10px; gap: 6px; }
        .ftr-float-btn { width: 34px; height: 34px; font-size: 13px; }
    }

    @media (max-width: 640px) {
        .ftr-links-cols { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px 14px; }
        .ftr-sub-btn { width: 92px; font-size: 11.5px; }
        .ftr-sub-prefix { padding: 0 7px; font-size: 11px; }
        .ftr-sub-input { padding: 0 8px; font-size: 12px; }
    }
</style>

<!-- ==========================================
     OFFICIAL FAST IT 1:1 HEADER (DARK THEME)
     ========================================== -->
<header class="shein-official-header" id="sheinHeader" style="width: 100%; position: sticky; top: 0; z-index: 1000; background: #000000; box-shadow: 0 4px 15px rgba(0,0,0,0.25);">
    <!-- 1. TOP ANNOUNCEMENT TICKER -->
    <div class="shein-top-ticker hdr-ticker">
        <div class="hdr-ticker-left">
            <span class="hdr-ticker-badge">HOT</span>
            <span class="hdr-ticker-text">FREE SHIPPING ON ORDERS OVER {{ currency_symbol() }} 2,000 • 7-DAY EASY RETURNS • CASH ON DELIVERY</span>
        </div>
        <div class="hdr-ticker-right">
            <span style="display: flex; align-items: center; gap: 4px; cursor: pointer; color: #ffffff;" onclick="showToast('🇧🇩 Shipping to: Bangladesh | Currency: {{ currency_symbol() }}')">🇧🇩 BD / {{ currency_symbol() }}</span>
            <span style="display: flex; align-items: center; gap: 4px; cursor: pointer; color: #cccccc;" onclick="showToast('24/7 ' + {!! json_encode(get_setting('com_name') ?: 'FAST IT') !!} + ' Customer Help Center')"><i class="fa-regular fa-circle-question"></i> Help</span>
        </div>
    </div>

    <!-- 2. MAIN HEADER BAR (BLACK BACKGROUND & WHITE ICONS/LOGO) -->
    <div style="background: #000000; border-bottom: 1px solid rgba(255,255,255,0.12);">
        <div class="shein-wrap hdr-main-row">
            <!-- Mobile Only: Left Icons (Hamburger + Message) -->
            <div class="m-hdr-left-icons">
                <button type="button" onclick="openMobileCatDrawer()" aria-label="Open menu" class="m-hdr-icon-btn">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <a href="{{ route('frontend.page', 'contact-us') }}" aria-label="Contact us" class="m-hdr-icon-btn">
                    <i class="fa-regular fa-envelope"></i>
                </a>
            </div>

            <!-- Brand Logo (Dynamic System Logo) -->
            <div class="hdr-logo-col">
                @php
                    $sysLogo = get_setting('system_logo');
                    $invLogo = get_setting('inv_logo');
                    $logoFile = null;
                    if (!empty($sysLogo) && file_exists(public_path('uploads/logo/' . $sysLogo))) {
                        $logoFile = $sysLogo;
                    } elseif (!empty($invLogo) && file_exists(public_path('uploads/logo/' . $invLogo))) {
                        $logoFile = $invLogo;
                    }
                    $companyName = get_setting('com_name') ?: 'FAST IT';
                @endphp

                @if($logoFile)
                    <a href="{{ route('frontend.home') }}" title="{{ $companyName }}" style="display: inline-flex; align-items: center; text-decoration: none;">
                        <img src="{{ asset('uploads/logo/' . $logoFile) }}" 
                             alt="{{ $companyName }}" 
                             class="hdr-logo-img">
                    </a>
                @else
                    <a href="{{ route('frontend.home') }}" title="{{ $companyName }}" class="hdr-logo-text">
                        <span>{{ $companyName }}</span>
                    </a>
                @endif
            </div>

            <!-- Search Form -->
            <div class="hdr-search-col">
                <form action="{{ route('frontend.search') }}" method="GET" class="hdr-search-form">
                    <input type="search" id="headerSearchBox" name="q" value="{{ request('q') }}" placeholder="Search dresses, tops, swimwear, shoes..." autocomplete="off" class="hdr-search-input">
                    
                    <button type="button" onclick="showToast('Visual Search: Upload an outfit photo to find similar styles')" title="Search by image" class="hdr-search-cam">
                        <i class="fa-solid fa-camera"></i>
                    </button>

                    <button type="submit" class="hdr-search-btn">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </form>

                <!-- Search Suggestions Dropdown -->
                <div id="search-suggestions" style="display: none; position: absolute; top: 100%; left: 0; right: 0; background: #ffffff; border: 1px solid #eeeeee; box-shadow: 0 10px 25px rgba(0,0,0,0.3); padding: 16px; border-radius: 4px; z-index: 1005; margin-top: 4px;">
                    <div style="font-size: 11px; font-weight: 800; color: #999999; text-transform: uppercase; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center;">
                        <span>🔥 Trending Searches</span>
                    </div>
                    <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                        <a href="{{ route('frontend.search', ['q' => 'dress']) }}" style="background: #FFF1F0; color: #FA2C19; font-weight: 700; font-size: 12px; padding: 6px 14px; border-radius: 14px; border: 1px solid #FFE4DE;">👗 Dresses</a>
                        <a href="{{ route('frontend.search', ['q' => 'blouse']) }}" style="background: #f7f7f7; color: #333333; font-size: 12px; padding: 6px 14px; border-radius: 14px;">Tops & Blouses</a>
                        <a href="{{ route('frontend.search', ['q' => 'beachwear']) }}" style="background: #f7f7f7; color: #333333; font-size: 12px; padding: 6px 14px; border-radius: 14px;">Swimwear</a>
                        <a href="{{ route('frontend.search', ['q' => 'y2k']) }}" style="background: #FFF1F0; color: #FA2C19; font-weight: 700; font-size: 12px; padding: 6px 14px; border-radius: 14px; border: 1px solid #FFE4DE;">✨ Y2K Chic</a>
                        <a href="{{ route('frontend.search', ['q' => 'jeans']) }}" style="background: #f7f7f7; color: #333333; font-size: 12px; padding: 6px 14px; border-radius: 14px;">Wide Leg Jeans</a>
                        <a href="{{ route('frontend.search', ['q' => 'shoes']) }}" style="background: #f7f7f7; color: #333333; font-size: 12px; padding: 6px 14px; border-radius: 14px;">Heels & Sandals</a>
                        <a href="{{ route('frontend.search', ['q' => 'jewelry']) }}" style="background: #f7f7f7; color: #333333; font-size: 12px; padding: 6px 14px; border-radius: 14px;">Jewelry</a>
                    </div>
                </div>
            </div>

            <!-- Action Tools Icons (White Color) -->
            <div class="hdr-icons-col">
                <!-- Mobile Only: Search Toggle Icon -->
                <button type="button" onclick="toggleMobileSearchBar()" aria-label="Search" class="m-hdr-search-toggle hdr-icon-link" style="background: transparent; border: none; padding: 0; cursor: pointer;">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>

                <!-- User Account (desktop only; mobile uses bottom "Me" tab) -->
                <div class="bsc-user-container hdr-icon-desktop-only" style="position: relative; cursor: pointer;">
                    <a href="{{ route('frontend.login') }}" class="hdr-icon-link" title="Account">
                        <i class="fa-regular fa-user"></i>
                    </a>
                    <!-- Flyout Dropdown -->
                    <div class="bsc-user-container__dropdown" id="sheinUserDropdown" style="display: none; position: absolute; top: 100%; right: 0; width: 230px; max-width: 90vw; background: #ffffff; box-shadow: 0 10px 25px rgba(0,0,0,0.25); border: 1px solid #eeeeee; padding: 16px; z-index: 1003; margin-top: 10px; border-radius: 2px;">
                        <a href="{{ route('frontend.login') }}" style="display: block; background: #000000; color: #ffffff; text-align: center; padding: 10px 0; font-weight: 800; font-size: 12px; text-transform: uppercase; margin-bottom: 12px; letter-spacing: 0.5px;">SIGN IN / REGISTER</a>
                        <div style="display: flex; flex-direction: column; gap: 4px; font-size: 12px; color: #333333;">
                            <a href="{{ route('frontend.wishlist') }}" style="padding: 6px 0; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f5f5f5;"><span><i class="fa-regular fa-heart" style="margin-right: 8px;"></i> My Wishlist</span> <span style="color: #FA2C19; font-weight: 700;">❤️</span></a>
                            <a href="{{ route('frontend.cart') }}" style="padding: 6px 0; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f5f5f5;"><span><i class="fa-solid fa-bag-shopping" style="margin-right: 8px;"></i> Shopping Bag</span></a>
                            <a href="{{ route('frontend.category', 'sale') }}" style="padding: 6px 0; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f5f5f5; color: #FA2C19; font-weight: 700;"><span><i class="fa-solid fa-fire" style="margin-right: 8px;"></i> Flash Sale</span></a>
                            <a href="{{ route('frontend.login') }}" style="padding: 6px 0; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f5f5f5;"><span><i class="fa-solid fa-ticket" style="margin-right: 8px;"></i> My Coupons</span></a>
                            <a href="{{ url('/login') }}" style="padding: 8px 0; display: flex; justify-content: space-between; align-items: center; color: #666666; font-size: 11px; font-weight: 700;"><span><i class="fa-solid fa-lock" style="margin-right: 8px;"></i> Staff ERP Portal</span> <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Wishlist -->
                <a href="{{ route('frontend.wishlist') }}" style="position: relative;" class="hdr-icon-link hdr-icon-wish" title="Wishlist">
                    <i class="fa-regular fa-heart"></i>
                    <span id="navWishlistBadge" class="hdr-badge-num">0</span>
                </a>

                <!-- Bag / Cart (placed after heart on mobile like m.shein.com) -->
                <div style="position: relative; cursor: pointer;" onclick="openCartDrawer()" class="hdr-icon-bag" title="Shopping Bag">
                    <span class="hdr-icon-link">
                        <i class="fa-solid fa-bag-shopping"></i>
                    </span>
                    <span class="bsc-cart-num hdr-badge-num" id="navCartBadge">0</span>
                </div>

                <!-- Virtual Support Robot (hide on narrow phones to keep header clean) -->
                <div class="hdr-icon-desktop-only hdr-icon-link" style="cursor: pointer;" onclick="showToast({!! json_encode((get_setting('com_name') ?: 'FAST IT') . ' 24/7 Virtual Support: How can we assist you today?') !!})" title="Customer Support">
                    <i class="fa-solid fa-robot"></i>
                </div>

                <!-- Region / Language Selector (hide on narrow phones) -->
                <div class="hdr-icon-desktop-only hdr-icon-link" style="cursor: pointer;" onclick="showToast('Region: 🇧🇩 Bangladesh | Currency: {{ currency_symbol() }} | English')" title="Language and Currency">
                    <i class="fa-solid fa-globe"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. SECONDARY CATEGORY NAVIGATION STRIP (BLACK BACKGROUND & WHITE FONT) -->
    <div style="background: #000000; border-bottom: 1px solid rgba(255,255,255,0.15); position: relative;">
        <div class="shein-wrap hdr-cat-strip">
            <!-- Categories Dropdown Button -->
            <button type="button" class="first-cate hdr-cat-btn" id="sheinCatBtn" onclick="toggleCategoriesMenu()">
                <span style="color: #ffffff;">Categories</span>
                <i class="fa-solid fa-chevron-down" id="sheinCatChevron" style="font-size: 11px; color: #ffffff; transition: transform 0.2s;"></i>
            </button>

            @php
                $navCategories = \App\Models\Category::where('name', '!=', 'General')
                    ->with(['subCategories' => function($q) {
                        $q->orderBy('order_num', 'asc')->orderBy('id', 'asc')
                          ->with(['childCategories' => function($cq) {
                              $cq->orderBy('order_num', 'asc')->orderBy('id', 'asc');
                          }]);
                    }])
                    ->orderBy('order_num', 'asc')
                    ->orderBy('id', 'asc')
                    ->get();

                $hasJustForYou = $navCategories->contains(fn($c) => \Illuminate\Support\Str::contains(strtolower($c->name), 'just for you') || strtolower($c->slug ?? '') === 'just-for-you');
                $hasSale = $navCategories->contains(fn($c) => \Illuminate\Support\Str::contains(strtolower($c->name), 'sale') || strtolower($c->slug ?? '') === 'sale');
            @endphp

            <!-- Categories Mega Menu Flyout (2-Tier with Circular Subcategory Thumbnails) -->
            <div id="sheinCategoriesFlyout" class="hdr-mega-flyout" style="display: {{ request('show_menu') ? 'block' : 'none' }};">
                <div class="hdr-mega-inner">
                    
                    <!-- Left Column: Primary Categories List -->
                    <div class="mega-cat-sidebar">
                        @if(!$hasJustForYou)
                            <a href="{{ route('frontend.category', 'just-for-you') }}"
                               style="display: flex; align-items: center; justify-content: space-between; padding: 11px 18px; font-size: 13px; font-weight: 700; color: #333333; text-decoration: none; border-left: 3px solid transparent;">
                                <span>Just for You</span>
                                <i class="fa-solid fa-chevron-right" style="font-size: 10px; color: #cccccc;"></i>
                            </a>
                        @endif
                        @if(!$hasSale)
                            <a href="{{ route('frontend.category', 'sale') }}"
                               style="display: flex; align-items: center; justify-content: space-between; padding: 11px 18px; font-size: 13px; font-weight: 800; color: #FA2C19; text-decoration: none; border-left: 3px solid transparent;">
                                <span style="display: flex; align-items: center; gap: 6px;">Sale 🔥 <span style="font-size: 9px; font-weight: 800; background: #FA2C19; color: #fff; padding: 1px 4px; border-radius: 2px;">HOT</span></span>
                                <i class="fa-solid fa-chevron-right" style="font-size: 10px; color: #FA2C19;"></i>
                            </a>
                        @endif
                        @foreach($navCategories as $catIndex => $navCat)
                            @php
                                $isFirst = ($catIndex === 0);
                                $isHot = ($navCat->badge || \Illuminate\Support\Str::contains(strtolower($navCat->name), 'sale'));
                            @endphp
                            <a href="javascript:void(0)" 
                               class="mega-cat-link {{ $isFirst ? 'active' : '' }}" 
                               onmouseenter="showMegaTab('{{ $navCat->id }}', this)" 
                               onclick="showMegaTab('{{ $navCat->id }}', this)" 
                               style="display: flex; align-items: center; justify-content: space-between; padding: 11px 18px; font-size: 13px; font-weight: {{ $isFirst ? '700' : '500' }}; color: {{ $isHot ? '#FA2C19' : '#333333' }}; background: {{ $isFirst ? '#f0f0f0' : 'transparent' }}; text-decoration: none; border-left: 3px solid {{ $isFirst ? '#000000' : 'transparent' }};">
                                <span style="display: flex; align-items: center; gap: 6px;">
                                    {{ $navCat->name }}
                                    @if($navCat->badge)
                                        <span style="font-size: 9px; font-weight: 800; background: #FA2C19; color: #ffffff; padding: 1px 4px; border-radius: 2px;">{{ $navCat->badge }}</span>
                                    @endif
                                </span>
                                <i class="fa-solid fa-chevron-right" style="font-size: 10px; color: {{ $isHot ? '#FA2C19' : ($isFirst ? '#888888' : '#cccccc') }};"></i>
                            </a>
                        @endforeach
                    </div>

                    <!-- Right Column: Subcategories Grid Panels -->
                    <div class="mega-cat-content">
                        @foreach($navCategories as $catIndex => $navCat)
                            @php
                                $isFirst = ($catIndex === 0);
                                $isHot = ($navCat->badge || \Illuminate\Support\Str::contains(strtolower($navCat->name), 'sale'));
                            @endphp
                            <div id="tab-{{ $navCat->id }}" class="mega-cat-panel" style="display: {{ $isFirst ? 'block' : 'none' }};">
                                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; border-bottom: 1px solid #f2f2f2; padding-bottom: 10px; gap: 8px; flex-wrap: wrap;">
                                    <div style="display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 800; color: {{ $isHot ? '#FA2C19' : '#111111' }}; text-transform: uppercase; letter-spacing: 0.5px;">
                                        <i class="fa-solid {{ $isHot ? 'fa-fire' : 'fa-grip' }}" style="font-size: 14px;"></i>
                                        <span>{{ $navCat->name }}</span>
                                    </div>
                                    <a href="{{ route('frontend.category', $navCat->slug ?: $navCat->id) }}" style="font-size: 12px; color: #666666; text-decoration: none; font-weight: 600;">
                                        View All <i class="fa-solid fa-chevron-right" style="font-size: 10px;"></i>
                                    </a>
                                </div>

                                <div class="mega-sub-grid">
                                    @forelse($navCat->subCategories as $subItem)
                                        <div style="display: flex; flex-direction: column; align-items: center; text-align: center;">
                                            <a href="{{ route('frontend.category', $navCat->slug ?: $navCat->id) }}?subcategory={{ $subItem->id }}" style="display: flex; flex-direction: column; align-items: center; text-decoration: none; text-align: center;">
                                                <div style="width: 78px; height: 78px; border-radius: 50%; overflow: hidden; background: #F0EEEC; margin-bottom: 8px; border: 1px solid #f2f2f2; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.06)'" onmouseout="this.style.transform='scale(1)'">
                                                    <img src="{{ $subItem->image_url }}" alt="{{ $subItem->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                                </div>
                                                <span style="font-size: 12px; font-weight: 600; color: #222222; line-height: 1.25; max-width: 115px;">{{ $subItem->name }}</span>
                                            </a>
                                            @if($subItem->childCategories && $subItem->childCategories->count() > 0)
                                                <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 4px; margin-top: 5px; max-width: 140px;">
                                                    @foreach($subItem->childCategories as $childItem)
                                                        <a href="{{ route('frontend.category', $navCat->slug ?: $navCat->id) }}?childcategory={{ $childItem->id }}" style="font-size: 10px; color: #555; background: #f5f5f5; padding: 2px 6px; border-radius: 10px; text-decoration: none; border: 1px solid #eee;">
                                                            {{ $childItem->name }}
                                                        </a>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    @empty
                                        <div style="grid-column: span 4; text-align: center; color: #999999; padding: 40px 0; font-size: 13px;">
                                            <i class="fa-regular fa-folder-open" style="font-size: 28px; margin-bottom: 8px; display: block;"></i>
                                            No subcategories available yet
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Horizontal Scrollable Navigation Strip (White Links) -->
            <div class="hdr-cat-scroll-wrap">
                <div class="bs-nav__content-inner hdr-cat-scroll" id="categoryNavInner">
                    <a href="{{ route('frontend.home') }}" class="m-cat-all-tab {{ request()->routeIs('frontend.home') ? 'is-active' : '' }}">
                        All
                    </a>
                    @if(!$hasJustForYou)
                        <a href="{{ route('frontend.category', 'just-for-you') }}" class="hdr-cat-tab {{ request()->is('c/just-for-you') ? 'is-active' : '' }}" style="font-size: 12px; font-weight: 700; color: #ffffff; text-decoration: none; padding: 4px 0; flex-shrink: 0;">
                            Just for You
                        </a>
                    @endif
                    @if(!$hasSale)
                        <a href="{{ route('frontend.category', 'sale') }}" class="hdr-cat-tab {{ request()->is('c/sale') ? 'is-active' : '' }}" style="font-size: 12px; font-weight: 900; color: #FA2C19; text-decoration: none; padding: 4px 0; flex-shrink: 0;">
                            Sale 🔥
                        </a>
                    @endif
                    @foreach($navCategories as $cat)
                        @php
                            $catSlug = $cat->slug ?: $cat->id;
                            $isHot = ($cat->badge || \Illuminate\Support\Str::contains(strtolower($cat->name), 'sale'));
                            $isActiveCat = request()->is('c/' . $catSlug);
                        @endphp
                        <a href="{{ route('frontend.category', $catSlug) }}" class="hdr-cat-tab {{ $isActiveCat ? 'is-active' : '' }}" style="font-size: 12px; font-weight: {{ $isHot ? '900' : '700' }}; color: {{ $isHot ? '#FA2C19' : '#ffffff' }}; text-decoration: none; padding: 4px 0; flex-shrink: 0;">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Left / Right Scroll Controls (hidden on narrow mobile) -->
            <div class="hdr-cat-arrows">
                <button type="button" aria-label="Scroll left" onclick="scrollCatNav(-260)" style="width: 24px; height: 24px; border: none; background: rgba(255,255,255,0.18); border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; color: #ffffff; font-size: 11px;">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
                <button type="button" aria-label="Scroll right" onclick="scrollCatNav(260)" style="width: 24px; height: 24px; border: none; background: rgba(255,255,255,0.18); border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; color: #ffffff; font-size: 11px;">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Slide-Down Search Panel -->
    <div id="mobileSearchPanel" class="m-search-panel">
        <form action="{{ route('frontend.search') }}" method="GET" class="m-search-form">
            <i class="fa-solid fa-magnifying-glass" style="color: #888; font-size: 14px; margin-left: 12px;"></i>
            <input type="search" id="mobileSearchInput" name="q" value="{{ request('q') }}" placeholder="Search dresses, tops, shoes..." autocomplete="off">
            <button type="submit" class="m-search-go">Search</button>
            <button type="button" onclick="toggleMobileSearchBar(false)" class="m-search-cancel" aria-label="Close search">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </form>
        <div class="m-search-pills">
            <a href="{{ route('frontend.search', ['q' => 'dress']) }}">🔥 Dresses</a>
            <a href="{{ route('frontend.search', ['q' => 'tops']) }}">Tops</a>
            <a href="{{ route('frontend.search', ['q' => 'shoes']) }}">Shoes</a>
            <a href="{{ route('frontend.search', ['q' => 'bag']) }}">Bags</a>
            <a href="{{ route('frontend.category', 'sale') }}">Sale</a>
        </div>
    </div>
</header>

<!-- Mobile Slide-Out Category Drawer (triggered by ≡ icon) -->
<div id="mobileDrawerBackdrop" class="m-drawer-backdrop" onclick="closeMobileCatDrawer()"></div>
<aside id="mobileCatDrawer" class="m-cat-drawer" aria-label="Categories menu">
    <div class="m-drawer-head">
        <span style="font-weight: 900; font-size: 15px; letter-spacing: 0.6px;">{{ strtoupper($companyName) }}</span>
        <button type="button" onclick="closeMobileCatDrawer()" aria-label="Close menu" style="width: 32px; height: 32px; font-size: 20px; color: #333; display: flex; align-items: center; justify-content: center;">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <div class="m-drawer-body">
        <a href="{{ route('frontend.home') }}" class="m-drawer-quick-link">
            <span><i class="fa-solid fa-house" style="width: 20px;"></i> Shop Home</span>
            <i class="fa-solid fa-chevron-right"></i>
        </a>
        @if(!$hasJustForYou)
            <a href="{{ route('frontend.category', 'just-for-you') }}" class="m-drawer-quick-link">
                <span><i class="fa-solid fa-wand-magic-sparkles" style="width: 20px;"></i> Just for You</span>
                <i class="fa-solid fa-chevron-right"></i>
            </a>
        @endif
        @if(!$hasSale)
            <a href="{{ route('frontend.category', 'sale') }}" class="m-drawer-quick-link" style="color: #FA2C19; font-weight: 800;">
                <span><i class="fa-solid fa-fire" style="width: 20px;"></i> Flash Sale</span>
                <i class="fa-solid fa-chevron-right"></i>
            </a>
        @endif

        <div class="m-drawer-section-label">ALL CATEGORIES</div>
        @foreach($navCategories as $dCat)
            @php $dSlug = $dCat->slug ?: $dCat->id; @endphp
            <div class="m-drawer-cat-group">
                <div class="m-drawer-cat-row">
                    <a href="{{ route('frontend.category', $dSlug) }}" class="m-drawer-cat-link">
                        @if(!empty($dCat->image))
                            <img src="{{ $dCat->image_url }}" alt="{{ $dCat->name }}" class="m-drawer-cat-thumb">
                        @endif
                        <span>{{ $dCat->name }}</span>
                        @if($dCat->badge)
                            <span class="m-drawer-badge">{{ $dCat->badge }}</span>
                        @endif
                    </a>
                    @if($dCat->subCategories && $dCat->subCategories->count() > 0)
                        <button type="button" class="m-drawer-expand-btn" onclick="this.closest('.m-drawer-cat-group').classList.toggle('open')" aria-label="Toggle subcategories">
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                    @endif
                </div>
                @if($dCat->subCategories && $dCat->subCategories->count() > 0)
                    <div class="m-drawer-subs">
                        @foreach($dCat->subCategories as $dSub)
                            <a href="{{ route('frontend.category', $dSlug) }}?subcategory={{ $dSub->id }}" class="m-drawer-sub-link">
                                {{ $dSub->name }}
                            </a>
                            @if($dSub->childCategories && $dSub->childCategories->count() > 0)
                                <div class="m-drawer-children">
                                    @foreach($dSub->childCategories as $dChild)
                                        <a href="{{ route('frontend.category', $dSlug) }}?childcategory={{ $dChild->id }}" class="m-drawer-child-link">{{ $dChild->name }}</a>
                                    @endforeach
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach

        <div class="m-drawer-section-label">ACCOUNT & SUPPORT</div>
        <a href="{{ route('frontend.wishlist') }}" class="m-drawer-quick-link">
            <span><i class="fa-regular fa-heart" style="width: 20px;"></i> My Wishlist</span>
            <i class="fa-solid fa-chevron-right"></i>
        </a>
        <a href="{{ route('frontend.cart') }}" class="m-drawer-quick-link">
            <span><i class="fa-solid fa-bag-shopping" style="width: 20px;"></i> Shopping Bag</span>
            <i class="fa-solid fa-chevron-right"></i>
        </a>
        <a href="{{ route('frontend.login') }}" class="m-drawer-quick-link">
            <span><i class="fa-regular fa-user" style="width: 20px;"></i> Sign In / Register</span>
            <i class="fa-solid fa-chevron-right"></i>
        </a>
        <a href="{{ route('frontend.page', 'contact-us') }}" class="m-drawer-quick-link">
            <span><i class="fa-regular fa-envelope" style="width: 20px;"></i> Contact Us</span>
            <i class="fa-solid fa-chevron-right"></i>
        </a>
    </div>
</aside>

<script>
    function openMobileCatDrawer() {
        const d = document.getElementById('mobileCatDrawer');
        const b = document.getElementById('mobileDrawerBackdrop');
        if (d) d.classList.add('open');
        if (b) b.classList.add('open');
        document.body.style.overflow = 'hidden';
    }
    function closeMobileCatDrawer() {
        const d = document.getElementById('mobileCatDrawer');
        const b = document.getElementById('mobileDrawerBackdrop');
        if (d) d.classList.remove('open');
        if (b) b.classList.remove('open');
        document.body.style.overflow = '';
    }
    function toggleMobileSearchBar(forceState) {
        const panel = document.getElementById('mobileSearchPanel');
        if (!panel) return;
        const shouldOpen = typeof forceState === 'boolean' ? forceState : !panel.classList.contains('open');
        panel.classList.toggle('open', shouldOpen);
        if (shouldOpen) {
            setTimeout(() => {
                const inp = document.getElementById('mobileSearchInput');
                if (inp) inp.focus();
            }, 80);
        }
    }
</script>

<style>
    .hdr-ticker {
        background: #000000;
        color: #ffffff;
        font-size: 11px;
        font-weight: 600;
        min-height: 32px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 4px 20px;
        letter-spacing: 0.3px;
        border-bottom: 1px solid rgba(255,255,255,0.12);
        gap: 10px;
        box-sizing: border-box;
        width: 100%;
    }
    .hdr-ticker-left { display: flex; align-items: center; gap: 8px; min-width: 0; }
    .hdr-ticker-badge { background: #FA2C19; color: #fff; font-size: 10px; font-weight: 800; padding: 2px 6px; border-radius: 2px; text-transform: uppercase; flex-shrink: 0; }
    .hdr-ticker-text { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .hdr-ticker-right { display: flex; align-items: center; gap: 20px; font-size: 11px; color: #ccc; flex-shrink: 0; }

    .hdr-main-row {
        max-width: 1440px;
        margin: 0 auto;
        padding: 10px 20px;
        min-height: 60px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        box-sizing: border-box;
    }
    .hdr-logo-col { display: flex; align-items: center; flex-shrink: 0; min-width: 0; }
    .hdr-logo-img {
        max-height: 38px;
        max-width: 150px;
        height: auto;
        width: auto;
        object-fit: contain;
        vertical-align: middle;
        background: #ffffff;
        padding: 3px 8px;
        border-radius: 4px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.25);
    }
    .hdr-logo-text {
        display: inline-flex;
        align-items: center;
        text-decoration: none;
        font-size: 22px;
        font-weight: 900;
        letter-spacing: 2px;
        color: #ffffff;
        text-transform: uppercase;
        white-space: nowrap;
    }
    .hdr-search-col { flex: 1; min-width: 0; max-width: 620px; position: relative; }
    .hdr-search-form { display: flex; align-items: center; border: 1px solid #444; border-radius: 4px; height: 38px; background: #fff; overflow: hidden; width: 100%; box-sizing: border-box; }
    .hdr-search-input { flex: 1; min-width: 0; height: 100%; border: none; outline: none; padding: 0 14px; font-size: 13px; font-family: inherit; color: #222; background: transparent; }
    .hdr-search-cam { border: none; background: transparent; padding: 0 10px; color: #666; cursor: pointer; font-size: 15px; flex-shrink: 0; }
    .hdr-search-btn { width: 44px; height: 100%; background: #222; color: #fff; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 15px; flex-shrink: 0; }

    .hdr-icons-col { display: flex; align-items: center; gap: 18px; color: #ffffff; flex-shrink: 0; }
    .hdr-icon-link { color: #ffffff; display: flex; align-items: center; font-size: 21px; }
    .hdr-badge-num {
        position: absolute;
        top: -6px;
        right: -8px;
        background: #FA2C19;
        color: #ffffff;
        font-size: 10px;
        font-weight: 800;
        min-width: 17px;
        height: 17px;
        padding: 0 4px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
        box-sizing: border-box;
    }

    .hdr-cat-strip {
        max-width: 1440px;
        margin: 0 auto;
        padding: 0 20px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-sizing: border-box;
    }
    .hdr-cat-btn {
        display: flex;
        align-items: center;
        gap: 6px;
        font-weight: 800;
        font-size: 13px;
        text-transform: uppercase;
        color: #ffffff;
        padding: 8px 12px 8px 0;
        border: none;
        background: transparent;
        cursor: pointer;
        flex-shrink: 0;
    }
    .hdr-cat-scroll-wrap { flex: 1; min-width: 0; overflow: hidden; display: flex; align-items: center; position: relative; margin: 0 10px; }
    .hdr-cat-scroll { display: flex; align-items: center; gap: 20px; overflow-x: auto; scrollbar-width: none; -webkit-overflow-scrolling: touch; white-space: nowrap; scroll-behavior: smooth; width: 100%; }
    .hdr-cat-scroll::-webkit-scrollbar { display: none; }
    .hdr-cat-arrows { display: flex; align-items: center; gap: 4px; flex-shrink: 0; }

    .hdr-mega-flyout {
        position: absolute;
        top: 100%;
        left: 20px;
        width: 940px;
        max-width: calc(100vw - 40px);
        height: 530px;
        max-height: 75vh;
        background: #ffffff;
        box-shadow: 0 16px 45px rgba(0,0,0,0.35);
        border: 1px solid #e5e5e5;
        z-index: 1100;
        border-radius: 0 0 6px 6px;
        overflow: hidden;
    }
    .hdr-mega-inner { display: flex; height: 100%; width: 100%; }
    .mega-cat-sidebar { width: 220px; flex-shrink: 0; background: #ffffff; border-right: 1px solid #eeeeee; overflow-y: auto; padding: 6px 0; }
    .mega-cat-content { flex: 1; min-width: 0; overflow-y: auto; padding: 22px 28px; background: #ffffff; }
    .mega-sub-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px 16px; }

    .m-hdr-left-icons { display: none; align-items: center; gap: 14px; flex-shrink: 0; }
    .m-hdr-icon-btn { color: #fff; background: transparent; border: none; padding: 0; font-size: 19px; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; }
    .m-hdr-search-toggle { display: none !important; }
    .m-cat-all-tab { display: none; font-size: 13px; font-weight: 700; color: #fff; text-decoration: none; padding: 6px 2px; flex-shrink: 0; position: relative; }
    .m-cat-all-tab.is-active::after, .hdr-cat-tab.is-active::after {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 2.5px;
        background: #ffffff;
        border-radius: 2px;
    }
    .hdr-cat-tab { position: relative; }
    .m-search-panel { display: none; background: #fff; border-bottom: 1px solid #eee; padding: 10px 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.15); }
    .m-search-panel.open { display: block; }
    .m-search-form { display: flex; align-items: center; background: #f3f3f3; border-radius: 20px; height: 38px; overflow: hidden; }
    .m-search-form input { flex: 1; min-width: 0; height: 100%; border: none; outline: none; background: transparent; padding: 0 10px; font-size: 13px; font-family: inherit; color: #222; }
    .m-search-go { background: #000; color: #fff; border: none; height: 100%; padding: 0 14px; font-size: 12px; font-weight: 700; cursor: pointer; }
    .m-search-cancel { background: transparent; border: none; padding: 0 10px; color: #666; font-size: 16px; cursor: pointer; }
    .m-search-pills { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px; }
    .m-search-pills a { font-size: 11px; font-weight: 600; color: #333; background: #f5f5f5; padding: 4px 10px; border-radius: 12px; text-decoration: none; }

    /* Mobile Drawer */
    .m-drawer-backdrop { position: fixed; inset: 0; background: rgba(0,0,0,0.55); z-index: 3000; opacity: 0; pointer-events: none; transition: opacity 0.25s ease; }
    .m-drawer-backdrop.open { opacity: 1; pointer-events: auto; }
    .m-cat-drawer { position: fixed; top: 0; left: 0; bottom: 0; width: 84vw; max-width: 320px; background: #fff; z-index: 3001; transform: translateX(-100%); transition: transform 0.25s ease; display: flex; flex-direction: column; box-shadow: 4px 0 24px rgba(0,0,0,0.22); }
    .m-cat-drawer.open { transform: translateX(0); }
    .m-drawer-head { display: flex; align-items: center; justify-content: space-between; padding: 14px 16px; border-bottom: 1px solid #eee; background: #000; color: #fff; }
    .m-drawer-head button { color: #fff !important; }
    .m-drawer-body { flex: 1; overflow-y: auto; -webkit-overflow-scrolling: touch; padding-bottom: 24px; }
    .m-drawer-section-label { font-size: 10.5px; font-weight: 800; color: #888; letter-spacing: 0.5px; padding: 14px 16px 6px; background: #f7f7f7; border-top: 1px solid #eee; border-bottom: 1px solid #eee; }
    .m-drawer-quick-link { display: flex; align-items: center; justify-content: space-between; padding: 12px 16px; border-bottom: 1px solid #f2f2f2; font-size: 13px; font-weight: 600; color: #222; text-decoration: none; }
    .m-drawer-quick-link > i { font-size: 10px; color: #bbb; }
    .m-drawer-cat-group { border-bottom: 1px solid #f2f2f2; }
    .m-drawer-cat-row { display: flex; align-items: center; }
    .m-drawer-cat-link { flex: 1; display: flex; align-items: center; gap: 10px; padding: 11px 16px; font-size: 13px; font-weight: 600; color: #222; text-decoration: none; min-width: 0; }
    .m-drawer-cat-thumb { width: 28px; height: 28px; border-radius: 50%; object-fit: cover; flex-shrink: 0; background: #f0f0f0; }
    .m-drawer-badge { font-size: 9px; font-weight: 800; background: #FA2C19; color: #fff; padding: 1px 5px; border-radius: 2px; }
    .m-drawer-expand-btn { width: 42px; height: 42px; border: none; background: transparent; color: #888; font-size: 11px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: transform 0.2s; }
    .m-drawer-cat-group.open .m-drawer-expand-btn { transform: rotate(180deg); color: #000; }
    .m-drawer-subs { display: none; background: #fafafa; padding: 4px 16px 10px 54px; }
    .m-drawer-cat-group.open .m-drawer-subs { display: block; }
    .m-drawer-sub-link { display: block; padding: 6px 0; font-size: 12.5px; color: #444; text-decoration: none; font-weight: 600; }
    .m-drawer-children { display: flex; flex-wrap: wrap; gap: 5px; margin: 2px 0 6px; }
    .m-drawer-child-link { font-size: 10.5px; color: #555; background: #fff; border: 1px solid #e5e5e5; border-radius: 10px; padding: 2px 8px; text-decoration: none; }

    @media (max-width: 900px) {
        .hdr-ticker { display: none; }
        .hdr-main-row { flex-wrap: nowrap; padding: 0 12px; height: 48px; min-height: 48px; gap: 10px; position: relative; }
        .m-hdr-left-icons { display: flex; order: 1; }
        .hdr-logo-col { order: 2; flex: 1; justify-content: center; }
        .hdr-icons-col { order: 3; gap: 13px; }
        .hdr-search-col { display: none; }
        .m-hdr-search-toggle { display: flex !important; }
        .hdr-logo-img { max-height: 28px; max-width: 116px; padding: 2px 6px; }
        .hdr-logo-text { font-size: 17px; letter-spacing: 1.8px; }
        .hdr-icon-desktop-only { display: none !important; }
        .hdr-icon-link { font-size: 18px; }
        .hdr-cat-strip { padding: 0 12px; height: 38px; }
        .hdr-cat-btn { display: none; }
        .hdr-cat-scroll-wrap { margin: 0; }
        .hdr-cat-scroll { gap: 18px; }
        .m-cat-all-tab { display: inline-block; }
        .hdr-cat-tab { font-size: 13px !important; padding: 6px 2px !important; }
        .hdr-cat-arrows { display: none; }
        .hdr-mega-flyout { display: none !important; }
        .hdr-badge-num { min-width: 15px; height: 15px; font-size: 9px; top: -5px; right: -7px; }
    }

    @media (max-width: 480px) {
        .hdr-ticker-badge { font-size: 9px; padding: 1px 5px; }
        .hdr-search-cam { display: none; }
        .hdr-search-form { height: 36px; }
        .hdr-search-input { padding: 0 10px; font-size: 12.5px; }
        .hdr-search-btn { width: 40px; }
        .hdr-badge-num { min-width: 15px; height: 15px; font-size: 9px; top: -5px; right: -7px; }
    }
</style>
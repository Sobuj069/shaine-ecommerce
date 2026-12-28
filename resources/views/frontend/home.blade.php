@extends('frontend.layouts.master')

@section('title', 'Shop The Latest Styles | Fashion Clothes for Women, Men & Kids Online | ' . (get_setting('com_name') ?: 'FAST IT'))

@section('content')

    <!-- 1. OFFICIAL TRENDS CAROUSEL, CATEGORIES & SUPER DEALS -->
    @php
        $heroBanners = \App\Models\Banner::where('status', 1)
            ->where(function($q) {
                $q->whereNull('banner_type')
                  ->orWhereIn('banner_type', ['slider', 'image', 'trend', 'promo']);
            })
            ->orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get();
    @endphp

    <div class="cccx-comp-container home-index__ccc-content home-index__1 home-hero-outer">
        <div class="cccx-comp-container home-index__ccc-content home-index__1 home-index__ccc-content home-index__1" id="main" role="main" data-v-49c16825>
            <div class="new-h1-carousel" style="--crop-img-fit:cover;">
                <swiper-container navigation="true" pagination="true" loop="true" autoplay-delay="4500" class="new-h1-carousel__swiper-container">
                    @forelse($heroBanners as $banner)
                        <swiper-slide class="new-h1-carousel__swiper-slide home-a11y-focus__overflow" role="link" tabindex="0" aria-label="{{ $banner->title ?: 'Banner' }}">
                            @if(($banner->banner_type == 'image' || (empty($banner->title) && empty($banner->subtitle))) && $banner->image)
                                {{-- Full Graphic Hero Banner Image Mode --}}
                                <div class="new-trends-frame hero-graphic-banner" style="--new-trends-frame-max-height:340px; height: 25vw; max-height: 340px; min-height: 180px; background: {{ $banner->bg_color ?: '#111111' }}; overflow:hidden; border-radius:4px; position:relative; display:flex; align-items:center; justify-content:center;">
                                    {{-- Ambient blur backdrop for seamless aspect-ratio fitting --}}
                                    <div style="position: absolute; inset: -20px; background-image: url('{{ $banner->image_url }}'); background-size: cover; background-position: center; filter: blur(25px) brightness(0.45); opacity: 0.75; z-index: 1; pointer-events: none;"></div>
                                    <a href="{{ $banner->btn_url ?: 'javascript:void(0)' }}" style="position: relative; z-index: 2; display:flex; align-items:center; justify-content:center; width:100%; height:100%; text-decoration: none;">
                                        <img src="{{ $banner->image_url }}" alt="{{ $banner->title ?: 'Banner' }}" style="max-width:100%; max-height:100%; width:100%; height:100%; object-fit:contain; display:block;">
                                    </a>
                                </div>
                            @else
                                {{-- Official Fashion & Trend Promo Frame Mode --}}
                                <div class="new-trends-frame" style="--new-trends-frame-max-height:340px; background: {{ $banner->bg_color ?: 'linear-gradient(135deg, #111111 0%, #2a0808 100%)' }};">
                                    @if($banner->image)
                                    <div class="new-trends-frame__bg not-fsp-element">
                                        <div class="base-img new-trends-frame__bg_product-mask">
                                            <a href="{{ $banner->btn_url ?: 'javascript:;' }}" style="padding-bottom:100.00%;" class="base-img__href" aria-hidden="true" tabindex="-1">
                                                <img style="object-position:initial;" class="base-img__initial fsp__h1-carousel-trends-product-mask base-img__inner fsp-element" src="{{ $banner->image_url }}" alt="{{ $banner->title }}" fetchpriority="auto">
                                            </a>
                                        </div>
                                    </div>
                                    @endif
                                    <div class="new-trends-frame__main-content">
                                        <div class="new-trends-frame__content" style="padding-left: {{ $banner->image ? '40px' : '60px' }};">
                                            @if($banner->title)
                                                <div style="font-size: 34px; font-weight: 900; color: #FA2C19; letter-spacing: 1.5px; text-transform: uppercase; line-height: 1.1;">
                                                    {{ $banner->title }}
                                                </div>
                                            @endif
                                            @if($banner->subtitle)
                                                <div style="font-size: 15px; font-weight: 700; color: #ffffff; margin: 8px 0 16px; text-transform: uppercase; letter-spacing: 0.8px;">
                                                    {{ $banner->subtitle }}
                                                </div>
                                            @endif
                                            @if($banner->btn_text)
                                                <a href="{{ $banner->btn_url ?: route('frontend.category', 'sale') }}" style="background: #FA2C19; color: #fff; font-size: 12px; font-weight: 800; padding: 10px 24px; border-radius: 2px; display: inline-block; text-transform: uppercase; letter-spacing: 0.5px; text-decoration: none;">
                                                    {{ $banner->btn_text }}
                                                </a>
                                            @endif
                                        </div>
                                        <div class="new-trends-frame__products">
                                            <div class="new-trends-frame__product">
                                                <div class="new-trends-frame__product_wrapper">
                                                    <div class="product-card home-product home-a11y-focus__overflow" role="link" tabindex="0" onclick="window.location='{{ route('frontend.product', 101) }}'" style="cursor:pointer;">
                                                        <div class="product-card__top-wrapper">
                                                            <a class="S-product-card__img-container j-expose__product-item-img" target="_self">
                                                                <div class="crop-image-container" style="padding-bottom:calc(1.33 * 100%);">
                                                                    <img class="crop-image-container__img" src="//img.ltwebstatic.com/v4/j/pi/2026/05/15/8e/1778816995e36d114cb0fcff5c38094ed34b3bdbc8_thumbnail_336x.jpg" alt="Item">
                                                                </div>
                                                            </a>
                                                        </div>
                                                        <div class="product-card__bottom-wrapper">
                                                            <div class="bottom-wrapper__price-wrapper">
                                                                <div class="bff-price-container">
                                                                    <p class="product-item__camecase-wrap prices-info__sale-price"><span style="color:#FA2C19;" class="product-item__camecase-price fs-12">{{ currency_symbol() }}<span style="margin-left:1px;" class="product-item__price-integer fs-26">17</span><span class="product-item__price-decimal">.00</span></span></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="new-trends-frame__product">
                                                <div class="new-trends-frame__product_wrapper">
                                                    <div class="product-card home-product home-a11y-focus__overflow" role="link" tabindex="0" onclick="window.location='{{ route('frontend.product', 106) }}'" style="cursor:pointer;">
                                                        <div class="product-card__top-wrapper">
                                                            <a class="S-product-card__img-container j-expose__product-item-img" target="_self">
                                                                <div class="crop-image-container" style="padding-bottom:calc(1.33 * 100%);">
                                                                    <img class="crop-image-container__img" src="//img.ltwebstatic.com/v4/j/pi/2026/07/13/ef/1783914564d3354215598b114b225c0b8381537a2c_thumbnail_336x.jpg" alt="Item">
                                                                </div>
                                                            </a>
                                                        </div>
                                                        <div class="product-card__bottom-wrapper">
                                                            <div class="bottom-wrapper__price-wrapper">
                                                                <div class="bff-price-container">
                                                                    <p class="product-item__camecase-wrap prices-info__sale-price"><span style="color:#FA2C19;" class="product-item__camecase-price fs-12">{{ currency_symbol() }}<span style="margin-left:1px;" class="product-item__price-integer fs-26">74</span><span class="product-item__price-decimal">.88</span></span></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="new-trends-frame__product">
                                                <div class="new-trends-frame__product_wrapper">
                                                    <div class="product-card home-product home-a11y-focus__overflow" role="link" tabindex="0" onclick="window.location='{{ route('frontend.product', 102) }}'" style="cursor:pointer;">
                                                        <div class="product-card__top-wrapper">
                                                            <a class="S-product-card__img-container j-expose__product-item-img" target="_self">
                                                                <div class="crop-image-container" style="padding-bottom:calc(1.33 * 100%);">
                                                                    <img class="crop-image-container__img" src="//img.ltwebstatic.com/v4/j/dps/PS202608294371/6a38d702b96c559955be23591e86147f17d0c7fa4a710b6af11d7fed64000c4e_thumbnail_336x.jpg" alt="Item">
                                                                </div>
                                                            </a>
                                                        </div>
                                                        <div class="product-card__bottom-wrapper">
                                                            <div class="bottom-wrapper__price-wrapper">
                                                                <div class="bff-price-container">
                                                                    <p class="product-item__camecase-wrap prices-info__sale-price"><span style="color:#000000;" class="product-item__camecase-price fs-12">{{ currency_symbol() }}<span style="margin-left:1px;" class="product-item__price-integer fs-26">28</span><span class="product-item__price-decimal">.00</span></span></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </swiper-slide>
                    @empty
                        <swiper-slide class="new-h1-carousel__swiper-slide home-a11y-focus__overflow" role="link" tabindex="0" aria-label="10.10 SALE">
                            <div class="new-trends-frame" style="--new-trends-frame-max-height:340px; background:linear-gradient(135deg, #111 0%, #2a0808 100%);">
                                <div class="new-trends-frame__bg not-fsp-element">
                                    <div class="base-img new-trends-frame__bg_product-mask">
                                        <a href="{{ route('frontend.category', 'sale') }}" style="padding-bottom:100.00%;" class="base-img__href">
                                            <img class="base-img__initial base-img__inner" src="//img.ltwebstatic.com/v4/p/ccc/2025/07/22/ca/1753167507387a524d78a380f1105ff2cdcba09dcb_thumbnail_432x.webp" alt="sale">
                                        </a>
                                    </div>
                                </div>
                                <div class="new-trends-frame__main-content">
                                    <div class="new-trends-frame__content" style="padding-left:40px;">
                                        <div style="font-size:38px; font-weight:900; color:#FA2C19; letter-spacing:2px; text-transform:uppercase; line-height:1;">10.10 BIG SALE</div>
                                        <div style="font-size:16px; font-weight:700; color:#ffffff; margin:6px 0 16px; text-transform:uppercase; letter-spacing:1px;">UP TO 85% OFF EVERYTHING</div>
                                        <a href="{{ route('frontend.category', 'sale') }}" style="background:#FA2C19; color:#fff; font-size:12px; font-weight:800; padding:10px 24px; border-radius:2px; display:inline-block; text-transform:uppercase; letter-spacing:0.5px;">SHOP DEALS NOW</a>
                                    </div>
                                </div>
                            </div>
                        </swiper-slide>
                    @endforelse
                </swiper-container>
            </div>
        </div>
    </div>@php
    $homeCategories = \App\Models\Category::where('name', '!=', 'General')
        ->whereNotNull('image')
        ->orderBy('order_num', 'asc')
        ->orderBy('id', 'asc')
        ->get();
    if ($homeCategories->isEmpty()) {
        $homeCategories = \App\Models\Category::where('name', '!=', 'General')->orderBy('order_num', 'asc')->orderBy('id', 'asc')->get();
    }
    
    // Fallback safeguard: if total categories is ever less than 24 (8 columns x 3 rows),
    // automatically complement with circular image subcategories so the 8 columns are always 100% full without empty gaps!
    $displayItems = $homeCategories;
    if ($displayItems->count() < 24) {
        $needed = 24 - $displayItems->count();
        $extraSubs = \App\Models\SubCategory::whereNotNull('image')
            ->orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->take($needed)
            ->get();
        if ($extraSubs->isNotEmpty()) {
            $displayItems = $displayItems->concat($extraSubs);
        }
    }
@endphp

<div class="category-recommend-wrapper" style="background:#F6F6F6; padding: 16px 0;" data-component-name="CATEGORY_RECOMMEND_COMPONENT_1" data-v-327bff7f>
    <!-- Mobile Only: Slim 2-Column Perks Strip (m.shein.com style) -->
    <div class="m-perks-strip">
        <div class="m-perk-cell">
            <div class="m-perk-title"><i class="fa-solid fa-truck-fast"></i> Free Shipping</div>
            <div class="m-perk-sub">On orders {{ currency_symbol() }} 2,000+</div>
        </div>
        <div class="m-perk-divider"></div>
        <div class="m-perk-cell">
            <div class="m-perk-title"><i class="fa-solid fa-rotate-left"></i> Easy Return</div>
            <div class="m-perk-sub">7-day hassle-free policy</div>
        </div>
    </div>

    <!-- Mobile Only: Smart Circular Category Row (<=8 items: side-by-side single row; >8 items: m.shein.com 2-row scrollable grid) -->
    @if($displayItems->isNotEmpty())
    @php
        $mCatCount = $displayItems->count();
        $mTrackClass = $mCatCount <= 8
            ? ('m-cat-single-row' . ($mCatCount <= 4 ? ' is-centered' : ''))
            : 'm-cat-grid-track';
    @endphp
    <div class="m-cat-grid-scroll">
        <div class="{{ $mTrackClass }}">
            @foreach($displayItems as $cItem)
                @php
                    $targetUrl = ($cItem instanceof \App\Models\SubCategory)
                        ? (route('frontend.category', $cItem->category_id) . '?subcategory=' . $cItem->id)
                        : route('frontend.category', $cItem->slug ?: $cItem->id);
                @endphp
                <a href="{{ $targetUrl }}" class="m-cat-grid-item">
                    <span class="m-cat-grid-circle">
                        <img src="{{ $cItem->image_url }}" alt="{{ $cItem->name }}" loading="lazy">
                    </span>
                    <span class="m-cat-grid-label">{{ $cItem->name }}</span>
                </a>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Desktop Category Row / Swiper (smart layout: never stacks 3 items into 1 lonely column!) -->
    @php
        $totalDisplayCats = $displayItems->count();
        $useDesktopSwiper = $totalDisplayCats > 8;
        $desktopChunkSize = $totalDisplayCats > 16 ? 3 : 2;
    @endphp
    @if($totalDisplayCats > 0)
        @if(!$useDesktopSwiper)
            <div class="d-cat-swiper-wrap d-cat-static-row">
                @foreach($displayItems as $index => $cItem)
                    @php
                        $targetUrl = ($cItem instanceof \App\Models\SubCategory)
                            ? (route('frontend.category', $cItem->category_id) . '?subcategory=' . $cItem->id)
                            : route('frontend.category', $cItem->slug ?: $cItem->id);
                    @endphp
                    <a href="{{ $targetUrl }}" class="d-cat-card" aria-label="{{ $cItem->name }}">
                        <span class="d-cat-circle">
                            <img src="{{ $cItem->image_url }}" alt="{{ $cItem->name }}" loading="lazy">
                        </span>
                        <span class="d-cat-label">{{ $cItem->name }}</span>
                    </a>
                @endforeach
            </div>
        @else
            <div class="d-cat-swiper-wrap" style="position:relative; max-width: 1440px; margin: 0 auto; padding: 0 28px;">
                <button type="button" class="category-swiper-btn-prev" onclick="document.querySelector('.category-recommend-dynamic__swiper').swiper.slidePrev()" style="position:absolute; left:4px; top:50%; transform:translateY(-50%); width:34px; height:34px; background:#fff; border-radius:50%; box-shadow:0 2px 8px rgba(0,0,0,0.15); z-index:10; display:flex; align-items:center; justify-content:center; cursor:pointer;"><i class="fa-solid fa-chevron-left" style="font-size:12px;"></i></button>
                <button type="button" class="category-swiper-btn-next" onclick="document.querySelector('.category-recommend-dynamic__swiper').swiper.slideNext()" style="position:absolute; right:4px; top:50%; transform:translateY(-50%); width:34px; height:34px; background:#fff; border-radius:50%; box-shadow:0 2px 8px rgba(0,0,0,0.15); z-index:10; display:flex; align-items:center; justify-content:center; cursor:pointer;"><i class="fa-solid fa-chevron-right" style="font-size:12px;"></i></button>
                
                <swiper-container class-name="linear-mode" class="category-recommend-dynamic__swiper" slides-per-view="auto" space-between="12" observer="true" data-v-327bff7f>
                    @foreach($displayItems->chunk($desktopChunkSize) as $catChunk)
                        <swiper-slide class="category-recommend-dynamic__slide" data-v-327bff7f>
                            @foreach($catChunk as $index => $cItem)
                                @php
                                    $targetUrl = ($cItem instanceof \App\Models\SubCategory)
                                        ? (route('frontend.category', $cItem->category_id) . '?subcategory=' . $cItem->id)
                                        : route('frontend.category', $cItem->slug ?: $cItem->id);
                                @endphp
                                <div class="category-recommend-dynamic__img_wrapper a11y-focus" da-rid="category_{{ $index }}" role="link" tabindex="0" aria-label="{{ $cItem->name }}" data-v-327bff7f>
                                    <div class="base-img category-recommend-dynamic__img" style="background-color:#F0EEEC;" data-v-327bff7f>
                                        <a href="{{ $targetUrl }}" style="padding-bottom:100.00%;" class="base-img__href" aria-hidden="true" tabindex="-1">
                                            <img style="object-position:initial;" class="base-img__cover fsp__category-recommend-placeholder base-img__inner fsp-element" src="{{ $cItem->image_url }}" alt="{{ $cItem->name }}" fetchpriority="auto">
                                        </a>
                                    </div>
                                    <div style="color:#000000;" class="category-recommend-dynamic__name" data-v-327bff7f>{{ $cItem->name }}</div>
                                </div>
                            @endforeach
                        </swiper-slide>
                    @endforeach
                </swiper-container>
            </div>
        @endif
    @endif
</div>
    <!-- 2. DYNAMIC SUPER DEALS & TRENDS SPLIT SECTIONS -->
    <div class="shein-container home-split-outer">
        <div class="home-split-grid">
            {{-- Left Block: SuperDeals / Dynamic Left Section --}}
            <div class="home-split-card">
                <div style="{{ $superDeals->isNotEmpty() ? 'margin-bottom: 10px;' : 'margin-bottom: 0;' }}">
                    <a href="{{ route('frontend.category', 'sale') }}" class="home-split-head">
                        <span class="home-split-title">
                            {{ $storeSections['super_deals']->name ?? 'SuperDeals' }}
                        </span>
                        <i class="fa-solid fa-chevron-right" style="font-size: 12px; color: #222222;"></i>
                    </a>
                </div>
                @if($superDeals->isNotEmpty())
                <div class="home-split-items">
                    @foreach($superDeals->take(3) as $sd)
                        <div class="super-deal-card" onclick="window.location='{{ route('frontend.product', $sd->id) }}'" style="cursor: pointer; display: flex; flex-direction: column;">
                            <div style="position: relative; width: 100%; aspect-ratio: 3/4; border-radius: 2px; overflow: hidden; background: #f6f6f6;">
                                <img src="{{ $sd->image_url }}" alt="{{ $sd->name }}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.03)'" onmouseout="this.style.transform='scale(1)'">
                            </div>
                            <div style="margin-top: 5px;">
                                <div style="color: #FA2C19; font-size: 14.5px; font-weight: 800; line-height: 1.1;">
                                    <span style="font-size: 10px; font-weight: 700; margin-right: 1px;">{{ currency_symbol() }}</span>{{ number_format($sd->selling_price, 2) }}
                                </div>
                                <div style="color: #FA2C19; font-size: 10.5px; font-weight: 700; margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    {{ $sd->badge ?: ($sd->discount > 0 ? ('SAVE ' . currency_symbol() . ' ' . number_format($sd->discount, 0)) : ($storeSections['super_deals']->badge_text ?? 'Flash Sale')) }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                @endif
            </div>

            {{-- Right Block: trends / Dynamic Right Section --}}
            <div class="home-split-card">
                <div style="{{ $trends->isNotEmpty() ? 'margin-bottom: 10px;' : 'margin-bottom: 0;' }}">
                    <a href="{{ route('frontend.category', 'all') }}" class="home-split-head">
                        <span class="home-split-title">
                            {{ $storeSections['trends']->name ?? 'Trends' }}
                        </span>
                        <i class="fa-solid fa-chevron-right" style="font-size: 12px; color: #222222;"></i>
                    </a>
                </div>
                @if($trends->isNotEmpty())
                <div class="home-split-items">
                    @foreach($trends->take(3) as $tr)
                        <div class="trend-deal-card" onclick="window.location='{{ route('frontend.product', $tr->id) }}'" style="cursor: pointer; display: flex; flex-direction: column;">
                            <div style="position: relative; width: 100%; aspect-ratio: 3/4; border-radius: 2px; overflow: hidden; background: #f6f6f6;">
                                <img src="{{ $tr->image_url }}" alt="{{ $tr->name }}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.03)'" onmouseout="this.style.transform='scale(1)'">
                            </div>
                            <div style="margin-top: 5px;">
                                <div style="color: #FA2C19; font-size: 14.5px; font-weight: 800; line-height: 1.1;">
                                    <span style="font-size: 10px; font-weight: 700; margin-right: 1px;">{{ currency_symbol() }}</span>{{ number_format($tr->selling_price, 2) }}
                                </div>
                                <div style="color: #7952b3; font-size: 10.5px; font-weight: 700; margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    {{ $tr->badge ?: '#SummerOutfit' }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- 3. CATEGORY TABS & 5-COLUMN PRODUCT GRID -->
    <section class="shein-product-showcase-section" style="max-width: 1440px; margin: 26px auto 30px; padding: 0 16px;">
        {{-- Category Tabs Bar --}}
        <div class="shein-tab-nav-bar">
            <button type="button" class="shein-tab-pill active" onclick="switchCategoryTab('women', this)">Women</button>
            <button type="button" class="shein-tab-pill" onclick="switchCategoryTab('men', this)">Men</button>
            <button type="button" class="shein-tab-pill" onclick="switchCategoryTab('plus', this)">Plus</button>
            <button type="button" class="shein-tab-pill" onclick="switchCategoryTab('kids', this)">Kids</button>
            <button type="button" class="shein-tab-pill" onclick="switchCategoryTab('home', this)">Home & Living</button>
            <button type="button" class="shein-tab-pill" onclick="switchCategoryTab('beauty', this)">Beauty & Health</button>
            <button type="button" class="shein-tab-pill" onclick="switchCategoryTab('shoes', this)">Shoes & Bags</button>
        </div>

        {{-- 5-Column Responsive Product Grid --}}
        <div class="shein-card-grid" id="sheinMainProductGrid" style="display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 14px 10px;">
            @foreach($dbProducts as $prod)
                @php
                    $nameLower = strtolower($prod->name);
                    $catLower = strtolower($prod->category?->name ?? '');

                    $tab = 'women';
                    if (str_contains($nameLower, 'plus') || str_contains($nameLower, 'curve') || str_contains($catLower, 'plus')) {
                        $tab = 'plus';
                    } elseif (str_contains($nameLower, 'kid') || str_contains($nameLower, 'baby') || str_contains($catLower, 'kid')) {
                        $tab = 'kids';
                    } elseif (str_contains($nameLower, 'shoe') || str_contains($nameLower, 'bag') || str_contains($nameLower, 'heel') || str_contains($nameLower, 'mule') || str_contains($catLower, 'shoe') || str_contains($catLower, 'bag') || str_contains($catLower, 'footwear')) {
                        $tab = 'shoes';
                    } elseif (str_contains($nameLower, 'beauty') || str_contains($nameLower, 'makeup') || str_contains($catLower, 'beauty')) {
                        $tab = 'beauty';
                    } elseif (str_contains($nameLower, 'home') || str_contains($nameLower, 'living') || str_contains($catLower, 'home')) {
                        $tab = 'home';
                    } elseif (preg_match('/\bmen(\'s)?\b/i', $nameLower) && !str_contains($nameLower, 'women')) {
                        $tab = 'men';
                    } else {
                        $tab = 'women';
                    }

                    $isSale = ($prod->discount > 0) || !empty($prod->badge) || ($prod->selling_price < $prod->dis_selling_price);
                    $cartItem = [
                        'id' => $prod->id,
                        'name' => $prod->name,
                        'price' => (float)$prod->selling_price,
                        'image' => $prod->image_url,
                    ];
                @endphp
                <div class="shein-product-item" data-tab-group="{{ $tab }}" style="display: flex; flex-direction: column;">
                    {{-- Image --}}
                    <div style="position: relative; width: 100%; aspect-ratio: 3/4; border-radius: 2px; overflow: hidden; background: #f6f6f6; cursor: pointer;" onclick="window.location='{{ route('frontend.product', $prod->id) }}'">
                        <img src="{{ $prod->image_url }}" alt="{{ $prod->name }}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; display: block; transition: opacity 0.15s ease;" onmouseover="this.style.opacity='0.92'" onmouseout="this.style.opacity='1'">
                    </div>

                    {{-- Title (1-line truncated with ellipsis) --}}
                    <a href="{{ route('frontend.product', $prod->id) }}" style="font-size: 11px; color: #222222; text-decoration: none; margin-top: 5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: block; line-height: 1.3;" title="{{ $prod->name }}">
                        {{ $prod->name }}
                    </a>

                    {{-- Price & Circular Cart Button Row --}}
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-top: 3px;">
                        @php $pRange = $prod->price_range; @endphp
                        <div style="font-size: 14px; font-weight: 800; color: {{ $isSale ? '#FA2C19' : '#111111' }}; line-height: 1.15;">
                            @if($pRange['has_range'])
                                <span style="font-size: 10px; font-weight: 700; margin-right: 1px;">{{ currency_symbol() }}</span>{{ number_format($pRange['min'], 0) }}–{{ number_format($pRange['max'], 0) }}
                            @else
                                <span style="font-size: 10px; font-weight: 700; margin-right: 1px;">{{ currency_symbol() }}</span>{{ number_format($prod->selling_price, 2) }}
                            @endif
                        </div>

                        {{-- Circular Cart Button --}}
                        <button type="button" class="shein-circle-cart-btn" onclick="event.stopPropagation(); addToBag({{ json_encode($cartItem) }})" style="width: 26px; height: 26px; border-radius: 50%; border: 1.2px solid #222222; background: #ffffff; display: flex; align-items: center; justify-content: center; cursor: pointer; padding: 0; transition: all 0.2s ease; flex-shrink: 0;" title="{{ __('Add to Bag') }}" onmouseover="this.style.background='#111'; this.querySelector('svg').style.stroke='#fff';" onmouseout="this.style.background='#fff'; this.querySelector('svg').style.stroke='#111';">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#111111" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="9" cy="21" r="1"></circle>
                                <circle cx="20" cy="21" r="1"></circle>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Load More Link --}}
        <div style="text-align: center; margin-top: 32px;">
            <a href="{{ route('frontend.category', 'all') }}" class="btn-shein-outline" style="display: inline-block; width: auto; padding: 10px 40px; font-weight: 800; font-size: 12.5px; border-radius: 2px;">
                EXPLORE ALL STYLES
            </a>
        </div>
    </section>

    <!-- 4. INTERACTIVE VOUCHERS STRIP -->
    <section class="voucher-strip" style="margin-top: 10px;">
        <div class="shein-container">
            <div class="voucher-grid">
                @foreach($vouchers as $voucher)
                    <div class="voucher-card">
                        <div class="voucher-info">
                            <div class="v-discount">{{ $voucher['discount'] }}</div>
                            <div class="v-cond">{{ $voucher['condition'] }}</div>
                            <div class="v-code">CODE: {{ $voucher['code'] }} • {{ $voucher['expiry'] }}</div>
                        </div>
                        <button type="button" class="voucher-collect-btn" onclick="collectVoucher('{{ $voucher['code'] }}', this)">
                            COLLECT
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 4. PROMOTIONAL 4-GRID CARDS -->
    <section class="promo-quad-section">
        <div class="shein-container">
            <div class="promo-quad-grid">
                @foreach($promoCards as $card)
                    <a href="{{ $card['link'] }}" class="quad-card">
                        <img src="{{ $card['image'] }}" alt="{{ $card['title'] }}" loading="lazy">
                        <div class="quad-card-overlay">
                            <span class="quad-tag">{{ $card['tag'] }}</span>
                            <h3 class="quad-title">{{ $card['title'] }}</h3>
                            <p class="quad-sub">{{ $card['subtitle'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 5. INSTAGRAM GALLERY -->
    <section class="ugc-section">
        <div class="shein-container">
            <div class="section-header" style="justify-content:center; text-align:center; flex-direction:column; gap:4px; margin-bottom:24px;">
                <h3 style="font-size:22px; font-weight:900; letter-spacing:1px; text-transform:uppercase;">#{{ strtoupper(str_replace(' ', '', get_setting('com_name') ?: 'FASTIT')) }}style INSPIRATION</h3>
                <p style="color:#767676; font-size:13px;">Tag @{{ strtolower(str_replace(' ', '', get_setting('com_name') ?: 'fastit')) }}_official on Instagram for a chance to be featured</p>
            </div>

            <div class="ugc-grid">
                @foreach($instagramLooks as $look)
                    <a href="https://instagram.com" target="_blank" class="ugc-card">
                        <img src="{{ $look['image'] }}" alt="{{ $look['author'] }}" loading="lazy">
                        <div class="ugc-hover-overlay">
                            <span><i class="fa-brands fa-instagram"></i> {{ $look['author'] }}</span>
                            <span><i class="fa-solid fa-heart text-red-500"></i> {{ $look['likes'] }}</span>
                            <span style="font-size:10px; text-transform:uppercase; background:rgba(255,255,255,0.2); padding:2px 8px; border-radius:10px;">Shop The Look</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 6. FLOATING BACK TO TOP BUTTON (handled by footer on mobile to prevent overlap) -->
    <div class="j-up-to-top_container home-back-to-top" onclick="window.scrollTo({top:0, behavior:'smooth'})" style="position:fixed; bottom:70px; right:24px; width:44px; height:44px; background:#fff; border-radius:50%; box-shadow:0 4px 14px rgba(0,0,0,0.15); display:flex; align-items:center; justify-content:center; cursor:pointer; z-index:990; border:1px solid #eee; transition:all 0.2s;" title="Back to Top">
        <i class="fa-solid fa-chevron-up" style="color:#000; font-size:16px;"></i>
    </div>

@endsection

@push('styles')
<style>
    .home-hero-outer { max-width: 1440px; margin: 0 auto; padding: 0 16px; }
    .m-perks-strip { display: none; }
    .m-cat-grid-scroll { display: none; }
    .d-cat-static-row {
        max-width: 1440px;
        margin: 0 auto;
        padding: 12px 24px 8px;
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: flex-start;
        gap: 24px 36px;
    }
    .d-cat-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-decoration: none;
        width: 124px;
        transition: transform 0.2s ease;
    }
    .d-cat-card:hover { transform: translateY(-3px); }
    .d-cat-circle {
        width: 106px;
        height: 106px;
        border-radius: 50%;
        overflow: hidden;
        background: #F0EEEC;
        border: 2px solid #ffffff;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .d-cat-circle img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .d-cat-label {
        margin-top: 9px;
        font-size: 13px;
        font-weight: 700;
        color: #111111;
        text-align: center;
        line-height: 1.3;
        word-break: break-word;
    }
    .category-recommend-dynamic__img_wrapper[data-v-327bff7f] { width: 124px !important; }
    .category-recommend-dynamic__name[data-v-327bff7f] { font-size: 12.5px !important; line-height: 1.3 !important; margin-top: 8px !important; }
    .home-split-outer { max-width: 1440px; margin: 16px auto 0; padding: 0 16px; }
    .home-split-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }
    .home-split-card {
        background: #ffffff;
        border-radius: 6px;
        padding: 12px 14px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        border: 1px solid #f1f5f9;
        min-width: 0;
    }
    .home-split-head { display: flex; align-items: center; justify-content: space-between; text-decoration: none; width: 100%; }
    .home-split-title { font-size: 19px; font-weight: 900; font-style: italic; color: #111111; letter-spacing: -0.5px; }
    .home-split-items { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; }

    .shein-tab-nav-bar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 26px;
        border-bottom: 1px solid #ebebeb;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        white-space: nowrap;
        margin-bottom: 18px;
        padding-bottom: 0;
    }
    .shein-card-grid {
        display: grid !important;
        grid-template-columns: repeat(5, minmax(0, 1fr)) !important;
        gap: 14px 10px !important;
    }
    @media (max-width: 1024px) {
        .shein-card-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
        }
    }
    @media (max-width: 768px) {
        /* Full-bleed edge-to-edge hero like m.shein.com (override shein-all.css 48px padding) */
        .home-hero-outer,
        [mir=ltr] .home-index__ccc-content[data-v-49c16825],
        [mir=rtl] .home-index__ccc-content[data-v-49c16825],
        .home-index__ccc-content {
            padding-left: 0 !important;
            padding-right: 0 !important;
            margin: 0 !important;
            max-width: 100% !important;
        }
        [mir] .new-h1-carousel,
        .new-h1-carousel {
            border-radius: 0 !important;
            margin: 0 !important;
        }
        .hero-graphic-banner {
            height: auto !important;
            min-height: 0 !important;
            max-height: none !important;
            border-radius: 0 !important;
            background: transparent !important;
        }
        .hero-graphic-banner > div {
            display: none !important;
        }
        .hero-graphic-banner a {
            display: block !important;
            width: 100% !important;
            height: auto !important;
        }
        .hero-graphic-banner img {
            width: 100% !important;
            height: auto !important;
            max-height: none !important;
            object-fit: cover !important;
            display: block !important;
        }
        .new-trends-frame {
            height: 195px !important;
            min-height: 185px !important;
            max-height: 220px !important;
            border-radius: 0 !important;
        }
        .new-trends-frame__main-content {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: space-between !important;
            padding: 16px 12px 24px !important;
            gap: 10px !important;
            height: 100% !important;
        }
        .new-trends-frame__content {
            padding-left: 0 !important;
            flex: 1 1 46% !important;
            min-width: 0 !important;
            max-width: 50% !important;
        }
        .new-trends-frame__content > div:first-child {
            font-size: 18px !important;
            letter-spacing: 0.2px !important;
            line-height: 1.1 !important;
        }
        .new-trends-frame__content > div:nth-child(2) {
            font-size: 10.5px !important;
            margin: 5px 0 10px !important;
            letter-spacing: 0.2px !important;
        }
        .new-trends-frame__content a {
            padding: 6px 12px !important;
            font-size: 10px !important;
            white-space: nowrap !important;
        }
        .new-trends-frame__products {
            display: flex !important;
            flex: 0 0 52% !important;
            gap: 6px !important;
            align-items: center !important;
            justify-content: flex-end !important;
            padding: 0 !important;
        }
        .new-trends-frame__product {
            flex: 1 1 50% !important;
            max-width: 96px !important;
            min-width: 0 !important;
        }
        .new-trends-frame__product:nth-child(3) {
            display: none !important;
        }
        .new-trends-frame__product .product-card__bottom-wrapper {
            padding: 2px 4px !important;
        }
        .new-trends-frame__product .product-item__camecase-price {
            font-size: 10px !important;
            padding: 2px 6px !important;
            line-height: 1.2 !important;
            white-space: nowrap !important;
        }
        .new-trends-frame__product .product-item__price-integer {
            font-size: 11px !important;
        }
        .new-trends-frame__product .product-item__price-decimal {
            font-size: 8.5px !important;
        }
        swiper-container::part(button-prev),
        swiper-container::part(button-next) {
            display: none !important;
        }

        /* m.shein.com Slim 2-Col Perks Strip */
        .category-recommend-wrapper {
            background: #ffffff !important;
            padding: 0 !important;
        }
        .m-perks-strip {
            display: flex;
            align-items: center;
            background: linear-gradient(90deg, #FFF5F8 0%, #FFF9FB 100%);
            border-bottom: 1px solid #f4e6ec;
            padding: 9px 12px;
        }
        .m-perk-cell { flex: 1; min-width: 0; padding: 0 6px; }
        .m-perk-title { font-size: 12px; font-weight: 800; color: #C2185B; display: flex; align-items: center; gap: 5px; line-height: 1.2; }
        .m-perk-sub { font-size: 10.5px; color: #555; margin-top: 1px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .m-perk-divider { width: 1px; height: 26px; background: #eedce4; flex-shrink: 0; }

        /* m.shein.com 2-Row Horizontal Circular Category Grid */
        .d-cat-swiper-wrap { display: none !important; }
        .m-cat-grid-scroll {
            display: block;
            overflow-x: auto;
            overflow-y: hidden;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            padding: 12px 10px 10px;
            background: #ffffff;
        }
        .m-cat-grid-scroll::-webkit-scrollbar { display: none; }
        .m-cat-single-row {
            display: flex;
            align-items: flex-start;
            justify-content: flex-start;
            gap: 14px;
            padding: 2px 4px;
        }
        .m-cat-single-row.is-centered {
            justify-content: center;
            gap: 20px;
        }
        .m-cat-single-row .m-cat-grid-item {
            flex: 0 0 78px;
            width: 78px;
        }
        .m-cat-grid-track {
            display: grid;
            grid-auto-flow: column;
            grid-template-rows: repeat(2, auto);
            grid-auto-columns: 74px;
            gap: 10px 6px;
        }
        .m-cat-grid-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            color: #111;
            min-width: 0;
        }
        .m-cat-grid-circle {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            overflow: hidden;
            background: #F4F2F0;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #f0f0f0;
        }
        .m-cat-grid-circle img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .m-cat-grid-label {
            font-size: 10.5px;
            font-weight: 500;
            color: #222;
            text-align: center;
            margin-top: 5px;
            line-height: 1.2;
            max-width: 72px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* m.shein.com Side-by-Side 2-Col SuperDeals & Trends */
        .home-split-outer { margin: 0 auto !important; padding: 8px 0 !important; background: #f3f3f3; }
        .home-split-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 6px !important;
            padding: 0 6px;
        }
        .home-split-card {
            padding: 10px 8px !important;
            border-radius: 6px !important;
        }
        .home-split-title { font-size: 15px !important; }
        .home-split-items {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 6px !important;
        }
        .home-split-items > div:nth-child(3) {
            display: none !important;
        }
        .home-split-items .super-deal-card > div:last-child > div:first-child,
        .home-split-items .trend-deal-card > div:last-child > div:first-child {
            font-size: 12px !important;
        }

        .shein-product-showcase-section {
            margin: 14px auto 20px !important;
            padding: 0 8px !important;
        }
        .shein-tab-nav-bar {
            justify-content: flex-start;
            gap: 16px;
            margin-bottom: 12px;
        }
        .shein-card-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 10px 6px !important;
        }
        .home-back-to-top {
            display: none !important;
        }
        .ugc-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 8px !important;
        }
    }
    @media (max-width: 480px) {
        .ugc-section h3 { font-size: 17px !important; }
    }
    .shein-tab-nav-bar::-webkit-scrollbar {
        display: none;
    }
    .shein-tab-pill {
        background: none;
        border: none;
        font-size: 13.5px;
        font-weight: 600;
        color: #666;
        padding: 8px 6px 10px;
        cursor: pointer;
        border-bottom: 2.5px solid transparent;
        transition: all 0.15s ease;
        margin-bottom: -1px;
    }
    .shein-tab-pill:hover {
        color: #111;
    }
    .shein-tab-pill.active {
        font-weight: 800;
        color: #111;
        border-bottom: 2.5px solid #111;
    }
</style>
@endpush

@push('scripts')
<script>
    // Category Tabs Filter (SHEIN 5-column grid)
    function switchCategoryTab(tab, btn) {
        document.querySelectorAll('.shein-tab-pill').forEach(b => {
            b.classList.remove('active');
            b.style.fontWeight = '600';
            b.style.color = '#666';
            b.style.borderBottom = '2.5px solid transparent';
        });
        btn.classList.add('active');
        btn.style.fontWeight = '800';
        btn.style.color = '#111';
        btn.style.borderBottom = '2.5px solid #111';

        const items = document.querySelectorAll('.shein-product-item');
        let matchCount = 0;
        items.forEach(item => {
            const itemTab = item.getAttribute('data-tab-group');
            if (tab === 'all' || itemTab === tab) {
                item.style.display = 'flex';
                matchCount++;
            } else {
                item.style.display = 'none';
            }
        });

        // Fallback: if category has 0 items, reveal all so grid stays filled
        if (matchCount === 0) {
            items.forEach(item => item.style.display = 'flex');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const defaultTab = document.querySelector('.shein-tab-pill.active');
        if (defaultTab) {
            switchCategoryTab('women', defaultTab);
        }
    });

    // Feed Tabs Filter
    function filterFeed(category, btn) {
        document.querySelectorAll('.feed-tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const items = document.querySelectorAll('.feed-item');
        items.forEach(item => {
            if (category === 'all' || item.dataset.category === category) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });
    }

    // Voucher Collection Helper
    function collectVoucher(code, btn) {
        if (typeof collectCoupon === 'function') {
            collectCoupon(code, btn);
        } else {
            btn.style.background = '#E8F5E9';
            btn.style.color = '#2E7D32';
            btn.innerText = 'COLLECTED ✓';
            showToast(`🎉 Coupon "${code}" collected!`);
        }
    }
</script>
@endpush

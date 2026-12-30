@extends('frontend.layouts.master')

@section('title', $product['name'] . ' | ' . (get_setting('com_name') ?: 'FAST IT'))

@section('content')
<div class="shein-container pd-container">
    <!-- Breadcrumb -->
    <div class="pd-breadcrumb">
        <a href="{{ route('frontend.home') }}" style="color: #444;">Home</a>
        <span>/</span>
        <a href="{{ route('frontend.category', $product['category']) }}" style="color: #444; text-transform: capitalize;">{{ $product['category_name'] ?? $product['category'] }}</a>
        @if(!empty($product['sub_category_name']) && !empty($product['sub_category_id']))
            <span>/</span>
            <a href="{{ route('frontend.category', $product['category']) }}?subcategory={{ $product['sub_category_id'] }}" style="color: #444;">{{ $product['sub_category_name'] }}</a>
        @endif
        @if(!empty($product['child_category_name']) && !empty($product['child_category_id']))
            <span>/</span>
            <a href="{{ route('frontend.category', $product['category']) }}?childcategory={{ $product['child_category_id'] }}" style="color: #444;">{{ $product['child_category_name'] }}</a>
        @endif
        <span>/</span>
        <span style="color: #111; font-weight: 700;">{{ $product['name'] }}</span>
    </div>

    <!-- Product Details Main Layout -->
    @php
        $galleryImages = $product['gallery_images'] ?? [$product['image_primary']];
        if (count($galleryImages) === 1 && !empty($product['image_hover']) && $product['image_hover'] !== $galleryImages[0]) {
            $galleryImages[] = $product['image_hover'];
        }
        $colorVariants = $product['color_variants'] ?? [];
        $hasRichColors = !empty($colorVariants);
    @endphp
    <div class="pd-main-grid">
        <!-- Left: Image Gallery -->
        <div class="pd-gallery-wrap">
            <div class="pd-gallery-grid">
                <!-- Thumbnail Column (horizontal strip below main image on mobile) -->
                <div id="productThumbList" class="pd-thumb-list">
                    @foreach($galleryImages as $gIdx => $gUrl)
                        <img src="{{ $gUrl }}" alt="Thumb {{ $gIdx + 1 }}" class="p-thumb {{ $gIdx === 0 ? 'active' : '' }}" onclick="changeMainImg(this.src, this)">
                    @endforeach
                </div>

                <!-- Main Display Image (1080×1080 square + Hover Zoom + Click Lightbox) -->
                <div id="detailImgZoomBox" class="pd-main-img-box" onclick="openImageLightbox()">
                    <img id="detailMainImg" src="{{ $galleryImages[0] }}" alt="{{ $product['name'] }}" class="pd-main-img">
                    @php
                        $initFlatDisc = (float) ($product['flat_discount'] ?? max(0, ($product['original_price'] ?? 0) - ($product['price'] ?? 0)));
                        $priceVariantsList = $product['price_variants'] ?? [];
                        $hasPriceVariants = !empty($priceVariantsList);
                        $hasPriceRange = !empty($product['has_price_range']);
                    @endphp
                    <span id="detailDiscountBadge" class="discount-badge pd-discount-badge" style="{{ $initFlatDisc > 0 ? '' : 'display:none;' }}">-{{ currency_symbol() }} {{ number_format($initFlatDisc, 0) }}</span>
                    <span class="pd-zoom-hint">
                        <i class="fa-solid fa-magnifying-glass-plus"></i>
                        <span class="pd-zoom-text-desktop">Hover / Click to Zoom</span>
                        <span class="pd-zoom-text-mobile">Tap to Zoom</span>
                    </span>
                </div>
            </div>
        </div>

        <!-- Right: Purchase Panel & Info -->
        <div class="pd-info-col">
            <span style="font-size: 11px; font-weight: 800; color: #999; text-transform: uppercase; letter-spacing: 0.5px;">{{ $product['brand'] ?? (get_setting('com_name') ?: 'FAST IT') }}</span>
            <h1 class="pd-title">{{ $product['name'] }}</h1>
            
            <div style="font-size: 11px; color: #767676; margin-bottom: 12px;">SKU: sw24{{ $product['id'] }}89402 • 10,000+ sold</div>

            <div class="pd-rating-row">
                <span class="star-rating" style="font-size: 13px;"><i class="fa-solid fa-star"></i> {{ $product['rating'] }}</span>
                <span style="color: #666; text-decoration: underline; cursor: pointer;" onclick="scrollToReviews()">{{ number_format($product['reviews_count']) }} Reviews</span>
                <span style="color: #ddd;">|</span>
                <span style="color: #2E7D32; font-weight: 700;"><i class="fa-solid fa-circle-check"></i> In Stock</span>
            </div>

            <!-- Flash Sale Price Strip (Flat Discount + Dynamic Variant Price Range) -->
            <div class="pd-price-strip">
                @if($hasPriceRange)
                    <div id="detailPriceRangeHint" style="font-size: 11.5px; font-weight: 700; color: #555; margin-bottom: 4px;">
                        Price Range: <span style="color: #111;">{{ currency_symbol() }} {{ number_format($product['price_min'], 2) }} – {{ currency_symbol() }} {{ number_format($product['price_max'], 2) }}</span>
                    </div>
                @endif
                <div class="pd-price-top">
                    <div class="pd-price-values">
                        <span class="pd-current-price" id="detailCurrentPrice">{{ currency_symbol() }} {{ number_format($product['price'], 2) }}</span>
                        <span class="pd-orig-price" id="detailOrigPrice" style="{{ $initFlatDisc > 0 ? '' : 'display:none;' }}">{{ currency_symbol() }} {{ number_format($product['original_price'], 2) }}</span>
                        <span class="discount-badge" id="detailFlatDiscTag" style="position: static; {{ $initFlatDisc > 0 ? '' : 'display:none;' }}">SAVE {{ currency_symbol() }} {{ number_format($initFlatDisc, 0) }}</span>
                    </div>
                    <div style="font-size: 11px; font-weight: 800; color: #FA2C19; text-transform: uppercase; white-space: nowrap;">
                        ⚡ FLAT DEAL
                    </div>
                </div>
                <div id="detailVariantSummary" style="font-size: 11px; color: #555; font-weight: 600; {{ $hasPriceVariants ? '' : 'display:none;' }}">
                    Selected Variant: <strong id="detailSelectedVariantText">{{ $hasPriceVariants ? $priceVariantsList[0]['label'] : '' }}</strong>
                    <span id="detailVariantStockText" style="margin-left: 8px; color: #2E7D32;"></span>
                </div>
            </div>

            <!-- Volume / Weight / Quantity Price Variants (Health & Beauty e.g. 25mg, 50mg, 100mg) -->
            @if($hasPriceVariants)
            <div style="margin-bottom: 18px;">
                <div style="font-size: 12px; font-weight: 700; margin-bottom: 8px;">
                    Select Variant / Volume: <span id="chosenVariantLabel" style="font-weight: 600; color: var(--shein-red);">{{ $priceVariantsList[0]['label'] }}</span>
                </div>
                <div class="pd-variant-pills" id="detailVariantPills">
                    @foreach($priceVariantsList as $vIdx => $pv)
                        <button type="button"
                                class="pd-variant-pill {{ $vIdx === 0 ? 'active' : '' }}"
                                data-variant-id="{{ $pv['id'] }}"
                                data-label="{{ $pv['label'] }}"
                                data-regular="{{ $pv['regular_price'] }}"
                                data-discount="{{ $pv['discount'] }}"
                                data-sale="{{ $pv['sale_price'] }}"
                                data-stock="{{ $pv['stock'] ?? '' }}"
                                data-color-id="{{ $pv['color_id'] ?? '' }}"
                                data-image="{{ $pv['image'] ?? '' }}"
                                onclick="selectPriceVariant(this)">
                            <span class="pv-pill-label">{{ $pv['label'] }}</span>
                            <span class="pv-pill-price">{{ currency_symbol() }} {{ number_format($pv['sale_price'], 0) }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Color Options -->
            <div style="margin-bottom: 18px;">
                <div style="font-size: 12px; font-weight: 700; margin-bottom: 8px;">
                    Select Color: <span id="chosenColorLabel" style="font-weight: 500; color: #666;">{{ $hasRichColors ? $colorVariants[0]['name'] : 'Standard' }}</span>
                </div>
                <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                    @if($hasRichColors)
                        @foreach($colorVariants as $cv)
                            @if(!empty($cv['image']))
                                <div class="color-dot color-swatch-card"
                                     data-color-id="{{ $cv['id'] ?? '' }}"
                                     data-color-name="{{ $cv['name'] }}"
                                     data-color-image="{{ $cv['image'] }}"
                                     data-color-images='@json($cv['images'])'
                                     title="{{ $cv['name'] }}"
                                     style="width: 48px; height: 60px; border: 2px solid {{ $loop->first ? '#000' : '#ddd' }}; border-radius: 4px; overflow: hidden; cursor: pointer; padding: 2px; background: #fff;"
                                     onclick="selectColorVariant(this)">
                                    <img src="{{ $cv['image'] }}" alt="{{ $cv['name'] }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 2px;">
                                </div>
                            @else
                                <span class="color-dot"
                                      data-color-id="{{ $cv['id'] ?? '' }}"
                                      data-color-name="{{ $cv['name'] }}"
                                      data-color-image=""
                                      data-color-images="[]"
                                      title="{{ $cv['name'] }}"
                                      style="width: 28px; height: 28px; border-radius: 50%; background-color: {{ $cv['value'] }}; border: 2px solid {{ $loop->first ? '#000' : '#ddd' }}; cursor: pointer;"
                                      onclick="selectColorVariant(this)"></span>
                            @endif
                        @endforeach
                    @else
                        @foreach($product['colors'] as $c)
                            <span class="color-dot"
                                  data-color-name="{{ $c }}"
                                  data-color-image=""
                                  data-color-images="[]"
                                  style="width: 24px; height: 24px; border-radius: 50%; background-color: {{ $c }}; border: 2px solid {{ $loop->first ? '#000' : '#ddd' }}; cursor: pointer;"
                                  onclick="selectColorVariant(this)"></span>
                        @endforeach
                    @endif
                </div>
            </div>

            <!-- Size Options -->
            <div style="margin-bottom: 22px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                    <span style="font-size: 12px; font-weight: 700;">Select Size:</span>
                    <a href="javascript:void(0)" onclick="openSizeGuideModal()" style="font-size: 11px; text-decoration: underline; color: #666;">
                        <i class="fa-solid fa-ruler-horizontal"></i> Size Guide
                    </a>
                </div>
                <div class="size-pills" id="detailSizePills">
                    @foreach($product['sizes'] as $sz)
                        <button type="button" class="size-pill-btn {{ $loop->first ? 'active' : '' }}" onclick="selectDetailSize('{{ $sz }}', this)">
                            {{ $sz }}
                        </button>
                    @endforeach
                </div>
                <div style="font-size: 11px; color: #2E7D32; margin-top: 6px; display: flex; align-items: center; gap: 4px;">
                    <i class="fa-solid fa-circle-check"></i> 95% of buyers reported this fits true to size
                </div>
            </div>

            <!-- Quantity & Actions -->
            <div class="pd-actions-row">
                <div class="cart-qty-ctrl pd-qty-ctrl">
                    <button type="button" class="qty-btn" style="width: 34px; font-size: 16px;" onclick="adjustDetailQty(-1)">-</button>
                    <span class="qty-val" id="detailQtyVal" style="width: 36px; font-size: 14px;">1</span>
                    <button type="button" class="qty-btn" style="width: 34px; font-size: 16px;" onclick="adjustDetailQty(1)">+</button>
                </div>

                <button type="button" class="shein-btn-primary pd-btn-bag" onclick="addDetailToBag()">
                    <i class="fa-solid fa-bag-shopping"></i> ADD TO BAG
                </button>

                <button type="button" class="shein-btn-primary pd-btn-buy" onmouseover="this.style.background='#d92313'" onmouseout="this.style.background='#FA2C19'" onclick="buyNowDetail()">
                    <i class="fa-solid fa-bolt"></i> BUY NOW
                </button>

                <button type="button" class="wishlist-btn pd-btn-wish" data-id="{{ $product['id'] }}" onclick="toggleWishlist({{ json_encode($product) }})">
                    <i class="fa-regular fa-heart"></i>
                </button>
            </div>

            <!-- Guarantee Perks Box (Always Default) -->
            <div style="background: #fafafa; border: 1px solid #eee; padding: 16px; border-radius: 4px; font-size: 12px; line-height: 1.85; color: #444; margin-bottom: 24px;">
                <div>🚚 <strong>Free Shipping:</strong> On orders {{ currency_symbol() }} 2,000+ (Inside Dhaka 1-2 days, Outside 2-4 days)</div>
                <div>🔄 <strong>Easy 7-Day Return:</strong> Hassle-free return if product is damaged or unsuitable</div>
                <div>💵 <strong>Cash on Delivery:</strong> Doorstep cash payment available across Bangladesh</div>
                <div>🛡️ <strong>100% Genuine Quality:</strong> Official {{ get_setting('com_name') ?: 'Faizansbd.com' }} standard inspection verified</div>
            </div>

            <!-- Quick Specifications Summary -->
            @if(!empty($product['specifications']))
            <div style="border-top: 1px solid #eee; padding-top: 16px;">
                <h4 style="font-size: 12px; font-weight: 800; text-transform: uppercase; margin-bottom: 10px;">SPECIFICATIONS</h4>
                <div style="font-size: 12px; color: #444; line-height: 1.7;" class="product-rich-content">
                    {!! $product['specifications'] !!}
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Product Description Section -->
    <div class="pd-tabs-wrap">
        <div class="pd-tabs-bar">
            <div class="detail-info-tab active pd-tab-btn" style="cursor: default;">
                <i class="fa-regular fa-file-lines" style="margin-right: 6px;"></i> Description
            </div>
        </div>
        <div class="pd-tabs-body">
            <div id="infoPaneDesc" class="product-rich-content">
                {!! $product['description'] ?: '<p style="color:#888;">No description provided for this product yet.</p>' !!}
            </div>
        </div>
    </div>

    <!-- Customer Reviews Section -->
    <div id="reviewsSection" class="pd-reviews-section">
        <div class="pd-reviews-header">
            <div>
                <h3 class="pd-reviews-title">CUSTOMER REVIEWS ({{ number_format($product['reviews_count']) }})</h3>
                <div style="display: flex; align-items: center; gap: 8px; margin-top: 6px;">
                    <span style="font-size: 24px; font-weight: 900; color: #222;">{{ $product['rating'] }}</span>
                    <div style="color: #FFB800; font-size: 14px;"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                    <span style="font-size: 12px; color: #666;">Overall Rating</span>
                </div>
            </div>
            <button type="button" class="shein-btn-primary pd-write-review-btn" onclick="showToast('Review form opened for verified purchasers.')">
                WRITE A REVIEW
            </button>
        </div>

        <!-- Sample Reviews -->
        <div class="pd-reviews-grid">
            <div style="background: #fafafa; padding: 18px; border-radius: 4px; border: 1px solid #eee;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 4px; margin-bottom: 8px;">
                    <span style="font-weight: 700; font-size: 12px;">Nusrat J. 🇧🇩 <span style="color: #2E7D32; font-size: 10px;">✓ Verified Purchase</span></span>
                    <span style="color: #FFB800; font-size: 11px;"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></span>
                </div>
                <div style="font-size: 11px; color: #888; margin-bottom: 6px;">Dhaka • Verified Buyer</div>
                <p style="font-size: 12px; color: #333; line-height: 1.5; margin: 0;">Super original product! Packaging was neat and delivery inside Dhaka took just 2 days.</p>
            </div>

            <div style="background: #fafafa; padding: 18px; border-radius: 4px; border: 1px solid #eee;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 4px; margin-bottom: 8px;">
                    <span style="font-weight: 700; font-size: 12px;">Farhana R. 🇧🇩 <span style="color: #2E7D32; font-size: 10px;">✓ Verified Purchase</span></span>
                    <span style="color: #FFB800; font-size: 11px;"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></span>
                </div>
                <div style="font-size: 11px; color: #888; margin-bottom: 6px;">Chattogram • Verified Buyer</div>
                <p style="font-size: 12px; color: #333; line-height: 1.5; margin: 0;">Quality is amazing and matches the photos exactly. Worth every taka.</p>
            </div>
        </div>
    </div>

    <!-- Related Products Showcase -->
    <div style="margin-top: 48px;">
        <h3 style="font-size: 18px; font-weight: 800; text-transform: uppercase; margin-bottom: 18px;">YOU MAY ALSO LIKE</h3>
        <div class="shein-product-grid">
            @foreach($relatedProducts as $rel)
                <div class="product-card">
                    <div class="product-image-box">
                        <a href="{{ route('frontend.product', $rel['id']) }}">
                            <img src="{{ $rel['image_primary'] }}" alt="{{ $rel['name'] }}" class="img-primary" loading="lazy">
                            <img src="{{ $rel['image_hover'] }}" alt="{{ $rel['name'] }}" class="img-hover" loading="lazy">
                        </a>
                        <button type="button" class="wishlist-btn" data-id="{{ $rel['id'] }}" onclick="toggleWishlist({{ json_encode($rel) }})">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                        @php
                            $relFlat = (float) ($rel['flat_discount'] ?? max(0, ($rel['original_price'] ?? 0) - ($rel['price'] ?? 0)));
                        @endphp
                        @if($relFlat > 0)
                            <span class="discount-badge">-{{ currency_symbol() }} {{ number_format($relFlat, 0) }}</span>
                        @endif
                        <div class="quick-add-trigger" onclick="openQuickModal({{ json_encode($rel) }})">
                            <i class="fa-solid fa-bag-shopping"></i> QUICK ADD
                        </div>
                    </div>
                    <div class="product-info-box">
                        <div class="product-brand">{{ $rel['brand'] }}</div>
                        <a href="{{ route('frontend.product', $rel['id']) }}" class="product-title">{{ $rel['name'] }}</a>
                        <div class="product-pricing">
                            @if(!empty($rel['has_price_range']))
                                <span class="current-price is-sale-price">{{ currency_symbol() }} {{ number_format($rel['price_min'], 0) }} – {{ number_format($rel['price_max'], 0) }}</span>
                            @else
                                <span class="current-price is-sale-price">{{ currency_symbol() }} {{ number_format($rel['price'], 2) }}</span>
                                @if($relFlat > 0)
                                    <span class="original-price">{{ currency_symbol() }} {{ number_format($rel['original_price'], 2) }}</span>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Fullscreen Image Zoom Lightbox Modal -->
<div id="imgLightboxModal" class="pd-lightbox-modal" onclick="if(event.target === this) closeImageLightbox()">
    <button type="button" onclick="closeImageLightbox()" title="Close" class="pd-lightbox-close">
        <i class="fa-solid fa-xmark"></i>
    </button>
    <div class="pd-lightbox-inner">
        <button type="button" onclick="stepLightbox(-1)" class="pd-lightbox-nav pd-lightbox-prev" aria-label="Previous image">
            <i class="fa-solid fa-chevron-left"></i>
        </button>
        <img id="lightboxMainImg" src="" alt="Zoom View" class="pd-lightbox-img" onclick="toggleLightboxZoom(this)">
        <button type="button" onclick="stepLightbox(1)" class="pd-lightbox-nav pd-lightbox-next" aria-label="Next image">
            <i class="fa-solid fa-chevron-right"></i>
        </button>
    </div>
    <div style="margin-top: 12px; color: #ddd; font-size: 12px; text-align: center;">Tap image to zoom in/out • Swipe or use arrows</div>
</div>

<!-- Size Guide Modal -->
<div id="sizeGuideModal" style="position: fixed; inset: 0; background: rgba(0,0,0,0.6); z-index: 2800; display: none; align-items: center; justify-content: center; padding: 14px;" onclick="if(event.target === this) closeSizeGuideModal()">
    <div class="pd-size-modal-card">
        <button type="button" onclick="closeSizeGuideModal()" style="position: absolute; top: 14px; right: 14px; font-size: 20px; color: #333;"><i class="fa-solid fa-xmark"></i></button>
        <h3 style="font-size: 17px; font-weight: 800; text-transform: uppercase; margin: 0 24px 16px 0;">{{ strtoupper(get_setting('com_name') ?: 'FAST IT') }} SIZE GUIDE (CM)</h3>
        <div style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
        <table style="width: 100%; border-collapse: collapse; font-size: 12px; text-align: center; min-width: 320px;">
            <tr style="background: #f5f5f5; font-weight: 800;">
                <th style="padding: 10px; border: 1px solid #ddd;">Size</th>
                <th style="padding: 10px; border: 1px solid #ddd;">Bust (cm)</th>
                <th style="padding: 10px; border: 1px solid #ddd;">Waist (cm)</th>
                <th style="padding: 10px; border: 1px solid #ddd;">Hip (cm)</th>
            </tr>
            <tr>
                <td style="padding: 10px; border: 1px solid #ddd; font-weight: 700;">XS</td>
                <td style="padding: 10px; border: 1px solid #ddd;">82-86</td>
                <td style="padding: 10px; border: 1px solid #ddd;">62-66</td>
                <td style="padding: 10px; border: 1px solid #ddd;">87-91</td>
            </tr>
            <tr>
                <td style="padding: 10px; border: 1px solid #ddd; font-weight: 700;">S</td>
                <td style="padding: 10px; border: 1px solid #ddd;">86-90</td>
                <td style="padding: 10px; border: 1px solid #ddd;">66-70</td>
                <td style="padding: 10px; border: 1px solid #ddd;">91-95</td>
            </tr>
            <tr>
                <td style="padding: 10px; border: 1px solid #ddd; font-weight: 700;">M</td>
                <td style="padding: 10px; border: 1px solid #ddd;">90-94</td>
                <td style="padding: 10px; border: 1px solid #ddd;">70-74</td>
                <td style="padding: 10px; border: 1px solid #ddd;">95-99</td>
            </tr>
            <tr>
                <td style="padding: 10px; border: 1px solid #ddd; font-weight: 700;">L</td>
                <td style="padding: 10px; border: 1px solid #ddd;">94-100</td>
                <td style="padding: 10px; border: 1px solid #ddd;">74-80</td>
                <td style="padding: 10px; border: 1px solid #ddd;">99-105</td>
            </tr>
            <tr>
                <td style="padding: 10px; border: 1px solid #ddd; font-weight: 700;">XL</td>
                <td style="padding: 10px; border: 1px solid #ddd;">100-106</td>
                <td style="padding: 10px; border: 1px solid #ddd;">80-86</td>
                <td style="padding: 10px; border: 1px solid #ddd;">105-111</td>
            </tr>
        </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const baseProductData = @json($product);
    const productPriceVariants = @json($product['price_variants'] ?? []);
    let selectedVariant = productPriceVariants.length ? productPriceVariants[0] : null;
    let selectedSize = "{{ $product['sizes'][0] ?? 'M' }}";
    let selectedColor = @json($hasRichColors ? $colorVariants[0]['name'] : ($product['colors'][0] ?? 'Standard'));
    let selectedColorImage = @json($hasRichColors && !empty($colorVariants[0]['image']) ? $colorVariants[0]['image'] : ($galleryImages[0] ?? ''));
    const allGalleryImages = @json($galleryImages);
    let detailQty = 1;

    function formatMoney(val) {
        return Number(val || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function applyPriceDisplay(salePrice, regularPrice, flatDisc, variantLabel, stockVal) {
        const curEl = document.getElementById('detailCurrentPrice');
        const origEl = document.getElementById('detailOrigPrice');
        const tagEl = document.getElementById('detailFlatDiscTag');
        const imgBadge = document.getElementById('detailDiscountBadge');
        const varLabel = document.getElementById('chosenVariantLabel');
        const varText = document.getElementById('detailSelectedVariantText');
        const stockText = document.getElementById('detailVariantStockText');

        if (curEl) curEl.innerText = CURRENCY + ' ' + formatMoney(salePrice);
        const showDisc = flatDisc > 0.001;
        if (origEl) {
            origEl.innerText = CURRENCY + ' ' + formatMoney(regularPrice);
            origEl.style.display = showDisc ? 'inline' : 'none';
        }
        if (tagEl) {
            tagEl.innerText = 'SAVE ' + CURRENCY + ' ' + Math.round(flatDisc);
            tagEl.style.display = showDisc ? 'inline-block' : 'none';
        }
        if (imgBadge) {
            imgBadge.innerText = '-' + CURRENCY + ' ' + Math.round(flatDisc);
            imgBadge.style.display = showDisc ? 'inline-block' : 'none';
        }
        if (variantLabel) {
            if (varLabel) varLabel.innerText = variantLabel;
            if (varText) varText.innerText = variantLabel;
        }
        if (stockText) {
            if (stockVal !== '' && stockVal !== null && stockVal !== undefined) {
                const sNum = parseInt(stockVal, 10);
                stockText.innerText = sNum > 0 ? '• ' + sNum + ' in stock' : '• Out of stock';
                stockText.style.color = sNum > 0 ? '#2E7D32' : '#dc2626';
            } else {
                stockText.innerText = '';
            }
        }
    }

    function selectPriceVariant(btn) {
        document.querySelectorAll('#detailVariantPills .pd-variant-pill').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const label = btn.dataset.label || '';
        const regular = parseFloat(btn.dataset.regular) || 0;
        const disc = Math.max(0, parseFloat(btn.dataset.discount) || 0);
        const sale = Math.max(0, parseFloat(btn.dataset.sale) || 0);
        const stock = btn.dataset.stock;
        const img = btn.dataset.image || '';

        selectedVariant = {
            id: btn.dataset.variantId,
            label: label,
            regular_price: regular,
            discount: disc,
            sale_price: sale,
            stock: stock,
            color_id: btn.dataset.colorId || '',
            image: img
        };

        applyPriceDisplay(sale, regular, disc, label, stock);

        if (img) {
            selectedColorImage = img;
            document.getElementById('detailMainImg').src = img;
            // Highlight matching thumbnail if present
            document.querySelectorAll('#productThumbList .p-thumb').forEach(t => {
                t.classList.toggle('active', t.src === img || t.getAttribute('src') === img);
            });
        }
        showToast('Variant selected: ' + label + ' — ' + CURRENCY + ' ' + formatMoney(sale));
    }

    function changeMainImg(src, thumb) {
        document.getElementById('detailMainImg').src = src;
        document.querySelectorAll('.p-thumb').forEach(t => t.classList.remove('active'));
        if (thumb) thumb.classList.add('active');
        // If clicked image matches a price variant, sync price automatically!
        if (productPriceVariants.length) {
            const matched = productPriceVariants.find(v => v.image && (v.image === src || src.endsWith(v.image)));
            if (matched) {
                const btn = document.querySelector('#detailVariantPills .pd-variant-pill[data-variant-id="' + matched.id + '"]');
                if (btn && !btn.classList.contains('active')) {
                    selectPriceVariant(btn);
                }
            }
        }
    }

    function renderThumbnails(images) {
        const list = document.getElementById('productThumbList');
        if (!list) return;
        list.innerHTML = '';
        images.forEach((src, idx) => {
            const img = document.createElement('img');
            img.src = src;
            img.alt = 'Thumb ' + (idx + 1);
            img.className = 'p-thumb' + (idx === 0 ? ' active' : '');
            img.onclick = function() { changeMainImg(this.src, this); };
            list.appendChild(img);
        });
    }

    function selectDetailSize(sz, btn) {
        selectedSize = sz;
        document.querySelectorAll('#detailSizePills .size-pill-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
    }

    function adjustDetailQty(delta) {
        detailQty = Math.max(1, detailQty + delta);
        document.getElementById('detailQtyVal').innerText = detailQty;
    }

    function buildDetailCartItem() {
        const item = Object.assign({}, baseProductData);
        if (selectedVariant) {
            item.price = parseFloat(selectedVariant.sale_price);
            item.original_price = parseFloat(selectedVariant.regular_price);
            item.name = baseProductData.name + ' (' + selectedVariant.label + ')';
            if (selectedVariant.image) {
                item.image_primary = selectedVariant.image;
            }
        }
        return item;
    }

    function addDetailToBag() {
        const item = buildDetailCartItem();
        const sizeLabel = selectedVariant ? selectedVariant.label : selectedSize;
        for (let i = 0; i < detailQty; i++) {
            addToBag(item, sizeLabel, selectedColor, selectedColorImage || item.image_primary);
        }
    }

    function buyNowDetail() {
        const item = buildDetailCartItem();
        const colorName = selectedColor || 'Standard';
        const sizeLabel = selectedVariant ? selectedVariant.label : selectedSize;
        const img = selectedColorImage || item.image_primary || item.image || item.img;
        const matchIndex = sheinCart.findIndex(c => c.id === item.id && c.size === sizeLabel && (c.color || 'Standard') === colorName);
        if (matchIndex > -1) {
            sheinCart[matchIndex].qty += detailQty;
            sheinCart[matchIndex].image = img;
            sheinCart[matchIndex].price = parseFloat(item.price);
        } else {
            sheinCart.push({
                id: item.id,
                name: item.name,
                price: parseFloat(item.price),
                image: img,
                size: sizeLabel,
                color: colorName,
                qty: detailQty
            });
        }
        saveSheinCart();
        window.location.href = "{{ route('frontend.checkout') }}";
    }

    function selectColorVariant(el) {
        document.querySelectorAll('.color-dot').forEach(d => d.style.border = '2px solid #ddd');
        el.style.border = '2px solid #000';

        const colorName = el.dataset.colorName || 'Standard';
        const colorImg = el.dataset.colorImage || '';
        let colorImgs = [];
        try {
            colorImgs = JSON.parse(el.dataset.colorImages || '[]');
        } catch (e) {
            colorImgs = [];
        }

        selectedColor = colorName;
        const label = document.getElementById('chosenColorLabel');
        if (label) label.innerText = colorName;

        if (colorImgs.length > 0) {
            // Merge color-specific images first, then remaining gallery images
            const combined = [...colorImgs];
            allGalleryImages.forEach(g => {
                if (!combined.includes(g)) combined.push(g);
            });
            selectedColorImage = colorImgs[0];
            document.getElementById('detailMainImg').src = colorImgs[0];
            renderThumbnails(combined);
        } else if (colorImg) {
            selectedColorImage = colorImg;
            document.getElementById('detailMainImg').src = colorImg;
        }

        // Sync price variant if a variant belongs to this color
        const colorId = el.dataset.colorId || '';
        if (colorId && productPriceVariants.length) {
            const matchedVar = productPriceVariants.find(v => String(v.color_id || '') === String(colorId));
            if (matchedVar) {
                const vBtn = document.querySelector('#detailVariantPills .pd-variant-pill[data-variant-id="' + matchedVar.id + '"]');
                if (vBtn) selectPriceVariant(vBtn);
            }
        }

        showToast('Color selected: ' + colorName);
    }

    function selectProductColor(color, dot) {
        if (dot) {
            selectColorVariant(dot);
        }
    }

    function openSizeGuideModal() {
        document.getElementById('sizeGuideModal').style.display = 'flex';
    }

    function closeSizeGuideModal() {
        document.getElementById('sizeGuideModal').style.display = 'none';
    }

    function scrollToReviews() {
        document.getElementById('reviewsSection').scrollIntoView({ behavior: 'smooth' });
    }

    // Cursor-tracking Hover Zoom on Main Product Image (desktop hover devices only)
    (function() {
        const box = document.getElementById('detailImgZoomBox');
        const img = document.getElementById('detailMainImg');
        if (!box || !img) return;
        const canHover = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
        if (!canHover) return;
        box.addEventListener('mousemove', function(e) {
            const rect = box.getBoundingClientRect();
            const x = ((e.clientX - rect.left) / rect.width) * 100;
            const y = ((e.clientY - rect.top) / rect.height) * 100;
            img.style.transformOrigin = x + '% ' + y + '%';
            img.style.transform = 'scale(2.1)';
        });
        box.addEventListener('mouseleave', function() {
            img.style.transformOrigin = 'center center';
            img.style.transform = 'scale(1)';
        });
    })();

    // Touch swipe support inside fullscreen lightbox
    (function() {
        const modal = document.getElementById('imgLightboxModal');
        if (!modal) return;
        let touchStartX = 0;
        modal.addEventListener('touchstart', function(e) {
            if (e.touches && e.touches.length === 1) {
                touchStartX = e.touches[0].clientX;
            }
        }, { passive: true });
        modal.addEventListener('touchend', function(e) {
            if (!e.changedTouches || e.changedTouches.length !== 1) return;
            const lbImg = document.getElementById('lightboxMainImg');
            if (lbImg && lbImg.dataset.zoomed === '1') return;
            const dx = e.changedTouches[0].clientX - touchStartX;
            if (Math.abs(dx) > 50) {
                stepLightbox(dx < 0 ? 1 : -1);
            }
        }, { passive: true });
    })();

    // Lightbox Fullscreen Image Zoom Modal
    let lightboxImages = @json($galleryImages);
    let lightboxIdx = 0;

    function openImageLightbox() {
        const currentSrc = document.getElementById('detailMainImg')?.src;
        const thumbs = Array.from(document.querySelectorAll('#productThumbList .p-thumb')).map(t => t.src);
        lightboxImages = thumbs.length ? thumbs : allGalleryImages;
        lightboxIdx = Math.max(0, lightboxImages.indexOf(currentSrc));
        const modal = document.getElementById('imgLightboxModal');
        const lbImg = document.getElementById('lightboxMainImg');
        lbImg.src = lightboxImages[lightboxIdx] || currentSrc;
        lbImg.style.transform = 'scale(1)';
        lbImg.style.cursor = 'zoom-in';
        lbImg.dataset.zoomed = '0';
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeImageLightbox() {
        document.getElementById('imgLightboxModal').style.display = 'none';
        document.body.style.overflow = '';
    }

    function stepLightbox(dir) {
        if (!lightboxImages.length) return;
        lightboxIdx = (lightboxIdx + dir + lightboxImages.length) % lightboxImages.length;
        const lbImg = document.getElementById('lightboxMainImg');
        lbImg.src = lightboxImages[lightboxIdx];
        lbImg.style.transform = 'scale(1)';
        lbImg.style.cursor = 'zoom-in';
        lbImg.dataset.zoomed = '0';
    }

    function toggleLightboxZoom(img) {
        const zoomed = img.dataset.zoomed === '1';
        img.style.transform = zoomed ? 'scale(1)' : 'scale(1.85)';
        img.style.cursor = zoomed ? 'zoom-in' : 'zoom-out';
        img.dataset.zoomed = zoomed ? '0' : '1';
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeImageLightbox();
        const modal = document.getElementById('imgLightboxModal');
        if (modal && modal.style.display === 'flex') {
            if (e.key === 'ArrowRight') stepLightbox(1);
            if (e.key === 'ArrowLeft') stepLightbox(-1);
        }
    });

    // GTM dataLayer & Meta Pixel: ViewContent / view_item
    document.addEventListener('DOMContentLoaded', function() {
        try {
            const _p = baseProductData || {};
            const _val = parseFloat(_p.price) || 0;
            const _id = String(_p.id || '');
            const _name = String(_p.name || '');
            window.dataLayer = window.dataLayer || [];
            window.dataLayer.push({ ecommerce: null });
            window.dataLayer.push({
                event: 'view_item',
                ecommerce: {
                    currency: 'BDT',
                    value: _val,
                    items: [{
                        item_id: _id,
                        item_name: _name,
                        item_brand: _p.brand || '',
                        item_category: _p.category_name || _p.category || '',
                        price: _val,
                        quantity: 1
                    }]
                }
            });
            if (typeof fbq === 'function') {
                fbq('track', 'ViewContent', {
                    content_ids: [_id],
                    content_name: _name,
                    content_type: 'product',
                    value: _val,
                    currency: 'BDT'
                });
            }
        } catch (_e) {}
    });
</script>
<style>
    .pd-container { padding-top: 20px; padding-bottom: 80px; }
    .pd-breadcrumb {
        font-size: 11px;
        color: #767676;
        margin-bottom: 20px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 4px 6px;
        word-break: break-word;
    }
    .pd-main-grid {
        display: grid;
        grid-template-columns: minmax(0, 56%) minmax(0, 44%);
        gap: 40px;
        margin-bottom: 60px;
    }
    .pd-gallery-wrap, .pd-info-col { min-width: 0; }
    .pd-info-col { display: flex; flex-direction: column; }
    .pd-gallery-grid {
        display: grid;
        grid-template-columns: 84px minmax(0, 1fr);
        gap: 16px;
    }
    .pd-thumb-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-height: 600px;
        overflow-y: auto;
        padding-right: 2px;
    }
    .p-thumb {
        width: 84px;
        height: 84px;
        flex-shrink: 0;
        object-fit: contain;
        background: #ffffff;
        border: 1px solid #e5e5e5;
        cursor: pointer;
        border-radius: 4px;
        padding: 2px;
        box-sizing: border-box;
        transition: border-color 0.15s ease;
    }
    .p-thumb.active { border: 2px solid var(--shein-black); }
    .pd-main-img-box {
        position: relative;
        background: #ffffff;
        border: 1px solid #f0f0f0;
        border-radius: 6px;
        overflow: hidden;
        aspect-ratio: 1 / 1;
        max-height: 600px;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: zoom-in;
    }
    .pd-main-img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        transition: transform 0.15s ease-out;
        transform-origin: center center;
        will-change: transform;
    }
    .pd-discount-badge { font-size: 13px; padding: 4px 10px; top: 12px; left: 12px; z-index: 2; }
    .pd-zoom-hint {
        position: absolute;
        bottom: 12px;
        right: 12px;
        background: rgba(0, 0, 0, 0.62);
        color: #fff;
        font-size: 11px;
        font-weight: 600;
        padding: 5px 10px;
        border-radius: 16px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        pointer-events: none;
        z-index: 2;
    }
    .pd-zoom-text-mobile { display: none; }
    .pd-title {
        font-size: 22px;
        font-weight: 800;
        color: #222;
        margin: 6px 0 10px;
        line-height: 1.35;
        word-break: break-word;
    }
    .pd-rating-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px 10px;
        margin-bottom: 16px;
        font-size: 12px;
    }
    .pd-price-strip {
        background: #FFF7F5;
        padding: 14px 18px;
        border-radius: 4px;
        border: 1px solid #FFE4DE;
        margin-bottom: 18px;
    }
    .pd-price-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px 12px;
        margin-bottom: 8px;
    }
    .pd-price-values {
        display: flex;
        align-items: baseline;
        flex-wrap: wrap;
        gap: 8px 12px;
    }
    .pd-current-price { font-size: 28px; font-weight: 900; color: var(--shein-red); }
    .pd-orig-price { font-size: 15px; color: #999; text-decoration: line-through; }
    .pd-actions-row {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }
    .pd-qty-ctrl { height: 48px; flex-shrink: 0; }
    .pd-btn-bag {
        flex: 1;
        min-width: 140px;
        height: 48px;
        font-size: 13px;
        letter-spacing: 0.8px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0 14px;
        white-space: nowrap;
    }
    .pd-btn-buy {
        flex: 1;
        min-width: 140px;
        height: 48px;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 0.8px;
        background: #FA2C19;
        border: 1px solid #FA2C19;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0 14px;
        transition: background 0.2s;
        white-space: nowrap;
    }
    .pd-btn-wish {
        position: static !important;
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        font-size: 18px;
        border: 1px solid #ccc !important;
        border-radius: 2px !important;
    }
    .pd-tabs-wrap {
        margin-top: 24px;
        border: 1px solid #eee;
        border-radius: 6px;
        overflow: hidden;
        background: #fff;
    }
    .pd-tabs-bar {
        display: flex;
        border-bottom: 2px solid #222;
        background: #fafafa;
    }
    .pd-tab-btn {
        padding: 14px 26px;
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
        background: transparent;
        color: #444;
        cursor: pointer;
    }
    .pd-tab-btn.active { background: #222; color: #fff; }
    .pd-tabs-body { padding: 24px; font-size: 13.5px; color: #333; line-height: 1.8; }
    .pd-reviews-section { margin-top: 40px; border-top: 2px solid #222; padding-top: 30px; }
    .pd-reviews-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 24px;
    }
    .pd-reviews-title { font-size: 20px; font-weight: 900; text-transform: uppercase; margin: 0; }
    .pd-write-review-btn { padding: 10px 24px; }
    .pd-reviews-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

    /* Lightbox Modal */
    .pd-lightbox-modal {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.92);
        z-index: 3500;
        display: none;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        padding: 20px;
    }
    .pd-lightbox-close {
        position: absolute;
        top: 18px;
        right: 24px;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.18);
        color: #fff;
        font-size: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 3;
    }
    .pd-lightbox-inner {
        position: relative;
        max-width: 90vw;
        max-height: 82vh;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
    }
    .pd-lightbox-img {
        max-width: min(1080px, 100%);
        max-height: 80vh;
        width: auto;
        height: auto;
        object-fit: contain;
        background: #fff;
        border-radius: 6px;
        transition: transform 0.25s ease;
        cursor: zoom-in;
    }
    .pd-lightbox-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        color: #fff;
        font-size: 18px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 2;
    }
    .pd-lightbox-prev { left: 10px; }
    .pd-lightbox-next { right: 10px; }
    .pd-size-modal-card {
        background: #fff;
        width: 600px;
        max-width: 100%;
        max-height: 90vh;
        overflow-y: auto;
        padding: 28px;
        border-radius: 6px;
        position: relative;
        box-sizing: border-box;
    }

    .pd-variant-pills { display: flex; flex-wrap: wrap; gap: 8px; }
    .pd-variant-pill {
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 7px 14px;
        border: 1.5px solid #d1d5db;
        border-radius: 6px;
        background: #ffffff;
        color: #222;
        cursor: pointer;
        transition: all 0.15s ease;
        min-width: 72px;
    }
    .pd-variant-pill:hover { border-color: #111; }
    .pd-variant-pill.active { border-color: #FA2C19; background: #FFF5F5; color: #FA2C19; box-shadow: 0 0 0 1px #FA2C19; }
    .pv-pill-label { font-size: 12.5px; font-weight: 800; line-height: 1.2; }
    .pv-pill-price { font-size: 11px; font-weight: 600; color: #666; margin-top: 2px; }
    .pd-variant-pill.active .pv-pill-price { color: #FA2C19; }

    .product-rich-content { overflow-x: auto; word-break: break-word; }
    .product-rich-content img { max-width: 100%; height: auto; }
    .product-rich-content p { margin: 0 0 8px 0; }
    .product-rich-content table { width: 100%; border-collapse: collapse; margin: 10px 0; }
    .product-rich-content table th, .product-rich-content table td { border: 1px solid #e5e7eb; padding: 8px 12px; text-align: left; }
    .product-rich-content table th { background: #f8fafc; font-weight: 700; }
    .product-rich-content ul { list-style: disc !important; padding-left: 22px !important; margin: 8px 0 !important; }
    .product-rich-content ol { list-style: decimal !important; padding-left: 22px !important; margin: 8px 0 !important; }
    .product-rich-content li { display: list-item !important; margin-bottom: 4px; }

    /* Tablet & Mobile Layout */
    @media (max-width: 900px) {
        .pd-main-grid {
            grid-template-columns: 1fr;
            gap: 24px;
            margin-bottom: 36px;
        }
        .pd-gallery-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }
        .pd-main-img-box {
            order: 1;
            max-height: none;
            aspect-ratio: 1 / 1;
        }
        .pd-thumb-list {
            order: 2;
            flex-direction: row;
            max-height: none;
            overflow-x: auto;
            overflow-y: hidden;
            padding: 2px 0 6px;
            gap: 8px;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: thin;
        }
        .p-thumb { width: 68px; height: 68px; }
        .pd-reviews-grid { grid-template-columns: 1fr; gap: 14px; }
    }

    @media (max-width: 640px) {
        .pd-container { padding: 12px 12px 52px !important; }
        .pd-breadcrumb { margin-bottom: 12px; font-size: 11px; }
        .p-thumb { width: 62px; height: 62px; }
        .pd-discount-badge { font-size: 11px; padding: 3px 8px; top: 8px; left: 8px; }
        .pd-zoom-hint { bottom: 8px; right: 8px; font-size: 10px; padding: 4px 8px; }
        .pd-zoom-text-desktop { display: none; }
        .pd-zoom-text-mobile { display: inline; }
        .pd-title { font-size: 18px; line-height: 1.3; }
        .pd-price-strip { padding: 12px 14px; }
        .pd-current-price { font-size: 23px; }
        .pd-orig-price { font-size: 13px; }
        .pd-actions-row { gap: 8px; margin-bottom: 20px; }
        .pd-qty-ctrl { height: 44px; order: 1; }
        .pd-qty-ctrl .qty-btn { width: 32px !important; }
        .pd-qty-ctrl .qty-val { width: 30px !important; }
        .pd-btn-bag { order: 2; flex: 1 1 0%; min-width: 0; height: 44px; font-size: 12px; letter-spacing: 0.4px; padding: 0 10px; gap: 6px; }
        .pd-btn-wish { order: 3; width: 44px; height: 44px; font-size: 16px; }
        .pd-btn-buy { order: 4; flex: 1 1 100%; width: 100%; min-width: 0; height: 46px; font-size: 13px; }
        .pd-tab-btn { padding: 12px 18px; font-size: 12px; letter-spacing: 0.3px; }
        .pd-tabs-body { padding: 16px; font-size: 13px; }
        .pd-reviews-section { margin-top: 28px; padding-top: 22px; }
        .pd-reviews-title { font-size: 17px; }
        .pd-write-review-btn { width: 100%; }
        .pd-lightbox-modal { padding: 12px; }
        .pd-lightbox-close { top: 12px; right: 12px; width: 38px; height: 38px; font-size: 18px; }
        .pd-lightbox-inner { max-width: 100vw; max-height: 78vh; }
        .pd-lightbox-img { max-height: 74vh; border-radius: 4px; }
        .pd-lightbox-nav { width: 36px; height: 36px; font-size: 15px; background: rgba(0, 0, 0, 0.55); }
        .pd-lightbox-prev { left: 6px; }
        .pd-lightbox-next { right: 6px; }
        .pd-size-modal-card { padding: 20px 14px; }
    }
</style>
@endpush

@extends('backend.layouts.master')
@section('section-title', 'Edit Product')
@section('page-title', 'Product Edit')

@push('css')
@endpush

@if (check_permission('product.update'))
    @section('action-button')
        <a href="{{ route('product.index') }}" class="btn add_list_btn">
            <i class="mr-2 feather icon-list"></i>
            All Product
        </a>
    @endsection
@endif

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card m-b-30 card_style">
                <div class="card-body">
                    <div class="">
                        <form class="row g-3 needs-validation" method="POST"
                            action="{{ route('product.update', $data->id) }}" enctype="multipart/form-data">
                            @csrf
                            @php
                                $selectedBranchIds = \App\Models\BranchProduct::where('product_id', $data->id)->pluck(
                                    'branch_id',
                                );
                            @endphp
                            {{-- Product name --}}
                            <div class="mt-2 col-md-6">
                                <label for="name" class="form-label fw-bold">Product Name *</label>
                                <input type="text" class="form-control" name="name" placeholder="Enter product name"
                                    value="{{ $data->name }}">
                                <div class="errors">{{ $errors->has('name') ? $errors->first('name') : '' }}</div>
                            </div>

                            {{-- Product barcode  --}}
                            <div class="mt-2 col-md-6">
                                <label for="barcode" class="form-label fw-bold">Product Barcode</label>
                                <input type="text" class="form-control" placeholder="Enter product barcode"
                                    name="barcode" value="{{ $data->barcode }}">
                                <div class="errors">{{ $errors->has('barcode') ? $errors->first('barcode') : '' }}</div>
                            </div>

                            {{-- Category --}}
                            <div class="mt-2 col-md-4">
                                <label for="categoryId" class="form-label fw-bold">{{ __('Category *') }}</label>
                                <select class="select2" name="category_id" id="categoryId">
                                    <option value="">{{ __('Select Category') }}</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ $category->id == $data->category_id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="errors">{{ $errors->has('category_id') ? $errors->first('category_id') : '' }}
                                </div>
                            </div>

                            {{-- Sub Category --}}
                            @if (env('APP_SUB_CATEGORY') == 'yes')
                                <div class="mt-2 col-md-4">
                                    <label for="subCategoryId" class="form-label fw-bold">{{ __('Sub Category') }}</label>
                                    <select class="select2" name="sub_category_id" id="subCategoryId">
                                        <option value="">{{ __('Select Sub Category') }}</option>
                                        @foreach ($subCategories as $subCat)
                                            <option value="{{ $subCat->id }}" {{ $subCat->id == $data->sub_category_id ? 'selected' : '' }}>
                                                {{ $subCat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Child Category --}}
                                <div class="mt-2 col-md-4">
                                    <label for="childCategoryId" class="form-label fw-bold">{{ __('Child Category') }}</label>
                                    <select class="select2" name="child_category_id" id="childCategoryId">
                                        <option value="">{{ __('Select Child Category') }}</option>
                                        @foreach ($childCategories ?? [] as $childCat)
                                            <option value="{{ $childCat->id }}" {{ $childCat->id == $data->child_category_id ? 'selected' : '' }}>
                                                {{ $childCat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            {{-- Brand --}}
                            <div class="mt-2 col-md-6">
                                <label for="brand_id" class="form-label fw-bold">Brand</label>
                                <select class="select2" name="brand_id">
                                    <option selected value="">Select Brand</option>
                                    @foreach ($brands as $brand)
                                        <option value="{{ $brand->id }}"
                                            {{ $brand->id == $data->brand_id ? 'selected' : '' }}>{{ $brand->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @php
                                $hasTransactions = $data->hasTransactions();
                            @endphp
                            @if (!is_unit_enabled())
                                <input type="hidden" name="unit_id" value="{{ $data->unit_id }}">
                                <div class="mt-2 col-md-12">
                                    <div class="form-group">
                                        <label for="">Low Stock Quantity</label>
                                        <div class="opening_stocks form-row" style="padding-left: 5px; padding-right:5px;">
                                            <input type="text" name="main_qty" value="{{ $data->main_qty }}"
                                                class="form-control col" placeholder="Pices">
                                        </div>
                                    </div>
                                </div>
                            @elseif ($data->unit?->related_unit_id == null)
                                {{-- Unit --}}
                                <div class="mt-2 col-md-3">
                                    <label for="unit_id" class="form-label fw-bold">Main Unit</label>
                                    <select @if ($hasTransactions) disabled @endif name="unit_id" class="select2 main_unit"
                                        name="unit_id">
                                        @foreach ($units as $unit)
                                            <option value="{{ $unit->id }}"
                                                {{ $unit->id == $data->unit_id ? 'selected' : '' }}>{{ $unit->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if ($hasTransactions)
                                        <input type="hidden" name="unit_id" value="{{ $data->unit_id }}">
                                    @endif
                                </div>

                                {{-- Unit --}}
                                <div class="mt-2 col-md-3">
                                    <label for="unit_id" class="form-label fw-bold">Sub Unit</label>
                                    <select name="sub_unit_id" id="" class="form-control sub_unit">
                                        <option value="">No Related Unit Found</option>
                                    </select>
                                </div>


                                {{-- Unit --}}
                                <div class="mt-2 col-md-6">
                                    <div class="form-group">
                                        <label for="">Low Stock Quantity</label>
                                        <div class="opening_stocks form-row" style="padding-left: 5px; padding-right:5px;">
                                            <input type="text" name="main_qty" value="{{ $data->main_qty }}"
                                                class="form-control col" placeholder="Pices">
                                        </div>
                                    </div>
                                </div>
                            @else
                                {{-- Unit --}}
                                <div class="mt-2 col-md-3">
                                    <label for="unit_id" class="form-label fw-bold">Main Unit</label>
                                    <select @if ($hasTransactions) disabled @endif  class="select2 main_unit"
                                        name="unit_id">
                                        @foreach ($units as $unit)
                                            <option value="{{ $unit->id }}"
                                                {{ $unit->id == $data->unit_id ? 'selected' : '' }}>{{ $unit->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if ($hasTransactions)
                                        <input type="hidden" name="unit_id" value="{{ $data->unit_id }}">
                                    @endif
                                </div>

                                {{-- Unit --}}
                                <div class="mt-2 col-md-3">
                                    <label for="unit_id" class="form-label fw-bold">Sub Unit</label>
                                    <select @if ($hasTransactions) disabled @endif name="sub_unit_id"
                                        id="" class="form-control sub_unit">
                                        @foreach ($units as $unit)
                                            <option value="{{ $unit->id }}"
                                                {{ $unit->id == $data->unit->related_unit_id ? 'selected' : '' }}>
                                                {{ $unit->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>


                                {{-- Unit --}}
                                <div class="mt-2 col-md-3">
                                    <div class="form-group">
                                        <label for="">Low Stock Quantity</label>
                                        <div class="opening_stocks form-row" style="padding-left: 5px; padding-right:5px;">
                                            <input type="text" name="main_qty" value="{{ $data->main_qty }}"
                                                class="form-control col" placeholder="Pices">
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-3 col-md-3">
                                    <div class="form-group">
                                        <label for=""></label>
                                        <div class="opening_stocks form-row" style="padding-left: 5px; padding-right:5px;">
                                            <input type="text" name="sub_qty" value="{{ $data->sub_qty }}"
                                                class="form-control col" placeholder="Pices">
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if (env('APP_SC') == 'yes')
                                <div class="mt-2 col-md-6">
                                    <div class="row align-items-end">
                                        <div class="col-10 pr-0">
                                            <label for="size" class="form-label fw-bold mb-1">Size </label>
                                            <select class="select2 product_size" name="size[]" multiple data-placeholder="Select Size">
                                                <option value=""></option>
                                                @foreach ($sizes as $size)
                                                    <option value="{{ $size->id }}"
                                                        {{ in_array($size->id, $selectedSizeIds) ? 'selected' : '' }}
                                                        {{ in_array($size->id, $lockedSizeIds ?? []) ? 'disabled' : '' }}>
                                                        {{ $size->size }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-2 pl-1">
                                            <button type="button" class="btn extra_btn mb-0 shadow-sm" data-toggle="modal"
                                                data-target="#addSizeModal">
                                                <i class="feather icon-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="errors">{{ $errors->has('size') ? $errors->first('size') : '' }}</div>
                                </div>
                                <div class="mt-2 col-md-6">
                                    <div class="row align-items-end">
                                        <div class="col-10 pr-0">
                                            <label for="color" class="form-label fw-bold mb-1">Color </label>
                                            <select class="select2 product_color" name="color[]" multiple data-placeholder="Select Color">
                                                <option value=""></option>
                                                 @foreach ($colors as $color)
                                                     <option value="{{ $color->id }}"
                                                         {{ in_array($color->id, $selectedColorIds) ? 'selected' : '' }}
                                                         {{ in_array($color->id, $lockedColorIds ?? []) ? 'disabled' : '' }}>
                                                         {{ $color->color }}</option>
                                                 @endforeach
                                            </select>
                                        </div>
                                        <div class="col-2 pl-1">
                                            <button type="button" class="btn extra_btn mb-0 shadow-sm" data-toggle="modal"
                                                data-target="#addColorModal">
                                                <i class="feather icon-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="errors">{{ $errors->has('color') ? $errors->first('color') : '' }}</div>
                                </div>
                            @endif
                            {{-- Price --}}
                            <div class="mt-2 col-md-6">
                                <label for="purchase_price" class="form-label fw-bold">Purchase Price *</label>
                                <input type="number" step="any" class="form-control" name="purchase_price" id="purchase_price"
                                    value="{{ $data->purchase_price }}">
                                <div class="errors">
                                    {{ $errors->has('purchase_price') ? $errors->first('purchase_price') : '' }}</div>
                            </div>
                            <div class="mt-2 col-md-6">
                                <label class="form-label fw-bold">Sale Price *</label>
                                <input type="number" step="any" class="form-control" value="{{ $data->dis_selling_price ?? 0 }}"
                                    name="dis_selling_price" id="selling_price">
                            </div>

                            <div class="mt-2 col-md-6">
                                <label class="form-label fw-bold">{{ __('Flat Discount (TK)') }}</label>
                                <input type="number" step="any" min="0" class="form-control" value="{{ $data->discount ?? 0 }}"
                                    name="discount" id="discount" placeholder="{{ __('e.g. 150 (Flat TK amount)') }}">
                            </div>

                            <div class="mt-2 col-md-6">
                                <label class="form-label fw-bold">{{ __('Discount Price *') }}</label>
                                <input type="number" step="any" class="form-control" value="{{ $data->selling_price ?? 0 }}"
                                    name="selling_price" id="discount_price" readonly>

                                <div id="price_error" style="color:red; display:none;">
                                    {{ __('Sale price cannot be below purchase price') }}
                                </div>
                            </div>

                            {{-- Variant-Wise Pricing (Health & Beauty: 25mg, 50mg, 100mg / ml / g / Size) --}}
                            <div class="mt-3 col-md-12">
                                <input type="hidden" name="price_variants_submitted" value="1">
                                <div class="p-3" style="background: #f8fafc; border-radius: 8px; border: 1px solid #cbd5e1;">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2" style="gap: 8px;">
                                        <div>
                                            <h6 class="fw-bold text-dark mb-0">
                                                <i class="feather icon-layers mr-1 text-primary"></i> {{ __('Variant-Wise Pricing (Optional — e.g. 25mg, 50mg, 100mg, 100ml)') }}
                                            </h6>
                                            <small class="text-muted">{{ __('Add quantity/weight/volume variants under one product title. Price range & selected image update automatically on the website.') }}</small>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-primary" id="addPriceVariantBtn">
                                            <i class="feather icon-plus mr-1"></i> {{ __('Add Variant') }}
                                        </button>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm bg-white mb-0" id="priceVariantsTable">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th style="min-width:130px;">{{ __('Variant / Qty *') }}</th>
                                                    <th style="min-width:110px;">{{ __('Regular Price') }}</th>
                                                    <th style="min-width:110px;">{{ __('Flat Disc (TK)') }}</th>
                                                    <th style="min-width:110px;">{{ __('Final Price') }}</th>
                                                    <th style="min-width:85px;">{{ __('Stock') }}</th>
                                                    <th style="min-width:120px;">{{ __('Color (Opt)') }}</th>
                                                    <th style="min-width:200px;">{{ __('Variant Image (Opt)') }}</th>
                                                    <th style="width:46px;" class="text-center">#</th>
                                                </tr>
                                            </thead>
                                            <tbody id="priceVariantsBody">
                                                @foreach(($priceVariants ?? collect()) as $vIdx => $pv)
                                                    <tr class="pv-row">
                                                        <td>
                                                            <input type="hidden" name="price_variants[{{ $vIdx }}][id]" value="{{ $pv->id }}">
                                                            <input type="hidden" name="price_variants[{{ $vIdx }}][existing_image]" value="{{ $pv->image }}">
                                                            <input type="hidden" name="price_variants[{{ $vIdx }}][remove_image]" value="0" class="pv-remove-img-flag">
                                                            <input type="text" name="price_variants[{{ $vIdx }}][label]" class="form-control form-control-sm" value="{{ $pv->label }}" placeholder="e.g. 25mg, 50ml" required>
                                                        </td>
                                                        <td><input type="number" step="any" min="0" name="price_variants[{{ $vIdx }}][regular_price]" class="form-control form-control-sm pv-regular" value="{{ $pv->regular_price }}"></td>
                                                        <td><input type="number" step="any" min="0" name="price_variants[{{ $vIdx }}][discount]" class="form-control form-control-sm pv-discount" value="{{ $pv->discount }}"></td>
                                                        <td><input type="number" step="any" name="price_variants[{{ $vIdx }}][sale_price]" class="form-control form-control-sm pv-sale bg-light" value="{{ number_format($pv->sale_price, 2, '.', '') }}" readonly></td>
                                                        <td><input type="number" min="0" name="price_variants[{{ $vIdx }}][stock]" class="form-control form-control-sm" value="{{ $pv->stock }}"></td>
                                                        <td>
                                                            <select name="price_variants[{{ $vIdx }}][color_id]" class="form-control form-control-sm">
                                                                <option value="">-- {{ __('Any') }} --</option>
                                                                @foreach($colors as $c)
                                                                    <option value="{{ $c->id }}" {{ $pv->color_id == $c->id ? 'selected' : '' }}>{{ $c->color }}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center flex-wrap" style="gap:6px;">
                                                                <input type="file" name="price_variants[{{ $vIdx }}][image]" class="form-control-file pv-img-input" accept="image/avif,image/webp,image/*" style="max-width:130px;font-size:11px;">
                                                                @if($pv->image_url)
                                                                    <span class="pv-existing-wrap" style="position:relative;display:inline-block;">
                                                                        <img class="pv-img-preview" src="{{ $pv->image_url }}" style="width:36px;height:36px;object-fit:cover;border-radius:4px;border:1px solid #ddd;">
                                                                        <button type="button" class="pv-clear-existing-img" title="{{ __('Remove') }}" style="position:absolute;top:-5px;right:-5px;width:16px;height:16px;border-radius:50%;border:none;background:#e11d48;color:#fff;font-size:10px;line-height:1;padding:0;cursor:pointer;">&times;</button>
                                                                    </span>
                                                                @else
                                                                    <img class="pv-img-preview" src="" style="display:none;width:36px;height:36px;object-fit:cover;border-radius:4px;border:1px solid #ddd;">
                                                                @endif
                                                            </div>
                                                        </td>
                                                        <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger pv-remove-row" title="{{ __('Remove') }}">&times;</button></td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <small id="noVariantsHint" class="text-muted d-block mt-2" style="{{ ($priceVariants ?? collect())->isNotEmpty() ? 'display:none!important;' : '' }}">{{ __('No variants added yet. Click "+ Add Variant" for products like 25mg / 50mg / 100mg.') }}</small>
                                </div>
                            </div>
                            {{-- status --}}
                            <div class="col-md-3 mt-2">
                                <label for="status" class="form-label fw-bold">{{ __('Status *') }}</label>
                                <select class="select2" name="status">
                                    <option value="1" {{ $data->status == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ $data->status == 0 ? 'selected' : '' }}>Deactive</option>
                                </select>
                                <div class="errors">{{ $errors->has('status') ? $errors->first('status') : '' }}</div>
                            </div>

                            <div class="col-md-3 mt-2">
                                <label for="show_on_website" class="form-label fw-bold">{{ __('Show on Website') }}</label>
                                <div class="d-flex align-items-center mt-1" style="height: 38px; padding: 0 12px; border: 1px solid #ced4da; border-radius: 4px; background: #fff;">
                                    <input type="hidden" name="show_on_website" value="0">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="show_on_website" name="show_on_website" value="1" {{ ($data->show_on_website ?? 1) ? 'checked' : '' }}>
                                        <label class="custom-control-label fw-bold text-success" for="show_on_website">{{ __('Visible on Storefront') }}</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3 mt-2">
                                <label for="section" class="form-label fw-bold">{{ __('Store Section') }}</label>
                                <select class="form-control select2" name="section">
                                    <option value="" {{ empty($data->section) ? 'selected' : '' }}>None / Regular Product</option>
                                    <option value="super_deals" {{ $data->section == 'super_deals' ? 'selected' : '' }}>🔥 Super Deals (Home Left)</option>
                                    <option value="trends" {{ $data->section == 'trends' ? 'selected' : '' }}>✨ Trends (Home Right)</option>
                                    <option value="featured" {{ $data->section == 'featured' ? 'selected' : '' }}>⭐ Featured / Category Feed</option>
                                </select>
                            </div>

                            <div class="col-md-3 mt-2">
                                <label for="badge" class="form-label fw-bold">{{ __('Badge / Tag') }}</label>
                                <input type="text" class="form-control" name="badge" value="{{ $data->badge }}" placeholder="e.g. Flash Sale, #SummerOutfit">
                            </div>

                            @if (env('APP_IMEI') == 'yes')
                            <div class="mt-2 col-md-6">
                                <label for="imei" class="form-label fw-bold">Has IMEI</label>
                                <select class="select2" name="imei">
                                    <option value="0" {{ $data->imei == '0' ? 'selected' : '' }}>No</option>
                                    <option value="1" {{ $data->imei == '1' ? 'selected' : '' }}>Yes</option>
                                </select>
                            </div>
                            @endif
                            @if(is_warranty_enabled())
                            <div class="col-md-12 mt-3 p-3" style="background: #f8fafc; border-radius: 8px; border: 1px solid #e2e8f0;">
                                <div class="row">
                                    <div class="col-md-4 mb-2">
                                        <label class="form-label fw-bold text-dark"><i class="feather icon-shield mr-1 text-primary"></i> {{ __('Warranty Preset / Type') }}</label>
                                        <select class="form-control select2" name="warranty_id" id="product_warranty_id">
                                            <option value="">{{ __('No Warranty / Custom') }}</option>
                                            @foreach ($warranties ?? [] as $w)
                                                <option value="{{ $w->id }}" data-duration="{{ $w->duration }}" data-period="{{ $w->period }}" {{ ($data->warranty_id == $w->id || ($data->warranty_value == $w->duration && $data->warranty_unit == $w->period)) ? 'selected' : '' }}>{{ $w->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <label class="form-label fw-bold text-dark">{{ __('Warranty Duration (Value)') }}</label>
                                        <input type="number" name="warranty_value" id="product_warranty_value" class="form-control" placeholder="e.g. 1, 6, 12" min="0" value="{{ $data->warranty_value }}">
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <label class="form-label fw-bold text-dark">{{ __('Warranty Unit') }}</label>
                                        <select name="warranty_unit" id="product_warranty_unit" class="form-control select2">
                                            <option value="Day" {{ ($data->warranty_unit ?? '') == 'Day' ? 'selected' : '' }}>{{ __('Day') }}</option>
                                            <option value="Month" {{ ($data->warranty_unit ?? 'Month') == 'Month' ? 'selected' : '' }}>{{ __('Month') }}</option>
                                            <option value="Year" {{ ($data->warranty_unit ?? '') == 'Year' ? 'selected' : '' }}>{{ __('Year') }}</option>
                                            <option value="Lifetime" {{ ($data->warranty_unit ?? '') == 'Lifetime' ? 'selected' : '' }}>{{ __('Lifetime') }}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            @endif

                             {{-- Description --}}
                             <div class="mt-2 col-md-12">
                                 <label for="description" class="form-label fw-bold">{{ __('Description') }}</label>
                                 <textarea class="form-control summernote" id="description" name="description" rows="4">{!! $data->description !!}</textarea>
                             </div>

                             {{-- Specifications --}}
                             <div class="mt-2 col-md-12">
                                 <label for="specifications" class="form-label fw-bold">{{ __('Specifications') }}</label>
                                 <textarea class="form-control summernote" id="specifications" name="specifications" rows="4">{!! $data->specifications !!}</textarea>
                                 <small class="text-muted">{{ __('Tip: You can add bullet points or a table (e.g. Fabric: Cotton, Origin: Bangladesh). Displayed on the product page.') }}</small>
                             </div>

                            {{-- Product Images: Main + Multiple Gallery + Color-Wise --}}
                            @php
                                $existingGeneralImages = $data->productImages->whereNull('color_id');
                                $existingColorImages = $data->productImages->whereNotNull('color_id')->groupBy('color_id');
                            @endphp
                            <div class="mt-3 col-md-12">
                                <div class="p-3" style="background: #f8fafc; border-radius: 8px; border: 1px solid #e2e8f0;">
                                    <h6 class="fw-bold text-dark mb-1">
                                        <i class="feather icon-image mr-1 text-primary"></i> {{ __('Product Images (Main, Gallery & Color-Wise)') }}
                                    </h6>
                                    <small class="text-muted d-block mb-3">{{ __('Recommended size: 1080 × 1080 px (1:1 Square). Supports AVIF, WebP, JPG, PNG (auto-converted to WebP for fast loading).') }}</small>
                                    <div class="row">
                                        <div class="col-md-5 mb-3">
                                            <label for="imageInput" class="form-label fw-bold">{{ __('Main Thumbnail Image') }}</label>
                                            <input id="imageInput" class="form-control image-uploadify" type="file" name="images"
                                                accept="image/avif,image/webp,image/*" onchange="readURL(this);">
                                            <input type="hidden" name="old_image" id="oldImageInput" value="{{ $data->images }}">
                                            <div class="mt-2" style="position: relative; display: inline-block;">
                                                <img id="image"
                                                    src="{{ !empty($data->images) ? $data->image_url : asset('backend/images/no_images.png') }}"
                                                    width="110" height="110" style="border-radius: 6px; object-fit: cover; border: 1px solid #ddd;" />
                                                <button type="button" id="clearMainImageBtn"
                                                    title="{{ __('Remove Image') }}"
                                                    style="{{ !empty($data->images) ? 'display:flex;' : 'display:none;' }} position:absolute; top:-7px; right:-7px; width:22px; height:22px; border-radius:50%; border:2px solid #fff; background:#e11d48; color:#fff; font-size:13px; line-height:1; padding:0; align-items:center; justify-content:center; cursor:pointer; box-shadow:0 2px 5px rgba(0,0,0,0.25);">&times;</button>
                                            </div>
                                        </div>
                                        <div class="col-md-7 mb-3">
                                            <label for="galleryImagesInput" class="form-label fw-bold">
                                                {{ __('Add More Gallery Images') }}
                                                <span id="galleryCountBadge" class="badge badge-primary ml-1" style="display:none; font-size:11px;">0</span>
                                            </label>
                                            <input id="galleryImagesInput" class="form-control" type="file" name="gallery_images[]"
                                                accept="image/avif,image/webp,image/*" multiple>
                                            <small class="text-muted d-block mt-1">{{ __('Select multiple photos to append to the product gallery. Click × to remove any photo.') }}</small>
                                            <div id="galleryPreviewContainer" class="d-flex flex-wrap mt-2" style="gap: 10px;"></div>

                                            @if ($existingGeneralImages->count() > 0)
                                                <div class="mt-3">
                                                    <small class="fw-bold text-dark d-block mb-2">{{ __('Existing Gallery Images') }} ({{ $existingGeneralImages->count() }})</small>
                                                    <div class="d-flex flex-wrap" style="gap: 10px;">
                                                        @foreach ($existingGeneralImages as $gImg)
                                                            <div class="existing-img-card border rounded p-1 bg-white text-center" data-img-id="{{ $gImg->id }}" style="width: 90px; position: relative;">
                                                                <button type="button" class="btn-delete-prod-img" data-url="{{ route('product.image.delete', $gImg->id) }}" title="{{ __('Delete') }}"
                                                                    style="position:absolute; top:-7px; right:-7px; width:20px; height:20px; border-radius:50%; border:2px solid #fff; background:#e11d48; color:#fff; font-size:12px; line-height:1; padding:0; display:flex; align-items:center; justify-content:center; cursor:pointer; box-shadow:0 2px 4px rgba(0,0,0,0.25); z-index:2;">&times;</button>
                                                                <img src="{{ $gImg->image_url }}" alt="Gallery" style="width: 80px; height: 80px; object-fit: cover; border-radius: 4px; margin: 0 auto;">
                                                                @if($gImg->is_primary || $data->images === $gImg->image)
                                                                    <span class="badge badge-success primary-badge" style="font-size: 9px; position: absolute; top: 4px; left: 4px;">{{ __('Main') }}</span>
                                                                @endif
                                                                <div class="d-flex justify-content-center mt-1" style="gap: 4px;">
                                                                    <button type="button" class="btn btn-xs btn-outline-success py-0 px-2 btn-set-primary" data-url="{{ route('product.image.primary', $gImg->id) }}" title="{{ __('Set as Main') }}" style="font-size: 10px;">
                                                                        <i class="feather icon-star"></i> {{ __('Main') }}
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    @if (env('APP_SC') == 'yes')
                                        <div class="border-top pt-3 mt-1">
                                            <label class="form-label fw-bold text-dark mb-2">
                                                <i class="feather icon-droplet mr-1 text-danger"></i> {{ __('Color-Wise Images') }}
                                            </label>
                                            <small class="text-muted d-block mb-2">{{ __('Upload or manage images for each selected color.') }}</small>
                                            <div id="colorImagesContainer" class="row">
                                                @foreach ($existingColorImages as $cId => $cImgs)
                                                    @php
                                                        $colorObj = $colors->firstWhere('id', $cId);
                                                        $colorLabel = $colorObj?->color ?? ('Color #' . $cId);
                                                    @endphp
                                                    <div class="col-md-4 mb-3 color-img-box" data-color-id="{{ $cId }}">
                                                        <div class="p-2 bg-white border rounded" style="height: 100%;">
                                                            <div class="d-flex align-items-center mb-2" style="gap: 6px;">
                                                                <span style="width: 14px; height: 14px; border-radius: 50%; border: 1px solid #999; display: inline-block; background: {{ strtolower($colorLabel) }};"></span>
                                                                <strong style="font-size: 13px;">{{ $colorLabel }}</strong>
                                                            </div>
                                                            <div class="d-flex flex-wrap mb-2" style="gap: 6px;">
                                                                @foreach ($cImgs as $cImg)
                                                                    <div class="existing-img-card border rounded p-1 bg-light text-center" data-img-id="{{ $cImg->id }}" style="width: 68px; position: relative;">
                                                                        <button type="button" class="btn-delete-prod-img" data-url="{{ route('product.image.delete', $cImg->id) }}" title="{{ __('Delete') }}"
                                                                            style="position:absolute; top:-6px; right:-6px; width:19px; height:19px; border-radius:50%; border:2px solid #fff; background:#e11d48; color:#fff; font-size:11px; line-height:1; padding:0; display:flex; align-items:center; justify-content:center; cursor:pointer; box-shadow:0 2px 4px rgba(0,0,0,0.25); z-index:2;">&times;</button>
                                                                        <img src="{{ $cImg->image_url }}" style="width: 58px; height: 58px; object-fit: cover; border-radius: 4px; margin: 0 auto;">
                                                                        @if($cImg->is_primary || $data->images === $cImg->image)
                                                                            <span class="badge badge-success primary-badge" style="font-size: 8px; position: absolute; top: 2px; left: 2px;">{{ __('Main') }}</span>
                                                                        @endif
                                                                        <div class="d-flex justify-content-center mt-1" style="gap: 3px;">
                                                                            <button type="button" class="btn btn-xs btn-outline-success py-0 px-1 btn-set-primary" data-url="{{ route('product.image.primary', $cImg->id) }}" title="{{ __('Set as Main') }}" style="font-size: 9px;">
                                                                                <i class="feather icon-star"></i> {{ __('Main') }}
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                            <input type="file" name="color_images[{{ $cId }}][]" class="form-control form-control-sm color-img-input" data-color-id="{{ $cId }}" accept="image/avif,image/webp,image/*" multiple>
                                                            <div class="color-img-preview d-flex flex-wrap mt-2" data-color-id="{{ $cId }}" style="gap: 6px;"></div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            @if (auth()->user()->branch_id == 1)
                                <div class="mt-2 col-md-12">
                                    <label class="form-label fw-bold">Branch *</label>

                                    {{-- All Select Checkbox --}}
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="select_all_branches">
                                        <label class="form-check-label fw-bold" for="select_all_branches">Select
                                            All</label>
                                    </div>

                                    {{-- Branch Checkboxes --}}
                                    <div id="branch_checkbox_list">
                                        @foreach ($allBranch as $branch)
                                            <div class="form-check">
                                                <input class="form-check-input branch-checkbox" type="checkbox"
                                                    name="branch_id[]" value="{{ $branch->id }}"
                                                    id="branch_{{ $branch->id }}"
                                                    {{ in_array($branch->id, old('branch_id', $selectedBranchIds->toArray() ?? [])) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="branch_{{ $branch->id }}">
                                                    {{ $branch->name }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="text-danger">
                                        {{ $errors->has('branch_id') ? $errors->first('branch_id') : '' }}
                                    </div>
                                </div>
                            @endif

                            <div class="mt-3 text-center col-12">
                                <button id="submitBtn" class="btn save_btn" type="submit"> Save </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addSizeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="addSizeForm">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">{{ __('Add New Size') }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label ml-3">{{ __('Size Name') }}</label>
                            <input type="text" class="form-control" name="size_name" id="size_name"
                                placeholder="{{ __('Size Name') }}">
                        </div>
                        <div id="sizeError" class="text-danger"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn cancel_btn" data-dismiss="modal">{{ __('Close') }}</button>
                        <button type="submit" class="btn save_btn">{{ __('Save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- color Modal -->
    <div class="modal fade" id="addColorModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="addColorForm">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">{{ __('Add New Color') }}</h5>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label ml-3"> {{ __('Color Name') }} </label>
                            <input type="text" class="form-control" name="color_name" placeholder="{{ __('Color Name') }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn cancel_btn" data-dismiss="modal">{{ __('Close') }}</button>
                        <button type="submit" class="btn save_btn">{{ __('Save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
@push('js')
    <script>
        $(document).ready(function() {
            $('.product_size, .product_color').closest('form').on('submit', function() {
                $('.product_size option, .product_color option').prop('disabled', false);
            });

            $('.product_size, .product_color').select2({
                width: '100%',
                theme: 'default',
                templateResult: function(data) {
                    if (data.selected) {
                        return null;
                    }
                    return data.text;
                }
            }).on('select2:unselecting', function(e) {
                var $option = $(this).find('option[value="' + e.params.args.data.id + '"]');
                if ($option.is(':disabled')) {
                    e.preventDefault();
                }
            });

            function disableSelectedRemoveButtons() {
                $('.product_size, .product_color').each(function() {
                    var $select = $(this);
                    setTimeout(function() {
                        $select.next('.select2-container').find('.select2-selection__choice').each(function() {
                            var $choice = $(this);
                            var select2Data = $choice.data('data');
                            if (select2Data) {
                                var $opt = $select.find('option[value="' + select2Data.id + '"]');
                                if ($opt.is(':disabled')) {
                                    $choice.find('.select2-selection__choice__remove').hide();
                                    $choice.css({
                                        'padding-left': '10px',
                                        'opacity': '0.7',
                                        'cursor': 'not-allowed'
                                    });
                                }
                            } else {
                                var title = $choice.attr('title') || $choice.text().trim();
                                title = title.replace(/^[×x\s]+/, '').trim();

                                $select.find('option').each(function() {
                                    var $opt = $(this);
                                    if ($opt.text().trim() === title && $opt.is(':disabled')) {
                                        $choice.find('.select2-selection__choice__remove').hide();
                                        $choice.css({
                                            'padding-left': '10px',
                                            'opacity': '0.7',
                                            'cursor': 'not-allowed'
                                        });
                                    }
                                });
                            }
                        });
                    }, 50);
                });
            }

            disableSelectedRemoveButtons();
            $('.product_size, .product_color').on('change', disableSelectedRemoveButtons);

            $('#addColorForm').on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    url: "{{ route('color.ajaxStore') }}",
                    type: "POST",
                    data: $(this).serialize(),
                    success: function(response) {
                        $('#addColorModal').modal('hide');
                        $('#addColorForm')[0].reset();
                        $('#colorError').text('');
                        if (response.color) {
                            var newOption = new Option(response.color.color_name, response.color.id, false, false);
                            $('select.product_color').append(newOption);
                            var currentValues = $('select.product_color').val() || [];
                            currentValues.push(response.color.id.toString());
                            $('select.product_color').val(currentValues).trigger('change');
                            $('select.product_color').trigger('change.select2');
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            $('#colorError').text(xhr.responseJSON.errors.color_name[0]);
                        } else {
                            toastr.error('Something went wrong!');
                        }
                    }
                });
            });

            $('#addSizeForm').on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    url: "{{ route('size.ajaxStore') }}",
                    type: "POST",
                    data: $(this).serialize(),
                    success: function(response) {
                        $('#addSizeModal').modal('hide');
                        $('#addSizeForm')[0].reset();
                        $('#sizeError').text('');
                        if (response.size) {
                            var newOption = new Option(response.size.size_name, response.size.id, false, false);
                            $('select.product_size').append(newOption);
                            var currentValues = $('select.product_size').val() || [];
                            currentValues.push(response.size.id.toString());
                            $('select.product_size').val(currentValues).trigger('change');
                            $('select.product_size').trigger('change.select2');
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            $('#sizeError').text(xhr.responseJSON.errors.size_name[0]);
                        } else {
                            toastr.error('Something went wrong!');
                        }
                    }
                });
            });
        });
    </script>
    <script>
        document.getElementById('selling_price').addEventListener('input', calculateDiscount);
        document.getElementById('discount').addEventListener('input', calculateDiscount);

        function calculateDiscount() {
            let sale = parseFloat(document.getElementById('selling_price').value) || 0;
            let rawDisc = (document.getElementById('discount').value || '').toString().replace(/[% ,]/g, '');
            let discount = Math.max(0, parseFloat(rawDisc) || 0);
            let finalPrice = Math.max(0, sale - discount);
            document.getElementById('discount_price').value = finalPrice.toFixed(2);
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectAll = document.getElementById('select_all_branches');
            const checkboxes = document.querySelectorAll('.branch-checkbox');
            if (!selectAll) return;

            selectAll.addEventListener('change', function() {
                checkboxes.forEach(checkbox => {
                    checkbox.checked = selectAll.checked;
                });
            });

            // Sync "Select All" if all are manually selected/deselected
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    selectAll.checked = [...checkboxes].every(cb => cb.checked);
                });
            });
        });
    </script>


    <script type="text/javascript">
        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#image')
                        .attr('src', e.target.result)
                        .width(110)
                        .height(110);
                    $('#clearMainImageBtn').css('display', 'flex');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
        $(document).on('click', '#clearMainImageBtn', function() {
            $('#imageInput').val('');
            $('#oldImageInput').val('');
            $('#image').attr('src', "{{ asset('backend/images/no_images.png') }}").width(110).height(110);
            $(this).hide();
        });
    </script>
    <script>
        $('.main_unit').change(function() {
            $('.sub_unit').html('<option value="">No Related Unit Found</option>');
            var main_unit_id = $(this).find(':selected').val();
            var main_unit_text = $(this).find(':selected').text();

            let url = "{{ route('product-unit', 'my_id') }}".replace('my_id', main_unit_id);

            $.ajax({
                url: url,
                method: 'GET',
                success: function(data) {
                    if (data) {
                        var sub_value = '<option value="">Select Unit</option><option value="' + data
                            .related_unit_id + '">' + data.related_unit.name + '</option>';
                        $('.sub_unit').html(sub_value);

                        // Opening Stock
                        var opening_stock = "";
                        opening_stock +=
                            `<input type="text" name="main_qty" value="" class="form-control col" placeholder="${main_unit_text}">`;
                        $('.opening_stocks').html(opening_stock);
                    } else {
                        $('.sub_unit').html('<option value="" selected>No Related Unit Found</option>');
                        // opening Stock

                        var opening_stock =
                            `<input type="text" name="main_qty" value="" class="form-control col" placeholder="${main_unit_text}">`;
                        $('.opening_stocks').html(opening_stock);
                    }
                }
            });
        });

        $('.sub_unit').change(function() {
            var sub_unit_id = $(this).find(':selected').val();
            var sub_unit_text = $(this).find(':selected').text();

            var main_unit_id = $('.main_unit').find(':selected').val();
            var main_unit_text = $('.main_unit').find(':selected').text();
            var opening_stock = '';
            if (sub_unit_id == "") {
                opening_stock =
                    `<input type="text" name="main_qty" value="" class="form-control col" placeholder="${main_unit_text}">`;
            } else {
                opening_stock +=
                    `<input type="text" name="main_qty" value="" class="form-control col" placeholder="${main_unit_text}" style="margin-right:5px;">`;
                opening_stock +=
                    `<input type="text" name="sub_qty" value="" class="form-control col" placeholder="${sub_unit_text}">`;
            }

            $('.opening_stocks').html(opening_stock);

        });
    </script>
    <script>
        $(document).ready(function() {
            if ($.fn.summernote) {
                $('#description, #specifications').summernote({
                    placeholder: '{{ __("Enter details...") }}',
                    tabsize: 2,
                    height: 180,
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
                        ['fontsize', ['fontsize']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['table', ['table']],
                        ['insert', ['link', 'picture']],
                        ['view', ['fullscreen', 'codeview']]
                    ],
                    callbacks: {
                        onPaste: function(e) {
                            var clipboard = ((e.originalEvent || e).clipboardData || window.clipboardData);
                            if (!clipboard) return;
                            var text = clipboard.getData('text/plain');
                            if (!text) return;
                            e.preventDefault();
                            var clean = text.replace(/\r\n/g, '\n').replace(/\r/g, '\n').replace(/\u00a0/g, ' ').replace(/\n{3,}/g, '\n\n');
                            var lines = clean.split('\n');
                            var fragHtml = '';
                            for (var i = 0; i < lines.length; i++) {
                                var escaped = $('<div>').text(lines[i].trim()).html();
                                if (escaped === '') continue;
                                fragHtml += (fragHtml ? '<br>' : '') + escaped;
                            }
                            if (fragHtml) {
                                document.execCommand('insertHTML', false, fragHtml);
                            }
                        }
                    }
                });
            }

            // Variant-Wise Pricing Repeater (Edit Form)
            var variantColorsOptions = @json($colors->map(fn($c) => ['id' => $c->id, 'name' => $c->color])->values());
            var variantRowIndex = {{ ($priceVariants ?? collect())->count() }};

            function buildColorSelectOptions() {
                var opts = '<option value="">-- {{ __("Any") }} --</option>';
                variantColorsOptions.forEach(function(c) {
                    opts += '<option value="' + c.id + '">' + $('<div>').text(c.name).html() + '</option>';
                });
                return opts;
            }

            function refreshNoVariantHint() {
                var count = $('#priceVariantsBody tr').length;
                if (count === 0) {
                    $('#noVariantsHint').attr('style', '');
                } else {
                    $('#noVariantsHint').attr('style', 'display:none !important;');
                }
            }

            function recalcVariantRow($row) {
                var reg = parseFloat($row.find('.pv-regular').val()) || 0;
                var disc = Math.max(0, parseFloat(($row.find('.pv-discount').val() || '').toString().replace(/[% ,]/g, '')) || 0);
                $row.find('.pv-sale').val(Math.max(0, reg - disc).toFixed(2));
            }

            $('#addPriceVariantBtn').on('click', function() {
                var idx = variantRowIndex++;
                var html = '<tr class="pv-row">'
                    + '<td><input type="text" name="price_variants[' + idx + '][label]" class="form-control form-control-sm" placeholder="e.g. 25mg, 50ml" required></td>'
                    + '<td><input type="number" step="any" min="0" name="price_variants[' + idx + '][regular_price]" class="form-control form-control-sm pv-regular" placeholder="0.00"></td>'
                    + '<td><input type="number" step="any" min="0" name="price_variants[' + idx + '][discount]" class="form-control form-control-sm pv-discount" value="0" placeholder="0.00"></td>'
                    + '<td><input type="number" step="any" name="price_variants[' + idx + '][sale_price]" class="form-control form-control-sm pv-sale bg-light" readonly placeholder="0.00"></td>'
                    + '<td><input type="number" min="0" name="price_variants[' + idx + '][stock]" class="form-control form-control-sm" placeholder="Opt"></td>'
                    + '<td><select name="price_variants[' + idx + '][color_id]" class="form-control form-control-sm">' + buildColorSelectOptions() + '</select></td>'
                    + '<td><div class="d-flex align-items-center" style="gap:6px;"><input type="file" name="price_variants[' + idx + '][image]" class="form-control-file pv-img-input" accept="image/avif,image/webp,image/*" style="max-width:130px;font-size:11px;"><img class="pv-img-preview" src="" style="display:none;width:36px;height:36px;object-fit:cover;border-radius:4px;border:1px solid #ddd;"></div></td>'
                    + '<td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger pv-remove-row" title="{{ __("Remove") }}">&times;</button></td>'
                    + '</tr>';
                $('#priceVariantsBody').append(html);
                refreshNoVariantHint();
            });

            $(document).on('input', '.pv-regular, .pv-discount', function() {
                recalcVariantRow($(this).closest('tr'));
            });
            $(document).on('click', '.pv-remove-row', function() {
                $(this).closest('tr').remove();
                refreshNoVariantHint();
            });
            $(document).on('click', '.pv-clear-existing-img', function() {
                var $tr = $(this).closest('tr');
                $tr.find('.pv-remove-img-flag').val('1');
                $(this).closest('.pv-existing-wrap').remove();
            });
            $(document).on('change', '.pv-img-input', function() {
                var $img = $(this).closest('td').find('.pv-img-preview');
                if (this.files && this.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(ev) { $img.attr('src', ev.target.result).show(); };
                    reader.readAsDataURL(this.files[0]);
                } else {
                    $img.hide().attr('src', '');
                }
            });
            refreshNoVariantHint();

            // Attach input/change event listeners for all price & discount fields
            $('#purchase_price, #selling_price, #discount_price, #discount').on('input change', function() {
                var purchasePrice = parseFloat($('#purchase_price').val()) || 0;
                var sellingPrice = parseFloat($('#discount_price').val());
                if (isNaN(sellingPrice) || sellingPrice === 0) {
                    sellingPrice = parseFloat($('#selling_price').val()) || 0;
                }

                // Check if purchase price is greater than selling price (only if selling price is entered)
                if (sellingPrice > 0 && purchasePrice > sellingPrice) {
                    $('#price_error').show();
                    $('#submitBtn').attr('disabled', true);
                } else {
                    $('#price_error').hide();
                    $('#submitBtn').attr('disabled', false);
                }
            });

            // Dynamic Subcategory & Child Category cascading population
            function loadSubCategoriesForProduct(categoryId, selectedSubId, selectedChildId) {
                var $subSelect = $('#subCategoryId');
                var $childSelect = $('#childCategoryId');
                if (!$subSelect.length) return;

                $subSelect.empty().append('<option value="">{{ __("Select Sub Category") }}</option>');
                if ($childSelect.length) {
                    $childSelect.empty().append('<option value="">{{ __("Select Child Category") }}</option>').trigger('change.select2');
                }

                if (!categoryId) {
                    $subSelect.trigger('change.select2');
                    return;
                }

                $.ajax({
                    url: "{{ route('sub-category.by-category') }}",
                    type: "GET",
                    data: { category_id: categoryId },
                    success: function(data) {
                        $subSelect.empty().append('<option value="">{{ __("Select Sub Category") }}</option>');
                        $.each(data, function(key, value) {
                            var isSel = selectedSubId && String(selectedSubId) === String(value.id);
                            $subSelect.append(new Option(value.name, value.id, isSel, isSel));
                        });
                        $subSelect.trigger('change.select2');
                        if (selectedSubId) {
                            loadChildCategoriesForProduct(selectedSubId, selectedChildId);
                        }
                    }
                });
            }

            function loadChildCategoriesForProduct(subCategoryId, selectedChildId) {
                var $childSelect = $('#childCategoryId');
                if (!$childSelect.length) return;

                $childSelect.empty().append('<option value="">{{ __("Select Child Category") }}</option>');
                if (!subCategoryId) {
                    $childSelect.trigger('change.select2');
                    return;
                }

                $.ajax({
                    url: "{{ route('child-category.by-sub-category') }}",
                    type: "GET",
                    data: { sub_category_id: subCategoryId },
                    success: function(data) {
                        $childSelect.empty().append('<option value="">{{ __("Select Child Category") }}</option>');
                        $.each(data, function(key, value) {
                            var isSel = selectedChildId && String(selectedChildId) === String(value.id);
                            $childSelect.append(new Option(value.name, value.id, isSel, isSel));
                        });
                        $childSelect.trigger('change.select2');
                    }
                });
            }

            $(document).on('change', '#categoryId', function() {
                loadSubCategoriesForProduct($(this).val(), null, null);
            });

            $(document).on('change', '#subCategoryId', function() {
                loadChildCategoriesForProduct($(this).val(), null);
            });

            // Multiple Gallery Images Preview with Remove (×) & Multi-Pick Support
            var galleryFilesStore = new DataTransfer();

            function renderGalleryPreviews() {
                var $container = $('#galleryPreviewContainer');
                var $badge = $('#galleryCountBadge');
                $container.empty();
                var files = Array.from(galleryFilesStore.files);
                if (files.length > 0) {
                    $badge.text(files.length + ' new').show();
                } else {
                    $badge.hide();
                }
                files.forEach(function(file, idx) {
                    var $item = $(
                        '<div class="gallery-preview-item" style="position:relative;width:76px;height:76px;border-radius:6px;overflow:visible;border:1px solid #cbd5e1;background:#fff;padding:2px;">' +
                            '<img src="" style="width:100%;height:100%;object-fit:cover;border-radius:4px;">' +
                            '<button type="button" class="btn-remove-gallery-file" data-index="' + idx + '" title="{{ __("Remove") }}" ' +
                                'style="position:absolute;top:-7px;right:-7px;width:20px;height:20px;border-radius:50%;border:2px solid #fff;background:#e11d48;color:#fff;font-size:12px;line-height:1;padding:0;display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 2px 4px rgba(0,0,0,0.25);">&times;</button>' +
                        '</div>'
                    );
                    $container.append($item);
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $item.find('img').attr('src', e.target.result);
                    };
                    reader.readAsDataURL(file);
                });
            }

            $('#galleryImagesInput').on('change', function() {
                Array.from(this.files || []).forEach(function(file) {
                    galleryFilesStore.items.add(file);
                });
                this.files = galleryFilesStore.files;
                renderGalleryPreviews();
            });

            $(document).on('click', '.btn-remove-gallery-file', function() {
                var removeIdx = parseInt($(this).data('index'), 10);
                var updated = new DataTransfer();
                Array.from(galleryFilesStore.files).forEach(function(file, idx) {
                    if (idx !== removeIdx) {
                        updated.items.add(file);
                    }
                });
                galleryFilesStore = updated;
                var inputEl = document.getElementById('galleryImagesInput');
                if (inputEl) inputEl.files = galleryFilesStore.files;
                renderGalleryPreviews();
            });

            // Dynamic Color-Wise Image Upload Rows with Remove (×) & Multi-Pick Support
            var colorFilesStore = {};

            function renderColorPreviews(cid) {
                var store = colorFilesStore[cid];
                var $prev = $('.color-img-preview[data-color-id="' + cid + '"]');
                $prev.empty();
                if (!store) return;
                Array.from(store.files).forEach(function(file, idx) {
                    var $item = $(
                        '<div style="position:relative;width:60px;height:60px;border-radius:5px;border:1px solid #cbd5e1;background:#fff;padding:2px;">' +
                            '<img src="" style="width:100%;height:100%;object-fit:cover;border-radius:3px;">' +
                            '<button type="button" class="btn-remove-color-file" data-color-id="' + cid + '" data-index="' + idx + '" title="{{ __("Remove") }}" ' +
                                'style="position:absolute;top:-6px;right:-6px;width:19px;height:19px;border-radius:50%;border:2px solid #fff;background:#e11d48;color:#fff;font-size:11px;line-height:1;padding:0;display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 2px 4px rgba(0,0,0,0.25);">&times;</button>' +
                        '</div>'
                    );
                    $prev.append($item);
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $item.find('img').attr('src', e.target.result);
                    };
                    reader.readAsDataURL(file);
                });
            }

            function syncColorImageBoxes() {
                var $container = $('#colorImagesContainer');
                if (!$container.length) return;
                var selected = [];
                $('select.product_color option:selected').each(function() {
                    var val = $(this).val();
                    if (val) {
                        selected.push({ id: String(val), name: $(this).text().trim() });
                    }
                });
                var selectedIds = selected.map(function(c) { return c.id; });

                // Remove boxes for deselected colors ONLY if they have no saved DB images
                $container.find('.color-img-box').each(function() {
                    var boxId = String($(this).data('color-id'));
                    var hasSaved = $(this).find('.existing-img-card').length > 0;
                    if (selectedIds.indexOf(boxId) === -1 && !hasSaved) {
                        delete colorFilesStore[boxId];
                        $(this).remove();
                    }
                });

                // Add boxes for newly selected colors
                selected.forEach(function(c) {
                    if ($container.find('.color-img-box[data-color-id="' + c.id + '"]').length === 0) {
                        colorFilesStore[c.id] = new DataTransfer();
                        var safeName = $('<div>').text(c.name).html();
                        var html =
                            '<div class="col-md-4 mb-3 color-img-box" data-color-id="' + c.id + '">' +
                                '<div class="p-2 bg-white border rounded" style="height:100%;">' +
                                    '<div class="d-flex align-items-center mb-2" style="gap:6px;">' +
                                        '<span style="width:14px;height:14px;border-radius:50%;border:1px solid #999;display:inline-block;background:' + safeName.toLowerCase() + ';"></span>' +
                                        '<strong style="font-size:13px;">' + safeName + '</strong>' +
                                    '</div>' +
                                    '<input type="file" name="color_images[' + c.id + '][]" class="form-control form-control-sm color-img-input" data-color-id="' + c.id + '" accept="image/avif,image/webp,image/*" multiple>' +
                                    '<div class="color-img-preview d-flex flex-wrap mt-2" data-color-id="' + c.id + '" style="gap:8px;"></div>' +
                                '</div>' +
                            '</div>';
                        $container.append(html);
                    }
                });
            }

            $(document).on('change', 'select.product_color', syncColorImageBoxes);
            $(document).on('change', '.color-img-input', function() {
                var cid = String($(this).data('color-id'));
                if (!colorFilesStore[cid]) {
                    colorFilesStore[cid] = new DataTransfer();
                }
                Array.from(this.files || []).forEach(function(file) {
                    colorFilesStore[cid].items.add(file);
                });
                this.files = colorFilesStore[cid].files;
                renderColorPreviews(cid);
            });
            $(document).on('click', '.btn-remove-color-file', function() {
                var cid = String($(this).data('color-id'));
                var removeIdx = parseInt($(this).data('index'), 10);
                if (!colorFilesStore[cid]) return;
                var updated = new DataTransfer();
                Array.from(colorFilesStore[cid].files).forEach(function(file, idx) {
                    if (idx !== removeIdx) {
                        updated.items.add(file);
                    }
                });
                colorFilesStore[cid] = updated;
                var inputEl = document.querySelector('.color-img-input[data-color-id="' + cid + '"]');
                if (inputEl) inputEl.files = updated.files;
                renderColorPreviews(cid);
            });
            syncColorImageBoxes();

            // Delete existing gallery / color image
            $(document).on('click', '.btn-delete-prod-img', function() {
                var $btn = $(this);
                var $card = $btn.closest('.existing-img-card');
                if (!confirm('{{ __("Delete this image?") }}')) return;
                $.ajax({
                    url: $btn.data('url'),
                    type: 'DELETE',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(res) {
                        if (res.success) {
                            $card.fadeOut(200, function() { $(this).remove(); });
                            if (typeof res.new_primary_image !== 'undefined') {
                                $('#oldImageInput').val(res.new_primary_image || '');
                                if (res.new_primary_url) {
                                    $('#image').attr('src', res.new_primary_url);
                                }
                            }
                            if (typeof toastr !== 'undefined') toastr.success(res.message);
                        }
                    },
                    error: function() {
                        if (typeof toastr !== 'undefined') toastr.error('{{ __("Failed to delete image") }}');
                    }
                });
            });

            // Set existing gallery / color image as primary
            $(document).on('click', '.btn-set-primary', function() {
                var $btn = $(this);
                var $card = $btn.closest('.existing-img-card');
                $.ajax({
                    url: $btn.data('url'),
                    type: 'POST',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(res) {
                        if (res.success) {
                            $('.primary-badge').remove();
                            $card.append('<span class="badge badge-success primary-badge" style="font-size: 9px; position: absolute; top: 4px; left: 4px;">{{ __("Main") }}</span>');
                            $('#oldImageInput').val(res.primary_image || '');
                            if (res.primary_url) {
                                $('#image').attr('src', res.primary_url);
                            }
                            if (typeof toastr !== 'undefined') toastr.success(res.message);
                        }
                    },
                    error: function() {
                        if (typeof toastr !== 'undefined') toastr.error('{{ __("Failed to set primary image") }}');
                    }
                });
            });

            // Warranty auto-fill on preset selection
            $('#product_warranty_id').on('change', function() {
                var selected = $(this).find('option:selected');
                var duration = selected.data('duration');
                var period = selected.data('period');
                if (duration !== undefined && duration !== null && duration !== '') {
                    $('#product_warranty_value').val(duration);
                } else {
                    $('#product_warranty_value').val('');
                }
                if (period) {
                    $('#product_warranty_unit').val(period).trigger('change');
                }
            });
        });
    </script>
@endpush

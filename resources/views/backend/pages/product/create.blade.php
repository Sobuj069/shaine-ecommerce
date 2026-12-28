@extends('backend.layouts.master')
@section('section-title', __('Product'))
@section('page-title', __('Add Product'))

@push('css')
@endpush

@if (check_permission('product.update'))
    @section('action-button')
        <a href="{{ route('product.index') }}" class="btn add_list_btn">
            <i class="mr-2 feather icon-list"></i>
            {{ __('All Product') }}
        </a>
    @endsection
@endif

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card m-b-30 card_style">
                <div class="card-body">
                    <div>
                        <form id="productCreateForm" class="row g-3 needs-validation" method="POST" action="{{ route('product.store') }}"
                            enctype="multipart/form-data" novalidate>
                            @csrf
                            {{-- Product name --}}
                            <div class="mt-2 col-md-6">
                                <label for="name" class="form-label fw-bold">{{ __('Name *') }}</label>
                                <input type="text" onfocus="this.select()" autofocus class="form-control" name="name"
                                    placeholder="{{ __('Enter Name') }}">
                                <div class="errors">{{ $errors->has('name') ? $errors->first('name') : '' }}</div>
                            </div>

                            {{-- Product barcode  --}}
                            <div class="mt-2 col-md-6">
                                <label for="barcode" class="form-label fw-bold">
                                    {{ __('Barcode') }}
                                    <span class="badge badge-success ml-1 text-white" style="font-size: 11px; font-weight: normal; background-color: #28a745;">
                                        <i class="feather icon-zap"></i> {{ __('Scan to Auto-Save') }}
                                    </span>
                                </label>
                                <input type="text" id="barcode" class="form-control" placeholder="{{ __('Enter or Scan Barcode') }}" name="barcode" autocomplete="off">
                                <div class="errors">{{ $errors->has('barcode') ? $errors->first('barcode') : '' }}</div>
                            </div>

                            {{-- Category --}}
                            <div class="mt-2 col-md-4">
                                <div class="row align-items-end">
                                    <div class="col-9 pr-0">
                                        <label for="categoryId" class="form-label fw-bold mb-1">{{ __('Category *') }}</label>
                                        <select class="select2" name="category_id" id="categoryId">
                                            <option value="">{{ __('Select Category') }}</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="errors text-danger text-[10px]">
                                            {{ $errors->has('category_id') ? $errors->first('category_id') : '' }}</div>
                                    </div>
                                    <div class="col-3 pl-1">
                                        <button data-toggle="modal" type="button" data-target="#addModal1"
                                            class="btn extra_btn mb-0 shadow-sm w-100">
                                            <i class="feather icon-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            {{-- Sub Category --}}
                            @if (env('APP_SUB_CATEGORY') == 'yes')
                                <div class="mt-2 col-md-4">
                                    <div class="row align-items-end">
                                        <div class="col-9 pr-0">
                                            <label for="subCategoryId" class="form-label fw-bold mb-1">{{ __('Sub Category') }}</label>
                                            <select class="select2" name="sub_category_id" id="subCategoryId">
                                                <option value="">{{ __('Select Sub Category') }}</option>
                                            </select>
                                        </div>
                                        <div class="col-3 pl-1">
                                            <a href="{{ route('sub-category.index') }}" target="_blank" class="btn extra_btn mb-0 shadow-sm w-100" title="{{ __('Manage Sub Categories') }}">
                                                <i class="feather icon-plus"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                {{-- Child Category --}}
                                <div class="mt-2 col-md-4">
                                    <div class="row align-items-end">
                                        <div class="col-9 pr-0">
                                            <label for="childCategoryId" class="form-label fw-bold mb-1">{{ __('Child Category') }}</label>
                                            <select class="select2" name="child_category_id" id="childCategoryId">
                                                <option value="">{{ __('Select Child Category') }}</option>
                                            </select>
                                        </div>
                                        <div class="col-3 pl-1">
                                            <a href="{{ route('child-category.index') }}" target="_blank" class="btn extra_btn mb-0 shadow-sm w-100" title="{{ __('Manage Child Categories') }}">
                                                <i class="feather icon-plus"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            {{-- Brand --}}
                            <div class="mt-2 col-md-6">
                                <div class="row align-items-end">
                                    <div class="col-10 pr-0">
                                        <label for="brand_id" class="form-label fw-bold mb-1">{{ __('Brand') }}</label>
                                        <select class="select2" name="brand_id" id="brandId">
                                            <option selected value="">{{ __('Select Brand') }}</option>
                                            @foreach ($brands as $brand)
                                                <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-2 pl-1">
                                        <button data-toggle="modal" type="button" data-target="#addModal"
                                            class="btn extra_btn mb-0 shadow-sm">
                                            <i class="feather icon-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            {{-- Unit --}}
                            @if(is_unit_enabled())
                            <div class="mt-2 col-md-3 ">
                                <label for="unit_id" class="form-label fw-bold">{{ __('Main Unit') }}</label>
                                <select class="select2 main_unit" name="unit_id">
                                    @foreach ($units as $unit)
                                        <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Unit --}}
                            <div class="mt-2 col-md-3 ">
                                <label for="unit_id" class="form-label fw-bold">{{ __('Sub Unit') }}</label>
                                <select name="sub_unit_id" id="" class="form-control sub_unit">
                                    <option value="">{{ __('No Related Unit Found') }}</option>
                                </select>
                            </div>
                            @endif

                            {{-- Unit --}}
                            <div class="mt-2 {{ is_unit_enabled() ? 'col-md-6' : 'col-md-12' }} ">
                                <div class="form-group">
                                    <label for="">{{ __('Low Stock Quantity') }}</label>
                                    <div class="opening_stocks form-row" style="padding-left: 5px; padding-right:5px;">
                                        <input type="text" name="main_qty" value="" class="form-control col"
                                            placeholder="{{ __('Pcs') }}">
                                    </div>
                                </div>
                            </div>
                            {{-- variation --}}
                            @if (env('APP_SC') == 'yes')
                                <div class="mt-2 col-md-6">
                                    <div class="row align-items-end">
                                        <div class="col-10 pr-0">
                                            <label for="size" class="form-label fw-bold mb-1">{{ __('Size') }} </label>
                                            <select class="select2 product_size" name="size[]" multiple data-placeholder="{{ __('Select Size') }}">
                                                <option value=""></option>
                                                @foreach ($sizes as $size)
                                                    <option value="{{ $size->id }}">{{ $size->size }}</option>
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
                                            <label for="color" class="form-label fw-bold mb-1">{{ __('Color') }} </label>
                                            <select class="select2 product_color" name="color[]" multiple data-placeholder="{{ __('Select Color') }}">
                                                <option value=""></option>
                                                @foreach ($colors as $color)
                                                    <option value="{{ $color->id }}"> {{ $color->color }}</option>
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
                                <label for="purchase_price" class="form-label fw-bold">{{ __('Purchase Price *') }}</label>
                                <input type="number" step="any" class="form-control" name="purchase_price" id="purchase_price" placeholder="0.00">
                                <div class="errors">
                                    {{ $errors->has('purchase_price') ? $errors->first('purchase_price') : '' }}
                                </div>
                            </div>
                            <div class="mt-2 col-md-6">
                                <label class="form-label fw-bold">{{ __('Sale Price *') }}</label>
                                <input type="number" step="any" class="form-control" name="dis_selling_price" id="selling_price" placeholder="0.00">
                            </div>

                            <div class="mt-2 col-md-6">
                                <label class="form-label fw-bold">{{ __('Flat Discount (TK)') }}</label>
                                <input type="number" step="any" min="0" class="form-control" name="discount" id="discount" placeholder="{{ __('e.g. 150 (Flat TK amount)') }}">
                            </div>

                            <div class="mt-2 col-md-6">
                                <label class="form-label fw-bold">{{ __('Discount Price *') }}</label>
                                <input type="number" step="any" class="form-control" name="selling_price" id="discount_price"
                                    readonly placeholder="0.00">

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
                                                    <th style="min-width:185px;">{{ __('Variant Image (Opt)') }}</th>
                                                    <th style="width:46px;" class="text-center">#</th>
                                                </tr>
                                            </thead>
                                            <tbody id="priceVariantsBody"></tbody>
                                        </table>
                                    </div>
                                    <small id="noVariantsHint" class="text-muted d-block mt-2">{{ __('No variants added yet. Click "+ Add Variant" for products like 25mg / 50mg / 100mg.') }}</small>
                                </div>
                            </div>
                            {{-- status --}}
                            <div class="col-md-3 mt-2">
                                <label for="status" class="form-label fw-bold">{{ __('Status *') }}</label>
                                <select class="select2" name="status">
                                    <option value="1">{{ __('Active') }}</option>
                                    <option value="0">{{ __('Deactive') }}</option>
                                </select>
                                <div class="errors">{{ $errors->has('status') ? $errors->first('status') : '' }}</div>
                            </div>
                            <div class="col-md-3 mt-2">
                                <label for="show_on_website" class="form-label fw-bold">{{ __('Show on Website') }}</label>
                                <div class="d-flex align-items-center mt-1" style="height: 38px; padding: 0 12px; border: 1px solid #ced4da; border-radius: 4px; background: #fff;">
                                    <input type="hidden" name="show_on_website" value="0">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="show_on_website" name="show_on_website" value="1" checked>
                                        <label class="custom-control-label fw-bold text-success" for="show_on_website">{{ __('Visible on Storefront') }}</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mt-2">
                                <label for="section" class="form-label fw-bold">{{ __('Store Section') }}</label>
                                <select class="form-control select2" name="section">
                                    <option value="">{{ __('None / Regular Product') }}</option>
                                    <option value="super_deals">🔥 {{ __('Super Deals (Home Left)') }}</option>
                                    <option value="trends">✨ {{ __('Trends (Home Right)') }}</option>
                                    <option value="featured">⭐ {{ __('Featured / Category Feed') }}</option>
                                </select>
                            </div>
                            <div class="col-md-3 mt-2">
                                <label for="badge" class="form-label fw-bold">{{ __('Badge / Tag') }}</label>
                                <input type="text" class="form-control" name="badge" placeholder="e.g. Flash Sale, #SummerOutfit">
                            </div>
                            @if (env('APP_IMEI') == 'yes')
                            <div class="mt-2 col-md-6  ">
                                <label for="imei" class="form-label fw-bold">{{ __('Has IMEI') }}</label>
                                <select class="select2" name="imei">
                                    <option value="0">{{ __('No') }}</option>
                                    <option value="1">{{ __('Yes') }}</option>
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
                                                <option value="{{ $w->id }}" data-duration="{{ $w->duration }}" data-period="{{ $w->period }}">{{ $w->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <label class="form-label fw-bold text-dark">{{ __('Warranty Duration (Value)') }}</label>
                                        <input type="number" name="warranty_value" id="product_warranty_value" class="form-control" placeholder="e.g. 1, 6, 12" min="0">
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <label class="form-label fw-bold text-dark">{{ __('Warranty Unit') }}</label>
                                        <select name="warranty_unit" id="product_warranty_unit" class="form-control select2">
                                            <option value="Day">{{ __('Day') }}</option>
                                            <option value="Month" selected>{{ __('Month') }}</option>
                                            <option value="Year">{{ __('Year') }}</option>
                                            <option value="Lifetime">{{ __('Lifetime') }}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            @endif
                             <div class="mt-2 col-md-12">
                                 <label for="description" class="form-label fw-bold">{{ __('Description') }}</label>
                                 <textarea class="form-control summernote" id="description" name="description" rows="4"></textarea>
                             </div>

                             <div class="mt-2 col-md-12">
                                 <label for="specifications" class="form-label fw-bold">{{ __('Specifications') }}</label>
                                 <textarea class="form-control summernote" id="specifications" name="specifications" rows="4" placeholder="{{ __('e.g. Style, Fabric, Size, Origin, Weight...') }}"></textarea>
                                 <small class="text-muted">{{ __('Tip: You can add bullet points or a table (e.g. Fabric: Cotton, Origin: Bangladesh). Displayed on the product page.') }}</small>
                             </div>

                            {{-- Product Images: Main + Multiple Gallery + Color-Wise --}}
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
                                            <div class="mt-2" style="position: relative; display: inline-block;">
                                                <img id="image" style="border-radius: 6px; object-fit: cover; border: 1px solid #ddd;"
                                                    src="{{ asset('backend/images/no_images.png') }}" width="110" height="110" />
                                                <button type="button" id="clearMainImageBtn"
                                                    title="{{ __('Remove Image') }}"
                                                    style="display:none; position:absolute; top:-7px; right:-7px; width:22px; height:22px; border-radius:50%; border:2px solid #fff; background:#e11d48; color:#fff; font-size:13px; line-height:1; padding:0; align-items:center; justify-content:center; cursor:pointer; box-shadow:0 2px 5px rgba(0,0,0,0.25);">&times;</button>
                                            </div>
                                        </div>
                                        <div class="col-md-7 mb-3">
                                            <label for="galleryImagesInput" class="form-label fw-bold">
                                                {{ __('Multiple Gallery Images') }}
                                                <span id="galleryCountBadge" class="badge badge-primary ml-1" style="display:none; font-size:11px;">0</span>
                                            </label>
                                            <input id="galleryImagesInput" class="form-control" type="file" name="gallery_images[]"
                                                accept="image/avif,image/webp,image/*" multiple>
                                            <small class="text-muted d-block mt-1">{{ __('You can select multiple photos at once for the product gallery slider. Click × to remove any photo.') }}</small>
                                            <div id="galleryPreviewContainer" class="d-flex flex-wrap mt-2" style="gap: 10px;"></div>
                                        </div>
                                    </div>

                                    @if (env('APP_SC') == 'yes')
                                        <div class="border-top pt-3 mt-1">
                                            <label class="form-label fw-bold text-dark mb-2">
                                                <i class="feather icon-droplet mr-1 text-danger"></i> {{ __('Color-Wise Images') }}
                                            </label>
                                            <small class="text-muted d-block mb-2">{{ __('Select one or more colors above to upload dedicated images for each color.') }}</small>
                                            <div id="colorImagesContainer" class="row"></div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            @if (auth()->user()->branch_id == 1)
                                <div class="mt-2 col-md-12">
                                    <label class="form-label fw-bold">{{ __('Branch *') }}</label>

                                    {{-- All Select Checkbox --}}
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="select_all_branches" checked>
                                        <label class="form-check-label fw-bold" for="select_all_branches">{{ __('Select All') }}</label>
                                    </div>

                                    {{-- Branch Checkboxes --}}
                                    <div id="branch_checkbox_list">
                                        @foreach ($allBranch as $branch)
                                            <div class="form-check">
                                                <input class="form-check-input branch-checkbox" type="checkbox"
                                                    name="branch_id[]" value="{{ $branch->id }}"
                                                    id="branch_{{ $branch->id }}" checked>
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
                                <button id="submitBtn" class="btn save_btn" type="submit"> {{ __('Save') }} </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
    {{-- Add Category Modal --}}
    <form action="#" id="categoryForm" method="POST">
        @csrf
        <x-another-modal title="{{ __('Add Category') }}" sizeClass="modal-md">
            <x-input label="{{ __('Category Name *') }}" type="text" name="name" placeholder="{{ __('Enter Category Name') }}" required />
            @if (auth()->user()->branch_id == 1)
                <div class="mb-3 col-md-12">
                    <label class="form-label fw-bold mb-1">{{ __('Branch *') }}</label>
                    <select name="branch_id[]" class="form-control select2" multiple style="width: 100%">
                        @foreach ($allBranch as $branch_item)
                            <option value="{{ $branch_item->id }}">{{ $branch_item->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
        </x-another-modal>
    </form>

    {{-- Add Brand Modal --}}
    <form action="#" id="brandForm" method="POST">
        @csrf
        <x-add-modal title="{{ __('Add Brand') }}" sizeClass="modal-md">
            <x-input label="{{ __('Brand Name *') }}" type="text" name="name" placeholder="{{ __('Enter Brand Name') }}" required />
            @if (auth()->user()->branch_id == 1)
                <div class="mb-3 col-md-12">
                    <label class="form-label fw-bold mb-1">{{ __('Branch *') }}</label>
                    <select name="branch_id[]" class="form-control select2" multiple style="width: 100%">
                        @foreach ($allBranch as $branch_item)
                            <option value="{{ $branch_item->id }}">{{ $branch_item->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
        </x-add-modal>
    </form>
    <div class="modal fade" id="addSizeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="addSizeForm">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">{{ __('Add New Size') }}</h5>
                        <!-- ✅ Close button in header -->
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
        // toastr compatibility wrapper for ToastMagic
        if (typeof toastr === 'undefined') {
            window.toastr = {
                success: function(msg) {
                    if (typeof window.toastMagic !== 'undefined') {
                        window.toastMagic.success(msg);
                    } else if (typeof ToastMagic !== 'undefined') {
                        (new ToastMagic()).success(msg);
                    } else {
                        console.log('Success:', msg);
                    }
                },
                error: function(msg) {
                    if (typeof window.toastMagic !== 'undefined') {
                        window.toastMagic.error(msg);
                    } else if (typeof ToastMagic !== 'undefined') {
                        (new ToastMagic()).error(msg);
                    } else {
                        console.error('Error:', msg);
                    }
                }
            };
        }

        $(document).ready(function() {

            $('#addColorForm').on('submit', function(e) {
                e.preventDefault();

                $.ajax({
                    url: "{{ route('color.ajaxStore') }}",
                    type: "POST",
                    data: $(this).serialize(),
                    success: function(response) {

                        // Modal hide
                        $('#addColorModal').modal('hide');
                        $('#addColorForm')[0].reset();
                        $('#colorError').text('');
                        if (response.color) {
                            // Create new option
                            var newOption = new Option(response.color.color_name, response.color
                                .id, false, false);

                            // Append to select2
                            $('select.product_color').append(newOption);

                            // ✅ Get current selected values
                            var currentValues = $('select.product_color').val() || [];

                            // ✅ Add new value to selected values array
                            currentValues.push(response.color.id.toString());

                            // ✅ Set multiple values
                            $('select.product_color').val(currentValues).trigger('change');

                            // Refresh select2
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
        });
    </script>
    <script>
        $(document).ready(function() {

            $('#addSizeForm').on('submit', function(e) {
                e.preventDefault();

                $.ajax({
                    url: "{{ route('size.ajaxStore') }}",
                    type: "POST",
                    data: $(this).serialize(),
                    success: function(response) {

                        // Modal hide
                        $('#addSizeModal').modal('hide');
                        $('#addSizeForm')[0].reset();
                        $('#sizeError').text('');

                        // ✅ Dynamically add new option to select2 WITHOUT page reload
                        if (response.size) {
                            // Create new option
                            var newOption = new Option(response.size.size_name, response.size
                                .id, false, false);

                            // Append to select2
                            $('select.product_size').append(newOption);

                            // ✅ Get current selected values
                            var currentValues = $('select.product_size').val() || [];

                            // ✅ Add new value to selected values array
                            currentValues.push(response.size.id.toString());

                            // ✅ Set multiple values
                            $('select.product_size').val(currentValues).trigger('change');

                            // Refresh select2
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


    {{-- JavaScript --}}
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
            $('#image').attr('src', "{{ asset('backend/images/no_images.png') }}").width(110).height(110);
            $(this).hide();
        });
    </script>
    <script>
        $(document).ready(function() {
            // Attach input/change event listeners for all price & discount fields
            $('#purchase_price, #selling_price, #discount_price, #discount').on('input change', function() {
                var purchasePrice = parseFloat($('#purchase_price').val()) || 0;
                var sellingPrice = parseFloat($('#discount_price').val());
                if (isNaN(sellingPrice) || sellingPrice === 0) {
                    sellingPrice = parseFloat($('#selling_price').val()) || 0;
                }

                // Check if purchase price is greater than selling price (only if selling price is entered)
                if (sellingPrice > 0 && purchasePrice > sellingPrice) {
                    $('#price_error').show(); // Show error message
                    $('#submitBtn').attr('disabled', true); // Disable submit button
                } else {
                    $('#price_error').hide(); // Hide error message
                    $('#submitBtn').attr('disabled', false); // Enable submit button
                }
            });
        });
    </script>
    <script>
        //category modal ajax code
        $(document).ready(function() {
            $('#categoryForm').on('submit', function(e) {
                e.preventDefault(); // Prevent the default form submission

                $.ajax({
                    url: "{{ route('category.store') }}", // Define the route for submission
                    method: 'POST',
                    data: $(this).serialize(), // Serialize form data
                    success: function(response) {
                        $('#addModal1').modal('hide');
                        $('#categoryForm')[0].reset();
                        // Reset and reload the dropdown with Select2 re-initialization
                        if ($('#categoryId').data('select2')) {
                            $('#categoryId').select2('destroy');
                        }
                        $('#categoryId').load(location.href + ' #categoryId>*', function() {
                            $('#categoryId').select2({ width: '100%' });
                            toastr.success(response.message || 'Category created successfully');
                        });
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            if (errors && errors.name) {
                                toastr.error(errors.name[0]);
                            } else {
                                toastr.error('Validation failed!');
                            }
                        } else {
                            toastr.error('Something went wrong!');
                        }
                    }
                });
            });
        });
    </script>
    <script>
        //Brand modal ajax code
        $(document).ready(function() {
            $('#brandForm').on('submit', function(e) {
                e.preventDefault(); // Prevent the default form submission

                $.ajax({
                    url: "{{ route('brand.store') }}", // Define the route for submission
                    method: 'POST',
                    data: $(this).serialize(), // Serialize form data
                    success: function(response) {
                        $('#addModal').modal('hide');
                        $('#brandForm')[0].reset();
                        // Reset and reload the dropdown with Select2 re-initialization
                        if ($('#brandId').data('select2')) {
                            $('#brandId').select2('destroy');
                        }
                        $('#brandId').load(location.href + ' #brandId>*', function() {
                            $('#brandId').select2({ width: '100%' });
                            toastr.success(response.message || 'Brand created successfully');
                        });
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            if (errors && errors.name) {
                                toastr.error(errors.name[0]);
                            } else {
                                toastr.error('Validation failed!');
                            }
                        } else {
                            toastr.error('Something went wrong!');
                        }
                    }
                });
            });
        });
    </script>
    <script>
        $('.main_unit').change(function() {
            $('.sub_unit').html('<option value="">{{ __('No Related Unit Found') }}</option>');
            var main_unit_id = $(this).find(':selected').val();
            var main_unit_text = $(this).find(':selected').text();

            let url = "{{ route('product-unit', 'my_id') }}".replace('my_id', main_unit_id);

            $.ajax({
                url: url,
                method: 'GET',
                success: function(data) {
                    if (data) {
                        var sub_value = '<option value="">{{ __('Select Unit') }}</option><option value="' + data
                            .related_unit_id + '">' + data.related_unit.name + '</option>';
                        $('.sub_unit').html(sub_value);

                        // Opening Stock
                        var opening_stock = "";
                        opening_stock +=
                            `<input type="text" name="main_qty" value="" class="form-control col" placeholder="${main_unit_text}">`;
                        $('.opening_stocks').html(opening_stock);
                    } else {
                        $('.sub_unit').html('<option value="" selected>{{ __('No Related Unit Found') }}</option>');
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
                            // Clean copied line endings & collapse extra blank lines so backspace never eats 2 lines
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

            // Variant-Wise Pricing Repeater (Create Form)
            var variantColorsOptions = @json($colors->map(fn($c) => ['id' => $c->id, 'name' => $c->color])->values());
            var variantRowIndex = 0;

            function buildColorSelectOptions() {
                var opts = '<option value="">-- {{ __("Any") }} --</option>';
                variantColorsOptions.forEach(function(c) {
                    opts += '<option value="' + c.id + '">' + $('<div>').text(c.name).html() + '</option>';
                });
                return opts;
            }

            function refreshNoVariantHint() {
                var count = $('#priceVariantsBody tr').length;
                $('#noVariantsHint').toggle(count === 0);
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
                    + '<td><div class="d-flex align-items-center" style="gap:6px;"><input type="file" name="price_variants[' + idx + '][image]" class="form-control-file pv-img-input" accept="image/avif,image/webp,image/*" style="max-width:135px;font-size:11px;"><img class="pv-img-preview" src="" style="display:none;width:34px;height:34px;object-fit:cover;border-radius:4px;border:1px solid #ddd;"></div></td>'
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
            $(document).on('change', '.pv-img-input', function() {
                var $img = $(this).siblings('.pv-img-preview');
                if (this.files && this.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(ev) { $img.attr('src', ev.target.result).show(); };
                    reader.readAsDataURL(this.files[0]);
                } else {
                    $img.hide().attr('src', '');
                }
            });
            refreshNoVariantHint();

            // Fix Select2 focus and dropdown issue inside Bootstrap modals
            $('#addModal, #addModal1').on('shown.bs.modal', function () {
                $(this).find('.select2').select2({
                    dropdownParent: $(this),
                    width: '100%',
                    placeholder: 'Select Branches',
                    allowClear: true
                });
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
                    },
                    error: function() {
                        toastr.error('{{ __("Failed to load subcategories") }}');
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
                    },
                    error: function() {
                        toastr.error('{{ __("Failed to load child categories") }}');
                    }
                });
            }

            $(document).on('change', '#categoryId', function() {
                loadSubCategoriesForProduct($(this).val(), null, null);
            });

            $(document).on('change', '#subCategoryId', function() {
                loadChildCategoriesForProduct($(this).val(), null);
            });

            // Restore old() selections on validation failure
            var oldCatId = "{{ old('category_id') }}";
            var oldSubId = "{{ old('sub_category_id') }}";
            var oldChildId = "{{ old('child_category_id') }}";
            if (oldCatId) {
                loadSubCategoriesForProduct(oldCatId, oldSubId, oldChildId);
            }

            // Multiple Gallery Images Preview with Remove (×) & Multi-Pick Support
            var galleryFilesStore = new DataTransfer();

            function renderGalleryPreviews() {
                var $container = $('#galleryPreviewContainer');
                var $badge = $('#galleryCountBadge');
                $container.empty();
                var files = Array.from(galleryFilesStore.files);
                if (files.length > 0) {
                    $badge.text(files.length + ' selected').show();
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

                // Remove boxes for deselected colors
                $container.find('.color-img-box').each(function() {
                    var boxId = String($(this).data('color-id'));
                    if (selectedIds.indexOf(boxId) === -1) {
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

            // ===============================================================
            // 🚀 BARCODE SCANNER & ENTER AUTO-SAVE SYSTEM
            // ===============================================================
            window._isProductSaving = false;

            function prepareAndSubmitProduct() {
                if (window._isProductSaving) return;

                // 1. Sync price & discount fields
                if (typeof calculateDiscount === 'function') {
                    calculateDiscount();
                }

                var saleVal = $('#selling_price').val();
                var discVal = $('#discount_price').val();
                if ((!discVal || discVal === '' || isNaN(parseFloat(discVal))) && saleVal) {
                    $('#discount_price').val(parseFloat(saleVal).toFixed(2));
                }
                if ($('#purchase_price').val() === '' || isNaN(parseFloat($('#purchase_price').val()))) {
                    $('#purchase_price').val('0');
                }

                // 2. Validate essential fields
                var name = $('input[name="name"]').val() ? $('input[name="name"]').val().trim() : '';
                var categoryId = $('select[name="category_id"]').val();

                if (!name) {
                    toastr.warning('{{ __("Please enter Product Name!") }}');
                    $('input[name="name"]').focus();
                    return;
                }

                if (!categoryId) {
                    toastr.warning('{{ __("Please select a Category!") }}');
                    $('#categoryId').select2('open');
                    return;
                }

                // 3. Prevent multiple submits & show loading feedback
                window._isProductSaving = true;
                toastr.success('{{ __("Barcode scanned! Saving product...") }}');
                $('#submitBtn').html('<i class="feather icon-loader mr-1"></i> {{ __("Saving...") }}');

                // 4. Direct native form submit
                setTimeout(function() {
                    var form = document.getElementById('productCreateForm');
                    if (form) {
                        form.submit();
                    }
                }, 100);
            }

            // A. Trigger on Enter key inside Barcode input
            $('#barcode').on('keydown keypress', function(e) {
                if (e.which === 13 || e.keyCode === 13 || e.key === 'Enter') {
                    e.preventDefault();
                    setTimeout(prepareAndSubmitProduct, 50);
                }
            });

            // B. Trigger on Enter key in any input inside the product form
            $('#productCreateForm input').not('textarea').on('keydown', function(e) {
                if (e.which === 13 || e.keyCode === 13 || e.key === 'Enter') {
                    e.preventDefault();
                    setTimeout(prepareAndSubmitProduct, 50);
                }
            });

            // C. Global Barcode Scanner Auto-Detection (even if not focused on barcode field)
            var scannerBuffer = '';
            var lastCharTime = 0;
            var scannerTimer = null;

            $(document).on('keydown', function(e) {
                // Ignore if modal or textarea/summernote is open
                if ($('.modal.show').length > 0 || $(e.target).is('textarea, .note-editable')) {
                    return;
                }

                var now = Date.now();

                // Reset buffer if delay between characters > 100ms (manual typing is slower)
                if (now - lastCharTime > 100) {
                    scannerBuffer = '';
                }
                lastCharTime = now;

                if (e.which === 13 || e.keyCode === 13 || e.key === 'Enter') {
                    if (scannerBuffer.length >= 3) {
                        e.preventDefault();
                        $('#barcode').val(scannerBuffer);
                        scannerBuffer = '';
                        setTimeout(prepareAndSubmitProduct, 50);
                    }
                } else if (e.key && e.key.length === 1 && !e.ctrlKey && !e.altKey && !e.metaKey) {
                    scannerBuffer += e.key;

                    // Clear previous timer and set debounce for scanners without Enter key
                    clearTimeout(scannerTimer);
                    if (scannerBuffer.length >= 4) {
                        scannerTimer = setTimeout(function() {
                            if (scannerBuffer.length >= 4) {
                                if (!$('#barcode').val() || $(e.target).is('#barcode')) {
                                    $('#barcode').val(scannerBuffer);
                                }
                                scannerBuffer = '';
                                prepareAndSubmitProduct();
                            }
                        }, 250);
                    }
                }
            });
        });
    </script>
@endpush

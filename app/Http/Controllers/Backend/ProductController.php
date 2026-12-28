<?php

namespace App\Http\Controllers\Backend;

use App\Models\Unit;
use App\Models\Brand;
use App\Models\Branch;
use App\Models\Product;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\ChildCategory;
use App\Models\ProductImage;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Variation;
use App\Models\BranchBrand;
use App\Models\Rack;
use App\Models\BranchRack;
use App\Models\ProductSize;
use App\Models\ProductColor;
use App\Models\PurchaseItem;
use Illuminate\Http\Request;
use App\Models\BranchProduct;
use App\Models\BranchCategory;
use App\Models\BusinessSetting;
use App\Models\StoreSection;
use App\Models\ProductVariation;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', auth()->user()->branch_id);
        $data['product_id'] = $request->product_id;
        $data['category_id'] = $request->category_id;
        $data['sub_category_id'] = $request->sub_category_id;
        $data['child_category_id'] = $request->child_category_id;
        $data['barcode'] = $request->barcode;
        $data['subCategories'] = $request->category_id ? SubCategory::where('category_id', $request->category_id)->orderBy('name', 'asc')->get() : SubCategory::orderBy('name', 'asc')->get();
        $data['childCategories'] = $request->sub_category_id ? ChildCategory::where('sub_category_id', $request->sub_category_id)->orderBy('name', 'asc')->get() : ChildCategory::orderBy('name', 'asc')->get();
        $query = Product::with(['brand', 'category', 'subCategory', 'childCategory', 'productImages.color', 'unit.related_unit'])->where('is_service', 0);

        if ($userBranchId == 1) {
            if ($filterBranchId && empty($request->barcode) && empty($request->product_id)) {
                $productIds = BranchProduct::where('branch_id', $filterBranchId)->pluck('product_id');
                $categoryds = BranchCategory::where('branch_id', $filterBranchId)->pluck('category_id');
                $query->whereIn('id', $productIds);
                $data['produc'] = Product::whereIn('id', $productIds)->where('is_service', 0)->orderBy('id', 'desc')->paginate(20);
                $data['categories'] = Category::whereIn('id', $categoryds)->orderBy('id', 'desc')->get();
            } else {
                $data['produc'] = Product::where('is_service', 0)->orderBy('id', 'desc')->paginate(20);
                $data['categories'] = Category::orderBy('id', 'desc')->get();
            }
        } else {
            $categoryds = BranchCategory::where('branch_id', $userBranchId)->pluck('category_id');
            $productIds = BranchProduct::where('branch_id', $userBranchId)->pluck('product_id');
            $data['produc'] = Product::whereIn('id', $productIds)->where('is_service', 0)->orderBy('id', 'desc')->paginate(20);
            $query->whereIn('id', $productIds)->orderBy('id', 'desc')->paginate(20);
            $query->whereIn('id', $productIds)->orderBy('id', 'desc')->get();
            $data['categories'] = Category::whereIn('id', $categoryds)->orderBy('id', 'desc')->get();
            $query->whereIn('id', $productIds)->count();
        }

        $data['com'] = BusinessSetting::where('id', 6)->first();

        if ($request->product_id != null) {
            $query->where('id', $request->product_id);
        }
        if ($request->filled('barcode')) {
            $barcodeVal = trim($request->barcode);
            $resolved = function_exists('resolveProductAndVariationFromBarcode') ? resolveProductAndVariationFromBarcode($barcodeVal) : ['product_id' => null];
            if ($resolved['product_id']) {
                $query->where('id', $resolved['product_id']);
            } else {
                $query->where(function($q) use ($barcodeVal) {
                    $q->where('barcode', $barcodeVal)
                      ->orWhere('barcode', 'like', "%{$barcodeVal}%")
                      ->orWhere('name', 'like', "%{$barcodeVal}%")
                      ->orWhereHas('product_variations', function($vq) use ($barcodeVal) {
                          $vq->where('barcode', $barcodeVal)->orWhere('barcode', 'like', "%{$barcodeVal}%");
                      });
                });
            }
        }
        if ($request->category_id != null) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->sub_category_id != null) {
            $query->where('sub_category_id', $request->sub_category_id);
        }
        if ($request->child_category_id != null) {
            $query->where('child_category_id', $request->child_category_id);
        }
        if ($request->filled('section')) {
            if ($request->section === 'none') {
                $query->whereNull('section');
            } else {
                $query->where('section', $request->section);
            }
        }
        $data['section'] = $request->section;
        $data['storeSections'] = StoreSection::ordered()->get();
        $data['storeSectionsMap'] = $data['storeSections']->keyBy('key');
        $data['products'] = $query
            ->orderBy('created_at', 'DESC')
            ->paginate(15)->appends($request->all());

        return view('backend.pages.product.index', $data);
    }

    public function create()
    {

        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', auth()->user()->branch_id);

        if ($userBranchId == 1) {
            if ($filterBranchId) {
                $productIds = BranchProduct::where('branch_id', $filterBranchId)->pluck('product_id');
                $categoryds = BranchCategory::where('branch_id', $filterBranchId)->pluck('category_id');
                $brandids = BranchBrand::where('branch_id', $filterBranchId)->pluck('brand_id');
                $data['products'] = Product::whereIn('id', $productIds)->orderBy('id', 'desc')->paginate(20);
                $data['allProduct'] = Product::whereIn('id', $productIds)->orderBy('id', 'desc')->get();
                $data['categories'] = Category::whereIn('id', $categoryds)->orderBy('id', 'desc')->get();
                $data['brands'] = Brand::whereIn('id', $brandids)->orderBy('id', 'desc')->get();
            } else {
                $data['allProduct'] = Product::orderBy('id', 'desc')->get();
                $data['products']  = Product::orderBy('id', 'desc')->paginate(20);
                $data['categories'] = Category::orderBy('id', 'desc')->get();
                $data['brands'] = Brand::orderBy('id', 'desc')->get();
            }
        } else {
            $categoryds = BranchCategory::where('branch_id', $userBranchId)->pluck('category_id');
            $brandids = BranchBrand::where('branch_id', $userBranchId)->pluck('brand_id');
            $productIds = BranchProduct::where('branch_id', $userBranchId)->pluck('product_id');
            $data['products']  = Product::whereIn('id', $productIds)->orderBy('id', 'desc')->paginate(20);
            $data['allProduct'] = Product::whereIn('id', $productIds)->orderBy('id', 'desc')->get();
            $data['categories'] = Category::whereIn('id', $categoryds)->orderBy('id', 'desc')->get();
            $data['brands'] = Brand::whereIn('id', $brandids)->orderBy('id', 'desc')->get();
        }

        // $brands = Brand::all();
        // $categories = Category::all();
        $data['subCategories'] = SubCategory::orderBy('name', 'asc')->get();
        $data['childCategories'] = collect();
        $data['warranties'] = \App\Models\Warranty::where('status', 1)->orderBy('id', 'asc')->get();
        $variations = Variation::all();
        $sizes = ProductSize::all();
        $colors = ProductColor::all();
        $units = Unit::all();
        $suppliers = Supplier::all();
        $allBranch = Branch::get();
        $warranties = $data['warranties'];
        return view('backend.pages.product.create', $data, compact('allBranch', 'sizes', 'colors', 'variations', 'units', 'suppliers', 'warranties'));
    }

    function generateUniqueBarcode()
    {
        do {
            // always 6 digit (leading zero সহ)
            $barcode = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

            $exists = \App\Models\Product::where('barcode', $barcode)->exists();
        } while ($exists);

        return $barcode;
    }

    public function store(Request $request)
    {
        // dd($request->all());

        $request->validate(
            [
                'name' => 'required',
                'barcode' => 'nullable|unique:products',
                'category_id' => 'required',
                'unit_id' => is_unit_enabled() ? 'required' : 'nullable',
                'purchase_price' => 'required',
                'selling_price' => 'required',
                'status' => 'required',
                'images' => 'nullable|file|mimes:avif,webp,jpeg,jpg,png,gif,svg|max:8192',
                'gallery_images.*' => 'nullable|file|mimes:avif,webp,jpeg,jpg,png,gif,svg|max:8192',
                'color_images.*.*' => 'nullable|file|mimes:avif,webp,jpeg,jpg,png,gif,svg|max:8192',
                'price_variants.*.image' => 'nullable|file|mimes:avif,webp,jpeg,jpg,png,gif,svg|max:8192',
            ],
            [
                'barcode.unique' => 'The product barcode has already been taken !',
            ]
        );

        $product = new Product();
        $product->name = $request->name;
        $product->date = date('Y-m-d');
        if (empty($request->barcode)) {
            $product->barcode = $this->generateUniqueBarcode();
        } else {
            $product->barcode = $request->barcode;
        }

        $product->is_service = 0;
        $product->category_id = $request->category_id;
        $product->sub_category_id = $request->sub_category_id ?: null;
        $product->child_category_id = $request->child_category_id ?: null;
        $product->brand_id = $request->brand_id;
        $product->unit_id = $request->unit_id ?? (is_unit_enabled() ? null : \App\Models\Unit::first()?->id);
        $product->main_qty = $request->main_qty;
        $product->has_serial = $request->has_serial;
        $product->purchase_price = $request->purchase_price !== null ? (float) $request->purchase_price : 0;
        $dis_selling_price = $request->dis_selling_price !== null ? (float) $request->dis_selling_price : 0;
        $product->dis_selling_price = $dis_selling_price;
        // Flat discount amount only (TK)
        $rawDiscount = is_string($request->discount) ? str_replace(['%', ',', ' '], '', $request->discount) : $request->discount;
        $discount = ($rawDiscount !== null && $rawDiscount !== '') ? max(0, (float) $rawDiscount) : 0;
        $product->discount = $discount;
        $product->selling_price = max(0, $dis_selling_price - $discount);
        $product->status = $request->status;
        $product->show_on_website = $request->has('show_on_website') ? ($request->show_on_website ? 1 : 0) : 0;
        $product->section = $request->section;
        $product->badge = $request->badge;
        $product->description = $request->description;
        $product->specifications = $request->specifications;
        $product->imei = $request->imei;

        // Warranty configuration
        $product->warranty_id = $request->warranty_id ?? null;
        if ($request->filled('warranty_id')) {
            $selectedWarranty = \App\Models\Warranty::find($request->warranty_id);
            if ($selectedWarranty) {
                $product->has_warranty = 1;
                $product->warranty_value = $request->filled('warranty_value') ? $request->warranty_value : $selectedWarranty->duration;
                $product->warranty_unit = $request->filled('warranty_unit') ? $request->warranty_unit : $selectedWarranty->period;
            }
        } elseif ($request->filled('warranty_value') || $request->has_warranty == 1) {
            $product->has_warranty = 1;
            $product->warranty_value = $request->warranty_value ?? null;
            $product->warranty_unit = $request->warranty_unit ?? 'Month';
        } else {
            $product->has_warranty = 0;
            $product->warranty_value = null;
            $product->warranty_unit = null;
        }
        $product->created_by = Auth::user()->id;

        if ($product->save()) {
            if ($request->size != null || $request->color != null) {
                $sizes = $request->size ?? [null];
                $colors = $request->color ?? [null];
                foreach ($sizes as $size) {
                    foreach ($colors as $color) {
                        $product->product_variations()->create([
                            'product_id' => $product->id,
                            'size_id' => $size,
                            'color_id' => $color,
                        ]);
                    }
                }
            }
        }

        $image = $request->file('images');
        $uploadDir = public_path('uploads/products');
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        if ($image) {
            $product->images = store_optimized_image($image, $uploadDir, 'main', 1080, 85);
        }

        $this->saveProductImages($request, $product);
        $this->syncPriceVariants($request, $product);

        DB::transaction(function () use ($request, $product) {
            if (auth()->user()->branch_id == 1) {
                foreach (($request->branch_id ?? []) as $branch_id) {
                    // Ensure the category exists in the branch
                    $categoryExists = DB::table('branch_categories')
                        ->where('branch_id', $branch_id)
                        ->where('category_id', $product->category_id)
                        ->exists();

                    if (!$categoryExists) {
                        DB::table('branch_categories')->insert([
                            'branch_id' => $branch_id,
                            'category_id' => $product->category_id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }

                    // Ensure the brand exists in the branch
                    if ($product->brand_id) {
                        $brandExists = DB::table('branch_brands')
                            ->where('branch_id', $branch_id)
                            ->where('brand_id', $product->brand_id)
                            ->exists();

                        if (!$brandExists) {
                            DB::table('branch_brands')->insert([
                                'branch_id' => $branch_id,
                                'brand_id' => $product->brand_id,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }

                    // Save product to the branch
                    BranchProduct::create([
                        'product_id' => $product->id,
                        'branch_id' => $branch_id,
                    ]);
                }
            } else {
                $branch_id = auth()->user()->branch_id;

                // Ensure the category exists in the user's branch
                $categoryExists = DB::table('branch_categories')
                    ->where('branch_id', $branch_id)
                    ->where('category_id', $product->category_id)
                    ->exists();

                if (!$categoryExists) {
                    DB::table('branch_categories')->insert([
                        'branch_id' => $branch_id,
                        'category_id' => $product->category_id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                // Ensure the brand exists in the user's branch
                if ($product->brand_id) {
                    $brandExists = DB::table('branch_brands')
                        ->where('branch_id', $branch_id)
                        ->where('brand_id', $product->brand_id)
                        ->exists();

                    if (!$brandExists) {
                        DB::table('branch_brands')->insert([
                            'branch_id' => $branch_id,
                            'brand_id' => $product->brand_id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }

                // Save product to the user's branch
                BranchProduct::create([
                    'product_id' => $product->id,
                    'branch_id' => $branch_id,
                ]);
            }
        });

        $product->save();
        $product->load('category', 'brand');
        session()->flash('success', __('Product created successfully!'));
        logActivity('Create Product', "Product '{$product->name}' created", $product);
        return Redirect()->route('product.index');
    }

    public function edit(string $id)
    {
        $data['data'] = Product::with(['brand', 'category', 'subCategory', 'childCategory', 'productImages.color', 'unit.related_unit', 'warranty'])->where('id', $id)->first();
        $data['priceVariants'] = ($data['data'] && \Illuminate\Support\Facades\Schema::hasTable('product_price_variants'))
            ? $data['data']->priceVariants()->with('color')->get()
            : collect();
        $data['brands'] = Brand::all();
        $data['categories'] = Category::all();
        $data['subCategories'] = $data['data'] && $data['data']->category_id
            ? SubCategory::where('category_id', $data['data']->category_id)->orderBy('name', 'asc')->get()
            : collect();
        $data['childCategories'] = $data['data'] && $data['data']->sub_category_id
            ? ChildCategory::where('sub_category_id', $data['data']->sub_category_id)->orderBy('name', 'asc')->get()
            : collect();
        $data['sizes'] = ProductSize::all();
        $data['colors'] = ProductColor::all();
        $data['units'] = Unit::all();
        $data['allBranch'] = Branch::get();
        $selectedVariations = ProductVariation::where('product_id', $id)->get();
        $data['selectedColorIds'] = $selectedVariations->pluck('color_id')->filter()->unique()->values()->toArray();
        $data['selectedSizeIds'] = $selectedVariations->pluck('size_id')->filter()->unique()->values()->toArray();
        
        $lockedSizeIds = [];
        $lockedColorIds = [];
        foreach ($selectedVariations as $pv) {
            if ($pv->hasTransactions()) {
                if ($pv->size_id) {
                    $lockedSizeIds[] = $pv->size_id;
                }
                if ($pv->color_id) {
                    $lockedColorIds[] = $pv->color_id;
                }
            }
        }
        $data['lockedSizeIds'] = array_unique($lockedSizeIds);
        $data['lockedColorIds'] = array_unique($lockedColorIds);

        $data['warranties'] = \App\Models\Warranty::where('status', 1)->orderBy('id', 'asc')->get();

        return view('backend.pages.product.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        // dd($request->all());
        $request->validate([
            'name' => 'required',
            'barcode' => 'nullable|unique:products,barcode,' . $id,
            'category_id' => 'required',
            'purchase_price' => 'required',
            'selling_price' => 'required',
            'status' => 'required',
            'images' => 'nullable|file|mimes:avif,webp,jpeg,jpg,png,gif,svg|max:8192',
            'gallery_images.*' => 'nullable|file|mimes:avif,webp,jpeg,jpg,png,gif,svg|max:8192',
            'color_images.*.*' => 'nullable|file|mimes:avif,webp,jpeg,jpg,png,gif,svg|max:8192',
            'price_variants.*.image' => 'nullable|file|mimes:avif,webp,jpeg,jpg,png,gif,svg|max:8192',
        ], [
            'barcode.unique' => 'The product barcode has already been taken !',
        ]);

        $product = Product::findorfail($id);

        if ($request->has('unit_id') && $request->unit_id != $product->unit_id) {
            if ($product->hasTransactions()) {
                session()->flash('error', __('Cannot change product unit because this product already has transaction history.'));
                return back();
            }
        }

        // Check if any variation being deleted has transactions/stock
        $existing = ProductVariation::where('product_id', $product->id)->get();
        $sizes = $request->size ?? [];
        $colors = $request->color ?? [];

        // Ensure locked/transaction size & color IDs are preserved even if omitted by browser due to disabled attribute
        foreach ($existing as $old) {
            if ($old->hasTransactions()) {
                if ($old->size_id && !in_array($old->size_id, $sizes)) {
                    $sizes[] = (string)$old->size_id;
                }
                if ($old->color_id && !in_array($old->color_id, $colors)) {
                    $colors[] = (string)$old->color_id;
                }
            }
        }

        $new = collect();
        if (!empty($sizes) && !empty($colors)) {
            foreach ($sizes as $size) {
                foreach ($colors as $color) {
                    $new->push([$size, $color]);
                }
            }
        } elseif (!empty($sizes) && empty($colors)) {
            foreach ($sizes as $size) {
                $new->push([$size, null]);
            }
        } elseif (empty($sizes) && !empty($colors)) {
            foreach ($colors as $color) {
                $new->push([null, $color]);
            }
        }

        $cannotDelete = [];
        foreach ($existing as $old) {
            $exists = $new->contains(function ($v) use ($old) {
                return $v[0] == $old->size_id && $v[1] == $old->color_id;
            });

            if (!$exists && $old->hasTransactions()) {
                $sizeName = $old->size->size ?? '';
                $colorName = $old->color->color ?? '';
                $comb = [];
                if ($sizeName) $comb[] = "Size: $sizeName";
                if ($colorName) $comb[] = "Color: $colorName";
                $cannotDelete[] = implode(', ', $comb) ?: 'Default Variation';
            }
        }

        if (!empty($cannotDelete)) {
            session()->flash('error', __('Cannot remove variation(s) (:variations) because they have stock or purchase history.', ['variations' => implode(' | ', $cannotDelete)]));
            return back();
        }
        $product->name = $request->name;
        $numberBarcode = rand(000000, 999999);
        if ($product->barcode == NULL) {
            $product->barcode = $numberBarcode;
        } else {
            $product->barcode = $request->barcode;
        }
        $product->category_id = $request->category_id;
        $product->sub_category_id = $request->sub_category_id ?: null;
        $product->child_category_id = $request->child_category_id ?: null;
        $product->brand_id = $request->brand_id;
        $product->unit_id = $request->unit_id ?? $product->unit_id;
        $product->main_qty = $request->main_qty;
        $product->purchase_price = $request->purchase_price !== null ? (float) $request->purchase_price : 0;
        $dis_selling_price = $request->dis_selling_price !== null ? (float) $request->dis_selling_price : 0;
        // Flat discount amount only (TK)
        $rawDiscount = is_string($request->discount) ? str_replace(['%', ',', ' '], '', $request->discount) : $request->discount;
        $discount = ($rawDiscount !== null && $rawDiscount !== '') ? max(0, (float) $rawDiscount) : 0;
        $product->discount = $discount;
        $product->dis_selling_price = $dis_selling_price;
        $product->selling_price = max(0, $dis_selling_price - $discount);
        $product->status = $request->status;
        $product->show_on_website = $request->has('show_on_website') ? ($request->show_on_website ? 1 : 0) : 0;
        $product->section = $request->section;
        $product->badge = $request->badge;
        $product->description = $request->description;
        $product->specifications = $request->specifications;
        $product->imei = $request->imei;

        // Warranty configuration
        $product->warranty_id = $request->warranty_id ?? null;
        if ($request->filled('warranty_id')) {
            $selectedWarranty = \App\Models\Warranty::find($request->warranty_id);
            if ($selectedWarranty) {
                $product->has_warranty = 1;
                $product->warranty_value = $request->filled('warranty_value') ? $request->warranty_value : $selectedWarranty->duration;
                $product->warranty_unit = $request->filled('warranty_unit') ? $request->warranty_unit : $selectedWarranty->period;
            }
        } elseif ($request->filled('warranty_value') || $request->has_warranty == 1) {
            $product->has_warranty = 1;
            $product->warranty_value = $request->warranty_value ?? null;
            $product->warranty_unit = $request->warranty_unit ?? 'Month';
        } else {
            $product->has_warranty = 0;
            $product->warranty_value = null;
            $product->warranty_unit = null;
        }

        if ($product->save()) {

            $sizes = $request->size ?? [];
            $colors = $request->color ?? [];

            $existing = ProductVariation::where('product_id', $product->id)->get();

            foreach ($existing as $old) {
                if ($old->hasTransactions()) {
                    if ($old->size_id && !in_array($old->size_id, $sizes)) {
                        $sizes[] = (string)$old->size_id;
                    }
                    if ($old->color_id && !in_array($old->color_id, $colors)) {
                        $colors[] = (string)$old->color_id;
                    }
                }
            }

            $new = collect();

            // CASE 1: Size + Color Both Provided
            if (!empty($sizes) && !empty($colors)) {
                foreach ($sizes as $size) {
                    foreach ($colors as $color) {
                        $new->push([$size, $color]);

                        ProductVariation::updateOrCreate(
                            [
                                'product_id' => $product->id,
                                'size_id' => $size,
                                'color_id' => $color
                            ],
                            []
                        );
                    }
                }
            }

            // CASE 2: Only Size Provided
            if (!empty($sizes) && empty($colors)) {
                foreach ($sizes as $size) {
                    $new->push([$size, null]);

                    ProductVariation::updateOrCreate(
                        [
                            'product_id' => $product->id,
                            'size_id' => $size,
                            'color_id' => null
                        ],
                        []
                    );
                }
            }

            // CASE 3: Only Color Provided
            if (empty($sizes) && !empty($colors)) {
                foreach ($colors as $color) {
                    $new->push([null, $color]);

                    ProductVariation::updateOrCreate(
                        [
                            'product_id' => $product->id,
                            'size_id' => null,
                            'color_id' => $color
                        ],
                        []
                    );
                }
            }

            // DELETE MISSING VARIATIONS
            foreach ($existing as $old) {
                $exists = $new->contains(function ($v) use ($old) {
                    return $v[0] == $old->size_id && $v[1] == $old->color_id;
                });

                if (!$exists) {
                    $old->delete();
                }
            }
        }

        // if ($product->save()) {
        //     $newSizes = $request->size ?? [];
        //     $newColors = $request->color ?? [];

        //     $desiredCombinations = [];
        //     foreach ($newSizes as $sizeId) {
        //         foreach ($newColors as $colorId) {
        //             $desiredCombinations[] = ['size_id' => $sizeId, 'color_id' => $colorId];
        //         }
        //     }
        //     $existingCombinations = $product->product_variations()->get(['id', 'size_id', 'color_id']);
        //     $existingMap = [];
        //     foreach ($existingCombinations as $variation) {
        //         $existingMap[$variation->size_id . '-' . $variation->color_id] = $variation->id;
        //     }
        //     foreach ($desiredCombinations as $combo) {
        //         $key = $combo['size_id'] . '-' . $combo['color_id'];
        //         if (!isset($existingMap[$key])) {
        //             $product->product_variations()->create($combo);
        //         } else {
        //             unset($existingMap[$key]);
        //         }
        //     }
        //     if (!empty($existingMap)) {
        //         $product->product_variations()->whereIn('id', array_values($existingMap))->delete();
        //     }
        // }


        DB::transaction(function () use ($request, $product) {
            if ($product->save()) {
                if (auth()->user()->branch_id == 1) {
                    $selectedBranchIds = $request->branch_id ?? [];
                    BranchProduct::where('product_id', $product->id)
                        ->whereNotIn('branch_id', $selectedBranchIds)
                        ->delete();
                    foreach ($selectedBranchIds as $branch_id) {
                        BranchProduct::updateOrCreate(
                            [
                                'product_id' => $product->id,
                                'branch_id' => $branch_id,
                            ]
                        );
                    }
                } else {
                    $branch_id = auth()->user()->branch_id;
                    BranchProduct::updateOrCreate(
                        [
                            'product_id' => $product->id,
                            'branch_id' => $branch_id,
                        ]
                    );
                }
            }
        });

        $image = $request->file('images');
        $uploadDir = public_path('uploads/products');
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        if ($image) {
            $imgName = store_optimized_image($image, $uploadDir, 'main', 1080, 85);
            if (!empty($product->images) && file_exists($uploadDir . '/' . $product->images)) {
                @unlink($uploadDir . '/' . $product->images);
            }
            $product->images = $imgName;
        } else {
            $product->images = $request->old_image;
        }

        $this->saveProductImages($request, $product);
        $this->syncPriceVariants($request, $product);

        $product->save();
        $product->load('category', 'brand');
        logActivity('Update Product', "Product '{$product->name}' updated", $product);

        session()->flash('success', __('Product update successfully!'));
        return Redirect()->route('product.index');
    }

    public function updateRacks(Request $request, $id)
    {
        $product = Product::with('racks')->findOrFail($id);
        $rackIds = $request->rack_ids ?? [];
        $product->racks()->sync($rackIds);
        $updatedRacks = $product->racks()->get(['racks.id', 'racks.name']);

        return response()->json([
            'success' => true,
            'message' => __('Rack updated successfully for :name', ['name' => $product->name]),
            'product_id' => $product->id,
            'racks' => $updatedRacks,
        ]);
    }

    public function destroy(string $id)
    {
        $product = Product::findorfail($id);

        if ($product->hasTransactions()) {
            session()->flash('error', __('Cannot delete product because it has purchase or sales transaction history.'));
            return back();
        }
        
        // Capture info BEFORE delete
        $product->load('category', 'brand');
        logActivity('Delete Product', "Product '{$product->name}' deleted", $product);

        if (!empty($product->images) && file_exists(public_path('uploads/products/' . $product->images))) {
            @unlink(public_path('uploads/products/' . $product->images));
        }
        foreach ($product->productImages as $pImg) {
            if (!empty($pImg->image) && !str_starts_with($pImg->image, 'http') && !str_starts_with($pImg->image, '//')) {
                $path = public_path('uploads/products/' . $pImg->image);
                if (file_exists($path)) {
                    @unlink($path);
                }
            }
            $pImg->delete();
        }
        if (\Illuminate\Support\Facades\Schema::hasTable('product_price_variants')) {
            foreach ($product->priceVariants as $pv) {
                if (!empty($pv->image) && !str_starts_with($pv->image, 'http') && !str_starts_with($pv->image, '//')) {
                    $vPath = public_path('uploads/products/' . $pv->image);
                    if (file_exists($vPath)) {
                        @unlink($vPath);
                    }
                }
                $pv->delete();
            }
        }
        $product->delete();
        session()->flash('success', __('Successfully Product Delete!'));
        return back();
    }

    public function multipleBarcode()
    {
        return view('backend.pages.product.multiple-barcode');
    }

    public function print(Request $request)
    {
        $productIds = $request->products;   // product id array
        $variationIds = $request->variation; // variation id array
        $qtys = $request->qty;              // qty array

        $settings = [
            'b_company' => $request->has('b_company'),
            'b_category' => $request->has('b_category'),
            'b_name' => $request->has('b_name'),
            'b_variation' => $request->has('b_variation'),
            'b_price' => $request->has('b_price'),
            'b_vat' => $request->has('b_vat'),
        ];

        $printItems = [];

        foreach ($productIds as $index => $productId) {
            $product = Product::find($productId);
            $variationId = $variationIds[$index] ?? null;
            $qty = (int)($qtys[$index] ?? 1);
            $company = get_setting('com_name');
            $currency = get_setting('com_currency');
            // Variation info load
            $variation = null;
            if ($variationId) {
                $variation = \App\Models\ProductVariation::find($variationId);
            }

            $printItems[] = [
                'company'   => $company,
                'currency'   => $currency,
                'product'   => $product,
                'variation' => $variation,
                'qty'       => $qty,
            ];
        }
        return view('backend.pages.product.print-barcode', compact('printItems', 'settings'));
    }


    public function search(Request $request)
    {
        $data['product_id'] = $request->product_id;
        $data['category_id'] = $request->category_id;

        if ($request->product_id != null) {
            $data['products'] = Product::with(['brand', 'category', 'unit.related_unit'])
                ->where('id', $request->product_id)
                ->paginate(10);
        }
        if ($request->category_id != null) {
            $data['products'] = Product::with(['brand', 'category', 'unit.related_unit'])
                ->where('category_id', $request->category_id)
                ->paginate(10);
        }
        return view('backend.pages.product.index', $data);
    }

    public function updateDescription(Request $request, $id)
    {
        $request->validate([
            'description' => 'nullable|string'
        ]);

        $product = Product::findOrFail($id);
        $product->description = $request->description;
        $product->save();

        return response()->json([
            'status' => 'success',
            'message' => __('Product description updated successfully'),
            'description' => $product->description
        ]);
    }

    public function bulkSection(Request $request)
    {
        $request->validate([
            'product_ids' => 'required|array',
            'product_ids.*' => 'integer',
            'section' => 'nullable|string',
            'badge' => 'nullable|string|max:100',
        ]);

        $section = $request->section === 'none' ? null : $request->section;
        $badge = $request->filled('badge') ? $request->badge : null;

        $updateData = ['section' => $section];
        if ($request->has('badge') && $request->filled('badge')) {
            $updateData['badge'] = $badge;
        } elseif ($request->section === 'none') {
            $updateData['badge'] = null;
        }

        Product::whereIn('id', $request->product_ids)->update($updateData);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => __('Successfully updated ' . count($request->product_ids) . ' products section.'),
                'count' => count($request->product_ids),
                'section' => $section,
            ]);
        }

        session()->flash('success', __('Successfully updated products section.'));
        return back();
    }

    /**
     * Save multiple gallery images and color-wise images for a product.
     */
    protected function saveProductImages(Request $request, Product $product): void
    {
        $uploadDir = public_path('uploads/products');
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $nextSort = (int) ProductImage::where('product_id', $product->id)->max('sort_order') + 1;
        $hasPrimary = !empty($product->images) || ProductImage::where('product_id', $product->id)->where('is_primary', true)->exists();

        // 1. General multiple gallery images
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {
                if (!$file || !$file->isValid()) {
                    continue;
                }
                $imgName = store_optimized_image($file, $uploadDir, 'gal', 1080, 85);

                $isPrimary = false;
                if (!$hasPrimary) {
                    $isPrimary = true;
                    $hasPrimary = true;
                    $product->images = $imgName;
                }

                ProductImage::create([
                    'product_id' => $product->id,
                    'color_id' => null,
                    'image' => $imgName,
                    'is_primary' => $isPrimary,
                    'sort_order' => $nextSort++,
                ]);
            }
        }

        // 2. Color-wise images: color_images[color_id][]
        $colorImages = $request->file('color_images');
        if (is_array($colorImages)) {
            foreach ($colorImages as $colorId => $files) {
                $colorId = is_numeric($colorId) ? (int) $colorId : null;
                if (!$colorId || !is_array($files)) {
                    continue;
                }
                foreach ($files as $file) {
                    if (!$file || !$file->isValid()) {
                        continue;
                    }
                    $imgName = store_optimized_image($file, $uploadDir, 'c' . $colorId, 1080, 85);

                    $isPrimary = false;
                    if (!$hasPrimary) {
                        $isPrimary = true;
                        $hasPrimary = true;
                        $product->images = $imgName;
                    }

                    ProductImage::create([
                        'product_id' => $product->id,
                        'color_id' => $colorId,
                        'image' => $imgName,
                        'is_primary' => $isPrimary,
                        'sort_order' => $nextSort++,
                    ]);
                }
            }
        }
    }

    /**
     * Delete a single product gallery / color image via AJAX.
     */
    public function deleteProductImage($id)
    {
        $img = ProductImage::findOrFail($id);
        $product = Product::find($img->product_id);
        $wasPrimary = ($img->is_primary || ($product && $product->images === $img->image));

        if (!empty($img->image) && !str_starts_with($img->image, 'http') && !str_starts_with($img->image, '//')) {
            $path = public_path('uploads/products/' . $img->image);
            if (file_exists($path)) {
                @unlink($path);
            }
        }
        $img->delete();

        // Re-assign primary if deleted image was primary
        if ($product && $wasPrimary) {
            $next = ProductImage::where('product_id', $product->id)
                ->orderBy('sort_order', 'asc')
                ->orderBy('id', 'asc')
                ->first();
            if ($next) {
                $next->update(['is_primary' => true]);
                $product->images = $next->image;
            } else {
                $product->images = null;
            }
            $product->save();
        }

        return response()->json([
            'success' => true,
            'message' => __('Image deleted successfully'),
            'new_primary_image' => $product ? $product->images : null,
            'new_primary_url' => $product ? $product->image_url : null,
        ]);
    }

    /**
     * Mark a product gallery / color image as primary via AJAX.
     */
    public function setPrimaryProductImage($id)
    {
        $img = ProductImage::findOrFail($id);
        $product = Product::findOrFail($img->product_id);

        ProductImage::where('product_id', $product->id)->update(['is_primary' => false]);
        $img->update(['is_primary' => true]);

        $product->images = $img->image;
        $product->save();

        return response()->json([
            'success' => true,
            'message' => __('Primary image updated successfully'),
            'primary_image' => $img->image,
            'primary_url' => $img->image_url,
        ]);
    }

    /**
     * Save, update, and prune volume/weight/size price variants (e.g. 25mg, 50mg, 100mg) for a product.
     */
    protected function syncPriceVariants(Request $request, Product $product): void
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('product_price_variants')) {
            return;
        }
        if (!$request->has('price_variants') && !$request->has('price_variants_submitted')) {
            return;
        }

        $rows = $request->input('price_variants', []);
        $files = $request->file('price_variants', []);
        $uploadDir = public_path('uploads/products');
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $existing = \App\Models\ProductPriceVariant::where('product_id', $product->id)->get()->keyBy('id');
        $keptIds = [];
        $sort = 0;

        foreach ($rows as $idx => $row) {
            $label = trim((string) ($row['label'] ?? ''));
            if ($label === '') {
                continue;
            }

            $regular = max(0, (float) ($row['regular_price'] ?? 0));
            $rawDisc = is_string($row['discount'] ?? '') ? str_replace(['%', ',', ' '], '', $row['discount']) : ($row['discount'] ?? 0);
            $flatDiscount = max(0, (float) $rawDisc);
            $sale = max(0, $regular - $flatDiscount);
            $stock = (isset($row['stock']) && $row['stock'] !== '') ? (int) $row['stock'] : null;
            $colorId = !empty($row['color_id']) ? (int) $row['color_id'] : null;

            $variantId = !empty($row['id']) ? (int) $row['id'] : null;
            $variant = ($variantId && $existing->has($variantId)) ? $existing->get($variantId) : new \App\Models\ProductPriceVariant(['product_id' => $product->id]);

            $imgName = ($row['existing_image'] ?? '') !== '' ? $row['existing_image'] : $variant->image;
            if (!empty($row['remove_image']) && $imgName) {
                if (!str_starts_with($imgName, 'http') && !str_starts_with($imgName, '//') && file_exists($uploadDir . '/' . $imgName)) {
                    @unlink($uploadDir . '/' . $imgName);
                }
                $imgName = null;
            }

            $uploadedFile = $files[$idx]['image'] ?? null;
            if ($uploadedFile && $uploadedFile->isValid()) {
                if ($variant->image && !str_starts_with($variant->image, 'http') && !str_starts_with($variant->image, '//') && file_exists($uploadDir . '/' . $variant->image)) {
                    @unlink($uploadDir . '/' . $variant->image);
                }
                $imgName = store_optimized_image($uploadedFile, $uploadDir, 'var', 1080, 85);
            }

            $variant->product_id = $product->id;
            $variant->label = $label;
            $variant->regular_price = $regular;
            $variant->discount = $flatDiscount;
            $variant->sale_price = $sale;
            $variant->stock = $stock;
            $variant->color_id = $colorId;
            $variant->image = $imgName;
            $variant->sort_order = $sort++;
            $variant->save();

            $keptIds[] = $variant->id;
        }

        // Delete removed variants and their orphaned images
        foreach ($existing as $oldId => $oldVariant) {
            if (!in_array($oldId, $keptIds, true)) {
                if (!empty($oldVariant->image) && !str_starts_with($oldVariant->image, 'http') && !str_starts_with($oldVariant->image, '//')) {
                    $vPath = $uploadDir . '/' . $oldVariant->image;
                    if (file_exists($vPath)) {
                        @unlink($vPath);
                    }
                }
                $oldVariant->delete();
            }
        }
    }

    /**
     * Toggle product visibility on the customer website via AJAX.
     */
    public function toggleWebsite($id)
    {
        $product = Product::findOrFail($id);
        $product->show_on_website = $product->show_on_website ? 0 : 1;
        $product->save();

        return response()->json([
            'success' => true,
            'show_on_website' => (bool) $product->show_on_website,
            'message' => $product->show_on_website
                ? __('Product is now visible on the website.')
                : __('Product is now hidden from the website.'),
        ]);
    }
}
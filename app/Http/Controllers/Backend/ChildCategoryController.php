<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ChildCategory;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChildCategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('name', 'asc')->get();
        $subCategories = $request->filled('category_id')
            ? SubCategory::where('category_id', $request->category_id)->orderBy('name', 'asc')->get()
            : SubCategory::orderBy('name', 'asc')->get();

        $query = ChildCategory::with(['category', 'subCategory'])
            ->orderBy('order_num', 'asc')
            ->orderBy('id', 'desc');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('sub_category_id')) {
            $query->where('sub_category_id', $request->sub_category_id);
        }

        $childCategories = $query->paginate(20)->appends($request->all());

        return view('backend.pages.category.childcategory', compact('childCategories', 'categories', 'subCategories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sub_category_id' => 'required|exists:sub_categories,id',
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif,svg|max:4096',
            'order_num' => 'nullable|integer',
        ]);

        // Ensure subcategory belongs to selected category
        $subCat = SubCategory::where('id', $request->sub_category_id)
            ->where('category_id', $request->category_id)
            ->first();
        if (!$subCat) {
            $msg = __('Selected subcategory does not belong to the chosen category.');
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            session()->flash('error', $msg);
            return back()->withInput();
        }

        $childCategory = new ChildCategory();
        $childCategory->category_id = $request->category_id;
        $childCategory->sub_category_id = $request->sub_category_id;
        $childCategory->name = $request->name;
        $childCategory->slug = $request->slug ? Str::slug($request->slug) : Str::slug($request->name);
        $childCategory->order_num = $request->order_num ?? 0;

        if ($request->hasFile('image')) {
            $dest = public_path('uploads/childcategories');
            if (!is_dir($dest)) {
                mkdir($dest, 0755, true);
            }
            $file = $request->file('image');
            $fileName = time() . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
            $file->move($dest, $fileName);
            $childCategory->image = $fileName;
        }

        $childCategory->save();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => __('Child category created successfully'),
                'child_category' => $childCategory,
            ]);
        }

        session()->flash('success', __('Child category created successfully'));
        return back();
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sub_category_id' => 'required|exists:sub_categories,id',
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif,svg|max:4096',
            'order_num' => 'nullable|integer',
        ]);

        $subCat = SubCategory::where('id', $request->sub_category_id)
            ->where('category_id', $request->category_id)
            ->first();
        if (!$subCat) {
            session()->flash('error', __('Selected subcategory does not belong to the chosen category.'));
            return back()->withInput();
        }

        $childCategory = ChildCategory::findOrFail($id);
        $childCategory->category_id = $request->category_id;
        $childCategory->sub_category_id = $request->sub_category_id;
        $childCategory->name = $request->name;
        $childCategory->slug = $request->slug ? Str::slug($request->slug) : Str::slug($request->name);
        $childCategory->order_num = $request->order_num ?? $childCategory->order_num ?? 0;

        if ($request->hasFile('image')) {
            $dest = public_path('uploads/childcategories');
            if (!is_dir($dest)) {
                mkdir($dest, 0755, true);
            }
            if (!empty($childCategory->image) && file_exists($dest . '/' . $childCategory->image)) {
                @unlink($dest . '/' . $childCategory->image);
            }
            $file = $request->file('image');
            $fileName = time() . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
            $file->move($dest, $fileName);
            $childCategory->image = $fileName;
        }

        $childCategory->save();

        session()->flash('success', __('Child category updated successfully'));
        return back();
    }

    public function destroy(string $id)
    {
        $childCategory = ChildCategory::findOrFail($id);
        if (!empty($childCategory->image) && file_exists(public_path('uploads/childcategories/' . $childCategory->image))) {
            @unlink(public_path('uploads/childcategories/' . $childCategory->image));
        }
        $childCategory->delete();

        session()->flash('success', __('Child category deleted successfully'));
        return back();
    }

    public function getBySubCategory(Request $request)
    {
        $subCategoryId = $request->sub_category_id;
        if (!$subCategoryId) {
            return response()->json([]);
        }

        $childCategories = ChildCategory::where('sub_category_id', $subCategoryId)
            ->orderBy('order_num', 'asc')
            ->orderBy('name', 'asc')
            ->get();

        return response()->json($childCategories);
    }
}

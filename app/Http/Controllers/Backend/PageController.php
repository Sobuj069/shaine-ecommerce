<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function index(Request $request)
    {
        $query = Page::orderBy('section', 'asc')->orderBy('order_num', 'asc')->orderBy('id', 'asc');
        if ($request->filled('section')) {
            $query->where('section', $request->section);
        }
        $pages = $query->paginate(30)->appends($request->all());
        $sections = Page::SECTIONS;

        return view('backend.pages.page.index', compact('pages', 'sections'));
    }

    public function create()
    {
        $sections = Page::SECTIONS;
        return view('backend.pages.page.create', compact('sections'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'section' => 'required|in:' . implode(',', array_keys(Page::SECTIONS)),
            'content' => 'nullable|string',
            'order_num' => 'nullable|integer',
        ]);

        $slug = $this->makeUniqueSlug($request->slug ?: $request->title);

        Page::create([
            'title' => $request->title,
            'slug' => $slug,
            'section' => $request->section,
            'content' => $request->content,
            'order_num' => (int) ($request->order_num ?? 0),
            'status' => $request->has('status') ? ($request->status ? 1 : 0) : 1,
        ]);

        session()->flash('success', __('Page created successfully!'));
        return redirect()->route('page.index');
    }

    public function edit($id)
    {
        $page = Page::findOrFail($id);
        $sections = Page::SECTIONS;
        return view('backend.pages.page.edit', compact('page', 'sections'));
    }

    public function update(Request $request, $id)
    {
        $page = Page::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'section' => 'required|in:' . implode(',', array_keys(Page::SECTIONS)),
            'content' => 'nullable|string',
            'order_num' => 'nullable|integer',
        ]);

        $slug = $this->makeUniqueSlug($request->slug ?: $request->title, $page->id);

        $page->update([
            'title' => $request->title,
            'slug' => $slug,
            'section' => $request->section,
            'content' => $request->content,
            'order_num' => (int) ($request->order_num ?? 0),
            'status' => $request->has('status') ? ($request->status ? 1 : 0) : 0,
        ]);

        session()->flash('success', __('Page updated successfully!'));
        return redirect()->route('page.index');
    }

    public function destroy($id)
    {
        $page = Page::findOrFail($id);
        $page->delete();

        session()->flash('success', __('Page deleted successfully!'));
        return back();
    }

    public function toggleStatus($id)
    {
        $page = Page::findOrFail($id);
        $page->status = $page->status ? 0 : 1;
        $page->save();

        return response()->json([
            'success' => true,
            'status' => (bool) $page->status,
            'message' => $page->status ? __('Page is now active.') : __('Page is now hidden.'),
        ]);
    }

    protected function makeUniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'page';
        $slug = $base;
        $i = 2;

        while (
            Page::where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $i;
            $i++;
        }

        return $slug;
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as RoutingController;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminPageController extends RoutingController
{
    public function show($slug)
    {
        $page = Page::where('slug', $slug)
            ->where('status', 'publish')
            ->firstOrFail();

        return view('pages.show', compact('page'));
    }

    public function index(Request $request)
    {
        $search = $request->search;

        $query = Page::query();

        if ($search) {
            $query->where('title', 'LIKE', "%{$search}%")
                ->orWhere('slug', 'LIKE', "%{$search}%");
        }

        $pages = $query->latest()->paginate(10)->withQueryString();

        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.pages.create');
    }

    public function store(Request $r)
    {
        $data = [
            'title'       => $r->title,
            'slug'        => Str::slug($r->title),
            'content'     => $r->content,
            'button_text' => $r->button_text,
            'button_link' => $r->button_link,
            'status'      => $r->status ?? 'draft',
        ];

        if ($r->hasFile('image')) {

            $destination = public_path('storage/pages');

            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }

            $file = $r->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();

            $file->move($destination, $filename);

            $data['image'] = 'pages/' . $filename;
        }

        Page::create($data);

        return redirect()->route('admin.pages.index')
            ->with('success', 'Page berhasil dibuat');
    }

    public function edit($id)
    {
        $page = Page::findOrFail($id);
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $data = [
            'title'       => $request->title,
            'slug'        => Str::slug($request->title),
            'content'     => $request->content,
            'button_text' => $request->button_text,
            'button_link' => $request->button_link,
        ];

        if ($request->hasFile('image')) {
            // Hapus yang lama (Sudah benar pakai Storage disk public)
            if ($page->image && Storage::disk('public')->exists($page->image)) {
                Storage::disk('public')->delete($page->image);
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('pages', $filename, 'public');
            $data['image'] = 'pages/' . $filename;
        }

        $page->update($data);
        return redirect()->route('admin.pages.index')->with('success', 'Page berhasil diupdate');
    }

    public function destroy(Page $page)
    {
        if ($page->menus()->count()) {
            return back()->with('error', 'Page sedang dipakai menu');
        }

        if ($page->image && Storage::disk('public')->exists($page->image)) {
            Storage::disk('public')->delete($page->image);
        }

        $page->delete();

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Page berhasil dihapus');
    }

    public function toggle($id)
    {
        $page = Page::findOrFail($id);

        $page->status = $page->status == 'publish'
            ? 'draft'
            : 'publish';

        $page->save();

        return back();
    }
}

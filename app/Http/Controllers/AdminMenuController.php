<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Page;
use Illuminate\Http\Request;

class AdminMenuController extends Controller
{
    public function index()
    {
        $menus = Menu::orderBy('id', 'desc')->paginate(10);
        return view('admin.menus.index', compact('menus'));
    }
    public function create()
    {
        $pages = Page::all();
        $menus = Menu::whereNull('parent_id')->orderBy('order')->get();
        return view('admin.menus.create', compact('pages', 'menus'));
    }


    public function store(Request $request)
    {
        $page = Page::find($request->page_id);

        Menu::create([
            'title'     => $request->title,
            'page_id'   => $request->page_id,
            'url'       => $page ? $page->slug : null,
            'parent_id' => $request->parent_id,
            'order'     => $request->order ?? 0,
        ]);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu berhasil ditambahkan');
    }

    public function edit($id)
    {
        $menu = Menu::findOrFail($id);

        $pages = Page::all();

        $menus = Menu::whereNull('parent_id')
            ->where('id', '!=', $id)
            ->orderBy('order')
            ->get();

        return view('admin.menus.edit', compact(
            'menu',
            'pages',
            'menus'
        ));
    }

    public function update(Request $request, Menu $menu)
    {
        $page = Page::find($request->page_id);

        $menu->update([
            'title'     => $request->title,
            'page_id'   => $request->page_id,
            'url'       => $page ? $page->slug : null,
            'parent_id' => $request->parent_id,
            'order'     => $request->order ?? 0,
        ]);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu berhasil diperbarui');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();
        return back()->with('success', 'Menu dihapus');
    }
}

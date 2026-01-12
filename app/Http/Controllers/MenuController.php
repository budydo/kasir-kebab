<?php

namespace App\Http\Controllers;

use App\Http\Requests\MenuRequest;
use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $menus = Menu::orderBy('nama_menu')->paginate(20);
        return view('menus.index', compact('menus'));
    }

    public function create(): View
    {
        return view('menus.create');
    }

    public function store(MenuRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $slug = Str::slug($request->input('nama_menu'));
            $filename = $slug . '-' . time() . '.' . $file->getClientOriginalExtension();
            $dest = public_path('build/images');
            if (! File::exists($dest)) {
                File::makeDirectory($dest, 0755, true);
            }
            $file->move($dest, $filename);
            $data['image'] = $filename;
        }

        Menu::create($data);
        return redirect()->route('menus.index')->with('success', 'Menu dibuat');
    }

    public function edit(Menu $menu): View
    {
        return view('menus.edit', compact('menu'));
    }

    public function update(MenuRequest $request, Menu $menu): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            // delete old file if exists
            if ($menu->image) {
                $old = public_path('build/images/' . ltrim($menu->image, '/'));
                if (File::exists($old)) File::delete($old);
            }

            $file = $request->file('image');
            $slug = Str::slug($request->input('nama_menu'));
            $filename = $slug . '-' . time() . '.' . $file->getClientOriginalExtension();
            $dest = public_path('build/images');
            if (! File::exists($dest)) {
                File::makeDirectory($dest, 0755, true);
            }
            $file->move($dest, $filename);
            $data['image'] = $filename;
        }

        $menu->update($data);
        return redirect()->route('menus.index')->with('success', 'Menu diperbarui');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        // delete associated image file if present
        if ($menu->image) {
            $path = public_path('build/images/' . ltrim($menu->image, '/'));
            if (File::exists($path)) File::delete($path);
        }

        $menu->delete();
        return back()->with('success', 'Menu dihapus');
    }
}

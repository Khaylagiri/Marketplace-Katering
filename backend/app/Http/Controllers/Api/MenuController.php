<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    // Menampilkan semua menu milik merchant yang sedang login
    public function index(Request $request)
    {
        $merchant = $request->user()->merchant;

        if (!$merchant) {
            return response()->json([
                'message' => 'Profil merchant tidak ditemukan.'
            ], 404);
        }

        $menus = $merchant->menus()->latest()->get();

        return response()->json([
            'message' => 'Daftar menu berhasil ditemukan.',
            'data' => $menus,
        ]);
    }

    // Menambahkan menu baru
    public function store(Request $request)
    {
        $merchant = $request->user()->merchant;

        if (!$merchant) {
            return response()->json([
                'message' => 'Profil merchant tidak ditemukan.'
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_available' => 'sometimes|boolean',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('menus', 'public');
        }

        $validated['is_available'] = $validated['is_available'] ?? true;

        $menu = $merchant->menus()->create($validated);

        return response()->json([
            'message' => 'Menu berhasil ditambahkan.',
            'data' => $menu,
        ], 201);
    }

    // Menampilkan detail menu
    public function show(Request $request, $id)
    {
        $merchant = $request->user()->merchant;

        if (!$merchant) {
            return response()->json([
                'message' => 'Profil merchant tidak ditemukan.'
            ], 404);
        }

        $menu = $merchant->menus()->find($id);

        if (!$menu) {
            return response()->json([
                'message' => 'Menu tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'message' => 'Detail menu berhasil ditemukan.',
            'data' => $menu,
        ]);
    }

    // Memperbarui menu
    public function update(Request $request, $id)
    {
        $merchant = $request->user()->merchant;

        if (!$merchant) {
            return response()->json([
                'message' => 'Profil merchant tidak ditemukan.'
            ], 404);
        }

        $menu = $merchant->menus()->find($id);

        if (!$menu) {
            return response()->json([
                'message' => 'Menu tidak ditemukan.'
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric|min:0',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_available' => 'sometimes|boolean',
        ]);

        if ($request->hasFile('photo')) {
            if ($menu->photo) {
                Storage::disk('public')->delete($menu->photo);
            }

            $validated['photo'] = $request->file('photo')
                ->store('menus', 'public');
        }

        $menu->update($validated);

        return response()->json([
            'message' => 'Menu berhasil diperbarui.',
            'data' => $menu,
        ]);
    }

    // Menghapus menu
    public function destroy(Request $request, $id)
    {
        $merchant = $request->user()->merchant;

        if (!$merchant) {
            return response()->json([
                'message' => 'Profil merchant tidak ditemukan.'
            ], 404);
        }

        $menu = $merchant->menus()->find($id);

        if (!$menu) {
            return response()->json([
                'message' => 'Menu tidak ditemukan.'
            ], 404);
        }

        if ($menu->photo) {
            Storage::disk('public')->delete($menu->photo);
        }

        $menu->delete();

        return response()->json([
            'message' => 'Menu berhasil dihapus.'
        ]);
    }
}

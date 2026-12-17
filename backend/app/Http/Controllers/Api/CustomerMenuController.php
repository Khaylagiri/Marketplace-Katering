<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Merchant;
use Illuminate\Http\Request;

class CustomerMenuController extends Controller
{
    // Daftar semua menu yang tersedia untuk customer
    public function index(Request $request)
    {
        $menus = Menu::with('merchant')
            ->where('is_available', true)
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Daftar menu berhasil ditemukan.',
            'data' => $menus,
        ]);
    }

    // Detail satu menu untuk customer
    public function show(Request $request, $id)
    {
        $menu = Menu::with('merchant')->where('is_available', true)->find($id);

        if (!$menu) {
            return response()->json([
                'message' => 'Menu tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'message' => 'Detail menu berhasil ditemukan.',
            'data' => $menu,
        ]);
    }
}

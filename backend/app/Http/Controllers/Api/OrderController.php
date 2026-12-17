<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function merchantOrders(Request $request)
    {
        $merchant = $request->user()->merchant;

        if (!$merchant) {
            return response()->json([
                'message' => 'Profil merchant tidak ditemukan.'
            ], 404);
        }

        $orders = Order::with(['customer', 'items', 'invoice'])
            ->where('merchant_id', $merchant->id)
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Daftar pesanan berhasil ditemukan.',
            'data' => $orders,
        ]);
    }

    public function showMerchantOrder(Request $request, $id)
    {
        $merchant = $request->user()->merchant;

        if (!$merchant) {
            return response()->json([
                'message' => 'Profil merchant tidak ditemukan.'
            ], 404);
        }

        $order = Order::with(['customer', 'items', 'invoice'])
            ->where('merchant_id', $merchant->id)
            ->find($id);

        if (!$order) {
            return response()->json([
                'message' => 'Pesanan tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'message' => 'Detail pesanan berhasil ditemukan.',
            'data' => $order,
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $merchant = $request->user()->merchant;

        if (!$merchant) {
            return response()->json([
                'message' => 'Profil merchant tidak ditemukan.'
            ], 404);
        }

        $order = Order::where('merchant_id', $merchant->id)
            ->find($id);

        if (!$order) {
            return response()->json([
                'message' => 'Pesanan tidak ditemukan.'
            ], 404);
        }

        if (in_array($order->status, ['completed', 'cancelled'])) {
            return response()->json([
                'message' => 'Status pesanan sudah final dan tidak dapat diubah.'
            ], 422);
        }

        $validated = $request->validate([
            'status' => 'required|in:confirmed,processing,completed,cancelled',
        ]);

        $order->update([
            'status' => $validated['status'],
        ]);

        return response()->json([
            'message' => 'Status pesanan berhasil diperbarui.',
            'data' => $order,
        ]);
    }
}

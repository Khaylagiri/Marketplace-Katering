<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Merchant;
use Illuminate\Http\Request;

class MerchantInvoiceController extends Controller
{
    // Daftar invoice milik merchant yang login
    public function index(Request $request)
    {
        $merchant = $request->user()->merchant;

        if (!$merchant) {
            return response()->json([
                'message' => 'Profil merchant tidak ditemukan.'
            ], 404);
        }

        $invoices = Invoice::with(['order.customer', 'order.items.menu'])
            ->whereHas('order', function ($query) use ($merchant) {
                $query->where('merchant_id', $merchant->id);
            })
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Daftar invoice berhasil ditemukan.',
            'data' => $invoices,
        ]);
    }

    // Detail invoice merchant
    public function show(Request $request, $id)
    {
        $merchant = $request->user()->merchant;

        if (!$merchant) {
            return response()->json([
                'message' => 'Profil merchant tidak ditemukan.'
            ], 404);
        }

        $invoice = Invoice::with(['order.customer', 'order.items.menu'])
            ->whereHas('order', function ($query) use ($merchant) {
                $query->where('merchant_id', $merchant->id);
            })
            ->find($id);

        if (!$invoice) {
            return response()->json([
                'message' => 'Invoice tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'message' => 'Detail invoice berhasil ditemukan.',
            'data' => $invoice,
        ]);
    }
}

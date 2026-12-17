<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Http\Request;

class CustomerInvoiceController extends Controller
{
    // Invoice milik customer yang login
    public function index(Request $request)
    {
        $invoices = Invoice::with(['order.merchant', 'order.items.menu'])
            ->whereHas('order', function ($query) use ($request) {
                $query->where('customer_id', $request->user()->id);
            })
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Daftar invoice Anda berhasil ditemukan.',
            'data' => $invoices,
        ]);
    }

    // Detail invoice customer
    public function show(Request $request, $id)
    {
        $invoice = Invoice::with(['order.merchant', 'order.items.menu'])
            ->whereHas('order', function ($query) use ($request) {
                $query->where('customer_id', $request->user()->id);
            })
            ->find($id);

        if (!$invoice) {
            return response()->json([
                'message' => 'Invoice tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'message' => 'Detail invoice berhasil ditemukan.',
            'data' => $invoice,
        ]);
    }
}

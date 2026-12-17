<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Merchant;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CustomerOrderController extends Controller
{
    // Pesanan milik customer yang login
    public function index(Request $request)
    {
        $orders = Order::with(['merchant', 'items.menu', 'invoice'])
            ->where('customer_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Daftar pesanan Anda berhasil ditemukan.',
            'data' => $orders,
        ]);
    }

    // Buat pesanan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'merchant_id' => 'required|exists:merchants,id',
            'delivery_date' => 'required|date|after:today',
            'delivery_address' => 'required|string',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $merchant = Merchant::find($validated['merchant_id']);
        $totalPrice = 0;
        $orderItems = [];

        foreach ($validated['items'] as $item) {
            $menu = Menu::find($item['menu_id']);

            if (!$menu || !$menu->is_available) {
                return response()->json([
                    'message' => 'Menu tidak tersedia.',
                ], 422);
            }

            $subtotal = $menu->price * $item['quantity'];
            $totalPrice += $subtotal;

            $orderItems[] = [
                'menu_id' => $menu->id,
                'menu_name' => $menu->name,
                'price' => $menu->price,
                'quantity' => $item['quantity'],
                'subtotal' => $subtotal,
            ];
        }

        $order = Order::create([
            'customer_id' => $request->user()->id,
            'merchant_id' => $validated['merchant_id'],
            'order_number' => 'ORD-' . strtoupper(Str::random(8)),
            'delivery_date' => $validated['delivery_date'],
            'delivery_address' => $validated['delivery_address'],
            'notes' => $validated['notes'] ?? null,
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        foreach ($orderItems as $itemData) {
            OrderItem::create(array_merge($itemData, ['order_id' => $order->id]));
        }

        // Buat invoice otomatis untuk pesanan baru
        Invoice::create([
            'order_id' => $order->id,
            'invoice_number' => 'INV-' . strtoupper(Str::random(8)),
            'issued_at' => now(),
            'due_date' => now()->addDays(7),
            'total_amount' => $totalPrice,
            'status' => 'unpaid',
        ]);

        $order->load(['merchant', 'items.menu', 'invoice']);

        return response()->json([
            'message' => 'Pesanan berhasil dibuat.',
            'data' => $order,
        ], 201);
    }

    // Detail pesanan customer
    public function show(Request $request, $id)
    {
        $order = Order::with(['merchant', 'items.menu', 'invoice'])
            ->where('customer_id', $request->user()->id)
            ->find($id);

        if (!$order) {
            return response()->json([
                'message' => 'Pesanan tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'message' => 'Detail pesanan berhasil ditemukan.',
            'data' => $order,
        ]);
    }
}


<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\Menu;
use App\Models\Merchant;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // ======== USERS & MERCHANTS ========
        $merchantUsers = [];
        $merchantCount = 8;

        for ($i = 0; $i < $merchantCount; $i++) {
            $user = User::create([
                'name' => $faker->name(),
                'email' => 'merchant' . ($i + 1) . '@katering.com',
                'password' => Hash::make('password123'),
                'role' => 'merchant',
            ]);

            $merchant = Merchant::create([
                'user_id' => $user->id,
                'company_name' => $faker->randomElement([
                    'Katering Bunda Siti',
                    'Rumah Makan Sederhana',
                    'Catering Aneka Rasa',
                    'Warung Makan Jo',
                    'Dapur Ibu Ani',
                    'Catering Elite Jaya',
                    'Resto Nusantara',
                    'Katering Sehat Sejahtera',
                ]),
                'description' => $faker->sentence(12),
                'address' => $faker->streetAddress(),
                'city' => $faker->randomElement(['Jakarta', 'Bogor', 'Depok', 'Tangerang', 'Bekasi', 'Bandung']),
                'phone' => $faker->phoneNumber(),
            ]);

            $merchantUsers[] = [
                'user' => $user,
                'merchant' => $merchant,
            ];
        }

        // Customer users
        $customerUsers = [];
        $customerCount = 15;

        for ($i = 0; $i < $customerCount; $i++) {
            $customerUsers[] = User::create([
                'name' => $faker->name(),
                'email' => 'customer' . ($i + 1) . '@email.com',
                'password' => Hash::make('password123'),
                'role' => 'customer',
            ]);
        }

        // ======== MENUS ========
        $menuData = [
            'Nasi Goreng Spesial' => ['description' => 'Nasi goreng dengan telur, ayam, udang, dan acar', 'price' => 25000],
            'Mie Goreng Jawa' => ['description' => 'Mie goreng gaya Jawa dengan irisan daging dan telur', 'price' => 20000],
            'Ayam Bakar Taliwang' => ['description' => 'Ayam bakar khas Lombok dengan bumbu pedas khas', 'price' => 35000],
            'Iga Bakar Madu' => ['description' => 'Iga bakar dengan glase madu yang legit', 'price' => 55000],
            'Nasi Campur Bali' => ['description' => 'Nasi campur dengan lauk pauk khas Bali', 'price' => 30000],
            'Gudeg Yogyakarta' => ['description' => 'Gudeg nangka muda dengan ayam opor dan telur', 'price' => 28000],
            'Sate Ayam Madura' => ['description' => 'Sate ayam dengan bumbu kacang khas Madura', 'price' => 32000],
            'Sate Sapi Padang' => ['description' => 'Sate sapi dengan balado khas Padang', 'price' => 40000],
            'Nasi Uduk Betawi' => ['description' => 'Nasi uduk dengan ayam goreng, tempe, dan kering tempe', 'price' => 22000],
            'Soto Ayam Lamongan' => ['description' => 'Soto ayam bening dengan koya dan kerupuk', 'price' => 20000],
            'Rawon Surabaya' => ['description' => 'Sup daging hitam khas Surabaya dengan tauge', 'price' => 30000],
            'Pempek Palembang' => ['description' => 'Pempek kapal selam dengan cuko khas Palembang', 'price' => 25000],
            'Mie Aceh' => ['description' => 'Mie goreng pedas khas Aceh dengan daging sapi', 'price' => 28000],
            'Nasi Kuning Tumpeng' => ['description' => 'Nasi kuning dengan lauk lengkap untuk acara', 'price' => 45000],
            'Lauk Pauk Campur' => ['description' => 'Paket lauk pauk dengan ayam, tempe, tahu, dan sayur', 'price' => 35000],
            'Es Teh Manis' => ['description' => 'Es teh segar dengan gula aren', 'price' => 5000],
            'Es Jeruk' => ['description' => 'Es jeruk peras asli', 'price' => 7000],
            'Jus Alpukat' => ['description' => 'Jus alpukat dengan gula cair dan susu kental', 'price' => 15000],
            'Es Cendol' => ['description' => 'Es cendol dengan gula merah dan santan kental', 'price' => 10000],
            'Wedang Jahe' => ['description' => 'Wedang jahe hangat untuk cuaca dingin', 'price' => 8000],
        ];

        $allMenus = [];

        foreach ($merchantUsers as $mu) {
            $merchant = $mu['merchant'];
            $menuCount = rand(6, 12);
            $shuffled = $menuData;
            shuffle($shuffled);
            $selected = array_slice($shuffled, 0, $menuCount);

            foreach ($selected as $name => $detail) {
                $menu = Menu::create([
                    'merchant_id' => $merchant->id,
                    'name' => $name,
                    'description' => $detail['description'],
                    'price' => $detail['price'],
                    'photo' => null,
                    'is_available' => $faker->boolean(85),
                ]);

                $allMenus[] = [
                    'id' => $menu->id,
                    'merchant_id' => $merchant->id,
                    'name' => $menu->name,
                    'price' => $detail['price'],
                ];
            }
        }

        // ======== ORDERS ========
        $statuses = ['pending', 'confirmed', 'processing', 'completed', 'cancelled'];
        $statusWeights = [10, 20, 15, 40, 15]; // completed terbanyak

        $orderCount = 40;

        for ($i = 0; $i < $orderCount; $i++) {
            $merchantData = $merchantUsers[array_rand($merchantUsers)];
            $merchant = $merchantData['merchant'];
            $customer = $customerUsers[array_rand($customerUsers)];

            $merchantMenus = array_values(array_filter($allMenus, fn($m) => $m['merchant_id'] === $merchant->id));

            if (empty($merchantMenus)) continue;

            $itemCount = rand(1, 4);
            $selectedMenus = array_rand($merchantMenus, min($itemCount, count($merchantMenus)));
            if (!is_array($selectedMenus)) $selectedMenus = [$selectedMenus];

            $totalPrice = 0;
            $orderItemsData = [];

            foreach ($selectedMenus as $idx) {
                $menu = $merchantMenus[$idx];
                $qty = rand(1, 3);
                $subtotal = $menu['price'] * $qty;
                $totalPrice += $subtotal;

                $orderItemsData[] = [
                    'menu_id' => $menu['id'],
                    'menu_name' => $menu['name'],
                    'price' => $menu['price'],
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                ];
            }

            $status = $faker->randomElement($statuses);
            $deliveryDate = $faker->dateTimeBetween('-30 days', '+15 days')->format('Y-m-d');

            $order = Order::create([
                'customer_id' => $customer->id,
                'merchant_id' => $merchant->id,
                'order_number' => 'ORD-' . date('Ymd') . '-' . strtoupper(Str::random(6)),
                'delivery_date' => $deliveryDate,
                'delivery_address' => $faker->address(),
                'notes' => $faker->optional(30)->sentence(),
                'total_price' => $totalPrice,
                'status' => $status,
            ]);

            foreach ($orderItemsData as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $item['menu_id'],
                    'menu_name' => $item['menu_name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            // ======== INVOICES ========
            if (in_array($status, ['confirmed', 'processing', 'completed'])) {
                $invoiceStatus = $status === 'completed' ? ($faker->boolean(70) ? 'paid' : 'unpaid') : 'unpaid';
                $issuedAt = $faker->dateTimeBetween('-30 days', '-1 days');
                $dueDate = $faker->dateTimeBetween('-1 days', '+30 days');

                Invoice::create([
                    'order_id' => $order->id,
                    'invoice_number' => 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(6)),
                    'issued_at' => $issuedAt,
                    'due_date' => $dueDate->format('Y-m-d'),
                    'total_amount' => $totalPrice,
                    'status' => $invoiceStatus,
                ]);
            }
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Expense;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\User;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks and truncate tables to avoid duplicate constraint errors
        Schema::disableForeignKeyConstraints();
        Category::truncate();
        Product::truncate();
        Supplier::truncate();
        Expense::truncate();
        PurchaseOrder::truncate();
        PurchaseOrderItem::truncate();
        Schema::enableForeignKeyConstraints();

        // 1. Seed Categories and Products
        $categories = [
            ['name' => 'Coffee', 'icon' => 'coffee'],
            ['name' => 'Non-Coffee', 'icon' => 'glass'],
            ['name' => 'Food', 'icon' => 'utensils'],
            ['name' => 'Snacks', 'icon' => 'cookie'],
        ];

        foreach ($categories as $cat) {
            $category = Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
            ]);

            if ($cat['name'] === 'Coffee') {
                $products = [
                    ['name' => 'Espresso', 'price' => 15000, 'description' => 'Single shot espresso.'],
                    ['name' => 'Americano', 'price' => 20000, 'description' => 'Espresso with hot water.'],
                    ['name' => 'Cafe Latte', 'price' => 25000, 'description' => 'Espresso with steamed milk.'],
                    ['name' => 'Cappuccino', 'price' => 25000, 'description' => 'Espresso with frothed milk.'],
                ];
            } elseif ($cat['name'] === 'Non-Coffee') {
                $products = [
                    ['name' => 'Matcha Latte', 'price' => 28000, 'description' => 'Premium matcha with milk.'],
                    ['name' => 'Chocolate Hot', 'price' => 25000, 'description' => 'Rich dark chocolate.'],
                    ['name' => 'Iced Tea', 'price' => 10000, 'description' => 'Fresh brewed jasmine tea.'],
                ];
            } elseif ($cat['name'] === 'Food') {
                $products = [
                    ['name' => 'Nasi Goreng LC', 'price' => 35000, 'description' => 'Special fried rice with egg.'],
                    ['name' => 'Mie Goreng LC', 'price' => 30000, 'description' => 'Fried noodles with vegetables.'],
                ];
            } else {
                $products = [
                    ['name' => 'French Fries', 'price' => 18000, 'description' => 'Crispy golden fries.'],
                    ['name' => 'Croissant', 'price' => 22000, 'description' => 'Buttery flaky pastry.'],
                ];
            }

            foreach ($products as $prod) {
                Product::create([
                    'category_id' => $category->id,
                    'name' => $prod['name'],
                    'slug' => Str::slug($prod['name']) . '-' . uniqid(),
                    'description' => $prod['description'],
                    'price' => $prod['price'],
                    'is_available' => true,
                ]);
            }
        }

        // Get an admin user for attributing expenses/POs
        $admin = User::where('role', 'admin')->first() ?: User::first();

        // 2. Seed Suppliers
        $suppliers = [
            [
                'name' => 'CV Kopi Nusantara',
                'contact_person' => 'Budi Santoso',
                'phone' => '081234567890',
                'email' => 'info@kopinusantara.com',
                'address' => 'Jl. Merdeka No. 45, Bandung',
            ],
            [
                'name' => 'PT Susu Segar Sejahtera',
                'contact_person' => 'Rina Wijaya',
                'phone' => '087890123456',
                'email' => 'sales@sususegar.co.id',
                'address' => 'Kawasan Industri Cikarang Blok B-12, Bekasi',
            ],
            [
                'name' => 'Toko Sembako Abadi',
                'contact_person' => 'Koh Alim',
                'phone' => '082155443322',
                'email' => 'abadi.sembako@gmail.com',
                'address' => 'Pasar Baru Blok A No. 3, Jakarta Pusat',
            ],
            [
                'name' => 'Supplier Kemasan Hijau',
                'contact_person' => 'Hendi',
                'phone' => '089988776655',
                'email' => 'packaging@kemasanhijau.com',
                'address' => 'Jl. Sukarno Hatta No. 102, Surabaya',
            ],
        ];

        $supplierModels = [];
        foreach ($suppliers as $sup) {
            $supplierModels[] = Supplier::create($sup);
        }

        // 3. Seed Expenses
        $expenseCategories = [
            'Listrik & Air' => [
                ['note' => 'Pembayaran tagihan listrik bulanan', 'min' => 1200000, 'max' => 1800000],
                ['note' => 'Pembayaran tagihan air PDAM', 'min' => 300000, 'max' => 500000],
            ],
            'Gaji Karyawan' => [
                ['note' => 'Gaji barista & kasir paruh waktu', 'min' => 4500000, 'max' => 6000000],
            ],
            'Pemasaran' => [
                ['note' => 'Cetak brosur promosi & banner depan', 'min' => 150000, 'max' => 350000],
                ['note' => 'Biaya iklan Instagram & Facebook Ads', 'min' => 200000, 'max' => 500000],
            ],
            'Operasional' => [
                ['note' => 'Pembelian gas LPG 3kg & 12kg', 'min' => 180000, 'max' => 350000],
                ['note' => 'Pembelian tisu, sabun cuci piring & perlengkapan kebersihan', 'min' => 100000, 'max' => 250000],
                ['note' => 'Servis mesin espresso berkala', 'min' => 500000, 'max' => 1000000],
                ['note' => 'Biaya langganan internet WiFi kafe', 'min' => 350000, 'max' => 450000],
            ],
            'Sewa Tempat' => [
                ['note' => 'Iuran keamanan & kebersihan bulanan ruko', 'min' => 200000, 'max' => 300000],
            ],
        ];

        // Seed expenses over the last 30 days
        for ($i = 30; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            
            // Randomly decide if there's an expense on this day (35% chance)
            if (rand(1, 100) <= 35) {
                $category = array_rand($expenseCategories);
                $template = $expenseCategories[$category][array_rand($expenseCategories[$category])];
                
                Expense::create([
                    'user_id' => $admin ? $admin->id : null,
                    'amount' => rand($template['min'], $template['max']),
                    'category' => $category,
                    'note' => $template['note'],
                    'expense_date' => $date->toDateString(),
                ]);
            }
        }

        // 4. Seed Purchase Orders & Items
        $poItemsPool = [
            'CV Kopi Nusantara' => [
                ['name' => 'Biji Kopi Arabica Gayo', 'unit' => 'kg', 'price' => 150000],
                ['name' => 'Biji Kopi Robusta Temanggung', 'unit' => 'kg', 'price' => 85000],
                ['name' => 'Biji Kopi House Blend Premium', 'unit' => 'kg', 'price' => 120000],
            ],
            'PT Susu Segar Sejahtera' => [
                ['name' => 'Susu Fresh Milk UHT pasteurisasi', 'unit' => 'liter', 'price' => 18000],
                ['name' => 'Susu Kental Manis Kaleng', 'unit' => 'pcs', 'price' => 12000],
                ['name' => 'Whipping Cream Cair', 'unit' => 'liter', 'price' => 65000],
            ],
            'Toko Sembako Abadi' => [
                ['name' => 'Gula Pasir Kristal Putih', 'unit' => 'kg', 'price' => 16000],
                ['name' => 'Sirup Vanila Premium', 'unit' => 'botol', 'price' => 80000],
                ['name' => 'Sirup Karamel Premium', 'unit' => 'botol', 'price' => 80000],
                ['name' => 'Teh Matcha Bubuk Premium', 'unit' => 'pack', 'price' => 120000],
                ['name' => 'Cokelat Bubuk Murni', 'unit' => 'kg', 'price' => 95000],
            ],
            'Supplier Kemasan Hijau' => [
                ['name' => 'Paper Cup Hot 8oz + Lid', 'unit' => 'pack', 'price' => 35000],
                ['name' => 'Plastic Cup Cold 16oz + Dome Lid', 'unit' => 'pack', 'price' => 45000],
                ['name' => 'Sedotan Kertas Ramah Lingkungan', 'unit' => 'pack', 'price' => 15000],
                ['name' => 'Paper Bag Logos Coffee', 'unit' => 'pack', 'price' => 50000],
            ],
        ];

        $statuses = ['pending', 'ordered', 'received', 'cancelled'];

        // Create 12 POs distributed over the last 30 days
        for ($k = 0; $k < 12; $k++) {
            $supplier = $supplierModels[array_rand($supplierModels)];
            $status = $statuses[array_rand($statuses)];
            
            // Decides a random date in the last 30 days
            $daysAgo = rand(1, 30);
            $purchaseDate = Carbon::now()->subDays($daysAgo);
            
            $poNumber = 'PO-' . $purchaseDate->format('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
            
            $po = PurchaseOrder::create([
                'po_number' => $poNumber,
                'supplier_id' => $supplier->id,
                'status' => $status,
                'total_amount' => 0, // Will calculate below
                'purchase_date' => $purchaseDate->toDateString(),
                'notes' => 'Pembelian bahan baku rutin kafe.',
            ]);

            // Select 1 to 3 random items from the supplier's pool
            $itemsPool = $poItemsPool[$supplier->name] ?? [];
            if (empty($itemsPool)) continue;

            $selectedKeys = (array) array_rand($itemsPool, min(rand(1, 3), count($itemsPool)));
            
            $totalAmount = 0;
            foreach ($selectedKeys as $key) {
                $itemTemplate = $itemsPool[$key];
                $qty = rand(5, 30);
                $subtotal = $qty * $itemTemplate['price'];
                
                PurchaseOrderItem::create([
                    'purchase_order_id' => $po->id,
                    'item_name' => $itemTemplate['name'],
                    'quantity' => $qty,
                    'unit' => $itemTemplate['unit'],
                    'unit_price' => $itemTemplate['price'],
                    'subtotal' => $subtotal,
                ]);

                $totalAmount += $subtotal;
            }

            // Update total amount on the PO
            $po->update(['total_amount' => $totalAmount]);
        }
    }
}

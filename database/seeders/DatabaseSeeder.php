<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->create([
            'name' => 'Demo Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        $products = collect([
            ['Espresso Pro 3000', 'ESP-3000', 'Machines', 899.00, 12],
            ['Barista Mini', 'BAR-MINI', 'Machines', 349.00, 30],
            ['Grinder Elite', 'GRD-ELT', 'Grinders', 249.00, 4],
            ['Milk Frother X', 'MLK-FRX', 'Accessories', 79.90, 55],
            ['Arabica Beans 1kg', 'BEAN-ARA', 'Coffee', 24.50, 210],
            ['Robusta Beans 1kg', 'BEAN-ROB', 'Coffee', 19.90, 0],
            ['Descaler Kit', 'DSC-KIT', 'Accessories', 14.90, 120],
        ])->map(fn ($p) => Product::query()->create([
            'name' => $p[0], 'sku' => $p[1], 'category' => $p[2], 'price' => $p[3], 'stock' => $p[4],
        ]));

        $customers = collect([
            ['Café Central', 'geral@cafecentral.pt', 'Lisboa'],
            ['Pastelaria Doce Lar', 'encomendas@docelar.pt', 'Porto'],
            ['Hotel Atlântico', 'compras@hotelatlantico.pt', 'Cascais'],
            ['Coffee Lab Braga', 'hello@coffeelab.pt', 'Braga'],
            ['Restaurante O Pátio', 'patio@restaurante.pt', 'Coimbra'],
            ['Bistro Faro', 'bistro@faro.pt', 'Faro'],
            ['Padaria Real', 'real@padaria.pt', 'Aveiro'],
            ['Mercado Gourmet', 'gourmet@mercado.pt', 'Lisboa'],
        ])->map(fn ($c, $i) => Customer::query()->create([
            'name' => $c[0], 'email' => $c[1], 'city' => $c[2],
            'phone' => '+351 91'.str_pad((string) (1234567 + $i * 1111), 7, '0', STR_PAD_LEFT),
            'tax_number' => (string) (500000000 + $i * 12345),
        ]));

        $statuses = ['pending', 'processing', 'shipped', 'delivered', 'delivered', 'delivered', 'cancelled'];

        mt_srand(42);

        for ($i = 1; $i <= 60; $i++) {
            $product = $products[mt_rand(0, $products->count() - 1)];
            $quantity = mt_rand(1, $product->category === 'Coffee' ? 20 : 3);
            $date = now()->subDays(mt_rand(0, 45))->subMinutes(mt_rand(0, 600));

            $order = Order::query()->create([
                'number' => 'ORD-'.str_pad((string) $i, 5, '0', STR_PAD_LEFT),
                'customer_id' => $customers[mt_rand(0, $customers->count() - 1)]->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'total' => $product->price * $quantity,
                'status' => $statuses[mt_rand(0, count($statuses) - 1)],
            ]);

            $order->forceFill(['created_at' => $date, 'updated_at' => $date])->save();
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\UserProduct;
use App\Models\PriceHistory;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Создаём пользователей
        $users = [
            [
                "name" => "Алексей",
                "email" => "alex@example.com",
                "password" => bcrypt("password"),
                "telegram_chat_id" => "123456789",
            ],
            [
                "name" => "Мария",
                "email" => "maria@example.com",
                "password" => bcrypt("password"),
                "telegram_chat_id" => "987654321",
            ],
        ];

        foreach ($users as $userData) {
            User::create($userData);
        }

        // 2. Создаём товары
        $products = [
            [
                "url" => "https://www.ozon.ru/product/iphone-15-123456789",
                "name" => "iPhone 15",
                "current_price" => 79990,
                "currency" => "RUB",
                "in_stock" => true,
            ],
            [
                "url" =>
                    "https://www.wildberries.ru/catalog/987654321/detail.aspx",
                "name" => "Наушники Sony WH-1000XM5",
                "current_price" => 34990,
                "currency" => "RUB",
                "in_stock" => true,
            ],
            [
                "url" => "https://market.yandex.ru/product/123456789",
                "name" => "Ноутбук Lenovo ThinkPad X1",
                "current_price" => 129990,
                "currency" => "RUB",
                "in_stock" => true,
            ],
        ];

        foreach ($products as $productData) {
            Product::create($productData);
        }

        // 3. Связываем пользователей с товарами
        $user1 = User::first();
        $user2 = User::skip(1)->first();

        // Алексей отслеживает iPhone и Наушники
        UserProduct::create([
            "user_id" => $user1->id,
            "product_id" => Product::where("name", "iPhone 15")->first()->id,
            "target_price" => 70000,
            "is_active" => true,
        ]);

        UserProduct::create([
            "user_id" => $user1->id,
            "product_id" => Product::where(
                "name",
                "Наушники Sony WH-1000XM5",
            )->first()->id,
            "target_price" => 30000,
            "is_active" => true,
        ]);

        // Мария отслеживает Ноутбук
        UserProduct::create([
            "user_id" => $user2->id,
            "product_id" => Product::where(
                "name",
                "Ноутбук Lenovo ThinkPad X1",
            )->first()->id,
            "target_price" => 110000,
            "is_active" => true,
        ]);

        // 4. Добавляем историю цен для каждого товара
        $products = Product::all();

        foreach ($products as $product) {
            // Цена неделю назад
            PriceHistory::create([
                "product_id" => $product->id,
                "price" => $product->current_price * 1.1,
                "created_at" => now()->subDays(7),
            ]);

            // Цена 3 дня назад
            PriceHistory::create([
                "product_id" => $product->id,
                "price" => $product->current_price * 1.05,
                "created_at" => now()->subDays(3),
            ]);

            // Текущая цена (сегодня)
            PriceHistory::create([
                "product_id" => $product->id,
                "price" => $product->current_price,
                "created_at" => now(),
            ]);
        }

        $this->command->info("✅ База заполнена тестовыми данными:");
        $this->command->info("  - Пользователей: " . User::count());
        $this->command->info("  - Товаров: " . Product::count());
        $this->command->info(
            "  - Связей (user_product): " . UserProduct::count(),
        );
        $this->command->info("  - Истории цен: " . PriceHistory::count());
    }
}

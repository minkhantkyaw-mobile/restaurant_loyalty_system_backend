<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\PointSetting;
use App\Models\RestaurantTable;
use App\Models\Reward;
use App\Models\User;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->create([
            'name' => 'Admin',
            'email' => 'admin@restaurant.test',
            'phone' => null,
            'password' => 'password',
            'role' => 'admin',
            'member_code' => null,
            'points_balance' => 0,
            'email_verified_at' => now(),
        ]);

        User::query()->create([
            'name' => 'Staff',
            'email' => 'staff@restaurant.test',
            'phone' => null,
            'password' => 'password',
            'role' => 'staff',
            'member_code' => null,
            'points_balance' => 0,
            'email_verified_at' => now(),
        ]);

        User::query()->create([
            'name' => 'Demo Customer',
            'email' => 'customer@restaurant.test',
            'phone' => '09123456789',
            'password' => 'password',
            'role' => 'customer',
            'member_code' => 'RPDEMO001',
            'points_balance' => 150,
            'email_verified_at' => now(),
        ]);

        PointSetting::setValue('points_per_currency', '1');
        PointSetting::setValue('currency', 'MMK');

        $categories = [
            ['name' => 'Main Dishes', 'sort_order' => 1],
            ['name' => 'Drinks', 'sort_order' => 2],
            ['name' => 'Desserts', 'sort_order' => 3],
        ];

        foreach ($categories as $categoryData) {
            $category = Category::query()->create([
                ...$categoryData,
                'is_active' => true,
            ]);

            if ($category->name === 'Main Dishes') {
                MenuItem::query()->create([
                    'category_id' => $category->id,
                    'name' => 'Grilled Chicken',
                    'description' => 'Herb grilled chicken with vegetables',
                    'price' => 12000,
                    'is_top_sale' => true,
                    'is_active' => true,
                    'sort_order' => 1,
                ]);
                MenuItem::query()->create([
                    'category_id' => $category->id,
                    'name' => 'Beef Steak',
                    'description' => 'Premium steak cooked to order',
                    'price' => 25000,
                    'is_top_sale' => true,
                    'is_active' => true,
                    'sort_order' => 2,
                ]);
            }

            if ($category->name === 'Drinks') {
                MenuItem::query()->create([
                    'category_id' => $category->id,
                    'name' => 'Iced Lemon Tea',
                    'description' => 'Fresh lemon iced tea',
                    'price' => 3000,
                    'is_top_sale' => false,
                    'is_active' => true,
                    'sort_order' => 1,
                ]);
            }

            if ($category->name === 'Desserts') {
                MenuItem::query()->create([
                    'category_id' => $category->id,
                    'name' => 'Chocolate Cake',
                    'description' => 'Rich chocolate cake slice',
                    'price' => 5000,
                    'is_top_sale' => true,
                    'is_active' => true,
                    'sort_order' => 1,
                ]);
            }
        }

        foreach (range(1, 8) as $number) {
            RestaurantTable::query()->create([
                'name' => 'Table '.$number,
                'capacity' => $number <= 4 ? 4 : 6,
                'status' => 'available',
            ]);
        }

        Banner::query()->create([
            'title' => 'Welcome Bonus',
            'link_type' => 'home',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        Banner::query()->create([
            'title' => 'Weekend Special',
            'link_type' => 'menu',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Reward::query()->create([
            'title' => 'Free Soft Drink',
            'description' => 'Redeem for one soft drink',
            'points_cost' => 50,
            'stock' => 100,
            'is_active' => true,
        ]);
        Reward::query()->create([
            'title' => 'Dessert Voucher',
            'description' => 'Free dessert of the day',
            'points_cost' => 100,
            'stock' => 50,
            'is_active' => true,
        ]);
        Reward::query()->create([
            'title' => '10% Off Meal',
            'description' => '10% discount on your next bill',
            'points_cost' => 200,
            'stock' => -1,
            'is_active' => true,
        ]);
    }
}

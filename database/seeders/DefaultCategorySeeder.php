<?php

namespace Database\Seeders;

use App\Enums\CategoryType;
use App\Models\Category;
use Illuminate\Database\Seeder;

class DefaultCategorySeeder extends Seeder
{
    /**
     * Seed the default income and expense categories defined in the PRD.
     */
    public function run(): void
    {
        $categories = [
            // Pemasukan (Income)
            ['name' => 'Gaji', 'type' => CategoryType::Income->value, 'icon' => 'banknotes', 'color' => '#10B981'],
            ['name' => 'Bonus', 'type' => CategoryType::Income->value, 'icon' => 'gift', 'color' => '#059669'],
            ['name' => 'Hasil Usaha', 'type' => CategoryType::Income->value, 'icon' => 'briefcase', 'color' => '#14B8A6'],
            ['name' => 'Uang Saku', 'type' => CategoryType::Income->value, 'icon' => 'wallet', 'color' => '#0EA5E9'],
            ['name' => 'Lainnya', 'type' => CategoryType::Income->value, 'icon' => 'plus-circle', 'color' => '#64748B'],

            // Pengeluaran (Expense)
            ['name' => 'Makan & Minum', 'type' => CategoryType::Expense->value, 'icon' => 'utensils', 'color' => '#F43F5E'],
            ['name' => 'Transportasi', 'type' => CategoryType::Expense->value, 'icon' => 'car', 'color' => '#F97316'],
            ['name' => 'Belanja Harian', 'type' => CategoryType::Expense->value, 'icon' => 'shopping-bag', 'color' => '#EC4899'],
            ['name' => 'Tagihan & Pulsa', 'type' => CategoryType::Expense->value, 'icon' => 'receipt', 'color' => '#F59E0B'],
            ['name' => 'Hiburan', 'type' => CategoryType::Expense->value, 'icon' => 'film', 'color' => '#8B5CF6'],
            ['name' => 'Kesehatan', 'type' => CategoryType::Expense->value, 'icon' => 'heart-pulse', 'color' => '#EF4444'],
            ['name' => 'Pendidikan', 'type' => CategoryType::Expense->value, 'icon' => 'academic-cap', 'color' => '#3B82F6'],
            ['name' => 'Lainnya', 'type' => CategoryType::Expense->value, 'icon' => 'ellipsis-horizontal-circle', 'color' => '#64748B'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                [
                    'user_id' => null,
                    'name' => $category['name'],
                    'type' => $category['type'],
                ],
                [
                    'icon' => $category['icon'],
                    'color' => $category['color'],
                    'is_default' => true,
                ]
            );
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['title' => 'Быт', 'slug' => 'byt', 'icon' => 'home', 'color' => 'bg-amber-600'],
            ['title' => 'Дата и время', 'slug' => 'data-i-vremya', 'icon' => 'clock', 'color' => 'bg-blue-600'],
            ['title' => 'Конвертеры', 'slug' => 'konvertery', 'icon' => 'dollar-sign', 'color' => 'bg-indigo-600'],
            ['title' => 'Красота и здоровье', 'slug' => 'krasota-i-zdorovye', 'icon' => 'zap', 'color' => 'bg-rose-600'],
            ['title' => 'Строительство', 'slug' => 'stroitelstvo', 'icon' => 'hammer', 'color' => 'bg-orange-600'],
            ['title' => 'Технические', 'slug' => 'tehnicheskie', 'icon' => 'smartphone', 'color' => 'bg-purple-600'],
            ['title' => 'Транспорт', 'slug' => 'transport', 'icon' => 'car', 'color' => 'bg-blue-500'],
            ['title' => 'Учеба и наука', 'slug' => 'ucheba-i-nauka', 'icon' => 'graduation-cap', 'color' => 'bg-red-600'],
            ['title' => 'Финансы', 'slug' => 'finansy', 'icon' => 'trending-up', 'color' => 'bg-green-600'],
        ];

        foreach ($categories as $category) {
            \App\Models\Category::updateOrCreate(
                ['slug' => $category['slug']],
                [
                    'title' => $category['title'],
                    'icon' => $category['icon'],
                    'color' => $category['color'],
                    'published' => true,
                    'sort_order' => 0,
                ]
            );
        }

        // Подкатегории для "Быт"
        $bytCategory = \App\Models\Category::where('slug', 'byt')->first();
        if ($bytCategory) {
            $subcategories = [
                ['title' => 'Животные', 'slug' => 'byt-zhivotnie', 'sort_order' => 1],
                ['title' => 'Покупки и товары', 'slug' => 'byt-pokupki', 'sort_order' => 2],
                ['title' => 'Коммунальные услуги', 'slug' => 'byt-kommunalnie', 'sort_order' => 3],
                ['title' => 'Здоровье и диета', 'slug' => 'byt-zdorovye', 'sort_order' => 4],
                ['title' => 'Финансовое планирование', 'slug' => 'byt-finansy', 'sort_order' => 5],
                ['title' => 'Путешествия', 'slug' => 'byt-puteshestviya', 'sort_order' => 6],
                ['title' => 'Дом и имущество', 'slug' => 'byt-dom', 'sort_order' => 7],
                ['title' => 'Личные расходы', 'slug' => 'byt-lichnoe', 'sort_order' => 8],
            ];

            foreach ($subcategories as $sub) {
                \App\Models\Category::updateOrCreate(
                    ['slug' => $sub['slug']],
                    [
                        'title' => $sub['title'],
                        'parent_id' => $bytCategory->id,
                        'published' => true,
                        'sort_order' => $sub['sort_order'],
                    ]
                );
            }
        }
    }
}

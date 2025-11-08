<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Cell Phones',
                'name_ar' => 'الهواتف المحمولة',
                'slug' => 'cell-phones',
                'description' => 'Latest smartphones and mobile devices',
                'description_ar' => 'أحدث الهواتف الذكية والأجهزة المحمولة',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Laptops & Computers',
                'name_ar' => 'أجهزة الكمبيوتر المحمولة والمكتبية',
                'slug' => 'laptops-computers',
                'description' => 'Laptops, desktops, and computer accessories',
                'description_ar' => 'أجهزة كمبيوتر محمولة ومكتبية وملحقاتها',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'iPads & Tablets',
                'name_ar' => 'الأجهزة اللوحية والآيباد',
                'slug' => 'ipads-tablets',
                'description' => 'Tablets and iPad devices',
                'description_ar' => 'الأجهزة اللوحية وأجهزة الآيباد',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Headphones',
                'name_ar' => 'السماعات',
                'slug' => 'headphones',
                'description' => 'Headphones and audio accessories',
                'description_ar' => 'السماعات وملحقات الصوت',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Cameras',
                'name_ar' => 'الكاميرات',
                'slug' => 'cameras',
                'description' => 'Digital cameras and photography equipment',
                'description_ar' => 'الكاميرات الرقمية ومعدات التصوير',
                'is_active' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}

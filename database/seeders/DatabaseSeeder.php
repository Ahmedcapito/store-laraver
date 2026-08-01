<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // مستخدم أدمن
        User::create([
            'name' => 'Admin',
            'email' => 'admin@store.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // مستخدم عادي تجريبي
        User::create([
            'name' => 'Ahmed',
            'email' => 'user@store.test',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // كاتيجوريز
        $categories = ['إلكترونيات', 'ملابس', 'منزل ومطبخ', 'كتب'];
        $categoryModels = [];
        foreach ($categories as $name) {
            $categoryModels[] = Category::create([
                'name' => $name,
                'slug' => Str::slug($name).'-'.Str::random(4),
            ]);
        }

        // منتجات تجريبية
        $products = [
            ['name' => 'سماعة لاسلكية', 'price' => 450, 'stock' => 20],
            ['name' => 'ساعة ذكية', 'price' => 1200, 'stock' => 15],
            ['name' => 'قميص قطن رجالي', 'price' => 250, 'stock' => 40],
            ['name' => 'حذاء رياضي', 'price' => 850, 'stock' => 25],
            ['name' => 'طقم أواني طبخ', 'price' => 1500, 'stock' => 10],
            ['name' => 'خلاط كهربائي', 'price' => 600, 'stock' => 18],
            ['name' => 'رواية عربية', 'price' => 90, 'stock' => 50],
            ['name' => 'كتاب تطوير الذات', 'price' => 120, 'stock' => 35],
        ];

        foreach ($products as $i => $p) {
            Product::create([
                'category_id' => $categoryModels[$i % count($categoryModels)]->id,
                'name' => $p['name'],
                'slug' => Str::slug($p['name']).'-'.Str::random(4),
                'description' => 'وصف تفصيلي للمنتج '.$p['name'].'. جودة عالية وسعر مناسب.',
                'price' => $p['price'],
                'stock' => $p['stock'],
                'is_active' => true,
            ]);
        }
    }
}

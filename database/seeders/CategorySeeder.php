<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
 
    public function run(): void
    {
        $categories = [
            [
                'categoryName' => 'Yazılım',
            ],
            [
                'categoryName' => 'Sağlık',
            ],
            [
                'categoryName' => 'Sinema',
            ],
        ];

        foreach ($categories as $categoryData) {
            $existingCategory = Category::where('categoryName', $categoryData['categoryName'])->first();

            if (!$existingCategory) {
                Category::create([
                    'categoryToken' => Str::uuid(),
                    'categoryName' => $categoryData['categoryName'],
                    'status' => 1, 
                ]);
            }
        }
    }
}


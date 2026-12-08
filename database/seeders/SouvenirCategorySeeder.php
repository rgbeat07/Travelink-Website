<?php

namespace Database\Seeders;

use App\Models\SouvenirCategory;
use Illuminate\Database\Seeder;

class SouvenirCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Gift'],
            ['name' => 'Tas'],
        ];

        foreach ($categories as $category) {
            SouvenirCategory::create($category);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\PortfolioCategory;
use Illuminate\Database\Seeder;

class PortfolioCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Domestik'],
            ['name' => 'Internasional'],
        ];

        foreach ($categories as $category) {
            PortfolioCategory::create($category);
        }
    }
}

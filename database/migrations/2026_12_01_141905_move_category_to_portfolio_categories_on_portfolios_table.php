<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Replace the category text column with a relation to portfolio_categories,
     * moving every existing category name into the new table first.
     */
    public function up(): void
    {
        Schema::table('portfolios', function (Blueprint $table) {
            $table->foreignId('portfolio_category_id')->nullable()->after('id')->constrained();
        });

        $categoryNames = DB::table('portfolios')->distinct()->pluck('category');

        foreach ($categoryNames as $categoryName) {
            $categoryId = DB::table('portfolio_categories')->insertGetId([
                'name' => $categoryName,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('portfolios')
                ->where('category', $categoryName)
                ->update(['portfolio_category_id' => $categoryId]);
        }

        Schema::table('portfolios', function (Blueprint $table) {
            $table->foreignId('portfolio_category_id')->nullable(false)->change();
            $table->dropColumn('category');
        });
    }

    /**
     * Put the category text column back and fill it from portfolio_categories.
     */
    public function down(): void
    {
        Schema::table('portfolios', function (Blueprint $table) {
            $table->string('category')->default('')->after('id');
        });

        $categories = DB::table('portfolio_categories')->get();

        foreach ($categories as $category) {
            DB::table('portfolios')
                ->where('portfolio_category_id', $category->id)
                ->update(['category' => $category->name]);
        }

        Schema::table('portfolios', function (Blueprint $table) {
            $table->dropConstrainedForeignId('portfolio_category_id');
        });
    }
};

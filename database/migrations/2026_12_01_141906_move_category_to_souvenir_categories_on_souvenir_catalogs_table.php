<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Replace the category text column with a relation to souvenir_categories,
     * moving every existing category name into the new table first.
     */
    public function up(): void
    {
        Schema::table('souvenir_catalogs', function (Blueprint $table) {
            $table->foreignId('souvenir_category_id')->nullable()->after('id')->constrained();
        });

        $categoryNames = DB::table('souvenir_catalogs')->distinct()->pluck('category');

        foreach ($categoryNames as $categoryName) {
            $categoryId = DB::table('souvenir_categories')->insertGetId([
                'name' => $categoryName,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('souvenir_catalogs')
                ->where('category', $categoryName)
                ->update(['souvenir_category_id' => $categoryId]);
        }

        Schema::table('souvenir_catalogs', function (Blueprint $table) {
            $table->foreignId('souvenir_category_id')->nullable(false)->change();
            $table->dropColumn('category');
        });
    }

    /**
     * Put the category text column back and fill it from souvenir_categories.
     */
    public function down(): void
    {
        Schema::table('souvenir_catalogs', function (Blueprint $table) {
            $table->string('category')->default('')->after('id');
        });

        $categories = DB::table('souvenir_categories')->get();

        foreach ($categories as $category) {
            DB::table('souvenir_catalogs')
                ->where('souvenir_category_id', $category->id)
                ->update(['category' => $category->name]);
        }

        Schema::table('souvenir_catalogs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('souvenir_category_id');
        });
    }
};

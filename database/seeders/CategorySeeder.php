<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $category = new Category();
        $category->category_name = "Transportasi";
        $category->description = "Transportasi untuk bensin, perjalanan, dll";
        $category->save();
        $categoryMakanan = new Category();
        $categoryMakanan->category_name = "Makanan";
        $categoryMakanan->save();
        $categoryParkir = new Category();
        $categoryParkir->category_name = "Parkir";
        $categoryParkir->description = "Parkir untuk motor/mobil";
        $categoryParkir->save();
        $categoryBelanja = new Category();
        $categoryBelanja->category_name = "Belanja";
        $categoryBelanja->description = "Belanja untuk kebutuhan kantor";
        $categoryBelanja->save();
    }
}

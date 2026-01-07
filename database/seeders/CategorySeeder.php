<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 10 Kategori Utama Skincare
        $categories = [
            // 1. Kategori berdasarkan jenis produk
            [
                'name' => 'Pembersih Wajah',
                'slug' => 'pembersih-wajah',
                'description' => 'Berbagai jenis pembersih wajah untuk membersihkan kotoran dan makeup',
                'image' => 'categories/default-category.png',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Toner & Essence',
                'slug' => 'toner-essence',
                'description' => 'Produk untuk menyeimbangkan pH kulit dan memberikan hidrasi tambahan',
                'image' => 'categories/default-category.png',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Pelembap',
                'slug' => 'pelembap',
                'description' => 'Krim dan losion untuk melembapkan kulit sepanjang hari',
                'image' => 'categories/default-category.png',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Serum & Treatment',
                'slug' => 'serum-treatment',
                'description' => 'Perawatan intensif untuk masalah kulit spesifik',
                'image' => 'categories/default-category.png',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Tabir Surya',
                'slug' => 'tabir-surya',
                'description' => 'Perlindungan dari sinar UV untuk mencegah penuaan dini',
                'image' => 'categories/default-category.png',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Masker Wajah',
                'slug' => 'masker-wajah',
                'description' => 'Perawatan intensif dalam bentuk sheet mask atau masker cuci',
                'image' => 'categories/default-category.png',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Perawatan Mata & Bibir',
                'slug' => 'perawatan-mata-bibir',
                'description' => 'Krim mata, lip treatment, dan produk khusus area sensitif',
                'image' => 'categories/default-category.png',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Eksfoliasi & Scrub',
                'slug' => 'eksfoliasi-scrub',
                'description' => 'Produk untuk mengangkat sel kulit mati dan mencerahkan kulit',
                'image' => 'categories/default-category.png',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Perawatan Jerawat',
                'slug' => 'perawatan-jerawat',
                'description' => 'Produk khusus untuk kulit berjerawat dan berminyak',
                'image' => 'categories/default-category.png',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Perawatan Anti-Aging',
                'slug' => 'perawatan-anti-aging',
                'description' => 'Produk untuk mengurangi kerutan dan menjaga elastisitas kulit',
                'image' => 'categories/default-category.png',
                'parent_id' => null,
                'is_active' => true,
            ],
        ];

        // Sub-kategori berdasarkan jenis kulit
        $subCategories = [
            [
                'name' => 'Untuk Kulit Berminyak',
                'slug' => 'untuk-kulit-berminyak',
                'description' => 'Produk khusus untuk kulit berminyak dan berpori besar',
                'image' => 'categories/default-category.png',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Untuk Kulit Kering',
                'slug' => 'untuk-kulit-kering',
                'description' => 'Produk dengan kandungan hidrasi tinggi untuk kulit kering',
                'image' => 'categories/default-category.png',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Untuk Kulit Sensitif',
                'slug' => 'untuk-kulit-sensitif',
                'description' => 'Produk hypoallergenic dan bebas pewangi untuk kulit sensitif',
                'image' => 'categories/default-category.png',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Untuk Kulit Kombinasi',
                'slug' => 'untuk-kulit-kombinasi',
                'description' => 'Produk yang cocok untuk kulit kombinasi (T-zone berminyak, pipi kering)',
                'image' => 'categories/default-category.png',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Untuk Semua Jenis Kulit',
                'slug' => 'untuk-semua-jenis-kulit',
                'description' => 'Produk universal yang cocok untuk semua jenis kulit',
                'image' => 'categories/default-category.png',
                'parent_id' => null,
                'is_active' => true,
            ],
        ];

        // Gabungkan semua kategori
        $allCategories = array_merge($categories, $subCategories);

        foreach ($allCategories as $category) {
            Category::create($category);
        }

        $categoriesCount = Category::count();
        $this->command->info("✅ $categoriesCount kategori skincare berhasil dibuat!");
    }
}

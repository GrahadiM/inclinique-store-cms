<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Clear all tables
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Truncate tables
        DB::table('users')->truncate();
        DB::table('categories')->truncate();
        DB::table('products')->truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            OrderSeeder::class,
        ]);


        $categoriesCount = DB::table('categories')->count();
        $productsCount = DB::table('products')->count();

        // $this->command->info('🎉 Database berhasil di-seed dengan data skincare Indonesia!');
        $this->command->info('📋 Total: ' . $categoriesCount . ' Kategori & ' . $productsCount . ' Produk');
        $this->command->info('🔑 Login Admin: admin@incliniquestore.com / password');
        $this->command->info('👤 Login Member: member@incliniquestore.com / password');
        $this->command->info('👤 Login Customer: customer@incliniquestore.com / password');
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();

            // Deskripsi
            $table->text('short_description')->nullable();
            $table->longText('description');

            // Harga
            $table->decimal('price', 10, 2);
            $table->decimal('cost_price', 10, 2)->nullable();
            $table->decimal('discount_price', 10, 2)->nullable();
            $table->decimal('profit_margin', 5, 2)->nullable();

            // Inventory
            $table->integer('stock');
            $table->string('sku')->unique();
            $table->string('barcode')->nullable()->unique();
            $table->string('brand');

            // Info Produk
            $table->string('skin_type')->nullable()->comment('Jenis kulit yang sesuai untuk produk ini');
            $table->text('ingredients')->nullable()->comment('Daftar bahan yang digunakan dalam produk');
            $table->text('benefits')->nullable()->comment('Manfaat utama dari produk');
            $table->text('how_to_use')->nullable()->comment('Instruksi penggunaan produk');
            $table->text('warnings')->nullable()->comment('Peringatan atau efek samping yang mungkin terjadi');

            // Dimensi & Berat
            $table->decimal('weight', 8, 2)->nullable()->comment('Dalam satuan gram');
            $table->string('dimensions')->nullable()->comment('Format: panjang x lebar x tinggi. Dalam satuan cm'); // format: "panjang x lebar x tinggi"

            // Gambar
            $table->string('image')->nullable()->default('default-product.png');
            $table->json('gallery')->nullable()->comment('Menyimpan array URL gambar tambahan');

            // Status
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);

            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();

            // Foreign Key
            $table->foreignId('category_id')->constrained()->onDelete('cascade');

            // Indexes
            $table->index(['sku', 'barcode']);
            $table->index('category_id');
            $table->index('brand');
            $table->index('skin_type');
            $table->index('is_featured');
            $table->index('is_active');

            // Timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

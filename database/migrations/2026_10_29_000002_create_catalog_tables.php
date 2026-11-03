<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table): void {
            $table->id();
            $table->string('type'); // motif | kategori | bahan
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('philosophy')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('category_product', function (Blueprint $table): void {
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->primary(['category_id', 'product_id']);
        });

        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->string('sku')->nullable();
            $table->string('name');
            $table->string('subtitle')->nullable(); // asal / koleksi
            $table->text('description')->nullable();
            $table->text('story')->nullable();
            $table->unsignedInteger('price');
            $table->unsignedInteger('compare_price')->nullable();
            $table->unsignedInteger('stock')->default(0);
            $table->string('process')->default('tulis_alus'); // tulis_alus | cap_tembaga | pewarna_alami
            $table->string('fabric')->nullable();
            $table->unsignedInteger('weight_grams')->nullable();
            $table->json('images')->nullable();
            $table->text('care')->nullable();
            $table->text('shipping_info')->nullable();
            $table->decimal('rating', 2, 1)->default(0);
            $table->unsignedInteger('reviews_count')->default(0);
            $table->unsignedInteger('sold_count')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('product_variants', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('type'); // ukuran | bahan | kemasan
            $table->string('label');
            $table->integer('price_delta')->default(0);
            $table->unsignedInteger('stock')->nullable();
            $table->json('measurements')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('products');
        Schema::dropIfExists('category_product');
        Schema::dropIfExists('categories');
    }
};

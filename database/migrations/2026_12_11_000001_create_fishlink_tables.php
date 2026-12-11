<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category');
            $table->decimal('price', 10, 2);
            $table->unsignedInteger('stock')->default(0);
            $table->string('unit')->default('kg');
            $table->string('location');
            $table->text('description')->nullable();
            $table->string('emoji', 12)->default('🐟');
            $table->boolean('delivery_available')->default(false);
            $table->string('seller_name');
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_name');
            $table->string('seller_name');
            $table->string('buyer_name');
            $table->unsignedInteger('quantity');
            $table->string('unit')->default('kg');
            $table->string('delivery_address');
            $table->text('note')->nullable();
            $table->string('status')->default('Requested');
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->string('seller_name');
            $table->string('buyer_name');
            $table->unsignedTinyInteger('rating');
            $table->text('comment');
            $table->timestamps();
        });

        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('reporter_name');
            $table->string('type');
            $table->text('description');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('products');
    }
};

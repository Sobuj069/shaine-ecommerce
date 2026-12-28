<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('product_price_variants')) {
            Schema::create('product_price_variants', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('product_id');
                $table->string('label'); // e.g. 25mg, 50mg, 100mg, 100ml, 60g
                $table->decimal('regular_price', 12, 2)->default(0);
                $table->decimal('discount', 12, 2)->default(0); // Flat discount amount (TK)
                $table->decimal('sale_price', 12, 2)->default(0);
                $table->integer('stock')->nullable();
                $table->unsignedBigInteger('color_id')->nullable();
                $table->string('image')->nullable();
                $table->integer('sort_order')->default(0);
                $table->timestamps();

                $table->index('product_id');
                $table->index('color_id');
                $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_price_variants');
    }
};

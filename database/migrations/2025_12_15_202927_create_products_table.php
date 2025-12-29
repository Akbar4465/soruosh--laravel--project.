<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\SoftDeletes;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('pic')->nullable();
            $table->text('detail')->nullable();
            $table->string('link');
            $table->string('sku');
            $table->string('count');
            $table->string('weight');
            $table->string('material');
            $table->text('description')->nullable();
            $table->string('discount-price')->nullable();
            $table->string('price');
            $table->string('status')->default('1'); ///0 1 2 in stock
            $table->softdeletes();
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

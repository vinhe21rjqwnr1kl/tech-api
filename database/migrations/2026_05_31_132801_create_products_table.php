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
             $table->string('img_url');
             $table->string('description')->nullable();
             $table->decimal('price', 15, 0);             
             $table->foreignId('category_id')->constrained()->restrictOnDelete();;
             $table->foreignId('brand_id')->constrained()->restrictOnDelete();;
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

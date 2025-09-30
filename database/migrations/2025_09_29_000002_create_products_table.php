<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('sku')->nullable()->unique();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('short')->nullable();
            $table->longText('body')->nullable();
            $table->string('unit', 20)->default('шт');
            $table->decimal('price_mdl', 12, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->decimal('weight_kg_per_m', 10, 3)->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('products'); }
};

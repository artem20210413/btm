<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            $table->string('email')->nullable();
            $table->string('phone');
            $table->string('status')->default('new');
            $table->decimal('total_mdl', 12, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->decimal('qty', 12, 3);
            $table->string('unit', 20)->default('шт');
            $table->decimal('price_mdl', 12, 2)->default(0);
            $table->decimal('weight_kg', 12, 3)->nullable();
            $table->decimal('length_m', 12, 3)->nullable();
            $table->decimal('area_m2', 12, 3)->nullable();
            $table->decimal('subtotal_mdl', 12, 2)->default(0);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};

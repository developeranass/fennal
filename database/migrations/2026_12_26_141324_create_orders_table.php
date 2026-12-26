<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name', 100);
            $table->string('phone', 20);
            $table->string('address');
            $table->string('product', 60);
            $table->unsignedSmallInteger('bag_kg');
            $table->unsignedInteger('quantity');
            $table->decimal('rate_per_kg', 10, 2);
            $table->decimal('total', 12, 2);
            $table->string('status', 20)->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
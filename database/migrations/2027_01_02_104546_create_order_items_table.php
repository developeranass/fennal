<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('product', 60);
            $table->unsignedSmallInteger('bag_kg');
            $table->unsignedInteger('quantity');
            $table->decimal('rate_per_kg', 10, 2);
            $table->decimal('amount', 12, 2);
            $table->timestamps();
        });

        // copy existing orders into items
        DB::table('orders')->orderBy('id')->each(function ($o) {
            DB::table('order_items')->insert([
                'order_id' => $o->id,
                'product' => $o->product,
                'bag_kg' => $o->bag_kg,
                'quantity' => $o->quantity,
                'rate_per_kg' => $o->rate_per_kg,
                'amount' => $o->total,
                'created_at' => $o->created_at,
                'updated_at' => $o->updated_at,
            ]);
        });

        // old columns are kept for safety, but no longer required
        Schema::table('orders', function (Blueprint $table) {
            $table->string('product', 60)->nullable()->change();
            $table->unsignedSmallInteger('bag_kg')->nullable()->change();
            $table->unsignedInteger('quantity')->nullable()->change();
            $table->decimal('rate_per_kg', 10, 2)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
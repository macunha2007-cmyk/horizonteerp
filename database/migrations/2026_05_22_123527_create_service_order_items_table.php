<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_order_items', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('company_id');

            $table->unsignedBigInteger('service_order_id');

            $table->unsignedBigInteger('product_id')->nullable();

            $table->string('description');

            $table->decimal('quantity', 15, 2)->default(1);

            $table->decimal('unit_price', 15, 2)->default(0);

            $table->decimal('total_price', 15, 2)->default(0);

            $table->timestamps();

            $table->softDeletes();

            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
                ->restrictOnDelete();

            $table->foreign('service_order_id')
                ->references('id')
                ->on('service_orders')
                ->cascadeOnDelete();

            $table->foreign('product_id')
                ->references('id')
                ->on('products')
                ->nullOnDelete();

            $table->index(['company_id', 'service_order_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_order_items');
    }
};
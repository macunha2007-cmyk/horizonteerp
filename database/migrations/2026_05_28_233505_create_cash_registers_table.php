<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cash_registers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();

            $table->dateTime('opened_at');
            $table->dateTime('closed_at')->nullable();

            $table->decimal('opening_amount', 15, 2)->default(0);
            $table->decimal('sales_amount', 15, 2)->default(0);
            $table->decimal('withdraw_amount', 15, 2)->default(0);
            $table->decimal('supply_amount', 15, 2)->default(0);
            $table->decimal('expected_amount', 15, 2)->default(0);
            $table->decimal('counted_amount', 15, 2)->default(0);
            $table->decimal('difference_amount', 15, 2)->default(0);

            $table->enum('status', [
                'aberto',
                'fechado',
            ])->default('aberto');

            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_registers');
    }
};
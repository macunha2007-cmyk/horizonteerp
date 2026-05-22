<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cash_flows', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('company_id');

            $table->enum('type', [
                'entrada',
                'saida',
            ]);

            $table->string('description');

            $table->decimal('amount', 15, 2);

            $table->date('movement_date');

            $table->string('category')->nullable();

            $table->enum('payment_method', [
                'pix',
                'dinheiro',
                'cartao',
                'boleto',
                'transferencia',
            ])->nullable();

            $table->text('notes')->nullable();

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
                ->restrictOnDelete();

            $table->foreign('created_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            $table->foreign('updated_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            $table->index(['company_id', 'type']);
            $table->index(['company_id', 'movement_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_flows');
    }
};
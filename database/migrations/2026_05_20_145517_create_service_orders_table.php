<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_orders', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('customer_id')->nullable();

            $table->string('number')->nullable();

            $table->string('title');
            $table->text('description')->nullable();

            $table->enum('status', [
                'aberta',
                'em_andamento',
                'finalizada',
                'cancelada',
            ])->default('aberta');

            $table->date('opened_at')->nullable();
            $table->date('closed_at')->nullable();

            $table->decimal('total_amount', 15, 2)->default(0);

            $table->text('notes')->nullable();

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('company_id')->references('id')->on('companies')->restrictOnDelete();
            $table->foreign('customer_id')->references('id')->on('customers')->nullOnDelete();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('updated_by')->references('id')->on('users')->nullOnDelete();

            $table->index(['company_id', 'status']);
            $table->index(['company_id', 'customer_id']);
            $table->index(['company_id', 'opened_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_orders');
    }
};
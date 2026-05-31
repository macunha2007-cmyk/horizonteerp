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
    Schema::create('chart_of_accounts', function (Blueprint $table) {

        $table->id();

        $table->foreignId('company_id')
            ->nullable()
            ->constrained()
            ->cascadeOnDelete();

        $table->string('code')->nullable();

        $table->string('name');

        $table->enum('type', [
            'receita',
            'despesa',
            'ativo',
            'passivo',
            'patrimonio',
        ]);

        $table->foreignId('parent_id')
            ->nullable()
            ->constrained('chart_of_accounts')
            ->nullOnDelete();

        $table->boolean('active')
            ->default(true);

        $table->timestamps();

        $table->softDeletes();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chart_of_accounts');
    }
};

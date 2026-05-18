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
        Schema::create('categories', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Company
            |--------------------------------------------------------------------------
            */

            $table->unsignedBigInteger('company_id');

            $table->foreign('company_id', 'categories_company_id_foreign')
                ->references('id')
                ->on('companies')
                ->restrictOnDelete();

            $table->index('company_id', 'categories_company_id_index');

            /*
            |--------------------------------------------------------------------------
            | Main Data
            |--------------------------------------------------------------------------
            */

            $table->string('name');

            $table->string('type')
                ->default('general');

            $table->string('color', 20)
                ->nullable();

            $table->string('icon')
                ->nullable();

            $table->boolean('is_active')
                ->default(true);

            /*
            |--------------------------------------------------------------------------
            | Audit
            |--------------------------------------------------------------------------
            */

            $table->unsignedBigInteger('created_by')
                ->nullable();

            $table->unsignedBigInteger('updated_by')
                ->nullable();

            $table->foreign('created_by', 'categories_created_by_foreign')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            $table->foreign('updated_by', 'categories_updated_by_foreign')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Timestamps
            |--------------------------------------------------------------------------
            */

            $table->timestamps();

            $table->softDeletes();

            /*
            |--------------------------------------------------------------------------
            | Indexes
            |--------------------------------------------------------------------------
            */

            $table->index(
                ['company_id', 'type'],
                'categories_company_type_index'
            );

            $table->index(
                ['company_id', 'is_active'],
                'categories_company_active_index'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
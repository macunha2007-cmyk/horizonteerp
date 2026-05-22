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
        Schema::create('customers', function (Blueprint $table) {

            $table->id();

            $table->foreignId('company_id')->constrained()->cascadeOnDelete();

            $table->string('type')->default('pf');

            $table->string('name');

            $table->string('document')->nullable();

            $table->string('email')->nullable();

            $table->string('phone')->nullable();

            $table->string('whatsapp')->nullable();

            $table->date('birth_date')->nullable();

            $table->decimal('credit_limit', 15, 2)->default(0);

            $table->text('notes')->nullable();

            $table->string('zipcode')->nullable();

            $table->string('address')->nullable();

            $table->string('number')->nullable();

            $table->string('district')->nullable();

            $table->string('city')->nullable();

            $table->string('state')->nullable();

            $table->boolean('is_active')->default(true);

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->softDeletes();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
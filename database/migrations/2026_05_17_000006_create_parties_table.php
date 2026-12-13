<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('parties', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('code')->unique();
            $table->enum('type', ['customer', 'supplier', 'both'])->default('customer');
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->string('full_name');

            $table->string('company_name')->nullable();
    
            // Contact Info
            $table->string('phone')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('email')->nullable();

            // Address
            $table->string('address')->nullable();
            $table->unsignedBigInteger('city_id')->nullable();
            $table->string('country')->nullable();

            // Business Info
            $table->decimal('credit_limit', 15, 2)->nullable();
            $table->decimal('opening_balance', 15, 2)->default(0);
            $table->enum('opening_balance_type', ['debit', 'credit'])->nullable();

            // Notes
            $table->text('notes')->nullable();

            $table->boolean('is_active')->default(true);

            $table->string('sensitivity',20)->default('low');

            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');

            $table->foreignId('branch_id')->nullable()->constrained();

            $table->unsignedBigInteger('opening_journal_entry_id')
            ->nullable();

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parties');
    }
};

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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->date('invoice_date')->nullable();
            $table->date('due_date')->nullable();
            $table->integer('due_days')->nullable();

            $table->foreignId('party_id')->constrained('parties');
            $table->string('broker_name')->nullable();            
            $table->string('delivery_point')->nullable();
            $table->decimal('total_qty', 12, 2)->default(0);
            $table->decimal('brokerage', 12, 2)->default(0);
            $table->decimal('cartage', 12, 2)->default(0);
            $table->decimal('weighing_charges', 12, 2)->default(0);
            
            $table->string('plus_description', 255)->nullable();
            $table->decimal('plus_amount', 12, 2)->nullable();
            $table->string('minus_description', 255)->nullable();
            $table->decimal('minus_amount', 12, 2)->nullable();
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->foreignId('status_id')->nullable()->constrained();
            $table->string('remarks')->nullable();
            
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');

            $table->foreignId('branch_id')->nullable()->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};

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
        Schema::create('invoice_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices');
            $table->foreignId('purchase_detail_id')->constrained('purchase_details');
            
            $table->decimal('sold_qty', 15, 2)->default(0);
            $table->decimal('wgt_per_unit', 15, 2)->default(0);
            $table->decimal('expected_wgt', 15, 2)->default(0);
            $table->decimal('shortage_wgt', 15, 2)->default(0);
            $table->decimal('sold_wgt', 15, 2)->default(0);

            $table->enum('rate_basis', ['per_qty', 'per_wgt'])->default('per_wgt')->comment('per_qty or per_wgt');

            $table->decimal('rate', 15, 2)->default(0);
            $table->decimal('amount', 15, 2)->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_details');
    }
};

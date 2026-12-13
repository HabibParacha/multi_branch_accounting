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
        Schema::create('purchase_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->constrained('purchases');
            
            $table->string('company',100)->nullable();
            $table->string('lot_no',50)->nullable();
            $table->string('garden_name',50)->nullable();
            
            $table->decimal('purchased_qty', 15, 2)->default(0);
            
            $table->decimal('wgt_per_unit', 15, 2)->default(0);
            $table->decimal('expected_wgt', 15, 2)->default(0);
            $table->decimal('shortage_wgt', 15, 2)->default(0);
            $table->decimal('received_wgt', 15, 2)->default(0);

            $table->enum('rate_basis', ['per_qty', 'per_wgt'])->default('per_wgt')->comment('per_qty or per_wgt');

            $table->decimal('rate', 15, 2)->default(0);
            $table->decimal('amount', 15, 2)->default(0);

            

            $table->decimal('sold_qty', 15, 2)->default(0);
            $table->decimal('balance_qty', 15, 2)->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_details');
    }
};

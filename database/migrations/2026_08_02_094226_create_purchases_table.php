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
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('marka_id')->nullable()->constrained();
            $table->date('purchase_date')->nullable();
            $table->string('consignee_name')->nullable();
            $table->string('bill_no')->nullable();
            $table->string('invoice_no')->nullable();
            $table->string('vessel')->nullable();
            $table->string('warehouse')->nullable();
            $table->foreignId('status_id')->nullable()->constrained();
            $table->string('remarks')->nullable();

            $table->decimal('total_purchased_qty', 10, 2)->nullable();
            $table->decimal('total_sold_qty', 10, 2)->nullable();
            $table->decimal('total_balance_qty', 10, 2)->nullable();

            $table->decimal('total_amount', 15, 2)->default(0);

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
        Schema::dropIfExists('purchases');
    }
};

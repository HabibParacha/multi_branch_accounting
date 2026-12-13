<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    /**
     * The inventory module was removed. Databases created before that still have its tables,
     * fresh databases never get them - this works on both.
     */
    public function up(): void
    {
        // Children first, because of the foreign keys
        Schema::dropIfExists('invoice_details');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('purchase_timelines');
        Schema::dropIfExists('purchase_details');
        Schema::dropIfExists('purchases');
        Schema::dropIfExists('statuses');
        Schema::dropIfExists('markas');

        // Only the rows - uploaded files stay in storage. Journal entry attachments are not touched.
        DB::table('media')->where('model_type', 'App\Models\Purchase')->delete();

        // role_has_permissions / model_has_permissions rows are removed by their cascade
        DB::table('permissions')
            ->where('name', 'like', 'purchases.%')
            ->orWhere('name', 'like', 'invoices.%')
            ->orWhere('name', 'like', 'markas.%')
            ->orWhere('name', 'like', 'statuses.%')
            ->orWhere('name', 'reports.inventory')
            ->delete();

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }

    /**
     * Nothing to reverse: the dropped data cannot be restored, use the database backup.
     */
    public function down(): void
    {
    }
};

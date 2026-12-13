<?php

use App\Models\Branch;
use App\Models\Invoice;
use App\Models\InvoiceDetail;
use App\Models\Party;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\User;
use App\Services\InvoiceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

// ──────────────────────────────────────────────────────────────────
// Shared helpers
// ──────────────────────────────────────────────────────────────────

/**
 * Create a Branch + User with all invoice permissions, fully self-contained.
 * Creates the 'super-admin' role (and required permissions) on the fly.
 */
function makeUserWithBranch(): array
{
    $branch = Branch::factory()->create();

    $user = User::factory()->create(['branch_id' => $branch->id]);

    app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

    $role = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);

    foreach (['invoices.view', 'invoices.create', 'invoices.update', 'invoices.delete'] as $perm) {
        $p = \Spatie\Permission\Models\Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        $role->givePermissionTo($p);
    }

    $user->assignRole($role);

    // Super-admin uses session('current_branch_id') in FilterByBranch — set it so models get correct branch_id
    session(['current_branch_id' => $branch->id]);

    return compact('user', 'branch');
}

/**
 * Create a Purchase + PurchaseDetail with known quantities, and sync totals.
 */
function makeLot(int $qty = 20, float $wgt = 50.0, float $rate = 200.0, int $branchId = 0, int $userId = 0): array
{
    $purchase = Purchase::factory()->create([
        'branch_id'  => $branchId,
        'created_by' => $userId,
    ]);

    $expectedWgt = $qty * $wgt;

    $detail = PurchaseDetail::factory()->create([
        'purchase_id'   => $purchase->id,
        'purchased_qty' => $qty,
        'wgt_per_unit'  => $wgt,
        'expected_wgt'  => $expectedWgt,
        'shortage_wgt'  => 0,
        'received_wgt'  => $expectedWgt,
        'rate'          => $rate,
        'amount'        => $expectedWgt * $rate,
        'sold_qty'      => 0,
        'balance_qty'   => $qty,
    ]);

    $purchase->syncTotal();
    $purchase->refresh();

    return compact('purchase', 'detail');
}

/**
 * Build a valid invoice POST payload for a single lot.
 */
function invoicePayload(PurchaseDetail $detail, int $soldQty, Party $party): array
{
    return [
        'party_id'         => $party->id,
        'invoice_date'     => now()->toDateString(),
        'due_date'         => now()->addDays(15)->toDateString(),
        'due_days'         => 15,
        'brokerage'        => 0,
        'cartage'          => 0,
        'weighing_charges' => 0,
        'details' => [[
            'purchase_detail_id' => $detail->id,
            'sold_qty'           => $soldQty,
            'wgt_per_unit'       => $detail->wgt_per_unit,
            'shortage_wgt'       => 0,
            'rate'               => $detail->rate,
        ]],
    ];
}

/**
 * Wrap InvoiceService calls in a single transaction (mimics the controller).
 */
function createInvoiceViaService(InvoiceService $svc, \App\Http\Requests\InvoiceRequest $req): Invoice
{
    return DB::transaction(function () use ($svc, $req) {
        $invoice = $svc->createOrUpdateInvoice($req);
        $svc->createInvoiceDetails($invoice, $req);
        $svc->deductInventory($req);
        $svc->syncPurchaseTotals($invoice->id);
        $invoice->syncTotals();
        return $invoice;
    });
}

/**
 * Update an invoice via InvoiceService (mimics the controller update flow).
 */
function updateInvoiceViaService(InvoiceService $svc, \App\Http\Requests\InvoiceRequest $req, Invoice $invoice): Invoice
{
    return DB::transaction(function () use ($svc, $req, $invoice) {
        $updated = $svc->createOrUpdateInvoice($req, $invoice->id);
        $svc->restoreInventory($invoice);
        $invoice->details()->delete();
        $svc->createInvoiceDetails($updated, $req);
        $svc->deductInventory($req);
        $svc->syncPurchaseTotals($updated->id);
        $updated->syncTotals();
        return $updated;
    });
}

/**
 * Build an InvoiceRequest from a plain array.
 */
function makeInvoiceRequest(array $data): \App\Http\Requests\InvoiceRequest
{
    $req = \App\Http\Requests\InvoiceRequest::create('/', 'POST', $data);
    $req->setContainer(app());
    $req->merge($data);
    return $req;
}

// ══════════════════════════════════════════════════════════════════
// GROUP 1 — InvoiceService Unit Tests (create)
// ══════════════════════════════════════════════════════════════════

describe('InvoiceService — createInvoice', function () {

    beforeEach(function () {
        ['user' => $this->user, 'branch' => $this->branch] = makeUserWithBranch();
        $this->actingAs($this->user);

        $this->party   = Party::factory()->create(['branch_id' => $this->branch->id]);
        $this->service = app(InvoiceService::class);

        [
            'purchase' => $this->purchase,
            'detail'   => $this->detail,
        ] = makeLot(20, 50.0, 200.0, $this->branch->id, $this->user->id);
    });

    it('creates an invoice and inserts detail rows', function () {
        $req = makeInvoiceRequest(invoicePayload($this->detail, 10, $this->party));
        createInvoiceViaService($this->service, $req);

        expect(Invoice::count())->toBe(1)
            ->and(InvoiceDetail::count())->toBe(1);
    });

    it('deducts inventory from the purchase detail', function () {
        $req = makeInvoiceRequest(invoicePayload($this->detail, 10, $this->party));
        createInvoiceViaService($this->service, $req);

        $this->detail->refresh();
        expect((float) $this->detail->sold_qty)->toBe(10.0)
            ->and((float) $this->detail->balance_qty)->toBe(10.0);
    });

    it('syncs purchase totals after creation', function () {
        $req = makeInvoiceRequest(invoicePayload($this->detail, 10, $this->party));
        createInvoiceViaService($this->service, $req);

        $this->purchase->refresh();
        expect((float) $this->purchase->total_sold_qty)->toBe(10.0)
            ->and((float) $this->purchase->total_balance_qty)->toBe(10.0);
    });

    it('calculates sold_wgt and amount correctly', function () {
        // 10 bags × 50 kg = 500 kg; rate 200 → amount = 100 000
        $req     = makeInvoiceRequest(invoicePayload($this->detail, 10, $this->party));
        $invoice = createInvoiceViaService($this->service, $req);

        $d = $invoice->details()->first();
        expect((float) $d->expected_wgt)->toBe(500.0)
            ->and((float) $d->sold_wgt)->toBe(500.0)
            ->and((float) $d->amount)->toBe(100000.0);
    });

    it('throws when sold_qty exceeds balance', function () {
        $req = makeInvoiceRequest(invoicePayload($this->detail, 99, $this->party));

        expect(fn() => createInvoiceViaService($this->service, $req))
            ->toThrow(\Exception::class, 'Insufficient stock');
    });

    it('rolls back everything on stock failure', function () {
        $req = makeInvoiceRequest(invoicePayload($this->detail, 99, $this->party));

        try { createInvoiceViaService($this->service, $req); } catch (\Exception) {}

        expect(Invoice::count())->toBe(0);
        $this->detail->refresh();
        expect((float) $this->detail->balance_qty)->toBe(20.0);
    });
});

// ══════════════════════════════════════════════════════════════════
// GROUP 2 — InvoiceService Unit Tests (update)
// ══════════════════════════════════════════════════════════════════

describe('InvoiceService — updateInvoice', function () {

    beforeEach(function () {
        ['user' => $this->user, 'branch' => $this->branch] = makeUserWithBranch();
        $this->actingAs($this->user);

        $this->party   = Party::factory()->create(['branch_id' => $this->branch->id]);
        $this->service = app(InvoiceService::class);

        [
            'purchase' => $this->purchase,
            'detail'   => $this->detail,
        ] = makeLot(20, 50.0, 200.0, $this->branch->id, $this->user->id);

        // Initial sale: 10 bags
        $req           = makeInvoiceRequest(invoicePayload($this->detail, 10, $this->party));
        $this->invoice = createInvoiceViaService($this->service, $req);
        $this->detail->refresh();
    });

    it('restores old and deducts new inventory', function () {
        $req = makeInvoiceRequest(invoicePayload($this->detail, 15, $this->party));
        updateInvoiceViaService($this->service, $req, $this->invoice);

        $this->detail->refresh();
        expect((float) $this->detail->sold_qty)->toBe(15.0)
            ->and((float) $this->detail->balance_qty)->toBe(5.0);
    });

    it('replaces invoice details', function () {
        $req = makeInvoiceRequest(invoicePayload($this->detail, 5, $this->party));
        updateInvoiceViaService($this->service, $req, $this->invoice);

        $d = InvoiceDetail::where('invoice_id', $this->invoice->id)->first();
        expect((float) $d->sold_qty)->toBe(5.0);
        expect(InvoiceDetail::where('invoice_id', $this->invoice->id)->count())->toBe(1);
    });

    it('syncs purchase totals after update', function () {
        $req = makeInvoiceRequest(invoicePayload($this->detail, 15, $this->party));
        updateInvoiceViaService($this->service, $req, $this->invoice);

        $this->purchase->refresh();
        expect((float) $this->purchase->total_sold_qty)->toBe(15.0)
            ->and((float) $this->purchase->total_balance_qty)->toBe(5.0);
    });

    it('throws when update would oversell', function () {
        $req = makeInvoiceRequest(invoicePayload($this->detail, 25, $this->party));

        expect(fn() => updateInvoiceViaService($this->service, $req, $this->invoice))
            ->toThrow(\Exception::class, 'Insufficient stock');
    });

    it('preserves original state when update fails', function () {
        $req = makeInvoiceRequest(invoicePayload($this->detail, 25, $this->party));

        try { updateInvoiceViaService($this->service, $req, $this->invoice); } catch (\Exception) {}

        $this->detail->refresh();
        expect((float) $this->detail->sold_qty)->toBe(10.0)
            ->and((float) $this->detail->balance_qty)->toBe(10.0);
    });
});

// ══════════════════════════════════════════════════════════════════
// GROUP 3 — HTTP Controller: store
// ══════════════════════════════════════════════════════════════════

describe('InvoiceController — store', function () {

    beforeEach(function () {
        ['user' => $this->user, 'branch' => $this->branch] = makeUserWithBranch();
        $this->party  = Party::factory()->create(['branch_id' => $this->branch->id]);
        ['detail' => $this->detail] = makeLot(20, 50.0, 200.0, $this->branch->id, $this->user->id);
    });

    it('returns 200 success on valid creation', function () {
        $this->actingAs($this->user)
            ->withSession(['current_branch_id' => $this->branch->id])
            ->postJson(route('invoices.store'), invoicePayload($this->detail, 10, $this->party))
            ->assertOk()
            ->assertJsonPath('status', true)
            ->assertJsonPath('message', 'Invoice created successfully');
    });

    it('persists invoice and detail rows', function () {
        $this->actingAs($this->user)
            ->withSession(['current_branch_id' => $this->branch->id])
            ->postJson(route('invoices.store'), invoicePayload($this->detail, 10, $this->party));

        expect(Invoice::count())->toBe(1)->and(InvoiceDetail::count())->toBe(1);
    });

    it('returns 422 when party_id is missing', function () {
        $payload = invoicePayload($this->detail, 10, $this->party);
        unset($payload['party_id']);

        $this->actingAs($this->user)
            ->withSession(['current_branch_id' => $this->branch->id])
            ->postJson(route('invoices.store'), $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['party_id']);
    });

    it('returns error when stock is insufficient', function () {
        $response = $this->actingAs($this->user)
            ->withSession(['current_branch_id' => $this->branch->id])
            ->postJson(route('invoices.store'), invoicePayload($this->detail, 99, $this->party));

        $response->assertJsonPath('status', false);
        expect($response->json('message'))->toContain('Insufficient stock');
    });

    it('does not persist anything on stock failure', function () {
        $this->actingAs($this->user)
            ->withSession(['current_branch_id' => $this->branch->id])
            ->postJson(route('invoices.store'), invoicePayload($this->detail, 99, $this->party));

        expect(Invoice::count())->toBe(0);
        $this->detail->refresh();
        expect((float) $this->detail->balance_qty)->toBe(20.0);
    });
});

// ══════════════════════════════════════════════════════════════════
// GROUP 4 — HTTP Controller: update
// ══════════════════════════════════════════════════════════════════

describe('InvoiceController — update', function () {

    beforeEach(function () {
        ['user' => $this->user, 'branch' => $this->branch] = makeUserWithBranch();
        $this->party  = Party::factory()->create(['branch_id' => $this->branch->id]);
        ['detail' => $this->detail] = makeLot(20, 50.0, 200.0, $this->branch->id, $this->user->id);

        // Seed invoice: sell 10
        $this->actingAs($this->user)
            ->withSession(['current_branch_id' => $this->branch->id])
            ->postJson(route('invoices.store'), invoicePayload($this->detail, 10, $this->party));

        $this->invoice = Invoice::first();
        $this->detail->refresh();
    });

    it('updates invoice and adjusts inventory', function () {
        $this->actingAs($this->user)
            ->withSession(['current_branch_id' => $this->branch->id])
            ->putJson(route('invoices.update', $this->invoice), invoicePayload($this->detail, 15, $this->party))
            ->assertOk()->assertJsonPath('status', true);

        $this->detail->refresh();
        expect((float) $this->detail->sold_qty)->toBe(15.0)
            ->and((float) $this->detail->balance_qty)->toBe(5.0);
    });

    it('returns error when update would oversell', function () {
        $this->actingAs($this->user)
            ->withSession(['current_branch_id' => $this->branch->id])
            ->putJson(route('invoices.update', $this->invoice), invoicePayload($this->detail, 25, $this->party))
            ->assertJsonPath('status', false);

        expect($this->actingAs($this->user)
            ->withSession(['current_branch_id' => $this->branch->id])
            ->putJson(route('invoices.update', $this->invoice), invoicePayload($this->detail, 25, $this->party))
            ->json('message'))->toContain('Insufficient stock');
    });

    it('preserves original state on failed update', function () {
        $this->actingAs($this->user)
            ->withSession(['current_branch_id' => $this->branch->id])
            ->putJson(route('invoices.update', $this->invoice), invoicePayload($this->detail, 25, $this->party));

        $this->detail->refresh();
        expect((float) $this->detail->sold_qty)->toBe(10.0)
            ->and((float) $this->detail->balance_qty)->toBe(10.0);
    });
});

// ══════════════════════════════════════════════════════════════════
// GROUP 5 — HTTP Controller: destroy
// ══════════════════════════════════════════════════════════════════

describe('InvoiceController — destroy', function () {

    beforeEach(function () {
        ['user' => $this->user, 'branch' => $this->branch] = makeUserWithBranch();
        $this->party  = Party::factory()->create(['branch_id' => $this->branch->id]);
        ['purchase' => $this->purchase, 'detail' => $this->detail] = makeLot(20, 50.0, 200.0, $this->branch->id, $this->user->id);

        // Seed invoice: sell 10
        $this->actingAs($this->user)
            ->withSession(['current_branch_id' => $this->branch->id])
            ->postJson(route('invoices.store'), invoicePayload($this->detail, 10, $this->party));

        $this->invoice = Invoice::first();
        $this->detail->refresh();
    });

    it('deletes invoice and restores inventory', function () {
        $this->actingAs($this->user)
            ->withSession(['current_branch_id' => $this->branch->id])
            ->deleteJson(route('invoices.destroy', $this->invoice))
            ->assertOk()->assertJsonPath('status', true);

        expect(Invoice::count())->toBe(0)->and(InvoiceDetail::count())->toBe(0);

        $this->detail->refresh();
        expect((float) $this->detail->sold_qty)->toBe(0.0)
            ->and((float) $this->detail->balance_qty)->toBe(20.0);
    });

    it('syncs purchase totals to zero after deletion', function () {
        $this->actingAs($this->user)
            ->withSession(['current_branch_id' => $this->branch->id])
            ->deleteJson(route('invoices.destroy', $this->invoice));

        $this->purchase->refresh();
        expect((float) $this->purchase->total_sold_qty)->toBe(0.0)
            ->and((float) $this->purchase->total_balance_qty)->toBe(20.0);
    });
});

// ══════════════════════════════════════════════════════════════════
// GROUP 6 — Multi-lot scenarios
// ══════════════════════════════════════════════════════════════════

describe('Multi-lot invoice', function () {

    beforeEach(function () {
        ['user' => $this->user, 'branch' => $this->branch] = makeUserWithBranch();
        $this->actingAs($this->user);

        $this->party   = Party::factory()->create(['branch_id' => $this->branch->id]);
        $this->service = app(InvoiceService::class);

        ['detail' => $this->lotA] = makeLot(20, 50.0, 200.0, $this->branch->id, $this->user->id);
        ['detail' => $this->lotB] = makeLot(30, 50.0, 200.0, $this->branch->id, $this->user->id);
    });

    it('deducts inventory across multiple lots', function () {
        $req = makeInvoiceRequest([
            'party_id' => $this->party->id, 'invoice_date' => now()->toDateString(),
            'due_date' => now()->addDays(15)->toDateString(), 'due_days' => 15,
            'brokerage' => 0, 'cartage' => 0, 'weighing_charges' => 0,
            'details' => [
                ['purchase_detail_id' => $this->lotA->id, 'sold_qty' => 5,  'wgt_per_unit' => 50, 'shortage_wgt' => 0, 'rate' => 200],
                ['purchase_detail_id' => $this->lotB->id, 'sold_qty' => 10, 'wgt_per_unit' => 50, 'shortage_wgt' => 0, 'rate' => 200],
            ],
        ]);

        createInvoiceViaService($this->service, $req);

        $this->lotA->refresh();
        $this->lotB->refresh();
        expect((float) $this->lotA->balance_qty)->toBe(15.0)
            ->and((float) $this->lotB->balance_qty)->toBe(20.0);
    });

    it('rolls back ALL lots when one exceeds available stock', function () {
        $req = makeInvoiceRequest([
            'party_id' => $this->party->id, 'invoice_date' => now()->toDateString(),
            'due_date' => now()->addDays(15)->toDateString(), 'due_days' => 15,
            'brokerage' => 0, 'cartage' => 0, 'weighing_charges' => 0,
            'details' => [
                ['purchase_detail_id' => $this->lotA->id, 'sold_qty' => 5,  'wgt_per_unit' => 50, 'shortage_wgt' => 0, 'rate' => 200],
                ['purchase_detail_id' => $this->lotB->id, 'sold_qty' => 99, 'wgt_per_unit' => 50, 'shortage_wgt' => 0, 'rate' => 200],
            ],
        ]);

        try { createInvoiceViaService($this->service, $req); } catch (\Exception) {}

        $this->lotA->refresh();
        $this->lotB->refresh();
        expect((float) $this->lotA->balance_qty)->toBe(20.0)
            ->and((float) $this->lotB->balance_qty)->toBe(30.0)
            ->and(Invoice::count())->toBe(0);
    });
});

// ══════════════════════════════════════════════════════════════════
// GROUP 7 — Purchase model syncTotal
// ══════════════════════════════════════════════════════════════════

describe('Purchase — syncTotal', function () {

    it('computes aggregated totals from details', function () {
        ['user' => $user, 'branch' => $branch] = makeUserWithBranch();

        $purchase = Purchase::factory()->create([
            'branch_id'  => $branch->id,
            'created_by' => $user->id,
        ]);

        PurchaseDetail::factory()->create([
            'purchase_id'   => $purchase->id,
            'purchased_qty' => 20,
            'sold_qty'      => 10,
            'balance_qty'   => 10,
            'amount'        => 5000,
            'wgt_per_unit'  => 50,
            'expected_wgt'  => 1000,
            'shortage_wgt'  => 0,
            'received_wgt'  => 1000,
            'rate'          => 5,
        ]);

        $purchase->syncTotal();
        $purchase->refresh();

        expect((float) $purchase->total_purchased_qty)->toBe(20.0)
            ->and((float) $purchase->total_sold_qty)->toBe(10.0)
            ->and((float) $purchase->total_balance_qty)->toBe(10.0)
            ->and((float) $purchase->total_amount)->toBe(5000.0);
    });
});

<?php

use App\Http\Controllers\AccountingReports\CustomerBalanceController;
use App\Http\Controllers\AccountingReports\CustomerLedgerController;
use App\Http\Controllers\AccountingReports\DayBookController;
use App\Http\Controllers\AccountingReports\PartyBalanceController;
use App\Http\Controllers\AccountingReports\PartyLedgerController;
use App\Http\Controllers\AccountingReports\SupplierBalanceController;
use App\Http\Controllers\AccountingReports\SupplierLedgerController;
use App\Http\Controllers\Reports\LotInventoryController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\InvoiceDetailController;
use App\Http\Controllers\BranchSwitcherController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DemoRequestController;
use App\Http\Controllers\DocumentShareController;
use App\Http\Controllers\JournalEntryController;
use App\Http\Controllers\MarkaController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\PartyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\PurchaseDetailController;
use App\Http\Controllers\PurchaseTimelineController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\SuperAdminDashboardController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\UnapprovedJournalEntryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StatusController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
   return redirect()->route('login');
});

// Language / Locale switcher
Route::get('/lang/{locale}', function (string $locale) {
    $supported = ['en', 'ur'];
    if (in_array($locale, $supported)) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');

Route::get('/blank', function () {
    return view('blank');
});

Route::resource('test', TestController::class);
Route::get('/dashboard', SuperAdminDashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');



Route::view('/docs/permissions', '_docs.permissions');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/branch/switch/{branch}', [BranchSwitcherController::class, 'switch'])
        ->name('branch.switch');

    Route::post('/branch/reset', [BranchSwitcherController::class, 'reset'])
        ->name('branch.reset');

    Route::singleton('company', CompanyController::class);
    Route::resource('branches', BranchController::class);




    Route::get('parties/first-available-code', [PartyController::class, 'getFirstAvailableCode'])
    ->name('parties.first-available-code');
    Route::resource('parties', PartyController::class);
    Route::resource('cities', CityController::class);
    Route::resource('users', UserController::class);

    Route::get('journal-entries/unapproved', [UnapprovedJournalEntryController::class, 'index'])
        ->name('journal-entries.unapproved.index');
    Route::patch('journal-entries/{journalEntry}/approve', [UnapprovedJournalEntryController::class, 'approve'])
        ->name('journal-entries.approve');
    Route::patch('journal-entries/bulk-approve', [UnapprovedJournalEntryController::class, 'bulkApprove'])
        ->name('journal-entries.bulk-approve');
    Route::resource('journal-entries', JournalEntryController::class);

    Route::get('role-permissions/show', [RolePermissionController::class, 'show'])->name('role-permissions.show');
    Route::get('role-permissions/edit', [RolePermissionController::class, 'edit'])->name('role-permissions.edit');
    Route::put('role-permissions', [RolePermissionController::class, 'update'])->name('role-permissions.update');    
    
    Route::resource('media', MediaController::class);//spatie media library routes


    Route::get('accounting-reports/customer-balances',[CustomerBalanceController::class,'index'])->name('accounting-reports.customer-balances.index');
    Route::get('accounting-reports/customer-balances/pdf',[CustomerBalanceController::class,'pdf'])->name('accounting-reports.customer-balances.pdf');
    
    Route::get('accounting-reports/supplier-balances',[SupplierBalanceController::class,'index'])->name('accounting-reports.supplier-balances.index');
    Route::get('accounting-reports/supplier-balances/pdf',[SupplierBalanceController::class,'pdf'])->name('accounting-reports.supplier-balances.pdf');

    Route::get('accounting-reports/party-balances',[PartyBalanceController::class,'index'])->name('accounting-reports.party-balances.index');
    Route::get('accounting-reports/party-balances/pdf',[PartyBalanceController::class,'pdf'])->name('accounting-reports.party-balances.pdf');
    
    Route::get('accounting-reports/supplier-ledger',[SupplierLedgerController::class,'index'])->name('accounting-reports.supplier-ledger.index');
    Route::get('accounting-reports/supplier-ledger/pdf',[SupplierLedgerController::class,'pdf'])->name('accounting-reports.supplier-ledger.pdf');

    Route::get('accounting-reports/party-ledger',[PartyLedgerController::class,'index'])->name('accounting-reports.party-ledger.index');
    Route::get('accounting-reports/party-ledger/pdf',[PartyLedgerController::class,'pdf'])->name('accounting-reports.party-ledger.pdf');

    Route::get('accounting-reports/customer-ledger',[CustomerLedgerController::class,'index'])->name('accounting-reports.customer-ledger.index');
    Route::get('accounting-reports/customer-ledger/pdf',[CustomerLedgerController::class,'pdf'])->name('accounting-reports.customer-ledger.pdf');
    
    Route::get('accounting-reports/day-book',[DayBookController::class,'index'])->name('accounting-reports.day-book.index');
    Route::get('accounting-reports/day-book/pdf',[DayBookController::class,'pdf'])->name('accounting-reports.day-book.pdf');



    //-----------------------------------------------
    //Inventroy

    Route::resource('statuses', StatusController::class);
    Route::resource('markas', MarkaController::class);
    Route::resource('purchases', PurchaseController::class);
    Route::resource('purchase-details', PurchaseDetailController::class);
    Route::resource('purchase-timelines', PurchaseTimelineController::class);

    Route::resource('invoices', InvoiceController::class);
    Route::resource('invoice-details', InvoiceDetailController::class);

    // Reports
    Route::get('reports/lot-inventory', LotInventoryController::class)->name('reports.lot-inventory');
    















});
Route::get('party-ledger/download-via-link',[PartyLedgerController::class, 'downloadVialink'])
->middleware('signed')
->name('party-ledger.download-via-link');

Route::get(
    '/create-mobile-link',
    [DocumentShareController::class, 'generate']
);

Route::get(
    '/mobile/{token}',
    [DocumentShareController::class, 'show']
);


// Route::get('make-module', [ArtisanController::class , 'generateMoudle']);

require __DIR__.'/auth.php';

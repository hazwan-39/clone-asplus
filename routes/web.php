<?php

use App\Http\Controllers\Admin\AccountCategoryController;
use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\AccountDefaultController;
use App\Http\Controllers\Admin\AccountTransferController;
use App\Http\Controllers\Admin\AccountTypeController;
use App\Http\Controllers\Admin\AssetController;
use App\Http\Controllers\Admin\AssetDepreciationController;
use App\Http\Controllers\Admin\AssetTypeController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\BankAccountController;
use App\Http\Controllers\Admin\BankTransactionController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\CompanyUserController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\InvoiceItemController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\JournalEntryController;
use App\Http\Controllers\Admin\JournalEntryItemController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\PaymentTermController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\PurchaseOrderController;
use App\Http\Controllers\Admin\PurchaseOrderItemController;
use App\Http\Controllers\Admin\PurchasePaymentController;
use App\Http\Controllers\Admin\QuotationController;
use App\Http\Controllers\Admin\QuotationItemController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\Admin\SystemTypeController;
use App\Http\Controllers\Admin\TaxController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\UserAlertController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\UserProfileController;
use App\Http\Controllers\Auth\UserTeamController;
use App\Http\Controllers\PaymentCallback\BillplzController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\User\HomeController as UserHomeController;
use App\Http\Controllers\User\CompanyController as UserCompanyController;
use App\Http\Controllers\User\ContactController as UserContactController;
use App\Http\Controllers\User\AccountController as  UserAccountController;
use App\Http\Controllers\User\OpeningBalanceController as UserOpeningBalanceController;
use App\Http\Controllers\User\JournalEntryController as UserJournalEntryController;
use App\Http\Controllers\User\JournalEntryItemController as UserJournalEntryItemController;
use App\Http\Controllers\User\TransactionController as UserTransactionController;
use App\Http\Controllers\User\BankAccountController as UserBankAccountController;
use App\Http\Controllers\User\PackageController as UserPackagePlanController;
use App\Http\Controllers\User\SubscriptionConroller as UserSubscriptionController;
use App\Http\Controllers\User\QuotationController as UserQuotationController;
use App\Http\Controllers\User\InvoiceController as UserInvoiceController;
use App\Http\Controllers\User\ReceiptController as UserReceiptController;
use App\Http\Controllers\User\ItemController as UserItemController;
use App\Http\Controllers\User\MemberTeamController;
use App\Http\Controllers\User\PurchaseOrderController as UserPurchaseOrderController;
use App\Http\Controllers\User\PurchaseBillController as UserPurchaseBillController;
use App\Http\Controllers\User\ReportingController;
use App\Models\Company;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

//Route::redirect('/', '/login');

Auth::routes();

//Billplz callback
Route::get('akaunsimple/billplz-result', [BillplzController::class, 'billplzRedirect']);
Route::post('akaunsimple/billplz-callback', [BillplzController::class, 'billplzCallback']);

// Route::get('terima-kasih/{order_ref}', 'Mobile\DonationsController@viewResult')->name('sumbang.viewresult');

// Route::view('testing-result', 'emails.subscription-invoice');

// Route::get('testing-result', function () {
//     // Retrieve the subscription data here (replace this with your actual logic)
//     $subscription = Subscription::find(53); // Example: Find subscription by ID

//     // Pass subscription data to the view
//     return view('emails.subscription-invoice', ['subscription' => $subscription]);
// });

Route::get('testing-result', function () {
    // Retrieve the subscription data here (replace this with your actual logic)
    $user = User::find(55); // Example: Find subscription by ID
    $subscription = Subscription::find(53);

    // Pass subscription data to the view
    // return view('emails.welcome-team-member', ['user' => $user]);

    return view('emails.expiry-reminder', ['user' => $user, 'subscription' => $subscription]);
});

// view result after payment
Route::get('subscription-{order_ref}', [UserPackagePlanController::class, 'viewResult'])->name('subscription.viewresult');

// view receipt payment invoice for user
Route::get('receipt-payment/{company_name}-{random_number}', [UserInvoiceController::class, 'viewReceipt'])->name('invoice-company.viewReceiptPayment');

// view invoice for user
Route::get('invoice/{company_name}-{random_number}', [UserInvoiceController::class, 'viewInvoice'])->name('invoice-company.viewInvoice');

// view quotation for user
Route::get('quotation/{company_name}-{random_number}', [UserQuotationController::class, 'viewQuotation'])->name('invoice-company.viewQuotation');

// view receipt for user
Route::get('receipt/{company_name}-{random_number}', [UserReceiptController::class, 'viewReceipt'])->name('invoice-company.viewReceipt');

// view purchase order for user
Route::get('purchase-order/{company_name}-{random_number}', [UserPurchaseOrderController::class, 'viewPurchaseOrder'])->name('invoice-company.viewPurchaseOrder');

// view purchase bill for user
Route::get('purchase-bill/{company_name}-{random_number}', [UserPurchaseBillController::class, 'viewPurchaseBill'])->name('invoice-company.viewPurchaseBill');

// view receipt payment invoice for user
Route::get('purchase-payment/{company_name}-{random_number}', [UserPurchaseBillController::class, 'viewReceipt'])->name('invoice-company.viewReceiptPurchasePayment');

Route::group(['middleware' => ['auth']], function () {
    Route::group(['as' => 'user.'], function () {
        Route::get('/', [UserHomeController::class, 'index'])->name('home');

        // Company
        Route::get('prefix/{id}', [UserCompanyController::class, 'editPrefix'])->name('companies.edit-prefix');
        Route::resource('companies', UserCompanyController::class, ['except' => ['store', 'update', 'destroy']]);

        // Contact
        Route::group(['prefix' => 'contact', 'as' => 'contact.'], function () {
            // Money In & Out
            Route::get('type-{type}', [UserContactController::class, 'index'])->name('contacts.type');
            Route::get('create/type-{type}', [UserContactController::class, 'create'])->name('contacts.create');
            Route::get('edit/{id}/type-{type}', [UserContactController::class, 'edit'])->name('contacts.edit');
        });

        // Accounting
        Route::group(['prefix' => 'accounting', 'as' => 'accounting.'], function () {
            // Account - chart of acc
            Route::resource('accounts', UserAccountController::class, ['except' => ['store', 'update', 'destroy']]);

            // Journal Entry
            Route::post('journal-entries/media', [UserJournalEntryController::class, 'storeMedia'])->name('journal-entries.storeMedia');
            Route::resource('journal-entries', UserJournalEntryController::class, ['except' => ['store', 'update', 'destroy']]);

            // Opening Balance
            Route::resource('opening-balance', UserOpeningBalanceController::class, ['except' => ['store', 'update', 'destroy']]);

            // Opening Balance - invoice
            Route::get('opening-balance/invoice/{journal_item_id}', [UserOpeningBalanceController::class, 'invoice'])->name('opening-balance.invoice');
            Route::get('opening-balance/bill/{journal_item_id}', [UserOpeningBalanceController::class, 'bill'])->name('opening-balance.bill');
            Route::get('opening-balance/complete', [UserOpeningBalanceController::class, 'show'])->name('opening-balance.complete');
        });

        // Transaction
        Route::group(['prefix' => 'transaction', 'as' => 'transaction.'], function () {
            // Money In & Out
            Route::get('type-{type}', [UserTransactionController::class, 'index'])->name('transactions.type');
            Route::get('create/type-{type}', [UserTransactionController::class, 'create'])->name('transactions.create');
            Route::get('edit/{id}/type-{type}', [UserTransactionController::class, 'edit'])->name('transactions.edit');
        });

        // Bank Account
        Route::resource('bank-accounts', UserBankAccountController::class, ['except' => ['store', 'update', 'destroy']]);

        // Subscription
        Route::resource('subscription', UserSubscriptionController::class, ['except' => ['store', 'update', 'destroy']]);

        // Package Plan
        Route::get('package-plan', [UserPackagePlanController::class, 'index'])->name('package-plan.index');

        // Sales
        Route::group(['prefix' => 'sales', 'as' => 'sales.'], function () {
             // Receipt
            Route::resource('receipts', UserReceiptController::class, ['except' => ['store', 'update', 'destroy']]);

            // Quotation
            Route::resource('quotations', UserQuotationController::class, ['except' => ['store', 'update', 'destroy']]);

            // Quotation pdf
            Route::get('quotations-pdf/{id}', [UserQuotationController::class, 'pdf'])->name('quotation-pdf');

            // Invoices
            // Route::resource('invoices', UserInvoiceController::class, ['except' => ['store', 'update', 'destroy']]);
            Route::get('invoices-{status}', [UserInvoiceController::class, 'index'])->name('invoices.index');
            Route::resource('invoices', UserInvoiceController::class, ['except' => ['index','store', 'update', 'destroy']]);
            // Route::get('invoices/type-{type}', [UserInvoiceController::class, 'create'])->name('invoices.create');
            // Route::get('edit/{id}/type-{type}', [UserInvoiceController::class, 'edit'])->name('invoices.edit');

            // Item
            Route::resource('items', UserItemController::class, ['except' => ['store', 'update', 'destroy']]);
        });

        // Purchase
        Route::group(['prefix' => 'purchases', 'as' => 'purchases.'], function () {
            // Purchase Orders
            Route::resource('purchase-orders', UserPurchaseOrderController::class, ['except' => ['store', 'update', 'destroy']]);

            // Bill
            Route::resource('purchase-bills', UserPurchaseBillController::class, ['except' => ['store', 'update', 'destroy']]);
        });

        Route::resource('teams', MemberTeamController::class, ['except' => ['store', 'update', 'destroy']]);

        // Reporting
        Route::group(['prefix' => 'reports', 'as' => 'report.'], function () {
            // Reporting Account
            Route::get('/', [ReportingController::class, 'index'])->name('index');

            // General ledger
            Route::get('general-ledger', [ReportingController::class, 'generalLedger'])->name('general-ledger');

            // Balance sheet
            Route::get('balance-sheet', [ReportingController::class, 'balanceSheet'])->name('balance-sheet');

            // Income statement
            Route::get('income-statement', [ReportingController::class, 'incomeStatement'])->name('income-statement');

            // Trial balance
            Route::get('trial-balance', [ReportingController::class, 'trialBalance'])->name('trial-balance');

            // Cashflow
            Route::get('cash-flow', [ReportingController::class, 'cashFlow'])->name('cashflow');
        });
    });

    Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth','block.admin.access']], function () {
        Route::get('/', [HomeController::class, 'index'])->name('home');
    });
});

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {
    // Route::get('/', [HomeController::class, 'index'])->name('home');

    // Permissions
    Route::resource('permissions', PermissionController::class, ['except' => ['store', 'update', 'destroy']]);

    // Roles
    Route::resource('roles', RoleController::class, ['except' => ['store', 'update', 'destroy']]);

    // Users
    Route::post('users/media', [UserController::class, 'storeMedia'])->name('users.storeMedia');
    Route::resource('users', UserController::class, ['except' => ['store', 'update', 'destroy']]);

    // Team
    Route::resource('teams', TeamController::class, ['except' => ['store', 'update', 'destroy']]);

    // Audit Logs
    Route::resource('audit-logs', AuditLogController::class, ['except' => ['store', 'update', 'destroy', 'create', 'edit']]);

    // User Alert
    Route::get('user-alerts/seen', [UserAlertController::class, 'seen'])->name('user-alerts.seen');
    Route::resource('user-alerts', UserAlertController::class, ['except' => ['store', 'update', 'destroy']]);

    // Company
    Route::post('companies/media', [CompanyController::class, 'storeMedia'])->name('companies.storeMedia');
    Route::resource('companies', CompanyController::class, ['except' => ['store', 'update', 'destroy']]);

    // Contact
    Route::resource('contacts', ContactController::class, ['except' => ['store', 'update', 'destroy']]);

    // Account Type
    Route::resource('account-types', AccountTypeController::class, ['except' => ['store', 'update', 'destroy']]);

    // Account Category
    Route::resource('account-categories', AccountCategoryController::class, ['except' => ['store', 'update', 'destroy']]);

    // Account Default
    Route::resource('account-defaults', AccountDefaultController::class, ['except' => ['store', 'update', 'destroy']]);

    // Account
    Route::resource('accounts', AccountController::class, ['except' => ['store', 'update', 'destroy']]);

    // Company User
    Route::resource('company-users', CompanyUserController::class, ['except' => ['store', 'update', 'destroy']]);

    // Journal Entry
    Route::post('journal-entries/media', [JournalEntryController::class, 'storeMedia'])->name('journal-entries.storeMedia');
    Route::resource('journal-entries', JournalEntryController::class, ['except' => ['store', 'update', 'destroy']]);

    // Journal Entry Item
    Route::resource('journal-entry-items', JournalEntryItemController::class, ['except' => ['store', 'update', 'destroy']]);

    // Transaction
    Route::post('transactions/media', [TransactionController::class, 'storeMedia'])->name('transactions.storeMedia');
    Route::resource('transactions', TransactionController::class, ['except' => ['store', 'update', 'destroy']]);

    // Tax
    Route::resource('taxes', TaxController::class, ['except' => ['store', 'update', 'destroy']]);

    // Item
    Route::resource('items', ItemController::class, ['except' => ['store', 'update', 'destroy']]);

    // Payment Term
    Route::resource('payment-terms', PaymentTermController::class, ['except' => ['store', 'update', 'destroy']]);

    // Invoice
    Route::post('invoices/media', [InvoiceController::class, 'storeMedia'])->name('invoices.storeMedia');
    Route::resource('invoices', InvoiceController::class, ['except' => ['store', 'update', 'destroy']]);

    // Invoice Item
    Route::resource('invoice-items', InvoiceItemController::class, ['except' => ['store', 'update', 'destroy']]);

    // Payment
    Route::post('payments/media', [PaymentController::class, 'storeMedia'])->name('payments.storeMedia');
    Route::resource('payments', PaymentController::class, ['except' => ['store', 'update', 'destroy']]);

    // Quotation
    Route::post('quotations/media', [QuotationController::class, 'storeMedia'])->name('quotations.storeMedia');
    Route::resource('quotations', QuotationController::class, ['except' => ['store', 'update', 'destroy']]);

    // Quotation Item
    Route::resource('quotation-items', QuotationItemController::class, ['except' => ['store', 'update', 'destroy']]);

    // Bank Account
    Route::resource('bank-accounts', BankAccountController::class, ['except' => ['store', 'update', 'destroy']]);

    // Bank Transaction
    Route::resource('bank-transactions', BankTransactionController::class, ['except' => ['store', 'update', 'destroy']]);

    // Account Transfer
    Route::resource('account-transfers', AccountTransferController::class, ['except' => ['store', 'update', 'destroy']]);

    // Package
    Route::resource('packages', PackageController::class, ['except' => ['store', 'update', 'destroy']]);

    // Subscription
    Route::resource('subscriptions', SubscriptionController::class, ['except' => ['store', 'update', 'destroy']]);

    // Purchase Orders
    Route::resource('purchase-orders', PurchaseOrderController::class, ['except' => ['store', 'update', 'destroy']]);

    // Purchase Order Item
    Route::resource('purchase-order-items', PurchaseOrderItemController::class, ['except' => ['store', 'update', 'destroy']]);

    // Purchase Payment
    Route::resource('purchase-payments', PurchasePaymentController::class, ['except' => ['store', 'update', 'destroy']]);

    // System Type
    Route::resource('system-types', SystemTypeController::class, ['except' => ['store', 'update', 'destroy']]);

    // Asset Type
    Route::resource('asset-types', AssetTypeController::class, ['except' => ['store', 'update', 'destroy']]);

    // Asset
    Route::resource('assets', AssetController::class, ['except' => ['store', 'update', 'destroy']]);

    // Asset Depreciation
    Route::resource('asset-depreciations', AssetDepreciationController::class, ['except' => ['store', 'update', 'destroy']]);
});

Route::group(['prefix' => 'profile', 'as' => 'profile.', 'middleware' => ['auth']], function () {
    if (file_exists(app_path('Http/Controllers/Auth/UserProfileController.php'))) {
        Route::get('/', [UserProfileController::class, 'show'])->name('show');
    }
});

Route::group(['prefix' => 'team', 'as' => 'team.', 'middleware' => ['auth']], function () {
    if (file_exists(app_path('Http/Controllers/Auth/UserTeamController.php'))) {
        Route::get('/', [UserTeamController::class, 'show'])->name('show');
        Route::get('{team}/accept', [UserTeamController::class, 'accept'])->middleware('signed')->name('accept');
    }
});
<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentRequirementController;
use App\Http\Controllers\FlightController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\ServiceComponentController;
use App\Http\Controllers\ServiceTypeController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\VisaApplicationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});


Route::middleware(['auth', 'verified'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | Service Type Management
    |--------------------------------------------------------------------------
    */

    Route::get('/service-types/create', [ServiceTypeController::class, 'create'])
        ->name('service-types.create');

    Route::post('/service-types', [ServiceTypeController::class, 'store'])
        ->name('service-types.store');

    Route::get('/service-types/{serviceType}/edit', [ServiceTypeController::class, 'edit'])
        ->name('service-types.edit');

    Route::put('/service-types/{serviceType}', [ServiceTypeController::class, 'update'])
        ->name('service-types.update');

    Route::delete('/service-types/{serviceType}', [ServiceTypeController::class, 'destroy'])
        ->name('service-types.destroy');


    /*
    |--------------------------------------------------------------------------
    | Service Components
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/service-types/{serviceType}/components',
        [ServiceComponentController::class, 'index']
    )->name('service-components.index');

    Route::post(
        '/service-types/{serviceType}/components',
        [ServiceComponentController::class, 'store']
    )->name('service-components.store');

    Route::put(
        '/service-types/{serviceType}/components/{component}',
        [ServiceComponentController::class, 'update']
    )->name('service-components.update');

    Route::delete(
        '/service-types/{serviceType}/components/{component}',
        [ServiceComponentController::class, 'destroy']
    )->name('service-components.destroy');


    /*
    |--------------------------------------------------------------------------
    | Chart of Accounts Module
    |--------------------------------------------------------------------------
    */

    Route::get('/accounts', [AccountController::class, 'index'])
        ->name('accounts.index');

    Route::post('/accounts/categories', [AccountController::class, 'storeCategory'])
        ->name('accounts.categories.store');

    Route::post('/accounts', [AccountController::class, 'store'])
        ->name('accounts.store');

    Route::put('/accounts/{account}', [AccountController::class, 'update'])
        ->name('accounts.update');

    Route::delete('/accounts/{account}', [AccountController::class, 'destroy'])
        ->name('accounts.destroy');

    Route::patch('/accounts/{account}/deactivate', [AccountController::class, 'deactivate'])
        ->name('accounts.deactivate');

    Route::get('/accounts/{account}/ledger', [AccountController::class, 'ledger'])
        ->name('accounts.ledger');


    /*
    |--------------------------------------------------------------------------
    | Quotations & Bookings Module
    |--------------------------------------------------------------------------
    */

    Route::get('/quotations', [QuotationController::class, 'index'])
        ->name('quotations.index');

    Route::get('/quotations/create', [QuotationController::class, 'create'])
        ->name('quotations.create');

    Route::get('/quotations/requirement', [QuotationController::class, 'requirement'])
        ->name('quotations.requirement');

    Route::post('/quotations', [QuotationController::class, 'store'])
        ->name('quotations.store');

    Route::get('/quotations/{quotation}', [QuotationController::class, 'show'])
        ->name('quotations.show');

    Route::get('/quotations/{quotation}/edit', [QuotationController::class, 'edit'])
        ->name('quotations.edit');

    Route::put('/quotations/{quotation}', [QuotationController::class, 'update'])
        ->name('quotations.update');

    Route::delete('/quotations/{quotation}', [QuotationController::class, 'destroy'])
        ->name('quotations.destroy');

    Route::patch('/quotations/{quotation}/status', [QuotationController::class, 'updateStatus'])
        ->name('quotations.status');

    Route::patch('/quotations/{quotation}/convert', [QuotationController::class, 'convertToBooking'])
        ->name('quotations.convert');


    /*
    |--------------------------------------------------------------------------
    | Invoices Module
    |--------------------------------------------------------------------------
    |
    | IMPORTANT:
    | invoices/create MUST come before invoices/{invoice}
    | otherwise "create" can be treated as an invoice ID.
    |
    */

    Route::get('/invoices/create', [InvoiceController::class, 'create'])
        ->name('invoices.create');

    Route::get('/invoices/{invoice}/print', [InvoiceController::class, 'print'])
        ->name('invoices.print');

    Route::resource('invoices', InvoiceController::class)
        ->except(['create']);


    /*
    |--------------------------------------------------------------------------
    | Services Module
    |--------------------------------------------------------------------------
    */

    Route::get('/services', [ServicesController::class, 'index'])
        ->name('services.index');

    Route::get('/services/type/{serviceType}', [ServicesController::class, 'serviceTypeShow'])
        ->name('services.type');

    Route::get('/services/create', [ServicesController::class, 'create'])
        ->name('services.create');

    Route::post('/services', [ServicesController::class, 'store'])
        ->name('services.store');

    Route::get('/services/{service}', [ServicesController::class, 'show'])
        ->name('services.show');

    Route::get('/services/{service}/edit', [ServicesController::class, 'edit'])
        ->name('services.edit');

    Route::patch('/services/{service}', [ServicesController::class, 'update'])
        ->name('services.update');

    Route::delete('/services/{service}', [ServicesController::class, 'destroy'])
        ->name('services.destroy');


    /*
    |--------------------------------------------------------------------------
    | Leads Module
    |--------------------------------------------------------------------------
    */

    Route::get('/leads', [LeadController::class, 'index'])
        ->name('leads.index');

    Route::get('/leads/create', [LeadController::class, 'create'])
        ->name('leads.create');

    Route::post('/leads', [LeadController::class, 'store'])
        ->name('leads.store');

    Route::get('/leads/{lead}', [LeadController::class, 'show'])
        ->name('leads.show');

    Route::get('/leads/{lead}/edit', [LeadController::class, 'edit'])
        ->name('leads.edit');

    Route::patch('/leads/{lead}', [LeadController::class, 'update'])
        ->name('leads.update');

    Route::delete('/leads/{lead}', [LeadController::class, 'destroy'])
        ->name('leads.destroy');

    Route::patch('/leads/{lead}/status', [LeadController::class, 'updateStatus'])
        ->name('leads.status');

    Route::patch('/leads/{lead}/assign', [LeadController::class, 'assignAgent'])
        ->name('leads.assign');

    Route::post('/leads/{lead}/follow-ups', [LeadController::class, 'storeFollowUp'])
        ->name('leads.follow-ups.store');

    Route::patch('/follow-ups/{followUp}/complete', [LeadController::class, 'completeFollowUp'])
        ->name('follow-ups.complete');

    Route::post('/leads/{lead}/convert', [LeadController::class, 'convertToCustomer'])
        ->name('leads.convert');


    /*
    |--------------------------------------------------------------------------
    | Customers Module
    |--------------------------------------------------------------------------
    */

    Route::get('/customers', [CustomerController::class, 'index'])
        ->name('customers.index');

    Route::get('/customers/create', [CustomerController::class, 'create'])
        ->name('customers.create');

    Route::post('/customers', [CustomerController::class, 'store'])
        ->name('customers.store');

    Route::post('/customers/quick-store', [CustomerController::class, 'quickStore'])
        ->name('customers.quick-store');

    Route::get('/customers/{customer}/services', [CustomerController::class, 'services'])
        ->name('customers.services');

    Route::get('/customers/{customer}', [CustomerController::class, 'show'])
        ->name('customers.show');

    Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])
        ->name('customers.edit');

    Route::patch('/customers/{customer}', [CustomerController::class, 'update'])
        ->name('customers.update');

    Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])
        ->name('customers.destroy');

    Route::post('/customers/{customer}/follow-ups', [CustomerController::class, 'storeFollowUp'])
        ->name('customers.follow-ups.store');

    Route::patch('/customer-follow-ups/{followUp}/complete', [CustomerController::class, 'completeFollowUp'])
        ->name('customer-follow-ups.complete');


    /*
    |--------------------------------------------------------------------------
    | Visa Management Module
    |--------------------------------------------------------------------------
    */

    Route::resource('visa-applications', VisaApplicationController::class)
        ->names('visa');


    /*
    |--------------------------------------------------------------------------
    | Flight Management Module
    |--------------------------------------------------------------------------
    */

    Route::resource('flights', FlightController::class);


    /*
    |--------------------------------------------------------------------------
    | Hotel Management Module
    |--------------------------------------------------------------------------
    */

    Route::resource('hotels', HotelController::class);


    /*
    |--------------------------------------------------------------------------
    | Payment Methods
    |--------------------------------------------------------------------------
    */

    Route::get('/payments', [PaymentMethodController::class, 'index'])
        ->name('payments.index');
    Route::post('/payment-methods', [PaymentMethodController::class, 'store'])
        ->name('payment-methods.store');
    Route::put('/payment-methods/{paymentMethod}', [PaymentMethodController::class, 'update'])
        ->name('payment-methods.update');
    Route::patch('/payment-methods/{paymentMethod}/toggle', [PaymentMethodController::class, 'toggleStatus'])
        ->name('payment-methods.toggle');
    Route::delete('/payment-methods/{paymentMethod}', [PaymentMethodController::class, 'destroy'])
        ->name('payment-methods.destroy');


    /*
    |--------------------------------------------------------------------------
    | Document Checklist & Requirements
    |--------------------------------------------------------------------------
    */

    Route::get('/documents', [DocumentRequirementController::class, 'index'])
        ->name('documents.index');
    Route::post('/document-requirements', [DocumentRequirementController::class, 'store'])
        ->name('document-requirements.store');
    Route::put('/document-requirements/{documentRequirement}', [DocumentRequirementController::class, 'update'])
        ->name('document-requirements.update');
    Route::get('/document-requirements/{documentRequirement}/download', [DocumentRequirementController::class, 'download'])
        ->name('document-requirements.download');
    Route::patch('/document-requirements/{documentRequirement}/toggle', [DocumentRequirementController::class, 'toggleStatus'])
        ->name('document-requirements.toggle');
    Route::delete('/document-requirements/{documentRequirement}', [DocumentRequirementController::class, 'destroy'])
        ->name('document-requirements.destroy');


    /*
    |--------------------------------------------------------------------------
    | Placeholder Pages
    |--------------------------------------------------------------------------
    */

    foreach ([
        'bookings',
        'follow-ups',
        'reports',
        'settings'
    ] as $page) {

        Route::get('/' . $page, [PageController::class, 'show'])
            ->defaults('page', $page)
            ->name($page . '.index');
    }


    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


require __DIR__ . '/auth.php';


/*
|--------------------------------------------------------------------------
| Packages Module
|--------------------------------------------------------------------------
*/

Route::get('/service-types/{serviceType}/packages', [PackageController::class, 'index'])
    ->name('packages.index');

Route::get('/service-types/{serviceType}/packages/create', [PackageController::class, 'create'])
    ->name('packages.create');

Route::post('/service-types/{serviceType}/packages', [PackageController::class, 'store'])
    ->name('packages.store');

Route::get('/service-types/{serviceType}/packages/{package}', [PackageController::class, 'show'])
    ->name('packages.show');

Route::get('/service-types/{serviceType}/packages/{package}/print', [PackageController::class, 'print'])
    ->name('packages.print');
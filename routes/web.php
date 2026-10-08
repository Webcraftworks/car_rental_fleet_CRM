<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\RentalPaymentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\WebsiteCookieConsentController;
use App\Http\Controllers\WebsiteLeadController;

Route::get('/', [WebsiteController::class, 'index'])->name('website.home');
Route::get('/cars', [WebsiteController::class, 'cars'])->name('website.cars');
Route::get('/about-us', [WebsiteController::class, 'about'])->name('website.about');
Route::get('/terms-and-conditions', [WebsiteController::class, 'terms'])->name('website.terms');
Route::get('/privacy-policy', [WebsiteController::class, 'privacy'])->name('website.privacy');
Route::post('/website/cookie-consents', [WebsiteCookieConsentController::class, 'store'])
    ->middleware('throttle:30,1')
    ->name('website.cookie-consents.store');
Route::post('/website/leads', [WebsiteLeadController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('website.leads.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
        ->name('password.request');

    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
        ->name('password.email');
});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/all', [NotificationController::class, 'page'])->name('notifications.page');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'read'])->name('notifications.read');
    Route::patch('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
    Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
    Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
    Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');
    Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::get('/settings/website-cookie-consents', [WebsiteCookieConsentController::class, 'index'])
        ->name('settings.cookie-consents');
    Route::get('/website-leads', [WebsiteLeadController::class, 'index'])
        ->name('website-leads.index');

    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/dashboard/analytics', [\App\Http\Controllers\DashboardController::class, 'analytics'])
        ->name('dashboard.analytics');

        /*
    |--------------------------------------------------------------------------
    | Users
    |--------------------------------------------------------------------------
    */

    Route::get('/users', [UserController::class, 'index'])
        ->name('users.index');

    Route::get('/users/list', [UserController::class, 'list'])
        ->name('users.list');

    Route::get('/users/create', [UserController::class, 'create'])
        ->name('users.create');

    Route::post('/users', [UserController::class, 'store'])
        ->name('users.store');

    Route::get('/users/{user}/edit', [UserController::class, 'edit'])
        ->name('users.edit');

    Route::put('/users/{user}', [UserController::class, 'update'])
        ->name('users.update');

    Route::delete('/users/{user}', [UserController::class, 'destroy'])
        ->name('users.destroy');

    Route::patch('/users/{user}/status', [UserController::class, 'status'])
        ->name('users.status');

    /*
    |--------------------------------------------------------------------------
    | Customers
    |--------------------------------------------------------------------------
    */

    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/list', [CustomerController::class, 'list'])->name('customers.list');
    Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
    Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
    Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
    Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
    Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');
    Route::patch('/customers/{customer}/status', [CustomerController::class, 'status'])->name('customers.status');
    Route::get('/customers/{customer}/documents/{customerDocument}', [CustomerController::class, 'showDocument'])->name('customers.documents.show');
    Route::get('/customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');

    /*
    |--------------------------------------------------------------------------
    | Rentals / Bookings
    |--------------------------------------------------------------------------
    */

    Route::get('/rentals', [RentalController::class, 'index'])->name('rentals.index');
    Route::get('/rentals/list', [RentalController::class, 'list'])->name('rentals.list');
    Route::get('/rentals/create', [RentalController::class, 'create'])->name('rentals.create');
    Route::get('/rentals/available-vehicles', [RentalController::class, 'availableVehicles'])->name('rentals.available-vehicles');
    Route::get('/rentals/vehicle-booked-dates', [RentalController::class, 'vehicleBookedDates'])->name('rentals.vehicle-booked-dates');
    Route::post('/rentals', [RentalController::class, 'store'])->name('rentals.store');
    Route::get('/rentals/{rental}/edit', [RentalController::class, 'edit'])->name('rentals.edit');
    Route::get('/rentals/{rental}/invoice', [\App\Http\Controllers\InvoiceController::class, 'show'])->name('rentals.invoice');
    Route::get('/rentals/{rental}/terms-document', [RentalController::class, 'showTermsDocument'])->name('rentals.terms-document');
    Route::put('/rentals/{rental}', [RentalController::class, 'update'])->name('rentals.update');
    Route::post('/rentals/{rental}/inspections/{phase}', [RentalController::class, 'recordInspection'])->whereIn('phase', ['pickup', 'return'])->name('rentals.inspections.store');
    Route::post('/rentals/{rental}/payments', [RentalPaymentController::class, 'store'])->name('rentals.payments.store');
    Route::get('/rentals/{rental}/inspection-photos/{inspectionPhoto}', [RentalController::class, 'showInspectionPhoto'])->name('rentals.inspection-photos.show');
    Route::delete('/rentals/{rental}/inspection-photos/{inspectionPhoto}', [RentalController::class, 'destroyInspectionPhoto'])->name('rentals.inspection-photos.destroy');
    Route::delete('/rentals/{rental}', [RentalController::class, 'destroy'])->name('rentals.destroy');
    Route::get('/rentals/{rental}', [RentalController::class, 'show'])->name('rentals.show');

    Route::get('/rate-list', [VehicleController::class, 'rateList'])->name('rate-list.index');

    /*
    |--------------------------------------------------------------------------
    | Vehicles
    |--------------------------------------------------------------------------
    */

    Route::get('/vehicles', [VehicleController::class, 'index'])
        ->name('vehicles.index');

    Route::get('/vehicles/list', [VehicleController::class, 'list'])
        ->name('vehicles.list');

    Route::get('/vehicles/create', [VehicleController::class, 'create'])
        ->name('vehicles.create');

    Route::post('/vehicles', [VehicleController::class, 'store'])
        ->name('vehicles.store');

    Route::get('/vehicles/{vehicle}/edit', [VehicleController::class, 'edit'])
        ->name('vehicles.edit');

    Route::put('/vehicles/{vehicle}', [VehicleController::class, 'update'])
        ->name('vehicles.update');

    Route::delete('/vehicles/{vehicle}', [VehicleController::class, 'destroy'])
        ->name('vehicles.destroy');

    Route::patch('/vehicles/{vehicle}/status', [VehicleController::class, 'status'])
        ->name('vehicles.status');

    Route::get('/vehicles/{vehicle}/documents/{vehicleDocument}', [VehicleController::class, 'showDocument'])
        ->name('vehicles.documents.show');
    Route::get('/vehicles/{vehicle}/maintenance/{maintenance}/document', [VehicleController::class, 'showMaintenanceDocument'])
        ->name('vehicles.maintenance.document');
    Route::post('/vehicles/{vehicle}/maintenance', [VehicleController::class, 'storeMaintenance'])
        ->name('vehicles.maintenance.store');
    Route::put('/vehicles/{vehicle}/maintenance/{maintenance}', [VehicleController::class, 'updateMaintenance'])
        ->name('vehicles.maintenance.update');
    Route::delete('/vehicles/{vehicle}/maintenance/{maintenance}', [VehicleController::class, 'destroyMaintenance'])
        ->name('vehicles.maintenance.destroy');

    Route::get('/vehicles/{vehicle}', [VehicleController::class, 'show'])
        ->name('vehicles.show');

    /*
    |--------------------------------------------------------------------------
    | Agreements
    |--------------------------------------------------------------------------
    */

    Route::get('/agreements', [\App\Http\Controllers\AgreementController::class, 'index'])
        ->name('agreements.index');

    Route::get('/agreement-bills', [\App\Http\Controllers\AgreementBillController::class, 'index'])
        ->name('agreement-bills.index');

    Route::get('/agreement-bills/{agreement}', [\App\Http\Controllers\AgreementBillController::class, 'show'])
        ->name('agreement-bills.show');

    Route::get('/agreements/list', [\App\Http\Controllers\AgreementController::class, 'list'])
        ->name('agreements.list');

    Route::get('/agreements/create', [\App\Http\Controllers\AgreementController::class, 'create'])
        ->name('agreements.create');

    Route::get('/agreements/{agreement}', [\App\Http\Controllers\AgreementController::class, 'show'])
        ->name('agreements.show');

    Route::get('/agreements/{agreement}/document', [\App\Http\Controllers\AgreementDocumentController::class, 'showLegacy'])
        ->name('agreements.document');

    Route::get('/agreements/{agreement}/documents/{document}', [\App\Http\Controllers\AgreementDocumentController::class, 'show'])
        ->name('agreements.documents.show');

    Route::get('/storage/agreements/{agreement}/{filename}', [\App\Http\Controllers\AgreementDocumentController::class, 'showStoragePath'])
        ->where('filename', '[A-Za-z0-9._-]+')
        ->name('agreements.documents.storage');

    Route::post('/agreements', [\App\Http\Controllers\AgreementController::class, 'store'])
        ->name('agreements.store');

    Route::get('/agreements/{agreement}/edit', [\App\Http\Controllers\AgreementController::class, 'edit'])
        ->name('agreements.edit');

    Route::put('/agreements/{agreement}', [\App\Http\Controllers\AgreementController::class, 'update'])
        ->name('agreements.update');

    Route::delete('/agreements/{agreement}', [\App\Http\Controllers\AgreementController::class, 'destroy'])
        ->name('agreements.destroy');

    Route::patch('/agreements/{agreement}/status', [\App\Http\Controllers\AgreementController::class, 'status'])
        ->name('agreements.status');

    Route::post('/agreements/{agreement}/payments', [\App\Http\Controllers\AgreementPaymentController::class, 'store'])
        ->name('agreements.payments.store');

    /*
    |--------------------------------------------------------------------------
    | Owners
    |--------------------------------------------------------------------------
    */

    Route::get('/owners', [\App\Http\Controllers\OwnerController::class, 'index'])
        ->name('owners.index');

    Route::get('/owners/list', [\App\Http\Controllers\OwnerController::class, 'list'])
        ->name('owners.list');

    Route::get('/owners/create', [\App\Http\Controllers\OwnerController::class, 'create'])
        ->name('owners.create');

    Route::get('/owners/{owner}', [\App\Http\Controllers\OwnerController::class, 'show'])
        ->name('owners.show');

    Route::post('/owners', [\App\Http\Controllers\OwnerController::class, 'store'])
        ->name('owners.store');

    Route::get('/owners/{owner}/edit', [\App\Http\Controllers\OwnerController::class, 'edit'])
        ->name('owners.edit');

    Route::put('/owners/{owner}', [\App\Http\Controllers\OwnerController::class, 'update'])
        ->name('owners.update');

    Route::delete('/owners/{owner}', [\App\Http\Controllers\OwnerController::class, 'destroy'])
        ->name('owners.destroy');

    Route::patch('/owners/{owner}/status', [\App\Http\Controllers\OwnerController::class, 'status'])
        ->name('owners.status');

    /*
    |--------------------------------------------------------------------------
    | Vehicle Inspections (Owner Onboarding / Offboarding)
    |--------------------------------------------------------------------------
    */

    Route::get('/vehicle-inspections', [\App\Http\Controllers\AgreementController::class, 'inspectionsIndex'])
        ->name('vehicle-inspections.index');
    Route::get('/vehicle-inspections/list', [\App\Http\Controllers\AgreementController::class, 'inspectionsList'])
        ->name('vehicle-inspections.list');
    Route::get('/vehicle-inspections/{vehicle}/{phase?}', [\App\Http\Controllers\AgreementController::class, 'showInspection'])
        ->whereIn('phase', ['onboarding', 'offboarding'])
        ->name('vehicle-inspections.show');
    Route::post('/vehicle-inspections/{vehicle}/{phase}', [\App\Http\Controllers\AgreementController::class, 'storeInspection'])
        ->whereIn('phase', ['onboarding', 'offboarding'])
        ->name('vehicle-inspections.store');
    Route::get('/vehicle-inspections/{vehicle}/photos/{inspectionPhoto}', [\App\Http\Controllers\AgreementController::class, 'showInspectionPhoto'])
        ->name('vehicle-inspections.photos.show');
    Route::delete('/vehicle-inspections/{vehicle}/photos/{inspectionPhoto}', [\App\Http\Controllers\AgreementController::class, 'destroyInspectionPhoto'])
        ->name('vehicle-inspections.photos.destroy');

});

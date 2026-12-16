<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\InflationController;
use App\Http\Controllers\OrganizationContractController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SalaryConceptController;
use App\Http\Controllers\SalaryEmployeeController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\CreditNoteController;


// Ruta raíz (página de bienvenida)
Route::get('/', function () {
    return view('welcome');
});

// Rutas de autenticación (provistas por Breeze)
require __DIR__.'/auth.php';

// Grupo de rutas protegidas por autenticación
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Organizaciones (solo lectura)
    Route::get('/organizations', [OrganizationController::class, 'index'])
        ->name('organizations.index')
        ->middleware('permission:view organizations');

    Route::get('/organizations/{organization}', [OrganizationController::class, 'show'])
        ->name('organizations.show')
        ->middleware('permission:view organizations');

    // Usuarios (ABM completo)
    Route::resource('users', UserController::class);

    // Permisos directos de usuarios (requiere permiso especial)
    Route::get('users/{user}/permissions', [UserController::class, 'editPermissions'])
        ->name('users.permissions')
        ->middleware('permission:assign permissions');

    Route::put('users/{user}/permissions', [UserController::class, 'updatePermissions'])
        ->name('users.update-permissions')
        ->middleware('permission:assign permissions');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Tickets por organizacion
    //
    Route::get('/reports/tickets-by-organization', [ReportController::class, 'ticketsByOrganization'])
        ->name('reports.tickets-by-organization')
        ->middleware('permission:view reports'); // crear permiso 'view reports'

    Route::get('/reports/tickets-by-staff', [ReportController::class, 'ticketsByStaff'])
        ->name('reports.tickets-by-staff')
        ->middleware('permission:view reports');

    // Inflation
    Route::resource('inflation', InflationController::class);

    Route::get('/inflation', [InflationController::class, 'index'])->name('inflation.index')->middleware('permission:view inflation');
    Route::get('/inflation/create', [InflationController::class, 'create'])->name('inflation.create')->middleware('permission:create inflation');
    Route::post('/inflation', [InflationController::class, 'store'])->name('inflation.store')->middleware('permission:create inflation');
    Route::get('/inflation/{inflation}/edit', [InflationController::class, 'edit'])->name('inflation.edit')->middleware('permission:edit inflation');
    Route::put('/inflation/{inflation}', [InflationController::class, 'update'])->name('inflation.update')->middleware('permission:edit inflation');
    Route::delete('/inflation/{inflation}', [InflationController::class, 'destroy'])->name('inflation.destroy')->middleware('permission:delete inflation');

    // Contracts
    Route::get('/organizations/{organization}/contracts', [OrganizationContractController::class, 'index'])
        ->name('organization-contracts.index')
        ->middleware('permission:view contracts');
    
    Route::get('/organizations/{organization}/contracts/create', [OrganizationContractController::class, 'create'])
        ->name('organization-contracts.create')
        ->middleware('permission:create contracts');
    
    Route::post('/organizations/{organization}/contracts', [OrganizationContractController::class, 'store'])
        ->name('organization-contracts.store')
        ->middleware('permission:create contracts');
    
    Route::get('/organizations/{organization}/contracts/{contract}', [OrganizationContractController::class, 'show'])
        ->name('organization-contracts.show')
        ->middleware('permission:view contracts');
    
    Route::get('/organizations/{organization}/contracts/{contract}/edit', [OrganizationContractController::class, 'edit'])
        ->name('organization-contracts.edit')
        ->middleware('permission:edit contracts');
    
    Route::put('/organizations/{organization}/contracts/{contract}', [OrganizationContractController::class, 'update'])
        ->name('organization-contracts.update')
        ->middleware('permission:edit contracts');
    
    Route::delete('/organizations/{organization}/contracts/{contract}', [OrganizationContractController::class, 'destroy'])
        ->name('organization-contracts.destroy')
        ->middleware('permission:delete contracts');
    
    // Gestión de items por mes
    Route::get('/organizations/{organization}/contracts/{contract}/month/{month}/edit', [OrganizationContractController::class, 'editMonth'])
        ->name('organization-contracts.edit-month')
        ->middleware('permission:edit contracts');
    
    Route::put('/organizations/{organization}/contracts/{contract}/month/{month}', [OrganizationContractController::class, 'updateMonth'])
        ->name('organization-contracts.update-month')
        ->middleware('permission:edit contracts');
    
    Route::post('/organizations/{organization}/contracts/{contract}/month/{month}/copy-previous', [OrganizationContractController::class, 'copyPreviousMonth'])
        ->name('organization-contracts.copy-previous-month')
        ->middleware('permission:edit contracts');

    Route::prefix('organizations/{organization}')->group(function () {
        // ===== FACTURAS =====
        Route::get('/invoices', [InvoiceController::class, 'index'])
            ->name('invoices.index')
            ->middleware('permission:view invoices');
    
        // IMPORTANTE: La ruta de impresión debe ir ANTES de la ruta con {invoice}
        Route::get('/invoices/print', [InvoiceController::class, 'printList'])
            ->name('invoices.print')
            ->middleware('permission:view invoices');
    
        Route::get('/invoices/create', [InvoiceController::class, 'create'])
            ->name('invoices.create')
            ->middleware('permission:create invoices');
    
        Route::post('/invoices', [InvoiceController::class, 'store'])
            ->name('invoices.store')
            ->middleware('permission:create invoices');
    
        // Rutas con {invoice} al final (con restricción numérica para evitar conflictos)
        Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])
            ->name('invoices.show')
            ->where('invoice', '[0-9]+')
            ->middleware('permission:view invoices');
    
        Route::get('/invoices/{invoice}/edit', [InvoiceController::class, 'edit'])
            ->name('invoices.edit')
            ->where('invoice', '[0-9]+')
            ->middleware('permission:edit invoices');
    
        Route::put('/invoices/{invoice}', [InvoiceController::class, 'update'])
            ->name('invoices.update')
            ->where('invoice', '[0-9]+')
            ->middleware('permission:edit invoices');
    
        Route::delete('/invoices/{invoice}', [InvoiceController::class, 'destroy'])
            ->name('invoices.destroy')
            ->where('invoice', '[0-9]+')
            ->middleware('permission:delete invoices');
    
        Route::get('/invoices/{invoice}/edit-items', [InvoiceController::class, 'editItems'])
            ->name('invoices.edit-items')
            ->where('invoice', '[0-9]+')
            ->middleware('permission:edit invoices');
    
        Route::put('/invoices/{invoice}/update-items', [InvoiceController::class, 'updateItems'])
            ->name('invoices.update-items')
            ->where('invoice', '[0-9]+')
            ->middleware('permission:edit invoices');
    
        Route::post('/invoices/{invoice}/copy-previous', [InvoiceController::class, 'copyPrevious'])
            ->name('invoices.copy-previous')
            ->where('invoice', '[0-9]+')
            ->middleware('permission:edit invoices');
    });

    Route::resource('payment-methods', PaymentMethodController::class);

    Route::prefix('organizations/{organization}')->group(function () {
        Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/create', [PaymentController::class, 'create'])->name('payments.create');
        Route::get('/payments/create/{invoice}', [PaymentController::class, 'create'])->name('payments.create.for-invoice');
        Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
        Route::get('/payments/{payment}/edit', [PaymentController::class, 'edit'])->name('payments.edit');
        Route::put('/payments/{payment}', [PaymentController::class, 'update'])->name('payments.update');
        Route::delete('/payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');
    });

    Route::get('/reports/time-by-staff', [ReportController::class, 'timeByStaff'])
        ->name('reports.time-by-staff')
        ->middleware('permission:view reports');

    Route::get('/reports/staff/{staffId}/tickets', [ReportController::class, 'staffTickets'])
        ->name('reports.staff-tickets')
        ->middleware('permission:view reports');

    Route::prefix('salary')->name('salary.')->group(function () {
        // Conceptos
        Route::get('/', [SalaryConceptController::class, 'index'])->name('index');
        Route::get('/create', [SalaryConceptController::class, 'create'])->name('create');
        Route::post('/', [SalaryConceptController::class, 'store'])->name('store');
        Route::get('/{salaryConcept}/edit', [SalaryConceptController::class, 'edit'])->name('edit');
        Route::put('/{salaryConcept}', [SalaryConceptController::class, 'update'])->name('update');
        Route::delete('/{salaryConcept}', [SalaryConceptController::class, 'destroy'])->name('destroy');
    
        // Salarios por empleado
        Route::get('/employees', [SalaryEmployeeController::class, 'index'])->name('employees');
        Route::get('/employees/create', [SalaryEmployeeController::class, 'create'])->name('employees.create');
        Route::post('/employees', [SalaryEmployeeController::class, 'store'])->name('employees.store');
        Route::get('/employees/{staff}', [SalaryEmployeeController::class, 'show'])->name('employees.show');
    
        // Generar, editar y eliminar historial
        Route::post('/employees/{staff}/generate', [SalaryEmployeeController::class, 'generateSalary'])->name('employees.generate');
        Route::get('/employees/{staff}/history/{salaryHistory}/edit', [SalaryEmployeeController::class, 'editSalary'])->name('employees.edit-history');
        Route::put('/employees/{staff}/history/{salaryHistory}', [SalaryEmployeeController::class, 'updateSalary'])->name('employees.update-history');
        Route::delete('/employees/{staff}/history/{salaryHistory}', [SalaryEmployeeController::class, 'destroySalary'])->name('employees.destroy-history');
    });

    Route::resource('expenses', ExpenseController::class);

    Route::get('/reports/finanzas', [ReportController::class, 'finanzas'])
        ->name('reports.finanzas')
        ->middleware('permission:view reports');

    Route::get('/reports/time-by-organization', [ReportController::class, 'timeByOrganization'])
        ->name('reports.time-by-organization')
        ->middleware('permission:view reports');
    });

    // Notas de Crédito
    Route::prefix('organizations/{organization}')->group(function () {
        Route::get('/credit-notes', [CreditNoteController::class, 'index'])->name('credit-notes.index');
        Route::get('/credit-notes/create', [CreditNoteController::class, 'create'])->name('credit-notes.create');
        Route::get('/credit-notes/create/{invoice}', [CreditNoteController::class, 'create'])->name('credit-notes.create.for-invoice');
        Route::post('/credit-notes', [CreditNoteController::class, 'store'])->name('credit-notes.store');
        Route::get('/credit-notes/{creditNote}', [CreditNoteController::class, 'show'])->name('credit-notes.show');
        Route::get('/credit-notes/{creditNote}/edit', [CreditNoteController::class, 'edit'])->name('credit-notes.edit');
        Route::put('/credit-notes/{creditNote}', [CreditNoteController::class, 'update'])->name('credit-notes.update');
        Route::delete('/credit-notes/{creditNote}', [CreditNoteController::class, 'destroy'])->name('credit-notes.destroy');
    });

    Route::get('/organizations/{organization}/invoices/print', [InvoiceController::class, 'printList'])
    ->name('invoices.print')
    ->middleware('permission:view invoices');


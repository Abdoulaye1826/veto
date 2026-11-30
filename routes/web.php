<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ClinicDocumentSettingController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\FiremeController;
use App\Http\Controllers\MedicamentController;
use App\Http\Controllers\MedicamentPrelevementController;
use App\Http\Controllers\OrdonnanceController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\RechercheController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

if (app()->environment('local')) {
    Route::get('/design-system', function () {
        abort_unless(app()->environment('local'), 404);

        return view('design-system');
    })->name('design-system');
}

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/recherche', [RechercheController::class, 'index'])->name('recherche.index');

    Route::resource('clients', ClientController::class);
    Route::resource('patients', PatientController::class);
    Route::resource('medicaments', MedicamentController::class);
    Route::get('medicament-prelevements', [MedicamentPrelevementController::class, 'index'])->name('medicament-prelevements.index');
    Route::post('medicament-prelevements', [MedicamentPrelevementController::class, 'store'])->name('medicament-prelevements.store');
    Route::post('medicament-prelevements/{prelevement}/terminer', [MedicamentPrelevementController::class, 'terminer'])->name('medicament-prelevements.terminer');
    Route::resource('firmes', FiremeController::class);
    Route::resource('consultations', ConsultationController::class);
    Route::resource('ordonnances', OrdonnanceController::class);
    Route::get('ordonnances/{ordonnance}/pdf', [OrdonnanceController::class, 'downloadPdf'])->name('ordonnances.pdf');
    Route::post('ordonnances/{ordonnance}/envoyer-email-pdf', [OrdonnanceController::class, 'sendEmailPdf'])->name('ordonnances.send-email-pdf');
    Route::resource('factures', FactureController::class);
    Route::get('factures/{facture}/pdf', [FactureController::class, 'downloadPdf'])->name('factures.pdf');
    Route::post('factures/{facture}/envoyer-email-pdf', [FactureController::class, 'sendEmailPdf'])->name('factures.send-email-pdf');
    Route::post('factures/{facture}/marquer-payee', [FactureController::class, 'marquerPayee'])->name('factures.marquer-payee');
    Route::post('factures/{facture}/paiements', [FactureController::class, 'recordPayment'])->name('factures.record-payment');

    Route::resource('users', UserController::class)->except(['show']);
    Route::post('users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
    Route::get('admin/document-settings', [ClinicDocumentSettingController::class, 'edit'])->name('admin.document-settings.edit');
    Route::put('admin/document-settings', [ClinicDocumentSettingController::class, 'update'])->name('admin.document-settings.update');
});

Route::get('partage/factures/{facture}/pdf', [FactureController::class, 'downloadPdfShared'])
    ->middleware('signed')
    ->name('factures.share-pdf');

Route::get('partage/ordonnances/{ordonnance}/pdf', [OrdonnanceController::class, 'downloadPdfShared'])
    ->middleware('signed')
    ->name('ordonnances.share-pdf');


<?php

use App\Livewire\Admin\AgentManager as AdminAgentManager;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\PackageManager as AdminPackageManager;
use App\Livewire\Admin\PaymentVerification as AdminPaymentVerification;
use App\Livewire\Admin\PilgrimManifest as AdminPilgrimManifest;
use App\Livewire\Booking\BookingWizard;
use App\Livewire\Jamaah\Dashboard as JamaahDashboard;
use App\Livewire\Mitra\Dashboard as MitraDashboard;
use App\Livewire\Mitra\ReferralList as MitraReferralList;
use App\Livewire\Public\BookingTracker;
use App\Livewire\Public\HomePage;
use App\Livewire\Public\PackageCatalog;
use App\Livewire\Public\PackageDetail;
use Illuminate\Support\Facades\Route;

// Public Website & Package Catalog
Route::get('/', HomePage::class)->name('home');
Route::get('/paket', PackageCatalog::class)->name('packages.index');
Route::get('/paket/{package:slug}', PackageDetail::class)->name('packages.show');
Route::get('/cek-booking', BookingTracker::class)->name('booking.track');

// Interactive Booking Wizard
Route::get('/booking/{departure}', BookingWizard::class)->name('booking.create');

// Role-Hub Dashboard (keeps /dashboard returning 200 OK for all authenticated users)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

// Jamaah Portal
Route::middleware(['auth', 'role:jamaah,admin'])
    ->prefix('jamaah')
    ->name('jamaah.')
    ->group(function () {
        Route::get('/', JamaahDashboard::class)->name('dashboard');
    });

// Mitra / Agent Portal
Route::middleware(['auth', 'role:mitra'])
    ->prefix('mitra')
    ->name('mitra.')
    ->group(function () {
        Route::get('/', MitraDashboard::class)->name('dashboard');
        Route::get('/referral', MitraReferralList::class)->name('referrals');
    });

// Admin Backoffice
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', AdminDashboard::class)->name('dashboard');
        Route::get('/paket', AdminPackageManager::class)->name('packages');
        Route::get('/manifest', AdminPilgrimManifest::class)->name('manifest');
        Route::get('/pembayaran', AdminPaymentVerification::class)->name('payments');
        Route::get('/mitra', AdminAgentManager::class)->name('agents');
    });

require __DIR__.'/settings.php';

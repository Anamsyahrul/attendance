
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\KeamananController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\SyncDataController;
use App\Http\Controllers\MonitoringSantriController;
// Monitoring Santri untuk PENGASUH
Route::middleware(['auth', 'checkRole:PENGASUH'])->group(function () {
    Route::get('/monitoringsantri', [MonitoringSantriController::class, 'index'])->name('monitoringsantri.index');
});

// Sync Data untuk ADMIN
Route::middleware(['auth', 'checkRole:ADMIN'])->group(function () {
    Route::get('/syncdata', [SyncDataController::class, 'index'])->name('syncdata.index');
});

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


use App\Http\Controllers\DashboardController;



// Dashboard hanya untuk ADMIN
Route::middleware(['auth', 'checkRole:ADMIN'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Master Data untuk ADMIN & SEKRETARIS
Route::middleware(['auth', 'checkRole:ADMIN,SEKRETARIS'])->group(function () {
    Route::get('/masterdata', [MasterDataController::class, 'index'])->name('masterdata.index');
});

// Keuangan untuk ADMIN & BENDAHARA
Route::middleware(['auth', 'checkRole:ADMIN,BENDAHARA'])->group(function () {
    Route::get('/keuangan', [KeuanganController::class, 'index'])->name('keuangan.index');
});

// Keamanan untuk ADMIN & KEAMANAN
Route::middleware(['auth', 'checkRole:ADMIN,KEAMANAN'])->group(function () {
    Route::get('/keamanan', [KeamananController::class, 'index'])->name('keamanan.index');
});

// Audit untuk ADMIN
Route::middleware(['auth', 'checkRole:ADMIN'])->group(function () {
    Route::get('/audit', [AuditController::class, 'index'])->name('audit.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

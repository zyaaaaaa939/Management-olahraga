<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\CatalogController;
use App\Http\Controllers\User\PinjamController;
use App\Http\Controllers\Admin\AlatController;
use App\Http\Controllers\Admin\PeminjamanController as AdminPeminjamanController;

use function Laravel\Prompts\alert;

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
  return redirect('/login');
});

Route::get('/dashboard', function () {
  return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
  Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
  Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
  Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


# User (lihat katalog; form pinjam butuh login)
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog');
Route::middleware('auth')->group(function () {
  // Form & proses peminjaman
  Route::get('/pinjam/{alat}', [PinjamController::class, 'create'])->name('pinjam.form');
  Route::post('/pinjam/{alat}', [PinjamController::class, 'store'])->name('pinjam.store');

  // Riwayat peminjaman
  Route::get('/riwayat', [PinjamController::class, 'riwayat'])->name('pinjam.riwayat');
});

# Admin area
Route::middleware(['auth', 'is.admin'])->prefix('admin')->name('admin.')->group(function () {
  Route::resource('alat', AlatController::class);

  // Daftar & aksi peminjaman
  Route::get('peminjaman', [AdminPeminjamanController::class, 'index'])->name('peminjaman.index');
  Route::patch('peminjaman/{p}/approve', [AdminPeminjamanController::class, 'approve'])->name('peminjaman.approve');
  Route::patch('peminjaman/{p}/decline', [AdminPeminjamanController::class, 'decline'])->name('peminjaman.decline');
  Route::patch('peminjaman/{p}/returned', [AdminPeminjamanController::class, 'returned'])->name('peminjaman.returned');
});

require __DIR__ . '/auth.php';

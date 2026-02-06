<?php

use App\Http\Controllers\Admin\KebijakanController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PeminjamanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

// ========== TESTING LOGIN ==========
Route::get('/login-test', function () {
    return view('login-test');
});

Route::get('/auto-login-admin', function () {
    $user = User::where('email', 'admin@perpustakaan.com')->first();

    if (!$user) {
        $user = User::create([
            'name' => 'Admin Perpustakaan',
            'email' => 'admin@perpustakaan.com',
            'password' => bcrypt('admin123'),
            'hak_akses' => 'admin',
            'email_verified_at' => now(),
        ]);
    }

    Auth::login($user);
    return redirect()->route('admin.dashboard');
});

Route::get('/auto-login-anggota', function () {
    $user = User::where('email', 'anggota@perpustakaan.com')->first();

    if (!$user) {
        $user = User::create([
            'name' => 'Anggota Contoh',
            'email' => 'anggota@perpustakaan.com',
            'password' => bcrypt('anggota123'),
            'hak_akses' => 'anggota',
            'email_verified_at' => now(),
        ]);
    }

    Auth::login($user);
    return redirect()->route('anggota.dashboard');
});

// ========== DEBUG ROUTES ==========
Route::get('/simple', function () {
    return "Simple text response";
});

Route::get('/test-db', function () {
    try {
        DB::connection()->getPdo();
        return "Database connected successfully!<br>Database: " . DB::connection()->getDatabaseName();
    } catch (\Exception $e) {
        return "Database error: " . $e->getMessage();
    }
});

Route::get('/test-auth', function () {
    if (Auth::check()) {
        return "Authenticated as: " . Auth::user()->name .
            "<br>Hak Akses: " . Auth::user()->hak_akses;
    }
    return "Not authenticated";
});

// ========== DASHBOARD UTAMA ==========
Route::get('/dashboard', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    if (Auth::user()->hak_akses == 'admin') {
        return redirect()->route('admin.dashboard');
    } else {
        return redirect()->route('anggota.dashboard');
    }
})->middleware(['auth', 'verified'])->name('dashboard');

// ========== PROFILE ROUTES ==========
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ========== ADMIN ROUTES ==========
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    // Middleware khusus admin
    Route::middleware(['admin'])->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // Profile routes untuk admin
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
        Route::post('/photo', [ProfileController::class, 'uploadPhoto'])->name('photo');
        Route::delete('/photo/remove', [ProfileController::class, 'removePhoto'])->name('photo.remove');

        // Resource route untuk anggota
        Route::resource('anggota', \App\Http\Controllers\Admin\AnggotaController::class);
        Route::resource('buku', \App\Http\Controllers\Admin\BukuController::class);
        Route::resource('peminjaman', \App\Http\Controllers\Admin\PeminjamanController::class);

        // Route khusus peminjaman
        Route::get('peminjaman/{id}/pengembalian', [\App\Http\Controllers\Admin\PeminjamanController::class, 'pengembalian'])
            ->name('peminjaman.pengembalian');
        Route::post('peminjaman/{id}/proses-pengembalian', [\App\Http\Controllers\Admin\PeminjamanController::class, 'prosesPengembalian'])
            ->name('peminjaman.proses-pengembalian');
        Route::get('peminjaman/{id}/cetak', [\App\Http\Controllers\Admin\PeminjamanController::class, 'cetak'])
            ->name('peminjaman.cetak');
        // routes/web.php - PERBAIKI INI:
        Route::get('peminjaman/anggota/{anggotaId}', [PeminjamanController::class, 'showAnggotaPeminjaman'])
            ->name('anggota.peminjaman');  // Nama route: admin.anggota.peminjaman

        Route::get('pengembalian', [\App\Http\Controllers\Admin\PengembalianController::class, 'index'])->name('pengembalian.index');
        Route::get('pengembalian/{id}', [\App\Http\Controllers\Admin\PengembalianController::class, 'show'])->name('pengembalian.show');
        Route::get('pengembalian/{id}/cetak', [\App\Http\Controllers\Admin\PengembalianController::class, 'cetak'])
            ->name('pengembalian.cetak');

        Route::get('kebijakan', [KebijakanController::class, 'index'])->name('kebijakan.index');
        Route::post('kebijakan', [KebijakanController::class, 'update'])->name('kebijakan.update');
        Route::get('kebijakan/riwayat', [KebijakanController::class, 'riwayat'])->name('kebijakan.riwayat');
        Route::post('kebijakan/{id}/restore', [KebijakanController::class, 'restore'])->name('kebijakan.restore');

        Route::prefix('laporan')->name('laporan.')->group(function () {
            Route::get('/', [LaporanController::class, 'index'])->name('index');
            Route::get('/chart-data', [LaporanController::class, 'getChartData'])->name('chart-data');
            Route::get('/get-filters', [LaporanController::class, 'getFilters'])->name('get-filters');
            Route::get('/generate-pdf', [LaporanController::class, 'generatePDF'])->name('generate-pdf');
        });
    });
});

// ========== ANGGOTA ROUTES ==========
Route::middleware(['auth', 'verified', 'check.anggota'])->prefix('member')->name('anggota.')->group(function () {
    Route::get('/dashboard', function () {
        return view('anggota.dashboard');
    })->name('dashboard');

    // Tambahkan route lainnya untuk anggota di sini
    // Route::get('/buku', ...)->name('buku.index');
    // Route::get('/peminjaman', ...)->name('peminjaman.index');
});

require __DIR__ . '/auth.php';

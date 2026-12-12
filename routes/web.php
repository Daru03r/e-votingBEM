<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminVoterController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VotingController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', function () {
    return redirect()->route('login');
});

// Media foto kandidat (disajikan lewat Laravel agar tidak bergantung pada symlink Apache)
Route::get('/media/candidates/{filename}', function (string $filename) {
    $safeName = basename($filename);
    $path = 'candidates/'.$safeName;

    if (! Storage::disk('public')->exists($path)) {
        abort(404);
    }

    return response()->file(Storage::disk('public')->path($path), [
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->where('filename', '[A-Za-z0-9._-]+')->name('candidates.photo');

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('login.post');
});

// Authenticated Common Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/password', [AuthController::class, 'showChangePassword'])->name('password.edit');
    Route::put('/password', [AuthController::class, 'updatePassword'])->name('password.update');
});

// Halaman Konfirmasi Setelah Vote (dilindungi flash session)
Route::get('/terima-kasih', [VotingController::class, 'thankyou'])->name('vote.success');

// Halaman Mahasiswa (Dashboard & Halaman Khusus Voting, terkunci otomatis setelah memilih)
Route::middleware(['auth', 'belum_memilih'])->group(function () {
    Route::get('/dashboard', [VotingController::class, 'index'])->name('dashboard');
    Route::get('/voting', [VotingController::class, 'voting'])->name('voting.index');
    Route::post('/vote', [VotingController::class, 'store'])->name('vote.store');
});

// Halaman Admin KPUM
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/report', [AdminController::class, 'report'])->name('report');
    Route::get('/export/results', [AdminController::class, 'exportResults'])->name('export.results');
    Route::get('/export/voters', [AdminController::class, 'exportVoters'])->name('export.voters');

    // Kandidat
    Route::post('/candidates', [AdminController::class, 'storeCandidate'])->name('candidates.store');
    Route::put('/candidates/{candidate}', [AdminController::class, 'updateCandidate'])->name('candidates.update');
    Route::delete('/candidates/{candidate}', [AdminController::class, 'destroyCandidate'])->name('candidates.destroy');

    // Pengaturan & Jadwal Pemilihan
    Route::put('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
    Route::post('/settings/reset-votes', [AdminController::class, 'resetElectionVotes'])->name('settings.reset-votes');

    // Manajemen Pemilih (DPT)
    Route::post('/voters', [AdminVoterController::class, 'store'])->name('voters.store');
    Route::put('/voters/{user}', [AdminVoterController::class, 'update'])->name('voters.update');
    Route::delete('/voters/{user}', [AdminVoterController::class, 'destroy'])->name('voters.destroy');
    Route::post('/voters/import', [AdminVoterController::class, 'import'])->name('voters.import');
    Route::get('/voters/template', [AdminVoterController::class, 'downloadTemplate'])->name('voters.template');
    Route::post('/voters/{user}/reset', [AdminVoterController::class, 'resetVote'])->name('voters.reset');
    Route::post('/voters/{user}/reset-password', [AdminVoterController::class, 'resetPassword'])->name('voters.reset-password');
});

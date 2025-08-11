<?php

use App\Events\LapakSent;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\LapakController;
use App\Http\Controllers\LapakConfigurationController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\PetugasPFCController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StrikeListController;
use App\Http\Controllers\StrikeLeaderboardController;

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

Route::get('/', [LandingPageController::class, 'index'])->name('home');
Route::get('/login', [AuthController::class, 'viewLogin'])->name('loginView');
Route::post('/loginArchive', [AuthController::class, 'login'])->name('login');

//landing page
Route::get('get-leaderboard', [LandingPageController::class, 'getLeaderboard'])->name('landingpage');
Route::get('/klasemen/detail/{id}', [LandingPageController::class, 'detailKlasemen'])->name('detail.klasemen');
Route::get('/incoming-event', [LandingPageController::class, 'incomingEvent'])->name('incoming.event');
Route::get('/incoming-event/{id}', [LandingPageController::class, 'detailIncomingEvent'])->name('incoming.detail');

Route::get('/test-pusher', function () {
    event(new LapakSent('AAAAA'));
    return 'Event dispatched!';
});

Route::get('/denah/{id}', [LapakController::class, 'denahLapak'])->name('denah.lapak');
Route::post('/cari', [MemberController::class, 'cariMember'])->name('cari.peserta');
Route::post('/get-pendaftaran-member', [PendaftaranController::class, 'getPendaftaranMember'])->name('daftar.member');

Route::post('/token', [Controller::class, 'getToken'])->name('token');
Route::post('/cek-lapak-tersedia', [EventController::class, 'cekLapakTersedia'])->name('cek.lapak.tersedia');

Route::group(['middleware' => ['auth']], function () {
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/dashboard/leaderboard', [DashboardController::class, 'leaderboard'])->name('dashboard.leaderboard');

    Route::prefix('daftar-peserta')->group(function () {
        Route::get('/get', [MemberController::class, 'index'])->name('daftar.peserta');
        Route::post('/create', [MemberController::class, 'create'])->name('create.peserta');
        Route::post('/update', [MemberController::class, 'update'])->name('update.peserta');
        Route::post('/update-status', [MemberController::class, 'updateStatus'])->name('update.status.peserta');
        Route::post('/destroy', [MemberController::class, 'destroy'])->name('destroy.peserta');
        Route::post('/cek-pendaftaran', [MemberController::class, 'cekPendaftaran'])->name('cek.pendaftaran.peserta');
    });

    Route::prefix('daftar-petugas')->group(function () {
        Route::get('/get', [PetugasPFCController::class, 'index'])->name('daftar.petugas');
        Route::post('/create', [PetugasPFCController::class, 'create'])->name('create.petugas');
        Route::post('/update', [PetugasPFCController::class, 'update'])->name('update.petugas');
        Route::post('/update-status', [PetugasPFCController::class, 'updateStatus'])->name('update.status.petugas');
        Route::post('/destroy', [PetugasPFCController::class, 'destroy'])->name('destroy.petugas');
    });

    Route::prefix('import-member-petugas')->group(function () {
        Route::post('/import', [MemberController::class, 'import'])->name('import.member.petugas');
    });

    Route::prefix('daftar-event')->group(function () {
        Route::get('/get', [EventController::class, 'index'])->name('daftar.event');
        Route::post('/create', [EventController::class, 'create'])->name('create.event');
        Route::post('/update', [EventController::class, 'update'])->name('update.event');
        Route::post('/destroy', [EventController::class, 'destroy'])->name('destroy.event');
        Route::post('/publish', [EventController::class, 'publish'])->name('publish.event');
        Route::get('/show/{id}', [EventController::class, 'show'])->name('show.event');
        Route::post('/start-stop', [EventController::class, 'startStop'])->name('start.stop.event');
    });

    Route::prefix('pendaftaran')->group(function () {
        Route::post('/daftar', [PendaftaranController::class, 'daftar'])->name('daftar');
        Route::post('/destroy', [PendaftaranController::class, 'destroy'])->name('destroy.daftar.member');
    });

    Route::prefix('lapak')->group(function () {
        Route::post('/get', [LapakController::class, 'getLapak'])->name('get.lapak');
        Route::post('/random', [LapakController::class, 'random'])->name('random.lapak');
        Route::post('/update', [LapakController::class, 'update'])->name('update.lapak');
        // Debug route (remove after fixing)
        Route::get('/debug/{eventId}', [LapakController::class, 'debugLapaks'])->name('debug.lapak');
    });

    Route::prefix('lapak-configuration')->group(function () {
        Route::get('/get', [LapakConfigurationController::class, 'index'])->name('lapak.configuration.get');
        Route::post('/toggle', [LapakConfigurationController::class, 'toggle'])->name('lapak.configuration.toggle');
        Route::post('/bulk-toggle', [LapakConfigurationController::class, 'bulkToggle'])->name('lapak.configuration.bulk');
        Route::post('/reset', [LapakConfigurationController::class, 'resetToDefault'])->name('lapak.configuration.reset');
    });

    Route::prefix('setting-lapak')->group(function () {
        Route::get('/get', [LapakConfigurationController::class, 'settingPage'])->name('lapak.setting');
        Route::post('/update-default', [LapakConfigurationController::class, 'updateDefault'])->name('lapak.setting.update');
    });

    Route::prefix('strike-list')->group(function () {
        Route::get('/get', [StrikeListController::class, 'index'])->name('strike.list');
        Route::post('/create', [StrikeListController::class, 'create'])->name('create.strike.list');
        Route::post('/destroy', [StrikeListController::class, 'destroy'])->name('destroy.strike.list');
        Route::get('/laporanPDF/{id}', [StrikeListController::class, 'cetakLaporanPDF'])->name('laporanPDF.strike.list');
    });

    Route::prefix('strike-leaderboard')->group(function () {
        Route::get('/get', [StrikeLeaderboardController::class, 'index'])->name('strike.leaderboard');
    });

    Route::prefix('setting')->group(function () {
        Route::get('/get', [SettingController::class, 'index'])->name('setting.user');
        Route::post('/update', [SettingController::class, 'update'])->name('setting.update.user');
    });
});

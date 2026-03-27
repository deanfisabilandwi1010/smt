<?php
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DatausermController;

use App\Http\Controllers\JenissmtController;
use App\Http\Controllers\SubjenisController;
use App\Http\Controllers\KodesmtController;
use App\Http\Controllers\DatasmtController;

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ERP\ArchiveController as ERPArchiveController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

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
    return view('auth.login');
});
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['erp.header.validate'])
    ->prefix('erp/e-arsip')
    ->name('erp.archive.')
    ->controller(ERPArchiveController::class)
    ->group(function () {
        Route::get('/search-data', 'searchData')->name('search-data');
        Route::get('/directory-data', 'directoryData')->name('directory-data');
        Route::get('/form-data', 'formData')->name('form-data');
        Route::post('/documents', 'storeData')->name('documents.store');
        Route::post('/documents/{id}', 'updateData')->name('documents.update');
        Route::delete('/documents/{id}', 'destroyData')->name('documents.destroy');
        Route::get('/documents/{id}/data', 'documentData')->name('documents.data');
        Route::get('/{id}/preview', 'preview')->name('preview');
        Route::get('/{id}/download', 'download')->name('download');
    });

Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'index')->name('login')->middleware('guest');
    Route::post('/login', 'authenticate');
    Route::get('/logout', 'logout')->name('logout')->middleware('auth');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('dashboard/search', [DashboardController::class, 'search'])->name('dashboard.search');
    Route::get('dashboard/download/{id}', [DashboardController::class, 'download'])->name('dashboard.download');

    Route::resource('datasmt', DatasmtController::class);
    Route::post('datasmt/fetch-subjenis-datasmt', [DatasmtController::class, 'fetchSubjenis'])->name('datasmt.fetch-subjenis-datasmt');
    Route::post('datasmt/fetch-kode-datasmt', [DatasmtController::class, 'fetchkode'])->name('datasmt.fetch-kode-datasmt');

    Route::resource('jenissmt', JenissmtController::class);
    
    Route::resource('subjenis', SubjenisController::class);
    Route::post('subjenis/fetch-jenis-subjenis', [SubjenisController::class, 'fetchSubjenis'])->name('subjenis.fetch-jenis-subjenis');

    Route::resource('kodesmt', KodesmtController::class);
    Route::post('kodesmt/fetch-subjenis-kodesmt', [KodesmtController::class, 'fetchSubjenis'])->name('kodesmt.fetch-subjenis-kodesmt');
    Route::post('kodesmt/fetch-kode-kodesmt', [KodesmtController::class, 'fetchkode'])->name('kodesmt.fetch-kode-kodesmt');

    Route::get('datauserm', [DatausermController::class, 'index'])->name('datauserm');
    Route::get('datauserm/{id}', [DatausermController::class, 'edit'])->name('datauserm.edit');
    Route::post('simpan-datauserm', [DatausermController::class, 'store'])->name('datauserm.store');
    Route::post('datauserm/hapus-datauserm', [DatausermController::class, 'destroy'])->name('datauserm.hapus-datauserm');
    Route::post('datauserm/update-user-datauserm', [DatausermController::class, 'updateUser'])->name('datauserm.update-user-datauserm');

});    

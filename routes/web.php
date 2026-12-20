<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KebiasaanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardSiswaController;
use App\Http\Controllers\VerifikasiController;
use App\Http\Controllers\DashboardGuruController;
use App\Http\Controllers\TestWaController;
use App\Http\Controllers\LaporanGuruController;


Route::get(
    '/test-wa',
    [TestWaController::class, 'kirim']
    );
    
    
Route::get('/login', [AuthController::class, 'loginForm'])
    ->name('login');
    
Route::post('/login', [AuthController::class, 'login']);
    
Route::get('/', function () {
        return redirect()->route('login');
        });
        
        Route::post('/logout', [AuthController::class, 'logout']);
        
        Route::get('/dashboard-guru', function () {
            return "Dashboard Guru";
            });
            
            Route::get('/dashboard-siswa', function () {
                return "Dashboard Siswa";
                });
                
                Route::resource('siswa', SiswaController::class);
                
                
                Route::resource('kebiasaan', KebiasaanController::class);
                
                Route::get('/laporan/pdf', [LaporanGuruController::class, 'exportPdf']);
                
                Route::get('/laporan/{id_kebiasaan}', [LaporanController::class, 'create']);
                
                Route::post('/laporan', [LaporanController::class, 'store']);
                
                Route::get(
                    '/laporan/create/{id}',
                    [LaporanController::class, 'create']
                    );
                    
                    Route::post(
                        '/laporan/store',
                        [LaporanController::class, 'store']
                        ); 
                        
                        Route::get(
                            '/laporan/edit/{id}',
                            [LaporanController::class, 'edit']
                            );
                            
                            Route::post(
                                '/laporan/update/{id}',
                                [LaporanController::class, 'update']
                                );

Route::get(
    '/dashboard-siswa',
    [DashboardSiswaController::class, 'index']
);

Route::get(
    '/verifikasi',
    [VerifikasiController::class, 'index']
    );
    
    Route::get(
        '/verifikasi/{id}',
    [VerifikasiController::class, 'show']
);

Route::post(
    '/verifikasi/{id}/setujui',
    [VerifikasiController::class, 'verifikasi']
    );
    
    Route::post(
        '/verifikasi/{id}/perbaikan',
        [VerifikasiController::class, 'perbaikan']
        );
        
        
Route::get('/laporan', [LaporanGuruController::class, 'index']);

Route::get(
    '/dashboard-guru',
    [DashboardGuruController::class, 'index']
);

Route::get(
    '/siswa/{id_siswa}/edit',
    [SiswaController::class, 'edit']
);

Route::put(
    '/siswa/{id}',
    [SiswaController::class, 'update']
);

Route::delete('/siswa/{id}', [SiswaController::class, 'destroy']);

Route::post('/siswa/{id}/reset-password', [SiswaController::class, 'resetPassword']);

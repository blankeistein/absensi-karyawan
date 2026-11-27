<?php

use App\Models\User;
use App\Events\NotifApproval;
use App\Http\Controllers\DinasLuar;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\authController;
use App\Http\Controllers\CutiController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\AbsenController;
use App\Http\Controllers\PajakController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\KasbonController;
use App\Http\Controllers\LemburController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\jabatanController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\GolonganController;
use App\Http\Controllers\karyawanController;
use App\Http\Controllers\AutoShiftController;
use App\Http\Controllers\dashboardController;
use App\Http\Controllers\RekapDataController;
use App\Http\Controllers\TunjanganController;
use App\Http\Controllers\StatusPtkpController;
use App\Http\Controllers\NotificationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/', [authController::class, 'index'])->name('login');
    Route::post('/login-proses', [authController::class, 'loginProses']);
    Route::post('/login-proses-user', [authController::class, 'loginProsesUser']);
    Route::get('/ajaxGetNeural', [authController::class, 'ajaxGetNeural']);
});

// Authenticated user routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [authController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [dashboardController::class, 'index']);
    Route::get('/menu', [dashboardController::class, 'menu']);

    // Pegawai
    Route::get('/pegawai', [karyawanController::class, 'index']);
    Route::get('/pegawai/show/{id}', [karyawanController::class, 'show']);
    Route::get('/euforia', [karyawanController::class, 'euforia']);
    Route::put('/pegawai/proses-edit-shift/{id}', [karyawanController::class, 'prosesEditShift']);
    Route::put('/pegawai/proses-edit-dinas/{id}', [karyawanController::class, 'prosesEditDinas']);

    // My Profile
    Route::controller(KaryawanController::class)->prefix('my-profile')->group(function () {
        Route::get('/', 'myProfile');
        Route::put('/update/{id}', 'myProfileUpdate');
        Route::get('/edit-password', 'editPassMyProfile');
        Route::put('/edit-password-proses/{id}', 'editPassMyProfileProses');
    });

    // Absensi
    Route::controller(AbsenController::class)->group(function () {
        Route::get('/absen', 'index');
        Route::get('/my-location', 'myLocation');
        Route::put('/absen/masuk/{id}', 'absenMasuk');
        Route::put('/absen/pulang/{id}', 'absenPulang');
        Route::get('/maps/{lat}/{long}/{userid}', 'maps');
        Route::get('/my-absen', 'myAbsen');
        Route::get('/my-absen/pengajuan/{id}', 'pengajuan');
        Route::post('/my-absen/pengajuan-proses/{id}', 'pengajuanProses');
        Route::get('/pengajuan-absensi', 'pengajuanAbsensi');
        Route::get('/pengajuan-absensi/edit/{id}', 'editPengajuanAbsensi');
        Route::post('/pengajuan-absensi/update/{id}', 'updatePengajuanAbsensi');
    });

    // Dinas Luar
    Route::controller(DinasLuar::class)->group(function () {
        Route::get('/dinas-luar', 'index');
        Route::put('/dinas-luar/masuk/{id}', 'absenMasukDinas');
        Route::put('/dinas-luar/pulang/{id}', 'absenPulangDinas');
        Route::get('/my-dinas-luar', 'myDinasLuar');
    });

    // Notifications
    Route::controller(NotificationController::class)->prefix('notifications')->group(function () {
        Route::get('/', 'index');
        Route::get('/read', 'read');
        Route::get('/unread', 'unread');
        Route::get('/read-message/{id}', 'readMessage');
    });

    // Lembur
    Route::controller(LemburController::class)->group(function () {
        Route::get('/lembur', 'index');
        Route::post('/lembur/masuk', 'masuk');
        Route::put('/lembur/pulang/{id}', 'pulang');
        Route::get('/my-lembur', 'myLembur');
    });

    // Cuti
    Route::controller(CutiController::class)->prefix('cuti')->group(function () {
        Route::get('/', 'index');
        Route::post('/tambah', 'tambah');
        Route::delete('/delete/{id}', 'delete');
        Route::get('/edit/{id}', 'edit');
        Route::put('/proses-edit/{id}', 'editProses');
    });

    // My File
    Route::controller(FileController::class)->prefix('my-file')->group(function () {
        Route::get('/', 'myFile');
        Route::get('/upload', 'myFileUpload');
        Route::post('/upload-proses', 'myFileUploadProses');
        Route::get('/edit/{id}', 'myFileEdit');
        Route::put('/update/{id}', 'myFileUpdate');
        Route::delete('/delete/{id}', 'myFileDelete');
    });

    // Payroll
    Route::get('/payroll', [PayrollController::class, 'index']);
    Route::get('/payroll/{id}/download', [PayrollController::class, 'download']);
});

// Admin routes
Route::middleware(['auth', 'admin'])->group(function () {
    // Karyawan Management
    Route::controller(karyawanController::class)->prefix('pegawai')->group(function () {
        Route::get('/tambah-pegawai', 'tambahKaryawan');
        Route::post('/tambah-pegawai-proses', 'tambahKaryawanProses');
        Route::post('/face/ajaxPhoto', 'ajaxPhoto');
        Route::post('/face/ajaxDescrip', 'ajaxDescrip');
        Route::post('/import', 'importUsers');
        Route::get('/detail/{id}', 'detail');
        Route::get('/face/{id}', 'face');
        Route::put('/proses-edit/{id}', 'editKaryawanProses');
        Route::delete('/delete/{id}', 'deleteKaryawan');
        Route::get('/edit-password/{id}', 'editPassword');
        Route::put('/edit-password-proses/{id}', 'editPasswordProses');
        Route::get('/shift/{id}', 'shift');
        Route::post('/shift/proses-tambah-shift', 'prosesTambahShift');
        Route::delete('/delete-shift/{id}', 'deleteShift');
        Route::get('/edit-shift/{id}', 'editShift');
        Route::get('/dinas-luar/{id}', 'dinasLuar');
        Route::post('/dinas-luar/proses-tambah-shift', 'prosesTambahDinas');
        Route::delete('/delete-dinas/{id}', 'deleteDinas');
        Route::get('/edit-dinas/{id}', 'editDinas');
    });

    Route::resource('shift', ShiftController::class);

    // Data Absen & Dinas
    Route::controller(AbsenController::class)->prefix('data-absen')->group(function () {
        Route::get('/', 'dataAbsen');
        Route::get('/{id}/edit-masuk', 'editMasuk');
        Route::put('/{id}/proses-edit-masuk', 'prosesEditMasuk');
        Route::get('/{id}/edit-pulang', 'editPulang');
        Route::put('/{id}/proses-edit-pulang', 'prosesEditPulang');
        Route::delete('/{id}/delete', 'deleteAdmin');
        Route::get('/export', 'exportDataAbsen');
    });
    Route::get('/data-dinas-luar', [DinasLuar::class, 'dataAbsenDinas']);

    // Data Lembur
    Route::controller(LemburController::class)->prefix('data-lembur')->group(function () {
        Route::get('/', 'dataLembur');
        Route::post('/approval/{id}', 'approval');
    });

    // Rekap Data
    Route::controller(RekapDataController::class)->prefix('rekap-data')->group(function () {
        Route::get('/', 'index');
        Route::get('/get-data', 'getData');
        Route::get('/payroll/{id}', 'payroll');
        Route::post('/payroll/tambah', 'tambahPayroll');
    });

    // Data Cuti, Izin, etc.
    Route::controller(CutiController::class)->group(function () {
        Route::get('/data-cuti', 'dataCuti');
        Route::get('/data-cuti/tambah', 'tambahAdmin');
        Route::post('/data-cuti/getuserid', 'getUserId');
        Route::post('/data-cuti/proses-tambah', 'tambahAdminProses');
        Route::delete('/data-cuti/delete/{id}', 'deleteAdmin');
        Route::get('/data-cuti/edit/{id}', 'editAdmin');
        Route::put('/data-cuti/edit-proses/{id}', 'editAdminProses');
        Route::get('/data-izin-sakit', 'dataIzinSakit');
        Route::get('/data-izin-pegawai', 'dataIzinPegawai');
        Route::get('/data-libur', 'dataIzinLibur');
    });

    // Reset Cuti
    Route::get('/reset-cuti', [KaryawanController::class, 'resetCuti']);
    Route::put('/reset-cuti/{id}', [KaryawanController::class, 'resetCutiProses']);

    // Lokasi Kantor
    Route::controller(LokasiController::class)->prefix('lokasi-kantor')->group(function () {
        Route::get('/', 'index');
        Route::get('/tambah', 'tambahLokasi');
        Route::post('/tambah-proses', 'prosesTambahLokasi');
        Route::get('/edit/{id}', 'editLokasi');
        Route::put('/update/{id}', 'updateLokasi');
        Route::put('/radius/{id}', 'updateRadiusLokasi');
        Route::delete('/delete/{id}', 'deleteLokasi');
        Route::get('/pending-location', 'pendingLocation');
        Route::put('/update-pending-location/{id}', 'UpdatePendingLocation');
    });

    // Resourceful Routes
    Route::resource('jabatan', jabatanController::class)->except(['show']);
    Route::resource('golongan', GolonganController::class)->except(['show']);
    Route::resource('auto-shift', AutoShiftController::class)->except(['show']);
    Route::resource('file', FileController::class)->except(['show']);
    Route::resource('tunjangan', TunjanganController::class);
    Route::resource('payroll', PayrollController::class)->except(['index', 'show']);
    Route::resource('status-ptkp', StatusPtkpController::class)->except(['show']);
    Route::resource('pajak-pph21', PajakController::class)->except(['show']);
});

Route::get('/optimize', function () {
  Artisan::call('optimize');
  Artisan::call('config:clear');
  Artisan::call('config:cache');
  Artisan::call('route:clear');
  Artisan::call('route:clear');
});

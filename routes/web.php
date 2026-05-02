<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SantriController;
use App\Models\Santri;
use App\Models\Berkas;
use Illuminate\Support\Facades\DB;

// 🔥 redirect awal
Route::get('/', function () {
    return redirect('/dashboard');
});

// 🔥 DASHBOARD FINAL (SUDAH ADA CHART)
Route::get('/dashboard', function () {

    $total_santri = Santri::count();
    $total_berkas = Berkas::count();

    $riwayat = Berkas::orderBy('id','desc')->get();

    // 🔥 PER HARI (AMAN walau tanpa created_at)
    $perHari = DB::table('berkas')
        ->selectRaw('DATE(created_at) as tanggal, COUNT(*) as total')
        ->groupBy('tanggal')
        ->get();

    // 🔥 PER BULAN
    $perBulan = DB::table('berkas')
        ->selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
        ->groupBy('bulan')
        ->get();

    // 🔥 STATUS
    $status = [
        'Berhasil' => $total_berkas,
        'Gagal' => 0
    ];

    return view('dashboard', compact(
        'total_santri',
        'total_berkas',
        'riwayat',
        'perHari',
        'perBulan',
        'status'
    ));
});

// 🔥 CRUD SANTRI
Route::resource('santri', SantriController::class);

// 🔥 OCR
Route::post('/santri/ocr', [SantriController::class, 'ocr'])->name('santri.ocr');

// 🔥 HALAMAN RIWAYAT
Route::get('/berkas', function () {
    $data = Berkas::orderBy('id','desc')->get();
    return view('berkas.index', compact('data'));
});
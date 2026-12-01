<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\BarangController;

Route::get('/jurusan',[JurusanController::class,'index'])
->name('jurusan.index');
Route::get('/jurusan/create',[JurusanController::class,'create'])
->name('jurusan.create');
Route::post('/jurusan', [JurusanController::class, 'store'])
->name('jurusan.store');
Route::get('/jurusan/{jurusan}/edit',[JurusanController::class, 'edit'])
->name('jurusan.edit');
Route::put('/jurusan/{jurusan}',[JurusanController::class, 'update'])
->name('jurusan.update');

// Route::get('/barang', [BarangController::class, 'index']);
// Route::get('/barang/create', [BarangController::class, 'create']);
// Route::post('/barang', [BarangController::class, 'store']);

// Route::get('/matakuliah', [MatakuliahController::class, 'index'])
//     ->name('matakuliah.index');
// Route::get('/matakuliah/create', [MatakuliahController::class, 'create'])
//     ->name('matakuliah.create');
// Route::post('/matakuliah', [MatakuliahController::class, 'store'])
//     ->name('matakuliah.store');
//     Route::get('/matakuliah/{id}', [MatakuliahController::class, 'show'])
//     ->name('matakuliah.show');



// Route::get('/jurusan', [JurusanController::class, 'index']);
// Route::get('/jurusan/{id}', [JurusanController::class, 'show']);

// Route::get('/', function () {
//     return view('welcome');
// });
// Route::get('/produk', [ProdukController::class, 'index']);
// // ->name('produk.index')

// Route::get('/produk/{id}', [ProdukController::class, 'show']);
// ->name('produk.show');
// Route::get('/profil', [MahasiswaController::class, 'profil'])->name('mahasiswa.profil');
// Route::resource('produk', ProdukController::class);
// Route::get('/halo', function () {
// return 'Halo, selamat datang di Laravel 13!';
// });
// Route::get('/waktu', fn () => now()->format('d-m-Y H:i:s'));

// Route::get('/profil/{nama}', function (string $nama) {
// return "Halo, {$nama}!";
// });

// Route::get('/kategori/{nama?}', function (?string $nama = 'semua') {
// return "Menampilkan kategori: {$nama}";
// });

// Route::get('/kelas/{kode}/mahasiswa/{nim}', function (string $kode, string $nim) {

// return "Kelas {$kode}, NIM {$nim}";
// });

// Route::get('/artikel/{id}', function (int $id) {
// return "Artikel nomor {$id}";
// })->whereNumber('id');
// Route::get('/pengguna/{username}', function (string $username) {
// return "Pengguna: {$username}";
// })->whereAlpha('username');
// Route::get('/kode/{kode}', function (string $kode) {
// return "Kode: {$kode}";
// })->where('kode', '[A-Z]{3}[0-9]{2}');
// Coba /artikel/10 (berhasil) dan /artikel/abc (menghasilkan halaman 404.)

// Route::view tidak memerlukan closure
// Route::view('/tentang', 'tentang')->name('tentang');
// Route::get('/kontak', function () {
// return view('kontak', ['email' => 'info@kampus.ac.id']);
// })->name('kontak');

// Route::prefix('admin')->name('admin.')->group(function () {
// Route::get('/dashboard', fn () => 'Dashboard Admin')
// ->name('dashboard'); // URL: /admin/dashboard, nama: admin.dashboard

// Route::get('/pengaturan', fn () => 'Pengaturan Admin')
// ->name('pengaturan'); // URL: /admin/pengaturan, nama: admin.pengaturan
// });

// Hello world
// HEllo world

 // 7 route CRUD sekaligus Data ke view dapat dikirim dengan array (view('a', ['x' => 1])), compact('x'), atau ->with('x', 1). Data formdan query string diambil lewat $request->input('nama') atau $request->query('q').
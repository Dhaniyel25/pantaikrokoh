<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\DeskripsiController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\HomeController;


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

//Route::get('/', function () {
   // return view('welcome');
//});

Route::get('/', [HomeController::class, 'index']);

Route::get('/login',[App\Http\Controllers\AuthController::class, 'index'])->name('auth.index')->middleware('guest');
Route::post('/login',[App\Http\Controllers\AuthController::class, 'verify'])->name('auth.verify');

Route::group(['middleware'=> 'auth:user'], function (){
    Route::prefix('admin')->group(function (){
        Route::get('/',[App\Http\Controllers\DashboardController::class, 'index' ])->name('dashboard.index');
        Route::get('/profile',[App\Http\Controllers\DashboardController::class, 'profile' ])->name('dashboard.profile');
        Route::get('/reset-password',[App\Http\Controllers\DashboardController::class, 'resetPassword'])->name('dashboard.resetPassword');
        Route::post('/reset-password',[App\Http\Controllers\DashboardController::class, 'prosesResetPassword'])->name('dashboard.prosesResetPassword');


        Route::get('/deskripsi', [DeskripsiController::class, 'index'])->name('deskripsi.index');
        Route::get('/deskripsi/tambah', [DeskripsiController::class, 'tambah'])->name('deskripsi.tambah');
        Route::post('/deskripsi/tambah', [DeskripsiController::class, 'prosesTambah'])->name('deskripsi.prosesTambah');
        Route::get('/deskripsi/edit/{id}', [DeskripsiController::class, 'edit'])->name('deskripsi.edit');
        Route::post('/deskripsi/edit/{id}', [DeskripsiController::class, 'prosesEdit'])->name('deskripsi.prosesEdit');
        Route::delete('/deskripsi/{id}', [DeskripsiController::class, 'delete'])->name('deskripsi.delete');

        Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri.index');
        Route::get('/galeri/tambah', [GaleriController::class, 'tambah'])->name('galeri.tambah');
        Route::post('/galeri/tambah', [GaleriController::class, 'prosesTambah'])->name('galeri.prosesTambah');
        Route::get('/galeri/{galeri}/edit', [GaleriController::class, 'edit'])->name('galeri.edit');
        Route::put('/galeri/{galeri}/edit', [GaleriController::class, 'prosesEdit'])->name('galeri.prosesEdit');
        Route::delete('/galeri/{galeri}/delete', [GaleriController::class, 'delete'])->name('galeri.delete');

        Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');
        Route::get('/kontak/tambah', [KontakController::class, 'tambah'])->name('kontak.tambah');
        Route::post('/kontak/tambah', [KontakController::class, 'prosesTambah'])->name('kontak.prosesTambah');
        Route::get('/kontak/edit/{id}', [KontakController::class, 'edit'])->name('kontak.edit');
        Route::post('/kontak/edit/{id}', [KontakController::class, 'prosesEdit'])->name('kontak.prosesEdit');
        Route::delete('/kontak/{id}', [KontakController::class, 'delete'])->name('kontak.delete');

        Route::get('/user',[App\Http\Controllers\UserController::class,'index'])->name('user.index');
        Route::get('/user/tambah',[App\Http\Controllers\UserController::class,'tambah'])->name('user.tambah');
        Route::post('/user/prosesTambah',[App\Http\Controllers\UserController::class,'prosesTambah'])->name('user.prosesTambah');
        Route::get('/user/ubah/{id}',[App\Http\Controllers\UserController::class,'ubah'])->name('user.ubah');
        Route::post('/user/prosesUbah',[App\Http\Controllers\UserController::class,'prosesUbah'])->name('user.prosesUbah');
        Route::get('/user/hapus/{id}',[App\Http\Controllers\UserController::class,'hapus'])->name('user.hapus');
    });

    Route::get('/logout',[App\Http\Controllers\AuthController::class, 'logout'])->name('auth.logout');

});



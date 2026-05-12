<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\BukuController;

Route::get('/', function () {
    //return view('layouts.template');
    return redirect('/beranda');
});

Route::get('/beranda', function () {
    return view('pages.beranda');
});

Route::get('/profil', function () {
    return view('pages.profil');
});

Route::get('/produk-kami', function () {
    return view('pages.produk-kami');
});

Route::get('/tentang-kami', function () {
    return view('pages.tentang-kami');
});

Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');

// CREATE
Route::get('/create', [BukuController::class, 'create'])->name('form-create');
Route::post('/store', [BukuController::class, 'store'])->name('store');

// READ DETAIL DATA
Route::get('/show/{id}/detail-buku', [BukuController::class, 'show'])->name('detail-buku');

// UPDATE DATA
Route::get('/edit/{id}/form-buku', [BukuController::class, 'edit'])->name('edit-buku');
Route::put('/update/{id}/update-buku', [BukuController::class, 'update'])->name('update-buku');


// DELETE DATA
Route::delete('/destroy/{id}/delete-buku', [BukuController::class, 'destroy'])->name('delete-buku');
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/
/*
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/portfolio', [PageController::class, 'portfolio'])->name('portfolio');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

//Route::get('/', [PageController::class, 'sintak'])->name('sintak');

Route::get('/sintak', function () {
    $nama = 'Sania';
    $alamat = 'Jl. Merdeka No. 123, Jakarta';

    //yang dipanggil indexnya bukan variablenya
    //jika data simple pakai compact, jika data banyak pakai array

    // return view('sintak', ['nama' => $nama, 'alamat' => $alamat]);

    // //compact
    // return view('sintak', compact('nama', 'alamat'));

    // //with
    // return view('sintak')->with('nama', $nama);

    $iduser = 123;


});
*/

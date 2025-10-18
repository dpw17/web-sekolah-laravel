<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/profil', 'profil');
Route::view('/visi-misi', 'visi');
Route::view('/berita', 'berita');
Route::view('/kontak', 'kontak');

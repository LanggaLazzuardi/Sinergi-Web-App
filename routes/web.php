<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.index')->name('home');
Route::view('/inovasi', 'pages.inovasi')->name('inovasi');
Route::view('/berita', 'pages.berita')->name('berita');
Route::view('/pelatihan', 'pages.pelatihan')->name('pelatihan');
Route::view('/prestasiAlumni', 'pages.prestasiAlumni')->name('prestasiAlumni');

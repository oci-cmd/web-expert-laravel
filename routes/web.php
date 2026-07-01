<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tentang', function () {
    return view('tentang');
});

Route::get('/kap-profil', function () {
    return view('kap_profil');
});

Route::get('/coa', function () {
    return view('coa');
});

Route::get('/dashboard-keuangan', function () {
    return view('dashboard_keuangan');
});

Route::get('/kalkulator-keuangan', function () {
    $pendapatan = (int) request()->query('pendapatan', 0);
    $beban = (int) request()->query('beban', 0);
    $labaRugi = $pendapatan - $beban;
    return view('kalkulator_keuangan', compact('pendapatan', 'beban', 'labaRugi'));
});

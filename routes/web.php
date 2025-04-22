<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Test', [
        'message' => 'Bienvenue sur Inertia.js avec Vue.js',
    ]);
});

Route::get('/dashboard-admin', function () {
    return view('layout_admin.layout');
})->name('setAdmin.dashboard');

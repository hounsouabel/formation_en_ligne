<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('HomePage', [
        'message' => 'Bienvenue sur Inertia.js avec Vue.js',
    ]);
});

Route::get('/signup', function () {
    return Inertia::render('SignUpPage');
});

Route::get('/login', function () {
    return Inertia::render('LoginPage');
});

Route::get('/formation', function () {
    return Inertia::render('FormationPage');
});

Route::get('/detailformation', function () {
    return Inertia::render('DetailFormation');
});

Route::get('/navbar', function () {
    return Inertia::render('NavBar');
});

Route::get('/formulaire', function () {
    return Inertia::render('Formulaire');
});

Route::get('/contactus', function () {
    return Inertia::render('ContactUs');
});

Route::get('/choixprofile', function () {
    return Inertia::render('ChoixInscription');
});

Route::get('/pdfviewer', function () {
    return Inertia::render('PdfViewer');
});
Route::get('/dashboard-admin', function () {
    return view('layout_admin.layout');
})->name('setAdmin.dashboard');

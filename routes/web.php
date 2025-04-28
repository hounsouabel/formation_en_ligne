<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\Admin\FormateurController;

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

Route::get('/dashboard-trainer', function () {
    return view('layout_trainer.layout');
})->name('setTrainer.dashboard');

// Routes pour CategorieController
Route::controller(CategorieController::class)->group(function() {
    Route::get('admin/categories/index', 'index')->name('categories.index');
    Route::get('/admin/categories/create', 'create')->name('categories.create');
    Route::post('/admin/categories/store', 'store')->name('categories.store');
    Route::get('/admin/categories/{categorie}', 'show')->name('categories.show');
    Route::get('/admin/edit/{id}', 'edit')->name('categories.edit');
    Route::put('/admin/categories/update/{categorie}', 'update')->name('categories.update');
    Route::delete('/admin/categories/delete/{categorie}', 'destroy')->name('categories.destroy');
    });

// Route pour FormateurController
Route::controller(FormateurController::class)->group(function() {
    Route::get('/admin/formateurs/index', 'index')->name('formateurs.index');
    Route::get('/admin/formateurs/create', 'create')->name('formateurs.create');
    Route::post('/admin/formateurs/store', 'store')->name('formateurs.store');
    Route::get('/admin/formateurs/{formateur}/edit', 'edit')->name('formateurs.edit');
    Route::put('/admin/formateurs/{formateur}', 'update')->name('formateurs.update');
    Route::delete('/admin/formateurs/{formateur}', 'destroy')->name('formateurs.destroy');
    });
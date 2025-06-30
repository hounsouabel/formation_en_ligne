<?php

// Removed duplicate use statement
use Inertia\Inertia;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FormateurController;
use App\Http\Controllers\CoursController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\LeçonController;
use App\Http\Controllers\ApprenantController;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Role;
use App\Models\Categorie;
use App\Models\Cours;
use App\Models\Leçon;
use App\Models\Module;
use App\Http\Kernel;
use Illuminate\Support\Facades\Auth;

Route::get('/home', function () {
    return Inertia::render('HomePage', [
        'message' => 'Bienvenue sur Inertia.js avec Vue.js',
    ]);
});

Route::get('/signup', function () {
    return Inertia::render('SignUpPage');
});

Route::get('/login', function () {
    return Inertia::render('LoginPage');
})->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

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

Route::get('/etudiant', function () {
    return Inertia::render('Etudiant');
});

Route::get('/studentvideo', function () {
    return Inertia::render('StudentVideoPlayer');
});

Route::get('/trainervideo', function () {
    return Inertia::render('TrainerVideoPlayer');
});

Route::get('/videocontrols', function () {
    return Inertia::render('VideoControls');
});

Route::get('/userhistory', function () {
    return Inertia::render('UserHistory');
});

Route::get('/certificate', function () {
    return Inertia::render('Certificate');
});

Route::get('/videopage', function () {
    return Inertia::render('VideoPage');
});

Route::get('/liveview', function () { 
    return Inertia::render('LiveView');
});

Route::get('/nolive', function () {
    return Inertia::render('NoLive');
});

Route::get('/categoriecontainer', function () {
    return Inertia::render('CategorieContainer');
});

Route::get('/categoriecontainer/{id}', function ($id) {
    return Inertia::render('CategorieContainer', ['id' => $id]);
});

Route::get('/formationbycategorie', function () {
    return Inertia::render('FormationByCategorie');
});

Route::get('/trainerprofil', function () {
    return Inertia::render('TrainerProfil');
});

Route::get('/chapiterlessons', function () {
    return Inertia::render('ChapiterLessons');
});

Route::get('/visualiseurpdf', function () {
    return Inertia::render('VisualiseurPdf');
});

Route::get('/footer', function () {
    return Inertia::render('Footer');
});

Route::get('/demande-en-revision', function () {
    return Inertia::render('DemandeEnRevision');
});

Route::get('/saisir-code', function () {
    return Inertia::render('SaisirCode');
});
Route::get('/hero', function () {
    return Inertia::render('Hero');
});
Route::get('/heroformation', function () {
    return Inertia::render('HeroFormation');
});
Route::get('/course', function () {
    return Inertia::render('Courses');
});
Route::get('/allcourse', function () {
    return Inertia::render('AllCourses');
});
Route::get('/catégories', function () {
    return Inertia::render('Categories');
});
Route::get('/whyus', function () {
    return Inertia::render('WhyUs');
});
Route::get('/stats', function () {
    return Inertia::render('Stats');
});
Route::get('/CTA', function () {
    return Inertia::render('CTA');
});
Route::get('/testimonial', function () {
    return Inertia::render('Testimonial');
});



Route::get('/dashboard-admin', function () {
    $user = Auth::user();
    if (!$user || !$user->hasRole('Administrateur')) {
        abort(403, 'Accès interdit');
    }
    return view('layout_admin.layout');
})->middleware('auth')->name('setAdmin.dashboard');

Route::get('/dashboard-trainer', function () {
    return view('layout_trainer.layout');
})->middleware('auth')->name('setTrainer.dashboard');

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

// Routes pour le CRUD des cours
Route::resource('cours', CoursController::class);
Route::patch('cours/{id}/publish', [CoursController::class, 'publish'])->name('cours.publish');

Route::resource('modules', ModuleController::class);

// Routes pour le CRUD des leçons
Route::get('lecons/documents', [LeçonController::class, 'index'])->name('leçons.documents.index');
Route::get('lecons/documents/create', [LeçonController::class, 'create'])->name('leçons.documents.create');
Route::post('lecons/documents', [LeçonController::class, 'store'])->name('leçons.documents.store');
Route::get('lecons/documents/{id}/edit', [LeçonController::class, 'edit'])->name('leçons.documents.edit');
Route::put('lecons/documents/{id}', [LeçonController::class, 'update'])->name('leçons.documents.update');
Route::delete('lecons/documents/{id}', [LeçonController::class, 'destroy'])->name('leçons.documents.destroy');

// Leçons vidéos
Route::prefix('lecons/videos')->name('leçons.videos.')->group(function () {
    Route::get('/', [LeçonController::class, 'indexVideos'])->name('index');
    Route::get('/create', [LeçonController::class, 'createVideos'])->name('create');
    Route::post('/', [LeçonController::class, 'storeVideos'])->name('store');
    Route::get('/{id}/edit', [LeçonController::class, 'editVideo'])->name('edit');
    Route::put('/{id}', [LeçonController::class, 'updateVideo'])->name('update');
    Route::delete('/{id}', [LeçonController::class, 'destroyVideo'])->name('destroy');
});

// Leçons lives
Route::prefix('lecons/lives')->name('leçons.lives.')->group(function () {
    Route::get('/', [LeçonController::class, 'indexLives'])->name('index');
    Route::get('/create', [LeçonController::class, 'createLive'])->name('create');
    Route::post('/', [LeçonController::class, 'storeLive'])->name('store');
    Route::delete('/{id}', [LeçonController::class, 'destroyLive'])->name('destroy');
    Route::patch('/{id}/publish', [LeçonController::class, 'publishLive'])->name('publish');
});
Route::get('/live', [LeçonController::class, 'frontLives'])->name('live');

Route::post('/register-apprenant', [ApprenantController::class, 'register'])->name('apprenant.register');

// Route pour la connexion
Route::post('/api/login', [AuthController::class, 'login'])->name('api.login');
Route::post('/verify-code', [AuthController::class, 'verifyCode']);

// Route pour la déconnexion
Route::post('/api/logout', [AuthController::class, 'logout'])->name('api.logout');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// Routes pour le FormateurController
Route::post('/api/formateurs/register', [FormateurController::class, 'register'])->name('formateurs.register');
Route::post('/api/formateurs/{id}/upload-files', [FormateurController::class, 'uploadFiles'])->name('formateurs.upload-files');
Route::get('/api/formateurs/{id}/files/{type}', [FormateurController::class, 'showFile'])->name('formateurs.show-file');
Route::get('/admin/formateurs', [FormateurController::class, 'index'])->name('formateurs.index');
Route::post('/admin/formateurs/{id}/accepter', [FormateurController::class, 'accepterDemande'])->name('formateurs.accepter');
Route::post('/admin/formateurs/{id}/refuser', [FormateurController::class, 'refuserDemande'])->name('formateurs.refuser');
Route::delete('/formateurs/{id}', [FormateurController::class, 'deleteFormateur'])->name('formateurs.destroy');
Route::get('/admin/apprenants', [ApprenantController::class, 'index'])->name('apprenants.index');


Route::get('/api/categories', function () {
    return \App\Models\Categorie::withCount(['cours as cours_count' => function ($query) {
        $query->where('is_published', true);
    }])->get();
});

Route::get('/api/categories/{id}', function ($id) {
    return Categorie::findOrFail($id);
});

Route::get('/api/categories/{id}/cours', function ($id) {
    return Cours::with('user')
        ->where('categorie_id', $id)
        ->where('is_published', true)
        ->get();
});

Route::get('/cour/{id}', function ($id) {
    $cour = Cours::with(['user', 'module'])->findOrFail($id);
    return Inertia::render('DetailFormation', [
        'cour' => $cour
    ]);
});

Route::get('/categoriecontainer/{id}', function ($id) {
    // Optionnel : tu peux charger la catégorie ici si besoin
    return Inertia::render('CategorieContainer', [
        'id' => $id
    ]);
});

Route::get('/course/{courseId}/module/{moduleId}/lessons', function ($courseId, $moduleId) {
    $course = \App\Models\Cours::findOrFail($courseId);
    $module = \App\Models\Module::with('lecons')->findOrFail($moduleId);
    $category = $course->categorie;
    return Inertia::render('ChapiterLessons', [
        'cour' => $course,
        'module' => $module,
        'categorie' => $category,
    ]);
});

Route::get('/lecon/document/{id}', function ($id) {
    $lecon = Leçon::findOrFail($id);
    return Inertia::render('LessonDocumentView', [
        'lecon' => $lecon
    ]);
})->name('lecon.document.view');

Route::get('/lecon/video/{id}', function ($id) {
    $lecon = Leçon::with('module', 'cour')->findOrFail($id);
    $module = $lecon->module()->with('lecons')->first();
    $cour = $lecon->cour;
    // Filtrer les vidéos du module
    $videos = $module->lecons->where('contenu', 'video')->values();
    // Durée totale des vidéos du module
    $totalDuration = $videos->reduce(function($carry, $video) {
        // Suppose que $video->duree est au format "01h12min00s"
        if (preg_match('/(\d{2})h(\d{2})min(\d{2})s/', $video->duree, $m)) {
            $carry += ($m[1] * 60) + $m[2] + ($m[3] > 0 ? 1 : 0);
        }
        return $carry;
    }, 0);
    // Progression simulée (à remplacer par la vraie logique)
    $videos = $videos->map(function($v) {
        $v->progress = rand(0, 100);
        return $v;
    });
    return Inertia::render('VideoPage', [
        'lecon' => $lecon,
        'module' => $module,
        'cour' => $cour,
        'videos' => $videos,
        'totalDuration' => $totalDuration,
    ]);
})->name('lecon.video.view');


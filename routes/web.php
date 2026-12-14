<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CommandeFournisseurController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\MouvementMineraiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReleveForageController;
use App\Http\Controllers\StockController;
use Illuminate\Support\Facades\Route;

// Routes publiques front-office
Route::get('/', [FrontController::class, 'home'])->name('front.home');
Route::get('/nos-sites', [FrontController::class, 'sites'])->name('front.sites');
Route::get('/nos-sites/{site}', [FrontController::class, 'showSite'])->name('front.sites.show');
Route::get('/equipe', [FrontController::class, 'equipe'])->name('front.equipe');
Route::get('/actualites', [FrontController::class, 'actualites'])->name('front.actualites');
Route::get('/actualites/{actualite}', [FrontController::class, 'showActualite'])->name('front.actualites.show');
Route::get('/rapports-environnementaux', [FrontController::class, 'rapports'])->name('front.rapports');
Route::get('/rapports-environnementaux/{rapport}/telecharger', [FrontController::class, 'telechargerRapport'])->name('front.rapports.download');
Route::get('/contact', [FrontController::class, 'contact'])->name('front.contact');
Route::post('/contact', [FrontController::class, 'storeContact'])->name('front.contact.store');
Route::get('/partenaires', [FrontController::class, 'partenaires'])->name('front.partenaires');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Profil utilisateur
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Administration Utilisateurs & Habilitations
Route::middleware(['auth', 'permission:users.view'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');

        Route::middleware('permission:users.manage')->group(function () {
            Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
            Route::post('/users', [UserController::class, 'store'])->name('users.store');
            Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
            Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
            Route::patch('/users/{user}/toggle-actif', [UserController::class, 'toggleActif'])->name('users.toggle-actif');
        });
    });

// Gestion avancée Stocks & Mouvements
Route::middleware(['auth', 'permission:stocks.view'])->group(function () {
    Route::get('/stocks', [StockController::class, 'index'])->name('stocks.index');

    Route::middleware('permission:stocks.manage')->group(function () {
        Route::post('/stocks/articles', [StockController::class, 'storeArticle'])->name('stocks.articles.store');
        Route::post('/stocks/articles/{article}/mouvement', [StockController::class, 'enregistrerMouvement'])->name('stocks.mouvement');
    });
});

// Gestion avancée Achats & Réception automatique en stock
Route::middleware(['auth', 'permission:achats.view'])->group(function () {
    Route::get('/achats', [CommandeFournisseurController::class, 'index'])->name('achats.index');

    Route::post('/achats', [CommandeFournisseurController::class, 'store'])
        ->middleware('permission:achats.create')
        ->name('achats.store');

    Route::patch('/achats/{commande}/valider', [CommandeFournisseurController::class, 'valider'])
        ->middleware('permission:achats.validate')
        ->name('achats.valider');

    Route::patch('/achats/{commande}/receptionner', [CommandeFournisseurController::class, 'receptionner'])
        ->middleware('permission:achats.receive')
        ->name('achats.receptionner');
});

// Forages & Capteurs
Route::middleware(['auth', 'permission:releves.view'])->group(function () {
    Route::get('/releves/export-csv', [ReleveForageController::class, 'exportCsv'])->name('releves.export');
    Route::get('/releves', [ReleveForageController::class, 'index'])->name('releves.index');

    Route::middleware('permission:releves.create')->group(function () {
        Route::get('/releves/create', [ReleveForageController::class, 'create'])->name('releves.create');
        Route::post('/releves', [ReleveForageController::class, 'store'])->name('releves.store');
        Route::post('/releves/{releve}/mesures', [ReleveForageController::class, 'storeMesure'])->name('releves.mesures.store');
    });

    Route::get('/releves/{releve}', [ReleveForageController::class, 'show'])->name('releves.show');

    Route::middleware('permission:releves.edit')->group(function () {
        Route::get('/releves/{releve}/edit', [ReleveForageController::class, 'edit'])->name('releves.edit');
        Route::put('/releves/{releve}', [ReleveForageController::class, 'update'])->name('releves.update');
    });

    Route::delete('/releves/{releve}', [ReleveForageController::class, 'destroy'])
        ->middleware('permission:releves.delete')
        ->name('releves.destroy');
});

// Minerai & Transports
Route::middleware(['auth', 'permission:transports.view'])->group(function () {
    Route::get('/mouvements-minerai', [MouvementMineraiController::class, 'index'])
        ->name('mouvements-minerai.index');
    Route::get('/mouvements-minerai/{mouvementMinerai}/bon-pdf', [MouvementMineraiController::class, 'telechargerBonPdf'])
        ->name('mouvements-minerai.bon-pdf');

    Route::middleware('permission:transports.manage')->group(function () {
        Route::get('/mouvements-minerai/create', [MouvementMineraiController::class, 'create'])
            ->name('mouvements-minerai.create');
        Route::post('/mouvements-minerai', [MouvementMineraiController::class, 'store'])
            ->name('mouvements-minerai.store');
        Route::get('/mouvements-minerai/{mouvementMinerai}/edit', [MouvementMineraiController::class, 'edit'])
            ->name('mouvements-minerai.edit');
        Route::put('/mouvements-minerai/{mouvementMinerai}', [MouvementMineraiController::class, 'update'])
            ->name('mouvements-minerai.update');
        Route::delete('/mouvements-minerai/{mouvementMinerai}', [MouvementMineraiController::class, 'destroy'])
            ->name('mouvements-minerai.destroy');
    });
});

require __DIR__.'/auth.php';

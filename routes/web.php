<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\ChariotController;
use App\Http\Controllers\Admin\ProduitController;
use App\Http\Controllers\Admin\ClotureController as AdminClotureController;
use App\Http\Controllers\Admin\ComptabiliteController as AdminComptabiliteController;
use App\Http\Controllers\Admin\GerantController;
use App\Http\Controllers\Admin\DepenseController;
use App\Http\Controllers\Admin\AchatController;
use App\Http\Controllers\Gerant\DashboardController as GerantDashboard;
use App\Http\Controllers\Gerant\ClotureController as GerantClotureController;
use App\Http\Controllers\Gerant\ProduitChariotController;
use App\Http\Controllers\Gerant\ComptabiliteController as GerantComptabiliteController;
use App\Http\Controllers\Gerant\CaisseController;

Route::get('/', function () {
    return view('welcome');
});

// ---- Auth ----
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});


Route::get('/dashboard', function () {
      if (auth()->check()) {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('gerant.dashboard');
    }
     return redirect()->route('dashboard');

})->middleware(['auth', 'verified'])->name('dashboard');


// ---- Espace Admin ----
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

        // Chariots (CRUD complet)
        Route::resource('chariots', ChariotController::class);

        // Gérants (création + gestion identifiants)
        Route::get('/gerants', [GerantController::class, 'index'])->name('gerants.index');
        Route::get('/gerants/create', [GerantController::class, 'create'])->name('gerants.create');
        Route::post('/gerants', [GerantController::class, 'store'])->name('gerants.store');
        Route::get('/gerants/{gerant}/edit', [GerantController::class, 'edit'])->name('gerants.edit');
        Route::put('/gerants/{gerant}', [GerantController::class, 'update'])->name('gerants.update');
        Route::delete('/gerants/{gerant}', [GerantController::class, 'destroy'])->name('gerants.destroy');
        Route::post('/gerants/{gerant}/reset-password', [GerantController::class, 'resetPassword'])
            ->name('gerants.reset-password');

        // Produits (catalogue global)
        Route::resource('produits', ProduitController::class)->except(['show']);

        // Achats
        Route::resource('achats', AchatController::class)->except(['show']);

        // Dépenses admin
        Route::get('/depenses', [DepenseController::class, 'index'])->name('depenses.index');
        Route::get('/depenses/create', [DepenseController::class, 'create'])->name('depenses.create');
        Route::post('/depenses', [DepenseController::class, 'store'])->name('depenses.store');
        Route::get('/depenses/{depense}/edit', [DepenseController::class, 'edit'])->name('depenses.edit');
        Route::put('/depenses/{depense}', [DepenseController::class, 'update'])->name('depenses.update');
        Route::delete('/depenses/{depense}', [DepenseController::class, 'destroy'])->name('depenses.destroy');
        
        // Clôtures (consultation + validation/rejet)
        Route::get('/clotures', [AdminClotureController::class, 'index'])->name('clotures.index');
        Route::get('/clotures/{cloture}', [AdminClotureController::class, 'show'])->name('clotures.show');
        Route::post('/clotures/{cloture}/valider', [AdminClotureController::class, 'valider'])->name('clotures.valider');
        Route::post('/clotures/{cloture}/rejeter', [AdminClotureController::class, 'rejeter'])->name('clotures.rejeter');

        // Notifications
        Route::get('/notifications', [AdminDashboard::class, 'notifications'])->name('notifications.index');
        Route::post('/notifications/{id}/read', [AdminDashboard::class, 'marquerLue'])->name('notifications.read');
        
        // Comptabilité
        Route::get('/comptabilite', [AdminComptabiliteController::class, 'index'])->name('comptabilite.index');
        });

// ---- Espace Gérant ----
Route::middleware(['auth', 'role:gerant'])->prefix('gerant')->name('gerant.')->group(function () {
    
        Route::get('/dashboard', [GerantDashboard::class, 'index'])->name('dashboard');

        // Clôtures journalières (CRUD sa propre clôture)
        Route::get('/clotures', [GerantClotureController::class, 'index'])->name('clotures.index');
        Route::get('/clotures/create', [GerantClotureController::class, 'create'])->name('clotures.create');
        Route::post('/clotures', [GerantClotureController::class, 'store'])->name('clotures.store');
        Route::get('/clotures/{cloture}', [GerantClotureController::class, 'show'])->name('clotures.show');
        Route::get('/clotures/{cloture}/edit', [GerantClotureController::class, 'edit'])->name('clotures.edit');
        Route::put('/clotures/{cloture}', [GerantClotureController::class, 'update'])->name('clotures.update');

        // Produits de son chariot (activation/désactivation + prix override)
        Route::get('/produits', [ProduitChariotController::class, 'index'])->name('produits.index');
        Route::get('/produits/{produit}/edit', [ProduitChariotController::class, 'edit'])->name('produits.edit');
        Route::put('/produits/{produit}', [ProduitChariotController::class, 'update'])->name('produits.update');
        Route::delete('/produits/{produit}', [ProduitChariotController::class, 'detach'])->name('produits.detach');

        // Caisse
        Route::get('/caisse', [CaisseController::class, 'index'])->name('caisse.index');
        Route::post('/caisse/ventes', [CaisseController::class, 'store'])->name('caisse.ventes.store');
        Route::post('/caisse/ventes/{vente}/annuler', [CaisseController::class, 'annuler'])->name('caisse.ventes.annuler');
        Route::delete('/caisse/ventes/{vente}', [CaisseController::class, 'destroy'])->name('caisse.ventes.destroy');

        // Comptabilité (consultation de ses propres clôtures validées)
        Route::get('/comptabilite', [GerantComptabiliteController::class, 'index'])->name('comptabilite.index');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
    

require __DIR__.'/auth.php';

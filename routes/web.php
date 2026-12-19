<?php

use App\Http\Controllers\DemandeController;
use App\Http\Controllers\PhotoDemandeController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'accueil'])->name('accueil');
Route::get('/qui-sommes-nous', [SiteController::class, 'quiSommesNous'])->name('qui-sommes-nous');
Route::get('/nos-services', [SiteController::class, 'services'])->name('services');
Route::get('/nos-services/{service:slug}', [SiteController::class, 'service'])->name('service');
Route::get('/demander-un-avis', [DemandeController::class, 'create'])->name('demande');
Route::post('/demander-un-avis', [DemandeController::class, 'store'])->name('demande.envoyer')->middleware('throttle:20,60');
Route::get('/mentions-legales', [SiteController::class, 'legal'])->defaults('cle', 'mentions-legales')->name('mentions-legales');
Route::get('/politique-de-confidentialite', [SiteController::class, 'legal'])->defaults('cle', 'politique-de-confidentialite')->name('confidentialite');
Route::get('/plaquette', [SiteController::class, 'plaquette'])->name('plaquette');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots']);

// Photos jointes aux demandes : privées, lien signé + session administrateur
Route::get('/admin/demandes/photos/{photo}', PhotoDemandeController::class)
    ->middleware(['signed', 'auth'])->name('admin.demande-photo');

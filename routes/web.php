<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\loginController;
use App\Http\Controllers\AccueilController;
use App\Http\Controllers\Admin\FlashInfoController;
use App\Http\Controllers\Admin\EvenementController;
use App\Http\Controllers\Admin\ActualiteController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\Admin\MediaController;

Route::get('/admin', [DashboardController::class, 'index'])
    ->name('admin.dashboard');


Route::get('/presentation', [PagesController::class, 'presentation'])->name('presentation');
Route::get('/media', [PagesController::class, 'media'])->name('media');
Route::get('/contact', [PagesController::class, 'contact'])->name('contact');
Route::get('/president', [PagesController::class, 'president'])->name('president');
Route::get('/secretariat', [PagesController::class, 'secretariat'])->name('secretariat');
Route::get('/snam', [PagesController::class, 'snam'])->name('snam');
Route::get('/directoire', [PagesController::class, 'directoire'])->name('directoire');


Route::get('/login', [loginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [loginController::class, 'login']);
Route::post('/logout', [loginController::class, 'logout'])->name('logout');

Route::resource('evenements', EvenementController::class);

Route::get('/evenement/{evenement}', [EvenementController::class, 'page_detail_evenement'])->name('evenement.detail');
Route::get('/actualite/{actualite}', [ActualiteController::class, 'page_detail_actualite'])->name('actualite.detail');

Route::resource('actualites', ActualiteController::class);
Route::resource('flash-infos', FlashInfoController::class);
Route::resource('messages', MessageController::class);
Route::resource('agendas', AgendaController::class);
Route::resource('medias', MediaController::class);
Route::post('medias/{image}/delete', [MediaController::class, 'deleteImage'])->name('media-image.delete');
Route::post('medias/reorder', [MediaController::class, 'reorderImages'])->name('media.reorder');
// Route côté client
Route::get('/galerie/{media}', [MediaController::class, 'show'])
    ->name('galerie.show');

Route::get('/galerie', [MediaController::class, 'galerie'])
    ->name('galerie.index');


Route::POST('/make_all_read', [MessageController::class, 'make_all_read'])->name('make_all_read');
Route::get('/', [AccueilController::class, 'index'])->name('accueil');












<?php

use App\Http\Controllers\PaiementController;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Support\Facades\Route;

// Pages
Route::view('/', 'accueil');
Route::view('/admin', 'admin');
Route::view('/boissons', 'boissons');
Route::view('/compte', 'compte');
Route::view('/connexion', 'connexion');
Route::view('/conserves-bocaux', 'conserves-bocaux');
Route::view('/contact', 'contact');
Route::view('/details-categorie', 'details-categorie');
Route::view('/epices-condiments', 'epices-condiments');
Route::view('/feculents-cereales', 'feculents-cereales');
Route::view('/fruits-legumes', 'fruits-legumes');
Route::view('/hygiene', 'hygiene');
Route::view('/panier', 'panier');
Route::view('/produits', 'produits');
Route::view('/produits-frais', 'produits-frais');
Route::view('/produits-menagers', 'produits-menagers');
Route::view('/produits-surgeles', 'produits-surgeles');
Route::view('/snacks-biscuits', 'snacks-biscuits');
Route::view('/viandes-proteines', 'viandes-proteines');

// Paiement Stripe (remplace les fonctions Netlify)
Route::controller(PaiementController::class)
    ->withoutMiddleware(PreventRequestForgery::class)
    ->group(function () {
        Route::post('/paiement/creer', 'creer');
        Route::get('/paiement/verifier', 'verifier');
        Route::post('/stripe/webhook', 'webhook');
    });

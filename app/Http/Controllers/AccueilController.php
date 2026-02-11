<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Actualite;
use App\Models\Evenement;
use App\Models\FlashInfo;
use App\Models\Media;

class AccueilController extends Controller
{
    
  public function index()
{
    // On récupère uniquement celles pour le carrousel
    $slides = Actualite::where('est_dans_carrousel', true)
                ->orderBy('date_actualite', 'desc')
                ->take(5) // On en prend jusqu'à 5 pour le slider
                ->get();

    // On récupère toutes les actualités pour la liste latérale
    $actualites = Actualite::orderBy('date_actualite', 'desc')
                ->take(10)
                ->get();

    // On récupère les 3 derniers événements
    $evenements = Evenement::orderBy('date_evenement', 'asc')
                ->take(3)
                ->get();

    return view('Accueil', compact('slides', 'actualites', 'evenements'));
}
}

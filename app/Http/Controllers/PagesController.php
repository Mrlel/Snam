<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Media;
use App\Models\Actualite;
use App\Models\Evenement;

class PagesController extends Controller
{
    
    public function presentation()
    {
        return view('Pages.presentation');
    }
    
    public function media()
    {
        // Récupérer tous les médias avec leurs événements
        $medias = Media::with('images')->latest()->get();

        // Récupérer les actualités pour la section articles
        $actualites = Actualite::orderBy('date_actualite', 'desc')
            ->take(6)
            ->get();

        // Récupérer les événements pour la section événements
        $evenements = Evenement::orderBy('date_evenement', 'desc')
            ->take(6)
            ->get();

        return view('Pages.mediatheque', compact('medias', 'actualites', 'evenements'));
    }
    
    public function contact()
    {
        return view('Pages.contact');
    }


    public function president()
    {
        return view('Pages.mots.president');
    }

    public function secretariat()
    {
        return view('Pages.mots.secretaire');
    }
    
    public function snam()
    {
        return view('Pages.mots.snam');
    }
    
    public function directoire()
    {
        return view('Pages.mots.directoire');
    }
    
}
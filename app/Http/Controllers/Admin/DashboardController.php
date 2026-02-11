<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FlashInfo;
use App\Models\Evenement;
use App\Models\Actualite;
use App\Models\Media;

class DashboardController extends Controller
{
    
    public function index()
    {

        $nb_medias = Media::count();
        $nb_actualites = Actualite::count();
        $nb_evenements = Evenement::count();
        $nb_flashinfos = FlashInfo::count();

        return view('admin.dashboard', compact('nb_medias', 'nb_actualites', 'nb_evenements', 'nb_flashinfos'));
    }
}

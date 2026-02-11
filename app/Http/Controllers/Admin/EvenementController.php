<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Evenement;
use App\Models\Actualite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class EvenementController extends Controller
{
    public function index()
    {
        $evenements = Evenement::latest()->paginate(10);
        return view('admin.evenements.index', compact('evenements'));
    }

    public function create()
    {
        return view('admin.evenements.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'titre' => 'required|string',
            'libelle' => 'required|string',
            'description' => 'required|string',
            'date_evenement' => 'required|date',
            'lieu' => 'required|string',
            'heure_debut' => 'required',
            'heure_fin' => 'required',
            'archiver' => 'nullable|boolean'
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('evenements', 'public');
        }

        $data['est_dans_carrousel'] = $request->has('est_dans_carrousel');

        Evenement::create($data);

        return redirect()->route('evenements.index')
            ->with('success', 'Événement ajouté avec succès');
    }

    public function edit(Evenement $evenement)
    {
        return view('admin.evenements.edit', compact('evenement'));
    }

    public function update(Request $request, Evenement $evenement)
    {
        $data = $request->validate([
            'type' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'titre' => 'required|string',
            'libelle' => 'required|string',
            'description' => 'required|string',
            'date_evenement' => 'required|date',
            'lieu' => 'required|string',
            'heure_debut' => 'required',
            'heure_fin' => 'required',
            'archiver' => 'nullable|boolean'
        ]);

        if ($request->hasFile('image')) {
            if ($evenement->image) {
                Storage::disk('public')->delete($evenement->image);
            }
            $data['image'] = $request->file('image')->store('evenements', 'public');
        }

        $data['archiver'] = $request->has('archiver');

        $evenement->update($data);

        return redirect()->route('evenements.index')
            ->with('success', 'Événement modifié avec succès');
    }

    public function destroy(Evenement $evenement)
    {
        if ($evenement->image) {
            Storage::disk('public')->delete($evenement->image);
        }

        $evenement->delete();

        return back()->with('success', 'Événement supprimé');
    }


    public function page_detail_evenement(Evenement $evenement)
    {
        $evenements = Evenement::orderBy('date_evenement', 'desc')->get();
        $actualites = Actualite::orderBy('date_actualite', 'desc')->take(5)->get();
        return view('pages.evenement_detail', compact('evenement', 'evenements', 'actualites'));
    }
    
}

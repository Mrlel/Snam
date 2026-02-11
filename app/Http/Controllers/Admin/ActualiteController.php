<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Actualite;
use App\Models\Evenement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ActualiteController extends Controller
{
    public function index()
    {
        $actualites = Actualite::latest()->paginate(10);
        return view('admin.actualites.index', compact('actualites'));
    }

    public function create()
    {
        return view('admin.actualites.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'categorie' => 'required|string',
            'image' => 'required|image|max:2048',
            'titre' => 'required|string',
            'libelle' => 'required|string',
            'description' => 'required|string',
            'date_actualite' => 'required|date',
            'est_dans_carrousel' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('actualites', 'public');
        }

        $data['est_dans_carrousel'] = $request->has('est_dans_carrousel');

        Actualite::create($data);

        return redirect()->route('actualites.index')
            ->with('success', 'Actualité ajoutée avec succès');
    }

    public function edit(Actualite $actualite)
    {
        return view('admin.actualites.edit', compact('actualite'));
    }

    public function update(Request $request, Actualite $actualite)
    {
        $data = $request->validate([
            'categorie' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'titre' => 'required|string',
            'libelle' => 'required|string',
            'description' => 'required|string',
            'date_actualite' => 'required|date',
            'est_dans_carrousel' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($actualite->image) {
                Storage::disk('public')->delete($actualite->image);
            }
            $data['image'] = $request->file('image')->store('actualites', 'public');
        }

        $actualite->update($data);

        return redirect()->route('actualites.index')
            ->with('success', 'Actualité modifiée avec succès');
    }

    public function destroy(Actualite $actualite)
    {
        if ($actualite->image) {
            Storage::disk('public')->delete($actualite->image);
        }

        $actualite->delete();

        return back()->with('success', 'Actualité supprimée');
    }

    public function page_detail_actualite(Actualite $actualite)
    {
        $actualites = Actualite::orderBy('date_actualite', 'desc')->take(5)->get();
        $evenements = Evenement::orderBy('date_evenement', 'desc')->take(5)->get();
        return view('pages.actualite_detail', compact('actualite', 'actualites', 'evenements'));
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FlashInfo;
use Illuminate\Http\Request;

class FlashInfoController extends Controller
{
    public function index()
    {
        $flashInfos = FlashInfo::latest()->paginate(10);
        return view('admin.flashinfos.index', compact('flashInfos'));
    }

    public function create()
    {
        return view('flash-infos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'contenu' => 'required|string',
            'statut'  => 'required|boolean',
        ]);


        FlashInfo::create($request->only('contenu','statut'));

        return redirect()
            ->route('flash-infos.index')
            ->with('success','Flash info créée avec succès');
    }

    public function edit(FlashInfo $flashInfo)
    {
        return view('flash-infos.edit', compact('flashInfo'));
    }

    public function update(Request $request, FlashInfo $flashInfo)
    {
        $request->validate([
            'contenu' => 'required|string',
            'statut'  => 'required|boolean',
        ]);

        $flashInfo->update($request->only('contenu','statut'));

        return redirect()
            ->route('flash-infos.index')
            ->with('success','Flash info mise à jour');
    }

    public function destroy(FlashInfo $flashInfo)
    {
        $flashInfo->delete();

        return redirect()
            ->route('flash-infos.index')
            ->with('success','Flash info supprimée');
    }
}

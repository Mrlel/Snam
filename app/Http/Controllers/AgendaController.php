<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Agenda;

class AgendaController extends Controller
{
    
    public function index()
    {
        $agendas = Agenda::orderBy('event_date', 'asc')->get();
        return view('admin.agendas', compact('agendas'));
    }

        public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date'  => 'required|date',
            'publier'     => 'nullable|boolean',
        ]);

        $validated['publier'] = $request->has('publier');

        Agenda::create($validated);

        return redirect()->back()->with('success', 'Agenda créé avec succès.');
    }


    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date'  => 'required|date',
            'publier'     => 'nullable|boolean',
        ]);

        $agenda = Agenda::findOrFail($id);

        $agenda->update($validated);

        return redirect()
            ->route('agendas.index')
            ->with('success', 'Agenda mis à jour avec succès.');
    }


    public function destroy($id)
    {
        $agenda = Agenda::findOrFail($id);
        $agenda->delete();

        return redirect()->route('agendas.index')->with('success', 'Agenda deleted successfully.');
    }
    
}

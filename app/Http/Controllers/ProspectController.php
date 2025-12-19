<?php

namespace App\Http\Controllers;

use App\Models\Prospect;
use Illuminate\Http\Request;

class ProspectController extends Controller
{
public function index()
{
    $prospects = Prospect::all(); 
    return view('prospects.index', compact('prospects'));
}

       public function store(Request $request)
{
    $data = $request->validate([
        'demande' => 'required|in:Visiteur,Demande en ligne,Prospect Whatsapp,Google Sheet',
        'nom' => 'required|string',
        'prenom' => 'required|string',
        'sexe' => 'required|in:Masculin,Feminin',
        'date_naissance' => 'nullable|date',
        'cin' => 'nullable|string',
        'canal' => 'nullable|in:Flayer,Reseaux sociaux,Centre appel,BAO,Bouche a oreille',
        'responsable' => 'nullable|string',
        'info1' => 'nullable|string',
        'info2' => 'nullable|string',
        'note' => 'nullable|string',
        'email' => 'nullable|email',
        'tel' => 'nullable|string',
        'whatsapp' => 'nullable|string',
        'ville' => 'nullable|string',
        'adresse' => 'nullable|string',
    ]);

    Prospect::create($data);

    return redirect()->back()->with('success', 'Prospect ajouté avec succès!');
}

}

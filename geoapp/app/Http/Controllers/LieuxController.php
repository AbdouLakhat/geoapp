<?php

namespace App\Http\Controllers;

use App\Models\Lieuxmodel;
use App\Models\Type;
use Illuminate\Http\Request;

class LieuxController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lieux = Lieuxmodel::paginate(5);
        return view('lieux.index',['lieux'=>$lieux]);
    }
    public function carte()
    {
        $lieux = Lieuxmodel::with('type')->get();
        $types = Type::orderBy('libelle')->get();
        return view('lieux.carte', compact('lieux', 'types'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $types = Type::all();
        return view('lieux.create', compact('types'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'type' => 'required|exists:types,id',
        ]);

        $lieu = new Lieuxmodel();
        $lieu->nom       = $request->input('nom');
        $lieu->latitude  = $request->input('latitude');
        $lieu->longitude = $request->input('longitude');
        $lieu->type_id   = $request->input('type');


        $lieu->save();

        return redirect()->route('lieux.index')->with('success', "Lieu ajouté avec succès");
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $lieu = Lieuxmodel::findOrFail($id);
        return view('lieux.show', compact('lieu'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $lieu = Lieuxmodel::findOrFail($id);
        return view('lieux.edit', compact('lieu'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $lieu = Lieuxmodel::findOrFail($id);
        $lieu->nom       = $request->input('nom');
        $lieu->latitude  = $request->input('latitude');
        $lieu->longitude = $request->input('longitude');
        $lieu->type_id   = $request->input('type');
        $lieu->save();

        return redirect()->route('lieux.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $lieu = Lieuxmodel::findOrFail($id);
        $lieu->delete();

        return redirect()->route('lieux.index')->with('error', " lieux supprimé avec succé");
    }
}

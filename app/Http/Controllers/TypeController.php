<?php

namespace App\Http\Controllers;

use App\Models\Lieuxmodel;

use Illuminate\Http\Request;
use App\Models\Type;

class TypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $type = Type::paginate(5);
        return view('type.index', compact('type'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('type.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'libelle' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif'
        ]);
        $t = new Type();
        $path = $request->file('image')->store('images', 'public');
        $t->libelle    = $request->input('libelle');
        $t->image= $path;
        $t->save();
        return redirect()->route('type.index')->with('success', " type ajouté avec succé");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id,Request $request)
    {
        $t = Type::findOrFail($id);
        $t->libelle     = $request->input('libelle');

        return redirect()->route('type.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $t = Type::findOrFail($id);

        return view('type.edit', compact('t'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $t = Type::findOrFail($id);
        $path = $request->file('image')->store('images', 'public');
        $t->image = $path;
        $t->libelle     = $request->input('libelle');
        $t->save();

        return redirect()->route('type.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $t = Type::findOrFail($id);
        $t->delete();

        return redirect()->route('type.index')->with('error', " type supprimé avec succé");
    }
    public function lieux(string $id)
    {
        $type = Type::findOrFail($id);   // Cherche le type par ID
        $lieux = $type->lieux;           // Récupère tous les lieux de ce type
        return view('type.lieupartype', compact('type', 'lieux')); // Envoie à la vue
    }
}

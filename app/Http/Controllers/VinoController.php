<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vino;
use App\Models\Podrum;

class VinoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $vina = Vino::with('podrum')->get();

    return view('vina.index', compact('vina'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    $podrumi = Podrum::all();

    return view('vina.create', compact('podrumi'));
}

    /**
     * Store a newly created resource in storage.
     */
    

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vino $vino)
{
    $request->validate([

        'naziv' => 'required',

        'vrsta' => 'required',

        'cijena' => 'required|numeric'

    ]);

    $vino->update($request->all());

    return redirect()
        ->route('vina.index')
        ->with('success', 'Vino ažurirano!');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vino $vino)
{
    $vino->delete();

    return redirect()
        ->route('vina.index')
        ->with('success', 'Vino obrisano!');
}
    public function store(Request $request)
{
    $request->validate([

        'naziv' => 'required|string|max:100',

        'vrsta' => 'required|string|max:50',

        'cijena' => 'required|numeric|min:1',

        'podrum_id' => 'required|exists:podrums,id'

    ]);

    Vino::create($request->all());

    return redirect()
        ->route('vina.index')
        ->with('success', 'Vino uspješno dodano!');
}
}

<?php

namespace App\Http\Controllers;

use App\Models\pengguna_asset;
use App\Models\perawatan;
use App\Models\periperal_tables;
use Illuminate\Http\Request;

class PerawatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $perawatan = perawatan::with(['asset', 'periperal'])->paginate(10);
        return view('maintenance.index', compact('perawatan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $assets = pengguna_asset::all();
        $periperals = periperal_tables::all();

        return view('maintenance.create', compact('assets', 'periperals'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'pengguna_asset_id' => 'nullable',
            'periperal_id' => 'nullable',
            'perawatan' => 'required|string',
            'kondisi' => 'required'
        ]);

        perawatan::create([
            'pengguna_asset_id' => $request->pengguna_asset_id,
            'periperal_id' => $request->periperal_id,
            'perawatan' => $request->perawatan,
        ]);

        periperal_tables::update([
            'kondisi_baik' => $request->kondisi,
        ]);
        return redirect()
            ->route('maintenance.index')
            ->with('success', 'Data perawatan berhasil ditambahkan');
    }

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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

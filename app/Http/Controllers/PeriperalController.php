<?php

namespace App\Http\Controllers;

use App\Models\cat_asset;
use App\Models\pengguna_asset;
use App\Models\periperal_tables;
use Illuminate\Http\Request;

class PeriperalController extends Controller
{
    public function index()
    {
        $periperals = periperal_tables::with(['penggunaAsset','category'])->paginate(8);
        return view('periperal.index', compact('periperals'));
    }

    public function create()
    {
        $assets = pengguna_asset::all();
        $categories = cat_asset::all();
        return view('periperal.create', compact('assets','categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pengguna_asset_id' => 'required',
            'jenis_cat' => 'required',
            'nama_perp' => 'required',
            'kondisi_baik' => 'required|boolean',
            'deskripsi'
        ]);

        periperal_tables::create($request->all());

        return redirect()->route('periperal.index');
    }

    public function show(string $id)
    {
        $periperal = periperal_tables::with(['penggunaAsset','category','perawatans'])->findOrFail($id);
        return view('periperal.show', compact('periperal')); 
    }

    public function edit($id)
    {
        $periperal = periperal_tables::findOrFail($id);
        $assets = pengguna_asset::all();
        $categories = cat_asset::all();

        return view('periperal.edit', compact('periperal','assets','categories'));
    }

    public function update(Request $request, $id)
    {
        $periperal = periperal_tables::findOrFail($id);

        $periperal->update($request->all());

        return redirect()->route('periperal.index');
    }
}

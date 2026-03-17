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
     *
     * FILTER
     *
     * $search = $request->search;
     * $query_pencarian = perawatan::query()->when($search, function (
     *      $query,
     *   ) use ($search) {
     *      $query->where('pengguna_asset_id', 'ILIKE', "%{$search}%");
     * });
     *
     */
    public function index(Request $request)
    {
        $perawatan = perawatan::with(['asset', 'periperal']);

        if ($request->filled('loc_komp')) {
            $perawatan->whereHas('asset', function ($q) use ($request) {
                $q->where('loc_komp', 'ILIKE', '%' . $request->loc_komp . '%');
            });
        }

        if ($request->filled('tanggal')) {
            $perawatan->whereDate('created_at', $request->tanggal);
        }

        if ($request->has('kondisi')) {
            $perawatan->whereHas('periperal', function ($q) use ($request) {
                $q->where('kondisi_baik', $request->kondisi);
            });
        }

        $perawatan = $perawatan->paginate(10)->withQueryString();

        return view('maintenance.index', compact('perawatan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($assetId)
    {
        $asset = pengguna_asset::findOrFail($assetId);

        $periperals = periperal_tables::where(
            'pengguna_asset_id',
            $assetId,
        )->get();

        return view('maintenance.create', compact('asset', 'periperals'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'pengguna_asset_id' => 'required',
            'periperal_id' => 'nullable',
            'perawatan' => 'required|string',
            'kondisi' => 'required',
        ]);

        perawatan::create([
            'pengguna_asset_id' => $request->pengguna_asset_id,
            'periperal_id' => $request->periperal_id,
            'perawatan' => $request->perawatan,
        ]);

        if ($request->periperal_id) {
            periperal_tables::where('id', $request->periperal_id)->update([
                'kondisi_baik' => $request->kondisi,
            ]);
        }

        return redirect()
            ->route('pengguna.detail', $request->pengguna_asset_id)
            ->with('success', 'Perawatan berhasil ditambahkan');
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

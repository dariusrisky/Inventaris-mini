<?php

namespace App\Http\Controllers;

use App\Models\pengguna_asset;
use Illuminate\Http\Request;

class PenggunaAssetController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $assets = pengguna_asset::query()
            ->when($search, function ($query) use ($search) {
                $query
                    ->where('code', 'ILIKE', "%{$search}%");
            })
            ->paginate(8);

        return view('pengguna_asset.index', compact('assets'));
    }

    // public function create()
    // {
    //      $assets = pengguna_asset::all();
    //     return view('pengguna_asset.create', compact('assets'));
    // }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        $asset = pengguna_asset::with(['periperals', 'perawatans'])->findOrFail(
            $id,
        );
        return view('pengguna_asset.show', compact('asset'));
    }
}

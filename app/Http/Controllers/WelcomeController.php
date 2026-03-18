<?php

namespace App\Http\Controllers;

use App\Models\pengguna_asset;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function welcome(Request $request)
    {
        $asset = pengguna_asset::where('code', $request->search)->get();
        return view('welcome', compact('asset'));
    }

    public function index(Request $request)
    {
        $asset = pengguna_asset::where('code', $request->search)->get();

        return response()->json($asset);
    }
}

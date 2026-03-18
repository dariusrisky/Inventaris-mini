<?php

namespace App\Http\Controllers;

use App\Models\pengguna_asset;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    //
    public function welcome(Request $request)
    {
        $search = $request->search;
        $asset = pengguna_asset::query()->when($search, function ($query) use (
            $search,
        ) {
            $query->where('code',$search);
        });
        return view('welcome', compact('asset'));
    }
}

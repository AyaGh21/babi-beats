<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index()
    {
        return Favorite::all();
    }

    public function store(Request $request)
    {
        $favorite = Favorite::create($request->only(['user_id', 'track_id']));
        return response()->json($favorite, 201);
    }

    public function show($id)
    {
        return Favorite::findOrFail($id);
    }

    public function destroy($id)
    {
        Favorite::destroy($id);
        return response()->json(null, 204);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Playlist;
use Illuminate\Http\Request;

class PlaylistController extends Controller
{
    public function index()
    {
        return Playlist::all();
    }

    public function store(Request $request)
    {
        $playlist = Playlist::create($request->only(['name', 'description']));
        return response()->json($playlist, 201);
    }

    public function show($id)
    {
        return Playlist::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $playlist = Playlist::findOrFail($id);
        $playlist->update($request->only(['name', 'description']));
        return response()->json($playlist, 200);
    }

    public function destroy($id)
    {
        Playlist::destroy($id);
        return response()->json(null, 204);
    }
}

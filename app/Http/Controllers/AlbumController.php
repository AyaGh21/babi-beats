<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\Request;

class AlbumController extends Controller
{
    public function index()
    {
        return Album::all();
    }

    public function store(Request $request)
    {
        $album = Album::create($request->only(['title', 'artist', 'release_date']));
        return response()->json($album, 201);
    }

    public function show($id)
    {
        return Album::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $album = Album::findOrFail($id);
        $album->update($request->only(['title', 'artist', 'release_date']));
        return response()->json($album, 200);
    }

    public function destroy($id)
    {
        Album::destroy($id);
        return response()->json(null, 204);
    }
}

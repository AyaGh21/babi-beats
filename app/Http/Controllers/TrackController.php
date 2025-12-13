<?php

namespace App\Http\Controllers;

use App\Models\Track;
use Illuminate\Http\Request;

class TrackController extends Controller
{
    public function index()
    {
        return Track::all();
    }

    public function store(Request $request)
    {
        $track = Track::create($request->only(['title', 'artist', 'album_id', 'duration']));
        return response()->json($track, 201);
    }

    public function show($id)
    {
        return Track::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $track = Track::findOrFail($id);
        $track->update($request->only(['title', 'artist', 'album_id', 'duration']));
        return response()->json($track, 200);
    }

    public function destroy($id)
    {
        Track::destroy($id);
        return response()->json(null, 204);
    }
}

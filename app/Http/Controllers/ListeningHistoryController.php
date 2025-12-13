<?php

namespace App\Http\Controllers;

use App\Models\ListeningHistory;
use Illuminate\Http\Request;

class ListeningHistoryController extends Controller
{
    public function index()
    {
        return ListeningHistory::all();
    }

    public function store(Request $request)
    {
        $history = ListeningHistory::create($request->only(['user_id', 'track_id', 'played_at']));
        return response()->json($history, 201);
    }

    public function show($id)
    {
        return ListeningHistory::findOrFail($id);
    }

    public function destroy($id)
    {
        ListeningHistory::destroy($id);
        return response()->json(null, 204);
    }
}

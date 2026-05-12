<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Club;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ClubController extends Controller
{
    public function index()
    {
        $clubs = Club::with('leader')->get();
        return response()->json($clubs);
    }

    public function store(Request $request)
    {
        Gate::authorize('manage-club');

        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'category'    => 'nullable|string',
            'leader_id'   => 'nullable|exists:users,id',
        ]);

        $club = Club::create($request->all());
        return response()->json($club, 201);
    }

    public function show(Club $club)
    {
        $club->load('leader', 'members', 'events');
        return response()->json($club);
    }

    public function update(Request $request, Club $club)
    {
        Gate::authorize('manage-club');

        $request->validate([
            'name'        => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'category'    => 'nullable|string',
            'is_active'   => 'sometimes|boolean',
            'leader_id'   => 'nullable|exists:users,id',
        ]);

        $club->update($request->all());
        return response()->json($club);
    }

    public function destroy(Club $club)
    {
        Gate::authorize('manage-club');
        // soft delete
        $club->delete();
        return response()->json(['message' => 'Club deleted']);
    }
}
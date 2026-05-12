<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Club;
use App\Models\ClubMember;
use App\Models\User;
use Illuminate\Http\Request;

class ClubMemberController extends Controller
{
    public function index(Club $club)
    {
        $members = $club->clubMembers()->with('user')->get();
        return response()->json($members);
    }

    public function updateRole(Request $request, Club $club, User $user)
    {
        $request->validate([
            'role' => 'required|in:member,leader',
        ]);

        // if new role is leader, remove old leader first
        if ($request->role === 'leader') {
            ClubMember::where('club_id', $club->id)
                ->where('role', 'leader')
                ->update(['role' => 'member']);

            $club->update(['leader_id' => $user->id]);
        }

        ClubMember::where('club_id', $club->id)
            ->where('user_id', $user->id)
            ->update(['role' => $request->role]);

        return response()->json(['message' => 'Role updated']);
    }

    public function remove(Club $club, User $user)
    {
        // cannot remove the leader directly
        if ($club->leader_id === $user->id) {
            return response()->json(['message' => 'Assign a new leader before removing this member'], 400);
        }

        ClubMember::where('club_id', $club->id)
            ->where('user_id', $user->id)
            ->delete();

        return response()->json(['message' => 'Member removed']);
    }
}
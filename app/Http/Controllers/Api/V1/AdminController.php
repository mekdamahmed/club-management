<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Club;
use App\Models\ClubMember;
use App\Models\Event;
use App\Models\User;
use App\Models\MembershipRequest;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function stats()
    {
        return response()->json([
            'total_clubs'      => Club::count(),
            'active_clubs'     => Club::where('is_active', true)->count(),
            'total_members'    => User::where('role', 'member')->count(),
            'total_leaders'    => User::where('role', 'leader')->count(),
            'total_events'     => Event::count(),
            'archived_events'  => Event::where('is_archived', true)->count(),
            'pending_requests' => MembershipRequest::where('status', 'pending')->count(),
        ]);
    }

    public function users()
    {
        $users = User::select('id', 'name', 'email', 'role')->get();
        return response()->json($users);
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:member,leader,admin',
        ]);

        $user->update(['role' => $request->role]);
        return response()->json(['message' => 'Role updated', 'user' => $user]);
    }

    public function updateLeader(Request $request, Club $club)
    {
        $request->validate([
            'leader_id' => 'required|exists:users,id',
        ]);

        // make old leader a member
        if ($club->leader_id) {
            User::where('id', $club->leader_id)->update(['role' => 'member']);
        }

        // make new user a leader
        User::where('id', $request->leader_id)->update(['role' => 'leader']);

        $club->update(['leader_id' => $request->leader_id]);

        return response()->json(['message' => 'Club leader updated']);
    }
}
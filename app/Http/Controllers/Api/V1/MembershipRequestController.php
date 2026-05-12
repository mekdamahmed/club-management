<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Club;
use App\Models\ClubMember;
use App\Models\MembershipRequest;
use Illuminate\Http\Request;

class MembershipRequestController extends Controller
{
    public function index(Club $club)
    {
        $requests = $club->membershipRequests()->with('user')->get();
        return response()->json($requests);
    }

    public function store(Request $request, Club $club)
    {
        $user = $request->user();

        $exists = MembershipRequest::where('club_id', $club->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Already requested'], 400);
        }

        $alreadyMember = ClubMember::where('club_id', $club->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($alreadyMember) {
            return response()->json(['message' => 'Already a member'], 400);
        }

        $membershipRequest = MembershipRequest::create([
            'club_id' => $club->id,
            'user_id' => $user->id,
            'status'  => 'pending',
        ]);

        return response()->json($membershipRequest, 201);
    }

    public function approve(Club $club, MembershipRequest $request)
    {
        $request->update(['status' => 'approved']);

        ClubMember::firstOrCreate(
            ['club_id' => $club->id, 'user_id' => $request->user_id],
            ['role' => 'member', 'status' => 'active']
        );

        return response()->json(['message' => 'Request approved']);
    }

    public function reject(Club $club, MembershipRequest $request)
    {
        $request->update(['status' => 'rejected']);
        return response()->json(['message' => 'Request rejected']);
    }
}
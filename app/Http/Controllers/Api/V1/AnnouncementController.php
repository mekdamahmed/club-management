<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::with('club', 'user')->latest()->get();
        return response()->json($announcements);
    }

    public function store(Request $request)
    {
        Gate::authorize('manage-club');

        $request->validate([
            'title'   => 'required|string|max:255',
            'body'    => 'required|string',
            'club_id' => 'nullable|exists:clubs,id',
        ]);

        $announcement = Announcement::create([
            'title'   => $request->title,
            'body'    => $request->body,
            'club_id' => $request->club_id,
            'user_id' => $request->user()->id,
        ]);

        return response()->json($announcement, 201);
    }

    public function show(Announcement $announcement)
    {
        return response()->json($announcement->load('club', 'user'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        Gate::authorize('manage-club');

        $request->validate([
            'title' => 'sometimes|string|max:255',
            'body'  => 'sometimes|string',
        ]);

        $announcement->update($request->all());
        return response()->json($announcement);
    }

    public function destroy(Announcement $announcement)
    {
        Gate::authorize('manage-club');
        $announcement->delete();
        return response()->json(['message' => 'Announcement deleted']);
    }
}
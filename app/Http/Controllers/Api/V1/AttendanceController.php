<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Event;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Event $event)
    {
        $attendance = $event->attendances()->with('user')->get();

        $summary = [
            'total'    => $attendance->count(),
            'attended' => $attendance->where('attended', true)->count(),
            'absent'   => $attendance->where('attended', false)->count(),
        ];

        return response()->json([
            'summary'    => $summary,
            'attendance' => $attendance,
        ]);
    }

    public function store(Request $request, Event $event)
    {
        $request->validate([
            'user_id'  => 'required|exists:users,id',
            'attended' => 'required|boolean',
        ]);

        $attendance = Attendance::updateOrCreate(
            ['event_id' => $event->id, 'user_id' => $request->user_id],
            ['attended' => $request->attended]
        );

        return response()->json($attendance, 201);
    }
}
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ClubController;
use App\Http\Controllers\Api\V1\EventController;
use App\Http\Controllers\Api\V1\MembershipRequestController;
use App\Http\Controllers\Api\V1\AnnouncementController;
use App\Http\Controllers\Api\V1\TaskController;
use App\Http\Controllers\Api\V1\AttendanceController;
use App\Http\Controllers\Api\V1\AdminController;
use App\Http\Controllers\Api\V1\ClubMemberController;

Route::prefix('v1')->group(function () {

    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login',    [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me',      [AuthController::class, 'me']);

        // clubs
        Route::apiResource('clubs', ClubController::class);

        // club members management
        Route::get('clubs/{club}/members',                        [ClubMemberController::class, 'index']);
        Route::patch('clubs/{club}/members/{user}/role',          [ClubMemberController::class, 'updateRole']);
        Route::delete('clubs/{club}/members/{user}',              [ClubMemberController::class, 'remove']);

        // events
        Route::apiResource('clubs.events', EventController::class);
        Route::patch('events/{event}/archive',                    [EventController::class, 'archive']);
        Route::patch('events/{event}/unarchive',                  [EventController::class, 'unarchive']);
        Route::get('clubs/{club}/archived-events',                [EventController::class, 'archived']);

        // membership requests
        Route::get('clubs/{club}/requests',                       [MembershipRequestController::class, 'index']);
        Route::post('clubs/{club}/requests',                      [MembershipRequestController::class, 'store']);
        Route::patch('clubs/{club}/requests/{request}/approve',   [MembershipRequestController::class, 'approve']);
        Route::patch('clubs/{club}/requests/{request}/reject',    [MembershipRequestController::class, 'reject']);

        // announcements
        Route::apiResource('announcements', AnnouncementController::class);

        // tasks per club
        Route::get('clubs/{club}/tasks',                          [TaskController::class, 'index']);
        Route::post('clubs/{club}/tasks',                         [TaskController::class, 'store']);
        Route::patch('tasks/{task}/complete',                     [TaskController::class, 'complete']);
        Route::delete('tasks/{task}',                             [TaskController::class, 'destroy']);

        // attendance
        Route::get('events/{event}/attendance',                   [AttendanceController::class, 'index']);
        Route::post('events/{event}/attendance',                  [AttendanceController::class, 'store']);

        // admin
        Route::middleware('can:admin-only')->group(function () {
            Route::get('/admin/stats',                            [AdminController::class, 'stats']);
            Route::get('/admin/users',                            [AdminController::class, 'users']);
            Route::patch('/admin/users/{user}/role',              [AdminController::class, 'updateRole']);
            Route::patch('/admin/clubs/{club}/leader',            [AdminController::class, 'updateLeader']);
        });

    });
});
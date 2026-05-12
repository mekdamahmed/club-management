<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'club_id',
        'assigned_to',
        'status',
        'due_date',
    ];

    public function club()
    {
        return $this->belongsTo(Club::class);
    }

    // who is assigned
    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
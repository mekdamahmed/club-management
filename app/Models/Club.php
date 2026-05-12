<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Club extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'category',
        'is_active',
        'leader_id',
    ];

    public function leader()
    {
        return $this->belongsTo(User::class, 'leader_id');
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'club_members', 'club_id', 'user_id')
                    ->withPivot('role', 'status')
                    ->withTimestamps();
    }

    public function clubMembers()
    {
        return $this->hasMany(ClubMember::class);
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public function membershipRequests()
    {
        return $this->hasMany(MembershipRequest::class);
    }

    public function announcements()
    {
        return $this->hasMany(Announcement::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
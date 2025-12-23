<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'title',
        'description',
        'assigned_to',
        'status',
        'deadline',
        'estimated_hours',
    ];

    protected $appends = ['logged_hours'];

    public function employee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function workLogs()
    {
        return $this->hasMany(WorkLog::class);
    }

    public function getLoggedHoursAttribute()
    {
        return $this->workLogs()->sum('hours');
    }

    protected static function booted()
    {

        static::deleting(function ($task) {
            if ($task->workLogs()->exists()) {
                throw new \Exception('Cannot delete task with work logs');
            }
        });
    }
}

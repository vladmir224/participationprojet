<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'participant_id',
        'day',
        'scanned_at',
    ];

    public function participant()
    {
        return $this->belongsTo(Participant::class);
    }
}

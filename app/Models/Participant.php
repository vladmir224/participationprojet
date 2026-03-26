<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    protected $fillable = [
        'type',
        'name',
        'firstname',
        'email',
        'project_name',
        'project_description',
        'category',
        'function',
        'qr_token',
    ];

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
